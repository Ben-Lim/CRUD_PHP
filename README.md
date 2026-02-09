# PHP CRUD Application for SAP BTP

A simple, modern PHP CRUD (Create, Read, Update, Delete) application designed for deployment on SAP Business Technology Platform (BTP).

## 🚀 Features

- ✅ Full CRUD operations for user management
- ✅ Modern, responsive UI design
- ✅ MySQL/MariaDB database support
- ✅ SAP HANA Cloud ready
- ✅ Cloud Foundry optimized
- ✅ Environment-based configuration
- ✅ Auto-database table creation
- ✅ Production-ready error handling

## 📋 Prerequisites

- SAP BTP Account (Trial or Enterprise)
- Cloud Foundry CLI installed
- PHP 8.0+ (for local development)
- MySQL/MariaDB (for local development)

## 🛠️ Quick Start

### Local Development

1. **Setup Database**
```bash
mysql -u root -p < init.sql
```

2. **Run Application**
```bash
php -S localhost:8000
```

3. **Access Application**
```
http://localhost:8000
```

### Deploy to SAP BTP

1. **Login to Cloud Foundry**
```bash
cf login -a https://api.cf.YOUR-REGION.hana.ondemand.com
```

2. **Create Database Service**
```bash
cf create-service mysql free my-mysql-db
```

3. **Deploy Application**
```bash
cf push
```

4. **Access Your App**
```
https://php-crud-app.cfapps.YOUR-REGION.hana.ondemand.com
```

## 📁 Project Structure

```
php-crud-app/
├── index.php              # Main application file
├── db.php                 # Database connection handler
├── init.sql              # Database initialization
├── manifest.yml          # CF deployment config
├── composer.json         # PHP dependencies
├── DEPLOYMENT_GUIDE.md   # Detailed deployment guide
└── .bp-config/
    └── options.json      # Buildpack configuration
```

## 📖 Documentation

For detailed deployment instructions, troubleshooting, and best practices, see [DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md)

## 🔧 Configuration

### Environment Variables (Local)

Create `.env` file:
```
DB_HOST=localhost
DB_NAME=crud_db
DB_USER=root
DB_PASSWORD=your_password
```

### Cloud Foundry (SAP BTP)

Database credentials are automatically configured via `VCAP_SERVICES`

## 🎯 Application Features

### User Management
- Add new users with name, email, and department
- View all users in a responsive table
- Edit existing user information
- Delete users with confirmation

### Database Schema
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🐛 Troubleshooting

### Application won't start
```bash
cf logs php-crud-app --recent
```

### Database connection issues
```bash
cf restart php-crud-app
cf service my-mysql-db
```

### Scale application
```bash
cf scale php-crud-app -m 512M -i 2
```

## 📚 Resources

- [SAP BTP Documentation](https://help.sap.com/docs/BTP)
- [Cloud Foundry PHP Buildpack](https://github.com/cloudfoundry/php-buildpack)
- [SAP Community](https://community.sap.com/)

## 📝 License

MIT License - Feel free to use this for learning and development

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## 📧 Support

For issues related to:
- **Application**: Check DEPLOYMENT_GUIDE.md
- **SAP BTP**: Contact SAP Support
- **General**: Open an issue in the repository

---

**Built with ❤️ for SAP BTP**
