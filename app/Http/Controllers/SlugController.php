<?php

namespace App\Http\Controllers;

use App\Models\Amalan;
use App\Models\Category;
use App\Models\Piwulang;
use Illuminate\Http\Request;

/**
 * Menangani alamat satu tingkat: /wirid (kategori), /doa-arofah (amalan),
 * serta alamat lama WordPress (/category/doa, /hasbi-robbbi-jalallah-2-2, ...).
 */
class SlugController extends Controller
{
    public function __invoke(Request $request)
    {
        $path = trim($request->path(), '/');

        // Alamat kategori web lama: /category/wirid -> /wirid
        if (preg_match('~^category/([A-Za-z0-9_\-]+)$~', $path, $m)) {
            return redirect('/'.$m[1], 301);
        }

        abort_unless(preg_match('~^[A-Za-z0-9_\-]+$~', $path), 404);

        if ($category = Category::query()->where('slug', $path)->first()) {
            return $category->isAudio()
                ? $this->tembang($request, $category)
                : $this->category($category);
        }

        if ($piwulang = Piwulang::query()->published()->where('slug', $path)->first()) {
            return $this->piwulang($request, $piwulang);
        }

        if ($amalan = Amalan::query()->published()->where('slug', $path)->first()) {
            return $this->amalan($request, $amalan);
        }

        if ($old = Amalan::query()->published()->where('legacy_slug', $path)->first()) {
            return redirect($old->url(), 301);
        }

        abort(404);
    }

    protected function category(Category $category)
    {
        $amalans = $category->publishedAmalans()->withCount('lines')->get();

        return view('pages.category', [
            'category' => $category,
            'amalans' => $amalans,
            'activeCategory' => $category->slug,
        ]);
    }

    protected function piwulang(Request $request, Piwulang $piwulang)
    {
        $piwulang->load(['category', 'lines']);

        $siblings = Piwulang::query()->published()
            ->ordered()->get(['id', 'title', 'slug', 'subtitle', 'category_id']);

        $index = $siblings->search(fn ($a) => $a->id === $piwulang->id);

        return view('pages.piwulang', [
            'piwulang' => $piwulang,
            'previous' => $index > 0 ? $siblings[$index - 1] : null,
            'next' => $index !== false && $index < $siblings->count() - 1 ? $siblings[$index + 1] : null,
            'others' => $siblings->reject(fn ($a) => $a->id === $piwulang->id)->take(5),
            'activeCategory' => 'piwulang',
        ]);
    }

    protected function tembang(Request $request, Category $category)
    {
        $amalans = $category->publishedAmalans()->withCount('lines')->get();

        $tracks = $amalans->filter(fn (Amalan $a) => $a->hasAudio())->values()->map(fn (Amalan $a) => [
            'id' => $a->id,
            'slug' => $a->slug,
            'title' => $a->title,
            'src' => $a->audioLink(),
            'url' => $a->url(),
            'audio_url' => $a->audioLink(),
        ]);

        $start = max(0, (int) $tracks->search(fn ($t) => $t['slug'] === $request->query('putar')));

        return view('pages.tembang', [
            'category' => $category,
            'amalans' => $amalans,
            'tracks' => $tracks->all(),
            'start' => $start,
            'activeCategory' => $category->slug,
        ]);
    }

    protected function amalan(Request $request, Amalan $amalan)
    {
        $amalan->load(['category', 'lines']);

        // Hitung jumlah dibuka (sekali per sesi).
        $seenKey = 'dibaca.'.$amalan->id;
        if (! $request->session()->has($seenKey)) {
            $request->session()->put($seenKey, true);
            Amalan::query()->whereKey($amalan->id)->increment('views');
        }

        $siblings = Amalan::query()->published()
            ->where('category_id', $amalan->category_id)
            ->ordered()->get(['id', 'title', 'slug', 'subtitle', 'category_id']);

        $index = $siblings->search(fn ($a) => $a->id === $amalan->id);

        return view('pages.amalan', [
            'amalan' => $amalan,
            'previous' => $index > 0 ? $siblings[$index - 1] : null,
            'next' => $index !== false && $index < $siblings->count() - 1 ? $siblings[$index + 1] : null,
            'others' => $siblings->reject(fn ($a) => $a->id === $amalan->id)->take(5),
            'activeCategory' => $amalan->category?->slug,
        ]);
    }
}
