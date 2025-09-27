#!/bin/bash

# AWS Production Build Script for Laravel + Tailwind CSS
echo "🚀 Starting AWS Production Build..."

# Install Node dependencies
echo "📦 Installing Node dependencies..."
npm ci --only=production

# Build assets for production
echo "🎨 Building Tailwind CSS and assets for production..."
npm run build:production

# Clear and optimize Laravel caches
echo "⚡ Optimizing Laravel for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Set correct permissions for storage and bootstrap/cache
echo "🔐 Setting correct file permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

echo "✅ AWS Production build completed!"
echo "🌐 Assets are ready for CloudFront distribution"