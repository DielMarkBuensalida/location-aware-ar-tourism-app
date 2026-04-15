<?php
// migrate-sqlite.php - Database migration for SQLite local development

require_once __DIR__ . '/includes/DatabaseSQLite.php';

$db = DatabaseSQLite::getInstance();

echo "Creating Heritage AR Trail database tables...\n\n";

try {
    // Users table
    $db->execute("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            email TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created users table\n";

    // Heritage sites table
    $db->execute("
        CREATE TABLE IF NOT EXISTS sites (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT,
            latitude REAL NOT NULL,
            longitude REAL NOT NULL,
            category TEXT,
            image_url TEXT,
            model_url TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created sites table\n";

    // Favorites table
    $db->execute("
        CREATE TABLE IF NOT EXISTS favorites (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            site_id INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
            UNIQUE(user_id, site_id)
        )
    ");
    echo "✓ Created favorites table\n";

    // Categories table
    $db->execute("
        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT UNIQUE NOT NULL,
            description TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created categories table\n";

    // Comments table
    $db->execute("
        CREATE TABLE IF NOT EXISTS comments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            site_id INTEGER NOT NULL,
            user_id INTEGER,
            content TEXT NOT NULL,
            rating INTEGER DEFAULT 5,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");
    echo "✓ Created comments table\n";

    // Insert sample categories
    $db->execute("INSERT OR IGNORE INTO categories (name, description) VALUES (?, ?)", ['Historic Buildings', 'Important historical structures']);
    $db->execute("INSERT OR IGNORE INTO categories (name, description) VALUES (?, ?)", ['Archaeological Sites', 'Ancient archaeological locations']);
    $db->execute("INSERT OR IGNORE INTO categories (name, description) VALUES (?, ?)", ['Museums', 'Cultural and history museums']);
    $db->execute("INSERT OR IGNORE INTO categories (name, description) VALUES (?, ?)", ['Monuments', 'Historic monuments and memorials']);
    echo "✓ Inserted sample categories\n";

    // Insert sample sites
    $db->execute("
        INSERT OR IGNORE INTO sites (name, description, latitude, longitude, category, image_url)
        VALUES (?, ?, ?, ?, ?, ?)
    ", [
        'Grand Heritage Palace',
        'A stunning historic palace with beautiful architecture',
        40.7128,
        -74.0060,
        'Historic Buildings',
        'https://via.placeholder.com/400x300?text=Grand+Palace'
    ]);

    $db->execute("
        INSERT OR IGNORE INTO sites (name, description, latitude, longitude, category, image_url)
        VALUES (?, ?, ?, ?, ?, ?)
    ", [
        'Ancient Temple Ruins',
        'Remnants of an ancient sacred temple',
        35.6762,
        139.6503,
        'Archaeological Sites',
        'https://via.placeholder.com/400x300?text=Temple+Ruins'
    ]);

    echo "✓ Inserted sample heritage sites\n";

    // Insert demo admin user
    $admin_password_hash = password_hash('admin123', PASSWORD_BCRYPT);
    $db->execute("
        INSERT OR IGNORE INTO users (username, email, password_hash)
        VALUES (?, ?, ?)
    ", [
        'admin',
        'admin@heritage-ar.local',
        $admin_password_hash
    ]);
    echo "✓ Created demo admin user (username: admin, password: admin123)\n";

    echo "\n✓ Database migration completed successfully!\n";
    echo "Database file: app.db\n";

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
