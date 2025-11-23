<?php

require_once __DIR__ . '/../app/Config/Database.php';

use App\Config\Database;

$db = new Database();
$conn = $db->connect();

$sql = file_get_contents(__DIR__ . '/updates_v2.sql');

try {
    $conn->exec($sql);
    echo "Database updated successfully!";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
