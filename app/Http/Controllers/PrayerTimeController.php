<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\PrayerTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class PrayerTimeController extends Controller
{
    /**
     * Fetch prayer times dari API Aladhan untuk semua lokasi.
     * Gunakan command artisan: php artisan prayer:fetch
     */
    public function fetchAndStore(): void
    {
        $locations = Location::all();

        foreach ($locations as $location) {
            $this->fetchForLocation($location);
        }
    }

    /**
     * Fetch prayer times untuk satu lokasi dari API Aladhan.
     */
    protected function fetchForLocation(Location $location): void
    {
        try {
            // API Aladhan format: /timings/{date}?latitude={lat}&longitude={lon}
            // Untuk demo, gunakan koordinat approximate dari nama lokasi
            // Atau pakai geocoding API (Google Maps)
            
            $coords = $this->getCoordinates($location->address);
            if (!$coords) {
                return;
            }

            $today = Carbon::now($location->timezone)->format('d-m-Y');

            $response = Http::get("https://api.aladhan.com/v1/timings/{$today}", [
                'latitude' => $coords['lat'],
                'longitude' => $coords['lon'],
                'method' => 13, // Kemenag RI (PBNU)
                'tune' => '0,0,0,0,0',
            ]);

            if (!$response->successful()) {
                return;
            }

            $data = $response->json();
            $timings = $data['data']['timings'] ?? [];

            if (empty($timings)) {
                return;
            }

            // Store ke database (upsert)
            PrayerTime::updateOrCreate(
                [
                    'location_id' => $location->id,
                    'date' => Carbon::now($location->timezone)->format('Y-m-d'),
                ],
                [
                    'subuh' => $timings['Fajr'] ?? null,
                    'dzuhur' => $timings['Dhuhr'] ?? null,
                    'ashar' => $timings['Asr'] ?? null,
                    'maghrib' => $timings['Maghrib'] ?? null,
                    'isya' => $timings['Isha'] ?? null,
                ]
            );
        } catch (\Exception $e) {
            \Log::error("Prayer time fetch error for {$location->name}: " . $e->getMessage());
        }
    }

    /**
     * Get koordinat approximate dari nama lokasi (demo).
     * Untuk production, gunakan geocoding API.
     */
    protected function getCoordinates(string $address): ?array
    {
        // Hardcode beberapa lokasi Indonesia
        $locations = [
            'Jakarta' => ['lat' => -6.2088, 'lon' => 106.8456],
            'Surabaya' => ['lat' => -7.2575, 'lon' => 112.7521],
            'Bandung' => ['lat' => -6.9175, 'lon' => 107.6191],
            'Yogyakarta' => ['lat' => -7.7956, 'lon' => 110.3695],
            'Medan' => ['lat' => 3.5952, 'lon' => 98.6722],
            'Makassar' => ['lat' => -5.3520, 'lon' => 119.4432],
        ];

        foreach ($locations as $city => $coords) {
            if (stripos($address, $city) !== false) {
                return $coords;
            }
        }

        return null;
    }

    /**
     * API endpoint: get prayer times untuk hari ini di lokasi tertentu.
     */
    public function today(Location $location)
    {
        $prayerTime = $location->todayPrayerTime();

        if (!$prayerTime) {
            return response()->json(['error' => 'Prayer times not found'], 404);
        }

        return response()->json([
            'location' => $location->name,
            'timezone' => $location->timezone,
            'date' => $prayerTime->date->format('Y-m-d'),
            'times' => [
                'subuh' => substr((string) $prayerTime->subuh, 0, 5),
                'dzuhur' => substr((string) $prayerTime->dzuhur, 0, 5),
                'ashar' => substr((string) $prayerTime->ashar, 0, 5),
                'maghrib' => substr((string) $prayerTime->maghrib, 0, 5),
                'isya' => substr((string) $prayerTime->isya, 0, 5),
            ],
            'next' => $prayerTime->nextPrayer(),
        ]);
    }

    /**
     * Jadwal adzan untuk lokasi pengunjung saat ini. Tanpa lokasi default:
     * - Ada ?lat=&lon= (izin GPS browser): pakai koordinat itu.
     * - Tidak ada: perkirakan dari IP publik pengunjung (approx=true).
     *   IP privat (akses LAN/kantor) tidak bisa diperkirakan -> 422.
     * Zona waktu mengikuti meta.timezone dari Aladhan (WIB/WITA/WIT otomatis).
     */
    public function now(Request $request)
    {
        $approx = false;

        if ($request->query('lat') !== null || $request->query('lon') !== null) {
            $lat = filter_var($request->query('lat'), FILTER_VALIDATE_FLOAT);
            $lon = filter_var($request->query('lon'), FILTER_VALIDATE_FLOAT);

            if ($lat === false || $lon === false || $lat < -11 || $lat > 6 || $lon < 95 || $lon > 141) {
                return response()->json(['error' => 'Koordinat tidak valid.'], 422);
            }
        } else {
            $coords = $this->coordsFromIp($request->ip() ?? '');
            if (! $coords) {
                return response()->json(['error' => 'Lokasi tidak bisa diperkirakan dari jaringan ini. Izinkan lokasi browser untuk jadwal yang akurat.'], 422);
            }
            [$lat, $lon] = $coords;
            $approx = true;
        }

        $data = $this->payloadFor($lat, $lon);
        if (! $data) {
            return response()->json(['error' => 'Jadwal adzan tidak tersedia untuk lokasi ini.'], 502);
        }

        return response()->json([
            'location' => $data['city'],
            'timezone' => $data['timezone'],
            'date' => Carbon::now($data['timezone'])->format('Y-m-d'),
            'times' => $data['times'],
            'next' => PrayerTime::nextFrom($data['times'], $data['timezone']),
            'approx' => $approx,
        ]);
    }

    /**
     * Waktu hari ini untuk satu koordinat (cache 1 jam, hanya sukses yang disimpan).
     */
    protected function payloadFor(float $lat, float $lon): ?array
    {
        $key = 'adzan-browser:' . round($lat, 2) . ',' . round($lon, 2);

        if ($cached = Cache::get($key)) {
            return $cached;
        }

        try {
            $response = Http::timeout(10)->get('https://api.aladhan.com/v1/timings', [
                'latitude' => $lat,
                'longitude' => $lon,
                'method' => 13, // Kemenag RI (PBNU)
            ]);

            if (! $response->successful()) {
                return null;
            }

            $timings = $response->json('data.timings') ?? [];
            $times = [
                'imsak' => substr((string) ($timings['Imsak'] ?? ''), 0, 5) ?: null,
                'subuh' => substr((string) ($timings['Fajr'] ?? ''), 0, 5),
                'dzuhur' => substr((string) ($timings['Dhuhr'] ?? ''), 0, 5),
                'ashar' => substr((string) ($timings['Asr'] ?? ''), 0, 5),
                'maghrib' => substr((string) ($timings['Maghrib'] ?? ''), 0, 5),
                'isya' => substr((string) ($timings['Isha'] ?? ''), 0, 5),
            ];

            if (in_array('', $times, true)) {
                return null;
            }

            $data = [
                'timezone' => $response->json('data.meta.timezone') ?: 'Asia/Jakarta',
                'times' => $times,
                'city' => $this->reverseCity($lat, $lon),
            ];
        } catch (\Throwable $e) {
            return null;
        }

        Cache::put($key, $data, 3600);

        return $data;
    }

    /**
     * Perkiraan koordinat dari IP publik. IP privat/reserved -> Rungkut, Surabaya.
     */
    protected function coordsFromIp(string $ip): ?array
    {
        // Untuk jaringan lokal (LAN), gunakan koordinat Masjid Kali Rungkut
        if ($ip === '' || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return [-7.3185, 112.7688]; // Masjid Kali Rungkut, Surabaya
        }

        $key = 'adzan-ip:' . $ip;
        if ($cached = Cache::get($key)) {
            return $cached;
        }

        try {
            $response = Http::timeout(5)->get("http://ip-api.com/json/{$ip}", [
                'fields' => 'status,city,lat,lon',
            ]);

            if (! $response->successful() || $response->json('status') !== 'success') {
                return [-7.2852, 112.7605]; // Fallback ke Masjid Kali Rungkut
            }

            $coords = [(float) $response->json('lat'), (float) $response->json('lon')];
        } catch (\Throwable $e) {
            return [-7.2852, 112.7605]; // Fallback ke Masjid Kali Rungkut
        }

        Cache::put($key, $coords, 86400);

        return $coords;
    }

    /**
     * Nama kota dari koordinat (OpenStreetMap, tanpa API key). Gagal -> "Lokasi Anda".
     */
    protected function reverseCity(float $lat, float $lon): string
    {
        try {
            $response = Http::timeout(4)
                ->withHeaders(['User-Agent' => 'MajelisTasbihNusantara/1.0 (jadwal adzan)'])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'lat' => $lat,
                    'lon' => $lon,
                    'format' => 'json',
                    'zoom' => 15,
                    'accept-language' => 'id',
                ]);

            if (! $response->successful()) {
                return 'Lokasi Anda';
            }

            $address = $response->json('address') ?? [];
            
            // Format prioritas: suburb (Kali Rungkut) + municipality (Rungkut) + city (Surabaya)
            $parts = [];
            if (!empty($address['suburb'])) $parts[] = $address['suburb'];
            if (!empty($address['municipality'])) $parts[] = $address['municipality'];
            if (!empty($address['city'])) $parts[] = $address['city'];
            elseif (!empty($address['town'])) $parts[] = $address['town'];
            
            if (!empty($parts)) {
                return implode(', ', $parts);
            }
            
            foreach (['city', 'town', 'municipality', 'village', 'county', 'state_district', 'state'] as $field) {
                if (! empty($address[$field])) {
                    return $address[$field];
                }
            }
        } catch (\Throwable $e) {
            // Diam: label jadwal tetap jalan.
        }

        return 'Lokasi Anda';
    }
}
