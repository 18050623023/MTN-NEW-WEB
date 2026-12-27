<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Category;

echo "Categories:\n";
foreach (Category::ordered()->get() as $c) {
    echo $c->slug . ' | ' . $c->name . ' | type=' . $c->type . PHP_EOL;
}

echo "\nAmalans per category:\n";
foreach (Category::ordered()->get() as $c) {
    $count = $c->amalans()->count();
    echo $c->slug . ': ' . $count . ' amalans' . PHP_EOL;
}
