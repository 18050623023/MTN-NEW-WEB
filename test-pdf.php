<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$url = 'https://new.majelistasbihnusantara.com/baca-pdf/wirid-asmaul-husna?v=6f53347d';
try {
    $resp = Illuminate\Support\Facades\Http::timeout(30)->get($url);
    print("status: ".$resp->status()."\n");
    print("type: ".$resp->header('Content-Type')."\n");
    print("len: ".strlen($resp->body())."\n");
    print("head: ".substr($resp->body(), 0, 40)."\n");
} catch (Throwable $e) {
    print("ERR: ".$e->getMessage()."\n");
}
