<?php

use App\Models\Amalan;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

/*
| Menyiapkan database: membuat tabel, lalu mengisi data awal HANYA jika
| belum ada amalan (data yang sudah diubah lewat dashboard tidak ditimpa).
| Dipanggil otomatis oleh JALANKAN-WINDOWS.bat / jalankan-mac-linux.command.
*/
Artisan::command('mtn:siapkan', function () {
    $this->call('migrate', ['--force' => true]);

    if (Schema::hasTable('amalans') && Amalan::query()->exists()) {
        $this->call('db:seed', ['--class' => AdminUserSeeder::class, '--force' => true]);
        $this->info('Database sudah berisi data. Tidak ada yang ditimpa.');
    } else {
        $this->call('db:seed', ['--force' => true]);
        $this->info('Data awal berhasil dibuat: kategori, '.Amalan::query()->count().' amalan, lokasi pondok, pengaturan, dan akun admin.');
    }
})->purpose('Siapkan database (migrasi + data awal bila masih kosong)');

Artisan::command('mtn:info', function () {
    $url = rtrim((string) config('app.url'), '/');
    $this->newLine();
    $this->line('  <fg=green;options=bold>Website</>        '.$url);
    $this->line('  <fg=green;options=bold>Dashboard admin</> '.$url.'/admin');
    $this->line('  <fg=green;options=bold>Email admin</>     '.config('mtn.admin.email'));
    $this->line('  <fg=green;options=bold>Password awal</>   '.config('mtn.admin.password').'  (segera ganti di menu Pengguna admin)');
    $this->newLine();
    $this->line('  Perintah lain: php artisan mtn:unduh-media  (unduh PDF & MP3 dari web lama)');
})->purpose('Tampilkan alamat website, dashboard, dan akun admin');
