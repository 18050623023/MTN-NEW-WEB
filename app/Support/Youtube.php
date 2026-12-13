<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class Youtube
{
    /** Kode video dari link YouTube (watch, live, youtu.be, shorts, embed). */
    public static function id(?string $link): ?string
    {
        $pola = '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:\S*&)?v=|(?:live|embed|shorts)/))([\w-]{11})(?![\w-])~';

        return preg_match($pola, (string) $link, $m) ? $m[1] : null;
    }

    /** Apakah video ini sedang siaran langsung? Dicek ke YouTube paling sering tiap menit. */
    public static function sedangLive(string $id): bool
    {
        return Cache::remember('youtube.live.'.$id, 60, function () use ($id) {
            try {
                $halaman = Http::connectTimeout(4)->timeout(8)->get('https://www.youtube.com/watch', ['v' => $id])->body();

                return str_contains($halaman, '"isLive":true');
            } catch (Throwable) {
                return false;
            }
        });
    }
}
