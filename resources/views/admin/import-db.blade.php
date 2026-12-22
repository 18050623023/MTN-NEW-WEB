<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Database - Majelis Tasbih Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>[x-cloak]{display:none !important;}</style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Import Database</h1>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <strong class="font-bold">Berhasil!</strong> <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <strong class="font-bold">Error!</strong> <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.import-db.process') }}" method="POST" enctype="multipart/form-data" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pilih file SQL (.sql)</label>
                    <input type="file" name="sql_file" accept=".sql,.txt" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    <p class="text-gray-500 text-xs mt-2">Ukuran maksimal: 5MB</p>
                </div>

                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="text-blue-800 font-bold text-sm mb-2">ℹ️ Cara pakai:</h3>
                    <ol class="list-decimal list-inside text-blue-700 text-xs space-y-1">
                        <li>Export database dari local/hosting lama via phpMyAdmin</li>
                        <li>Pilih file SQL yang sudah diekspor</li>
                        <li>Klik "Import Database"</li>
                        <li>Clear cache Laravel setelah berhasil</li>
                    </ol>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition" :class="loading ? 'opacity-75 cursor-not-allowed' : ''" x-show="!loading">
                    Import Database
                </button>

                <button type="button" @click="window.location.href='{{ route('admin.export-db') }}'" class="w-full mt-3 bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-4 rounded-lg transition">
                    Export Database
                </button>
            </form>
        </div>

        <div class="mt-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Backup Database Tersimpan</h2>
            @php
                $backups = collect(Storage::disk('public')->files('backups'))
                    ->filter(fn($f) => str_ends_with($f, '.sql'))
                    ->sort()
                    ->reverse()
                    ->take(5);
            @endphp
            @if ($backups->isNotEmpty())
                <ul class="space-y-2">
                    @foreach ($backups as $file)
                        <li class="flex items-center justify-between bg-white border border-gray-200 rounded-lg px-4 py-2">
                            <span class="text-gray-700 text-sm">{{ basename($file) }}</span>
                            <a href="{{ asset('storage/' . $file) }}" class="text-blue-600 text-sm font-medium">Download</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 text-sm">Belum ada backup database.</p>
            @endif
        </div>
    </div>
</body>
</html>
