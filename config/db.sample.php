<?php
// Database configuration - update these values for your local environment.
$DB_HOST = 'localhost';
$DB_NAME = 'apex_college';
$DB_USER = 'root';
$DB_PASS = 'your_password_here';


// Create a PDO instance for use by controllers/models.
try {
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // In production, log the error instead of echoing.
    die("Database connection failed: " . $e->getMessage());
}
