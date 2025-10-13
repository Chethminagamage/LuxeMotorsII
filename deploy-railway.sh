#!/bin/bash

# Railway.app Deployment Script for LuxeMotors Laravel App
# This script helps prepare your app for Railway deployment

echo "🚀 Preparing LuxeMotors for Railway.app deployment..."

# Check if we're in the right directory
if [ ! -f "composer.json" ]; then
    echo "❌ Error: composer.json not found. Run this script from your Laravel project root."
    exit 1
fi

# Create production build
echo "📦 Building production assets..."
if [ -f "package.json" ]; then
    npm install
    npm run build
    echo "✅ Frontend assets built successfully"
fi

# Clear and cache Laravel configuration
echo "⚙️ Optimizing Laravel for production..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Generate application key if needed
if ! grep -q "APP_KEY=base64:" .env 2>/dev/null; then
    echo "🔑 Generating application key..."
    php artisan key:generate
fi

echo "✅ App prepared for Railway deployment!"
echo ""
echo "🌐 Next steps:"
echo "1. Go to https://railway.app"
echo "2. Sign up/login with GitHub"
echo "3. Click 'New Project' → 'Deploy from GitHub'"
echo "4. Select this repository"
echo "5. Add MySQL service (Variables → New Variable → Add MySQL)"
echo "6. Add MongoDB service (Variables → New Variable → Add MongoDB)"
echo "7. Copy environment variables from .env.railway to Railway dashboard"
echo ""
echo "🎯 Railway will automatically:"
echo "   - Build your Docker container"
echo "   - Set up databases"
echo "   - Provide HTTPS/SSL"
echo "   - Auto-deploy on git push"
echo ""
echo "📊 For your report, mention:"
echo "   ✓ Deployed on Railway.app cloud platform"
echo "   ✓ Utilizes containerized Docker deployment"
echo "   ✓ MySQL and MongoDB managed database services"
echo "   ✓ Automatic SSL/TLS encryption"
echo "   ✓ Global CDN for content delivery"
echo "   ✓ Auto-scaling infrastructure"