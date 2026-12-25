<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (App\Models\Amalan::query()->where('slug', 'jausyan-kabir')->get(['id','slug','title','pdf_file','pdf_url','is_published']) as $a) {
    echo json_encode($a->getAttributes(), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)."\n";
    echo "hasPdf: ".($a->hasPdf() ? 'yes' : 'no')."\n";
    if ($a->hasPdf()) {
        echo "link: ".$a->pdfLink()."\n";
        echo "reader: ".$a->pdfReaderUrl()."\n";
        if (filled($a->pdf_file)) {
            echo "filepath: ".Illuminate\Support\Facades\Storage::disk('uploads')->path($a->pdf_file)."\n";
        }
    }
}
