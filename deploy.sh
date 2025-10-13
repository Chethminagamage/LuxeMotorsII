#!/bin/bash

# AWS Deployment Script for LuxeMotors Laravel Application
# This script deploys to EC2 with Docker containerization

set -e

echo "🚀 Starting AWS deployment for LuxeMotors..."

# Configuration
EC2_HOST="your-ec2-public-ip"
EC2_USER="ec2-user"
PROJECT_NAME="luxemotors"
DOCKER_IMAGE="luxemotors:latest"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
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

# Step 1: Build Docker image locally
echo_info "Building Docker image..."
docker build -t $DOCKER_IMAGE .

# Step 2: Save Docker image to tar file
echo_info "Saving Docker image to tar file..."
docker save $DOCKER_IMAGE > luxemotors.tar

# Step 3: Copy files to EC2
echo_info "Copying files to EC2..."
scp -i ~/.ssh/your-key.pem luxemotors.tar $EC2_USER@$EC2_HOST:/home/$EC2_USER/
scp -i ~/.ssh/your-key.pem .env.production $EC2_USER@$EC2_HOST:/home/$EC2_USER/.env
scp -i ~/.ssh/your-key.pem docker-compose.production.yml $EC2_USER@$EC2_HOST:/home/$EC2_USER/

# Step 4: Deploy on EC2
echo_info "Deploying on EC2..."
ssh -i ~/.ssh/your-key.pem $EC2_USER@$EC2_HOST << 'EOF'
    # Load Docker image
    docker load < luxemotors.tar
    
    # Stop existing containers
    docker-compose -f docker-compose.production.yml down || true
    
    # Start new containers
    docker-compose -f docker-compose.production.yml up -d
    
    # Run Laravel setup commands
    docker-compose -f docker-compose.production.yml exec -T app php artisan migrate --force
    docker-compose -f docker-compose.production.yml exec -T app php artisan storage:link
    docker-compose -f docker-compose.production.yml exec -T app php artisan config:cache
    docker-compose -f docker-compose.production.yml exec -T app php artisan route:cache
    docker-compose -f docker-compose.production.yml exec -T app php artisan view:cache
    
    # Clean up
    rm luxemotors.tar
EOF

# Clean up local tar file
rm luxemotors.tar

echo_info "✅ Deployment completed successfully!"
echo_info "🌐 Your application should be available at: http://$EC2_HOST"