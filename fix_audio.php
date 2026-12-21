<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$amalan = App\Models\Amalan::where('slug', 'allah-robbuna-allah-hasbuna')->first();
$amalan->audio_url = '/wp-content/uploads/2025/02/Dzikir-Allah-Robbuna-Allah-Hasbuna.mp3';
$amalan->save();
echo "Updated: " . $amalan->audio_url . PHP_EOL;
