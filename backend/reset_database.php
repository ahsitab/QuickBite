<?php
require_once 'config/database_sqlite.php';

try {
    // Delete the existing database file
    if (file_exists(DB_PATH)) {
        unlink(DB_PATH);
        echo "Deleted existing database file: " . DB_PATH . "\n";
    }
    
    // Create database connection
    $pdo = getDBConnection();
    
    // Create tables
    createDatabaseTables($pdo);
    
    // Insert sample data
    insertSampleData($pdo);
    
    echo "SQLite database reset successfully!\n";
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
