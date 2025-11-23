<?php

require_once __DIR__ . '/../app/Config/Database.php';

use App\Config\Database;

$db = new Database();
$conn = $db->connect();

$sql = file_get_contents(__DIR__ . '/updates_v3.sql');

try {
    // Split by semicolon to execute statements individually if needed, 
    // but PDO exec usually handles multiple statements if driver supports it.
    // However, for safety with some drivers, let's try direct exec.
    $conn->exec($sql);
    echo "Database updated to V3 successfully!";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
