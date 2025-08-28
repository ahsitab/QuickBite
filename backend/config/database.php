<?php
// Get database configuration from environment variables with fallback to defaults
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'quickbite_db';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: 'root';

// Create database connection
function getDBConnection() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    
    try {
        $pdo = new PDO("mysql:host=" . $dbHost . ";dbname=" . $dbName, $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Create database if it doesn't exist
function createDatabase() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    
    try {
        $pdo = new PDO("mysql:host=" . $dbHost, $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . $dbName);
        $pdo->exec("USE " . $dbName);
        
        return $pdo;
    } catch (PDOException $e) {
        die("Database creation failed: " . $e->getMessage());
    }
}
?>
