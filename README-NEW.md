# Heritage AR Trail

A modern, professional web application for exploring cultural heritage sites through Augmented Reality and interactive maps.

## Features

### 🌟 Core Features
- **Augmented Reality Experience**: GPS-based AR using A-Frame and AR.js
- **Interactive Map**: Leaflet-powered map view of all heritage sites
- **Admin Dashboard**: Secure management interface for heritage sites
- **User Management**: Registration, login, profiles, and favorites
- **Media Support**: Images and 3D models (GLB/GLTF) for rich content
- **Responsive Design**: Mobile-optimized with Bootstrap 5

### 🔒 Security Features
- Admin authentication with session management
- User registration and login system
- SQL injection protection with prepared statements
- File upload validation and secure storage
- CSRF protection on forms
- Input sanitization and validation

### 🎨 Modern UI/UX
- Professional landing page with hero section
- Bootstrap 5 components throughout
- Admin dashboard with search and inline editing
- Enhanced AR experience with better UI
- User dashboard with favorites management
- About and contact pages

## Quick Start

### Option 1: Docker Deployment (Recommended)

1. **Clone/Download** the project

2. **Configure Environment**:
   ```bash
   cp .env.example .env
   # Edit .env with your settings
   ```

3. **Start with Docker**:
   ```bash
   docker-compose up -d
   ```

4. **Access the Application**:
   - Main site: `http://localhost:8080`
   - Admin panel: `http://localhost:8080/admin/`
   - phpMyAdmin: `http://localhost:8081`

5. **Run Database Migration**:
   - Visit `http://localhost:8080/migrate.php` to set up the database

### Option 2: Manual Installation

#### Prerequisites
- PHP 8.2+ with mysqli extension
- MySQL 8.0+
- Apache/Nginx with mod_rewrite
- Composer (optional)

#### Setup Steps

1. **Clone/Download** to web server root

2. **Database Setup**:
   ```sql
   CREATE DATABASE heritage_db;
   -- Import docker/mysql/init.sql or run migrate.php
   ```

3. **Configuration**:
   ```bash
   cp .env.example .env
   # Edit .env with your database credentials
   ```

4. **File Permissions**:
   ```bash
   chmod 755 admin/uploads/
   chmod 755 logs/
   ```

5. **Access**:
   - Main site: `https://your-domain.com/`
   - Admin: `https://your-domain.com/admin/`

## Project Structure

```
heritage-ar-trail/
├── config.php              # Application configuration
├── index.php               # Landing page
├── about.php               # About page
├── contact.php             # Contact form
├── map.php                 # Interactive map
├── ar.php                  # AR experience
├── login.php               # User login
├── register.php            # User registration
├── dashboard.php           # User dashboard
├── migrate.php             # Database migration
├── setup.php               # Initial setup
├── get_sites.php           # API endpoint
├── admin/                  # Admin panel
│   ├── index.php          # Admin dashboard
│   ├── login.php          # Admin login
│   └── uploads/           # File storage
├── includes/               # Core classes
│   ├── Database.php       # Database wrapper
│   ├── User.php           # User management
│   └── functions.php      # Utilities
├── logs/                   # Application logs
├── docker/                 # Docker configuration
│   ├── mysql/
│   │   └── init.sql       # Database init
│   └── Dockerfile
├── docker-compose.yml      # Docker compose
├── .env.example           # Environment template
├── .htaccess              # Apache configuration
└── README.md              # This file
```

## API Endpoints

### GET /get_sites.php
Returns JSON array of heritage sites.

**Response**:
```json
[
  {
    "id": 1,
    "name": "Ancient Temple",
    "latitude": 12.345678,
    "longitude": 98.765432,
    "description": "Historical description...",
    "object_url": "uploads/temple.jpg"
  }
]
```

## User Roles

- **Admin**: Full access to admin panel, manage sites
- **User**: Access to public features, favorites, dashboard

## Security Notes

- **Change default passwords** immediately
- **Use HTTPS** in production
- **Regular backups** of database and uploads
- **Monitor file uploads** for malicious content
- **Keep dependencies updated**

## Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

**Note**: AR features require WebGL and GPS/camera permissions.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source. Check individual component licenses.

## Support

For issues:
- Check browser console for errors
- Ensure camera/GPS permissions granted
- Verify database connection
- Check file permissions

---

**Built with**: PHP 8.2, MySQL, A-Frame, AR.js, Bootstrap 5, Leaflet, Docker