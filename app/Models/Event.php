<?php

namespace App\Models;

use App\Support\Hijri;
use App\Support\Youtube;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Satu event majelis: beritanya, jadwalnya, dan foto-foto setelahnya. */
class Event extends Model
{
    /** Lama event (jam) bila waktu selesainya tidak diisi. */
    private const LAMA = 4;

    protected $fillable = [
        'title', 'starts_at', 'ends_at', 'place', 'maps_url', 'description',
        'rundown', 'poster', 'youtube_url', 'photos', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'rundown' => 'array',
            'photos' => 'array',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Event $event) {
            $event->photos = $event->photos ?: null;
            $event->rundown = $event->rundown ?: null;
        });

        // Foto yang diganti atau dihapus pengurus ikut dihapus dari hosting.
        static::updated(fn (Event $event) => self::hapusBerkas(array_diff(
            [$event->getOriginal('poster'), ...$event->getOriginal('photos') ?? []],
            [$event->poster, ...$event->photos ?? []],
        )));
        static::deleted(fn (Event $event) => self::hapusBerkas([$event->poster, ...$event->photos ?? []]));
    }

    private static function hapusBerkas(array $berkas): void
    {
        Storage::disk('uploads')->delete(array_filter($berkas));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** Sedang berlangsung atau akan datang. */
    public function scopeMendatang(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q
            ->where('ends_at', '>=', now())
            ->orWhere(fn ($q) => $q->whereNull('ends_at')->where('starts_at', '>=', now()->subHours(self::LAMA))));
    }

    public function scopeLewat(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q
            ->where('ends_at', '<', now())
            ->orWhere(fn ($q) => $q->whereNull('ends_at')->where('starts_at', '<', now()->subHours(self::LAMA))));
    }

    public function url(): string
    {
        return route('event.show', $this);
    }

    public function selesai(): Carbon
    {
        return $this->ends_at ?? $this->starts_at->copy()->addHours(self::LAMA);
    }

    public function lewat(): bool
    {
        return $this->selesai()->isPast();
    }

    public function berlangsung(): bool
    {
        return $this->starts_at->isPast() && ! $this->lewat();
    }

    public function status(): string
    {
        $sisa = (int) today()->diffInDays($this->starts_at->copy()->startOfDay());

        return match (true) {
            $this->berlangsung() => 'Sedang berlangsung',
            $this->lewat() => 'Sudah terlaksana',
            $sisa === 0 => 'Hari ini',
            $sisa === 1 => 'Besok',
            default => $sisa.' hari lagi',
        };
    }

    /** Mis. "Sabtu Pon, 12 Desember 2026". */
    public function tanggal(): string
    {
        return Hijri::labelMasehi($this->starts_at).($this->berhariHari() ? ' s.d. '.Hijri::labelMasehi($this->ends_at) : '');
    }

    /** Hari Hijriah dimulai sejak magrib, mis. "Malam 4 Rajab 1448 H". */
    public function hijriah(): string
    {
        $malam = $this->starts_at->hour >= 18;

        return ($malam ? 'Malam ' : '').Hijri::label($malam ? $this->starts_at->copy()->addDay() : $this->starts_at);
    }

    /** Mis. "19.30–22.00 WIB". */
    public function jam(): string
    {
        $sampai = $this->ends_at && ! $this->berhariHari() ? '–'.$this->ends_at->format('H.i') : '';

        return $this->starts_at->format('H.i').$sampai.' WIB';
    }

    /** Event yang selesai lewat tengah malam tetap dihitung satu hari. */
    private function berhariHari(): bool
    {
        return $this->ends_at && $this->starts_at->diffInHours($this->ends_at) >= 24;
    }

    public function mapsLink(): ?string
    {
        return $this->maps_url
            ?: ($this->place ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->place) : null);
    }

    public function posterUrl(): ?string
    {
        return $this->poster ? Storage::disk('uploads')->url($this->poster) : null;
    }

    /** Alamat semua foto galeri. */
    public function foto(): array
    {
        return array_map(fn ($path) => Storage::disk('uploads')->url($path), array_values($this->photos ?? []));
    }

    /** Cuplikan keterangan untuk kartu berita. */
    public function cuplikan(int $huruf = 130): string
    {
        return Str::limit(Str::squish((string) $this->description), $huruf);
    }

    public function youtubeId(): ?string
    {
        return Youtube::id($this->youtube_url);
    }
}
