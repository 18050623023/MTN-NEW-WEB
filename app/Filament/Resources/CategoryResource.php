<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Support\Enums\FontWeight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'kategori';

    protected static ?string $pluralModelLabel = 'kategori';

    protected static ?string $navigationLabel = 'Kategori';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama kategori')
                    ->required()
                    ->maxLength(100)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                        if ($operation === 'create') {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),
                Forms\Components\TextInput::make('slug')
                    ->label('Alamat (slug)')
                    ->helperText('Dipakai di alamat web, mis. majelistasbihnusantara.com/wirid')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('type')
                    ->label('Jenis')
                    ->options([
                        'teks' => 'Teks (wirid, sholawat, doa)',
                        'audio' => 'Audio (tembang, dengan pemutar)',
                    ])
                    ->default('teks')
                    ->required(),
                Forms\Components\Select::make('icon')
                    ->label('Ikon')
                    ->options(Category::ICONS)
                    ->default('book')
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->label('Keterangan singkat')
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('sort_order')
                    ->label('Urutan (amalan)')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_navbar')
                    ->label('Tampil di navbar')
                    ->default(true),
                Forms\Components\TextInput::make('nav_order')
                    ->label('Urutan di navbar')
                    ->numeric()
                    ->default(0)
                    ->hidden(fn (string $operation) => $operation === 'create' || $operation === 'edit' || ! $form->getRecord()),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama')->searchable()->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('slug')->label('Alamat')->prefix('/')->color('gray'),
                Tables\Columns\TextColumn::make('type')->label('Jenis')->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'audio' ? 'Audio' : 'Teks')
                    ->color(fn (string $state) => $state === 'audio' ? 'warning' : 'success'),
                Tables\Columns\TextColumn::make('amalans_count')->label('Jumlah amalan')->counts('amalans'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->actions([
                Tables\Actions\Action::make('lihat')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Category $record) => $record->url())
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalDescription('Semua amalan di kategori ini juga akan terhapus. Lanjutkan?'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
