FROM composer:2 AS vendor
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-scripts --optimize-autoloader --ignore-platform-reqs

FROM node:22 AS assets
WORKDIR /app
COPY --from=vendor /app .
RUN npm install && npm run build

FROM php:8.4-apache
WORKDIR /var/www/html
COPY --from=assets /app .
RUN rm -rf node_modules \
 && a2enmod rewrite \
 && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && php artisan package:discover \
 && sed -i 's/\r$//' docker/start.sh \
 && chown -R www-data:www-data storage bootstrap/cache
CMD ["sh", "docker/start.sh"]