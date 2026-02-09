# Quick Start Guide - SAP BTP PHP CRUD Application

## 🎯 Fastest Way to Deploy (5 Minutes)

### Step 1: Install CF CLI (One-time Setup)

**Windows:**
```powershell
# Download and install from:
https://github.com/cloudfoundry/cli/releases
```

**macOS:**
```bash
brew install cloudfoundry/tap/cf-cli
```

**Linux:**
```bash
wget -q -O - https://packages.cloudfoundry.org/debian/cli.cloudfoundry.org.key | sudo apt-key add -
echo "deb https://packages.cloudfoundry.org/debian stable main" | sudo tee /etc/apt/sources.list.d/cloudfoundry-cli.list
sudo apt-get update
sudo apt-get install cf-cli
```

### Step 2: Login to SAP BTP

```bash
# Use your region's API endpoint
cf login -a https://api.cf.eu10.hana.ondemand.com

# Common regions:
# EU (Frankfurt):  https://api.cf.eu10.hana.ondemand.com
# US (Virginia):   https://api.cf.us10.hana.ondemand.com
# Asia (Singapore): https://api.cf.ap21.hana.ondemand.com
```

Enter your SAP BTP credentials when prompted.

### Step 3: Create Database Service

```bash
# Create MySQL service (free tier)
cf create-service mysql free my-mysql-db

# Wait for creation (2-3 minutes)
cf service my-mysql-db
```

### Step 4: Deploy Application

```bash
# Navigate to app directory
cd php-crud-app

# Deploy!
cf push

# OR use automated script:
./deploy.sh
```

### Step 5: Access Your App

```bash
# Get your app URL
cf apps

# Open in browser:
# https://php-crud-app.cfapps.REGION.hana.ondemand.com
```

---

## 📱 Using the Application

### Add Users
1. Fill in the form: Name, Email, Department
2. Click "Add User"

### Edit Users
1. Click "Edit" button on any user row
2. Modify the information
3. Click "Update User"

### Delete Users
1. Click "Delete" button on any user row
2. Confirm deletion

---

## 🔧 Essential Commands

```bash
# View application status
cf apps

# View logs (real-time)
cf logs php-crud-app

# View recent logs
cf logs php-crud-app --recent

# Restart application
cf restart php-crud-app

# Scale application
cf scale php-crud-app -m 512M -i 2

# View environment variables
cf env php-crud-app

# SSH into container
cf ssh php-crud-app

# Stop application
cf stop php-crud-app

# Start application
cf start php-crud-app

# Delete application
cf delete php-crud-app
```

---

## 🔍 Common Issues & Quick Fixes

### Issue: App Won't Start
```bash
# Check logs
cf logs php-crud-app --recent

# Try restarting
cf restart php-crud-app

# If still failing, restage
cf restage php-crud-app
```

### Issue: Database Connection Error
```bash
# Check if service is bound
cf services

# Check service status
cf service my-mysql-db

# Bind service manually
cf bind-service php-crud-app my-mysql-db
cf restart php-crud-app
```

### Issue: 404 Error
```bash
# Check routes
cf routes

# Map route if missing
cf map-route php-crud-app cfapps.REGION.hana.ondemand.com --hostname php-crud-app
```

### Issue: Out of Memory
```bash
# Increase memory
cf scale php-crud-app -m 512M

# Or scale in manifest.yml:
# memory: 512M
```

---

## 🚀 Advanced Usage

### Auto-Deploy Script
```bash
# Make script executable
chmod +x deploy.sh

# Run automated deployment
./deploy.sh
```

### Custom Domain
```bash
# Create domain
cf create-domain YOUR-ORG yourdomain.com

# Map route
cf map-route php-crud-app yourdomain.com --hostname www
```

### Multiple Instances
```bash
# Run 3 instances for high availability
cf scale php-crud-app -i 3
```

### Environment Variables
```bash
# Set custom environment variable
cf set-env php-crud-app CUSTOM_VAR "value"
cf restart php-crud-app
```

---

## 📊 Monitoring

### View Application Metrics
1. Login to SAP BTP Cockpit
2. Navigate to your Space
3. Click on your application
4. View metrics: CPU, Memory, Requests

### Enable Application Logging
```bash
# Stream logs to terminal
cf logs php-crud-app

# Save logs to file
cf logs php-crud-app > app-logs.txt
```

---

## 🔄 Update & Redeploy

### After Code Changes
```bash
# Simple redeploy
cf push

# Zero-downtime deployment
cf push php-crud-app-v2
cf map-route php-crud-app-v2 cfapps.REGION.hana.ondemand.com --hostname php-crud-app
cf unmap-route php-crud-app cfapps.REGION.hana.ondemand.com --hostname php-crud-app
cf delete php-crud-app -f
cf rename php-crud-app-v2 php-crud-app
```

---

## 💾 Database Management

### Access Database
```bash
# Create service key
cf create-service-key my-mysql-db mykey

# View credentials
cf service-key my-mysql-db mykey

# Use credentials with MySQL client
mysql -h HOSTNAME -P PORT -u USERNAME -p DATABASE_NAME
```

### Backup Database
```bash
# Export database
mysqldump -h HOSTNAME -P PORT -u USERNAME -p DATABASE_NAME > backup.sql

# Import database
mysql -h HOSTNAME -P PORT -u USERNAME -p DATABASE_NAME < backup.sql
```

---

## 📞 Get Help

- **Documentation**: See [DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md)
- **SAP BTP Docs**: https://help.sap.com/docs/BTP
- **SAP Community**: https://community.sap.com
- **CF CLI Docs**: https://docs.cloudfoundry.org/cf-cli/

---

## ✅ Checklist Before Going to Production

- [ ] Set appropriate memory limits (512M-1G)
- [ ] Enable multiple instances (2-3 minimum)
- [ ] Setup custom domain
- [ ] Configure auto-scaling
- [ ] Enable application monitoring
- [ ] Setup database backups
- [ ] Review security settings
- [ ] Test error handling
- [ ] Document your configuration
- [ ] Setup CI/CD pipeline

---

## 🎓 Next Steps

1. ✅ **Deployed successfully?** Try modifying the UI in `index.php`
2. ✅ **Want more features?** Add authentication, API endpoints
3. ✅ **Need help?** Check full deployment guide
4. ✅ **Ready for production?** Review best practices

---

**Happy Deploying! 🚀**

For detailed instructions, see: [DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md)
