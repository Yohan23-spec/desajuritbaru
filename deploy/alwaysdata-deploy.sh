#!/usr/bin/env bash
#
# Deploy/update Desa Jurit Baru di alwaysdata.
# Jalankan dari mana saja:
#   APP_DIR="$HOME/www/webjuritbaru" bash deploy/alwaysdata-deploy.sh
#
set -euo pipefail

APP_DIR="${APP_DIR:-$HOME/www/webjuritbaru}"
PHP_BIN="${PHP_BIN:-php}"
COMPOSER_BIN="${COMPOSER_BIN:-composer}"

cd "$APP_DIR"

echo "==> Deploy commit $(git rev-parse --short HEAD) ($(date '+%Y-%m-%d %H:%M:%S'))"

echo "==> Menarik kode terbaru dari GitHub"
git pull --ff-only

echo "==> Memasang dependensi produksi"
"$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction --prefer-dist

echo "==> Menjalankan migrasi database"
"$PHP_BIN" artisan migrate --force

echo "==> Memastikan storage link tersedia"
if [ -L public/storage ]; then
    echo "public/storage sudah berupa symlink, dilewati."
elif [ -e public/storage ]; then
    echo "PERINGATAN: public/storage ada tetapi bukan symlink. Periksa manual." >&2
else
    "$PHP_BIN" artisan storage:link
fi

echo "==> Membangun cache produksi"
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan view:cache

echo "==> Mengatur permission"
chmod -R u+rwX,go+rX storage bootstrap/cache

echo "==> Selesai. Uji situs dan panel admin sebelum memberi tahu klien."
