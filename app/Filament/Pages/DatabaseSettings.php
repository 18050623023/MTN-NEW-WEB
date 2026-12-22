<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DatabaseSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-server-stack';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Import/Export Database';

    protected static ?string $title = 'Import/Export Database';

    protected static string $view = 'filament.pages.database-settings';

    public ?array $data = [];

    public function mount(): void
    {
        // Pre-fill form data
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Export Database')
                    ->icon('heroicon-o-arrow-up-circle')
                    ->schema([
                        Forms\Components\Placeholder::make('export_info')
                            ->label('Export Database')
                            ->content('Unduh backup database saat ini ke komputer Anda. File SQL ini berisi semua data amalan, kategori, pengaturan, dan lainnya.')
                            ->markdown(),
                        Action::make('export')
                            ->label('Download Backup SQL')
                            ->icon('heroicon-o-download')
                            ->color('primary')
                            ->requiresConfirmation()
                            ->modalDescription('Apakah Anda yakin ingin mendownload backup database?')
                            ->action(fn () => redirect()->to(route('admin.export-db'))),
                    ]),

                Forms\Components\Section::make('Import Database')
                    ->icon('heroicon-o-arrow-down-circle')
                    ->schema([
                        Forms\Components\Placeholder::make('import_info')
                            ->label('Import Database')
                            ->content('Upload file SQL (backup dari hosting lama) untuk mengganti data saat ini. **PERINGATAN:** Data yang sudah ada akan ditimpa!')
                            ->markdown(),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('sql_file')
                                ->label('File SQL')
                                ->placeholder('Pilih file SQL backup')
                                ->required(),
                        ]),
                        Action::make('import')
                            ->label('Import Database')
                            ->icon('heroicon-o-upload')
                            ->color('danger')
                            ->requiresConfirmation()
                            ->modalDescription('Apakah Anda yakin? Data hosting saat ini akan ditimpa dengan data dari file SQL.')
                            ->action(fn () => redirect()->to(route('admin.import-db.form'))),
                    ]),

                Forms\Components\Section::make('Catatan Keamanan')
                    ->icon('heroicon-o-shield-exclamation')
                    ->schema([
                        Forms\Components\Placeholder::make('warning')
                            ->content('• Backup database sebelum import
• Pastikan struktur database sama (MySQL/MariaDB)
• Clear cache Laravel setelah import:
  `php artisan config:clear && php artisan cache:clear && php artisan view:clear && php artisan route:clear`')
                            ->markdown(),
                    ]),
            ]);
    }

    public function save(): void
    {
        // Not used for this page
    }
}
