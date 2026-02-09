# PHP CRUD Application Deployment Guide for SAP BTP

## Table of Contents
1. [Prerequisites](#prerequisites)
2. [Application Overview](#application-overview)
3. [Local Development Setup](#local-development-setup)
4. [SAP BTP Account Setup](#sap-btp-account-setup)
5. [Deployment Steps](#deployment-steps)
6. [Database Configuration](#database-configuration)
7. [Testing the Application](#testing-the-application)
8. [Troubleshooting](#troubleshooting)
9. [Best Practices](#best-practices)

---

## Prerequisites

Before deploying to SAP BTP, ensure you have:

### Required Software
- **Cloud Foundry CLI** (cf CLI) - [Download](https://github.com/cloudfoundry/cli/releases)
- **SAP BTP Account** - Trial or Enterprise
- **Git** (optional, for version control)
- **PHP 8.0+** (for local development)
- **MySQL/MariaDB** (for local development)

### Verify Installation
```bash
# Check CF CLI version
cf --version

# Should output: cf version X.X.X
```

---

## Application Overview

This PHP CRUD application includes:

### Features
✅ Create, Read, Update, Delete operations for user management  
✅ MySQL/MariaDB database support  
✅ SAP HANA Cloud ready (optional)  
✅ Responsive UI with modern design  
✅ Cloud Foundry buildpack compatible  
✅ Environment variable configuration  

### File Structure
```
php-crud-app/
├── index.php              # Main application file
├── db.php                 # Database connection handler
├── init.sql              # Database initialization script
├── manifest.yml          # Cloud Foundry deployment config
├── composer.json         # PHP dependencies
├── .cfignore            # Files to exclude from deployment
└── .bp-config/
    └── options.json     # Buildpack configuration
```

---

## Local Development Setup

### Step 1: Setup Local Database

```bash
# Login to MySQL
mysql -u root -p

# Run the initialization script
mysql -u root -p < init.sql
```

Or manually create the database:
```sql
CREATE DATABASE crud_db;
USE crud_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Step 2: Configure Environment Variables

Create a `.env` file (for local development only):
```bash
DB_HOST=localhost
DB_NAME=crud_db
DB_USER=root
DB_PASSWORD=your_password
DB_PORT=3306
```

### Step 3: Run Locally

```bash
# Using PHP built-in server
cd php-crud-app
php -S localhost:8000

# Access at http://localhost:8000
```

---

## SAP BTP Account Setup

### Step 1: Access SAP BTP Cockpit

1. Go to [SAP BTP Cockpit](https://account.hanatrial.ondemand.com/) or your enterprise account
2. Navigate to your **Subaccount**
3. Go to **Cloud Foundry** → **Spaces**

### Step 2: Create a Space (if not exists)

```bash
# Login to Cloud Foundry
cf login -a https://api.cf.YOUR-REGION.hana.ondemand.com

# Example regions:
# - eu10.hana.ondemand.com (Europe Frankfurt)
# - us10.hana.ondemand.com (US East)
# - ap21.hana.ondemand.com (Singapore)

# Enter your credentials when prompted
Email: your-email@example.com
Password: ********

# Select your org and space
```

### Step 3: Create Database Service

#### Option A: MySQL/MariaDB Service

```bash
# View available services
cf marketplace

# Create MySQL instance
cf create-service mysql free my-mysql-db

# Or MariaDB
cf create-service mariadb small my-mysql-db

# Check service status
cf service my-mysql-db
```

#### Option B: SAP HANA Cloud (Enterprise)

```bash
# Create SAP HANA Cloud instance
cf create-service hana hdi-shared my-hana-db

# Wait for creation to complete
cf service my-hana-db
```

---

## Deployment Steps

### Step 1: Prepare Application

Ensure your `manifest.yml` is configured correctly:

```yaml
---
applications:
- name: php-crud-app
  memory: 256M
  instances: 1
  buildpacks:
    - php_buildpack
  services:
    - my-mysql-db
  env:
    BP_PHP_VERSION: 8.2.x
    BP_PHP_WEB_DIR: .
```

### Step 2: Deploy to SAP BTP

```bash
# Navigate to application directory
cd php-crud-app

# Push application to Cloud Foundry
cf push

# The deployment process will:
# 1. Upload your application files
# 2. Detect and use PHP buildpack
# 3. Install PHP 8.2 and extensions
# 4. Bind to database service
# 5. Start the application
```

### Step 3: Monitor Deployment

```bash
# Check application status
cf apps

# View application logs
cf logs php-crud-app --recent

# Check bound services
cf services
```

### Step 4: Get Application URL

```bash
# Get application details
cf app php-crud-app

# Output will show:
# name:              php-crud-app
# requested state:   started
# routes:            php-crud-app.cfapps.YOUR-REGION.hana.ondemand.com
# ...
```

---

## Database Configuration

### Understanding VCAP_SERVICES

When deployed to SAP BTP, database credentials are automatically injected via `VCAP_SERVICES` environment variable. The `db.php` file automatically detects and uses these credentials.

### View Service Credentials

```bash
# Get environment variables
cf env php-crud-app

# Example VCAP_SERVICES output:
{
  "mysql": [{
    "credentials": {
      "hostname": "mysql-db.example.com",
      "port": "3306",
      "name": "db_name",
      "username": "user",
      "password": "pass"
    }
  }]
}
```

### Initialize Database Tables

The application automatically creates the `users` table on first run. To manually initialize:

```bash
# SSH into your application
cf ssh php-crud-app

# Access MySQL CLI (if service provides it)
mysql -h hostname -u username -p database_name < init.sql
```

### Alternative: Using Service Keys

```bash
# Create service key for external access
cf create-service-key my-mysql-db mykey

# View credentials
cf service-key my-mysql-db mykey

# Use these credentials for database management tools
```

---

## Testing the Application

### Step 1: Access the Application

Open your browser and navigate to:
```
https://php-crud-app.cfapps.YOUR-REGION.hana.ondemand.com
```

### Step 2: Test CRUD Operations

1. **Create**: Add a new user using the form
2. **Read**: View all users in the table
3. **Update**: Click "Edit" on any user, modify details, and save
4. **Delete**: Click "Delete" and confirm

### Step 3: Verify Database

```bash
# Check application logs
cf logs php-crud-app --recent

# Look for SQL queries and any errors
```

---

## Troubleshooting

### Common Issues and Solutions

#### 1. Application Won't Start

**Problem**: Application crashes on startup  
**Solution**:
```bash
# Check logs
cf logs php-crud-app --recent

# Common causes:
# - Database connection failure
# - Missing PHP extensions
# - Memory limit exceeded

# Increase memory if needed
cf scale php-crud-app -m 512M
```

#### 2. Database Connection Error

**Problem**: "Connection failed" error  
**Solution**:
```bash
# Verify service is bound
cf services

# Restart application
cf restart php-crud-app

# Check if service is running
cf service my-mysql-db
```

#### 3. PHP Extension Missing

**Problem**: PDO or MySQL extension not found  
**Solution**:

Update `.bp-config/options.json`:
```json
{
    "PHP_VERSION": "{BP_PHP_VERSION}",
    "WEBDIR": ".",
    "PHP_EXTENSIONS": ["pdo", "pdo_mysql", "mysqli", "mbstring"],
    "COMPOSER_INSTALL_OPTIONS": ["--no-dev"]
}
```

Then redeploy:
```bash
cf push
```

#### 4. 404 Not Found

**Problem**: Application URL returns 404  
**Solution**:
```bash
# Check routes
cf routes

# Ensure route is mapped
cf map-route php-crud-app cfapps.YOUR-REGION.hana.ondemand.com --hostname php-crud-app
```

#### 5. Slow Performance

**Problem**: Application is slow  
**Solution**:
```bash
# Scale up instances
cf scale php-crud-app -i 2

# Or increase memory
cf scale php-crud-app -m 512M
```

### Debug Commands

```bash
# SSH into running container
cf ssh php-crud-app

# View environment variables
cf env php-crud-app

# Check recent events
cf events php-crud-app

# Restart app
cf restart php-crud-app

# Restage (rebuild) app
cf restage php-crud-app
```

---

## Best Practices

### 1. Security

**Use Environment Variables for Secrets**
```php
// Never hardcode credentials
$password = getenv('DB_PASSWORD');
```

**Enable HTTPS**
- SAP BTP provides HTTPS by default
- Always use secure connections

**Input Validation**
```php
// Sanitize user input
$name = htmlspecialchars($_POST['name']);
```

### 2. Performance Optimization

**Enable Caching**
```yaml
# In manifest.yml
env:
  PHP_OPCACHE_ENABLED: 1
```

**Use Connection Pooling**
```php
// Reuse PDO connections
$pdo->setAttribute(PDO::ATTR_PERSISTENT, true);
```

### 3. Logging

**Application Logging**
```php
// Use error_log for Cloud Foundry
error_log("User created: " . $userId);
```

**View Logs**
```bash
# Real-time logs
cf logs php-crud-app

# Recent logs
cf logs php-crud-app --recent
```

### 4. Monitoring

**Use SAP BTP Monitoring Tools**
- Navigate to **Cockpit** → **Spaces** → **Your App**
- View metrics: CPU, Memory, Disk usage
- Set up alerts for resource limits

### 5. Deployment Strategy

**Blue-Green Deployment**
```bash
# Deploy new version
cf push php-crud-app-v2

# Test new version
# If successful, map route
cf map-route php-crud-app-v2 cfapps.YOUR-REGION.hana.ondemand.com --hostname php-crud-app

# Remove old version route
cf unmap-route php-crud-app cfapps.YOUR-REGION.hana.ondemand.com --hostname php-crud-app

# Delete old version
cf delete php-crud-app -f
```

### 6. Database Backup

**Export Database**
```bash
# Create service key
cf create-service-key my-mysql-db backup-key

# Get credentials
cf service-key my-mysql-db backup-key

# Use credentials to backup
mysqldump -h hostname -u username -p database_name > backup.sql
```

---

## Advanced Configuration

### Custom Domain

```bash
# Add custom domain
cf create-domain YOUR-ORG example.com

# Map custom domain
cf map-route php-crud-app example.com --hostname www
```

### Auto-Scaling

Create `scaling-policy.json`:
```json
{
  "instance_min_count": 1,
  "instance_max_count": 5,
  "scaling_rules": [
    {
      "metric_type": "memoryused",
      "threshold": 80,
      "operator": ">",
      "adjustment": "+1"
    }
  ]
}
```

Apply:
```bash
cf attach-autoscaling-policy php-crud-app scaling-policy.json
```

### CI/CD Integration

**GitHub Actions Example**:
```yaml
name: Deploy to SAP BTP

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      
      - name: Install CF CLI
        run: |
          wget -q -O - https://packages.cloudfoundry.org/debian/cli.cloudfoundry.org.key | sudo apt-key add -
          echo "deb https://packages.cloudfoundry.org/debian stable main" | sudo tee /etc/apt/sources.list.d/cloudfoundry-cli.list
          sudo apt-get update
          sudo apt-get install cf-cli
      
      - name: Deploy to BTP
        run: |
          cf login -a ${{ secrets.CF_API }} -u ${{ secrets.CF_USERNAME }} -p ${{ secrets.CF_PASSWORD }} -o ${{ secrets.CF_ORG }} -s ${{ secrets.CF_SPACE }}
          cf push
```

---

## Additional Resources

### Official Documentation
- [SAP BTP Documentation](https://help.sap.com/docs/BTP)
- [Cloud Foundry PHP Buildpack](https://github.com/cloudfoundry/php-buildpack)
- [SAP BTP Cloud Foundry](https://help.sap.com/docs/BTP/65de2977205c403bbc107264b8eccf4b/9c7092c7b7ae4d49bc8ae35fdd0e0b18.html)

### Community
- [SAP Community](https://community.sap.com/)
- [Stack Overflow - SAP BTP](https://stackoverflow.com/questions/tagged/sap-cloud-platform)

### Support
- SAP Support Portal: https://support.sap.com/
- SAP BTP Trial: https://account.hanatrial.ondemand.com/

---

## Quick Reference Commands

```bash
# Login
cf login -a https://api.cf.REGION.hana.ondemand.com

# Deploy
cf push

# View apps
cf apps

# View logs
cf logs APP-NAME --recent

# Scale
cf scale APP-NAME -i 2 -m 512M

# Restart
cf restart APP-NAME

# Delete
cf delete APP-NAME

# Services
cf marketplace
cf create-service SERVICE PLAN NAME
cf bind-service APP-NAME SERVICE-NAME
cf unbind-service APP-NAME SERVICE-NAME
cf delete-service SERVICE-NAME

# SSH
cf ssh APP-NAME
```

---

## Conclusion

You now have a fully functional PHP CRUD application deployed on SAP BTP! This guide covered:

✅ Local development setup  
✅ SAP BTP account configuration  
✅ Database service creation  
✅ Application deployment  
✅ Troubleshooting common issues  
✅ Best practices for production  

For any issues or questions, refer to the troubleshooting section or contact SAP support.

**Happy Coding! 🚀**
