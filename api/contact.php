<?php
/**
 * Contact API Endpoint
 * Handles contact form submissions
 */

header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../classes/Contact.php';

// Enable CORS if needed
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $contact = new Contact();
    
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) {
        $input = $_POST;
    }
    
    // Extract and sanitize data
    $data = [
        'name' => $input['name'] ?? '',
        'email' => $input['email'] ?? '',
        'whatsapp' => $input['whatsapp'] ?? '',
        'message' => $input['message'] ?? ''
    ];
    
    // Check for recent submission from same email (spam protection)
    if ($contact->checkRecentSubmission($data['email'])) {
        http_response_code(429);
        echo json_encode([
            'success' => false, 
            'message' => 'Anda sudah mengirim pesan dalam 24 jam terakhir. Silakan tunggu sebelum mengirim pesan lagi.'
        ]);
        exit;
    }
    
    // Create contact
    $result = $contact->create($data);
    
    http_response_code(201);
    echo json_encode($result);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
