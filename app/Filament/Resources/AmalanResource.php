<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AmalanResource\Pages;
use App\Models\Amalan;
use App\Support\Hijri;
use Filament\Support\Enums\FontWeight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class AmalanResource extends Resource
{
    protected static ?string $model = Amalan::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'amalan';

    protected static ?string $pluralModelLabel = 'amalan';

    protected static ?string $navigationLabel = 'Amalan';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([

                Forms\Components\Section::make('Informasi amalan')->columns(2)->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->maxLength(200)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                            if ($operation === 'create') {
                                $set('slug', Str::slug((string) $state));
                            }
                        })
                        ->columnSpanFull(),
                    Forms\Components\Select::make('category_id')
                        ->label('Kategori')
                        ->relationship('category', 'name')
                        ->required()
                        ->preload(),
                    Forms\Components\TextInput::make('subtitle')
                        ->label('Keterangan singkat')
                        ->placeholder('mis. Pagi & petang, Bulan Rajab')
                        ->maxLength(100),
                    Forms\Components\Textarea::make('intro')
                        ->label('Pengantar / tata cara')
                        ->helperText('Opsional. Tampil di atas teks amalan, mis. waktu & cara mengamalkan.')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

                Forms\Components\Section::make('Teks amalan')
                    ->description('Ketik ulang isi amalan per baris/bagian: teks Arab, latin, dan arti. Jika masih kosong, pengunjung akan melihat PDF.')
                    ->schema([
                        Forms\Components\Repeater::make('lines')
                            ->label('')
                            ->relationship()
                            ->orderColumn('sort_order')
                            ->schema([
                                Forms\Components\TextInput::make('heading')
                                    ->label('Judul bagian (opsional)')
                                    ->placeholder('mis. Bacaan pembuka'),
                                Forms\Components\Textarea::make('arabic')
                                    ->label('Teks Arab')
                                    ->rows(3)
                                    ->extraInputAttributes([
                                        'dir' => 'rtl',
                                        'lang' => 'ar',
                                        'style' => "font-family: 'Amiri', 'Traditional Arabic', serif; font-size: 1.6rem; line-height: 2.1;",
                                    ]),
                                Forms\Components\Textarea::make('latin')
                                    ->label('Latin')
                                    ->rows(2),
                                Forms\Components\Textarea::make('translation')
                                    ->label('Arti')
                                    ->rows(2),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('repeat')
                                        ->label('Dibaca berapa kali')
                                        ->numeric()
                                        ->minValue(1)
                                        ->suffix('×'),
                                    Forms\Components\TextInput::make('note')
                                        ->label('Catatan kecil')
                                        ->placeholder('mis. dibaca setelah sholat'),
                                ]),
                            ])
                            ->itemLabel(fn (array $state): ?string => filled($state['heading'] ?? null)
                                ? $state['heading']
                                : (Str::limit((string) ($state['latin'] ?? ''), 60) ?: 'Baris baru'))
                            ->addActionLabel('Tambah baris')
                            ->collapsible()
                            ->collapsed(fn (?Amalan $record) => $record?->lines()->count() > 20)
                            ->cloneable()
                            ->reorderableWithButtons()
                            ->defaultItems(0),
                    ]),
            ]),

            Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([

                Forms\Components\Section::make('Pengingat dzikir')->schema([
                    Forms\Components\TextInput::make('reminder_time')
                        ->label('Waktu pengingat (HH:MM)')
                        ->placeholder('18:00')
                        ->helperText('Format 24 jam. Kosongkan jika tidak ada pengingat.')
                        ->maxLength(5)
                        ->regex('/^([0-1]\d|2[0-3]):([0-5]\d)$/')
                        ->validationMessages([
                            'regex' => 'Format waktu harus HH:MM (mis. 18:00)',
                        ]),
                    Forms\Components\TextInput::make('reminder_duration')
                        ->label('Durasi (menit)')
                        ->numeric()
                        ->minValue(1)
                        ->placeholder('30')
                        ->helperText('Contoh: 30 menit untuk dzikir dari 18:00-18:30'),
                ]),

                Forms\Components\Section::make('Tampilan')->schema([
                    Forms\Components\Toggle::make('is_published')
                        ->label('Tampilkan di website')
                        ->default(true),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Jadikan amalan pilihan di beranda'),
                    Forms\Components\Select::make('hijri_month')
                        ->label('Amalan bulan (Hijriah)')
                        ->helperText('Otomatis tampil di beranda saat bulan ini tiba.')
                        ->options(Hijri::MONTHS)
                        ->placeholder('Tidak terkait bulan'),
                    Forms\Components\TextInput::make('counter_target')
                        ->label('Target penghitung tasbih')
                        ->numeric()
                        ->minValue(1)
                        ->placeholder('33')
                        ->suffix('×'),
                    Forms\Components\TextInput::make('slug')
                        ->label('Alamat (slug)')
                        ->prefix('/')
                        ->required()
                        ->alphaDash()
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('sort_order')
                        ->label('Urutan')
                        ->numeric()
                        ->default(0),
                ]),

                Forms\Components\Section::make('File PDF & audio')->schema([
                    Forms\Components\FileUpload::make('pdf_file')
                        ->label('Unggah PDF')
                        ->disk('uploads')
                        ->directory('pdf')
                        ->mimeTypeMap(['pdf' => 'application/pdf'])
                        ->acceptedFileTypes(['application/pdf', 'application/x-pdf'])
                        ->maxSize(65536)
                        ->getUploadedFileNameForStorageUsing(function (UploadedFile $file): string {
                            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                            $base = Str::limit($base ?: 'amalan', 80, '');
                            return $base.'-'.Str::lower(Str::random(8)).'.pdf';
                        })
                        ->downloadable()
                        ->openable(),
                    Forms\Components\TextInput::make('pdf_url')
                        ->label('atau link PDF')
                        ->helperText('Link PDF dari web lama atau Google Drive. Dipakai bila tidak ada PDF yang diunggah.')
                        ->maxLength(500),
                    Forms\Components\FileUpload::make('audio_file')
                        ->label('Unggah audio (MP3)')
                        ->disk('uploads')
                        ->directory('audio')
                        ->preserveFilenames()
                        ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/mp4', 'audio/x-m4a', 'audio/aac', 'audio/ogg', 'audio/wav', 'audio/x-wav'])
                        ->maxSize(65536)
                        ->downloadable(),
                    Forms\Components\TextInput::make('audio_url')
                        ->label('atau link audio')
                        ->maxLength(500),
                ]),

                Forms\Components\Section::make('Statistik')
                    ->hidden(fn (?Amalan $record) => $record === null)
                    ->schema([
                        Forms\Components\Placeholder::make('views')
                            ->label('Dibuka')
                            ->content(fn (?Amalan $record) => number_format((int) $record?->views, 0, ',', '.').' kali'),
                        Forms\Components\Placeholder::make('legacy')
                            ->label('Alamat di web lama')
                            ->content(fn (?Amalan $record) => $record?->legacy_slug ? '/'.$record->legacy_slug : '-'),
                    ]),
            ]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->description(fn (Amalan $record) => $record->subtitle),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('lines_count')
                    ->label('Baris teks')
                    ->counts('lines')
                    ->badge()
                    ->color(fn (int $state) => $state > 0 ? 'success' : 'warning')
                    ->formatStateUsing(fn (int $state) => $state > 0 ? $state.' baris' : 'Masih PDF'),
                Tables\Columns\IconColumn::make('punya_audio')
                    ->label('Audio')
                    ->boolean()
                    ->getStateUsing(fn (Amalan $record) => $record->hasAudio()),
                Tables\Columns\TextColumn::make('views')
                    ->label('Dibuka')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('Tampil'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('diketik')
                    ->label('Teks sudah diketik')
                    ->queries(
                        true: fn (Builder $query) => $query->has('lines'),
                        false: fn (Builder $query) => $query->doesntHave('lines'),
                    ),
            ])
            ->actions([
                Tables\Actions\Action::make('lihat')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Amalan $record) => $record->url())
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAmalans::route('/'),
            'create' => Pages\CreateAmalan::route('/create'),
            'edit' => Pages\EditAmalan::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'subtitle'];
    }
}
