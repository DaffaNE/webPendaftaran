<?php
session_start();
require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/Contact.php';
require_once '../classes/Admin.php';
require_once '../classes/Session.php';

// Check if admin is logged in
if (!Session::isLoggedIn()) {
    header('Location: loginAdmin.php');
    exit;
}

$contact = new Contact();

// Handle CRUD operations
$action = $_POST['action'] ?? $_GET['action'] ?? null;
$message = '';
$messageType = '';

// Handle AJAX request for view details
if (isset($_GET['ajax']) && $_GET['ajax'] === 'view' && isset($_GET['uuid'])) {
    header('Content-Type: application/json');
    try {
        $uuid = $_GET['uuid'];
        $contactData = $contact->findByUuid($uuid);
        if ($contactData) {
            echo json_encode(['success' => true, 'data' => $contactData]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        switch ($action) {
            case 'mark_read':
                $uuid = $_POST['uuid'] ?? '';
                if (empty($uuid)) {
                    throw new Exception('UUID tidak ditemukan');
                }
                $result = $contact->markAsRead($uuid);
                $message = $result['message'];
                $messageType = 'success';
                break;
                
            case 'mark_unread':
                $uuid = $_POST['uuid'] ?? '';
                if (empty($uuid)) {
                    throw new Exception('UUID tidak ditemukan');
                }
                $result = $contact->markAsUnread($uuid);
                $message = $result['message'];
                $messageType = 'success';
                break;
                
            case 'delete':
                $uuid = $_POST['uuid'] ?? '';
                if (empty($uuid)) {
                    throw new Exception('UUID tidak ditemukan');
                }
                $result = $contact->delete($uuid);
                $message = $result['message'];
                $messageType = 'success';
                break;
                
            default:
                throw new Exception('Aksi tidak valid');
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = 'error';
    }
}

// Get contacts with pagination and search
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$search = trim($_GET['search'] ?? '');
$limit = 10;

try {
    $contactsData = $contact->getAll($page, $limit, $search);
    $contacts = $contactsData['data'];
    $totalPages = $contactsData['total_pages'];
    $totalRecords = $contactsData['total'];
    $unreadCount = $contact->getUnreadCount();
    
    // Get additional statistics
    $todayContacts = 0;
    $weekContacts = 0;
    $monthContacts = 0;
    
    foreach ($contacts as $contactItem) {
        $contactDate = new DateTime($contactItem['created_at']);
        $now = new DateTime();
        $today = new DateTime('today');
        $weekAgo = new DateTime('-7 days');
        $monthAgo = new DateTime('-30 days');
        
        if ($contactDate >= $today) {
            $todayContacts++;
        }
        if ($contactDate >= $weekAgo) {
            $weekContacts++;
        }
        if ($contactDate >= $monthAgo) {
            $monthContacts++;
        }
    }
} catch (Exception $e) {
    $contacts = [];
    $totalPages = 0;
    $totalRecords = 0;
    $unreadCount = 0;
    $todayContacts = 0;
    $weekContacts = 0;
    $monthContacts = 0;
    $message = 'Error loading data: ' . $e->getMessage();
    $messageType = 'error';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesan Masuk - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/admin-style.css">
    
    <!-- Chart.js for statistics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }
        
        .message-card {
            background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
        }
        
        .stats-card {
            transition: all 0.3s ease;
            transform: translateY(0);
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .contact-row {
            transition: all 0.3s ease;
        }
        
        .priority-high {
            border-left: 4px solid #ef4444;
        }
        
        .priority-medium {
            border-left: 4px solid #f59e0b;
        }
        
        .priority-low {
            border-left: 4px solid #10b981;
        }
        
        .floating-action {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .user-badge {
            background: linear-gradient(45deg, #6366f1 0%, #8b5cf6 100%);
        }
    </style>
    <link rel="icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <link rel="shortcut icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
</head>

<body class="bg-gray-50 font-['Inter']">
    
    <!-- Navigation -->
    <?php include './components/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Unread Messages -->
            <div class="stats-card bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Belum Dibaca</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $unreadCount; ?></p>
                        <?php if ($unreadCount > 0): ?>
                            <p class="text-sm text-red-600 font-medium pulse-animation">Perlu Perhatian!</p>
                        <?php else: ?>
                            <p class="text-sm text-green-600">Semua terbaca</p>
                        <?php endif; ?>
                    </div>
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-exclamation-circle text-2xl text-red-600"></i>
                    </div>
                </div>
            </div>

            <!-- Today's Messages -->
            <div class="stats-card bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Hari Ini</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $todayContacts; ?></p>
                        <p class="text-sm text-blue-600">Pesan baru</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-calendar-day text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Weekly Messages -->
            <div class="stats-card bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Minggu Ini</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $weekContacts; ?></p>
                        <p class="text-sm text-green-600">Komunikasi aktif</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-chart-line text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <!-- Total Messages -->
            <div class="stats-card bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total Pesan</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $totalRecords; ?></p>
                        <p class="text-sm text-purple-600">Semua komunikasi</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-envelope text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (!empty($message)): ?>
        <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'; ?>">
            <div class="flex items-center">
                <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-search text-blue-600 mr-2"></i>
                    Cari Pesan & Pertanyaan
                </h3>
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <i class="fas fa-lightbulb text-yellow-500"></i>
                    <span>Tip: Gunakan kata kunci dari nama, email, atau isi pesan</span>
                </div>
            </div>
            
            <form method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative group">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Cari berdasarkan nama, email, atau isi pesan..." 
                            value="<?php echo htmlspecialchars($search); ?>"
                            class="w-full pl-12 pr-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-gray-700 placeholder-gray-500"
                        >
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-8 py-4 rounded-xl transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-search mr-2"></i>Cari Pesan
                    </button>
                    <?php if (!empty($search)): ?>
                    <a href="contacts.php" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-4 rounded-xl transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-times mr-2"></i>Reset
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Contacts Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
            <?php if (empty($contacts)): ?>
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="message-card w-32 h-32 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl">
                    <i class="fas fa-inbox text-5xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">
                    <?php if (!empty($search)): ?>
                        Tidak Ada Hasil Pencarian
                    <?php else: ?>
                        Belum Ada Pesan Masuk
                    <?php endif; ?>
                </h3>
                <p class="text-gray-600 mb-6 max-w-md mx-auto">
                    <?php if (!empty($search)): ?>
                        Tidak ada pesan yang sesuai dengan pencarian "<strong><?php echo htmlspecialchars($search); ?></strong>". Coba kata kunci lain atau hapus filter.
                    <?php else: ?>
                        Belum ada pesan atau pertanyaan yang masuk dari pengunjung website. Ketika ada yang menghubungi, pesan akan muncul di sini.
                    <?php endif; ?>
                </p>
                <div class="flex justify-center space-x-4">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-comments text-blue-400 mr-2"></i>
                        <span>Komunikasi terbuka</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-clock text-green-400 mr-2"></i>
                        <span>Respon cepat</span>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <!-- Table Header -->
            <div class="gradient-bg px-6 py-5 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-list-alt mr-3"></i>
                        Daftar Pesan Masuk (<?php echo $totalRecords; ?>)
                    </h2>
                    <div class="flex items-center space-x-4 text-white text-sm">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-red-400 rounded-full mr-2"></div>
                            <span>Belum Dibaca</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-400 rounded-full mr-2"></div>
                            <span>Sudah Dibaca</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Table Content -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-flag mr-2"></i>Status
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-user mr-2"></i>Pengirim Pesan
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fab fa-whatsapp mr-2"></i>Kontak WhatsApp
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-comment mr-2"></i>Isi Pesan
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-clock mr-2"></i>Waktu Dikirim
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-tools mr-2"></i>Tindakan
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php foreach ($contacts as $index => $contactItem): 
                            // Determine priority based on keywords
                            $message = strtolower($contactItem['message']);
                            $priority = 'low';
                            if (strpos($message, 'urgent') !== false || strpos($message, 'penting') !== false || strpos($message, 'segera') !== false) {
                                $priority = 'high';
                            } elseif (strpos($message, 'pertanyaan') !== false || strpos($message, 'tanya') !== false || strpos($message, 'informasi') !== false) {
                                $priority = 'medium';
                            }
                            
                            // Check how recent the message is
                            $messageDate = new DateTime($contactItem['created_at']);
                            $now = new DateTime();
                            $diff = $now->diff($messageDate);
                            $isRecent = $diff->days < 1;
                        ?>
                        <tr class="contact-row priority-<?php echo $priority; ?> <?php echo !$contactItem['is_read'] ? 'bg-blue-50' : ''; ?>">
                            <!-- Status -->
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex flex-col items-center space-y-2">
                                    <?php if ($contactItem['is_read']): ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 shadow-sm">
                                            <i class="fas fa-check-circle mr-1"></i>Sudah Ditangani
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 shadow-sm pulse-animation">
                                            <i class="fas fa-exclamation-circle mr-1"></i>Butuh Respon
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($isRecent): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-star mr-1"></i>Baru
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($priority === 'high'): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            <i class="fas fa-exclamation mr-1"></i>Penting
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            
                            <!-- User Info -->
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="user-badge w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <?php echo strtoupper(substr($contactItem['name'], 0, 2)); ?>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900 flex items-center">
                                            <?php echo htmlspecialchars($contactItem['name']); ?>
                                            <?php if ($priority === 'high'): ?>
                                                <i class="fas fa-exclamation-triangle text-red-500 ml-2" title="Pesan penting"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-sm text-gray-600 flex items-center mt-1">
                                            <i class="fas fa-envelope mr-2 text-blue-500"></i>
                                            <?php echo htmlspecialchars($contactItem['email']); ?>
                                        </div>
                                        <?php if ($isRecent): ?>
                                            <div class="text-xs text-green-600 font-medium mt-1">
                                                <i class="fas fa-clock mr-1"></i>
                                                Baru saja dikirim!
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- WhatsApp -->
                            <td class="px-6 py-5 whitespace-nowrap">
                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactItem['whatsapp']); ?>" 
                                   target="_blank" 
                                   class="inline-flex items-center bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-all duration-300 font-medium shadow-lg hover:shadow-xl transform hover:scale-105">
                                    <i class="fab fa-whatsapp mr-2"></i>
                                    <?php echo htmlspecialchars($contactItem['whatsapp']); ?>
                                </a>
                            </td>
                            
                            <!-- Message -->
                            <td class="px-6 py-5">
                                <div class="max-w-sm">
                                    <div class="bg-gray-50 p-3 rounded-lg border-l-4 <?php echo $priority === 'high' ? 'border-purple-500' : ($priority === 'medium' ? 'border-yellow-500' : 'border-blue-500'); ?>">
                                        <p class="text-sm text-gray-900 leading-relaxed">
                                            <?php 
                                            $messagePreview = substr($contactItem['message'], 0, 120);
                                            echo htmlspecialchars($messagePreview);
                                            echo strlen($contactItem['message']) > 120 ? '...' : '';
                                            ?>
                                        </p>
                                        <?php if (strlen($contactItem['message']) > 120): ?>
                                            <button onclick="viewContact('<?php echo $contactItem['uuid']; ?>')" 
                                                    class="text-blue-600 hover:text-blue-800 text-xs font-medium mt-2">
                                                <i class="fas fa-expand-alt mr-1"></i>Baca Selengkapnya
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Date -->
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-medium">
                                    <?php echo date('d M Y', strtotime($contactItem['created_at'])); ?>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <?php echo date('H:i', strtotime($contactItem['created_at'])); ?> WIB
                                </div>
                                <div class="text-xs text-blue-600 mt-1">
                                    <?php 
                                    if ($diff->days == 0) {
                                        if ($diff->h == 0) {
                                            echo $diff->i . ' menit lalu';
                                        } else {
                                            echo $diff->h . ' jam lalu';
                                        }
                                    } else {
                                        echo $diff->days . ' hari lalu';
                                    }
                                    ?>
                                </div>
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <!-- View Button -->
                                    <button onclick="viewContact('<?php echo $contactItem['uuid']; ?>')" 
                                            class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-2 rounded-lg transition-all duration-300 shadow-sm hover:shadow-md transform hover:scale-110"
                                            title="Lihat Detail Lengkap">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <!-- Mark Read/Unread Button with Modal -->
                                    <button type="button"
                                        class="<?php echo $contactItem['is_read'] ? 'bg-yellow-100 hover:bg-yellow-200 text-yellow-700' : 'bg-green-100 hover:bg-green-200 text-green-700'; ?> p-2 rounded-lg transition-all duration-300 shadow-sm hover:shadow-md transform hover:scale-110"
                                        title="<?php echo $contactItem['is_read'] ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca'; ?>"
                                        onclick="openStatusModal('<?php echo $contactItem['uuid']; ?>', '<?php echo $contactItem['is_read'] ? 'mark_unread' : 'mark_read'; ?>')">
                                        <i class="fas <?php echo $contactItem['is_read'] ? 'fa-eye-slash' : 'fa-check'; ?>"></i>
                                    </button>
                                    
                                    <!-- Quick WhatsApp -->
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $contactItem['whatsapp']); ?>?text=Halo%20<?php echo urlencode($contactItem['name']); ?>,%20terima%20kasih%20sudah%20menghubungi%20Teman%20Relawan%20Indonesia!" 
                                       target="_blank"
                                       class="bg-green-100 hover:bg-green-200 text-green-700 p-2 rounded-lg transition-all duration-300 shadow-sm hover:shadow-md transform hover:scale-110"
                                       title="Chat Langsung di WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                    
                                    <!-- Delete Button with Modal -->
                                    <button type="button"
                                        class="bg-red-100 hover:bg-red-200 text-red-700 p-2 rounded-lg transition-all duration-300 shadow-sm hover:shadow-md transform hover:scale-110"
                                        title="Hapus Pesan"
                                        onclick="openDeleteModal('<?php echo $contactItem['uuid']; ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
    <!-- Status Confirmation Modal -->
    <div id="status-modal" class="fixed inset-0 hidden overflow-y-auto h-full w-full z-50 flex items-center justify-center">
    <div class="fixed inset-0 bg-black bg-opacity-50 z-0"></div>
    <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md mx-auto z-10 relative">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-yellow-100 mr-4">
                    <i class="fas fa-exchange-alt text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Konfirmasi Ubah Status</h3>
            </div>
            <p class="text-gray-700 mb-6" id="status-modal-message">Apakah Anda yakin ingin mengubah status pesan ini?</p>
            <form method="POST" id="status-modal-form">
                <input type="hidden" name="action" id="status-modal-action">
                <input type="hidden" name="uuid" id="status-modal-uuid">
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeStatusModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Ya, Ubah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 hidden overflow-y-auto h-full w-full z-50 flex items-center justify-center">
    <div class="fixed inset-0 bg-black bg-opacity-50 z-0"></div>
    <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md mx-auto z-10 relative">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-red-100 mr-4">
                    <i class="fas fa-trash text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Konfirmasi Hapus Pesan</h3>
            </div>
            <p class="text-gray-700 mb-6">Apakah Anda yakin ingin menghapus pesan ini?</p>
            <form method="POST" id="delete-modal-form">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="uuid" id="delete-modal-uuid">
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="bg-white px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        Menampilkan <?php echo (($page - 1) * $limit) + 1; ?> - <?php echo min($page * $limit, $totalRecords); ?> dari <?php echo $totalRecords; ?> data
                    </div>
                    <div class="flex items-center space-x-2">
                        <?php
                        $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';
                        
                        // Previous button
                        if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?><?php echo $searchParam; ?>" 
                               class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif;
                        
                        // Page numbers
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        
                        for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo $searchParam; ?>" 
                               class="px-3 py-2 text-sm font-medium <?php echo $i === $page ? 'text-white bg-blue-600 border-blue-600' : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-50'; ?> border rounded-md">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor;
                        
                        // Next button
                        if ($page < $totalPages): ?>
                            <a href="?page=<?php echo $page + 1; ?><?php echo $searchParam; ?>" 
                               class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="floating-action">
        <button onclick="showQuickStats()" 
                class="bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white p-4 rounded-full shadow-2xl transition-all duration-300 transform hover:scale-110 group">
            <i class="fas fa-chart-pie text-xl"></i>
            <div class="absolute right-full mr-3 top-1/2 transform -translate-y-1/2 bg-black text-white text-sm px-3 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                Statistik Pesan
            </div>
        </button>
    </div>

    <!-- Contact Detail Modal -->
    <div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 hidden overflow-y-auto h-full w-full z-50 backdrop-blur-sm">
        <div class="relative top-10 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 xl:w-1/2 shadow-2xl rounded-2xl bg-white mb-10">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="user-badge w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Detail Pesan</h3>
                            <p class="text-gray-600">Informasi lengkap pesan masuk</p>
                        </div>
                    </div>
                    <button onclick="closeContactModal()" class="text-gray-400 hover:text-gray-600 p-2 hover:bg-gray-100 rounded-full transition-all duration-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Content -->
                <div id="contactModalContent" class="mt-6">
                    <div class="text-center py-8">
                        <div class="message-card w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-spinner fa-spin text-2xl text-white"></i>
                        </div>
                        <p class="text-gray-600 font-medium">Memuat informasi pesan...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Modal -->
    <div id="statsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden overflow-y-auto h-full w-full z-50 backdrop-blur-sm">
        <div class="relative top-20 mx-auto p-6 border w-11/12 md:w-2/3 lg:w-1/2 shadow-2xl rounded-2xl bg-white">
            <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-chart-pie text-purple-600 mr-3"></i>
                    Statistik Pesan
                </h3>
                <button onclick="closeStatsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="mt-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl">
                        <div class="text-2xl font-bold text-blue-800"><?php echo $unreadCount; ?></div>
                        <div class="text-sm text-blue-600">Belum Dibaca</div>
                    </div>
                    <div class="text-center p-4 bg-gradient-to-br from-green-50 to-green-100 rounded-xl">
                        <div class="text-2xl font-bold text-green-800"><?php echo $todayContacts; ?></div>
                        <div class="text-sm text-green-600">Hari Ini</div>
                    </div>
                    <div class="text-center p-4 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl">
                        <div class="text-2xl font-bold text-yellow-800"><?php echo $weekContacts; ?></div>
                        <div class="text-sm text-yellow-600">Minggu Ini</div>
                    </div>
                    <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl">
                        <div class="text-2xl font-bold text-purple-800"><?php echo $totalRecords; ?></div>
                        <div class="text-sm text-purple-600">Total</div>
                    </div>
                </div>
                <div class="text-center">
                    <p class="text-gray-600 mb-4">Setiap pesan yang masuk adalah kesempatan untuk memberikan pelayanan terbaik!</p>
                    <div class="flex justify-center space-x-4 text-sm">
                        <div class="flex items-center text-blue-500">
                            <i class="fas fa-comments mr-1"></i>
                            <span>Komunikasi Efektif</span>
                        </div>
                        <div class="flex items-center text-green-500">
                            <i class="fas fa-clock mr-1"></i>
                            <span>Respon Cepat</span>
                        </div>
                        <div class="flex items-center text-purple-500">
                            <i class="fas fa-handshake mr-1"></i>
                            <span>Pelayanan Prima</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div id="logout-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-sign-out-alt text-red-600"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-2">Konfirmasi Logout</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">Apakah Anda yakin ingin keluar dari dashboard admin?</p>
                </div>
                <div class="items-center px-4 py-3">
                    <button onclick="performLogout()" class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                        Ya, Keluar
                    </button>
                    <button onclick="closeLogoutModal()" class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-24 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // View contact details with enhanced volunteer information
        function viewContact(uuid) {
            const modal = document.getElementById('contactModal');
            const modalContent = document.getElementById('contactModalContent');
            
            // Show modal
            modal.classList.remove('hidden');
            
            // Show loading with volunteer theme
            modalContent.innerHTML = `
                <div class="text-center py-8">
                    <div class="volunteer-card w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-spinner fa-spin text-2xl text-white"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Memuat informasi volunteer...</p>
                </div>
            `;
            
            // Fetch contact data
            fetch(`?ajax=view&uuid=${uuid}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const contact = data.data;
                        const isRead = contact.is_read == 1;
                        
                        // Check if message contains volunteer keywords
                        const message = contact.message.toLowerCase();
                        const isVolunteerInterested = message.includes('volunteer') || message.includes('relawan') || 
                                                    message.includes('bergabung') || message.includes('gabung') || 
                                                    message.includes('join');
                        
                        modalContent.innerHTML = `
                            <div class="space-y-6">
                                <!-- Volunteer Badge Section -->
                                <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6 rounded-xl border border-purple-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-4">
                                            <div class="user-badge w-16 h-16 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                                ${contact.name.substring(0, 2).toUpperCase()}
                                            </div>
                                            <div>
                                                <h4 class="text-xl font-bold text-gray-900">${contact.name}</h4>
                                                <p class="text-gray-600">Calon Volunteer Potensial</p>
                                                ${isVolunteerInterested ? '<div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 mt-2"><i class="fas fa-heart mr-1"></i>Tertarik Volunteer</div>' : ''}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${isRead ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                                <i class="fas ${isRead ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-1"></i>
                                                ${isRead ? 'Sudah Ditangani' : 'Menunggu Respon'}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Contact Information -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                                <i class="fas fa-envelope text-blue-500 mr-2"></i>Email
                                            </label>
                                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                                <a href="mailto:${contact.email}" class="text-blue-700 hover:text-blue-900 font-medium">${contact.email}</a>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                                <i class="fab fa-whatsapp text-green-500 mr-2"></i>WhatsApp
                                            </label>
                                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                                <a href="https://wa.me/${contact.whatsapp.replace(/[^0-9]/g, '')}" target="_blank" class="text-green-700 hover:text-green-900 font-medium">
                                                    <i class="fab fa-whatsapp mr-2"></i>${contact.whatsapp}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                                <i class="fas fa-calendar text-purple-500 mr-2"></i>Tanggal Kontak
                                            </label>
                                            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                                                <p class="text-purple-800 font-medium">
                                                    ${new Date(contact.created_at).toLocaleDateString('id-ID', { 
                                                        weekday: 'long', 
                                                        year: 'numeric', 
                                                        month: 'long', 
                                                        day: 'numeric',
                                                        hour: '2-digit',
                                                        minute: '2-digit'
                                                    })}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                                <i class="fas fa-clock text-gray-500 mr-2"></i>Terakhir Update
                                            </label>
                                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                                <p class="text-gray-800 font-medium">
                                                    ${new Date(contact.updated_at).toLocaleDateString('id-ID', { 
                                                        year: 'numeric', 
                                                        month: 'short', 
                                                        day: 'numeric',
                                                        hour: '2-digit',
                                                        minute: '2-digit'
                                                    })}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Message Section -->
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-comment-heart text-pink-500 mr-2"></i>Pesan & Motivasi Volunteer
                                    </label>
                                    <div class="bg-gradient-to-br from-pink-50 to-purple-50 p-6 rounded-xl border border-pink-200 max-h-60 overflow-y-auto">
                                        <div class="text-gray-900 leading-relaxed whitespace-pre-wrap">${contact.message}</div>
                                        ${isVolunteerInterested ? '<div class="mt-4 p-3 bg-purple-100 rounded-lg border border-purple-300"><p class="text-sm text-purple-800 font-medium"><i class="fas fa-lightbulb mr-2"></i>Pesan ini menunjukkan ketertarikan untuk menjadi volunteer!</p></div>' : ''}
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex flex-wrap items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                                    <a href="https://wa.me/${contact.whatsapp.replace(/[^0-9]/g, '')}?text=Halo%20${encodeURIComponent(contact.name)},%20terima%20kasih%20sudah%20menghubungi%20Teman%20Relawan%20Indonesia!%20Kami%20sangat%20senang%20dengan%20antusiasme%20Anda%20untuk%20bergabung%20sebagai%20volunteer." 
                                       target="_blank"
                                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white text-sm font-semibold rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                        <i class="fab fa-whatsapp mr-2"></i>Chat Volunteer di WhatsApp
                                    </a>
                                    <a href="mailto:${contact.email}?subject=Selamat%20Datang%20di%20Teman%20Relawan%20Indonesia&body=Halo%20${encodeURIComponent(contact.name)},%0A%0ATerima%20kasih%20sudah%20menghubungi%20kami!" 
                                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                        <i class="fas fa-envelope mr-2"></i>Email Follow Up
                                    </a>
                                </div>
                            </div>
                        `;
                    } else {
                        modalContent.innerHTML = `
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                                </div>
                                <p class="text-red-600 font-medium">${data.message}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    modalContent.innerHTML = `
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                            </div>
                            <p class="text-red-600 font-medium">Terjadi kesalahan saat memuat data volunteer</p>
                        </div>
                    `;
                });
        }
        
        // Show quick statistics
        function showQuickStats() {
            document.getElementById('statsModal').classList.remove('hidden');
        }
        
        // Close contact modal
        function closeContactModal() {
            document.getElementById('contactModal').classList.add('hidden');
        }
        
        // Close stats modal
        function closeStatsModal() {
            document.getElementById('statsModal').classList.add('hidden');
        }
        
        // Close modals when clicking outside
        document.getElementById('contactModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeContactModal();
            }
        });
        
        document.getElementById('statsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeStatsModal();
            }
        });
        
        // Close modals with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeContactModal();
                closeStatsModal();
                closeLogoutModal();
            }
        });
        
        // Modal confirmation for status change
        function openStatusModal(uuid, action) {
            document.getElementById('status-modal').classList.remove('hidden');
            document.getElementById('status-modal-uuid').value = uuid;
            document.getElementById('status-modal-action').value = action;
            let msg = 'Apakah Anda yakin ingin mengubah status pesan ini?';
            if (action === 'mark_read') msg = 'Tandai pesan ini sebagai sudah dibaca?';
            if (action === 'mark_unread') msg = 'Tandai pesan ini sebagai belum dibaca?';
            document.getElementById('status-modal-message').textContent = msg;
        }
        function closeStatusModal() {
            document.getElementById('status-modal').classList.add('hidden');
        }
        // Modal confirmation for delete
        function openDeleteModal(uuid) {
            document.getElementById('delete-modal').classList.remove('hidden');
            document.getElementById('delete-modal-uuid').value = uuid;
        }
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }
        // Close modals with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeContactModal();
                closeStatsModal();
                closeLogoutModal();
                closeStatusModal();
                closeDeleteModal();
            }
        });
        // Close modals when clicking outside
        document.getElementById('status-modal').addEventListener('click', function(e) {
            if (e.target === this) closeStatusModal();
        });
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
        // Auto-refresh unread count every 30 seconds
        setInterval(function() {
            fetch('?ajax=unread_count')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update unread badges
                        document.querySelectorAll('.unread-count').forEach(element => {
                            element.textContent = data.count;
                        });
                    }
                })
                .catch(error => console.log('Auto-refresh error:', error));
        }, 30000);
        // Add notification sound for new messages (optional)
        function playNotificationSound() {
            // You can add audio notification here if needed
            try {
                const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LNeSsFJHfH8N2QQAoUXrTp66hVFApGn+D20mshBjiL0fPTgjMGHm7A7+OZURE=');
                audio.play();
            } catch (e) {
                console.log('Audio notification not available');
            }
        }
    </script>

</body>
</html>
