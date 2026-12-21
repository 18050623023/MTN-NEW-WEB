<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$yasin = \App\Models\Amalan::where('slug', 'yasin')->first();

if ($yasin) {
    $lines = $yasin->lines()->orderBy('sort_order')->get();
    echo "Total Yasin lines: " . $lines->count() . "\n\n";
    
    echo "First 10 lines:\n";
    foreach ($lines->take(10) as $line) {
        echo $line->sort_order . ". " . $line->heading . "\n";
    }
    
    echo "\nLast 10 lines:\n";
    foreach ($lines->slice(-10) as $line) {
        echo $line->sort_order . ". " . $line->heading . "\n";
    }
}
