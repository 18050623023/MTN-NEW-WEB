<?php

namespace App\Console\Commands;

use App\Models\Amalan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Mengunduh PDF & MP3 dari web lama ke public/uploads, lalu menautkannya
 * ke amalan masing-masing. Jalankan di komputer lokal SEBELUM web lama
 * dimatikan:  php artisan mtn:unduh-media
 */
class UnduhMedia extends Command
{
    protected $signature = 'mtn:unduh-media {--timpa : Unduh ulang walau file sudah ada}';

    protected $description = 'Unduh file PDF & MP3 dari web WordPress lama ke folder public/uploads';

    public function handle(): int
    {
        $disk = Storage::disk('uploads');
        $amalans = Amalan::query()->where(fn ($q) => $q->whereNotNull('pdf_url')->orWhereNotNull('audio_url'))->get();

        $this->info("Memproses {$amalans->count()} amalan...");
        $ok = 0;
        $fail = 0;

        foreach ($amalans as $amalan) {
            foreach (['pdf' => 'pdf_url', 'audio' => 'audio_url'] as $type => $column) {
                $fileColumn = $type === 'pdf' ? 'pdf_file' : 'audio_file';

                if (blank($amalan->{$column}) || (filled($amalan->{$fileColumn}) && ! $this->option('timpa'))) {
                    continue;
                }

                $url = Amalan::legacyUrl($amalan->{$column});
                $target = $type.'/'.basename(parse_url($url, PHP_URL_PATH));

                try {
                    $response = Http::timeout(300)->get($url);

                    if (! $response->successful()) {
                        throw new \RuntimeException('HTTP '.$response->status());
                    }

                    $disk->put($target, $response->body());
                    $amalan->forceFill([$fileColumn => $target])->save();
                    $this->line("  ✓ {$amalan->title} ({$type})");
                    $ok++;
                } catch (Throwable $e) {
                    $this->warn("  ✗ {$amalan->title} ({$type}): {$e->getMessage()}");
                    $fail++;
                }
            }
        }

        $this->newLine();
        $this->info("Selesai: {$ok} file berhasil, {$fail} gagal.");

        return self::SUCCESS;
    }
}
