<?php

namespace App\Console\Commands;

use App\Models\Amalan;
use Illuminate\Console\Command;

class UpdateAmalanReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-amalan-reminder {slug} {time} {duration=30}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update amalan reminder time and duration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $slug = $this->argument('slug');
        $time = $this->argument('time');
        $duration = $this->argument('duration');

        $amalan = Amalan::where('slug', $slug)->first();

        if (!$amalan) {
            $this->error("Amalan dengan slug '{$slug}' tidak ditemukan.");
            return 1;
        }

        $amalan->update([
            'reminder_time' => $time,
            'reminder_duration' => (int)$duration,
        ]);

        $this->info("✓ Berhasil update: {$amalan->title}");
        $this->info("  Waktu: {$time} (durasi {$duration} menit)");

        return 0;
    }
}
