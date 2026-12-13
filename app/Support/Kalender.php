<?php

namespace App\Support;

use App\Models\HariBesar;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Collection;
use Throwable;

/**
 * Hari besar Islam menurut kalender Hijriah NU (lihat Hijri & Hilal).
 * Semua tanggal berupa DateTimeImmutable pukul 00.00 UTC.
 *
 * Satu peristiwa = array: nama, keterangan, tanggal (mis. "27 Rajab"), amalan,
 * mulai, selesai, sisa (hari menuju mulai), status ("Hari ini", "3 hari lagi", ...).
 */
class Kalender
{
    protected static ?Collection $hariBesar = null;

    public static function hariIni(): DateTimeImmutable
    {
        return new DateTimeImmutable(now('Asia/Jakarta')->format('Y-m-d'), new DateTimeZone('UTC'));
    }

    /** Semua hari besar dalam satu tahun Hijriah, urut tanggal. */
    public static function tahun(int $tahun): Collection
    {
        $awal = Hijri::masehi($tahun, 1);
        $akhir = Hijri::masehi($tahun + 1, 1);

        return self::hariBesar()
            ->flatMap(function (HariBesar $hari) use ($tahun, $awal, $akhir) {
                if (! $hari->isMasehi()) {
                    return [self::peristiwa($hari, self::tanggalHijriah($hari, $tahun))];
                }

                return collect(range((int) $awal->format('Y'), (int) $akhir->format('Y')))
                    ->filter(fn ($y) => checkdate($hari->month, max(1, $hari->day), $y))
                    ->map(fn ($y) => $awal->setDate($y, $hari->month, max(1, $hari->day)))
                    ->filter(fn ($tanggal) => $tanggal >= $awal && $tanggal < $akhir)
                    ->map(fn ($tanggal) => self::peristiwa($hari, $tanggal))
                    ->values();
            })
            ->sortBy(fn ($p) => $p['mulai']->getTimestamp())
            ->values();
    }

    /** Hari besar yang sedang berlangsung dan yang akan datang, sampai akhir tahun Hijriah depan. */
    public static function mendatang(): Collection
    {
        $tahun = Hijri::date()['year'];

        return self::tahun($tahun)->concat(self::tahun($tahun + 1))
            ->filter(fn ($p) => $p['selesai'] >= self::hariIni())
            ->values();
    }

    /** Hari besar yang jatuh pada satu bulan Hijriah. */
    public static function bulan(int $tahun, int $bulan): Collection
    {
        $awal = Hijri::masehi($tahun, $bulan);
        $akhir = $awal->modify('+'.(Hijri::panjangBulan($tahun, $bulan) - 1).' days');

        return self::tahun($tahun)->filter(fn ($p) => $p['mulai'] <= $akhir && $p['selesai'] >= $awal)->values();
    }

    /** Jatuhnya sebuah hari besar yang paling dekat. */
    public static function berikutnya(HariBesar $hari): ?DateTimeImmutable
    {
        $tahun = Hijri::date()['year'];

        if ($hari->isMasehi()) {
            $y = (int) self::hariIni()->format('Y');
            $tanggal = collect([$y, $y + 1])->map(fn ($y) => self::hariIni()->setDate($y, $hari->month, max(1, $hari->day)));
        } else {
            $tanggal = collect([$tahun, $tahun + 1])->map(fn ($t) => self::tanggalHijriah($hari, $t));
        }

        return $tanggal->first(fn ($t) => $t >= self::hariIni());
    }

    protected static function tanggalHijriah(HariBesar $hari, int $tahun): DateTimeImmutable
    {
        $panjang = Hijri::panjangBulan($tahun, $hari->month);

        if ($hari->day === HariBesar::RABU_TERAKHIR) {
            $akhir = Hijri::masehi($tahun, $hari->month, $panjang);

            return $akhir->modify('-'.(((int) $akhir->format('w') + 4) % 7).' days');
        }

        return Hijri::masehi($tahun, $hari->month, min($hari->day, $panjang));
    }

    protected static function peristiwa(HariBesar $hari, DateTimeImmutable $mulai): array
    {
        $selesai = $mulai->modify('+'.(max(1, $hari->days) - 1).' days');
        $sisa = (int) self::hariIni()->diff($mulai)->format('%r%a');

        return [
            'nama' => $hari->name,
            'keterangan' => $hari->description,
            'tanggal' => $hari->tanggal(),
            'amalan' => $hari->amalan?->is_published ? $hari->amalan : null,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'sisa' => $sisa,
            'status' => match (true) {
                $selesai < self::hariIni() => 'Sudah lewat',
                $sisa <= 0 => 'Hari ini',
                // Hari Hijriah berganti saat magrib.
                $sisa === 1 => $hari->isMasehi() ? 'Besok' : 'Besok, mulai magrib nanti',
                default => $sisa.' hari lagi',
            },
        ];
    }

    protected static function hariBesar(): Collection
    {
        try {
            return self::$hariBesar ??= HariBesar::query()->where('is_published', true)->with('amalan.category')->get();
        } catch (Throwable) {
            return collect(); // Tabelnya belum dibuat (migrasi belum dijalankan).
        }
    }
}
