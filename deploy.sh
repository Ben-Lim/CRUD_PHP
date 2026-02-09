#!/bin/bash

# SAP BTP Deployment Script for PHP CRUD Application
# This script automates the deployment process

set -e

echo "========================================"
echo "  SAP BTP PHP CRUD App Deployment"
echo "========================================"
echo ""

# Check if CF CLI is installed
if ! command -v cf &> /dev/null; then
    echo "❌ Error: Cloud Foundry CLI is not installed"
    echo "Please install from: https://github.com/cloudfoundry/cli/releases"
    exit 1
fi

echo "✅ Cloud Foundry CLI found"

# Check if user is logged in
if ! cf target &> /dev/null; then
    echo ""
    echo "⚠️  You are not logged in to Cloud Foundry"
    echo "Please login first:"
    echo ""
    read -p "Enter CF API endpoint (e.g., https://api.cf.eu10.hana.ondemand.com): " API_ENDPOINT
    
    cf login -a "$API_ENDPOINT"
    
    if [ $? -ne 0 ]; then
        echo "❌ Login failed"
        exit 1
    fi
fi

echo ""
cf target

# Ask about database service
echo ""
echo "========================================"
echo "  Database Service Setup"
echo "========================================"
echo ""
echo "Do you want to create a new database service?"
echo "1) Yes, create MySQL service"
echo "2) No, I already have a service"
echo ""
read -p "Enter choice [1-2]: " DB_CHOICE

if [ "$DB_CHOICE" == "1" ]; then
    read -p "Enter database service name (default: my-mysql-db): " DB_SERVICE
    DB_SERVICE=${DB_SERVICE:-my-mysql-db}
    
    echo ""
    echo "Creating MySQL service instance: $DB_SERVICE"
    
    # Check available services
    echo "Available database services:"
    cf marketplace | grep -E "mysql|mariadb|hana"
    
    echo ""
    read -p "Enter service type (e.g., mysql, mariadb): " SERVICE_TYPE
    read -p "Enter plan (e.g., free, small): " SERVICE_PLAN
    
    cf create-service "$SERVICE_TYPE" "$SERVICE_PLAN" "$DB_SERVICE"
    
    echo ""
    echo "⏳ Waiting for service to be created (this may take a few minutes)..."
    
    # Wait for service to be ready
    while true; do
        STATUS=$(cf service "$DB_SERVICE" | grep "status:" | awk '{print $2}')
        if [ "$STATUS" == "create succeeded" ]; then
            echo "✅ Service created successfully"
            break
        elif [ "$STATUS" == "create failed" ]; then
            echo "❌ Service creation failed"
            exit 1
        fi
        echo "   Status: $STATUS"
        sleep 10
    done
else
    read -p "Enter your existing database service name: " DB_SERVICE
fi

# Deploy application
echo ""
echo "========================================"
echo "  Deploying Application"
echo "========================================"
echo ""

read -p "Enter application name (default: php-crud-app): " APP_NAME
APP_NAME=${APP_NAME:-php-crud-app}

echo ""
echo "🚀 Deploying application: $APP_NAME"
echo ""

cf push "$APP_NAME"

if [ $? -eq 0 ]; then
    echo ""
    echo "========================================"
    echo "  ✅ Deployment Successful!"
    echo "========================================"
    echo ""
    
    # Get application URL
    APP_URL=$(cf app "$APP_NAME" | grep "routes:" | awk '{print $2}')
    
    echo "Application Details:"
    echo "  Name: $APP_NAME"
    echo "  URL: https://$APP_URL"
    echo "  Database: $DB_SERVICE"
    echo ""
    echo "Commands:"
    echo "  View logs:    cf logs $APP_NAME --recent"
    echo "  Restart app:  cf restart $APP_NAME"
    echo "  Scale app:    cf scale $APP_NAME -m 512M -i 2"
    echo "  SSH to app:   cf ssh $APP_NAME"
    echo ""
    echo "Open your application in browser:"
    echo "  https://$APP_URL"
    echo ""
else
    echo ""
    echo "========================================"
    echo "  ❌ Deployment Failed"
    echo "========================================"
    echo ""
    echo "Check logs with: cf logs $APP_NAME --recent"
    exit 1
fi
