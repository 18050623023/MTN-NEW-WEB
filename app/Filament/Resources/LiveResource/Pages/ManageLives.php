<?php

namespace App\Filament\Resources\LiveResource\Pages;

use App\Filament\Resources\LiveResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageLives extends ManageRecords
{
    protected static string $resource = LiveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah live')->modalWidth('lg'),
        ];
    }
}
