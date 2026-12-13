<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HariBesarResource\Pages;
use App\Models\HariBesar;
use App\Support\Hijri;
use App\Support\Kalender;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;

class HariBesarResource extends Resource
{
    protected static ?string $model = HariBesar::class;

    protected static ?string $slug = 'hari-besar';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'hari besar';

    protected static ?string $pluralModelLabel = 'hari besar';

    protected static ?string $navigationLabel = 'Hari besar';

    public static function form(Form $form): Form
    {
        return $form->columns(2)->schema([
            Forms\Components\TextInput::make('name')->label('Nama')->placeholder('Contoh: Haul Sang Sakaguru')->required()->maxLength(150)->columnSpanFull(),
            Forms\Components\Radio::make('calendar')
                ->label('Mengikuti kalender')
                ->options(['hijriah' => 'Hijriah (PBNU)', 'masehi' => 'Masehi'])
                ->default('hijriah')
                ->inline()
                ->inlineLabel(false)
                ->required()
                ->live()
                ->columnSpanFull(),
            Forms\Components\Select::make('day')
                ->label('Tanggal')
                ->options(fn (Get $get) => array_combine(range(1, 31), range(1, 31)) + ($get('calendar') === 'masehi' ? [] : [HariBesar::RABU_TERAKHIR => 'Rabu terakhir']))
                ->required(),
            Forms\Components\Select::make('month')
                ->label('Bulan')
                ->options(fn (Get $get) => $get('calendar') === 'masehi' ? Hijri::BULAN_MASEHI : Hijri::MONTHS)
                ->required(),
            Forms\Components\TextInput::make('days')->label('Lamanya')->suffix('hari')->numeric()->minValue(1)->maxValue(30)->default(1)->required(),
            Forms\Components\Select::make('amalan_id')
                ->label('Amalan terkait (opsional)')
                ->relationship('amalan', 'title')
                ->searchable()
                ->preload(),
            Forms\Components\TextInput::make('description')->label('Keterangan singkat (opsional)')->maxLength(200)->columnSpanFull(),
            Forms\Components\Toggle::make('is_published')->label('Tampilkan di website')->default(true)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->description('Tanggal Masehinya dihitung otomatis tiap tahun mengikuti kalender PBNU.')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama')->weight(FontWeight::Bold)->searchable()
                    ->description(fn (HariBesar $record) => $record->tanggal()),
                Tables\Columns\TextColumn::make('jatuh')->label('Jatuh berikutnya')
                    ->state(fn (HariBesar $record) => ($tanggal = Kalender::berikutnya($record)) ? Hijri::labelMasehi($tanggal) : '-'),
                Tables\Columns\TextColumn::make('amalan.title')->label('Amalan')->placeholder('-')->toggleable(),
                Tables\Columns\ToggleColumn::make('is_published')->label('Tampil'),
            ])
            ->modifyQueryUsing(fn ($query) => $query->orderBy('calendar')->orderBy('month')->orderBy('day'))
            ->paginated(false)
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageHariBesar::route('/'),
        ];
    }
}
