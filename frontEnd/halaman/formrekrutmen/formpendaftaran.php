<?php
/**
 * Form Pendaftaran Anggota - PHP Version
 * Integrated with backend API
 */

// Load location data
$locationDataPath = dirname(__DIR__, 2) . '/data/dataDaerah.json';
$locationDataJson = json_encode(json_decode(file_get_contents($locationDataPath), true));

// Include config if not already included
if (!defined('SITE_NAME')) {
    require_once '../../config.php';
}

// Start session for form handling if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle cleanup request (when user goes back to home)
if (isset($_GET['cleanup']) && $_GET['cleanup'] === '1') {
    // Clear session variables
    unset($_SESSION['pendaftar_uuid']);
    unset($_SESSION['pendaftar_departemen']);
    
    // Return JSON response for AJAX requests
    if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Session cleared']);
        exit;
    }
}

// Handle event selection and loading
$selectedEvent = null;
$allEvents = [];
$eventError = false;

// Try to load events from database
try {
    $projectRoot = dirname(dirname(dirname(__DIR__)));
    $mainConfigPath = $projectRoot . '/config/config.php';
    $dbPath = $projectRoot . '/classes/Database.php';
    $eventPath = $projectRoot . '/classes/Event.php';
    
    if (file_exists($mainConfigPath) && file_exists($dbPath) && file_exists($eventPath)) {
        if (!defined('DB_HOST')) {
            @require_once $mainConfigPath;
        }
        require_once $dbPath;
        require_once $eventPath;
        
        set_time_limit(10);
        $eventModel = new Event();
        $publishedEvents = $eventModel->getAll(1, 50, '', 'published');
        
        if (isset($publishedEvents['data']) && is_array($publishedEvents['data'])) {
            $allEvents = $publishedEvents['data'];
        }
        
        // Check if event_uuid is provided in URL
        if (isset($_GET['event_uuid']) && !empty($_GET['event_uuid'])) {
            $selectedEvent = $eventModel->findByUuid($_GET['event_uuid']);
        }
        
        set_time_limit(0);
    } else {
        $eventError = true;
    }
} catch (Exception $e) {
    $eventError = true;
    error_log("Event loading error in form: " . $e->getMessage());
}

// Handle form submission
$message = '';
$messageType = '';
$pendaftarUuid = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Prepare data for API call
    $formData = [
        'namaPendaftar' => $_POST['namaPendaftar'] ?? '',
        'email' => $_POST['email'] ?? '',
        'noWhatsapp' => $_POST['noWhatsapp'] ?? '',
        'usia' => (int)($_POST['usia'] ?? 0),
        'domisili' => $_POST['domisili'] ?? '',
        'departemen' => $_POST['departemen'] ?? '',
        'jabatan' => $_POST['jabatan'] ?? '',
        'motivasi' => $_POST['motivasi'] ?? '',
        'event_uuid' => !empty($_POST['eventSelect']) ? $_POST['eventSelect'] : null,
        'status' => 'pending'
    ];
    
    // Call API to create pendaftar
    $apiUrl = 'https://temanrelawanindonesia.org/api/pendaftar.php?action=create';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($formData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response === false) {
        $message = 'Terjadi kesalahan koneksi. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $responseData = json_decode($response, true);
        
        if ($httpCode === 201 && $responseData['success']) {
            // Success
            $pendaftarUuid = $responseData['data']['uuid'] ?? '';
            $_SESSION['pendaftar_uuid'] = $pendaftarUuid;
            $_SESSION['pendaftar_departemen'] = $formData['departemen'];
            
            $message = 'Pendaftaran berhasil, ' . $formData['namaPendaftar'] . '! Terima kasih telah mendaftar.';
            $messageType = 'success';
            
            // Auto redirect after 1 second
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'formpertanyaan.php?departemen=" . urlencode($formData['departemen']) . "';
                }, 1000);
            </script>";
            
        } else {
            // Handle validation errors or API errors
            if (isset($responseData['errors'])) {
                $errorMessages = [];
                foreach ($responseData['errors'] as $field => $error) {
                    $errorMessages[] = $error;
                }
                $message = implode(', ', $errorMessages);
            } else {
                $message = $responseData['message'] ?? 'Terjadi kesalahan. Silakan coba lagi.';
            }
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Formulir Pendaftaran - Teman Relawan</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="../../assets/image/logo/logotriwhite.png">
  <link rel="shortcut icon" type="image/png" href="../../assets/image/logo/logotriwhite.png">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { 
      font-family: 'Inter', sans-serif; 
    }
    
    /* Ensure page starts from top */
    html {
      scroll-behavior: smooth;
    }
    
    /* Prevent any potential scroll restoration */
    html, body {
      scroll-behavior: auto;
      overflow-x: hidden;
    }
  </style>
</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen">

  <!-- Location Modal -->
  <div id="locationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-6 max-w-4xl w-full mx-4 shadow-2xl transform scale-95 transition-all duration-300">
      <div class="flex flex-col h-[600px]">
        <!-- Modal Header -->
        <div class="flex justify-between items-center mb-4 pb-4 border-b">
          <h3 class="text-xl font-bold text-gray-900">Pilih Lokasi</h3>
          <button onclick="closeLocationModal()" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times text-xl"></i>
          </button>
        </div>
        
        <!-- Modal Content -->
        <div class="flex flex-1 gap-6 overflow-hidden">
          <!-- Left Side - Provinsi List -->
          <div class="w-1/2 overflow-y-auto border-r pr-4">
            <h4 class="font-medium text-gray-700 mb-3">Provinsi</h4>
            <div id="provinsiList" class="space-y-2">
              <!-- Provinsi items will be populated here -->
            </div>
          </div>
          
          <!-- Right Side - Kota List -->
          <div class="w-1/2 overflow-y-auto pl-4">
            <h4 class="font-medium text-gray-700 mb-3">Kota/Kabupaten</h4>
            <div id="kotaList" class="space-y-2">
              <!-- Kota items will be populated here -->
            </div>
          </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="pt-4 mt-4 border-t flex justify-end gap-3">
          <button onclick="closeLocationModal()" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
            Batal
          </button>
          <button id="selectLocation" onclick="confirmLocationSelection()" disabled class="px-4 py-2 text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            Pilih Lokasi
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="min-h-screen py-8">
    <!-- Back Button -->
    <div class="max-w-4xl mx-auto mb-6 px-6">
      <button id="backBtn" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 transition-colors duration-200 group cursor-pointer">
        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-200"></i>
        <span class="font-medium">Kembali ke Beranda</span>
      </button>
    </div>

    <!-- Professional Header Section -->
    <div class="max-w-4xl mx-auto mb-8 text-center px-6">
      <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
        <div class="mb-6">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-users text-white text-2xl"></i>
          </div>
          <h1 class="text-3xl font-bold text-gray-900 mb-3">Bergabung Sebagai Relawan</h1>
          <p class="text-gray-600 text-lg leading-relaxed">
            Jadilah bagian dari perubahan positif untuk masyarakat. 
            Isi formulir di bawah untuk memulai perjalanan Anda bersama kami.
          </p>
        </div>
        
        <!-- Steps Indicator -->
        <div class="flex justify-center items-center gap-4 text-sm">
          <div class="flex items-center gap-2 text-blue-600 font-medium">
            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</div>
            <span>Data Diri</span>
          </div>
          <div class="w-8 h-px bg-gray-300"></div>
          <div class="flex items-center gap-2 text-gray-400">
            <div class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-xs font-bold">2</div>
            <span>Pertanyaan</span>
          </div>
          <div class="w-8 h-px bg-gray-300"></div>
          <div class="flex items-center gap-2 text-gray-400">
            <div class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-xs font-bold">3</div>
            <span>Selesai</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Form Container -->
    <div id="daftarrelawan" class="max-w-4xl mx-auto p-6">
      <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 lg:p-12">

      <!-- Success/Error Message -->
      <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-xl border-l-4 <?php echo $messageType === 'error' ? 'bg-red-50 border-red-400 text-red-800' : 'bg-green-50 border-green-400 text-green-800'; ?>">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <i class="<?php echo $messageType === 'error' ? 'fas fa-exclamation-triangle text-red-500' : 'fas fa-check-circle text-green-500'; ?> text-lg"></i>
            </div>
            <div class="ml-3">
              <p class="font-medium"><?php echo htmlspecialchars($message); ?></p>
              <?php if ($messageType === 'success'): ?>
                <div class="mt-2 text-sm flex items-center">
                  <i class="fas fa-clock mr-2"></i>
                  Anda akan dialihkan ke halaman pertanyaan dalam 1 detik...
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <form id="formPendaftaran" method="POST" action="" novalidate>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8"
          
          <!-- Nama Lengkap -->
          <div class="space-y-2">
            <label for="namaPendaftar" class="block text-sm font-semibold text-gray-800">
              <i class="fas fa-user text-blue-500 mr-2"></i>Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input 
              type="text" 
              id="namaPendaftar"
              name="namaPendaftar" 
              placeholder="Masukkan nama lengkap Anda" 
              required 
              value="<?php echo htmlspecialchars($_POST['namaPendaftar'] ?? ''); ?>"
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300" 
            />
          </div>

          <!-- Email -->
          <div class="space-y-2">
            <label for="email" class="block text-sm font-semibold text-gray-800">
              <i class="fas fa-envelope text-blue-500 mr-2"></i>Email Aktif <span class="text-red-500">*</span>
            </label>
            <input 
              type="email" 
              id="email"
              name="email" 
              placeholder="contoh@email.com" 
              required 
              value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300" 
            />
          </div>

          <!-- WhatsApp -->
          <div class="space-y-2">
            <label for="noWhatsapp" class="block text-sm font-semibold text-gray-800">
              <i class="fab fa-whatsapp text-green-500 mr-2"></i>Nomor WhatsApp <span class="text-red-500">*</span>
            </label>
            <input 
              type="tel" 
              id="noWhatsapp"
              name="noWhatsapp" 
              placeholder="62xxxxxxxxxx" 
              required 
              maxlength="13"
              value="<?php echo htmlspecialchars($_POST['noWhatsapp'] ?? ''); ?>"
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300" 
            />
            <p class="text-xs text-gray-500 flex items-center mt-1">
              <i class="fas fa-info-circle mr-1"></i>
              Format: 62xxxxxxxxxx
            </p>
          </div>

          <!-- Usia -->
          <div class="space-y-2">
            <label for="usia" class="block text-sm font-semibold text-gray-800">
              <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>Usia <span class="text-red-500">*</span>
            </label>
            <input 
              type="number" 
              id="usia"
              name="usia" 
              placeholder="Contoh: 25" 
              required 
              min="16" 
              max="70"
              value="<?php echo htmlspecialchars($_POST['usia'] ?? ''); ?>"
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300" 
            />
            <p class="text-xs text-gray-500 flex items-center mt-1">
              <i class="fas fa-info-circle mr-1"></i>
              Usia minimal 16 tahun dan maksimal 70 tahun
            </p>
          </div>

          <!-- Domisili -->
          <div class="space-y-2">
            <div class="flex justify-between items-center">
              <label for="domisili" class="block text-sm font-semibold text-gray-800">
                <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>Domisili (Kota/Kabupaten) <span class="text-red-500">*</span>
              </label>
              <button 
                type="button"
                onclick="openLocationModal()"
                class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center gap-1"
              >
                <i class="fas fa-search"></i>
                Pilih Lokasi
              </button>
            </div>
            <input 
              type="text" 
              id="domisili"
              name="domisili" 
              placeholder="Pilih lokasi dari daftar" 
              required 
              readonly
              value="<?php echo htmlspecialchars($_POST['domisili'] ?? ''); ?>"
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300 cursor-pointer bg-gray-50" 
              onclick="openLocationModal()"
            />
          </div>

          <!-- Event Selection -->
          <div class="space-y-2 lg:col-span-2">
            <label for="eventSelect" class="block text-sm font-semibold text-gray-800">
              <i class="fas fa-calendar-check text-green-500 mr-2"></i>Pilih Event <span class="text-gray-400">(Opsional)</span>
            </label>
            <?php if (!empty($allEvents) && !$eventError): ?>
              <select 
                name="eventSelect" 
                id="eventSelect" 
                class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300 appearance-none bg-white"
                onchange="showEventDetails(this.value)"
              >
                <option value="">-- Pilih Event (Opsional) --</option>
                <?php foreach ($allEvents as $event): ?>
                  <option value="<?php echo htmlspecialchars($event['uuid']); ?>" 
                          <?php echo ($selectedEvent && $selectedEvent['uuid'] === $event['uuid']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($event['title']); ?> - <?php echo date('d M Y', strtotime($event['start_date'])); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            <?php else: ?>
              <div class="w-full border-2 border-gray-200 p-4 rounded-xl bg-gray-50 text-gray-500 text-center">
                <i class="fas fa-info-circle mr-2"></i>
                Belum ada event tersedia saat ini
              </div>
            <?php endif; ?>
            
            <!-- Event Details Display -->
            <div id="eventDetails" class="hidden mt-4 p-4 bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-200">
              <div class="flex flex-col md:flex-row gap-4">
                <div class="md:w-1/3">
                  <img id="eventImage" src="" alt="Event Image" class="w-full h-32 object-cover rounded-lg shadow-md">
                </div>
                <div class="md:w-2/3">
                  <h4 id="eventTitle" class="text-lg font-bold text-gray-800 mb-2"></h4>
                  <p id="eventDescription" class="text-gray-600 text-sm mb-3 leading-relaxed"></p>
                  <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                    <div class="flex items-center gap-1">
                      <i class="fas fa-calendar text-blue-500"></i>
                      <span id="eventDate"></span>
                    </div>
                    <div class="flex items-center gap-1">
                      <i class="fas fa-map-marker-alt text-red-500"></i>
                      <span id="eventLocation"></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Departemen -->
          <div class="space-y-2">
            <label for="departemen" class="block text-sm font-semibold text-gray-800">
              <i class="fas fa-building text-blue-500 mr-2"></i>Departemen yang Ingin Diikuti <span class="text-red-500">*</span>
            </label>
            <select 
              name="departemen" 
              id="departemen" 
              required 
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300 appearance-none bg-white"
            >
              <option value="">-- Pilih Departemen --</option>
              <option value="sosial" <?php echo ($_POST['departemen'] ?? '') === 'sosial' ? 'selected' : ''; ?>>
                🤝 Sosial
              </option>
              <option value="pendidikan" <?php echo ($_POST['departemen'] ?? '') === 'pendidikan' ? 'selected' : ''; ?>>
                📚 Pendidikan
              </option>
              <option value="medinfo" <?php echo ($_POST['departemen'] ?? '') === 'medinfo' ? 'selected' : ''; ?>>
                📱 Media & Informasi
              </option>
              <option value="topman" <?php echo ($_POST['departemen'] ?? '') === 'topman' ? 'selected' : ''; ?>>
                🗺️ Topografi & Manajemen
              </option>
            </select>
          </div>

          <!-- Jabatan/Posisi yang Diminati -->
          <div class="space-y-2">
            <label for="jabatan" class="block text-sm font-semibold text-gray-800">
              <i class="fas fa-user-tie text-purple-500 mr-2"></i>Posisi/Jabatan yang Diminati <span class="text-gray-400">(Opsional)</span>
            </label>
            <select 
              name="jabatan" 
              id="jabatan" 
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300 appearance-none bg-white"
            >
              <option value="">-- Pilih Posisi (Opsional) --</option>
              <option value="anggota" <?php echo ($_POST['jabatan'] ?? '') === 'anggota' ? 'selected' : ''; ?>>
                👤 Anggota
              </option>
              <option value="koordinator" <?php echo ($_POST['jabatan'] ?? '') === 'koordinator' ? 'selected' : ''; ?>>
                📋 Koordinator
              </option>
              <option value="asisten_koordinator" <?php echo ($_POST['jabatan'] ?? '') === 'asisten_koordinator' ? 'selected' : ''; ?>>
                🤝 Asisten Koordinator
              </option>
              <option value="sekretaris" <?php echo ($_POST['jabatan'] ?? '') === 'sekretaris' ? 'selected' : ''; ?>>
                📝 Sekretaris
              </option>
              <option value="bendahara" <?php echo ($_POST['jabatan'] ?? '') === 'bendahara' ? 'selected' : ''; ?>>
                💰 Bendahara
              </option>
              <option value="humas" <?php echo ($_POST['jabatan'] ?? '') === 'humas' ? 'selected' : ''; ?>>
                📢 Hubungan Masyarakat
              </option>
            </select>
            <p class="text-xs text-gray-500 flex items-center mt-1">
              <i class="fas fa-info-circle mr-1"></i>
              Jabatan ini bersifat opsional dan dapat disesuaikan berdasarkan kebutuhan departemen
            </p>
          </div>

          <!-- Motivasi (Optional) -->
          <div class="space-y-2 lg:col-span-2">
            <label for="motivasi" class="block text-sm font-semibold text-gray-800">
              <i class="fas fa-heart text-blue-500 mr-2"></i>Motivasi Bergabung <span class="text-gray-400">(Opsional)</span>
            </label>
            <textarea 
              name="motivasi" 
              id="motivasi"
              placeholder="Ceritakan motivasi Anda untuk bergabung dengan organisasi kami..." 
              rows="4"
              class="w-full border-2 border-gray-200 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 hover:border-gray-300 resize-none"
            ><?php echo htmlspecialchars($_POST['motivasi'] ?? ''); ?></textarea>
          </div>

          <!-- Submit Button -->
          <div class="pt-4 lg:col-span-2">
            <button 
              type="submit" 
              id="submitBtn"
              class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 px-6 rounded-xl hover:from-blue-700 hover:to-indigo-700 focus:ring-4 focus:ring-blue-300 focus:ring-offset-2 transition-all duration-300 flex items-center justify-center gap-3 font-semibold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
              <?php echo $messageType === 'success' ? 'disabled' : ''; ?>
            >
              <i class="fas fa-user-plus text-xl"></i>
              Daftar Sekarang
            </button>
          </div>
        </div>
      </form>

      <!-- Info Section -->
      <div class="mt-8 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
              <i class="fas fa-info-circle text-blue-600 text-lg"></i>
            </div>
          </div>
          <div class="text-sm text-blue-800">
            <p class="font-semibold mb-3 text-base">Informasi Penting:</p>
            <ul class="space-y-2">
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Pastikan data yang Anda masukkan benar dan valid</span>
              </li>
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Email akan digunakan untuk konfirmasi pendaftaran</span>
              </li>
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Nomor WhatsApp akan digunakan untuk komunikasi selanjutnya</span>
              </li>
              <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-blue-500 mt-0.5 text-xs"></i>
                <span>Setelah mengisi form ini, Anda akan melanjutkan ke pertanyaan khusus departemen</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
      </div>
    </div>
  </div>

  <!-- Back Confirmation Modal -->
  <div id="backModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md mx-4 shadow-2xl transform scale-95 transition-all duration-300">
      <div class="text-center">
        <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-question-circle text-orange-600 text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Konfirmasi Keluar</h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          Apakah Anda yakin ingin kembali ke beranda? 
          <span class="font-semibold text-orange-600">Data pendaftaran yang sudah diisi akan dihapus</span> 
          dan Anda harus mengisi ulang dari awal jika ingin mendaftar lagi.
        </p>
        <div class="flex gap-3">
          <button id="cancelBack" class="flex-1 px-4 py-3 bg-gray-200 text-gray-800 rounded-xl hover:bg-gray-300 transition-colors duration-200 font-medium">
            <i class="fas fa-times mr-2"></i>
            Batal
          </button>
          <button id="confirmBack" class="flex-1 px-4 py-3 bg-orange-600 text-white rounded-xl hover:bg-orange-700 transition-colors duration-200 font-medium">
            <i class="fas fa-trash mr-2"></i>
            Hapus & Keluar
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Error Modal -->
  <div id="errorModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md mx-4 shadow-2xl transform scale-95 transition-all duration-300">
      <div class="text-center">
        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Periksa Kembali Form Anda</h3>
        <div id="errorContent" class="text-gray-600 mb-6 text-left">
          <!-- Error messages will be inserted here -->
        </div>
        <button id="closeErrorModal" class="w-full px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 font-medium">
          <i class="fas fa-check mr-2"></i>
          Saya Mengerti
        </button>
      </div>
    </div>
  </div>

  <script>
    // Location Data
    const locationData = <?php 
      $jsonData = file_get_contents(dirname(__DIR__, 2) . '/data/dataDaerah.json');
      echo $jsonData;
    ?>;
    
    // Event Data
    const eventData = <?php echo json_encode($allEvents); ?>;
    
    let selectedProvinsi = '';
    let selectedKota = '';
    
    // Function to show event details when an event is selected
    function showEventDetails(eventUuid) {
      const eventDetails = document.getElementById('eventDetails');
      
      if (!eventUuid) {
        eventDetails.classList.add('hidden');
        return;
      }
      
      // Find the selected event
      const selectedEvent = eventData.find(event => event.uuid === eventUuid);
      
      if (selectedEvent) {
        // Update event details
        document.getElementById('eventTitle').textContent = selectedEvent.title;
        document.getElementById('eventDescription').textContent = selectedEvent.description || 'Deskripsi event tidak tersedia.';
        
        // Format date
        const startDate = new Date(selectedEvent.start_date);
        const formattedDate = startDate.toLocaleDateString('id-ID', {
          weekday: 'long',
          year: 'numeric',
          month: 'long',
          day: 'numeric'
        });
        document.getElementById('eventDate').textContent = formattedDate;
        
        // Set location
        document.getElementById('eventLocation').textContent = selectedEvent.location || 'Lokasi akan ditentukan';
        
        // Set image
        const eventImage = document.getElementById('eventImage');
        if (selectedEvent.image_path) {
          eventImage.src = '/admin/uploads/imgEvent/' + selectedEvent.image_path;
          eventImage.alt = selectedEvent.title;
        } else {
          eventImage.src = '../../assets/image/example.png';
          eventImage.alt = 'Event Image';
        }
        
        // Show the details section
        eventDetails.classList.remove('hidden');
        
        // Smooth scroll to event details
        setTimeout(() => {
          eventDetails.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
      }
    }
    
    function openLocationModal() {
      const modal = document.getElementById('locationModal');
      const provinsiList = document.getElementById('provinsiList');
      
      // Clear previous selection
      selectedProvinsi = '';
      selectedKota = '';
      updateSelectButton();
      
      // Clear kota list
      document.getElementById('kotaList').innerHTML = '';
      
      // Populate provinsi list
      provinsiList.innerHTML = locationData.provinsi.map(prov => `
        <button
          class="w-full text-left px-4 py-2 rounded-lg hover:bg-blue-50 focus:outline-none provinsi-item"
          data-provinsi="${prov.nama}"
        >
          ${prov.nama}
        </button>
      `).join('');
      
      // Add click handlers to provinsi items
      document.querySelectorAll('.provinsi-item').forEach(btn => {
        btn.addEventListener('click', function() {
          const provinsi = this.dataset.provinsi;
          selectedProvinsi = provinsi;
          selectedKota = ''; // Reset selected kota when province changes
          
          // Update UI
          document.querySelectorAll('.provinsi-item').forEach(item => 
            item.classList.remove('bg-blue-50', 'text-blue-700', 'font-medium'));
          this.classList.add('bg-blue-50', 'text-blue-700', 'font-medium');
          
          // Show kota list for selected provinsi
          const kotaList = document.getElementById('kotaList');
          const provinsiData = locationData.provinsi.find(p => p.nama === provinsi);
          
          kotaList.innerHTML = provinsiData.kota.map(kota => `
            <button
              class="w-full text-left px-4 py-2 rounded-lg hover:bg-blue-50 focus:outline-none kota-item"
              data-kota="${kota}"
            >
              ${kota}
            </button>
          `).join('');
          
          // Add click handlers to kota items
          document.querySelectorAll('.kota-item').forEach(btn => {
            btn.addEventListener('click', function() {
              const kota = this.dataset.kota;
              selectedKota = kota;
              
              // Update UI
              document.querySelectorAll('.kota-item').forEach(item => 
                item.classList.remove('bg-blue-50', 'text-blue-700', 'font-medium'));
              this.classList.add('bg-blue-50', 'text-blue-700', 'font-medium');
              
              updateSelectButton();
            });
          });
          
          updateSelectButton();
        });
      });
      
      modal.classList.remove('hidden');
      modal.querySelector('.bg-white').classList.remove('scale-95');
      modal.querySelector('.bg-white').classList.add('scale-100');
    }
    
    function closeLocationModal() {
      const modal = document.getElementById('locationModal');
      modal.querySelector('.bg-white').classList.remove('scale-100');
      modal.querySelector('.bg-white').classList.add('scale-95');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 200);
    }
    
    function updateSelectButton() {
      const selectBtn = document.getElementById('selectLocation');
      selectBtn.disabled = !(selectedProvinsi && selectedKota);
    }
    
    function confirmLocationSelection() {
      if (selectedProvinsi && selectedKota) {
        document.getElementById('domisili').value = `${selectedProvinsi}, ${selectedKota}`;
        closeLocationModal();
      }
    }
    
    // Ensure page starts from top - multiple approaches for compatibility
    if (history.scrollRestoration) {
      history.scrollRestoration = 'manual';
    }
    
    // Immediate scroll to top
    window.scrollTo(0, 0);
    document.documentElement.scrollTop = 0;
    document.body.scrollTop = 0;
    
    // Also handle when page is fully loaded
    window.addEventListener('load', function() {
      setTimeout(function() {
        window.scrollTo(0, 0);
        document.documentElement.scrollTop = 0;
        document.body.scrollTop = 0;
      }, 10);
    });
    
    document.addEventListener('DOMContentLoaded', function() {
      // Force scroll to top when DOM is ready
      window.scrollTo(0, 0);
      document.documentElement.scrollTop = 0;
      document.body.scrollTop = 0;
      
      const form = document.getElementById('formPendaftaran');
      const submitBtn = document.getElementById('submitBtn');
      const errorModal = document.getElementById('errorModal');
      const errorContent = document.getElementById('errorContent');
      const closeErrorModal = document.getElementById('closeErrorModal');
      
      // Back button confirmation modal elements
      const backBtn = document.getElementById('backBtn');
      const backModal = document.getElementById('backModal');
      const cancelBack = document.getElementById('cancelBack');
      const confirmBack = document.getElementById('confirmBack');
      
      // Check for prefill data from session storage (when coming back from questions form)
      const urlParams = new URLSearchParams(window.location.search);
      const shouldPrefill = urlParams.get('prefill') === '1';
      
      // Check if event is pre-selected from URL and show details
      const eventSelect = document.getElementById('eventSelect');
      if (eventSelect && eventSelect.value) {
        showEventDetails(eventSelect.value);
      }
      
      if (shouldPrefill) {
        const prefillData = sessionStorage.getItem('prefillData');
        console.log('Prefill check - shouldPrefill:', shouldPrefill);
        console.log('Prefill data from storage:', prefillData);
        
        if (prefillData) {
          try {
            const data = JSON.parse(prefillData);
            console.log('Parsed prefill data:', data);
            
            // Fill form fields with previous data
            if (data.namaPendaftar) {
              document.getElementById('namaPendaftar').value = data.namaPendaftar;
              document.getElementById('namaPendaftar').classList.add('border-green-300');
            }
            if (data.email) {
              document.getElementById('email').value = data.email;
              document.getElementById('email').classList.add('border-green-300');
            }
            if (data.noWhatsapp) {
              document.getElementById('noWhatsapp').value = data.noWhatsapp;
              document.getElementById('noWhatsapp').classList.add('border-green-300');
            }
            if (data.usia) {
              document.getElementById('usia').value = data.usia;
              document.getElementById('usia').classList.add('border-green-300');
            }
            if (data.domisili) {
              document.getElementById('domisili').value = data.domisili;
              document.getElementById('domisili').classList.add('border-green-300');
            }
            if (data.departemen) {
              document.getElementById('departemen').value = data.departemen;
              document.getElementById('departemen').classList.add('border-green-300');
            }
            if (data.jabatan) {
              document.getElementById('jabatan').value = data.jabatan;
              document.getElementById('jabatan').classList.add('border-green-300');
            }
            if (data.motivasi) {
              document.getElementById('motivasi').value = data.motivasi;
            }
            
            // Clear the prefill data from session storage
            sessionStorage.removeItem('prefillData');
            
            console.log('Form fields populated successfully');
            
            // Show success message
            const successDiv = document.createElement('div');
            successDiv.className = 'mb-6 p-4 rounded-xl border-l-4 bg-blue-50 border-blue-400 text-blue-800';
            successDiv.innerHTML = `
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                </div>
                <div class="ml-3">
                  <p class="font-medium">Data sebelumnya telah dimuat kembali</p>
                  <p class="text-sm mt-1">Anda dapat melanjutkan pendaftaran atau mengubah data sesuai kebutuhan</p>
                </div>
              </div>
            `;
            
            // Insert the message at the top of the form container
            const formContainer = document.querySelector('#daftarrelawan .bg-white');
            formContainer.insertBefore(successDiv, formContainer.firstChild);
            
            // Auto-remove the message after 8 seconds
            setTimeout(() => {
              successDiv.style.opacity = '0';
              successDiv.style.transition = 'opacity 0.5s ease';
              setTimeout(() => {
                if (successDiv.parentNode) {
                  successDiv.parentNode.removeChild(successDiv);
                }
              }, 500);
            }, 8000);
            
          } catch (error) {
            console.log('Error parsing prefill data:', error);
            sessionStorage.removeItem('prefillData');
          }
        } else {
          console.log('No prefill data found in sessionStorage');
        }
        
        // Clean up URL parameter
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
      }
      
      // Back button with confirmation modal
      if (backBtn) {
        backBtn.addEventListener('click', function(e) {
          e.preventDefault();
          backModal.classList.remove('hidden');
          backModal.querySelector('.bg-white').classList.remove('scale-95');
          backModal.querySelector('.bg-white').classList.add('scale-100');
        });
      }
      
      // Cancel back action
      if (cancelBack) {
        cancelBack.addEventListener('click', function() {
          backModal.querySelector('.bg-white').classList.remove('scale-100');
          backModal.querySelector('.bg-white').classList.add('scale-95');
          setTimeout(() => {
            backModal.classList.add('hidden');
          }, 200);
        });
      }
      
      // Confirm back action - check for pending registration and clean up
      if (confirmBack) {
        confirmBack.addEventListener('click', function() {
          // Show loading state
          confirmBack.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Membersihkan...';
          confirmBack.disabled = true;
          
          // Check if there's a pending registration to delete
          const pendaftarUuid = '<?php echo $_SESSION["pendaftar_uuid"] ?? ""; ?>';
          console.log('Pending registration UUID:', pendaftarUuid);
          
          if (pendaftarUuid) {
            // Delete the pending registration and related answers
            const BASE_URL = '<?php echo BASE_URL; ?>';
            fetch(`https://temanrelawanindonesia.org/api/pendaftar.php?action=delete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ 
                    uuid: pendaftarUuid,
                    deleteAnswers: true // This flag will trigger the deletion of answers
                })
            })
            .then(response => response.json())
            .then(data => {
                // Clear session and redirect regardless of delete success
                fetch('formpendaftaran.php?cleanup=1')
                    .then(() => {
                        window.location.href = '../../index.php';
                    })
                    .catch(() => {
                        window.location.href = '../../index.php';
                    });
            })
            .catch(error => {
                // Redirect even if there's an error
                window.location.href = '../../index.php';
            });
          } else {
            // No pending registration, just clear session and redirect
            fetch('formpendaftaran.php?cleanup=1', {
              method: 'GET',
              headers: {
                'Accept': 'application/json'
              }
            })
            .then(() => {
              sessionStorage.clear();
              window.location.href = '../../index.php';
            })
            .catch(() => {
              sessionStorage.clear();
              window.location.href = '../../index.php';
            });
          }
        });
      }
      
      // Close back modal when clicking outside
      backModal.addEventListener('click', function(e) {
        if (e.target === backModal) {
          cancelBack.click();
        }
      });
      
      // Function to show error modal
      function showErrorModal(errors) {
        let errorHtml = '<div class="space-y-3">';
        errorHtml += '<p class="font-semibold text-red-600 mb-3">Mohon perbaiki kesalahan berikut:</p>';
        errorHtml += '<ul class="space-y-2">';
        
        errors.forEach(function(error) {
          errorHtml += '<li class="flex items-start gap-2">';
          errorHtml += '<i class="fas fa-times-circle text-red-500 mt-0.5 text-sm"></i>';
          errorHtml += '<span class="text-sm">' + error + '</span>';
          errorHtml += '</li>';
        });
        
        errorHtml += '</ul></div>';
        errorContent.innerHTML = errorHtml;
        
        errorModal.classList.remove('hidden');
        errorModal.querySelector('.bg-white').classList.remove('scale-95');
        errorModal.querySelector('.bg-white').classList.add('scale-100');
      }
      
      // Close modal function
      function closeModal() {
        errorModal.querySelector('.bg-white').classList.remove('scale-100');
        errorModal.querySelector('.bg-white').classList.add('scale-95');
        setTimeout(() => {
          errorModal.classList.add('hidden');
        }, 200);
      }
      
      // Close modal event listeners
      closeErrorModal.addEventListener('click', closeModal);
      errorModal.addEventListener('click', function(e) {
        if (e.target === errorModal) {
          closeModal();
        }
      });
      
      // Form validation
      form.addEventListener('submit', function(e) {
        const departemen = document.getElementById('departemen').value;
        const nama = document.getElementById('namaPendaftar').value.trim();
        const email = document.getElementById('email').value.trim();
        const wa = document.getElementById('noWhatsapp').value.trim();
        const usia = document.getElementById('usia').value;
        const domisili = document.getElementById('domisili').value.trim();
        
        let errors = [];
        
        // Basic validation
        if (!nama) {
          errors.push('Nama lengkap wajib diisi');
          document.getElementById('namaPendaftar').classList.add('border-red-500');
        } else {
          document.getElementById('namaPendaftar').classList.remove('border-red-500');
        }
        
        if (!email) {
          errors.push('Email aktif wajib diisi');
          document.getElementById('email').classList.add('border-red-500');
        } else {
          document.getElementById('email').classList.remove('border-red-500');
        }
        
        if (!wa) {
          errors.push('Nomor WhatsApp wajib diisi');
          document.getElementById('noWhatsapp').classList.add('border-red-500');
        } else {
          document.getElementById('noWhatsapp').classList.remove('border-red-500');
        }
        
        if (!usia) {
          errors.push('Usia wajib diisi');
          document.getElementById('usia').classList.add('border-red-500');
        } else {
          document.getElementById('usia').classList.remove('border-red-500');
        }
        
        if (!domisili) {
          errors.push('Domisili wajib diisi');
          document.getElementById('domisili').classList.add('border-red-500');
        } else {
          document.getElementById('domisili').classList.remove('border-red-500');
        }
        
        if (!departemen) {
          errors.push('Departemen wajib dipilih');
          document.getElementById('departemen').classList.add('border-red-500');
        } else {
          document.getElementById('departemen').classList.remove('border-red-500');
        }
        
        // Age validation
        if (usia && (usia < 16 || usia > 70)) {
          errors.push('Usia harus antara 16-70 tahun');
          document.getElementById('usia').classList.add('border-red-500');
        }
        
        // Email validation
        if (email) {
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!emailRegex.test(email)) {
            errors.push('Format email tidak valid (contoh: nama@email.com)');
            document.getElementById('email').classList.add('border-red-500');
          }
        }
        
        // WhatsApp validation
        if (wa) {
          const waRegex = /^(\+?62|0)[0-9]{8,13}$/;
          if (!waRegex.test(wa)) {
            errors.push('Format nomor WhatsApp tidak valid (gunakan format: 08xxxxxxxxxx)');
            document.getElementById('noWhatsapp').classList.add('border-red-500');
          }
        }
        
        // If there are errors, show modal and prevent submission
        if (errors.length > 0) {
          e.preventDefault();
          showErrorModal(errors);
          return;
        }
        
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
      });
      
      // Phone number formatting
      document.getElementById('noWhatsapp').addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        
        // Limit to 13 characters
        if (value.length > 13) {
          value = value.substring(0, 13);
        }
        
        // Auto-format Indonesian phone numbers
        if (value.startsWith('0')) {
          value = '62' + value.substring(1);
        } else if (!value.startsWith('62') && value.length > 0) {
          value = '62' + value;
        }
        
        // Final check for length limit after formatting
        if (value.length > 13) {
          value = value.substring(0, 13);
        }
        
        e.target.value = value;
        
        // Real-time validation
        const waRegex = /^(\+?62|0)[0-9]{8,13}$/;
        if (value && !waRegex.test(value)) {
          this.classList.add('border-red-300');
          this.classList.remove('border-green-300');
        } else if (value) {
          this.classList.remove('border-red-300');
          this.classList.add('border-green-300');
        } else {
          this.classList.remove('border-red-300', 'border-green-300');
        }
      });
      
      // Real-time email validation
      document.getElementById('email').addEventListener('input', function(e) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const value = e.target.value.trim();
        
        if (value && !emailRegex.test(value)) {
          this.classList.add('border-red-300');
          this.classList.remove('border-green-300');
        } else if (value) {
          this.classList.remove('border-red-300');
          this.classList.add('border-green-300');
        } else {
          this.classList.remove('border-red-300', 'border-green-300');
        }
      });
      
      // Real-time age validation
      document.getElementById('usia').addEventListener('input', function(e) {
        const value = parseInt(e.target.value);
        
        if (value && (value < 16 || value > 70)) {
          this.classList.add('border-red-300');
          this.classList.remove('border-green-300');
        } else if (value) {
          this.classList.remove('border-red-300');
          this.classList.add('border-green-300');
        } else {
          this.classList.remove('border-red-300', 'border-green-300');
        }
      });
      
      // Real-time validation for required fields
      ['namaPendaftar', 'domisili'].forEach(function(fieldId) {
        document.getElementById(fieldId).addEventListener('input', function(e) {
          const value = e.target.value.trim();
          
          if (value) {
            this.classList.remove('border-red-300');
            this.classList.add('border-green-300');
          } else {
            this.classList.remove('border-red-300', 'border-green-300');
          }
        });
      });
      
      // Department selection validation
      document.getElementById('departemen').addEventListener('change', function(e) {
        if (e.target.value) {
          this.classList.remove('border-red-300');
          this.classList.add('border-green-300');
        } else {
          this.classList.remove('border-red-300', 'border-green-300');
        }
      });
      
      // Jabatan selection validation (optional field)
      document.getElementById('jabatan').addEventListener('change', function(e) {
        if (e.target.value) {
          this.classList.remove('border-red-300');
          this.classList.add('border-green-300');
        } else {
          this.classList.remove('border-red-300', 'border-green-300');
        }
      });
      
      // Capitalize name and domisili
      function capitalizeInput(inputId) {
        document.getElementById(inputId).addEventListener('input', function(e) {
          const words = e.target.value.split(' ');
          const capitalizedWords = words.map(word => 
            word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
          );
          e.target.value = capitalizedWords.join(' ');
        });
      }
      
      capitalizeInput('namaPendaftar');
      capitalizeInput('domisili');
    });
  </script>

</body>
</html>
