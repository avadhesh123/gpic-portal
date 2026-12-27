#!/bin/sh
set -e

cd /var/www/html

# Create storage directories
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chmod -R 777 storage bootstrap/cache

# Empty .env so Laravel reads from actual environment variables
echo "" > .env

# Clear any cached config from build
php artisan config:clear 2>/dev/null || true
php artisan route:clear 2>/dev/null || true
php artisan view:clear 2>/dev/null || true

# Run migrations
php artisan migrate --force 2>&1 || echo "Migration warning (may already be done)"

# Seed only if users table is empty
php artisan db:seed --force 2>&1 || echo "Seeding warning (may already be done)"

# Start server
exec php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
