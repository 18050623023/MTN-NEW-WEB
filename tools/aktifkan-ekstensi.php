<?php

/*
 * Mengaktifkan ekstensi PHP yang dibutuhkan dengan menghapus tanda ";"
 * di php.ini (cadangan php.ini dibuat lebih dulu). Khusus Windows
 * (XAMPP, Laragon, PHP zip). Di Mac/Linux, install lewat package manager.
 */

$required = ['intl', 'zip', 'pdo_sqlite', 'sqlite3', 'fileinfo', 'mbstring', 'openssl', 'curl'];
$phpDir = dirname(PHP_BINARY);
$ini = php_ini_loaded_file();

if (PHP_OS_FAMILY !== 'Windows') {
    echo 'Di Mac/Linux, install ekstensi lewat package manager, contoh:'.PHP_EOL;
    echo '  Mac (Homebrew): brew install php'.PHP_EOL;
    echo '  Ubuntu/Debian : sudo apt install php-intl php-zip php-sqlite3 php-mbstring php-curl php-xml'.PHP_EOL;
    exit(1);
}

if (! $ini) {
    $template = null;
    foreach (['php.ini-development', 'php.ini-production'] as $candidate) {
        if (is_file($phpDir.DIRECTORY_SEPARATOR.$candidate)) {
            $template = $phpDir.DIRECTORY_SEPARATOR.$candidate;
            break;
        }
    }

    if ($template === null) {
        echo 'php.ini tidak ditemukan di '.$phpDir.'. Aktifkan ekstensi secara manual.'.PHP_EOL;
        exit(1);
    }

    $ini = $phpDir.DIRECTORY_SEPARATOR.'php.ini';
    if (! @copy($template, $ini)) {
        echo 'Tidak bisa membuat '.$ini.' (coba jalankan sebagai Administrator).'.PHP_EOL;
        exit(1);
    }
    echo 'Membuat php.ini baru: '.$ini.PHP_EOL;
}

if (! is_writable($ini)) {
    echo 'php.ini tidak bisa diubah: '.$ini.PHP_EOL;
    echo 'Klik kanan JALANKAN-WINDOWS.bat lalu pilih "Run as administrator", atau aktifkan manual.'.PHP_EOL;
    exit(1);
}

$content = (string) file_get_contents($ini);
@copy($ini, $ini.'.backup-'.date('Ymd-His'));

// Pastikan extension_dir menunjuk ke folder "ext" milik PHP ini.
if (! preg_match('/^\s*extension_dir\s*=/mi', $content)) {
    $line = 'extension_dir = "'.$phpDir.DIRECTORY_SEPARATOR.'ext"';
    $count = 0;
    $content = preg_replace_callback('/^;\s*extension_dir\s*=\s*"ext"\s*$/mi', fn () => $line, $content, 1, $count);
    if ($count === 0) {
        $content .= PHP_EOL.$line.PHP_EOL;
    }
}

foreach ($required as $ext) {
    if (extension_loaded($ext)) {
        continue;
    }

    $quoted = preg_quote($ext, '/');
    $commented = '/^;\s*(extension\s*=\s*"?(?:php_)?'.$quoted.'(?:\.dll)?"?)\s*$/mi';
    $active = '/^\s*extension\s*=\s*"?(?:php_)?'.$quoted.'(?:\.dll)?"?\s*$/mi';

    if (preg_match($active, $content)) {
        continue;
    }

    if (preg_match($commented, $content)) {
        $content = preg_replace_callback($commented, fn ($m) => $m[1], $content);
        echo '  diaktifkan: '.$ext.PHP_EOL;
    } elseif (is_file($phpDir.DIRECTORY_SEPARATOR.'ext'.DIRECTORY_SEPARATOR.'php_'.$ext.'.dll')) {
        $content .= PHP_EOL.'extension='.$ext.PHP_EOL;
        echo '  ditambahkan: '.$ext.PHP_EOL;
    }
}

file_put_contents($ini, $content);
echo 'php.ini diperbarui (cadangan disimpan di sebelahnya).'.PHP_EOL;
exit(0);
