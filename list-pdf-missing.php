<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$legacyUrl = env('LEGACY_MEDIA_URL', 'https://majelistasbihnusantara.com');

print("ID | Title | Slug | PDF URL | Local PDF File\n");
print("-" . str_repeat("-", 120) . "\n");

foreach (App\Models\Amalan::query()->where('pdf_file', '=', '')->where('pdf_url', '!=', '')->get(['id', 'title', 'slug', 'pdf_url']) as $a) {
    $legacyUrlLink = $legacyUrl . '/' . ltrim($a->pdf_url, '/');
    print("{$a->id} | {$a->title} | {$a->slug} | {$legacyUrlLink} | (none)\n");
}
