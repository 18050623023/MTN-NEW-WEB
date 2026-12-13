<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;

class ListEvents extends ListRecords
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah event'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua'),
            'mendatang' => Tab::make('Akan datang')->modifyQueryUsing(fn ($query) => $query->mendatang()),
            'lewat' => Tab::make('Sudah terlaksana')->modifyQueryUsing(fn ($query) => $query->lewat()),
        ];
    }
}
