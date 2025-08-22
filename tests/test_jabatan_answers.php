<?php
/**
 * Test script to verify jabatan field and departemen_answers functionality
 */

require_once 'config/config.php';
require_once 'classes/Pendaftar.php';
require_once 'classes/DepartemenQuestion.php';

// Test data with jabatan field
$testData = [
    'namaPendaftar' => 'Test User Jabatan',
    'email' => 'test.jabatan@example.com',
    'noWhatsapp' => '081234567891',
    'usia' => 26,
    'domisili' => 'Bandung',
    'departemen' => 'pendidikan',
    'jabatan' => 'koordinator',
    'motivasi' => 'Test motivation with jabatan field',
    'status' => 'pending'
];

echo "Testing jabatan field and departemen_answers functionality...\n\n";
echo "Test data:\n";
print_r($testData);
echo "\n";

$pendaftar = new Pendaftar();
$departemenQuestion = new DepartemenQuestion();

// Validate and create
try {
    $errors = $pendaftar->validatePendaftar($testData);
    if (!empty($errors)) {
        echo "Validation errors:\n";
        print_r($errors);
        exit;
    }
    
    echo "Validation passed.\n";
    
    // Create pendaftar
    $result = $pendaftar->create($testData);
    if (!$result) {
        echo "Failed to create pendaftar.\n";
        exit;
    }
    
    echo "Pendaftar created successfully!\n";
    echo "UUID: " . $result['uuid'] . "\n";
    echo "Jabatan: " . ($result['jabatan'] ?? 'NULL') . "\n\n";
    
    // Now test saving answers
    $testAnswers = [
        1 => 'Test answer for question 1 with at least 10 characters',
        2 => 'Test answer for question 2 with detailed explanation about my experience',
        3 => 'Test answer for question 3 explaining my motivation and commitment to education'
    ];
    
    echo "Saving test answers...\n";
    $answersResult = $departemenQuestion->saveAnswers($result['uuid'], $testAnswers);
    
    if ($answersResult) {
        echo "Answers saved successfully!\n\n";
        
        // Verify in database
        $verification = $pendaftar->find($result['uuid']);
        echo "Verification from database:\n";
        echo "UUID: " . $verification['uuid'] . "\n";
        echo "Name: " . $verification['namaPendaftar'] . "\n";
        echo "Departemen: " . $verification['departemen'] . "\n";
        echo "Jabatan: " . ($verification['jabatan'] ?? 'NULL') . "\n";
        echo "Departemen Answers: " . ($verification['departemen_answers'] ?? 'NULL') . "\n\n";
        
        // Check answers in separate table
        $savedAnswers = $departemenQuestion->getAnswersByPendaftar($result['uuid']);
        echo "Answers in pendaftar_answers table:\n";
        foreach ($savedAnswers as $answer) {
            echo "Q{$answer['question_id']}: {$answer['answer_text']}\n";
        }
        
    } else {
        echo "Failed to save answers.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
