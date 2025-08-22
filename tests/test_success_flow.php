<?php
/**
 * Test successful form submission flow
 */

require_once 'config/config.php';
require_once 'classes/Pendaftar.php';
require_once 'classes/DepartemenQuestion.php';

// Test data
$testData = [
    'namaPendaftar' => 'Test Success Flow',
    'email' => 'test.success@example.com',
    'noWhatsapp' => '081234567892',
    'usia' => 24,
    'domisili' => 'Surabaya',
    'departemen' => 'sosial',
    'jabatan' => 'anggota',
    'motivasi' => 'Testing the success flow functionality',
    'status' => 'pending'
];

echo "Testing successful submission flow...\n\n";

$pendaftar = new Pendaftar();
$departemenQuestion = new DepartemenQuestion();

try {
    // Create pendaftar
    $result = $pendaftar->create($testData);
    if (!$result) {
        echo "Failed to create pendaftar.\n";
        exit;
    }
    
    echo "✅ Pendaftar created: " . $result['uuid'] . "\n";
    
    // Test answers
    $testAnswers = [
        1 => 'Saya tertarik bergabung dengan departemen sosial karena ingin berkontribusi langsung membantu masyarakat yang membutuhkan.',
        2 => 'Saya pernah aktif di kegiatan bakti sosial di kampus dan membantu korban bencana alam melalui organisasi mahasiswa.',
        3 => 'Ketika menghadapi situasi sensitif, saya berusaha mendengarkan dengan empati dan memberikan bantuan sesuai kebutuhan tanpa menghakimi.',
        4 => 'Ya, saya bersedia turun langsung ke lapangan dalam berbagai kondisi karena saya percaya kerja sosial memerlukan komitmen penuh.',
        5 => 'Departemen sosial berperan sebagai jembatan antara organisasi dengan masyarakat yang membutuhkan bantuan dan dukungan.',
        6 => 'Jika ada tugas mendadak, saya akan langsung mengatur prioritas dan berkoordinasi dengan tim untuk memastikan semua berjalan lancar.'
    ];
    
    // Save answers
    $answersResult = $departemenQuestion->saveAnswers($result['uuid'], $testAnswers);
    
    if ($answersResult) {
        echo "✅ Answers saved successfully\n";
        
        // Update status to submitted
        $updateResult = $pendaftar->update($result['uuid'], ['status' => 'submitted']);
        
        if ($updateResult) {
            echo "✅ Status updated to 'submitted'\n";
            
            // Verify final state
            $verification = $pendaftar->find($result['uuid']);
            echo "\n📊 Final verification:\n";
            echo "   Name: " . $verification['namaPendaftar'] . "\n";
            echo "   Departemen: " . $verification['departemen'] . "\n";
            echo "   Jabatan: " . $verification['jabatan'] . "\n";
            echo "   Status: " . $verification['status'] . "\n";
            echo "   Answers saved: " . (!empty($verification['departemen_answers']) ? 'Yes' : 'No') . "\n";
            
            echo "\n🎉 Success flow test completed! The form should now show:\n";
            echo "   ✓ Step 1: Data Diri (completed with checkmark)\n";
            echo "   ✓ Step 2: Pertanyaan (completed with checkmark)\n";
            echo "   ✓ Step 3: Selesai (completed with checkmark)\n";
            echo "   ✓ Enhanced success message with next steps\n";
            echo "   ✓ 5-second redirect countdown\n";
            
        } else {
            echo "❌ Failed to update status\n";
        }
    } else {
        echo "❌ Failed to save answers\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
