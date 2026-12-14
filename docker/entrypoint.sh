#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Sesuaikan port Apache dengan PORT dari Render
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/app/public storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link || true
php artisan config:clear
php artisan view:clear

# Jalankan migrasi & seeder idempotent bila koneksi DB siap
php artisan migrate --force
php artisan db:seed --force

exec apache2-foreground
