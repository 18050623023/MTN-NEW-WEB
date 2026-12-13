<?php

namespace App\Models;

use App\Support\Hijri;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HariBesar extends Model
{
    /** Nilai kolom "day" untuk Rabu terakhir sebuah bulan. */
    public const RABU_TERAKHIR = 0;

    protected $table = 'hari_besar';

    protected $fillable = ['name', 'calendar', 'month', 'day', 'days', 'description', 'amalan_id', 'is_published'];

    protected function casts(): array
    {
        return [
            'month' => 'integer',
            'day' => 'integer',
            'days' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function amalan(): BelongsTo
    {
        return $this->belongsTo(Amalan::class);
    }

    public function isMasehi(): bool
    {
        return $this->calendar === 'masehi';
    }

    /** Mis. "27 Rajab", "11–13 Dzulhijjah", "Rabu terakhir Safar", "22 Oktober". */
    public function tanggal(): string
    {
        $bulan = $this->isMasehi() ? Hijri::BULAN_MASEHI[$this->month] : Hijri::monthName($this->month);

        if ($this->day === self::RABU_TERAKHIR) {
            return 'Rabu terakhir '.$bulan;
        }

        return $this->day.($this->days > 1 ? '–'.($this->day + $this->days - 1) : '').' '.$bulan;
    }
}
