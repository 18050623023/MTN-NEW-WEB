<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocationResource\Pages;
use App\Models\Location;
use Filament\Support\Enums\FontWeight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'lokasi pondok';

    protected static ?string $pluralModelLabel = 'lokasi pondok';

    protected static ?string $navigationLabel = 'Lokasi pondok';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('name')->label('Nama pondok / majelis')->required()->maxLength(150),
                Forms\Components\Textarea::make('address')->label('Alamat lengkap')->required()->rows(3),
                Forms\Components\TextInput::make('maps_url')
                    ->label('Link Google Maps (opsional)')
                    ->helperText('Kosongkan untuk memakai pencarian alamat otomatis.')
                    ->url()
                    ->maxLength(500),
                Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama')->weight(FontWeight::Bold)->searchable(),
                Tables\Columns\TextColumn::make('address')->label('Alamat')->wrap()->limit(90),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLocations::route('/'),
            'create' => Pages\CreateLocation::route('/create'),
            'edit' => Pages\EditLocation::route('/{record}/edit'),
        ];
    }
}
