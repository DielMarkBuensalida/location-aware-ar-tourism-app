<?php
// migrate.php - Database migration script

require_once 'config.php';
require_once 'includes/Database.php';

$db = Database::getInstance();

echo "<h2>Database Migration</h2>";

try {
    // Create users table
    echo "<h3>Creating users table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('admin', 'user') DEFAULT 'user',
            status ENUM('active', 'inactive', 'banned') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            INDEX idx_username (username),
            INDEX idx_email (email),
            INDEX idx_role (role)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ Users table created<br>";

    // Create categories table
    echo "<h3>Creating categories table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            icon VARCHAR(50) DEFAULT 'bi-geo-alt',
            color VARCHAR(20) DEFAULT '#007bff',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_name (name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ Categories table created<br>";

    // Create tags table
    echo "<h3>Creating tags table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS tags (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) UNIQUE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_name (name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ Tags table created<br>";

    // Update heritage_sites table
    echo "<h3>Updating heritage_sites table...</h3>";
    $columns = $db->select("DESCRIBE heritage_sites");

    $existingColumns = array_column($columns, 'Field');

    if (!in_array('category_id', $existingColumns)) {
        $db->query("ALTER TABLE heritage_sites ADD COLUMN category_id INT NULL AFTER description");
        echo "✅ Added category_id column<br>";
    }

    if (!in_array('status', $existingColumns)) {
        $db->query("ALTER TABLE heritage_sites ADD COLUMN status ENUM('published', 'draft') DEFAULT 'published' AFTER object_url");
        echo "✅ Added status column<br>";
    }

    if (!in_array('thumbnail_url', $existingColumns)) {
        $db->query("ALTER TABLE heritage_sites ADD COLUMN thumbnail_url VARCHAR(500) NULL AFTER object_url");
        echo "✅ Added thumbnail_url column<br>";
    }

    if (!in_array('visitor_count', $existingColumns)) {
        $db->query("ALTER TABLE heritage_sites ADD COLUMN visitor_count INT DEFAULT 0 AFTER thumbnail_url");
        echo "✅ Added visitor_count column<br>";
    }

    if (!in_array('rating', $existingColumns)) {
        $db->query("ALTER TABLE heritage_sites ADD COLUMN rating DECIMAL(3,2) DEFAULT 0.00 AFTER visitor_count");
        echo "✅ Added rating column<br>";
    }

    if (!in_array('updated_at', $existingColumns)) {
        $db->query("ALTER TABLE heritage_sites ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER rating");
        echo "✅ Added updated_at column<br>";
    }

    // Add foreign key constraint
    try {
        $db->query("ALTER TABLE heritage_sites ADD CONSTRAINT fk_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL");
        echo "✅ Added foreign key constraint<br>";
    } catch (Exception $e) {
        echo "⚠️ Foreign key constraint may already exist<br>";
    }

    // Create heritage_site_tags table
    echo "<h3>Creating heritage_site_tags table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS heritage_site_tags (
            site_id INT NOT NULL,
            tag_id INT NOT NULL,
            PRIMARY KEY (site_id, tag_id),
            FOREIGN KEY (site_id) REFERENCES heritage_sites(id) ON DELETE CASCADE,
            FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ Heritage site tags table created<br>";

    // Create user_favorites table
    echo "<h3>Creating user_favorites table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS user_favorites (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            site_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (site_id) REFERENCES heritage_sites(id) ON DELETE CASCADE,
            UNIQUE KEY unique_favorite (user_id, site_id),
            INDEX idx_user (user_id),
            INDEX idx_site (site_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ User favorites table created<br>";

    // Create comments table
    echo "<h3>Creating comments table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            site_id INT NOT NULL,
            comment TEXT NOT NULL,
            rating TINYINT NULL CHECK (rating >= 1 AND rating <= 5),
            approved BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (site_id) REFERENCES heritage_sites(id) ON DELETE CASCADE,
            INDEX idx_site (site_id),
            INDEX idx_user (user_id),
            INDEX idx_approved (approved)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ Comments table created<br>";

    // Create user_visits table
    echo "<h3>Creating user_visits table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS user_visits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            site_id INT NOT NULL,
            visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            duration INT NULL, -- in seconds
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (site_id) REFERENCES heritage_sites(id) ON DELETE CASCADE,
            INDEX idx_user_site (user_id, site_id),
            INDEX idx_visited_at (visited_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ User visits table created<br>";

    // Create activity_logs table
    echo "<h3>Creating activity_logs table...</h3>";
    $db->query("
        CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            action VARCHAR(100) NOT NULL,
            details TEXT,
            ip_address VARCHAR(45),
            user_agent TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user (user_id),
            INDEX idx_action (action),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "✅ Activity logs table created<br>";

    // Insert default categories
    echo "<h3>Inserting default categories...</h3>";
    $categories = [
        ['Historical Monuments', 'Ancient buildings and monuments', 'bi-bank', '#8B4513'],
        ['Cultural Sites', 'Places of cultural significance', 'bi-palette', '#9370DB'],
        ['Natural Heritage', 'Natural sites with historical importance', 'bi-tree', '#228B22'],
        ['Religious Sites', 'Temples, churches, and religious monuments', 'bi-moon-stars', '#DAA520'],
        ['Archaeological Sites', 'Ancient ruins and archaeological discoveries', 'bi-search', '#CD853F'],
        ['Modern Heritage', '20th century historical sites', 'bi-building', '#708090']
    ];

    foreach ($categories as $cat) {
        try {
            $db->insert(
                "INSERT INTO categories (name, description, icon, color) VALUES (?, ?, ?, ?)",
                $cat
            );
        } catch (Exception $e) {
            // Category might already exist
        }
    }
    echo "✅ Default categories inserted<br>";

    // Insert default admin user if not exists
    echo "<h3>Creating default admin user...</h3>";
    $adminExists = $db->selectOne("SELECT id FROM users WHERE username = ?", [ADMIN_USERNAME]);

    if (!$adminExists) {
        $userClass = new User();
        $adminId = $userClass->create(ADMIN_USERNAME, 'admin@localhost', env('ADMIN_PASSWORD', 'changeme123'), 'admin');
        if ($adminId) {
            echo "✅ Default admin user created<br>";
        } else {
            echo "❌ Failed to create admin user<br>";
        }
    } else {
        echo "✅ Admin user already exists<br>";
    }

    echo "<br><h2>✅ Migration completed successfully!</h2>";
    echo "<p>You can now use the enhanced application with user accounts, categories, and more features.</p>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ Migration failed!</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>