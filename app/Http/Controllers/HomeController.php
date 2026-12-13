<?php

namespace App\Http\Controllers;

use App\Models\Amalan;
use App\Models\Category;
use App\Models\Setting;
use App\Support\Hijri;
use App\Support\Kalender;

class HomeController extends Controller
{
    public function __invoke()
    {
        $hijri = Hijri::date();

        $categories = Category::query()->ordered()
            ->withCount(['amalans' => fn ($q) => $q->where('is_published', true)])
            ->with(['amalans' => fn ($q) => $q->where('is_published', true)])
            ->get();

        // Amalan bulan ini (mengikuti kalender Hijriah) + amalan pilihan.
        $monthly = Amalan::query()->published()->with('category')
            ->where(fn ($q) => $q->where('hijri_month', $hijri['month'])->orWhere('is_featured', true))
            ->orderByRaw('CASE WHEN hijri_month = ? THEN 0 ELSE 1 END', [$hijri['month']])
            ->ordered()->limit(4)->get();

        // Hari besar yang tiba hari ini atau mulai magrib nanti ditonjolkan, sisanya didaftar.
        [$hariBesarIni, $hariBesar] = Kalender::mendatang()->partition(fn ($p) => $p['sisa'] <= 1);

        return view('pages.home', [
            'hariBesarIni' => $hariBesarIni,
            'hariBesar' => $hariBesar->take(3),
            'categories' => $categories,
            'monthly' => $monthly,
            'hijri' => $hijri,
            'jawa' => Hijri::jawa(),
            'hijriMonthName' => Hijri::monthName($hijri['month']),
            'photo' => Setting::photoUrl(),
        ]);
    }
}
