FROM composer:latest AS composer

FROM php:8.2-cli

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql zip bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Get Composer from composer image
COPY --from=composer /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy only composer.json first
COPY composer.json ./

# Create all required directories
RUN mkdir -p app/Providers app/Http/Controllers database/seeders database/factories \
    storage/framework/cache storage/framework/sessions storage/framework/views \
    storage/logs bootstrap/cache config routes resources/views \
    && chmod -R 775 storage bootstrap/cache

# Run composer update to generate lock file and install
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer update --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader -vvv

# Now copy the full application
COPY . .

# Ensure directories exist and are writable
RUN chmod -R 775 storage bootstrap/cache

# Create .env
RUN cp .env.example .env \
    && php artisan key:generate --force

EXPOSE 10000

CMD php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
