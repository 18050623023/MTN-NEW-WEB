<?php

namespace App\Filament\Resources\AmalanResource\Pages;

use App\Filament\Resources\AmalanResource;
use App\Models\Category;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListAmalans extends ListRecords
{
    protected static string $resource = AmalanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah amalan'),
        ];
    }

    /** Tab per kategori: Semua, Wirid, Sholawat, Doa, Tembang Dzikir. */
    public function getTabs(): array
    {
        $tabs = ['semua' => Tab::make('Semua')];

        foreach (Category::query()->ordered()->withCount('amalans')->get() as $category) {
            $tabs[$category->slug] = Tab::make($category->name)
                ->badge($category->amalans_count)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('category_id', $category->id));
        }

        return $tabs;
    }
}
