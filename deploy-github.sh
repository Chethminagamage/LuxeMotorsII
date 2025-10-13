#!/bin/bash

# LuxeMotors Automated Deployment from GitHub
# This script pulls the latest code and deploys to AWS EC2

set -e

echo "🚀 LuxeMotors GitHub Deployment Started"

# Configuration
REPO_URL="https://github.com/Chethminagamage/LuxeMotorsII.git"
PROJECT_DIR="/home/ubuntu/luxemotors"
BRANCH="main"

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

echo_warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

echo_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Function to check if command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Step 1: Check prerequisites
echo_info "Checking prerequisites..."

if ! command_exists git; then
    echo_error "Git is not installed. Installing..."
    sudo apt update
    sudo apt install -y git
fi

if ! command_exists docker; then
    echo_error "Docker is not installed. Installing..."
    sudo apt update
    sudo apt install -y docker.io
    sudo systemctl start docker
    sudo systemctl enable docker
    sudo usermod -aG docker ubuntu
fi

if ! command_exists docker-compose; then
    echo_error "Docker Compose is not installed. Installing..."
    sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
    sudo chmod +x /usr/local/bin/docker-compose
fi

# Step 2: Clone or update repository
echo_info "Setting up project directory..."

if [ -d "$PROJECT_DIR" ]; then
    echo_info "Project directory exists. Pulling latest changes..."
    cd $PROJECT_DIR
    git fetch origin
    git reset --hard origin/$BRANCH
    git pull origin $BRANCH
else
    echo_info "Cloning repository..."
    git clone $REPO_URL $PROJECT_DIR
    cd $PROJECT_DIR
    git checkout $BRANCH
fi

# Step 3: Install dependencies
echo_info "Installing dependencies..."

# Install Composer if not exists
if ! command_exists composer; then
    echo_info "Installing Composer..."
    curl -sS https://getcomposer.org/installer | php
    sudo mv composer.phar /usr/local/bin/composer
fi

# Install PHP if not exists
if ! command_exists php; then
    echo_info "Installing PHP and extensions..."
    sudo apt update
    sudo apt install -y php php-cli php-fpm php-mysql php-zip php-gd php-mbstring php-curl php-xml php-bcmath php-sqlite3
fi

# Install project dependencies
echo_info "Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# Step 4: Setup environment
echo_info "Setting up environment..."

if [ ! -f .env ]; then
    if [ -f .env.production ]; then
        cp .env.production .env
        echo_info "Copied .env.production to .env"
    else
        cp .env.example .env
        echo_warn "Copied .env.example to .env - Please update database credentials"
    fi
fi

# Generate application key if not exists
if ! grep -q "APP_KEY=base64:" .env; then
    php artisan key:generate --no-interaction
    echo_info "Generated new application key"
fi

# Step 5: Set permissions
echo_info "Setting file permissions..."
sudo chown -R ubuntu:ubuntu $PROJECT_DIR
sudo chmod -R 755 $PROJECT_DIR
sudo chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Step 6: Docker deployment
echo_info "Deploying with Docker..."

# Stop existing containers
docker-compose -f docker-compose.production.yml down 2>/dev/null || true

# Build and start containers
docker-compose -f docker-compose.production.yml up -d --build

# Wait for containers to be ready
echo_info "Waiting for containers to start..."
sleep 10

# Step 7: Laravel setup
echo_info "Running Laravel setup commands..."

# Run migrations
docker-compose -f docker-compose.production.yml exec -T app php artisan migrate --force 2>/dev/null || echo_warn "Migration failed - check database connection"

# Create storage link
docker-compose -f docker-compose.production.yml exec -T app php artisan storage:link 2>/dev/null || echo_warn "Storage link failed"

# Cache optimization
docker-compose -f docker-compose.production.yml exec -T app php artisan config:cache
docker-compose -f docker-compose.production.yml exec -T app php artisan route:cache
docker-compose -f docker-compose.production.yml exec -T app php artisan view:cache

# Step 8: Health check
echo_info "Performing health check..."

sleep 5
if curl -f http://localhost/health >/dev/null 2>&1; then
    echo_info "✅ Application is running successfully!"
    echo_info "🌐 Access your application at: http://$(curl -s http://checkip.amazonaws.com)"
else
    echo_warn "⚠️ Application health check failed. Checking logs..."
    docker-compose -f docker-compose.production.yml logs app | tail -20
fi

# Step 9: Show status
echo_info "Deployment Summary:"
echo "----------------------------------------"
docker-compose -f docker-compose.production.yml ps
echo "----------------------------------------"

echo_info "🎉 Deployment completed!"
echo_info "💡 To update in the future, just run: ./deploy-github.sh"
echo_info "📋 To check logs: docker-compose -f docker-compose.production.yml logs -f app"