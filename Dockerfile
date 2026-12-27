# Stage 1: Install dependencies using composer's own PHP
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json ./
RUN composer config --no-interaction policy.advisories.block false \
    && composer update --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader

# Stage 2: Runtime
FROM php:8.4-cli
RUN apt-get update && apt-get install -y libpq-dev libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql zip bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=vendor /app/composer.lock ./composer.lock

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 777 storage bootstrap/cache \
    && cp .env.example .env \
    && php artisan key:generate --force

EXPOSE 10000
CMD ["sh", "-c", "echo '' > .env && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache && chmod -R 777 storage bootstrap/cache && php artisan config:clear && php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
