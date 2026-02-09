# SAP BTP Deployment Checklist

## Pre-Deployment Checklist

### Account Setup
- [ ] SAP BTP account created (trial or paid)
- [ ] Subaccount created and accessible
- [ ] Cloud Foundry environment enabled
- [ ] Space created (e.g., "dev", "production")
- [ ] User assigned as Space Developer

### Local Environment
- [ ] Cloud Foundry CLI installed
- [ ] CF CLI version verified (`cf --version`)
- [ ] PHP installed locally (for testing)
- [ ] Git installed (optional, for version control)

### Application Preparation
- [ ] All application files present
- [ ] manifest.yml configured correctly
- [ ] .bp-config/options.json created
- [ ] Application tested locally
- [ ] Dependencies documented

## Deployment Steps

### 1. Connect to BTP
- [ ] API endpoint copied from BTP Cockpit
- [ ] Logged in via CF CLI (`cf login`)
- [ ] Correct organization selected
- [ ] Correct space selected
- [ ] Connection verified (`cf target`)

### 2. Deploy Application
- [ ] Navigated to application directory
- [ ] Reviewed manifest.yml one final time
- [ ] Executed `cf push`
- [ ] Monitored deployment output
- [ ] No errors in deployment logs

### 3. Verify Deployment
- [ ] Application status checked (`cf apps`)
- [ ] Application showing as "started"
- [ ] Route/URL obtained
- [ ] Application accessible via browser
- [ ] All features tested (CRUD operations)

## Post-Deployment Checklist

### Functionality Testing
- [ ] Create operation works
- [ ] Read operation works
- [ ] Update operation works
- [ ] Delete operation works
- [ ] UI displays correctly
- [ ] No JavaScript errors in browser console

### Monitoring Setup
- [ ] Logs accessible (`cf logs php-crud-app --recent`)
- [ ] No error messages in logs
- [ ] Application health check configured
- [ ] Alerting configured (if applicable)

### Security Review
- [ ] Database file protected (.htaccess in place)
- [ ] No sensitive data in logs
- [ ] HTTPS enabled (default on BTP)
- [ ] Environment variables used for sensitive config

### Documentation
- [ ] Application URL documented
- [ ] Deployment process documented
- [ ] Team members notified
- [ ] User guide created (if needed)

## Production Readiness (Optional)

### Performance
- [ ] Application scaled appropriately
- [ ] Memory allocation optimized
- [ ] Caching strategy implemented
- [ ] Database optimized

### High Availability
- [ ] Multiple instances configured
- [ ] Load balancing verified
- [ ] Auto-scaling rules set (if needed)

### Data Persistence
- [ ] External database service bound
- [ ] Database backups configured
- [ ] Data migration tested

### Monitoring & Logging
- [ ] Application logs centralized
- [ ] Performance monitoring enabled
- [ ] Error tracking implemented
- [ ] Uptime monitoring configured

## Troubleshooting Quick Reference

### Application Won't Start
```bash
cf logs php-crud-app --recent
cf env php-crud-app
cf app php-crud-app
```

### Need to Redeploy
```bash
cf restage php-crud-app
# or
cf push php-crud-app
```

### Check Resource Usage
```bash
cf app php-crud-app
```

### Access Application SSH (if enabled)
```bash
cf ssh php-crud-app
```

## Emergency Rollback

If deployment fails:
```bash
# Stop the application
cf stop php-crud-app

# Delete if necessary
cf delete php-crud-app

# Redeploy from working version
cf push php-crud-app
```

## Notes Section

Date Deployed: _______________
Deployed By: _______________
Application URL: _______________
BTP Region: _______________
Space: _______________
Organization: _______________

Issues Encountered:
_________________________________
_________________________________
_________________________________

Resolution:
_________________________________
_________________________________
_________________________________
