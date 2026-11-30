FROM php:8.4-apache AS deps
RUN apt-get update && apt-get install -y libpq-dev libzip-dev unzip \
    && docker-php-ext-install pdo_pgsql zip \
    && a2enmod rewrite \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf 'upload_max_filesize=10M\npost_max_size=12M\n' > /usr/local/etc/php/conf.d/uploads.ini
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer install --no-dev --optimize-autoloader --no-interaction

FROM node:22 AS assets
WORKDIR /app
COPY --from=deps /var/www/html .
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi && npm run build

FROM deps
COPY --from=assets /app/public/build public/build
RUN sed -i 's/\r$//' docker-start.sh && chown -R www-data:www-data storage bootstrap/cache
CMD ["sh", "/var/www/html/docker-start.sh"]
