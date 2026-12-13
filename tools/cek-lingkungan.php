<?php

/*
 * Memeriksa versi PHP & ekstensi yang dibutuhkan Laravel + Filament.
 * Kode keluar: 0 = siap, 1 = versi PHP terlalu lama, 2 = ada ekstensi yang belum aktif.
 */

if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    echo 'PHP Anda versi '.PHP_VERSION.'. Dibutuhkan PHP 8.2 atau lebih baru.'.PHP_EOL;
    exit(1);
}

$required = ['intl', 'zip', 'pdo_sqlite', 'fileinfo', 'mbstring', 'openssl', 'curl', 'tokenizer', 'ctype', 'dom', 'xml'];
$missing = array_values(array_filter($required, fn ($ext) => extension_loaded($ext) === false));

if ($missing === []) {
    echo 'PHP '.PHP_VERSION.' siap.'.PHP_EOL;
    exit(0);
}

echo 'Ekstensi PHP belum aktif: '.implode(', ', $missing).PHP_EOL;
echo 'File php.ini: '.(php_ini_loaded_file() ?: '(belum ada)').PHP_EOL;
exit(2);
