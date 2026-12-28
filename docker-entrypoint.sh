#!/bin/sh

cd /var/www/html

# Create storage directories
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chmod -R 777 storage bootstrap/cache

# Write .env from Render environment variables
cat > .env << EOF
APP_NAME="${APP_NAME:-GPIC School Portal}"
APP_ENV="${APP_ENV:-production}"
APP_KEY="${APP_KEY}"
APP_DEBUG="${APP_DEBUG:-true}"
APP_URL="${APP_URL:-http://localhost}"
DB_CONNECTION="${DB_CONNECTION:-pgsql}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-5432}"
DB_DATABASE="${DB_DATABASE:-neondb}"
DB_USERNAME="${DB_USERNAME}"
DB_PASSWORD="${DB_PASSWORD}"
DB_SSLMODE="${DB_SSLMODE:-require}"
SESSION_DRIVER="${SESSION_DRIVER:-file}"
LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
CACHE_STORE=file
QUEUE_CONNECTION=sync
EOF

# Create storage symlink for uploaded files
php artisan storage:link 2>/dev/null || true

# Clear any cached config from build
php artisan config:clear 2>/dev/null || true

# Run migrations - show full output
echo "===== RUNNING MIGRATIONS ====="
php artisan migrate --force 2>&1
echo "===== MIGRATION STATUS ====="
php artisan migrate:status 2>&1
echo "===== MIGRATIONS DONE ====="

# Seed only if needed
php artisan db:seed --force 2>&1 || echo "Seeding warning"

# Start server
exec php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
