# PHP CRUD Application for SAP BTP - Complete Package

## 📦 Package Contents

This package contains everything you need to deploy a PHP CRUD application to SAP Business Technology Platform (BTP).

### Application Files
- `index.php` - Main application with user interface
- `config.php` - Database configuration (SQLite)
- `functions.php` - CRUD operations (Create, Read, Update, Delete)
- `.htaccess` - Apache web server configuration

### Configuration Files
- `manifest.yml` - Cloud Foundry deployment manifest
- `.bp-config/options.json` - PHP buildpack configuration
- `.cfignore` - Files to exclude from deployment

### Documentation
- `README.md` - Comprehensive deployment guide
- `QUICKSTART.md` - 10-minute quick start guide
- `DEPLOYMENT_CHECKLIST.md` - Step-by-step checklist
- `architecture.svg` - Visual architecture diagram

### Scripts
- `deploy.sh` - Automated deployment script (Linux/Mac)

## 🚀 Fastest Way to Deploy

### Prerequisites (One-time setup)
1. SAP BTP account: https://cockpit.hanatrial.ondemand.com/
2. Install Cloud Foundry CLI: https://github.com/cloudfoundry/cli/releases

### Three Commands to Deploy
```bash
# 1. Login to SAP BTP
cf login -a <YOUR_API_ENDPOINT>

# 2. Navigate to app directory
cd php-crud-app

# 3. Deploy!
cf push
```

**That's it!** Your application will be live in 2-3 minutes.

## 📋 What This Application Does

Employee Management System with:
- ✅ **Create** new employee records
- ✅ **Read/View** all employees in a table
- ✅ **Update** existing employee information
- ✅ **Delete** employee records
- ✅ Responsive web interface
- ✅ SQLite database (no external DB needed)
- ✅ Form validation
- ✅ Professional UI design

## 🏗️ Architecture

```
User Browser
    ↓ HTTPS
Internet/Cloud
    ↓
SAP BTP Cloud Foundry
    ↓
GoRouter (Load Balancer)
    ↓
PHP Application Container
    ├── Apache Web Server
    ├── PHP 8.1 Runtime
    ├── Application Code (index.php, config.php, functions.php)
    └── SQLite Database (employees.db)
```

## 📚 Documentation Guide

### For First-Time Users
Start with **QUICKSTART.md** - Get deployed in 10 minutes

### For Detailed Understanding
Read **README.md** - Complete guide with:
- Prerequisites
- Step-by-step deployment instructions
- Common commands
- Troubleshooting guide
- Production considerations
- Migration guide for existing apps

### For Organized Deployment
Use **DEPLOYMENT_CHECKLIST.md** - Track your progress:
- Pre-deployment tasks
- Deployment steps
- Post-deployment verification
- Production readiness items

## 🛠️ Technical Specifications

### Application Stack
- **Language:** PHP 8.1+
- **Web Server:** Apache (included in buildpack)
- **Database:** SQLite 3
- **Framework:** None (vanilla PHP for simplicity)

### SAP BTP Configuration
- **Platform:** Cloud Foundry
- **Buildpack:** php_buildpack (auto-detected)
- **Memory:** 256MB (configurable)
- **Instances:** 1 (scalable)
- **Disk:** 1GB

### PHP Extensions Used
- PDO (PHP Data Objects)
- PDO_SQLite
- SQLite3

## 📝 Quick Reference Commands

### Deployment
```bash
cf push                          # Deploy/update application
cf push -f manifest.yml          # Deploy with specific manifest
```

### Monitoring
```bash
cf apps                          # List all applications
cf app php-crud-app              # Show app details
cf logs php-crud-app             # Stream live logs
cf logs php-crud-app --recent    # View recent logs
```

### Management
```bash
cf restart php-crud-app          # Restart application
cf restage php-crud-app          # Restage with new buildpack
cf stop php-crud-app             # Stop application
cf start php-crud-app            # Start application
```

### Scaling
```bash
cf scale php-crud-app -i 2       # Scale to 2 instances
cf scale php-crud-app -m 512M    # Increase memory to 512MB
cf scale php-crud-app -k 2G      # Increase disk to 2GB
```

### Environment
```bash
cf env php-crud-app              # View environment variables
cf set-env php-crud-app KEY VAL  # Set environment variable
cf unset-env php-crud-app KEY    # Remove environment variable
```

### Cleanup
```bash
cf delete php-crud-app           # Delete application
cf delete php-crud-app -r        # Delete app and route
```

## 🔧 Customization Options

### Change Application Name
Edit `manifest.yml`:
```yaml
applications:
- name: my-custom-app-name
```

### Adjust Memory Allocation
Edit `manifest.yml`:
```yaml
applications:
- memory: 512M
```

### Add Multiple Instances
Edit `manifest.yml`:
```yaml
applications:
- instances: 2
```

### Change PHP Version
Edit `.bp-config/options.json`:
```json
{
  "PHP_VERSION": "{PHP_82_LATEST}"
}
```

## 🔐 Production Recommendations

### Security
1. Add authentication/authorization
2. Implement CSRF protection
3. Use prepared statements (already implemented)
4. Add input validation and sanitization
5. Enable HTTPS only (default on BTP)

### Database
1. Replace SQLite with SAP HANA or PostgreSQL
2. Bind a database service:
   ```bash
   cf create-service postgresql-db trial my-db
   cf bind-service php-crud-app my-db
   cf restage php-crud-app
   ```

### Performance
1. Enable opcode caching
2. Implement Redis for session storage
3. Add CDN for static assets
4. Optimize database queries
5. Scale horizontally (multiple instances)

### Monitoring
1. Enable application monitoring
2. Set up log aggregation
3. Configure alerts
4. Implement health checks

## 🐛 Common Issues & Solutions

### Issue: "cf: command not found"
**Solution:** Install Cloud Foundry CLI

### Issue: Application won't start
**Solution:** Check logs with `cf logs php-crud-app --recent`

### Issue: Database not persisting
**Cause:** SQLite uses ephemeral storage
**Solution:** Use external database service for production

### Issue: "Not authorized" error
**Solution:** Login again with `cf login`

### Issue: Route already taken
**Solution:** Change app name in manifest.yml

## 📞 Support & Resources

### Official Documentation
- SAP BTP: https://help.sap.com/viewer/product/BTP/
- Cloud Foundry: https://docs.cloudfoundry.org/
- PHP Buildpack: https://github.com/cloudfoundry/php-buildpack

### Community
- SAP Community: https://community.sap.com/
- Stack Overflow: Tag [sap-cloud-platform]

### Getting Help
1. Check application logs first
2. Review documentation
3. Search SAP Community
4. Contact SAP Support (for licensed accounts)

## 🎯 Next Steps

After deploying your application:

1. **Test thoroughly** - Verify all CRUD operations work
2. **Customize** - Modify the UI and add features
3. **Secure** - Add authentication and authorization
4. **Scale** - Increase instances for production load
5. **Monitor** - Set up logging and monitoring
6. **Optimize** - Improve performance based on usage

## 📄 License

This sample application is provided for educational and demonstration purposes.
Feel free to modify and use it as a starting point for your projects.

## 🙏 Credits

Created as a demonstration of deploying PHP applications to SAP Business Technology Platform.

---

**Version:** 1.0  
**Last Updated:** February 2026  
**Compatibility:** SAP BTP Cloud Foundry, PHP 8.1+

For the latest updates and more examples, visit SAP BTP documentation.
