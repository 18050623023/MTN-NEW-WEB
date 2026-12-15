<?php

namespace App\Console\Commands;

use App\Http\Controllers\PrayerTimeController;
use App\Models\Location;
use App\Models\PrayerTime;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class FetchPrayerTimes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prayer:fetch {--days=7 : Fetch prayer times for N days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch prayer times dari API Aladhan untuk semua lokasi';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $locations = Location::all();

        if ($locations->isEmpty()) {
            $this->warn('Tidak ada lokasi di database.');
            return;
        }

        $this->info("Fetching prayer times untuk {$locations->count()} lokasi ({$days} hari)...\n");

        foreach ($locations as $location) {
            $this->fetchForLocation($location, $days);
        }

        $this->info("\n✓ Selesai fetching prayer times.");
    }

    protected function fetchForLocation(Location $location, int $days): void
    {
        $this->line("  📍 {$location->name}...");

        // Gunakan lat/lon dari database, atau fallback ke city
        if ($location->latitude && $location->longitude) {
            $lat = $location->latitude;
            $lon = $location->longitude;
        } else {
            $cityName = $location->city ?: $location->address;
            $coords = $this->getCoordinates($cityName);
            if (!$coords) {
                $this->warn("    Koordinat tidak ditemukan untuk {$cityName}");
                return;
            }
            $lat = $coords['lat'];
            $lon = $coords['lon'];
        }

        for ($i = 0; $i < $days; $i++) {
            $date = Carbon::now($location->timezone)->addDays($i);
            $dateStr = $date->format('d-m-Y');

            try {
                $response = Http::timeout(10)->get("https://api.aladhan.com/v1/timings/{$dateStr}", [
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'method' => 8,
                    'tune' => '0,0,0,0,0',
                ]);

                if (!$response->successful()) {
                    $this->warn("    API error untuk {$dateStr}");
                    continue;
                }

                $timings = $response->json()['data']['timings'] ?? [];

                if (empty($timings)) {
                    continue;
                }

                PrayerTime::updateOrCreate(
                    [
                        'location_id' => $location->id,
                        'date' => $date->format('Y-m-d'),
                    ],
                    [
                        'subuh' => $timings['Fajr'] ?? null,
                        'dzuhur' => $timings['Dhuhr'] ?? null,
                        'ashar' => $timings['Asr'] ?? null,
                        'maghrib' => $timings['Maghrib'] ?? null,
                        'isya' => $timings['Isha'] ?? null,
                    ]
                );

                $this->line("    ✓ {$dateStr}");
            } catch (\Exception $e) {
                $this->warn("    Error: " . $e->getMessage());
            }
        }
    }

    protected function getCoordinates(string $address): ?array
    {
        $coords = [
            'jakarta' => ['lat' => -6.2088, 'lon' => 106.8456],
            'surabaya' => ['lat' => -7.2575, 'lon' => 112.7521],
            'bandung' => ['lat' => -6.9175, 'lon' => 107.6191],
            'yogyakarta' => ['lat' => -7.7956, 'lon' => 110.3695],
            'medan' => ['lat' => 3.5952, 'lon' => 98.6722],
            'makassar' => ['lat' => -5.3520, 'lon' => 119.4432],
            'semarang' => ['lat' => -6.9667, 'lon' => 110.4167],
            'palembang' => ['lat' => -3.0088, 'lon' => 104.7465],
            'bogor' => ['lat' => -6.5971, 'lon' => 106.7942],
        ];

        $lowerAddress = strtolower($address);
        foreach ($coords as $city => $coord) {
            if (stripos($lowerAddress, $city) !== false) {
                return $coord;
            }
        }

        return null;
    }
}
