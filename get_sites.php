<?php
require_once 'config.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

// DB connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$result = $conn->query("SELECT id, name, latitude, longitude, description, object_url FROM heritage_sites ORDER BY id");

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Query failed"]);
    exit;
}

$sites = [];

while ($row = $result->fetch_assoc()) {
    // Ensure coordinates are valid
    if (is_numeric($row['latitude']) && is_numeric($row['longitude'])) {
        $row['latitude'] = (float) $row['latitude'];
        $row['longitude'] = (float) $row['longitude'];
    }
    $sites[] = $row;
}

echo json_encode($sites);
$conn->close();
?>
