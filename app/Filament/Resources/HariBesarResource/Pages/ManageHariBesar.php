<?php

namespace App\Filament\Resources\HariBesarResource\Pages;

use App\Filament\Resources\HariBesarResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageHariBesar extends ManageRecords
{
    protected static string $resource = HariBesarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah hari besar'),
        ];
    }
}
