<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\Hijri;
use App\Support\Huruf;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengaturan situs';

    protected static ?string $title = 'Pengaturan situs';

    protected static ?string $slug = 'pengaturan';

    protected static string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::allAsArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('pengaturan')->tabs([
                    Forms\Components\Tabs\Tab::make('Umum')->icon('heroicon-o-home')->schema([
                        Forms\Components\TextInput::make('site_name')->label('Nama situs')->required(),
                        Forms\Components\TextInput::make('tagline')->label('Slogan singkat'),
                        Forms\Components\Textarea::make('announcement')
                            ->label('Pengumuman (opsional)')
                            ->helperText('Jika diisi, tampil sebagai pita pengumuman di bagian atas semua halaman.')
                            ->rows(2),
                        Forms\Components\DatePicker::make('hijri_ikhbar')
                            ->label('Koreksi kalender Hijriah (ikhbar PBNU)')
                            ->helperText(fn () => 'Hari ini terhitung '.Hijri::label().'. Biasanya dikosongkan saja. Bila berbeda dengan pengumuman PBNU, isi tanggal Masehi jatuhnya tanggal 1 bulan itu. Koreksi hanya berlaku untuk bulan tersebut.'),
                    ]),

                    Forms\Components\Tabs\Tab::make('Font')->icon('heroicon-o-pencil')->schema([
                        Forms\Components\Grid::make(['lg' => 2])->schema([
                            Forms\Components\Group::make([
                                $this->pilihFont('font_judul', 'Font judul', Huruf::JUDUL),
                                Forms\Components\Select::make('font_judul_tebal')
                                    ->label('Ketebalan judul')
                                    ->options(Huruf::TEBAL)
                                    ->selectablePlaceholder(false)
                                    ->required()
                                    ->live(),
                                $this->pilihFont('font_isi', 'Font tulisan biasa', Huruf::ISI),
                                $this->pilihFont('font_hias', 'Font tulisan tangan', Huruf::HIAS)
                                    ->helperText('Untuk tulisan "'.Setting::get('hero_eyebrow').'" di atas nama Sang Sakaguru (tampilan HP).'),
                                Forms\Components\Select::make('font_arab')
                                    ->label('Font Arab amalan')
                                    ->options(array_combine(Huruf::ARAB, Huruf::ARAB))
                                    ->selectablePlaceholder(false)
                                    ->required()
                                    ->live()
                                    ->helperText('Font Al-Qur\'an tidak ikut berubah, karena memakai font mushaf resmi Kemenag.'),
                                Forms\Components\Actions::make([
                                    Forms\Components\Actions\Action::make('font_bawaan')
                                        ->label('Kembalikan ke font awal')
                                        ->icon('heroicon-o-arrow-uturn-left')
                                        ->color('gray')
                                        ->action(fn (Set $set) => collect(Huruf::BAWAAN)->each(fn ($nilai, $kunci) => $set($kunci, $nilai))),
                                ]),
                            ]),
                            Forms\Components\Placeholder::make('contoh_font')
                                ->label('Contoh tampilan')
                                ->content(fn (Get $get) => view('filament.components.contoh-font', [
                                    'font' => Huruf::atur(collect(Huruf::BAWAAN)->map(fn ($nilai, $kunci) => $get($kunci))->all()),
                                    'nama' => $get('site_name'),
                                    'hias' => $get('hero_eyebrow'),
                                    'judulContoh' => $get('about_title'),
                                ])),
                        ]),
                    ]),

                    Forms\Components\Tabs\Tab::make('Beranda')->icon('heroicon-o-sparkles')->schema([
                        Forms\Components\TextInput::make('hero_eyebrow')->label('Tulisan kecil di atas nama Sang Sakaguru')->helperText('Di HP tampil sebagai tulisan tangan di atas nama Sang Sakaguru.'),
                        Forms\Components\Textarea::make('hero_title')->label('Kalimat di atas nama Sang Sakaguru (tampilan laptop)')->rows(2)->required(),
                        Forms\Components\Textarea::make('hero_text')->label('Keterangan situs')->helperText('Tidak tampil di beranda. Dipakai di hasil pencarian Google dan saat link situs dibagikan.')->rows(3),
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('sakaguru_label')->label('Label foto'),
                            Forms\Components\TextInput::make('sakaguru_name')->label('Nama Sang Sakaguru'),
                        ]),
                        Forms\Components\FileUpload::make('sakaguru_photo')
                            ->label('Foto Sang Sakaguru')
                            ->image()
                            ->imageEditor()
                            ->disk('uploads')
                            ->directory('foto')
                            ->maxSize(4096),
                    ]),

                    Forms\Components\Tabs\Tab::make('Tentang')->icon('heroicon-o-heart')->schema([
                        Forms\Components\TextInput::make('about_title')->label('Judul "Sekapur Sirih"'),
                        Forms\Components\Textarea::make('about_body')
                            ->label('Isi')
                            ->helperText('Pisahkan paragraf dengan satu baris kosong.')
                            ->rows(8),
                        Forms\Components\TextInput::make('about_closing')->label('Kalimat penutup'),
                    ]),

                    Forms\Components\Tabs\Tab::make('Media sosial & footer')->icon('heroicon-o-share')->schema([
                        Forms\Components\TextInput::make('telegram_url')->label('Link Telegram')->url(),
                        Forms\Components\TextInput::make('facebook_url')->label('Link Facebook')->url(),
                        Forms\Components\TextInput::make('instagram_url')->label('Link Instagram')->url(),
                        Forms\Components\TextInput::make('youtube_url')->label('Link YouTube')->url(),
                        Forms\Components\Textarea::make('footer_text')->label('Teks footer')->rows(2),
                        Forms\Components\TextInput::make('developer_credit')->label('Kredit pengembang (opsional)'),
                    ]),

                    Forms\Components\Tabs\Tab::make('Tampilan')->icon('heroicon-o-eye')->schema([
                        Forms\Components\Toggle::make('show_prayer_schedule')
                            ->label('Tampilkan jadwal sholat di beranda')
                            ->helperText('Nyalakan untuk menampilkan kartu jadwal adzan di bagian beranda.')
                            ->default(true),
                    ]),
                ])->persistTabInQueryString(),
            ])
            ->statePath('data');
    }

    /** Kotak pilihan font; tombol + untuk memakai font Google lain. */
    protected function pilihFont(string $kunci, string $label, array $daftar): Forms\Components\Select
    {
        return Forms\Components\Select::make($kunci)
            ->label($label)
            ->options(fn (Get $get) => Huruf::pilihan($daftar, $get($kunci)))
            ->getOptionLabelUsing(fn ($value) => Huruf::label($value))
            ->allowHtml()
            ->native(false)
            ->searchable()
            ->selectablePlaceholder(false)
            ->required()
            ->live()
            ->createOptionModalHeading('Pakai font Google lain')
            ->createOptionAction(fn (Forms\Components\Actions\Action $action) => $action
                ->tooltip('Pakai font Google lain')
                ->modalWidth('md')
                ->modalSubmitActionLabel('Pakai font ini'))
            ->createOptionForm([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama font')
                    ->placeholder('Contoh: Josefin Sans')
                    ->helperText('Lihat pilihannya di fonts.google.com, lalu tulis namanya persis seperti di sana.')
                    ->required()
                    ->rule(fn () => function (string $attribute, $value, $fail) {
                        if (Huruf::cari((string) $value) === null) {
                            $fail('Font ini tidak ditemukan di Google Fonts. Periksa lagi penulisannya.');
                        }
                    }),
            ])
            ->createOptionUsing(fn (array $data) => Huruf::cari($data['nama']));
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::put($key, $value);
        }

        Notification::make()->title('Pengaturan disimpan')->success()->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')->label('Simpan pengaturan')->submit('save'),
        ];
    }
}
