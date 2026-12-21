<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$amalan = App\Models\Amalan::where('slug', 'dzikir-pagi-petang')->first();
echo "Title: " . $amalan->title . PHP_EOL;
echo "Lines count: " . $amalan->lines->count() . PHP_EOL;
echo "PDF: " . ($amalan->pdfLink() ? 'ada' : 'tidak ada') . PHP_EOL;

$hasText = $amalan->lines->isNotEmpty();
$pdf = $amalan->pdfLink();
$kitab = $pdf && ! $hasText;
$dua = $pdf && $hasText;

echo "hasText: " . ($hasText ? 'true' : 'false') . PHP_EOL;
echo "kitab: " . ($kitab ? 'true' : 'false') . PHP_EOL;
echo "dua: " . ($dua ? 'true' : 'false') . PHP_EOL;
