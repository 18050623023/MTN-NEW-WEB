@echo off
setlocal EnableExtensions
chcp 65001 >nul
title Majelis Tasbih Nusantara - server lokal
cd /d "%~dp0"

echo.
echo  ==========================================================
echo     MAJELIS TASBIH NUSANTARA - menjalankan di komputer ini
echo  ==========================================================
echo.

rem ---------- 1. Cari PHP ----------
set "PHP_EXE="
where php >nul 2>nul && for /f "delims=" %%P in ('php -r "echo PHP_BINARY;"') do set "PHP_EXE=%%P"
if not defined PHP_EXE if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
if not defined PHP_EXE for /d %%D in ("C:\laragon\bin\php\php-8*") do if exist "%%~D\php.exe" set "PHP_EXE=%%~D\php.exe"
if not defined PHP_EXE for /d %%D in ("%USERPROFILE%\.config\herd\bin\php8*") do if exist "%%~D\php.exe" set "PHP_EXE=%%~D\php.exe"

if not defined PHP_EXE (
    echo  [X] PHP belum terpasang di komputer ini.
    echo.
    echo      Pasang salah satu, lalu klik file ini lagi:
    echo        - Laravel Herd : https://herd.laravel.com/windows  ^(paling mudah^)
    echo        - XAMPP        : https://www.apachefriends.org
    echo.
    start "" "https://herd.laravel.com/windows"
    pause
    exit /b 1
)

echo  PHP: %PHP_EXE%
"%PHP_EXE%" tools\cek-lingkungan.php
if errorlevel 2 goto :ekstensi
if errorlevel 1 goto :php_lama
goto :composer

:ekstensi
echo.
echo  Beberapa ekstensi PHP perlu diaktifkan di php.ini (cadangan dibuat otomatis).
choice /c YT /n /m " Aktifkan sekarang? [Y = Ya / T = Tidak]: "
if errorlevel 2 goto :ekstensi_manual
"%PHP_EXE%" tools\aktifkan-ekstensi.php
"%PHP_EXE%" tools\cek-lingkungan.php
if errorlevel 1 goto :ekstensi_manual
goto :composer

:ekstensi_manual
echo.
echo  Silakan aktifkan manual: buka php.ini, hapus tanda ; di depan baris
echo  extension=intl, extension=zip, extension=pdo_sqlite, extension=fileinfo,
echo  extension=mbstring, extension=openssl, extension=curl. Simpan, lalu klik file ini lagi.
pause
exit /b 1

:php_lama
echo.
echo  [X] Pasang PHP 8.2 atau lebih baru (Laravel Herd atau XAMPP versi terbaru), lalu coba lagi.
pause
exit /b 1

:composer
rem ---------- 2. Composer ----------
set "COMPOSER_CMD="
where composer >nul 2>nul && set "COMPOSER_CMD=composer"
if defined COMPOSER_CMD goto :siapkan_file
if not exist "composer.phar" (
    echo.
    echo  Mengunduh Composer...
    powershell -NoProfile -ExecutionPolicy Bypass -Command "[Net.ServicePointManager]::SecurityProtocol=[Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -UseBasicParsing -Uri 'https://getcomposer.org/download/latest-stable/composer.phar' -OutFile 'composer.phar'"
)
if not exist "composer.phar" (
    echo  [X] Gagal mengunduh Composer. Periksa koneksi internet, lalu coba lagi.
    pause
    exit /b 1
)
set COMPOSER_CMD="%PHP_EXE%" composer.phar

:siapkan_file
rem ---------- 3. File .env dan database lokal ----------
if not exist ".env" copy /y ".env.example" ".env" >nul
if not exist "database\database.sqlite" type nul > "database\database.sqlite"

rem ---------- 4. Paket Laravel & Filament ----------
if exist "vendor\autoload.php" goto :kunci
echo.
echo  Menginstall paket Laravel dan Filament. Pertama kali bisa 2-5 menit...
call %COMPOSER_CMD% install --no-interaction --prefer-dist --no-progress
if errorlevel 1 (
    echo.
    echo  [X] Install paket gagal. Baca pesan di atas, perbaiki, lalu klik file ini lagi.
    pause
    exit /b 1
)

:kunci
rem ---------- 5. Kunci aplikasi & database ----------
findstr /b /c:"APP_KEY=base64:" ".env" >nul || "%PHP_EXE%" artisan key:generate --force
"%PHP_EXE%" artisan mtn:siapkan
if errorlevel 1 (
    echo  [X] Gagal menyiapkan database. Baca pesan di atas.
    pause
    exit /b 1
)
"%PHP_EXE%" artisan optimize:clear >nul 2>nul

rem ---------- 6. Jalankan ----------
"%PHP_EXE%" artisan mtn:info
echo  Membuka browser... Biarkan jendela ini tetap terbuka selama memakai website.
echo  Untuk mematikan: tutup jendela ini atau tekan Ctrl+C.
echo.
start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep -Seconds 3; Start-Process 'http://127.0.0.1:8000'"
"%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000 -d upload_max_filesize=64M -d post_max_size=64M
pause
