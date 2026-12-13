<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/** Font situs, dipilih pengurus di Pengaturan situs → Font. Semuanya dari Google Fonts. */
class Huruf
{
    /** Bukan font: tulisan tangan asli berupa gambar (public/images/himpunan.svg), khusus untuk kalimat ini. */
    public const HIAS_ASLI = 'Tulisan asli';

    public const TULISAN_ASLI = 'Himpunan Dzikir & Wirid';

    public const BAWAAN = [
        'font_judul' => 'Philosopher',
        'font_judul_tebal' => '700',
        'font_isi' => 'Plus Jakarta Sans',
        'font_arab' => 'Amiri',
        'font_hias' => self::HIAS_ASLI,
    ];

    public const JUDUL = [
        'Philosopher', 'Fraunces', 'Playfair Display', 'Cormorant Garamond', 'Cinzel', 'Marcellus',
        'Lora', 'Merriweather', 'EB Garamond', 'Libre Baskerville', 'DM Serif Display', 'Cardo',
        'El Messiri', 'Reem Kufi', 'Aref Ruqaa', 'Poppins', 'Montserrat', 'Outfit', 'Plus Jakarta Sans',
    ];

    public const ISI = [
        'Plus Jakarta Sans', 'Inter', 'Poppins', 'Nunito', 'Open Sans', 'Lato', 'Roboto', 'Mulish',
        'Work Sans', 'DM Sans', 'Figtree', 'Source Sans 3', 'Philosopher', 'Lora', 'Merriweather',
    ];

    /** Tulisan tangan di atas "Sang Sakaguru" (beranda HP). */
    public const HIAS = [
        self::HIAS_ASLI, 'Ms Madi', 'Meow Script', 'Mrs Saint Delafield', 'Sacramento', 'Allison', 'Whisper',
        'Send Flowers', 'Hurricane', 'Qwigley', 'Mr Dafoe',
    ];

    /** Hanya font yang lengkap harakatnya. */
    public const ARAB = ['Amiri', 'Scheherazade New', 'Noto Naskh Arabic', 'Lateef'];

    public const TEBAL = ['400' => 'Biasa', '600' => 'Agak tebal', '700' => 'Tebal (bold)', '800' => 'Sangat tebal'];

    /** Pilihan font yang berlaku. Isian kosong atau aneh diganti font bawaan. */
    public static function atur(?array $nilai = null): array
    {
        $nilai ??= Setting::allAsArray();
        $hasil = [];
        foreach (self::BAWAAN as $kunci => $bawaan) {
            $isi = trim((string) ($nilai[$kunci] ?? ''));
            $hasil[$kunci] = self::sah($isi) ? $isi : $bawaan;
        }
        if (! isset(self::TEBAL[$hasil['font_judul_tebal']])) {
            $hasil['font_judul_tebal'] = self::BAWAAN['font_judul_tebal'];
        }

        return $hasil;
    }

    /** Apakah kalimat ini ditampilkan dengan tulisan tangan aslinya. */
    public static function pakaiAsli(array $atur, ?string $kalimat): bool
    {
        return $atur['font_hias'] === self::HIAS_ASLI && trim((string) $kalimat) === self::TULISAN_ASLI;
    }

    /** Font tulisan tangan; bila kalimatnya diganti, tulisan asli digantikan font yang mirip. */
    public static function fontHias(array $atur): string
    {
        return $atur['font_hias'] === self::HIAS_ASLI ? 'Ms Madi' : $atur['font_hias'];
    }

    /** Alamat CSS Google Fonts untuk pilihan ini. */
    public static function url(array $atur): string
    {
        $font = ['Amiri' => ['400', '700']];
        foreach ([
            [$atur['font_arab'], ['400', '700']],
            [$atur['font_isi'], ['400', '500', '600', '700']],
            [$atur['font_judul'], ['400italic', $atur['font_judul_tebal']]],
            [self::fontHias($atur), ['400']],
        ] as [$nama, $tebal]) {
            $font[$nama] = array_values(array_unique([...$font[$nama] ?? [], ...$tebal]));
        }

        return self::alamat(array_map(fn ($nama) => $nama.':'.implode(',', $font[$nama]), array_keys($font)));
    }

    /** CSS semua font di daftar pilihan, supaya namanya tampil dengan hurufnya sendiri. */
    public static function urlDaftar(): string
    {
        return self::alamat(array_values(array_unique([...self::JUDUL, ...self::ISI, ...array_diff(self::HIAS, [self::HIAS_ASLI])])));
    }

    public static function css(array $atur): string
    {
        return ":root{--font-serif:'{$atur['font_judul']}',ui-serif,Georgia,serif;"
            ."--font-sans:'{$atur['font_isi']}',ui-sans-serif,system-ui,sans-serif;"
            ."--font-arab:'{$atur['font_arab']}','Amiri','Traditional Arabic',serif;"
            ."--font-hias:'".self::fontHias($atur)."';"
            ."--tebal-judul:{$atur['font_judul_tebal']}}";
    }

    /** Isi kotak pilihan; font pilihan sendiri yang tidak ada di daftar ikut ditampilkan. */
    public static function pilihan(array $daftar, ?string $terpilih): array
    {
        if (filled($terpilih) && self::sah($terpilih) && ! in_array($terpilih, $daftar, true)) {
            $daftar[] = $terpilih;
        }

        return collect($daftar)->mapWithKeys(fn ($nama) => [$nama => self::label($nama)])->all();
    }

    public static function label(?string $nama): string
    {
        return filled($nama) && self::sah($nama) ? "<span style=\"font-family:'{$nama}'\">{$nama}</span>" : '';
    }

    /** Nama font yang benar bila ada di Google Fonts, null bila tidak ada. */
    public static function cari(string $nama): ?string
    {
        $nama = Str::squish($nama);
        if (! self::sah($nama)) {
            return null;
        }
        foreach (array_unique([$nama, Str::title($nama)]) as $coba) {
            try {
                // API lama ("css") sengaja dipakai: tebal huruf yang tidak ada dilewati, bukan membuat semua font gagal.
                $jawab = Http::timeout(8)->get('https://fonts.googleapis.com/css', ['family' => $coba]);
            } catch (Throwable) {
                return null;
            }
            if ($jawab->successful()) {
                return $coba;
            }
        }

        return null;
    }

    protected static function sah(string $nama): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9 ]{1,60}$/', $nama);
    }

    protected static function alamat(array $font): string
    {
        return 'https://fonts.googleapis.com/css?'.http_build_query(['family' => implode('|', $font), 'display' => 'swap']);
    }
}
