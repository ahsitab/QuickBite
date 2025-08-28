<?php
require_once 'config/database_sqlite.php';

try {
    // Create database connection
    $pdo = getDBConnection();
    
    // Create tables
    createDatabaseTables($pdo);
    
    // Insert sample data
    insertSampleData($pdo);
    
    echo "SQLite database initialized successfully!\n";
    echo "Database file: " . DB_PATH . "\n";
    echo "Sample users created:\n";
    echo "- admin/admin123 (admin)\n";
    echo "- restaurant1/rest123 (restaurant)\n";
    echo "- customer1/cust123 (user)\n";
    echo "- delivery1/deliv123 (delivery)\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
