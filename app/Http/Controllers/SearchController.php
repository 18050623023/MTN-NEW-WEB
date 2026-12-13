<?php

namespace App\Http\Controllers;

use App\Models\Amalan;
use App\Models\Category;
use App\Support\Quran;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $selected = (string) $request->query('kategori', '');

        $results = collect();
        $counts = collect();

        if (mb_strlen($q) >= 2) {
            $like = '%'.str_replace(['%', '_'], ' ', $q).'%';

            $base = Amalan::query()->published()->with('category')
                ->where(function ($w) use ($like) {
                    $w->where('title', 'like', $like)
                        ->orWhere('subtitle', 'like', $like)
                        ->orWhere('intro', 'like', $like)
                        ->orWhereHas('lines', fn ($l) => $l->where(fn ($x) => $x
                            ->where('latin', 'like', $like)
                            ->orWhere('translation', 'like', $like)
                            ->orWhere('arabic', 'like', $like)
                            ->orWhere('heading', 'like', $like)));
                });

            $all = $base->ordered()->get();
            $counts = $all->groupBy(fn (Amalan $a) => $a->category?->slug)->map->count();
            $results = $selected !== ''
                ? $all->filter(fn (Amalan $a) => $a->category?->slug === $selected)->values()
                : $all;
        }

        $surat = Quran::cari($q);

        return view('pages.search', [
            'q' => $q,
            'selected' => $selected,
            'results' => $results,
            'surat' => $selected === '' ? $surat : collect(),
            'counts' => $counts,
            'total' => $counts->sum() + $surat->count(),
            'categories' => Category::query()->ordered()->get(),
            'suggestions' => Amalan::query()->published()->orderByDesc('views')->ordered()->limit(6)->get(),
        ]);
    }
}
