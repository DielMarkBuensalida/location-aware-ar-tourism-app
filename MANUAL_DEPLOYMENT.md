# Heritage AR System - Manual Deployment Guide

**Alternative to Docker**: Run PHP Application Locally

---

## 📋 Prerequisites

- PHP 8.2+ installed
- MySQL Server running locally
- Composer (optional, for dependencies)
- Web browser

---

## 🚀 Step 1: Set Up Local PHP Environment

### Option A: Using PHP Built-in Server (Quick Setup)

```bash
cd c:\Users\ASUS\OneDrive\Desktop\AGheritage

# Start PHP built-in server on port 8080
php -S localhost:8080
```

This will start the application at: **http://localhost:8080**

### Option B: Using Apache (If installed)

1. Copy project to Apache www directory:
   ```
   C:\xampp\htdocs\AGheritage\  (if using XAMPP)
   or
   C:\wamp64\www\AGheritage\    (if using WampServer)
   ```

2. Access at: http://localhost/AGheritage

---

## 🗄️ Step 2: Set Up Local MySQL Database

### Option A: Using MySQL Command Line

```bash
# Connect to MySQL
mysql -u root -p

# Run the initialization script
source C:\Users\ASUS\OneDrive\Desktop\AGheritage\docker\mysql\init.sql
```

### Option B: Using PHPMyAdmin

1. Open http://localhost/phpmyadmin (if you have XAMPP/WampServer)
2. Create database: `heritage_db`
3. Import the SQL script:
   - Click "Import" tab
   - Select: `docker/mysql/init.sql`
   - Click "Go"

### Option C: Using MySQL Workbench

1. Open MySQL Workbench
2. Create new connection (localhost, root)
3. Open SQL editor
4. Paste contents of `docker/mysql/init.sql`
5. Execute all statements

---

## ⚙️ Step 3: Configure Application

### Update .env for Local Development

Edit `.env`:

```env
# Environment Variables - LOCAL SETUP
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=heritage_db

APP_NAME=Heritage AR Trail
APP_URL=http://localhost:8080
APP_ENV=development

ADMIN_USERNAME=admin
ADMIN_PASSWORD=changeme123

# ... rest of configuration
```

---

## ✅ Step 4: Verify Setup

### Check Database Connection

Create a test file `test-db.php`:

```php
<?php
require_once 'config.php';

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "✅ Database connected successfully!<br>";
    
    // Check if tables exist
    $tables = ['categories', 'heritage_sites', 'users'];
    foreach ($tables as $table) {
        $result = $conn->query("SELECT COUNT(*) as count FROM $table");
        $row = $result->fetch_assoc();
        echo "✅ Table '$table' exists with " . $row['count'] . " rows<br>";
    }
    
    echo "<hr>";
    echo "✅ Application is ready to use!<br>";
    echo "📍 Landing page: <a href='index.php'>http://localhost:8080</a><br>";
    echo "🗺️ Map view: <a href='map.php'>http://localhost:8080/map.php</a><br>";
    echo "📡 AR Experience: <a href='ar.php'>http://localhost:8080/ar.php</a><br>";
    echo "🔑 Admin login: <a href='login.php'>http://localhost:8080/login.php</a><br>";
    echo "📊 API Endpoint: <a href='get_sites.php'>http://localhost:8080/get_sites.php</a><br>";
    
    $conn->close();
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
```

Visit: http://localhost:8080/test-db.php

---

## 🔧 Quick Start - Step by Step

### For XAMPP Users:

```batch
# 1. Start XAMPP (Apache + MySQL)
cd C:\xampp
xampp-control.exe

# 2. Start Apache and MySQL services

# 3. Copy project
xcopy "C:\Users\ASUS\OneDrive\Desktop\AGheritage" "C:\xampp\htdocs\AGheritage" /E /I

# 4. Initialize database (in phpMyAdmin)
# Import docker/mysql/init.sql

# 5. Access application
# http://localhost/AGheritage
```

### For Command Line (PHP Built-in Server):

```bash
cd C:\Users\ASUS\OneDrive\Desktop\AGheritage

# Make sure MySQL is running first
# Windows: Start MySQL from Services or command line

# Then start PHP server
php -S localhost:8080

# Open browser and go to http://localhost:8080
```

---

## 📱 Testing the Application

### 1. Landing Page
```
URL: http://localhost:8080
Expected: Hero section with navigation buttons
Status: ✅ Should load
```

### 2. Authentication
```
URL: http://localhost:8080/login.php
Username: admin
Password: changeme123
Expected: Redirect to dashboard
Status: ✅ Should work
```

### 3. Map View
```
URL: http://localhost:8080/map.php
Expected: Interactive map with 1 sample site marker
Status: ✅ Should load after DB connection
```

### 4. AR Experience
```
URL: http://localhost:8080/ar.php
Expected: AR camera interface (requires GPS/location permission)
Status: ✅ Should load
```

### 5. API Endpoint
```
URL: http://localhost:8080/get_sites.php
Expected: JSON array with heritage sites
Status: ✅ Should return {"id":1, "name":"Welcome to Heritage AR", ...}
```

### 6. Admin Dashboard
```
URL: http://localhost:8080/admin/
Requires: Session with admin login
Expected: CRUD operations for heritage sites
Status: ✅ Should work
```

---

## 🐛 Troubleshooting

### Issue: "Connection refused"
**Solution**: Make sure MySQL is running
```bash
# Check if MySQL is running
mysql -u root -p
```

### Issue: "Table doesn't exist"
**Solution**: Re-run the SQL initialization
```bash
mysql -u root < C:\Users\ASUS\OneDrive\Desktop\AGheritage\docker\mysql\init.sql
```

### Issue: "Permission denied" on uploads
**Solution**: Ensure admin/uploads directory has write permissions
```bash
# Create if missing
mkdir C:\Users\ASUS\OneDrive\Desktop\AGheritage\admin\uploads
```

### Issue: "404 Not Found"
**Solution**: Check URL and file paths
- Remove index.php from URL structure if using PHP built-in server
- Use full file names: `http://localhost:8080/index.php`

---

## 📊 System Architecture - Local Setup

```
Browser
  ↓
http://localhost:8080
  ↓
PHP Built-in Server (or Apache)
  ↓
PHP Application
  ├─ index.php, map.php, ar.php, login.php
  ├─ get_sites.php (API)
  └─ admin/index.php
  ↓
LocalHost MySQL Server
  ├─ heritage_db
  ├─ categories table
  ├─ heritage_sites table
  └─ users table
```

---

## 🎯 Application URLs (Local)

| Feature | URL | Status |
|---------|-----|--------|
| **Landing** | http://localhost:8080 | ✅ |
| **Map** | http://localhost:8080/map.php | ✅ |
| **AR** | http://localhost:8080/ar.php | ✅ |
| **Login** | http://localhost:8080/login.php | ✅ |
| **Register** | http://localhost:8080/register.php | ✅ |
| **About** | http://localhost:8080/about.php | ✅ |
| **Contact** | http://localhost:8080/contact.php | ✅ |
| **Admin** | http://localhost:8080/admin/ | ✅ (requires login) |
| **API** | http://localhost:8080/get_sites.php | ✅ |
| **PHPMyAdmin** | http://localhost/phpmyadmin | ✅ (if using XAMPP) |

---

## 🔑 Credentials Reference

```
Admin Login:
  Username: admin
  Password: changeme123

Database (Local):
  Host: localhost
  User: root
  Password: (empty)
  Database: heritage_db

Database (DockerCompose):
  Host: db
  User: heritage_user
  Password: heritage_pass
  Database: heritage_db
```

---

## 📋 Deployment Summary

### What Was Fixed
- ✅ Database schema (CREATE TABLE statements added)
- ✅ Docker configuration (.env corrected)
- ✅ Environment variables aligned

### What's Ready
- ✅ Frontend pages (HTML/CSS/JS)
- ✅ Backend logic (PHP classes/functions)
- ✅ Database structure (3 tables)
- ✅ Security measures (CSRF, validation, hashing)
- ✅ API endpoints

### Next Steps
1. Start MySQL Server
2. Initialize database with SQL script
3. Start PHP server
4. Access application at http://localhost:8080
5. Test features and add data

---

## 🚀 Recommended Deployment Order

1. **Start MySQL** (most important)
2. **Initialize Database** (run init.sql)
3. **Start PHP Server** (php -S localhost:8080)
4. **Test Landing Page** (verify no errors)
5. **Test Database Connection** (check test-db.php)
6. **Test Admin Login** (admin/changeme123)
7. **Add Heritage Sites** (use admin panel)
8. **Verify All Features** (map, AR, API)

---

## 💡 Performance Tips

- Use browser caching (CSS/JS from CDN)
- Enable PHP OPcache for production
- Use Connection pooling for database
- Compress images for uploads
- Use database indexes on frequently queried fields

---

## 🔒 Security Checklist (Before Production)

- [ ] Change default admin password
- [ ] Set up HTTPS/SSL certificate
- [ ] Configure firewall rules
- [ ] Set up database backups
- [ ] Implement rate limiting
- [ ] Set up monitoring/logging
- [ ] Review and update dependencies
- [ ] Test SQL injection prevention
- [ ] Test CSRF token validation
- [ ] Set up admin access logging

---

## 📞 Support Resources

**If you encounter issues:**

1. Check browser console (F12) for JavaScript errors
2. Check PHP error logs in `logs/` directory
3. Check MySQL error logs
4. Review configuration in `.env` file
5. Verify all required PHP extensions are installed
6. Ensure MySQL is running and accessible

**Required PHP Extensions:**
- mysqli
- gd
- mbstring
- zip
- bcmath
- json (usually built-in)

---

**Setup Time**: ~15 minutes  
**Deployment Status**: ✅ Ready for Local Testing

*Last Updated: April 15, 2026*
