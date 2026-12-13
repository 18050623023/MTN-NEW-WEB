<?php

namespace App\Support;

/**
 * Hisab awal bulan Hijriah dengan kriteria imkanur rukyah yang dipakai NU:
 * saat magrib di Gedung PBNU, Jakarta, tinggi hilal minimal 3° dan elongasinya
 * minimal 6,4°. Bila belum terpenuhi, bulan digenapkan 30 hari (istikmal).
 *
 * Rumus posisi Matahari & Bulan: Jean Meeus, Astronomical Algorithms (bab 25 & 47).
 * Semua waktu dalam Julian Day (UT).
 */
class Hilal
{
    protected const LINTANG = -6.1903;

    protected const BUJUR = 106.8472;

    protected const TINGGI_MINIMAL = 3.0;

    protected const ELONGASI_MINIMAL = 6.4;

    /** Rata-rata panjang satu bulan (hari). */
    protected const LUNASI = 29.530588861;

    /** Ijtima (bulan baru) no. 0 = 6 Januari 2000 = awal Syawal 1420 H. */
    protected const IJTIMA_0 = 2451550.09766;

    protected const BULAN_0 = 1420 * 12 + 9;

    /** Suku bujur Bulan: [D, M, M', F, sin (1e-6 derajat), cos jarak (meter)]. */
    protected const BUJUR_BULAN = [
        [0, 0, 1, 0, 6288774, -20905355], [2, 0, -1, 0, 1274027, -3699111], [2, 0, 0, 0, 658314, -2955968],
        [0, 0, 2, 0, 213618, -569925], [0, 1, 0, 0, -185116, 48888], [0, 0, 0, 2, -114332, -3149],
        [2, 0, -2, 0, 58793, 246158], [2, -1, -1, 0, 57066, -152138], [2, 0, 1, 0, 53322, -170733],
        [2, -1, 0, 0, 45758, -204586], [0, 1, -1, 0, -40923, -129620], [1, 0, 0, 0, -34720, 108743],
        [0, 1, 1, 0, -30383, 104755], [2, 0, 0, -2, 15327, 10321], [0, 0, 1, 2, -12528, 0],
        [0, 0, 1, -2, 10980, 79661], [4, 0, -1, 0, 10675, -34782], [0, 0, 3, 0, 10034, -23210],
        [4, 0, -2, 0, 8548, -21636], [2, 1, -1, 0, -7888, 24208], [2, 1, 0, 0, -6766, 30824],
        [1, 0, -1, 0, -5163, -8379], [1, 1, 0, 0, 4987, -16675], [2, -1, 1, 0, 4036, -12831],
        [2, 0, 2, 0, 3994, -10445], [4, 0, 0, 0, 3861, -11650], [2, 0, -3, 0, 3665, 14403],
        [0, 1, -2, 0, -2689, -7003], [2, 0, -1, 2, -2602, 0], [2, -1, -2, 0, 2390, 10056],
        [1, 0, 1, 0, -2348, 6322], [2, -2, 0, 0, 2236, -9884], [0, 1, 2, 0, -2120, 5751],
        [0, 2, 0, 0, -2069, 0], [2, -2, -1, 0, 2048, -4950], [2, 0, 1, -2, -1773, 4130],
        [2, 0, 0, 2, -1595, 0], [4, -1, -1, 0, 1215, -3958], [0, 0, 2, 2, -1110, 0],
    ];

    /** Suku lintang Bulan: [D, M, M', F, sin (1e-6 derajat)]. */
    protected const LINTANG_BULAN = [
        [0, 0, 0, 1, 5128122], [0, 0, 1, 1, 280602], [0, 0, 1, -1, 277693], [2, 0, 0, -1, 173237],
        [2, 0, -1, 1, 55413], [2, 0, -1, -1, 46271], [2, 0, 0, 1, 32573], [0, 0, 2, 1, 17198],
        [2, 0, 1, -1, 9266], [0, 0, 2, -1, 8822], [2, -1, 0, -1, 8216], [2, 0, -2, -1, 4324],
        [2, 0, 1, 1, 4200], [2, 1, 0, -1, -3359], [2, -1, -1, 1, 2463], [2, -1, 0, 1, 2211],
        [2, -1, -1, -1, 2065], [0, 1, -1, -1, -1870], [4, 0, -1, -1, 1828], [0, 1, 0, 1, -1794],
        [0, 0, 0, 3, -1749], [0, 1, -1, 1, -1565], [1, 0, 0, 1, -1491], [0, 1, 1, 1, -1475],
        [0, 1, 1, -1, -1410], [0, 1, 0, -1, -1344], [1, 0, 0, -1, -1335], [0, 0, 3, 1, 1107],
    ];

    /** Nomor urut bulan (tahun × 12 + bulan − 1) yang kira-kira memuat hari ini. */
    public static function perkiraan(int $hari): int
    {
        return (int) floor(($hari - self::IJTIMA_0) / self::LUNASI) + self::BULAN_0;
    }

    /** Hari (Julian Day Number) jatuhnya tanggal 1 bulan ini menurut hisab. */
    public static function awalBulan(int $urutan): int
    {
        $ijtima = self::ijtima($urutan - self::BULAN_0);

        // Magrib pertama setelah ijtima.
        $hari = (int) floor($ijtima + 7 / 24 + 0.5);
        if (self::magrib($hari) < $ijtima) {
            $hari++;
        }

        $hilal = self::saatMagrib($hari);
        $terlihat = $hilal['tinggi'] >= self::TINGGI_MINIMAL && $hilal['elongasi'] >= self::ELONGASI_MINIMAL;

        return $hari + ($terlihat ? 1 : 2);
    }

    /** @return array{tinggi: float, elongasi: float} posisi hilal (derajat) saat magrib di Jakarta */
    public static function saatMagrib(int $hari): array
    {
        $jd = self::magrib($hari);
        $matahari = self::matahari($jd);
        $bulan = self::bulan($jd);

        $elongasi = rad2deg(acos(
            cos(deg2rad($bulan['lintang'])) * cos(deg2rad($bulan['bujur'] - $matahari['bujur']))
        ));

        // Tinggi dari permukaan bumi (paralaks), ditambah pembiasan udara.
        $tinggi = self::tinggi($jd, $bulan['bujur'], $bulan['lintang']);
        $tinggi -= rad2deg(asin(6378.14 / $bulan['jarak'])) * cos(deg2rad($tinggi));
        $tinggi += 1.02 / tan(deg2rad($tinggi + 10.3 / ($tinggi + 5.11))) / 60;

        return ['tinggi' => $tinggi, 'elongasi' => $elongasi];
    }

    /** Saat bujur Bulan sama dengan bujur Matahari. */
    protected static function ijtima(int $nomor): float
    {
        $jd = self::IJTIMA_0 + self::LUNASI * $nomor;

        for ($i = 0; $i < 6; $i++) {
            $selisih = self::bulan($jd)['bujur'] - self::matahari($jd)['bujur'];
            $jd -= (self::putar($selisih + 180) - 180) / 12.19;
        }

        return $jd;
    }

    /** Saat Matahari terbenam di Jakarta pada hari itu. */
    protected static function magrib(int $hari): float
    {
        $jd = $hari + (17.85 - 7 - 12) / 24;

        for ($i = 0; $i < 4; $i++) {
            $jd += (self::tinggi($jd, self::matahari($jd)['bujur'], 0) + 0.8333) / 360;
        }

        return $jd;
    }

    /** Tinggi benda langit dari Jakarta (tanpa paralaks & pembiasan), dalam derajat. */
    protected static function tinggi(float $jd, float $bujur, float $lintang): float
    {
        $t = ($jd - 2451545) / 36525;
        $e = deg2rad(23.43929 - 0.0130042 * $t + 0.00256 * cos(deg2rad(125.04 - 1934.136 * $t)));
        $l = deg2rad($bujur);
        $b = deg2rad($lintang);
        $p = deg2rad(self::LINTANG);

        $rekta = atan2(sin($l) * cos($e) - tan($b) * sin($e), cos($l));
        $deklinasi = asin(sin($b) * cos($e) + cos($b) * sin($e) * sin($l));
        $sudutWaktu = deg2rad(280.46061837 + 360.98564736629 * ($jd - 2451545) + self::BUJUR) - $rekta;

        return rad2deg(asin(sin($p) * sin($deklinasi) + cos($p) * cos($deklinasi) * cos($sudutWaktu)));
    }

    /** @return array{bujur: float} */
    protected static function matahari(float $jd): array
    {
        $t = self::abad($jd);
        $m = deg2rad(357.52911 + 35999.05029 * $t - 0.0001537 * $t * $t);

        $pusat = (1.914602 - 0.004817 * $t) * sin($m) + (0.019993 - 0.000101 * $t) * sin(2 * $m) + 0.000289 * sin(3 * $m);
        $omega = deg2rad(125.04 - 1934.136 * $t);

        return ['bujur' => self::putar(280.46646 + 36000.76983 * $t + 0.0003032 * $t * $t + $pusat - 0.00569 - 0.00478 * sin($omega))];
    }

    /** @return array{bujur: float, lintang: float, jarak: float} jarak dalam km */
    protected static function bulan(float $jd): array
    {
        $t = self::abad($jd);
        $l = 218.3164477 + 481267.88123421 * $t - 0.0015786 * $t * $t;
        $d = deg2rad(297.8501921 + 445267.1114034 * $t - 0.0018819 * $t * $t);
        $m = deg2rad(357.5291092 + 35999.0502909 * $t - 0.0001536 * $t * $t);
        $n = deg2rad(134.9633964 + 477198.8675055 * $t + 0.0087414 * $t * $t);
        $f = deg2rad(93.272095 + 483202.0175233 * $t - 0.0036539 * $t * $t);
        $e = 1 - 0.002516 * $t;
        $a1 = deg2rad(119.75 + 131.849 * $t);
        $a2 = deg2rad(53.09 + 479264.29 * $t);
        $a3 = deg2rad(313.45 + 481266.484 * $t);

        $bujur = 3958 * sin($a1) + 1962 * sin(deg2rad($l) - $f) + 318 * sin($a2);
        $lintang = -2235 * sin(deg2rad($l)) + 382 * sin($a3) + 175 * sin($a1 - $f) + 175 * sin($a1 + $f)
            + 127 * sin(deg2rad($l) - $n) - 115 * sin(deg2rad($l) + $n);
        $jarak = 385000560;

        foreach (self::BUJUR_BULAN as [$kd, $km, $kn, $kf, $sin, $cos]) {
            $sudut = $kd * $d + $km * $m + $kn * $n + $kf * $f;
            $bujur += $sin * $e ** abs($km) * sin($sudut);
            $jarak += $cos * $e ** abs($km) * cos($sudut);
        }

        foreach (self::LINTANG_BULAN as [$kd, $km, $kn, $kf, $sin]) {
            $lintang += $sin * $e ** abs($km) * sin($kd * $d + $km * $m + $kn * $n + $kf * $f);
        }

        // Nutasi, supaya sebanding dengan bujur tampak Matahari.
        $nutasi = -0.00478 * sin(deg2rad(125.04 - 1934.136 * $t));

        return [
            'bujur' => self::putar($l + $bujur / 1e6 + $nutasi),
            'lintang' => $lintang / 1e6,
            'jarak' => $jarak / 1000,
        ];
    }

    /** Abad Julian sejak J2000 dalam waktu dinamis (UT + 70 detik). */
    protected static function abad(float $jd): float
    {
        return ($jd + 70 / 86400 - 2451545) / 36525;
    }

    protected static function putar(float $derajat): float
    {
        return $derajat - 360 * floor($derajat / 360);
    }
}
