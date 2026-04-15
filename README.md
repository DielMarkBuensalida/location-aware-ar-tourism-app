# Heritage AR Trail

A modern, professional web application for exploring cultural heritage sites through Augmented Reality and interactive maps.

## Features

### 🌟 Core Features
- **Augmented Reality Experience**: GPS-based AR using A-Frame and AR.js
- **Interactive Map**: Leaflet-powered map view of all heritage sites
- **Admin Dashboard**: Secure management interface for heritage sites
- **Media Support**: Images and 3D models (GLB/GLTF) for rich content
- **Responsive Design**: Mobile-optimized with Bootstrap 5

### 🔒 Security Features
- Admin authentication with session management
- Prepared statements to prevent SQL injection
- File upload validation and secure storage
- Input sanitization and validation

### 🎨 Modern UI/UX
- Professional landing page with hero section
- Bootstrap 5 components throughout
- Intuitive navigation and user flows
- Loading states and error handling

## Installation

### Prerequisites
- PHP 7.4+ with mysqli extension
- MySQL 5.7+
- Web server (Apache/Nginx)
- HTTPS certificate (recommended for production)

### Setup Steps

1. **Clone/Download** the project to your web server root

2. **Database Setup**:
   ```sql
   CREATE DATABASE heritage_db;
   USE heritage_db;

   CREATE TABLE heritage_sites (
     id INT AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(255) NOT NULL,
     latitude DECIMAL(10,8) NOT NULL,
     longitude DECIMAL(11,8) NOT NULL,
     description TEXT,
     object_url VARCHAR(500),
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

3. **Configuration**:
   - Edit `config.php` with your database credentials
   - Change the default admin password
   - Update `SITE_URL` to your domain

4. **File Permissions**:
   ```bash
   chmod 755 admin/uploads/
   ```

5. **Access the Application**:
   - Main site: `https://your-domain.com/`
   - Admin panel: `https://your-domain.com/admin/`
   - Default admin credentials: `admin` / `changeme123`

## Usage

### For Visitors
1. Visit the landing page
2. Explore sites on the interactive map
3. Launch AR experience with camera permission
4. Point camera at heritage locations to see AR content

### For Administrators
1. Login to `/admin/` with credentials
2. Add new heritage sites with coordinates and media
3. Edit existing site information
4. Search and manage all sites
5. Upload images or 3D models

## File Structure

```
heritage-ar-trail/
├── config.php              # Configuration and constants
├── index.php               # Landing page
├── map.php                 # Interactive map view
├── ar.php                  # AR experience
├── get_sites.php           # API endpoint for sites
├── admin/
│   ├── login.php           # Admin authentication
│   ├── index.php           # Admin dashboard
│   └── uploads/            # Media storage
└── README.md               # This file
```

## API Endpoints

### GET /get_sites.php
Returns JSON array of all heritage sites.

**Response Format**:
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

## Security Notes

- **Change default passwords** immediately after installation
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

This project is open source. Please check individual component licenses for A-Frame, AR.js, Bootstrap, and Leaflet.

## Support

For issues or questions:
- Check the browser console for errors
- Ensure camera/GPS permissions are granted
- Verify database connection in config.php
- Check file permissions on uploads directory

---

**Built with**: PHP, MySQL, A-Frame, AR.js, Bootstrap 5, Leaflet