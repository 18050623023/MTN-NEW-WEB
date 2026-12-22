<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Export Section -->
        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h2 class="text-xl font-bold mb-3">Export Database</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                Download backup database hosting ini. File SQL berisi struktur dan semua data tabel.
            </p>
            <a href="{{ route('admin.export-db') }}" class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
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
                Upload file SQL (backup dari hosting lama atau local) untuk mengganti data saat ini. Pastikan struktur tabel kompatibel.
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
                <li>Backup database via phpMyAdmin sebelum import</li>
                <li>Pastikan struktur database sama (MySQL/MariaDB)</li>
                <li>Setelah import, clear cache Laravel:
                    <pre class="mt-2 rounded bg-gray-100 px-3 py-2 text-xs font-mono dark:bg-gray-800">php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear</pre>
                </li>
                <li>Jalankan seeder untuk data Yasin Tahlil Tawassul:
                    <pre class="mt-2 rounded bg-gray-100 px-3 py-2 text-xs font-mono dark:bg-gray-800">php artisan db:seed --class=YasinTahlilSeeder</pre>
                </li>
            </ul>
        </div>

        <!-- How to Export (Manual) -->
        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h2 class="text-xl font-bold mb-3">Cara Export Database (Manual)</h2>
            <ol class="list-decimal space-y-2 pl-5 text-sm text-gray-600 dark:text-gray-400">
                <li>Login phpMyAdmin hosting lama</li>
                <li>Pilih database → klik tab "Export"</li>
                <li>Pilih format: SQL → klik "Go"</li>
                <li>Simpan file SQL di komputer Anda</li>
                <li>Upload file SQL di form di atas</li>
            </ol>
        </div>
    </div>
</x-filament-panels::page>
