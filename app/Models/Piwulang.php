<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Piwulang extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'pdf_file', 'pdf_url', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Piwulang $piwulang) {
            if (blank($piwulang->slug)) {
                $piwulang->slug = Str::slug($piwulang->title);
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function url(): string
    {
        return url($this->slug);
    }

    /** Alamat PDF: file unggahan dashboard lebih diutamakan daripada file web lama. */
    public function pdfLink(): ?string
    {
        if (filled($this->pdf_file)) {
            if (is_file(Storage::disk('uploads')->path($this->pdf_file))) {
                return Storage::disk('uploads')->url($this->pdf_file);
            }

            if (is_file(database_path('data/'.basename($this->pdf_file)))) {
                return route('pdf', ['slug' => $this->slug, 'unduh' => 1]);
            }

            if (filled($this->pdf_url)) {
                return self::legacyUrl($this->pdf_url);
            }

            return Storage::disk('uploads')->url($this->pdf_file);
        }

        return self::legacyUrl($this->pdf_url);
    }

    public function hasPdf(): bool
    {
        return filled($this->pdf_file) || filled($this->pdf_url);
    }

    public static function legacyUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return config('mtn.legacy_media_url').'/'.ltrim($path, '/');
    }
}
