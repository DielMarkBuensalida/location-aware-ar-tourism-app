<?php
// config.php - Application Configuration

// Load environment variables
require_once __DIR__ . '/includes/functions.php';
loadEnv(__DIR__ . '/.env');

// Database Configuration
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_NAME', env('DB_NAME', 'heritage_db'));

// Application Settings
define('APP_NAME', env('APP_NAME', 'Heritage AR Trail'));
define('SITE_NAME', APP_NAME);
define('APP_URL', env('APP_URL', 'http://localhost'));
define('APP_ENV', env('APP_ENV', 'development'));

// Admin Credentials
define('ADMIN_USERNAME', env('ADMIN_USERNAME', 'admin'));
define('ADMIN_PASSWORD', env('ADMIN_PASSWORD', 'changeme123'));
define('ADMIN_PASSWORD_HASH', password_hash(env('ADMIN_PASSWORD', 'changeme123'), PASSWORD_DEFAULT));

// Email Configuration
define('SMTP_HOST', env('SMTP_HOST', 'smtp.gmail.com'));
define('SMTP_PORT', env('SMTP_PORT', 587));
define('SMTP_USER', env('SMTP_USER', ''));
define('SMTP_PASS', env('SMTP_PASS', ''));
define('FROM_EMAIL', env('FROM_EMAIL', 'noreply@localhost'));

// Security
define('SECRET_KEY', env('SECRET_KEY', 'dev-secret-key'));
define('CSRF_TOKEN_SECRET', env('CSRF_TOKEN_SECRET', 'csrf-secret'));

// File Upload
define('UPLOAD_DIR', env('UPLOAD_DIR', __DIR__ . '/admin/uploads/'));
define('MAX_FILE_SIZE', (int)env('MAX_FILE_SIZE', 52428800)); // 50MB
$allowedExts = env('ALLOWED_EXTENSIONS', 'jpg,jpeg,png,glb,gltf');
define('ALLOWED_EXTENSIONS', array_map('trim', explode(',', $allowedExts)));

// API Settings
define('API_RATE_LIMIT', (int)env('API_RATE_LIMIT', 100));
define('API_KEY', env('API_KEY', 'dev-api-key'));

// Analytics
define('GOOGLE_ANALYTICS_ID', env('GOOGLE_ANALYTICS_ID', ''));

// Paths
define('ROOT_DIR', __DIR__ . '/');
define('INCLUDES_DIR', __DIR__ . '/includes/');
define('ADMIN_DIR', __DIR__ . '/admin/');

// Create upload directory if it doesn't exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timezone
date_default_timezone_set('UTC');

// Error reporting based on environment
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL & ~E_NOTICE);
    ini_set('display_errors', 0);
}
?>