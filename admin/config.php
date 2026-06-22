<?php
/**
 * Database Configuration File
 * Platform Storage Cluster Connectivity Context
 */

// Define connectivity host access targets
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'contourexteriors');

try {
    // Initialize PDO cluster pipeline connection
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throws exceptions on SQL errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetches data as clean associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Uses native prepared statements for security
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    // Terminate application on database connection failure securely
    die("Database connection failed execution sequence: " . $e->getMessage());
}