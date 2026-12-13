<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Al-Qur'an 114 surat. Isinya tetap, jadi disimpan sebagai file JSON di
 * public/quran-data (bukan database): index.json berisi daftar surat, awal
 * tiap halaman (604) dan juz (30); 1.json s.d. 114.json berisi ayatnya,
 * masing-masing [teks Arab, latin, arti].
 */
class Quran
{
    /** Nama lain yang sering dipakai jamaah, supaya tetap ketemu saat dicari. */
    protected const NAMA_LAIN = [
        9 => "Bara'ah", 17 => "Bani Isra'il", 18 => 'Al-Kahfi', 32 => 'As-Sajadah', 40 => "Al-Mu'min",
        41 => 'Ha Mim Sajdah', 47 => 'Al-Qital', 62 => "Al-Jum'at", 67 => 'Tabarak', 76 => 'Ad-Dahr',
        78 => 'Amma', 94 => 'Alam Nasyrah, Asy-Syarh', 96 => "Iqra'", 99 => 'Idza Zulzilat',
        102 => 'Alhakum', 106 => 'Li Ilafi', 107 => "Ara'aital", 111 => 'Al-Masad, Tabbat', 112 => 'Qulhu',
    ];

    protected static ?array $index = null;

    public static function index(): array
    {
        return static::$index ??= static::baca('index');
    }

    /** Semua surat: n, nama (Arab), latin, arti, tempat, jumlah, halaman, kunci. */
    public static function surat(): Collection
    {
        return collect(static::index()['surat'])->map(fn (array $s) => $s + [
            'url' => route('quran.surat', $s['n']),
            'kunci' => collect([$s['latin'], $s['arti']])
                ->merge(explode(',', static::NAMA_LAIN[$s['n']] ?? ''))
                ->map(fn (string $nama) => static::kunci($nama))->filter()->implode('|'),
        ]);
    }

    /** Daftar juz: nomor, surat & ayat awalnya. */
    public static function juz(): Collection
    {
        $surat = static::surat()->keyBy('n');

        return collect(static::index()['juz'])->map(fn (array $awal, int $i) => [
            'n' => $i + 1,
            'surat' => $surat[$awal[0]],
            'ayat' => $awal[1],
            'url' => $surat[$awal[0]]['url'].($awal[1] > 1 ? '#ayat-'.$awal[1] : ''),
        ]);
    }

    /** @return array<int, array{0: string, 1: string, 2: string}> [Arab, latin, arti] */
    public static function ayat(int $surat): array
    {
        return static::baca((string) $surat);
    }

    public static function basmalah(): string
    {
        return static::ayat(1)[0][0];
    }

    /** Cari surat dari nomor, nama, nama lain, atau artinya. */
    public static function cari(string $kata): Collection
    {
        $kunci = static::kunci($kata);

        if (ctype_digit($kunci)) {
            return static::surat()->where('n', (int) $kunci)->values();
        }

        return strlen($kunci) < 3
            ? collect()
            : static::surat()->filter(fn (array $s) => str_contains($s['kunci'], $kunci))->values();
    }

    /**
     * Samakan ejaan, supaya "ar rohman", "Ar-Rahman", dan "arrahmaan" dianggap sama.
     * Harus sama dengan kunci() di resources/js/quran.js.
     */
    public static function kunci(string $teks): string
    {
        $teks = Str::lower(Str::ascii($teks));
        $teks = preg_replace('~^\s*(surat|surah|qs)\b\.?~', '', $teks);
        $teks = preg_replace('~[^a-z0-9]~', '', $teks);
        $teks = preg_replace(['~sy|sh|ts~', '~dz~', '~dh~', '~th~', '~kh~', '~gh~'], ['s', 'z', 'd', 't', 'h', 'g'], $teks);

        return preg_replace('~([a-z])\1+~', '$1', strtr($teks, 'qov', 'kaf'));
    }

    /** Alamat file data untuk mushaf di browser; tanda * diganti nama file. */
    public static function dataUrl(): string
    {
        return asset('quran-data').'/*.json?v='.filemtime(public_path('quran-data/index.json'));
    }

    protected static function baca(string $nama): array
    {
        return json_decode(file_get_contents(public_path("quran-data/{$nama}.json")), true, flags: JSON_THROW_ON_ERROR);
    }
}
