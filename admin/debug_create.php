<?php
/**
 * Debug Pendaftar Creation
 */

require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/Pendaftar.php';

try {
    echo "Testing pendaftar creation...\n";
    
    $pendaftar = new Pendaftar();
    
    // Test data
    $testData = [
        'namaPendaftar' => 'Test User',
        'email' => 'test@example.com',
        'jabatan' => 'Test Position',
        'noWhatsapp' => '62812345678',
        'usia' => '25',
        'domisili' => 'Jakarta',
        'departemen' => 'sosial',
        'status' => 'pending'
    ];
    
    echo "Creating pendaftar with data:\n";
    print_r($testData);
    
    $result = $pendaftar->create($testData);
    
    if ($result) {
        echo "✓ Pendaftar created successfully!\n";
        echo "Result: \n";
        print_r($result);
    } else {
        echo "✗ Failed to create pendaftar\n";
    }
    
    // Check if it was actually inserted
    $allPendaftar = $pendaftar->findAll();
    echo "\nTotal pendaftar in database: " . count($allPendaftar) . "\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
?>
