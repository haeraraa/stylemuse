# syntax=docker/dockerfile:1

# ---------- 1) PHP dependencies (production only) ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
# Platform check is skipped here only; the final image really runs PHP 8.4.
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs

# ---------- 2) Front-end assets (Vite + Tailwind) ----------
FROM node:22-slim AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY . .
# Tailwind also scans vendor/laravel/framework pagination views (see tailwind.config.js)
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# ---------- 3) Runtime ----------
FROM php:8.4-apache AS app

RUN apt-get update \
 && apt-get install -y --no-install-recommends libzip-dev libicu-dev libpq-dev unzip \
 && docker-php-ext-install pdo_mysql pdo_pgsql bcmath intl zip opcache \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV PORT=10000

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php-custom.ini $PHP_INI_DIR/conf.d/zz-stylemuse.ini
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/apache-mpm.conf /etc/apache2/conf-available/stylemuse-mpm.conf
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && a2enconf stylemuse-mpm

WORKDIR /var/www/html
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev --no-scripts
RUN php artisan package:discover --ansi || true
RUN ln -sfn ../storage/app/public public/storage \
 && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 10000
ENTRYPOINT ["entrypoint.sh"]
