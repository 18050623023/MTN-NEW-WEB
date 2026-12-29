<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'icon', 'description', 'sort_order', 'is_navbar'];

    public const ICONS = [
        'book' => 'Buku (wirid)',
        'star' => 'Bintang segi delapan',
        'moon-cloud' => 'Bulan purnama di balik awan',
        'moon-circle' => 'Bulan sabit dalam lingkaran (sholawat)',
        'hands' => 'Tangan berdoa (doa)',
        'moon' => 'Bulan sabit',
        'headphones' => 'Headphone (audio)',
        'yasin' => 'Icon Yasin Tahlil',
        'piwulang' => 'Icon Piwulang Guru',
    ];

    public function amalans(): HasMany
    {
        return $this->hasMany(Amalan::class)->orderBy('sort_order')->orderBy('id');
    }

    public function publishedAmalans(): HasMany
    {
        return $this->amalans()->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function isAudio(): bool
    {
        return $this->type === 'audio';
    }

    public function url(): string
    {
        return url($this->slug);
    }
}
