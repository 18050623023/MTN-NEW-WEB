<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AmalanResource;
use App\Models\Amalan;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class AmalanPerluDiketik extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Amalan yang masih berupa PDF (belum diketik jadi teks)';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Amalan::query()
                    ->with('category')
                    ->doesntHave('lines')
                    ->whereHas('category', fn ($q) => $q->where('type', 'teks'))
                    ->orderBy('category_id')
                    ->orderBy('sort_order')
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul')->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori')->badge()->color('success'),
                Tables\Columns\TextColumn::make('views')->label('Dibuka')->numeric(),
            ])
            ->actions([
                Tables\Actions\Action::make('ketik')
                    ->label('Ketik teks')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Amalan $record) => AmalanResource::getUrl('edit', ['record' => $record])),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Semua amalan sudah diketik. Alhamdulillah!');
    }
}
