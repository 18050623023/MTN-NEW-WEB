<?php

namespace App\Filament\Resources\AmalanResource\Pages;

use App\Filament\Resources\AmalanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAmalan extends CreateRecord
{
    protected static string $resource = AmalanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
