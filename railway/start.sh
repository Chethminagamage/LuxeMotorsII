#!/bin/bash

# Railway startup script for LuxeMotors Laravel App
set -e

echo "🚀 Starting LuxeMotors on Railway..."

# Set default port if not provided by Railway
export PORT=${PORT:-80}

echo "📍 Port configured: $PORT"

# Update nginx configuration with the correct port
sed -i "s/listen 80;/listen $PORT;/" /etc/nginx/http.d/default.conf

# Ensure Laravel is properly configured
echo "⚙️ Configuring Laravel..."

# Generate application key if not set
if [ -z "$APP_KEY" ]; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Create storage symlink
echo "🔗 Creating storage link..."
php artisan storage:link || true

# Run database migrations (if databases are available)
echo "🗄️ Running database migrations..."
php artisan migrate --force || echo "⚠️ Database migrations skipped (database not ready)"

# Clear and cache configuration
echo "🧹 Optimizing Laravel..."
php artisan config:cache
php artisan route:cache || true
php artisan view:cache || true

# Set proper permissions
echo "🔐 Setting permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "✅ Laravel configuration complete!"

# Start supervisor to manage nginx and php-fpm
echo "🎯 Starting services..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf