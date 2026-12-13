<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Live;
use App\Support\Youtube;

class LiveController extends Controller
{
    /** /live menampilkan siaran terbaru; /live/{live} memutar salah satu siaran sebelumnya. */
    public function index(?Live $live = null)
    {
        $semua = Live::query()->latest('id')->limit(13)->get();
        $utama = $live?->exists ? $live : $semua->first();

        return view('pages.live', [
            'utama' => $utama,
            'sedangLive' => $utama && $utama->is($semua->first()) && Youtube::sedangLive($utama->youtubeId()),
            'lainnya' => $semua->reject(fn (Live $l) => $l->is($utama))->take(12),
            'berikutnya' => Event::query()->published()->where('starts_at', '>', now())->orderBy('starts_at')->first(),
        ]);
    }

    /** Untuk titik merah di menu (lihat resources/js/app.js). */
    public function status()
    {
        $terbaru = Live::query()->latest('id')->first();

        return ['live' => $terbaru !== null && Youtube::sedangLive($terbaru->youtubeId())];
    }
}
