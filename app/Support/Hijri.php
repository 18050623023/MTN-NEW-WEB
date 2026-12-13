<?php

namespace App\Support;

use App\Models\Setting;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

/**
 * Kalender Hijriah Nahdlatul Ulama untuk "Amalan bulan ini" dan hari besar Islam (lihat Kalender).
 * Awal bulan dihisab dengan kriteria imkanur rukyah NU (lihat Hilal). Penetapan
 * akhirnya tetap ikhbar LF PBNU, jadi pengurus bisa menimpanya di Pengaturan situs.
 */
class Hijri
{
    public const MONTHS = [
        1 => 'Muharram',
        2 => 'Safar',
        3 => 'Rabiul Awal',
        4 => 'Rabiul Akhir',
        5 => 'Jumadil Awal',
        6 => 'Jumadil Akhir',
        7 => 'Rajab',
        8 => "Sya'ban",
        9 => 'Ramadhan',
        10 => 'Syawal',
        11 => "Dzulqa'dah",
        12 => 'Dzulhijjah',
    ];

    /** Nama bulan Jawa (kalender Sultan Agung) untuk tiap bulan Hijriah. */
    public const BULAN_JAWA = [
        1 => 'Sura', 2 => 'Sapar', 3 => 'Mulud', 4 => 'Bakda Mulud', 5 => 'Jumadilawal', 6 => 'Jumadilakir',
        7 => 'Rejeb', 8 => 'Ruwah', 9 => 'Pasa', 10 => 'Sawal', 11 => 'Sela', 12 => 'Besar',
    ];

    public const BULAN_MASEHI = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public const HARI = ['Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    private const PASARAN = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'];

    /** @return array{day:int, month:int, year:int} */
    public static function date(?DateTimeInterface $date = null): array
    {
        $jakarta = new DateTimeZone('Asia/Jakarta');
        $date = DateTimeImmutable::createFromInterface($date ?? new DateTimeImmutable)->setTimezone($jakarta);
        $hari = self::nomorHari($date->format('Y-m-d'));

        $bulan = Hilal::perkiraan($hari) + 1;
        while (self::awalBulan($bulan) > $hari) {
            $bulan--;
        }

        return [
            'day' => $hari - self::awalBulan($bulan) + 1,
            'month' => $bulan % 12 + 1,
            'year' => intdiv($bulan, 12),
        ];
    }

    /** Hari pasaran & bulan Jawa, mis. "Jumat Pahing, wulan Rejeb". */
    public static function jawa(?DateTimeInterface $date = null): string
    {
        $date = DateTimeImmutable::createFromInterface($date ?? new DateTimeImmutable)->setTimezone(new DateTimeZone('Asia/Jakarta'));

        return self::hari($date).', wulan '.self::BULAN_JAWA[self::month($date)];
    }

    /** Mis. "Jumat Pahing". */
    public static function hari(DateTimeInterface $date): string
    {
        return self::HARI[(int) $date->format('w')].' '.self::pasaran($date);
    }

    public static function pasaran(DateTimeInterface $date): string
    {
        return self::PASARAN[self::nomorHari($date->format('Y-m-d')) % 5];
    }

    /** Tanggal Masehi sebuah tanggal Hijriah (pukul 00.00 UTC). */
    public static function masehi(int $tahun, int $bulan, int $tanggal = 1): DateTimeImmutable
    {
        $hari = self::awalBulan($tahun * 12 + $bulan - 1) + $tanggal - 1 - 2451545;

        return (new DateTimeImmutable('2000-01-01', new DateTimeZone('UTC')))->modify(sprintf('%+d days', $hari));
    }

    /** Jumlah hari sebuah bulan Hijriah (29 atau 30). */
    public static function panjangBulan(int $tahun, int $bulan): int
    {
        $urutan = $tahun * 12 + $bulan - 1;

        return self::awalBulan($urutan + 1) - self::awalBulan($urutan);
    }

    /** Mis. "Jumat Pahing, 11 Desember 2026". */
    public static function labelMasehi(DateTimeInterface $date): string
    {
        return self::hari($date).', '.$date->format('j').' '.self::BULAN_MASEHI[(int) $date->format('n')].' '.$date->format('Y');
    }

    /** Tanggal 1 sebuah bulan: ikhbar PBNU yang diisi pengurus, atau hasil hisab. */
    private static function awalBulan(int $bulan): int
    {
        static $hasil = [];
        $hisab = $hasil[$bulan] ??= Hilal::awalBulan($bulan);
        $ikhbar = Setting::get('hijri_ikhbar');

        // Ikhbar hanya berlaku untuk bulan yang awalnya berdekatan dengan tanggal itu.
        if (is_string($ikhbar) && preg_match('~^\d{4}-\d\d-\d\d~', $ikhbar, $m)) {
            $tanggal = self::nomorHari($m[0]);

            return abs($tanggal - $hisab) <= 2 ? $tanggal : $hisab;
        }

        return $hisab;
    }

    /** Julian Day Number sebuah tanggal Masehi (YYYY-MM-DD). */
    private static function nomorHari(string $tanggal): int
    {
        $utc = new DateTimeZone('UTC');

        return 2451545 + (int) (new DateTimeImmutable('2000-01-01', $utc))->diff(new DateTimeImmutable($tanggal, $utc))->format('%r%a');
    }

    public static function month(?DateTimeInterface $date = null): int
    {
        return self::date($date)['month'];
    }

    public static function monthName(int $month): string
    {
        return self::MONTHS[$month] ?? '';
    }

    public static function label(?DateTimeInterface $date = null): string
    {
        $d = self::date($date);

        return $d['day'].' '.self::monthName($d['month']).' '.$d['year'].' H';
    }
}
