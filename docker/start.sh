#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

# Configure Apache to listen on Render's assigned $PORT
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure .env exists if running from pure environment variables
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate APP_KEY if not provided in environment
if [ -z "${APP_KEY}" ]; then
    php artisan key:generate --force
fi

# Wait briefly for database readiness and run migrations + default seed
php artisan config:clear
php artisan migrate --force
php artisan db:seed --class=SiteContentSeeder --force

# Optimize config & views
php artisan config:cache
php artisan view:cache

exec apache2-foreground
