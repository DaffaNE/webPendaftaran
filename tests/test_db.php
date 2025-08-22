<?php
/**
 * Database Connection Test
 */

require_once 'config/config.php';
require_once 'classes/Database.php';

try {
    echo "Testing database connection...\n";
    
    // Test Database class
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    echo "✓ Database connection successful!\n";
    
    // Test if tables exist
    $tables = ['admin', 'pendaftar'];
    
    foreach ($tables as $table) {
        $stmt = $connection->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✓ Table '$table' exists\n";
            
            // Count records
            $countStmt = $connection->query("SELECT COUNT(*) as count FROM $table");
            $count = $countStmt->fetch()['count'];
            echo "  - Records in $table: $count\n";
        } else {
            echo "✗ Table '$table' does not exist\n";
        }
    }
    
    echo "\nDatabase test completed successfully!\n";
    
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
}
?>
