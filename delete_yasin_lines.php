<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$yasin = \App\Models\Amalan::where('slug', 'yasin')->first();

if ($yasin) {
    $deleted = $yasin->lines()->delete();
    echo "Deleted " . $deleted . " Yasin lines\n";
}
