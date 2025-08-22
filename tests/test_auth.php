<?php
/**
 * Test Auth API Script
 * Run this to test what the auth API is returning
 */

echo "Testing Auth API...\n\n";

// Test direct API call
$postData = json_encode([
    'username' => 'admin',
    'password' => 'admin123'
]);

$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($postData)
        ],
        'content' => $postData
    ]
]);

$url = 'http://localhost/webPendaftaran/api/auth.php?action=login';
$response = file_get_contents($url, false, $context);

echo "URL: $url\n";
echo "Response:\n";
echo $response . "\n\n";

// Try to decode JSON
$decoded = json_decode($response, true);
if (json_last_error() === JSON_ERROR_NONE) {
    echo "JSON is valid:\n";
    print_r($decoded);
} else {
    echo "JSON Error: " . json_last_error_msg() . "\n";
    echo "Raw response (first 500 chars):\n";
    echo substr($response, 0, 500) . "\n";
}
?>
