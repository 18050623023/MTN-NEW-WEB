<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LiveResource\Pages;
use App\Models\Live;
use App\Support\Youtube;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;

class LiveResource extends Resource
{
    protected static ?string $model = Live::class;

    protected static ?string $slug = 'live';

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 6;

    protected static ?string $modelLabel = 'live';

    protected static ?string $pluralModelLabel = 'live';

    protected static ?string $navigationLabel = 'Live';

    public static function form(Form $form): Form
    {
        return $form->columns(1)->schema([
            Forms\Components\TextInput::make('title')->label('Judul')->placeholder('Contoh: Dzikir Malam Jumat')->required()->maxLength(150),
            Forms\Components\TextInput::make('youtube_url')
                ->label('Link live YouTube')
                ->placeholder('https://www.youtube.com/live/…')
                ->required()
                ->maxLength(255)
                ->rule(fn () => function (string $attribute, $value, $fail) {
                    if (Youtube::id($value) === null) {
                        $fail('Link ini tidak dikenali. Buka siarannya di YouTube, tekan Bagikan, lalu salin linknya.');
                    }
                }),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->description('Yang terbaru tampil paling atas di halaman Live. Yang lama otomatis menjadi siaran sebelumnya.')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul')->weight(FontWeight::Bold)->searchable()->wrap()
                    ->description(fn (Live $record) => $record->youtube_url),
                Tables\Columns\TextColumn::make('created_at')->label('Ditambahkan')->dateTime('j F Y, H.i'),
            ])
            ->modifyQueryUsing(fn ($query) => $query->latest('id'))
            ->emptyStateHeading('Belum ada live')
            ->actions([
                Tables\Actions\EditAction::make()->modalWidth('lg'),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageLives::route('/'),
        ];
    }
}
