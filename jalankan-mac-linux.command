#!/usr/bin/env bash
# Majelis Tasbih Nusantara — jalankan di komputer lokal (Mac / Linux).
# Mac: klik dua kali file ini (pertama kali: klik kanan > Open).
# Linux: jalankan di terminal:  ./jalankan-mac-linux.command

cd "$(dirname "$0")" || exit 1

tunggu() { read -r -p "Tekan Enter untuk menutup..." _; }

echo
echo "  =========================================================="
echo "     MAJELIS TASBIH NUSANTARA - menjalankan di komputer ini"
echo "  =========================================================="
echo

if ! command -v php >/dev/null 2>&1; then
    echo "  [X] PHP belum terpasang."
    echo "      Mac  : pasang Laravel Herd (https://herd.laravel.com) atau: brew install php"
    echo "      Linux: sudo apt install php-cli php-intl php-zip php-sqlite3 php-mbstring php-curl php-xml"
    tunggu; exit 1
fi

php tools/cek-lingkungan.php
status=$?
if [ "$status" -eq 1 ]; then tunggu; exit 1; fi
if [ "$status" -eq 2 ]; then php tools/aktifkan-ekstensi.php; tunggu; exit 1; fi

if command -v composer >/dev/null 2>&1; then
    COMPOSER=(composer)
else
    if [ ! -f composer.phar ]; then
        echo "  Mengunduh Composer..."
        curl -fsSL -o composer.phar https://getcomposer.org/download/latest-stable/composer.phar || { echo "  [X] Gagal mengunduh Composer."; tunggu; exit 1; }
    fi
    COMPOSER=(php composer.phar)
fi

[ -f .env ] || cp .env.example .env
[ -f database/database.sqlite ] || touch database/database.sqlite

if [ ! -f vendor/autoload.php ]; then
    echo
    echo "  Menginstall paket Laravel dan Filament. Pertama kali bisa 2-5 menit..."
    "${COMPOSER[@]}" install --no-interaction --prefer-dist --no-progress || { echo "  [X] Install paket gagal."; tunggu; exit 1; }
fi

grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force
php artisan mtn:siapkan || { echo "  [X] Gagal menyiapkan database."; tunggu; exit 1; }
php artisan optimize:clear >/dev/null 2>&1

php artisan mtn:info
echo "  Membuka browser... Biarkan jendela ini tetap terbuka selama memakai website."
echo "  Untuk mematikan: tekan Ctrl+C."
echo

(
    sleep 3
    if command -v open >/dev/null 2>&1; then open "http://127.0.0.1:8000"
    elif command -v xdg-open >/dev/null 2>&1; then xdg-open "http://127.0.0.1:8000" >/dev/null 2>&1
    fi
) &

php artisan serve --host=127.0.0.1 --port=8000
