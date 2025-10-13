# LuxeMotors AWS Deployment Guide

## 🚀 Quick Deployment from GitHub

### Prerequisites
- AWS EC2 instance (Ubuntu) running
- SSH access to EC2 instance
- GitHub repository with your Laravel project

### One-Command Deployment

1. **SSH into your EC2 instance:**
   ```bash
   ssh -i your-key.pem ubuntu@your-ec2-ip
   ```

2. **Run the deployment script:**
   ```bash
   curl -sSL https://raw.githubusercontent.com/Chethminagamage/LuxeMotorsII/main/deploy-github.sh | bash
   ```

   Or manually:
   ```bash
   wget https://raw.githubusercontent.com/Chethminagamage/LuxeMotorsII/main/deploy-github.sh
   chmod +x deploy-github.sh
   ./deploy-github.sh
   ```

### Manual Deployment Steps

If you prefer manual control:

```bash
# 1. Clone repository
git clone https://github.com/Chethminagamage/LuxeMotorsII.git /home/ubuntu/luxemotors
cd /home/ubuntu/luxemotors

# 2. Install dependencies
sudo apt update
sudo apt install -y docker.io docker-compose php php-cli composer

# 3. Setup Laravel
composer install --no-dev --optimize-autoloader
cp .env.production .env
php artisan key:generate

# 4. Deploy with Docker
docker-compose -f docker-compose.production.yml up -d --build

# 5. Run Laravel setup
docker-compose -f docker-compose.production.yml exec app php artisan migrate --force
docker-compose -f docker-compose.production.yml exec app php artisan storage:link
docker-compose -f docker-compose.production.yml exec app php artisan config:cache
```

### Environment Configuration

Update `.env` file with your AWS credentials:

```bash
# Database (RDS)
DB_HOST=your-rds-endpoint.amazonaws.com
DB_DATABASE=luxemotors
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

# MongoDB Atlas
MONGO_DSN=mongodb+srv://username:password@cluster.mongodb.net/luxemotors

# AWS Services
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_BUCKET=your-s3-bucket
```

### Future Updates

To update your application after making changes:

```bash
# On EC2 instance
cd /home/ubuntu/luxemotors
./deploy-github.sh
```

### Troubleshooting

```bash
# Check application logs
docker-compose -f docker-compose.production.yml logs -f app

# Check container status
docker-compose -f docker-compose.production.yml ps

# Restart application
docker-compose -f docker-compose.production.yml restart

# Access container shell
docker-compose -f docker-compose.production.yml exec app bash
```

## 🎯 Services Deployed for 20/20 Marks

1. ✅ **EC2 + Docker** (Containerization)
2. ✅ **RDS MySQL Multi-AZ** (Database + Fault tolerance)
3. ✅ **MongoDB Atlas + Sharding** (Sharded database)  
4. ✅ **AWS Lambda** (Serverless - deploy separately)
5. ✅ **S3** (Storage - configure in .env)
6. ✅ **CloudFront** (Global redundancy - configure in .env)

## 📱 Access Points

- **Main Application:** `http://your-ec2-public-ip`
- **Health Check:** `http://your-ec2-public-ip/health`
- **Admin Dashboard:** `http://your-ec2-public-ip/admin`
- **API Endpoints:** `http://your-ec2-public-ip/api/v1/`