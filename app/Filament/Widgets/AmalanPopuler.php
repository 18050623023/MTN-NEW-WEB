<?php

namespace App\Filament\Widgets;

use App\Models\Amalan;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class AmalanPopuler extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Paling sering dibuka';

    public function table(Table $table): Table
    {
        return $table
            ->query(Amalan::query()->with('category')->where('views', '>', 0)->orderByDesc('views'))
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul')->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('views')->label('Dibuka')->numeric(),
            ])
            ->paginated(false)
            ->modifyQueryUsing(fn ($query) => $query->limit(5))
            ->emptyStateHeading('Belum ada data kunjungan');
    }
}
