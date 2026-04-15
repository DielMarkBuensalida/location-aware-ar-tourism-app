<?php
// local-config.php - Local development configuration using SQLite

// Override database configuration for local development
define('USE_SQLITE', true);
define('DB_TYPE', 'sqlite');

// Application Settings
define('APP_NAME', 'Heritage AR Trail');
define('SITE_NAME', APP_NAME);
define('APP_URL', 'http://localhost:8000');
define('APP_ENV', 'development');

// Admin Credentials
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');
define('ADMIN_PASSWORD_HASH', password_hash('admin123', PASSWORD_DEFAULT));

// Email Configuration (disabled for local development)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 1025);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('FROM_EMAIL', 'noreply@localhost');

// Security
define('SECRET_KEY', 'local-dev-secret-key-123');
define('CSRF_TOKEN_SECRET', 'local-csrf-secret-456');

// File Upload
define('UPLOAD_DIR', __DIR__ . '/admin/uploads/');
define('MAX_FILE_SIZE', 52428800); // 50MB
define('ALLOWED_EXTENSIONS', array('jpg', 'jpeg', 'png', 'glb', 'gltf'));

// API Settings
define('API_RATE_LIMIT', 100);
define('API_KEY', 'local-dev-api-key');

// Analytics
define('GOOGLE_ANALYTICS_ID', '');

// Paths
define('ROOT_DIR', __DIR__ . '/');
define('INCLUDES_DIR', __DIR__ . '/includes/');
define('ADMIN_DIR', __DIR__ . '/admin/');

// Session configuration
ini_set('session.save_path', sys_get_temp_dir());
session_start();

// Load database adapter for SQLite
require_once INCLUDES_DIR . 'DatabaseSQLite.php';

// Create database alias for compatibility
if (!function_exists('getDatabase')) {
    function getDatabase() {
        return DatabaseSQLite::getInstance();
    }
}
?>
