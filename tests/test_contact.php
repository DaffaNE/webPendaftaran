<?php
// Test Contact functionality
require_once '../config/config.php';
require_once '../classes/Contact.php';

try {
    $contact = new Contact();
    
    // Test data
    $testData = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'whatsapp' => '6281234567890',
        'message' => 'This is a test message to verify the contact system is working properly.'
    ];
    
    echo "Testing Contact class...\n";
    
    // Test create
    $result = $contact->create($testData);
    echo "Create test: " . ($result['success'] ? 'PASSED' : 'FAILED') . "\n";
    if ($result['success']) {
        echo "UUID: " . $result['uuid'] . "\n";
        $testUuid = $result['uuid'];
        
        // Test findByUuid
        $foundContact = $contact->findByUuid($testUuid);
        echo "Find by UUID test: " . ($foundContact ? 'PASSED' : 'FAILED') . "\n";
        
        // Test getAll
        $allContacts = $contact->getAll();
        echo "Get all contacts test: " . (!empty($allContacts['data']) ? 'PASSED' : 'FAILED') . "\n";
        echo "Total contacts: " . $allContacts['total'] . "\n";
        
        // Test getUnreadCount
        $unreadCount = $contact->getUnreadCount();
        echo "Unread count: " . $unreadCount . "\n";
        
        // Test markAsRead
        $readResult = $contact->markAsRead($testUuid);
        echo "Mark as read test: " . ($readResult['success'] ? 'PASSED' : 'FAILED') . "\n";
        
        // Test checkRecentSubmission
        $recentCheck = $contact->checkRecentSubmission($testData['email']);
        echo "Recent submission check: " . ($recentCheck ? 'PASSED' : 'FAILED') . "\n";
        
        // Clean up - delete test contact
        $deleteResult = $contact->delete($testUuid);
        echo "Delete test: " . ($deleteResult['success'] ? 'PASSED' : 'FAILED') . "\n";
    }
    
    echo "\nAll tests completed!\n";
    
} catch (Exception $e) {
    echo "Test failed with error: " . $e->getMessage() . "\n";
}
?>
