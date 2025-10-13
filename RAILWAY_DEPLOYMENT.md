# Railway.app Deployment Guide for LuxeMotors

## Overview
This guide walks you through deploying your Laravel LuxeMotors application to Railway.app - a modern cloud platform that makes deployment simple and fast.

## Why Railway.app?

✅ **Laravel Support**: Native Laravel framework support  
✅ **Free Tier**: $5 monthly credit for small projects  
✅ **Database Services**: MySQL and MongoDB included  
✅ **Auto HTTPS**: Automatic SSL/TLS certificates  
✅ **GitHub Integration**: Deploy directly from your repository  
✅ **Global CDN**: Built-in content delivery network  
✅ **Zero Configuration**: Works out of the box  

## Prerequisites

1. GitHub account with your Laravel project pushed
2. Railway.app account (free signup)
3. Your project should have the Railway configuration files (already included)

## Deployment Steps

### 1. Prepare Your Application

Run the preparation script:
```bash
./deploy-railway.sh
```

This script will:
- Build your frontend assets
- Clear Laravel caches
- Generate application key
- Prepare for production deployment

### 2. Sign Up for Railway

1. Go to [railway.app](https://railway.app)
2. Click "Login with GitHub"
3. Authorize Railway to access your repositories
4. You'll get $5 free credit per month

### 3. Create New Project

1. Click **"New Project"**
2. Select **"Deploy from GitHub repo"**
3. Choose your **LuxeMotors repository**
4. Railway will automatically detect it's a Laravel app

### 4. Add Database Services

#### Add MySQL Database:
1. In your project dashboard, click **"New Service"**
2. Select **"Database"** → **"Add MySQL"**
3. Railway automatically creates the database and provides connection variables

#### Add MongoDB Database:
1. Click **"New Service"** again
2. Select **"Database"** → **"Add MongoDB"**
3. Railway automatically sets up MongoDB with connection details

### 5. Configure Environment Variables

1. Go to your Laravel service (main app)
2. Click **"Variables"** tab
3. Add these key variables:

```bash
# Application
APP_NAME=LuxeMotors
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:YOUR_GENERATED_KEY

# Railway will auto-provide these database variables:
# MYSQL_HOST, MYSQL_PORT, MYSQL_DATABASE, MYSQL_USER, MYSQL_PASSWORD
# MONGO_HOST, MONGO_PORT, MONGO_DATABASE, MONGO_USER, MONGO_PASSWORD

# Additional variables you may need:
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
SESSION_DRIVER=database
CACHE_STORE=database
```

### 6. Deploy!

1. Railway automatically builds and deploys your app
2. You'll get a live URL like: `https://your-app.up.railway.app`
3. Future git pushes automatically redeploy

## Post-Deployment Tasks

### Run Laravel Commands (if needed):
```bash
# In Railway dashboard → Service → Settings → Deploy Logs
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
```

### Custom Domain (Optional):
1. In Railway dashboard → Service → Settings
2. Click "Domains"
3. Add your custom domain
4. Update DNS records as shown

## Monitoring & Maintenance

- **Logs**: View in Railway dashboard → Service → Deployments
- **Metrics**: CPU, Memory, Network usage available
- **Scaling**: Automatic based on traffic
- **Backups**: Database backups included in service

## Cost Estimation

- **Free Tier**: $5 credit/month (sufficient for development)
- **Typical Usage**: $0-10/month for small-medium apps
- **Scaling**: Pay only for what you use

## Technical Architecture

Your deployed application includes:

- **Container**: Docker-based PHP 8.2 + Nginx
- **Database**: Managed MySQL service
- **NoSQL**: Managed MongoDB service
- **CDN**: Global content delivery
- **SSL**: Automatic HTTPS certificates
- **Monitoring**: Built-in application metrics

## For Academic Report

Use these technical points in your deployment documentation:

### Infrastructure:
- Deployed on Railway.app cloud platform
- Containerized Docker deployment with PHP 8.2 and Nginx
- MySQL and MongoDB managed database services
- Automatic SSL/TLS encryption
- Global CDN for content delivery
- Auto-scaling infrastructure

### Benefits:
- Zero-downtime deployments
- Automatic database backups
- Built-in monitoring and logging
- Horizontal scaling capabilities
- Geographic load distribution
- Enterprise-grade security

### Development Workflow:
- CI/CD pipeline with GitHub integration
- Automatic deployments on git push
- Environment-specific configurations
- Database migration handling
- Asset compilation and optimization

## Troubleshooting

### Common Issues:

1. **Build Fails**: Check Dockerfile.railway and ensure all dependencies are listed
2. **Database Connection**: Verify environment variables are set correctly
3. **Assets Not Loading**: Ensure `npm run build` completed successfully
4. **500 Error**: Check Laravel logs in Railway dashboard

### Support Resources:
- Railway Documentation: [docs.railway.app](https://docs.railway.app)
- Laravel Deployment: [laravel.com/docs/deployment](https://laravel.com/docs/deployment)
- Community: Railway Discord server

## Security Notes

- All data transmitted over HTTPS
- Database connections encrypted
- Environment variables securely stored
- Regular security updates applied automatically
- Network isolation between services

---

**Estimated Deployment Time**: 15-30 minutes  
**Skill Level**: Beginner-friendly  
**Maintenance**: Minimal (automated)  

This deployment method provides a professional, scalable solution perfect for academic projects and production applications.