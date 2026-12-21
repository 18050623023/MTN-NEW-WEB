<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$amalan = App\Models\Amalan::where('slug', 'dzikir-pagi-petang')->first(['id', 'title', 'category_id']);
echo json_encode($amalan?->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;

if ($amalan) {
    $category = App\Models\Category::find($amalan->category_id);
    echo "Category: " . ($category?->name ?? 'null') . PHP_EOL;
    
    $isDzikir = str_contains(strtolower($amalan->category->name ?? ''), 'dzikir') || 
               str_contains(strtolower($amalan->title), 'pagi') || 
               str_contains(strtolower($amalan->title), 'petang');
    echo "isDzikir: " . ($isDzikir ? 'true' : 'false') . PHP_EOL;
}
