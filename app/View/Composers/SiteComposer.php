<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\Location;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class SiteComposer
{
    protected static ?Collection $categories = null;

    protected static ?Collection $locations = null;

    public function compose(View $view): void
    {
        $view->with('site', Setting::allAsArray());
        $view->with('navCategories', $this->navCategories());
        $view->with('categoryTabs', $this->categoryTabs());
        $view->with('footerLocations', $this->locations());
    }

    protected function navCategories(): Collection
    {
        if (static::$categories !== null) {
            return static::$categories;
        }

        try {
            return static::$categories = Schema::hasTable('categories')
                ? Category::query()
                    ->where(function ($q) {
                        if (Schema::hasColumn('categories', 'is_navbar')) {
                            $q->where('is_navbar', 1);
                        } else {
                            $q->whereNotIn('slug', ['piwulang-guru', 'yasin-tahlil']);
                        }
                    })
                    ->orderBy('sort_order')->orderBy('id')
                    ->withCount(['amalans' => fn ($q) => $q->where('is_published', true)])
                    ->get()
                : collect();
        } catch (Throwable) {
            return static::$categories = collect();
        }
    }

    protected function categoryTabs(): Collection
    {
        try {
            return Schema::hasTable('categories')
                ? Category::query()
                    ->whereNotIn('slug', ['yasin-tahlil'])
                    ->orderBy('sort_order')->orderBy('id')
                    ->withCount(['amalans' => fn ($q) => $q->where('is_published', true)])
                    ->get()
                : collect();
        } catch (Throwable) {
            return collect();
        }
    }

    protected function locations(): Collection
    {
        if (static::$locations !== null) {
            return static::$locations;
        }

        try {
            return static::$locations = Schema::hasTable('locations')
                ? Location::query()->ordered()->get()
                : collect();
        } catch (Throwable) {
            return static::$locations = collect();
        }
    }
}
