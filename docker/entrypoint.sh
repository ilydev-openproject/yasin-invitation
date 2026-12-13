#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's $PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage directories & permissions exist
mkdir -p storage/app/public/foto storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Recreate public/storage symlink cleanly
rm -rf public/storage
php artisan storage:link --no-interaction || true

# Run migrations & seeders (non-fatal if DB isn't ready yet during build, though this runs at boot)
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction

# Cache config, routes, and views for production
php artisan optimize

exec apache2-foreground
