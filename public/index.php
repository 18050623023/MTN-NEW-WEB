<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Lokasi folder aplikasi
|--------------------------------------------------------------------------
| Di komputer lokal biarkan seperti ini.
| Di hosting cPanel (isi folder public dipindah ke public_html, folder
| aplikasi ditaruh di /home/USER/mtn-app), ganti menjadi:
|     $appPath = __DIR__.'/../mtn-app';
*/
$appPath = __DIR__.'/..';

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $appPath.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
