<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrayerTime extends Model
{
    protected $fillable = [
        'location_id',
        'date',
        'subuh',
        'dzuhur',
        'ashar',
        'maghrib',
        'isya',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get prayer times untuk hari ini di lokasi tertentu.
     */
    public static function todayAt(Location $location): ?self
    {
        $today = now($location->timezone)->format('Y-m-d');
        return self::where('location_id', $location->id)
            ->whereDate('date', $today)
            ->first();
    }

    /**
     * Adzan berikutnya dari daftar waktu (kunci: subuh, dzuhur, ashar, maghrib, isya).
     * Dipakai model (dari DB) dan endpoint lokasi browser (dari API).
     */
    public static function nextFrom(array $times, string $timezone): array
    {
        $labels = [
            'subuh' => 'Subuh',
            'dzuhur' => 'Dzuhur',
            'ashar' => 'Ashar',
            'maghrib' => 'Maghrib',
            'isya' => 'Isya',
        ];

        $now = \Carbon\Carbon::now($timezone);
        $today = $now->copy();

        foreach ($labels as $key => $name) {
            $timeStr = substr((string) ($times[$key] ?? ''), 0, 5);
            $at = \Carbon\Carbon::createFromFormat('H:i', $timeStr, $timezone);
            if (! $at) {
                continue;
            }
            $at->setDate($today->year, $today->month, $today->day);

            if ($at->greaterThan($now)) {
                return [
                    'key' => $key,
                    'name' => $name,
                    'time' => $timeStr,
                    'seconds_until' => (int) $now->diffInSeconds($at),
                ];
            }
        }

        // Semua adzan hari ini sudah lewat: Subuh besok.
        $subuh = substr((string) ($times['subuh'] ?? '05:00'), 0, 5);
        $at = \Carbon\Carbon::createFromFormat('H:i', $subuh, $timezone)
            ->setDate($today->year, $today->month, $today->day)
            ->addDay();

        return [
            'key' => 'subuh',
            'name' => 'Subuh',
            'time' => $subuh,
            'seconds_until' => (int) $now->diffInSeconds($at),
        ];
    }

    /**
     * Get adzan berikutnya & waktu mundur.
     */
    public function nextPrayer(): array
    {
        return self::nextFrom([
            'subuh' => $this->subuh,
            'dzuhur' => $this->dzuhur,
            'ashar' => $this->ashar,
            'maghrib' => $this->maghrib,
            'isya' => $this->isya,
        ], $this->location?->timezone ?: 'Asia/Jakarta');
    }
}
