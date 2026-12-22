<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Export Section -->
        <x-filament-panels::section>
            <x-slot name="header">
                <h2 class="text-xl font-bold">Export Database</h2>
            </x-slot>

            <div class="space-y-3">
                <p class="text-gray-600">
                    Unduh backup database saat ini ke komputer Anda. File SQL ini berisi semua data amalan, kategori, pengaturan, dan lainnya.
                </p>

                <x-filament-panels::form action="export">
                    <x-filament-panels::form.actions :action="route('admin.export-db')">
                        <x-filament-panels::form.actions.primary>
                            <a href="{{ route('admin.export-db') }}" class="flex items-center gap-2">
                                <x-filament::icon icon="heroicon-o-download" class="h-5 w-5" />
                                Download Backup SQL
                            </a>
                        </x-filament-panels::form.actions.primary>
                    </x-filament-panels::form.actions>
                </x-filament-panels::form>
            </div>
        </x-filament-panels::section>

        <!-- Import Section -->
        <x-filament-panels::section>
            <x-slot name="header">
                <h2 class="text-xl font-bold">Import Database</h2>
            </x-slot>

            <div class="space-y-3">
                <p class="text-red-600 font-semibold">
                    ⚠️ PERINGATAN: Data hosting saat ini akan ditimpa dengan data dari file SQL!
                </p>

                <p class="text-gray-600">
                    Upload file SQL (backup dari hosting lama) untuk mengganti data saat ini. Pastikan file SQL memiliki struktur tabel yang kompatibel dengan database ini.
                </p>

                <x-filament-panels::form action="import">
                    <x-filament-panels::form.actions>
                        <a href="{{ route('admin.import-db.form') }}" class="flex w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700">
                            <x-filament::icon icon="heroicon-o-upload" class="h-5 w-5" />
                            Upload File SQL
                        </a>
                    </x-filament-panels::form.actions>
                </x-filament-panels::form>
            </div>
        </x-filament-panels::section>

        <!-- Notes Section -->
        <x-filament-panels::section>
            <x-slot name="header">
                <h2 class="text-xl font-bold">Catatan Penting</h2>
            </x-slot>

            <ul class="list-disc space-y-2 pl-5 text-gray-600">
                <li>Backup database sebelum melakukan import</li>
                <li>Pastikan struktur database sama (MySQL/MariaDB)</li>
                <li>Setelah import, clear cache Laravel:
                    <code class="block rounded bg-gray-100 px-3 py-2 font-mono text-sm mt-2">
                        php artisan config:clear<br>
                        php artisan cache:clear<br>
                        php artisan view:clear<br>
                        php artisan route:clear
                    </code>
                </li>
            </ul>
        </x-filament-panels::section>

        <!-- Recent Backups -->
        @php
            $backups = collect(Storage::disk('public')->files('backups'))
                ->filter(fn($f) => str_ends_with($f, '.sql'))
                ->sort()
                ->reverse()
                ->take(5);
        @endphp

        @if ($backups->isNotEmpty())
            <x-filament-panels::section>
                <x-slot name="header">
                    <h2 class="text-xl font-bold">Backup Tersimpan</h2>
                </x-slot>

                <ul class="space-y-2">
                    @foreach ($backups as $file)
                        <li class="flex items-center justify-between border-b border-gray-200 pb-2 last:border-0">
                            <span class="text-sm text-gray-700">{{ basename($file) }}</span>
                            <a href="{{ asset('storage/' . $file) }}" class="text-sm text-blue-600 hover:underline">
                                Download
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-filament-panels::section>
        @endif
    </div>
</x-filament-panels::page>
