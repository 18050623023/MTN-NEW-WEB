<?php

namespace App\Http\Controllers;

use App\Support\Quran;

class QuranController extends Controller
{
    public function index()
    {
        return view('pages.quran', [
            'daftar' => Quran::surat(),
            'juz' => Quran::juz(),
        ]);
    }

    public function surat(int $nomor)
    {
        $daftar = Quran::surat();
        $surat = $daftar->firstWhere('n', $nomor);

        abort_unless($surat, 404);

        return view('pages.surat', [
            'surat' => $surat,
            'ayat' => Quran::ayat($nomor),
            'basmalah' => in_array($nomor, [1, 9], true) ? null : Quran::basmalah(),
            'previous' => $daftar->firstWhere('n', $nomor - 1),
            'next' => $daftar->firstWhere('n', $nomor + 1),
            'daftar' => $daftar,
            'juz' => Quran::juz(),
        ]);
    }
}
