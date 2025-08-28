<?php
require_once 'config/database_sqlite.php';
require_once 'config/constants.php';

try {
    // Create database connection
    $pdo = getDBConnection();
    
    // Create database tables
    createDatabaseTables($pdo);
    
    echo "Database and tables created successfully!\n";
    
    // Insert sample data
    insertSampleData($pdo);
    
} catch (PDOException $e) {
    die("Database initialization failed: " . $e->getMessage());
}
?>
