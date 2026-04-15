<?php
// setup.php - Database setup script
require_once 'config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
    echo "✅ Database created successfully<br>";
} else {
    echo "❌ Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db(DB_NAME);

// Create table
$tableSql = "
CREATE TABLE IF NOT EXISTS heritage_sites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    description TEXT,
    object_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_coordinates (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if ($conn->query($tableSql) === TRUE) {
    echo "✅ Table created successfully<br>";
} else {
    echo "❌ Error creating table: " . $conn->error . "<br>";
}

// Insert sample data
$sampleData = [
    [
        'name' => 'Sample Heritage Site',
        'latitude' => 40.7128,
        'longitude' => -74.0060,
        'description' => 'This is a sample heritage site in New York City. Replace with real heritage sites.',
        'object_url' => null
    ]
];

foreach ($sampleData as $site) {
    $stmt = $conn->prepare("INSERT INTO heritage_sites (name, latitude, longitude, description, object_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sddss", $site['name'], $site['latitude'], $site['longitude'], $site['description'], $site['object_url']);

    if ($stmt->execute()) {
        echo "✅ Sample site inserted<br>";
    } else {
        echo "❌ Error inserting sample data: " . $stmt->error . "<br>";
    }
}

$conn->close();

echo "<br><strong>Setup complete!</strong><br>";
echo "You can now access:<br>";
echo "- Main site: <a href='index.php'>index.php</a><br>";
echo "- Admin panel: <a href='admin/'>admin/</a><br>";
echo "<br><strong>Important:</strong> Change the default admin password in config.php immediately!";
?>