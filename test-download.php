<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$track = \App\Models\Amalan::find(20);
echo "Track: {$track->title}\n";
echo "Audio URL: {$track->audio_url}\n";

$audioUrl = str_starts_with($track->audio_url, 'http')
    ? $track->audio_url
    : 'https://majelistasbihnusantara.com' . $track->audio_url;

echo "Full URL: $audioUrl\n";

try {
    $res = \Illuminate\Support\Facades\Http::timeout(10)->get($audioUrl);
    echo "Status: {$res->status()}\n";
    echo "Size: " . strlen($res->body()) . " bytes\n";
    echo "Success!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
