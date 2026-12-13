<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['name', 'address', 'maps_url', 'sort_order'];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function mapsLink(): string
    {
        return $this->maps_url
            ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->address);
    }
}
