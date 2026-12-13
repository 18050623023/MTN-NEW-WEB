<?php

namespace App\Http\Controllers;

use App\Models\Amalan;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Install database di hosting yang tidak punya terminal.
 * Aktif hanya jika INSTALL_KEY di .env diisi, lalu buka /install?key=INSTALL_KEY.
 */
class InstallController extends Controller
{
    public function __invoke(Request $request)
    {
        $key = (string) config('mtn.install_key');

        abort_if($key === '' || ! hash_equals($key, (string) $request->query('key')), 404);

        $log = [];

        try {
            Artisan::call('migrate', ['--force' => true]);
            $log[] = trim(Artisan::output());

            $hasContent = Schema::hasTable('amalans') && Amalan::query()->exists();

            Artisan::call('db:seed', $hasContent
                ? ['--class' => AdminUserSeeder::class, '--force' => true]
                : ['--force' => true]);
            $log[] = $hasContent
                ? 'Data amalan sudah ada, hanya memastikan akun admin.'
                : 'Data awal (kategori, amalan, lokasi, pengaturan, admin) berhasil dibuat.';

            Artisan::call('optimize:clear');
            $log[] = 'Cache dibersihkan.';
            $log[] = '';
            $log[] = 'SELESAI. Sekarang kosongkan INSTALL_KEY di file .env, lalu buka /admin untuk login.';
        } catch (Throwable $e) {
            $log[] = 'GAGAL: '.$e->getMessage();
        }

        return response('<pre style="font:14px/1.6 monospace;padding:24px">'.e(implode("\n", $log)).'</pre>');
    }
}
