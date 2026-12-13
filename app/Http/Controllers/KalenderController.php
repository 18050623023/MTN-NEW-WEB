<?php

namespace App\Http\Controllers;

use App\Support\Hijri;
use App\Support\Kalender;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function __invoke(Request $request)
    {
        $kini = Hijri::date();
        [$tahun, $bulan] = [$kini['year'], $kini['month']];

        // /kalender?bulan=1448-7
        if ($pilihan = $request->query('bulan')) {
            abort_unless(is_string($pilihan) && preg_match('~^(\d{4})-(1[0-2]|[1-9])$~', $pilihan, $m) && abs($m[1] - $tahun) <= 5, 404);
            [$tahun, $bulan] = [(int) $m[1], (int) $m[2]];
        }

        $hariIni = Kalender::hariIni();
        $awal = Hijri::masehi($tahun, $bulan);
        $panjang = Hijri::panjangBulan($tahun, $bulan);
        $peristiwa = Kalender::bulan($tahun, $bulan);

        $hari = collect(range(1, $panjang))->map(function ($nomor) use ($awal, $hariIni, $peristiwa) {
            $tanggal = $awal->modify('+'.($nomor - 1).' days');

            return [
                'nomor' => $nomor,
                'tanggal' => $tanggal,
                'pasaran' => Hijri::pasaran($tanggal),
                'kini' => $tanggal == $hariIni,
                'peristiwa' => $peristiwa->filter(fn ($p) => $p['mulai'] <= $tanggal && $p['selesai'] >= $tanggal)->pluck('nama'),
            ];
        });

        return view('pages.kalender', [
            'kini' => $kini,
            'hariIni' => $hariIni,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'hari' => $hari,
            'peristiwa' => $peristiwa,
            // Tahun ini: cukup yang belum lewat.
            'setahun' => Kalender::tahun($tahun)->reject(fn ($p) => $tahun === $kini['year'] && $p['selesai'] < $hariIni),
            'sebelumnya' => $bulan === 1 ? ($tahun - 1).'-12' : $tahun.'-'.($bulan - 1),
            'berikutnya' => $bulan === 12 ? ($tahun + 1).'-1' : $tahun.'-'.($bulan + 1),
        ]);
    }
}
