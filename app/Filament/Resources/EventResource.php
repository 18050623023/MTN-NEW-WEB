<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Support\Youtube;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $slug = 'event';

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'event';

    protected static ?string $pluralModelLabel = 'event';

    protected static ?string $navigationLabel = 'Event';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->columns(1)->schema([
            Forms\Components\Section::make('Berita event')->schema([
                Forms\Components\TextInput::make('title')->label('Nama event')->placeholder('Contoh: Haul Sang Sakaguru')->required()->maxLength(150),
                self::gambar('poster')
                    ->label('Gambar banner')
                    ->helperText('Paling bagus mendatar, 1600 × 900. Bila kosong, dibuatkan banner batik berisi nama dan tanggal event.'),
                Forms\Components\Textarea::make('description')
                    ->label('Isi berita / keterangan')
                    ->helperText('Pisahkan paragraf dengan satu baris kosong.')
                    ->rows(7),
                Forms\Components\Toggle::make('is_published')->label('Tampilkan di website')->default(true),
            ]),
            Forms\Components\Section::make('Jadwal')->columns(2)->schema([
                Forms\Components\DateTimePicker::make('starts_at')->label('Mulai')->seconds(false)->required(),
                Forms\Components\DateTimePicker::make('ends_at')->label('Selesai (opsional)')->seconds(false)->after('starts_at')->helperText('Bila kosong, event dianggap selesai 4 jam setelah mulai.'),
                Forms\Components\TextInput::make('place')->label('Tempat (opsional)')->maxLength(200),
                Forms\Components\TextInput::make('maps_url')->label('Link Google Maps (opsional)')->url()->maxLength(500),
                Forms\Components\Repeater::make('rundown')
                    ->label('Susunan acara (opsional)')
                    ->schema([
                        Forms\Components\TextInput::make('jam')->label('Jam')->placeholder('19.30')->maxLength(20),
                        Forms\Components\TextInput::make('acara')->label('Acara')->placeholder('Pembacaan wirid')->required()->maxLength(150)->columnSpan(['sm' => 3]),
                    ])
                    ->columns(['sm' => 4])
                    ->defaultItems(0)
                    ->addActionLabel('Tambah acara')
                    ->columnSpanFull(),
            ]),
            Forms\Components\Section::make('Video YouTube (opsional)')
                ->description('Bila diisi, videonya tampil di halaman event ini. Untuk siaran langsung, pakai menu Live.')
                ->schema([
                    Forms\Components\TextInput::make('youtube_url')
                        ->label('Link video')
                        ->placeholder('https://www.youtube.com/watch?v=…')
                        ->maxLength(255)
                        ->rule(fn () => function (string $attribute, $value, $fail) {
                            if (filled($value) && Youtube::id($value) === null) {
                                $fail('Link ini tidak dikenali. Buka videonya di YouTube, tekan Bagikan, lalu salin linknya.');
                            }
                        }),
                ]),
            Forms\Components\Section::make('Galeri foto')
                ->description('Event yang sudah lewat otomatis masuk galeri. Tambahkan foto-fotonya di sini setelah acara.')
                ->schema([
                    self::gambar('photos')
                        ->label('Foto-foto')
                        ->multiple()
                        ->maxFiles(50)
                        ->maxParallelUploads(1) // supaya urutannya sesuai pilihan
                        ->reorderable()
                        ->appendFiles()
                        ->panelLayout('grid')
                        ->helperText('Bisa pilih banyak foto sekaligus, paling banyak 50. Geser untuk mengurutkan; foto pertama menjadi sampul.'),
                ]),
        ]);
    }

    /** Foto dikecilkan di perangkat pengurus sebelum diunggah, supaya hemat kuota. */
    protected static function gambar(string $kolom): Forms\Components\FileUpload
    {
        return Forms\Components\FileUpload::make($kolom)
            ->disk('uploads')
            ->directory('event')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->imageResizeMode('contain')
            ->imageResizeTargetWidth('1600')
            ->imageResizeTargetHeight('1600')
            ->imageResizeUpscale(false)
            ->maxSize(10240);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Event')->weight(FontWeight::Bold)->searchable()->wrap()
                    ->description(fn (Event $record) => $record->tanggal().' · '.$record->jam()),
                Tables\Columns\TextColumn::make('place')->label('Tempat')->placeholder('-')->wrap()->toggleable(),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()
                    ->state(fn (Event $record) => $record->status())
                    ->color(fn (Event $record) => $record->lewat() ? 'gray' : 'primary'),
                Tables\Columns\TextColumn::make('foto')->label('Foto')
                    ->state(fn (Event $record) => count($record->photos ?? [])),
                Tables\Columns\ToggleColumn::make('is_published')->label('Tampil'),
            ])
            ->defaultSort('starts_at', 'desc')
            ->emptyStateHeading('Belum ada event')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
