<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (App\Models\Amalan::query()->get(['id', 'title', 'slug', 'pdf_file', 'pdf_url']) as $a) {
    echo $a->id.' | '.$a->slug.' | file='.($a->pdf_file ?? '-').' | url='.($a->pdf_url ?? '-').' | reader='.($a->pdfReaderUrl() ?? '-')."\n";
}
