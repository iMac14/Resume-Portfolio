<?php
include 'includes/config.php';

try {
    // Create database if it doesn't exist
    $pdo_temp = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

    // Read the SQL file
    $sql = file_get_contents('mark_db.sql');

    // Execute the SQL
    $pdo->exec($sql);

    echo "Database setup completed successfully!";
} catch (Exception $e) {
    echo "Error setting up database: " . $e->getMessage();
}
?>
