<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\DzikurKalenderController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\LiveController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PrayerTimeController;
use App\Http\Controllers\QuranController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SlugController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/clear-cache', function () {
    \Artisan::call('cache:clear');
    \Artisan::call('config:clear');
    \Artisan::call('view:clear');
    \Artisan::call('route:clear');
    return 'Cache cleared';
})->name('clear.cache');

Route::get('/', HomeController::class)->name('home');
Route::get('/cari', SearchController::class)->name('search');
Route::view('/tersimpan', 'pages.saved')->name('saved');
Route::get('/tentang', AboutController::class)->name('about');
Route::get('/kalender', KalenderController::class)->name('kalender');
Route::get('/event', [EventController::class, 'index'])->name('event');
Route::get('/event/{event}/kalender', [EventController::class, 'kalender'])->whereNumber('event')->name('event.kalender');
Route::get('/event/{event}', [EventController::class, 'show'])->whereNumber('event')->name('event.show');
Route::get('/live/status', [LiveController::class, 'status']);
Route::get('/live/{live?}', [LiveController::class, 'index'])->whereNumber('live')->name('live');
Route::get('/quran', [QuranController::class, 'index'])->name('quran');
Route::get('/quran/{nomor}', [QuranController::class, 'surat'])->whereNumber('nomor')->name('quran.surat');
Route::get('/baca-pdf/{slug}', PdfController::class)->name('pdf');

// Serve worker PDF.js dengan MIME yang benar (beberapa server mengirim .js
// sebagai application/x-javascript yang ditolak browser untuk module worker).
Route::get('/pdf-worker', function () {
    $files = glob(public_path('build/assets/pdf.worker.min-*.js'));
    rsort($files);
    $file = $files[0] ?? null;
    abort_unless($file && is_file($file), 404);

    return response()->file($file, ['Content-Type' => 'text/javascript', 'Cache-Control' => 'public, max-age=2592000, immutable']);
})->name('pdf.worker');
Route::get('/{amalan}/kalender', DzikurKalenderController::class)->name('dzikir.kalender');
Route::get('/install', InstallController::class)->name('install');
Route::get('/adzan-sekarang', [PrayerTimeController::class, 'now'])->name('adzan.now');

/*
| Download proxy (bypass CORS)
*/
Route::get('/download/audio/{id}', [DownloadController::class, 'audio'])->name('download.audio');

/*
| Admin routes (database import/export)
*/
Route::get('/admin/import-db', [DatabaseController::class, 'importForm'])->name('admin.import-db.form');
Route::post('/admin/import-db', [DatabaseController::class, 'import'])->name('admin.import-db.process');
Route::get('/admin/export-db', [DatabaseController::class, 'export'])->name('admin.export-db');

/*
| Semua alamat lain (/wirid, /doa-arofah, /category/doa dari web lama, dst.)
| ditangani SlugController.
*/
Route::fallback(SlugController::class);
