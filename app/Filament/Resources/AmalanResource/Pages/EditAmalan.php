<?php

namespace App\Filament\Resources\AmalanResource\Pages;

use App\Filament\Resources\AmalanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAmalan extends EditRecord
{
    protected static string $resource = AmalanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('lihat')
                ->label('Lihat di website')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn () => $this->record->url())
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }
}
