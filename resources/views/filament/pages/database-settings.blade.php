<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Export Section -->
        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h2 class="text-xl font-bold mb-3">Export Database</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                Unduh backup database saat ini ke komputer Anda. File SQL ini berisi semua data amalan, kategori, pengaturan, dan lainnya.
            </p>
            <a href="{{ route('admin.export-db') }}" class="inline-flex items-center gap-2 rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Download Backup SQL
            </a>
        </div>

        <!-- Import Section -->
        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h2 class="text-xl font-bold mb-3">Import Database</h2>
            <div class="mb-4 rounded-lg bg-red-50 p-3 dark:bg-red-900/20">
                <p class="text-sm font-semibold text-red-600 dark:text-red-400">
                    ⚠️ PERINGATAN: Data hosting saat ini akan ditimpa dengan data dari file SQL!
                </p>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                Upload file SQL (backup dari hosting lama) untuk mengganti data saat ini. Pastikan file SQL memiliki struktur tabel yang kompatibel dengan database ini.
            </p>
            <a href="{{ route('admin.import-db.form') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                Upload File SQL
            </a>
        </div>

        <!-- Notes Section -->
        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h2 class="text-xl font-bold mb-3">Catatan Penting</h2>
            <ul class="list-disc space-y-2 pl-5 text-sm text-gray-600 dark:text-gray-400">
                <li>Backup database sebelum melakukan import</li>
                <li>Pastikan struktur database sama (MySQL/MariaDB)</li>
                <li>Setelah import, clear cache Laravel:
                    <pre class="mt-2 rounded bg-gray-100 px-3 py-2 text-xs font-mono dark:bg-gray-800">php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear</pre>
                </li>
            </ul>
        </div>

        <!-- Recent Backups -->
        @php
            $backups = collect(Storage::disk('public')->files('backups'))
                ->filter(fn($f) => str_ends_with($f, '.sql'))
                ->sort()
                ->reverse()
                ->take(5);
        @endphp

        @if ($backups->isNotEmpty())
            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <h2 class="text-xl font-bold mb-3">Backup Tersimpan</h2>
                <ul class="space-y-2">
                    @foreach ($backups as $file)
                        <li class="flex items-center justify-between border-b border-gray-200 pb-2 last:border-0 dark:border-gray-700">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ basename($file) }}</span>
                            <a href="{{ asset('storage/' . $file) }}" class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
                                Download
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-filament-panels::page>
