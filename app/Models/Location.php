<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = ['name', 'city', 'address', 'maps_url', 'latitude', 'longitude', 'timezone', 'sort_order'];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function mapsLink(): string
    {
        return $this->maps_url
            ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->address);
    }

    public function prayerTimes(): HasMany
    {
        return $this->hasMany(PrayerTime::class)->orderBy('date');
    }

    /**
     * Get jadwal adzan hari ini.
     */
    public function todayPrayerTime(): ?PrayerTime
    {
        return PrayerTime::todayAt($this);
    }
}
