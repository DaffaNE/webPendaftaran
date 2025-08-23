<?php
/**
 * Form Pertanyaan Departemen - PHP Version with Foreign Key Integration
 * Handles department-specific questions for registered applicants using normalized database
 */

// Include database config with DB constants first (to avoid BASE_PATH conflict)
if (!defined('DB_HOST')) {
    require_once '../../../config/config.php';
}

// Include frontend config if not already included
if (!defined('SITE_NAME')) {
    // Only define frontend-specific constants, skip BASE_PATH redefinition
    define('SITE_NAME', 'Teman Relawan Indonesia');
    define('SITE_URL', 'frontEnd');
    define('ADMIN_EMAIL', 'info@temanrelawan.org');
    define('WHATSAPP_NUMBER', '62895337811318');
    
    if (!defined('ASSETS_PATH')) {
        define('ASSETS_PATH', dirname(__DIR__, 2) . '/assets');
    }
    if (!defined('COMPONENTS_PATH')) {
        define('COMPONENTS_PATH', dirname(__DIR__, 2) . '/komponen');
    }
    
    // Error reporting (disable in production)
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    // Timezone
    date_default_timezone_set('Asia/Jakarta');
}

// Include required classes
require_once '../../../classes/DepartemenQuestion.php';
require_once '../../../classes/Pendaftar.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get departemen from URL or session
$departemen = $_GET['departemen'] ?? $_SESSION['pendaftar_departemen'] ?? '';
$pendaftarUuid = $_SESSION['pendaftar_uuid'] ?? '';

// If no departemen or UUID, redirect back to registration
if (!$departemen || !$pendaftarUuid) {
    header('Location: formpendaftaran.php');
    exit;
}

// Initialize classes
$departemenQuestion = new DepartemenQuestion();
$pendaftar = new Pendaftar();

// Get questions from database
$questions = $departemenQuestion->getQuestionsByDepartment($departemen);
if (empty($questions)) {
    // Fallback to hardcoded questions if database is not set up yet
    $dataPertanyaan = [
        'sosial' => [
            "Mengapa kamu tertarik bergabung dengan departemen sosial?",
            "Apa pengalamanmu dalam kegiatan sosial sebelumnya?",
            "Bagaimana cara kamu menangani situasi yang sensitif di lapangan (misalnya membantu warga kurang mampu)?",
            "Apakah kamu bersedia turun langsung ke lapangan dalam berbagai kondisi?",
            "Apa menurutmu peran penting departemen sosial dalam organisasi ini?",
            "Jika diberi tugas mendadak di hari H, bagaimana kamu menanggapinya?"
        ],
        'pendidikan' => [
            "Mengapa kamu tertarik dengan kegiatan pendidikan di komunitas?",
            "Apakah kamu memiliki pengalaman mengajar atau membimbing anak-anak atau remaja?",
            "Materi apa yang paling kamu kuasai dan ingin kamu bagikan ke peserta kegiatan belajar?",
            "Bagaimana cara kamu mengatasi peserta yang kurang fokus saat kegiatan belajar berlangsung?",
            "Apakah kamu bersedia membuat modul atau materi edukatif?",
            "Ide kegiatan edukatif apa yang ingin kamu jalankan jika terpilih?"
        ],
        'medinfo' => [
            "Apa pengalamanmu dalam bidang desain, penulisan, atau media sosial?",
            "Software atau platform desain/penulisan apa yang biasa kamu gunakan?",
            "Buat satu caption singkat untuk promosi event relawan (maks. 2 kalimat)",
            "Apakah kamu bersedia bekerja di balik layar dan tetap aktif saat event berlangsung?",
            "Apakah kamu mampu membuat konten dalam waktu singkat saat dibutuhkan?",
            "Jika harus bekerja sama dengan tim lain untuk publikasi, bagaimana caramu berkoordinasi?"
        ],
        'topman' => [
            "Apa motivasi kamu bergabung di departemen topman?",
            "Bagaimana cara kamu mengatur tim dalam situasi deadline ketat?",
            "Pernahkah kamu menjadi koordinator atau penanggung jawab suatu kegiatan? Ceritakan singkat.",
            "Bagaimana kamu mengatasi konflik antaranggota dalam sebuah tim?",
            "Apa yang kamu pahami tentang leadership yang efektif dalam organisasi relawan?",
            "Jika harus mengatur jadwal kegiatan mendadak, apa langkah pertama yang kamu lakukan?"
        ]
    ];
    
    // Convert to database-like format
    if (isset($dataPertanyaan[$departemen])) {
        $questions = [];
        foreach ($dataPertanyaan[$departemen] as $index => $questionText) {
            $questions[] = [
                'id' => $index + 1,
                'question_text' => $questionText,
                'question_order' => $index + 1,
                'is_required' => 1
            ];
        }
    }
}

// Handle form submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect answers
    $answers = [];
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'question_') === 0) {
            $questionId = str_replace('question_', '', $key);
            $answers[$questionId] = trim($value);
        }
    }
    
    // Validate answers
    $errors = [];
    foreach ($questions as $question) {
        $questionId = $question['id'];
        if ($question['is_required']) {
            if (!isset($answers[$questionId]) || empty($answers[$questionId])) {
                $errors[] = "Pertanyaan nomor " . $question['question_order'] . " wajib diisi";
            } elseif (strlen($answers[$questionId]) < 10) {
                $errors[] = "Jawaban pertanyaan nomor " . $question['question_order'] . " minimal 10 karakter";
            }
        }
    }
    
    if (empty($errors)) {
        // Save answers to database using foreign key structure
        if ($departemenQuestion->saveAnswers($pendaftarUuid, $answers)) {
            // Update pendaftar status
            $updateResult = $pendaftar->update($pendaftarUuid, ['status' => 'submitted']);
            
            if ($updateResult) {
                // Log activity
                $departemenQuestion->logActivity(
                    $pendaftarUuid, 
                    'answers_submitted', 
                    "Submitted answers for department: $departemen"
                );
                
                $message = '🎉 Pendaftaran berhasil diselesaikan! Terima kasih telah bergabung dengan kami.';
                $messageType = 'success';
                
                // Clear session
                unset($_SESSION['pendaftar_uuid']);
                unset($_SESSION['pendaftar_departemen']);
                
                // Auto redirect to thank you or home page
                echo "<script>
                    setTimeout(function() {
                        window.location.href = '../../index.php';
                    }, 5000);
                </script>";
            } else {
                $message = 'Terjadi kesalahan saat mengupdate status pendaftaran.';
                $messageType = 'error';
            }
        } else {
            $message = 'Terjadi kesalahan saat menyimpan jawaban.';
            $messageType = 'error';
        }
    } else {
        $message = implode(', ', $errors);
        $messageType = 'error';
    }
}

// Check if department is valid
if (empty($questions)) {
    header('Location: formpendaftaran.php');
    exit;
}

$departemenTitle = ucfirst($departemen);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pertanyaan Departemen <?php echo htmlspecialchars($departemenTitle); ?> - Teman Relawan</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="../../assets/image/logo/logotriwhite.png">
  <link rel="shortcut icon" type="image/png" href="../../assets/image/logo/logotriwhite.png">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen">

  <!-- Main Content -->
  <div class="min-h-screen py-8">
    <!-- Back Button -->
    <div class="max-w-6xl mx-auto mb-6 px-6">
      <button id="backBtn" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 transition-colors duration-200 group cursor-pointer">
        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-200"></i>
        <span class="font-medium">Kembali ke Form Pendaftaran</span>
      </button>
    </div>

    <!-- Professional Header Section -->
    <div class="max-w-6xl mx-auto mb-8 text-center px-6">
      <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
        <div class="mb-6">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-clipboard-list text-white text-2xl"></i>
          </div>
          <h1 class="text-3xl font-bold text-gray-900 mb-3">
            <?php if ($messageType === 'success'): ?>
              🎉 Pendaftaran Selesai!
            <?php else: ?>
              Pertanyaan Departemen <?php echo htmlspecialchars($departemenTitle); ?>
            <?php endif; ?>
          </h1>
          <p class="text-gray-600 text-lg leading-relaxed">
            <?php if ($messageType === 'success'): ?>
              Terima kasih! Pendaftaran Anda telah berhasil diselesaikan dan data telah tersimpan dengan baik.
            <?php else: ?>
              Mohon jawab pertanyaan berikut dengan jujur dan detail untuk melengkapi pendaftaran Anda.
            <?php endif; ?>
          </p>
        </div>
        
        <!-- Steps Indicator -->
        <div class="flex justify-center items-center gap-4 text-sm">
          <div class="flex items-center gap-2 text-green-600 font-medium">
            <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-xs font-bold">
              <i class="fas fa-check text-xs"></i>
            </div>
            <span>Data Diri</span>
          </div>
          <div class="w-8 h-px bg-green-300"></div>
          <?php if ($messageType === 'success'): ?>
          <!-- Success State: Show step 2 as completed and step 3 as active -->
          <div class="flex items-center gap-2 text-green-600 font-medium">
            <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-xs font-bold">
              <i class="fas fa-check text-xs"></i>
            </div>
            <span>Pertanyaan</span>
          </div>
          <div class="w-8 h-px bg-green-300"></div>
          <div class="flex items-center gap-2 text-green-600 font-medium">
            <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-xs font-bold">
              <i class="fas fa-check text-xs"></i>
            </div>
            <span>Selesai</span>
          </div>
          <?php else: ?>
          <!-- Normal State: Step 2 active, step 3 inactive -->
          <div class="flex items-center gap-2 text-blue-600 font-medium">
            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</div>
            <span>Pertanyaan</span>
          </div>
          <div class="w-8 h-px bg-gray-300"></div>
          <div class="flex items-center gap-2 text-gray-400">
            <div class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-xs font-bold">3</div>
            <span>Selesai</span>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Form Container -->
    <div class="max-w-6xl mx-auto p-6">
      <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 lg:p-12">

      <!-- Success/Error Message -->
      <?php if ($message): ?>
        <div class="mb-6 p-6 rounded-xl border-l-4 <?php echo $messageType === 'error' ? 'bg-red-50 border-red-400 text-red-800' : 'bg-green-50 border-green-400 text-green-800'; ?>">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <i class="<?php echo $messageType === 'error' ? 'fas fa-exclamation-triangle text-red-500' : 'fas fa-check-circle text-green-500'; ?> text-2xl"></i>
            </div>
            <div class="ml-4 flex-1">
              <h3 class="font-bold text-lg mb-2">
                <?php echo $messageType === 'error' ? 'Terjadi Kesalahan' : 'Pendaftaran Berhasil!'; ?>
              </h3>
              <p class="font-medium"><?php echo htmlspecialchars($message); ?></p>
              <?php if ($messageType === 'success'): ?>
                <div class="mt-4 p-4 bg-white rounded-lg border border-green-200">
                  <p class="text-sm text-green-700 mb-3 font-semibold">📋 Langkah Selanjutnya:</p>
                  <ul class="text-sm text-green-700 space-y-1">
                    <li class="flex items-center">
                      <i class="fas fa-envelope text-green-500 mr-2"></i>
                      Kami akan mengirim konfirmasi ke email Anda
                    </li>
                    <li class="flex items-center">
                      <i class="fab fa-whatsapp text-green-500 mr-2"></i>
                      Tim kami akan menghubungi via WhatsApp untuk informasi lebih lanjut
                    </li>
                    <li class="flex items-center">
                      <i class="fas fa-users text-green-500 mr-2"></i>
                      Ikuti update kegiatan di media sosial kami
                    </li>
                  </ul>
                </div>
                <div class="mt-4 text-sm flex items-center">
                  <i class="fas fa-clock mr-2 text-green-600"></i>
                  <span class="text-green-700">Anda akan dialihkan ke halaman utama dalam 5 detik...</span>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Form -->
      <?php if ($messageType !== 'success'): ?>
      <form id="formPertanyaan" method="POST" action="" novalidate>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          
          <?php foreach ($questions as $question): ?>
          <div class="p-6 border-2 border-gray-200 rounded-xl bg-gradient-to-r from-blue-50 to-indigo-50 hover:border-blue-300 transition-all duration-300">
            <label for="question_<?php echo $question['id']; ?>" class="block mb-4 font-semibold text-gray-800">
              <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                  <span class="inline-flex items-center justify-center w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 text-white text-sm font-bold rounded-full">
                    <?php echo $question['question_order']; ?>
                  </span>
                </div>
                <div class="flex-1">
                  <span class="text-lg leading-relaxed"><?php echo htmlspecialchars($question['question_text']); ?></span>
                  <?php if ($question['is_required']): ?>
                    <span class="text-red-500 ml-2 text-xl">*</span>
                  <?php endif; ?>
                </div>
              </div>
            </label>
            <textarea 
              name="question_<?php echo $question['id']; ?>" 
              id="question_<?php echo $question['id']; ?>"
              <?php echo $question['is_required'] ? 'required' : ''; ?>
              rows="4" 
              placeholder="Tuliskan jawaban Anda dengan detail dan jujur..."
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-white hover:border-gray-300 resize-none"
            ><?php echo htmlspecialchars($_POST['question_'.$question['id']] ?? ''); ?></textarea>
            <div class="mt-2 flex justify-between items-center text-sm">
              <div class="text-gray-500">
                <span id="counter<?php echo $question['id']; ?>" class="font-medium">0</span> karakter
                <?php if ($question['is_required']): ?>
                  <span class="text-red-500 ml-2">• Minimal 10 karakter</span>
                <?php endif; ?>
              </div>
              <div class="text-gray-400">
                <i class="fas fa-edit mr-1"></i>
                Tekan untuk mengedit
              </div>
            </div>
          </div>
          <?php endforeach; ?>

          <!-- Submit Button -->
          <div class="pt-6 lg:col-span-2">
            <button 
              type="submit" 
              id="submitBtn"
              class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 px-6 rounded-xl hover:from-blue-700 hover:to-indigo-700 focus:ring-4 focus:ring-blue-300 focus:ring-offset-2 transition-all duration-300 flex items-center justify-center gap-3 font-semibold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
            >
              <i class="fas fa-paper-plane text-xl"></i>
              Kirim Jawaban & Selesaikan Pendaftaran
            </button>
          </div>
        </div>
      </form>
      <?php endif; ?>

      <!-- Info Section -->
      <div class="mt-8 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
              <i class="fas fa-lightbulb text-blue-600 text-lg"></i>
            </div>
          </div>
          <div class="text-sm text-blue-800">
            <p class="font-semibold mb-3 text-base">Tips Menjawab:</p>
            <ul class="space-y-2">
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Jawab dengan jujur dan sesuai pengalaman Anda</span>
              </li>
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Berikan contoh konkret jika memungkinkan</span>
              </li>
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Jelaskan motivasi dan komitmen Anda</span>
              </li>
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Tidak ada jawaban yang benar atau salah, yang penting adalah kesungguhan</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
      </div>
    </div>
  </div>

  <!-- Confirmation Modal -->
  <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md mx-4 shadow-2xl transform scale-95 transition-all duration-300">
      <div class="text-center">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-arrow-left text-blue-600 text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Konfirmasi Kembali</h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          Apakah Anda yakin ingin kembali ke form pendaftaran? 
          <span class="font-semibold text-blue-600">Data pendaftaran Anda akan dimuat kembali</span> 
          sehingga Anda tidak perlu mengisi ulang dari awal.
        </p>
        <div class="flex gap-3">
          <button id="cancelBack" class="flex-1 px-4 py-3 bg-gray-200 text-gray-800 rounded-xl hover:bg-gray-300 transition-colors duration-200 font-medium">
            <i class="fas fa-times mr-2"></i>
            Batal
          </button>
          <button id="confirmBack" class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>
            Ya, Kembali
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('formPertanyaan');
      const submitBtn = document.getElementById('submitBtn');
      const backBtn = document.getElementById('backBtn');
      const confirmModal = document.getElementById('confirmModal');
      const cancelBack = document.getElementById('cancelBack');
      const confirmBack = document.getElementById('confirmBack');
      
      // Back button with confirmation modal
      if (backBtn) {
        backBtn.addEventListener('click', function(e) {
          e.preventDefault();
          confirmModal.classList.remove('hidden');
          confirmModal.querySelector('.bg-white').classList.remove('scale-95');
          confirmModal.querySelector('.bg-white').classList.add('scale-100');
        });
      }
      
      // Cancel back action
      if (cancelBack) {
        cancelBack.addEventListener('click', function() {
          confirmModal.querySelector('.bg-white').classList.remove('scale-100');
          confirmModal.querySelector('.bg-white').classList.add('scale-95');
          setTimeout(() => {
            confirmModal.classList.add('hidden');
          }, 200);
        });
      }
      
      // Confirm back action - fetch data, delete, and redirect with prefill
      if (confirmBack) {
        confirmBack.addEventListener('click', function() {
          // Show loading state
          confirmBack.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyiapkan...';
          confirmBack.disabled = true;
          
          const pendaftarUuid = '<?php echo $pendaftarUuid; ?>';
          const BASE_URL = '<?php echo BASE_URL; ?>';
          // First fetch the current pendaftar data for prefilling
          fetch(`${BASE_URL}api/pendaftar.php?action=read&uuid=` + pendaftarUuid, {
            method: 'GET',
            headers: {
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(pendaftarData => {
            console.log('Fetched data:', pendaftarData); // Debug log
            
            // Store the data in session storage for prefilling
            if (pendaftarData.success && pendaftarData.data) {
              const prefillData = {
                namaPendaftar: pendaftarData.data.namaPendaftar || '',
                email: pendaftarData.data.email || '',
                noWhatsapp: pendaftarData.data.noWhatsapp || '',
                usia: pendaftarData.data.usia || '',
                domisili: pendaftarData.data.domisili || '',
                departemen: pendaftarData.data.departemen || '',
                jabatan: pendaftarData.data.jabatan || '',
                motivasi: pendaftarData.data.motivasi || ''
              };
              console.log('Storing prefill data:', prefillData); // Debug log
              sessionStorage.setItem('prefillData', JSON.stringify(prefillData));
            } else {
              console.log('No data found or API error:', pendaftarData);
              
              // Fallback: use basic session data if available
              const fallbackData = {
                departemen: '<?php echo $departemen; ?>'
              };
              sessionStorage.setItem('prefillData', JSON.stringify(fallbackData));
            }
            
            // Now delete the registration data
            const BASE_URL = '<?php echo BASE_URL; ?>';
            return fetch(`${BASE_URL}api/pendaftar.php?action=delete`, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
              },
              body: JSON.stringify({ uuid: pendaftarUuid })
            });
          })
          .then(response => response.json())
          .then(data => {
            // Redirect with prefill flag after a small delay to ensure sessionStorage is set
            setTimeout(() => {
              window.location.href = 'formpendaftaran.php?prefill=1';
            }, 100);
          })
          .catch(error => {
            // Still redirect even if there's an error, but try to preserve some basic data
            console.log('Error during back operation:', error);
            
            // As fallback, try to get data from the current form if API fails
            const fallbackData = {
              departemen: '<?php echo $departemen; ?>'
            };
            sessionStorage.setItem('prefillData', JSON.stringify(fallbackData));
            
            window.location.href = 'formpendaftaran.php?prefill=1';
          });
        });
      }
      
      // Close modal when clicking outside
      confirmModal.addEventListener('click', function(e) {
        if (e.target === confirmModal) {
          cancelBack.click();
        }
      });
      
      // Character counter for each textarea
      <?php foreach ($questions as $question): ?>
      const textarea<?php echo $question['id']; ?> = document.getElementById('question_<?php echo $question['id']; ?>');
      const counter<?php echo $question['id']; ?> = document.getElementById('counter<?php echo $question['id']; ?>');
      
      if (textarea<?php echo $question['id']; ?>) {
        textarea<?php echo $question['id']; ?>.addEventListener('input', function() {
          counter<?php echo $question['id']; ?>.textContent = this.value.length;
          
          // Add visual feedback for required minimum characters
          if (this.hasAttribute('required')) {
            if (this.value.length >= 10) {
              this.classList.remove('border-red-300');
              this.classList.add('border-green-300');
            } else {
              this.classList.remove('border-green-300');
              this.classList.add('border-red-300');
            }
          }
        });
        
        // Initialize counter and styling
        counter<?php echo $question['id']; ?>.textContent = textarea<?php echo $question['id']; ?>.value.length;
        
        // Initial validation styling
        if (textarea<?php echo $question['id']; ?>.hasAttribute('required')) {
          const length = textarea<?php echo $question['id']; ?>.value.length;
          if (length >= 10) {
            textarea<?php echo $question['id']; ?>.classList.add('border-green-300');
          } else if (length > 0) {
            textarea<?php echo $question['id']; ?>.classList.add('border-red-300');
          }
        }
      }
      <?php endforeach; ?>
      
      // Form validation
      if (form) {
        form.addEventListener('submit', function(e) {
          const textareas = this.querySelectorAll('textarea[required]');
          let hasEmpty = false;
          let errorMessages = [];
          
          textareas.forEach(function(textarea, index) {
            const length = textarea.value.trim().length;
            if (length < 10) {
              hasEmpty = true;
              textarea.classList.add('border-red-500');
              errorMessages.push(`Pertanyaan ${index + 1} minimal 10 karakter`);
            } else {
              textarea.classList.remove('border-red-500');
              textarea.classList.add('border-green-300');
            }
          });
          
          if (hasEmpty) {
            e.preventDefault();
            alert('Mohon lengkapi semua jawaban:\n• ' + errorMessages.join('\n• '));
            return;
          }
          
          // Show loading state
          submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim Jawaban...';
          submitBtn.disabled = true;
          submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
        });
      }
      
      // Auto-resize textareas
      const textareas = document.querySelectorAll('textarea');
      textareas.forEach(function(textarea) {
        textarea.addEventListener('input', function() {
          this.style.height = 'auto';
          this.style.height = Math.max(this.scrollHeight, 100) + 'px';
        });
        
        // Initialize height
        textarea.style.height = 'auto';
        textarea.style.height = Math.max(textarea.scrollHeight, 100) + 'px';
      });
    });
  </script>

</body>
</html>
