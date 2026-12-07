#!/usr/bin/env bash
#
# Deploy / update RapidTech di VPS Ubuntu.
# Jalankan dari root project:  bash deploy/deploy.sh
#
# Variabel opsional:
#   APP_DIR=/var/www/rapidtech
#   BRANCH=main
#   PHP_BIN=php
#   PHP_FPM_SERVICE=php8.3-fpm
#   WEB_USER=www-data
#   BUILD_ASSETS=1        (set 1 kalau perlu npm ci && npm run build di server)

set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/rapidtech}"
BRANCH="${BRANCH:-main}"
PHP_BIN="${PHP_BIN:-php}"
COMPOSER_BIN="${COMPOSER_BIN:-composer}"
PHP_FPM_SERVICE="${PHP_FPM_SERVICE:-php8.3-fpm}"
WEB_USER="${WEB_USER:-www-data}"
BUILD_ASSETS="${BUILD_ASSETS:-0}"

cd "$APP_DIR"

echo "==> Mode maintenance"
$PHP_BIN artisan down --retry=60 || true

trap 'echo "!! Deploy gagal. Mengaktifkan kembali aplikasi..."; $PHP_BIN artisan up || true' ERR

echo "==> Ambil kode terbaru dari origin/$BRANCH"
git fetch origin "$BRANCH"
git pull --ff-only origin "$BRANCH"

echo "==> Install dependency PHP (tanpa dev)"
$COMPOSER_BIN install --no-dev --prefer-dist --optimize-autoloader --no-interaction

echo "==> Migrasi database"
$PHP_BIN artisan migrate --force

echo "==> Storage link"
$PHP_BIN artisan storage:link || true

if [ "$BUILD_ASSETS" = "1" ]; then
    echo "==> Build aset frontend"
    npm ci
    npm run build
fi

echo "==> Bersihkan cache lama"
$PHP_BIN artisan optimize:clear

echo "==> Bangun cache production"
$PHP_BIN artisan config:cache
$PHP_BIN artisan route:cache
$PHP_BIN artisan view:cache

echo "==> Atur permission storage & bootstrap/cache"
sudo chown -R "$WEB_USER":"$WEB_USER" storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod 775 {} \;
sudo find storage bootstrap/cache -type f -exec chmod 664 {} \;

echo "==> Reload PHP-FPM"
sudo systemctl reload "$PHP_FPM_SERVICE" || sudo systemctl restart "$PHP_FPM_SERVICE"

if systemctl list-unit-files | grep -q '^rapidtech-queue.service'; then
    echo "==> Restart queue worker"
    sudo systemctl restart rapidtech-queue
fi

trap - ERR

echo "==> Selesai, keluar dari mode maintenance"
$PHP_BIN artisan up

echo "Deploy berhasil."
