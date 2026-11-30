#!/bin/sh
set -e
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen $PORT/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf
php artisan storage:link || true
php artisan config:cache
php artisan view:cache
php artisan migrate --force
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
