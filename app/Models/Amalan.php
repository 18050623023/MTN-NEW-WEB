<?php

namespace App\Models;

use App\Support\Hijri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Amalan extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'legacy_slug', 'subtitle', 'intro', 'hijri_month',
        'counter_target', 'pdf_file', 'pdf_url', 'audio_file', 'audio_url',
        'is_published', 'is_featured', 'sort_order', 'views',
        'reminder_time', 'reminder_duration',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'hijri_month' => 'integer',
            'counter_target' => 'integer',
            'sort_order' => 'integer',
            'views' => 'integer',
            'reminder_duration' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Amalan $amalan) {
            if (blank($amalan->slug)) {
                $amalan->slug = Str::slug($amalan->title);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(AmalanLine::class)->orderBy('sort_order')->orderBy('id');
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

    /** Alamat PDF untuk pembaca di dalam halaman (lihat PdfController). */
    public function pdfReaderUrl(): ?string
    {
        if (! $this->hasPdf()) {
            return null;
        }

        // Cache-busting: gunakan filemtime file lokal atau updated_at timestamp
        if ($this->pdf_file) {
            $localPath = Storage::disk('uploads')->path($this->pdf_file);
            if (! is_file($localPath)) {
                $localPath = database_path('data/'.basename($this->pdf_file));
            }
            $mtime = is_file($localPath) ? @filemtime($localPath) : false;
            $cacheKey = substr(md5($this->pdf_file . ($mtime ?: $this->updated_at?->timestamp ?: 0)), 0, 8);
        } else {
            $cacheKey = substr(md5($this->pdf_url . $this->updated_at?->timestamp), 0, 8);
        }

        return route('pdf', ['slug' => $this->slug, 'v' => $cacheKey]);
    }

    /** Nama file unduhan PDF sesuai judul amalan. */
    public function pdfDownloadFilename(): string
    {
        // Hanya hapus karakter terlarang OS, pertahankan spasi & tanda petik
        $filename = preg_replace('/[\/\\:*?"<>|%\x00-\x1f]/', '', $this->title);
        $filename = preg_replace('/\s+/', ' ', trim($filename)); // normalize spasi
        return ($filename ?: 'amalan') . '.pdf';
    }

    /** Alamat audio: file unggahan dashboard lebih diutamakan daripada file web lama. */
    public function audioLink(): ?string
    {
        if (filled($this->audio_file)) {
            return Storage::disk('uploads')->url($this->audio_file);
        }

        return self::legacyUrl($this->audio_url);
    }

    public function hasAudio(): bool
    {
        return filled($this->audio_file) || filled($this->audio_url);
    }

    public function hasPdf(): bool
    {
        return filled($this->pdf_file) || filled($this->pdf_url);
    }

    public function target(): int
    {
        return $this->counter_target ?: 33;
    }

    public function hijriMonthName(): ?string
    {
        return $this->hijri_month ? Hijri::monthName($this->hijri_month) : null;
    }

    /** Label kecil di kartu: keterangan, atau nama kategori. */
    public function tag(): string
    {
        return $this->subtitle ?: ($this->category?->name ?? 'Amalan');
    }

    /** Data ringkas untuk fitur "Tersimpan" & "Riwayat" (disimpan di HP jamaah). */
    public function savePayload(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'category' => $this->category?->name,
            'url' => $this->url(),
        ];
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
