<?php
session_start();
require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/Event.php';
require_once '../classes/Admin.php';
require_once '../classes/Session.php';

// Check if admin is logged in
if (!Session::isLoggedIn()) {
    header('Location: loginAdmin.php');
    exit;
}

$eventModel = new Event();

$action = $_POST['action'] ?? $_GET['action'] ?? null;
$message = '';
$messageType = '';

// AJAX: fetch single event by uuid
if (isset($_GET['ajax']) && $_GET['ajax'] === 'view' && isset($_GET['uuid'])) {
    header('Content-Type: application/json');
    try {
        $uuid = $_GET['uuid'];
        $data = $eventModel->findByUuid($uuid);
        if ($data) {
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Event tidak ditemukan']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        switch ($action) {
            case 'create':
                $payload = [
                    'title' => $_POST['title'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'location' => $_POST['location'] ?? '',
                    'start_date' => $_POST['start_date'] ?? '',
                    'end_date' => $_POST['end_date'] ?? null,
                    'status' => $_POST['status'] ?? 'draft',
                    'image_path' => null,
                ];
                
                // Handle image upload
                if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
                    $imagePath = handleImageUpload($_FILES['event_image']);
                    if ($imagePath) {
                        $payload['image_path'] = $imagePath;
                    }
                }
                
                $errors = $eventModel->validateEvent($payload);
                if (!empty($errors)) {
                    throw new Exception(implode('\n', $errors));
                }
                $eventModel->create($payload);
                $message = 'Event berhasil ditambahkan';
                $messageType = 'success';
                break;
            case 'update':
                $uuid = $_POST['uuid'] ?? '';
                if (!$uuid) throw new Exception('UUID tidak ditemukan');
                
                // Get current event data first
                $currentEvent = $eventModel->findByUuid($uuid);
                if (!$currentEvent) throw new Exception('Event tidak ditemukan');
                
                $payload = [
                    'title' => $_POST['title'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'location' => $_POST['location'] ?? '',
                    'start_date' => $_POST['start_date'] ?? '',
                    'end_date' => $_POST['end_date'] ?? null,
                    'status' => $_POST['status'] ?? 'draft',
                    'image_path' => $_POST['current_image'] ?? null,
                ];
                
                // Handle image upload if new image is provided
                if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
                    // First delete the old image if it exists
                    if ($currentEvent['image_path']) {
                        deleteOldImage($currentEvent['image_path']);
                    }
                    // Then upload the new image
                    $imagePath = handleImageUpload($_FILES['event_image']);
                    if ($imagePath) {
                        $payload['image_path'] = $imagePath;
                    }
                } elseif (empty($_POST['current_image']) && $currentEvent['image_path']) {
                    // If current_image is empty and there was an old image, delete it
                    deleteOldImage($currentEvent['image_path']);
                    $payload['image_path'] = null;
                }
                
                $errors = $eventModel->validateEvent($payload);
                if (!empty($errors)) {
                    throw new Exception(implode('\n', $errors));
                }
                $eventModel->updateByUuid($uuid, $payload);
                $message = 'Event berhasil diperbarui';
                $messageType = 'success';
                break;
            case 'delete':
                $uuid = $_POST['uuid'] ?? '';
                if (!$uuid) throw new Exception('UUID tidak ditemukan');
                
                // Get event data to delete associated image
                $eventData = $eventModel->findByUuid($uuid);
                if ($eventData && !empty($eventData['image_path'])) {
                    deleteOldImage($eventData['image_path']);
                }
                
                $eventModel->deleteByUuid($uuid);
                $message = 'Event berhasil dihapus';
                $messageType = 'success';
                break;
            default:
                // no-op
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = 'error';
    }
}

// List data
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$search = trim($_GET['search'] ?? '');
$limit = 10;
$list = $eventModel->getAll($page, $limit, $search);
$events = $list['data'];
$totalPages = $list['total_pages'];
$totalRecords = $list['total'];

$adminInfo = Session::getAdmin();

/**
 * Handle image upload for events
 */
function handleImageUpload($file) {
    $uploadDir = 'uploads/imgEvent/';
    $maxFileSize = 2 * 1024 * 1024; // 2MB
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    
    // Validate file size
    if ($file['size'] > $maxFileSize) {
        throw new Exception('Ukuran file terlalu besar. Maksimal 2MB.');
    }
    
    // Validate file type
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Tipe file tidak didukung. Gunakan JPG, PNG, atau GIF.');
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('event_') . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Ensure upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename; // Return just the filename, not full path
    } else {
        throw new Exception('Gagal mengupload file.');
    }
}

/**
 * Delete old image file
 * @param string $filename The filename to delete from uploads/imgEvent/
 * @return bool True if file was deleted or didn't exist, false if deletion failed
 */
function deleteOldImage($filename) {
    if (empty($filename)) {
        return true;
    }
    
    $filepath = 'uploads/imgEvent/' . $filename;
    
    // Check if file exists
    if (!file_exists($filepath)) {
        return true; // File doesn't exist, consider it "deleted"
    }
    
    // Try to delete the file
    try {
        if (@unlink($filepath)) {
            error_log("Successfully deleted image: " . $filepath);
            return true;
        } else {
            error_log("Failed to delete image: " . $filepath);
            return false;
        }
    } catch (Exception $e) {
        error_log("Error deleting image " . $filepath . ": " . $e->getMessage());
        return false;
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Event - Admin Dashboard</title>
    <link rel="icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <link rel="shortcut icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <?php include 'components/navbar.php'; ?>

    <?php if ($message): ?>
    <!-- Enhanced Message Alert -->
    <div class="w-full px-6 pt-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-r-xl p-6 shadow-lg mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-green-500 rounded-full p-3 mr-4">
                            <i class="fas fa-check-circle text-white text-2xl"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-green-800 mb-1">
                            <?php echo $messageType === 'success' ? 'Berhasil!' : 'Perhatian!'; ?>
                        </h3>
                        <p class="text-green-700 text-base">
                            <?php echo htmlspecialchars($message); ?>
                        </p>
                        <?php if ($messageType === 'success'): ?>
                        <div class="mt-3 flex items-center text-sm text-green-600">
                            <i class="fas fa-clock mr-2"></i>
                            <span>Pesan ini akan hilang otomatis dalam beberapa detik</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-shrink-0">
                        <button onclick="this.parentElement.parentElement.parentElement.remove()" 
                                class="text-green-400 hover:text-green-600 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="w-full px-6 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-12 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white bg-opacity-20 rounded-full p-4">
                            <i class="fas fa-calendar-alt text-3xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Manajemen Event</h1>
                            <p class="text-blue-100 text-lg">Kelola kegiatan dan acara Teman Relawan Indonesia</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-blue-100 text-sm">Selamat datang,</div>
                        <div class="text-xl font-semibold"><?php echo htmlspecialchars($adminInfo['nama_lengkap'] ?? 'Admin'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Actions -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6 border border-gray-100">
            <form method="GET" class="flex flex-col md:flex-row gap-4 items-center">
                <div class="flex-1 w-full">
                    <div class="relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari judul, lokasi, atau status..." class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                <div class="flex gap-3 w-full md:w-auto">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl shadow hover:from-blue-700 hover:to-blue-800">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    <?php if (!empty($search)): ?>
                    <a href="events.php" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-3 rounded-xl shadow hover:from-gray-600 hover:to-gray-700">
                        <i class="fas fa-times mr-2"></i>Reset
                    </a>
                    <?php endif; ?>
                    <button type="button" onclick="openAddModal()" class="bg-gradient-to-r from-green-600 to-emerald-700 text-white px-6 py-3 rounded-xl shadow hover:from-green-700 hover:to-emerald-800">
                        <i class="fas fa-plus mr-2"></i>Tambah Event
                    </button>
                </div>
            </form>
        </div>

        <!-- Events Table -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-5 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-list-alt mr-3"></i>
                    Daftar Event (<?php echo $totalRecords; ?>)
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-700 to-gray-800 text-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Event</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Lokasi</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php if (empty($events)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-gray-600">
                                Belum ada event. Tambahkan event pertama Anda.
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($events as $ev): ?>
                        <tr class="hover:bg-blue-50">
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-4">
                                    <?php if (!empty($ev['image_path'])): ?>
                                        <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0">
                                            <img src="uploads/imgEvent/<?php echo htmlspecialchars($ev['image_path']); ?>" 
                                                 alt="<?php echo htmlspecialchars($ev['title']); ?>" 
                                                 class="w-full h-full object-cover">
                                        </div>
                                    <?php else: ?>
                                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold">
                                            <i class="fas fa-calendar"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="font-bold text-gray-900"><?php echo htmlspecialchars($ev['title']); ?></div>
                                        <div class="text-sm text-gray-500 line-clamp-1"><?php echo htmlspecialchars(substr($ev['description'] ?? '', 0, 80)); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm text-gray-800">
                                <?php echo date('d M Y H:i', strtotime($ev['start_date'])); ?>
                                <?php if (!empty($ev['end_date'])): ?>
                                    <div class="text-xs text-gray-500">s/d <?php echo date('d M Y H:i', strtotime($ev['end_date'])); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-5 text-sm text-gray-800"><?php echo htmlspecialchars($ev['location'] ?? '-'); ?></td>
                            <td class="px-6 py-5">
                                <?php
                                    $status = $ev['status'] ?? 'draft';
                                    $config = [
                                        'draft' => ['bg' => 'from-gray-500 to-gray-600', 'icon' => 'fa-pencil', 'label' => 'Draft'],
                                        'published' => ['bg' => 'from-green-500 to-emerald-600', 'icon' => 'fa-check', 'label' => 'Published'],
                                        'archived' => ['bg' => 'from-yellow-500 to-orange-600', 'icon' => 'fa-archive', 'label' => 'Archived'],
                                    ];
                                    $c = $config[$status] ?? $config['draft'];
                                ?>
                                <span class="px-4 py-2 inline-flex items-center text-xs font-bold rounded-full bg-gradient-to-r <?php echo $c['bg']; ?> text-white">
                                    <i class="fas <?php echo $c['icon']; ?> mr-2"></i><?php echo $c['label']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-2">
                                    <button onclick='openEditModal(<?php echo json_encode($ev, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>)'
                                            class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="openDeleteModal('<?php echo $ev['uuid']; ?>')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <button onclick="openViewModal('<?php echo $ev['uuid']; ?>')" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($totalPages > 1): ?>
            <div class="bg-white px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        Menampilkan <?php echo (($page - 1) * $limit) + 1; ?> - <?php echo min($page * $limit, $totalRecords); ?> dari <?php echo $totalRecords; ?> data
                    </div>
                    <div class="flex items-center space-x-2">
                        <?php $searchParam = !empty($search) ? '&search=' . urlencode($search) : ''; ?>
                        <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $searchParam; ?>" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <?php endif; ?>
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?php echo $i; ?><?php echo $searchParam; ?>" class="px-3 py-2 text-sm font-medium <?php echo $i === $page ? 'text-white bg-blue-600 border-blue-600' : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-50'; ?> border rounded-md"><?php echo $i; ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $searchParam; ?>" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Add/Edit -->
    <div id="event-modal" class="fixed inset-0 bg-gray-900 bg-opacity-60 overflow-y-auto h-full w-full hidden backdrop-blur-sm">
        <div class="relative top-8 mx-auto p-6 border-0 w-11/12 md:w-4/5 lg:w-3/4 xl:w-2/3 shadow-2xl rounded-xl bg-white max-h-screen overflow-y-auto">
            <div class="mt-3">
                <!-- Enhanced Header with Pattern Background -->
                <div class="relative bg-slate-800 rounded-xl p-8 mb-8 text-white overflow-hidden">
                    <!-- Decorative Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-400 rounded-full -mr-16 -mt-16"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 bg-indigo-400 rounded-full -ml-12 -mb-12"></div>
                        <div class="absolute top-1/2 right-1/4 w-16 h-16 bg-cyan-400 rounded-full"></div>
                    </div>
                    
                    <div class="relative flex justify-between items-center">
                        <div class="flex items-center space-x-6">
                            <div class="bg-blue-600 rounded-xl p-4 shadow-xl transform rotate-3 hover:rotate-0 transition-transform duration-300">
                                <i class="fas fa-calendar-plus text-3xl" id="modal-icon"></i>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold text-white mb-2" id="modal-title">Tambah Event</h3>
                                <p class="text-slate-300 text-lg" id="modal-subtitle">Masukkan informasi event</p>
                            </div>
                        </div>
                        <button onclick="closeModal()" class="text-slate-300 hover:text-white transition-all duration-300 bg-slate-700 hover:bg-slate-600 rounded-xl p-3 hover:scale-110 transform">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Error Message Container -->
                <div id="form-errors" class="hidden bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-md mb-8 shadow-sm">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-500 text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-red-800 mb-2">Terdapat kesalahan:</h3>
                            <ul id="error-list" class="list-disc list-inside text-sm text-red-700 space-y-1"></ul>
                        </div>
                    </div>
                </div>

                <form id="event-form" method="POST" enctype="multipart/form-data" class="space-y-8">
                    <input type="hidden" name="uuid" id="form-uuid">
                    <input type="hidden" name="action" id="form-action" value="create">
                    <input type="hidden" name="current_image" id="form-current-image">

                    <!-- Event Information Section -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 shadow-lg">
                        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <div class="bg-blue-600 p-2 rounded-full mr-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            Informasi Event
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-heading text-blue-600 mr-2"></i>
                                    Judul Event
                                </label>
                                <input type="text" name="title" id="form-title" required class="w-full border border-slate-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 bg-white" placeholder="Nama event">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                                    Lokasi
                                </label>
                                <select name="location" id="form-location" class="w-full border border-slate-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 bg-white hover:border-blue-400">
                                    <option value="" class="text-gray-500">📍 Pilih lokasi event</option>
                                    <option value="Jakarta" class="text-gray-800 hover:bg-blue-50">🏙️ Jakarta</option>
                                    <option value="Bandung" class="text-gray-800 hover:bg-blue-50">🌄 Bandung</option>
                                    <option value="Palembang" class="text-gray-800 hover:bg-blue-50">🌊 Palembang</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-2">Pilih lokasi utama event akan diselenggarakan</p>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-play text-orange-600 mr-2"></i>
                                    Tanggal Mulai
                                </label>
                                <input type="datetime-local" name="start_date" id="form-start" required class="w-full border border-slate-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 bg-white">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-stop text-red-600 mr-2"></i>
                                    Tanggal Selesai
                                </label>
                                <input type="datetime-local" name="end_date" id="form-end" class="w-full border border-slate-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Status & Image Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Status Selection -->
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6 shadow-lg">
                            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <div class="bg-green-600 p-2 rounded-full mr-3">
                                    <i class="fas fa-flag text-white"></i>
                                </div>
                                Status Event
                            </h4>
                            <div>
                                <label for="form-status" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-chart-pie text-green-600 mr-2"></i>
                                    Pilih Status
                                </label>
                                <select name="status" id="form-status" class="w-full border border-slate-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 bg-white">
                                    <option value="draft">📝 Draft - Event dalam persiapan</option>
                                    <option value="published">✅ Published - Event sudah dipublikasi</option>
                                    <option value="archived">📦 Archived - Event sudah selesai</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-2">Status menentukan visibilitas event</p>
                            </div>
                        </div>

                        <!-- Image Upload Section -->
                        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 border border-purple-200 rounded-xl p-6 shadow-lg">
                            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <div class="bg-purple-600 p-2 rounded-full mr-3">
                                    <i class="fas fa-image text-white"></i>
                                </div>
                                Gambar Event
                            </h4>
                            <div class="space-y-4">
                                <!-- Enhanced File Input with Drag & Drop Styling -->
                                <div class="relative" id="file-input-container">
                                    <input type="file" name="event_image" id="form-image" accept="image/*" 
                                           class="w-full border-2 border-dashed border-slate-300 rounded-xl px-4 py-16 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-slate-50 hover:bg-slate-100 cursor-pointer file:hidden" style="color: transparent;">
                                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none px-2">
                                        <div class="bg-blue-100 rounded-full p-2 mb-2">
                                            <i class="fas fa-cloud-upload-alt text-blue-600 text-lg"></i>
                                        </div>
                                        <p class="text-slate-600 font-medium mb-1 text-center text-xs">Klik untuk pilih gambar</p>
                                        <p class="text-slate-500 text-xs text-center">atau drag & drop</p>
                                        <p class="text-slate-400 text-xs text-center">JPG, PNG, GIF • Max 2MB</p>
                                    </div>
                                </div>

                                <!-- New Image Preview (for add mode) -->
                                <div id="new-image-preview" class="hidden">
                                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-6">
                                        <h4 class="text-lg font-semibold text-blue-800 mb-4 flex items-center">
                                            <i class="fas fa-eye text-blue-600 mr-2"></i>
                                            Preview Gambar Baru
                                        </h4>
                                        <div class="flex items-center space-x-4">
                                            <div class="relative">
                                                <img id="new-image-display" src="" alt="New image preview" 
                                                     class="w-32 h-32 object-cover rounded-lg border-2 border-blue-300 shadow-lg">
                                                <button type="button" onclick="removeNewImage()" 
                                                        class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs transition-colors duration-200">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <div class="flex-1">
                                                <div class="grid grid-cols-2 gap-3 text-sm">
                                                    <div>
                                                        <span class="font-medium text-blue-700">Nama File:</span>
                                                        <p id="new-image-name" class="text-blue-800 truncate"></p>
                                                    </div>
                                                    <div>
                                                        <span class="font-medium text-blue-700">Ukuran:</span>
                                                        <p id="new-image-size" class="text-blue-800"></p>
                                                    </div>
                                                    <div>
                                                        <span class="font-medium text-blue-700">Tipe:</span>
                                                        <p id="new-image-type" class="text-blue-800"></p>
                                                    </div>
                                                    <div>
                                                        <span class="font-medium text-blue-700">Dimensi:</span>
                                                        <p id="new-image-dimensions" class="text-blue-800"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Current Image Preview (for edit mode) -->
                                <div id="current-image-preview" class="hidden">
                                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-200 rounded-xl p-6">
                                        <h4 class="text-lg font-semibold text-amber-800 mb-4 flex items-center">
                                            <i class="fas fa-image text-amber-600 mr-2"></i>
                                            Gambar Saat Ini
                                        </h4>
                                        <div class="flex items-center space-x-4">
                                            <div class="relative">
                                                <img id="current-image-display" src="" alt="Current image" 
                                                     class="w-32 h-32 object-cover rounded-lg border-2 border-amber-300 shadow-lg">
                                                <div class="absolute -top-2 -right-2 bg-amber-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">
                                                    <i class="fas fa-check"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-amber-700 mb-3">Gambar ini akan tetap digunakan jika tidak memilih gambar baru.</p>
                                                <button type="button" onclick="removeCurrentImage()" 
                                                        class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-3 rounded-lg text-sm font-medium transition-colors duration-200">
                                                    <i class="fas fa-trash mr-2"></i>Hapus Gambar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div class="bg-gradient-to-br from-orange-50 to-red-50 border border-orange-200 rounded-xl p-6 shadow-lg">
                        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <div class="bg-orange-600 p-2 rounded-full mr-3">
                                <i class="fas fa-align-left text-white"></i>
                            </div>
                            Deskripsi Event
                        </h4>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-file-text text-orange-600 mr-2"></i>
                                Detail Acara
                            </label>
                            <textarea name="description" id="form-description" rows="5" class="w-full border border-slate-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 bg-white resize-none" placeholder="Detail acara, rundown, sasaran, dsb."></textarea>
                            <p class="text-xs text-gray-500">Jelaskan detail lengkap tentang event ini</p>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4 pt-8 border-t border-slate-200">
                        <button type="button" onclick="closeModal()" class="bg-slate-500 hover:bg-slate-600 text-white px-8 py-3 rounded-md font-medium transition-colors duration-200 shadow-sm">Batal</button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-md font-medium transition-colors duration-200 shadow-sm"><span id="submit-text">Simpan</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete -->
    <div id="delete-modal" class="fixed inset-0 bg-gray-900 bg-opacity-60 overflow-y-auto h-full w-full hidden backdrop-blur-sm">
        <div class="relative top-20 mx-auto p-6 border-0 w-96 shadow-2xl rounded-lg bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 border-4 border-red-200">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mt-6 mb-4">Hapus Event</h3>
                <div class="mt-2 px-6 py-3">
                    <p class="text-sm text-slate-600 leading-relaxed">Apakah Anda yakin ingin menghapus event ini? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="flex justify-center space-x-4 px-6 py-6">
                    <form method="POST" class="inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="uuid" id="delete-uuid">
                        <button type="button" onclick="closeDeleteModal()" class="px-6 py-3 bg-slate-500 hover:bg-slate-600 text-white rounded-md font-medium transition-colors duration-200 shadow-sm">Batal</button>
                        <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-md font-medium transition-colors duration-200 shadow-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal View -->
    <div id="view-modal" class="fixed inset-0 bg-gray-900 bg-opacity-60 overflow-y-auto h-full w-full hidden backdrop-blur-sm">
        <div class="relative top-10 mx-auto p-6 border-0 w-11/12 md:w-3/4 lg:w-2/3 shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center pb-6 border-b border-slate-200">
                <h3 class="text-2xl font-bold text-slate-800 flex items-center">
                    <i class="fas fa-calendar-check text-blue-600 mr-3"></i>Detail Event
                </h3>
                <button onclick="closeViewModal()" class="text-slate-400 hover:text-slate-600 transition-colors duration-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="view-content" class="mt-8">
                <div class="flex justify-center items-center py-12 text-slate-500">
                    <i class="fas fa-spinner fa-spin mr-3 text-lg"></i> 
                    <span class="text-lg">Memuat data...</span>
                </div>
            </div>
            <div class="flex justify-end mt-8 pt-6 border-t border-slate-200">
                <button onclick="closeViewModal()" class="bg-slate-600 hover:bg-slate-700 text-white px-8 py-3 rounded-md font-medium transition-colors duration-200 shadow-sm">Tutup</button>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        // Form validation function
        function validateForm() {
            const errors = [];
            
            // Title validation
            const title = document.getElementById('form-title').value.trim();
            if (!title) {
                errors.push('Judul event harus diisi');
            } else if (title.length < 3) {
                errors.push('Judul event minimal 3 karakter');
            }
            
            // Start date validation
            const startDate = document.getElementById('form-start').value;
            if (!startDate) {
                errors.push('Tanggal mulai harus diisi');
            }
            
            // Location validation
            const location = document.getElementById('form-location').value;
            if (!location) {
                errors.push('Lokasi event harus dipilih');
            } else if (!['Jakarta', 'Bandung', 'Palembang'].includes(location)) {
                // Allow existing locations that might not be in our predefined list
                // This handles backward compatibility
            }
            
            // End date validation (if provided)
            const endDate = document.getElementById('form-end').value;
            if (startDate && endDate) {
                const start = new Date(startDate);
                const end = new Date(endDate);
                if (end < start) {
                    errors.push('Tanggal selesai tidak boleh sebelum tanggal mulai');
                }
            }
            
            // Image file validation (if provided)
            const imageFile = document.getElementById('form-image').files[0];
            if (imageFile) {
                const maxSize = 2 * 1024 * 1024; // 2MB
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                
                if (imageFile.size > maxSize) {
                    errors.push('Ukuran file terlalu besar. Maksimal 2MB.');
                }
                
                if (!allowedTypes.includes(imageFile.type)) {
                    errors.push('Tipe file tidak didukung. Gunakan JPG, PNG, atau GIF.');
                }
            }
            
            return errors;
        }
        

        
        // Show errors function
        function showErrors(errors) {
            const errorContainer = document.getElementById('form-errors');
            const errorList = document.getElementById('error-list');
            
            if (errors.length > 0) {
                errorList.innerHTML = '';
                errors.forEach(error => {
                    const li = document.createElement('li');
                    li.textContent = error;
                    errorList.appendChild(li);
                });
                errorContainer.classList.remove('hidden');
                // Scroll to error container
                errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                errorContainer.classList.add('hidden');
            }
        }
        
        // Hide errors function
        function hideErrors() {
            document.getElementById('form-errors').classList.add('hidden');
        }

        function openAddModal() {
            document.getElementById('modal-title').textContent = 'Tambah Event';
            document.getElementById('modal-subtitle').textContent = 'Masukkan informasi event';
            document.getElementById('modal-icon').className = 'fas fa-calendar-plus text-2xl';
            document.getElementById('submit-text').textContent = 'Simpan';
            document.getElementById('form-action').value = 'create';
            document.getElementById('event-form').reset();
            
            // Clean up location dropdown - remove any temporary options
            const locationSelect = document.getElementById('form-location');
            const options = locationSelect.querySelectorAll('option');
            options.forEach((option, index) => {
                if (index > 3) { // Keep only the first 4 options (empty + 3 cities)
                    option.remove();
                }
            });
            
            document.getElementById('form-uuid').value = '';
            document.getElementById('form-current-image').value = '';
            document.getElementById('current-image-preview').classList.add('hidden');
            document.getElementById('new-image-preview').classList.add('hidden');
            hideErrors();
            document.getElementById('event-modal').classList.remove('hidden');
        }

        function openEditModal(data) {
            document.getElementById('modal-title').textContent = 'Edit Event';
            document.getElementById('modal-subtitle').textContent = 'Perbarui detail event';
            document.getElementById('modal-icon').className = 'fas fa-calendar-check text-2xl';
            document.getElementById('submit-text').textContent = 'Update';
            document.getElementById('form-action').value = 'update';

            document.getElementById('form-uuid').value = data.uuid || '';
            document.getElementById('form-title').value = data.title || '';
            
            // Handle location dropdown - if location is not in our predefined list, add it as a temporary option
            const locationSelect = document.getElementById('form-location');
            const currentLocation = data.location || '';
            if (currentLocation && !['Jakarta', 'Bandung', 'Palembang'].includes(currentLocation)) {
                // Add temporary option for existing location
                const tempOption = document.createElement('option');
                tempOption.value = currentLocation;
                tempOption.textContent = `📍 ${currentLocation} (existing)`;
                tempOption.style.color = '#6b7280'; // gray color
                locationSelect.appendChild(tempOption);
            }
            locationSelect.value = currentLocation;
            
            document.getElementById('form-status').value = data.status || 'draft';
            document.getElementById('form-current-image').value = data.image_path || '';
            document.getElementById('form-description').value = data.description || '';

            // Handle current image display
            const currentImagePreview = document.getElementById('current-image-preview');
            const currentImageDisplay = document.getElementById('current-image-display');
            if (data.image_path) {
                currentImageDisplay.src = 'uploads/imgEvent/' + data.image_path;
                currentImagePreview.classList.remove('hidden');
            } else {
                currentImagePreview.classList.add('hidden');
            }

            // Clear file input and hide new image preview
            document.getElementById('form-image').value = '';
            document.getElementById('new-image-preview').classList.add('hidden');

            // Format datetime-local value
            const start = data.start_date ? new Date(data.start_date) : null;
            const end = data.end_date ? new Date(data.end_date) : null;
            const toLocal = (d) => d ? new Date(d.getTime() - (d.getTimezoneOffset()*60000)).toISOString().slice(0,16) : '';
            document.getElementById('form-start').value = toLocal(start);
            document.getElementById('form-end').value = toLocal(end);

            document.getElementById('event-modal').classList.remove('hidden');
        }

        function closeModal() {
            // Clean up location dropdown - remove any temporary options
            const locationSelect = document.getElementById('form-location');
            const options = locationSelect.querySelectorAll('option');
            options.forEach((option, index) => {
                if (index > 3) { // Keep only the first 4 options (empty + 3 cities)
                    option.remove();
                }
            });
            
            document.getElementById('event-modal').classList.add('hidden');
        }

        function openDeleteModal(uuid) {
            document.getElementById('delete-uuid').value = uuid;
            document.getElementById('delete-modal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        function openViewModal(uuid) {
            document.getElementById('view-modal').classList.remove('hidden');
            document.getElementById('view-content').innerHTML = '<div class="flex justify-center items-center py-8 text-gray-600"><i class="fas fa-spinner fa-spin mr-2"></i> Memuat data...</div>';
            fetch(`?ajax=view&uuid=${uuid}`)
                .then(r => r.json())
                .then(res => {
                    if (!res.success) {
                        document.getElementById('view-content').innerHTML = '<div class="text-center text-red-600">'+ (res.message || 'Gagal memuat data') +'</div>';
                        return;
                    }
                    const d = res.data;
                    const format = (s) => s ? new Date(s).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) : '-';
                    document.getElementById('view-content').innerHTML = `
                        <!-- Event Header Card -->
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 shadow-lg mb-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-xl font-bold text-blue-800 flex items-center">
                                    <div class="bg-blue-600 p-3 rounded-full mr-4">
                                        <i class="fas fa-calendar text-white text-lg"></i>
                                    </div>
                                    Detail Event
                                </h4>
                                <div class="text-right">
                                    <div class="text-sm text-blue-600 font-medium mb-1">Status Event</div>
                                    <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold text-white ${
                                        d.status === 'published' ? 'bg-gradient-to-r from-green-500 to-emerald-600' :
                                        d.status === 'draft' ? 'bg-gradient-to-r from-yellow-500 to-orange-500' :
                                        'bg-gradient-to-r from-gray-500 to-gray-600'
                                    } shadow-lg">
                                        <i class="fas ${
                                            d.status === 'published' ? 'fa-check-circle' :
                                            d.status === 'draft' ? 'fa-pencil' :
                                            'fa-archive'
                                        } mr-2"></i>
                                        ${d.status === 'published' ? 'Published' : d.status === 'draft' ? 'Draft' : 'Archived'}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Event Information Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Basic Information -->
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6 shadow-lg">
                                <h5 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                    <div class="bg-green-600 p-2 rounded-full mr-3">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    Informasi Dasar
                                </h5>
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-green-100 p-2 rounded-lg">
                                            <i class="fas fa-heading text-green-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-green-600 font-medium uppercase tracking-wide">Judul Event</div>
                                            <div class="text-lg font-bold text-gray-800">${d.title || '-'}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-green-100 p-2 rounded-lg">
                                            <i class="fas fa-map-marker-alt text-green-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-green-600 font-medium uppercase tracking-wide">Lokasi</div>
                                            <div class="text-gray-800 font-medium">${d.location || '-'}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Date & Time Information -->
                            <div class="bg-gradient-to-br from-orange-50 to-red-50 border border-orange-200 rounded-xl p-6 shadow-lg">
                                <h5 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                    <div class="bg-orange-600 p-2 rounded-full mr-3">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                    Waktu Event
                                </h5>
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-orange-100 p-2 rounded-lg">
                                            <i class="fas fa-play text-orange-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-orange-600 font-medium uppercase tracking-wide">Mulai</div>
                                            <div class="text-gray-800 font-medium">${format(d.start_date)}</div>
                                        </div>
                                    </div>
                                    ${d.end_date ? `
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-red-100 p-2 rounded-lg">
                                            <i class="fas fa-stop text-red-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-red-600 font-medium uppercase tracking-wide">Selesai</div>
                                            <div class="text-gray-800 font-medium">${format(d.end_date)}</div>
                                        </div>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                        </div>

                        <!-- Description Section -->
                        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 border border-purple-200 rounded-xl p-6 shadow-lg mb-6">
                            <h5 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <div class="bg-purple-600 p-2 rounded-full mr-3">
                                    <i class="fas fa-align-left text-white"></i>
                                </div>
                                Deskripsi Event
                            </h5>
                            <div class="bg-white rounded-lg p-4 border border-purple-100">
                                <div class="text-gray-700 leading-relaxed whitespace-pre-wrap">${d.description || 'Tidak ada deskripsi tersedia.'}</div>
                            </div>
                        </div>

                        <!-- Image Section -->
                        ${d.image_path ? `
                        <div class="bg-gradient-to-br from-cyan-50 to-blue-50 border border-cyan-200 rounded-xl p-6 shadow-lg">
                            <h5 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <div class="bg-cyan-600 p-2 rounded-full mr-3">
                                    <i class="fas fa-image text-white"></i>
                                </div>
                                Gambar Event
                            </h5>
                            <div class="flex justify-center">
                                <div class="relative group">
                                    <img src="uploads/imgEvent/${d.image_path}" alt="${d.title}" 
                                         class="rounded-xl shadow-lg border-4 border-white hover:scale-105 transition-transform duration-300 cursor-pointer">
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 rounded-xl flex items-center justify-center">
                                        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            <i class="fas fa-expand text-white text-2xl"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ` : `
                        <div class="bg-gradient-to-br from-gray-50 to-slate-50 border border-gray-200 rounded-xl p-6 shadow-lg">
                            <h5 class="text-lg font-bold text-gray-600 mb-4 flex items-center">
                                <div class="bg-gray-500 p-2 rounded-full mr-3">
                                    <i class="fas fa-image text-white"></i>
                                </div>
                                Gambar Event
                            </h5>
                            <div class="text-center py-8">
                                <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-image text-gray-400 text-2xl"></i>
                                </div>
                                <p class="text-gray-500">Tidak ada gambar tersedia</p>
                            </div>
                        </div>
                        `}
                    `;
                })
                .catch(() => {
                    document.getElementById('view-content').innerHTML = '<div class="text-center text-red-600">Terjadi kesalahan saat memuat data</div>';
                });
        }
        function closeViewModal() {
            document.getElementById('view-modal').classList.add('hidden');
        }

        function removeCurrentImage() {
            document.getElementById('form-current-image').value = '';
            document.getElementById('current-image-preview').classList.add('hidden');
        }

        function removeNewImage() {
            document.getElementById('form-image').value = '';
            document.getElementById('new-image-preview').classList.add('hidden');
        }

        // Image preview functionality
        function setupImagePreview() {
            const fileInput = document.getElementById('form-image');
            const newImagePreview = document.getElementById('new-image-preview');
            const newImageDisplay = document.getElementById('new-image-display');
            const newImageName = document.getElementById('new-image-name');
            const newImageSize = document.getElementById('new-image-size');
            const newImageType = document.getElementById('new-image-type');
            const newImageDimensions = document.getElementById('new-image-dimensions');
            const fileInputContainer = document.getElementById('file-input-container');

            // File change handler
            fileInput.addEventListener('change', function(e) {
                handleFileSelect(e.target.files[0]);
            });

            // Drag and drop functionality
            fileInputContainer.addEventListener('dragover', function(e) {
                e.preventDefault();
                fileInputContainer.classList.add('border-blue-500', 'bg-blue-50');
            });

            fileInputContainer.addEventListener('dragleave', function(e) {
                e.preventDefault();
                fileInputContainer.classList.remove('border-blue-500', 'bg-blue-50');
            });

            fileInputContainer.addEventListener('drop', function(e) {
                e.preventDefault();
                fileInputContainer.classList.remove('border-blue-500', 'bg-blue-50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    handleFileSelect(files[0]);
                }
            });

            function handleFileSelect(file) {
                if (file) {
                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        alert('Silakan pilih file gambar (JPG, PNG, GIF)');
                        return;
                    }

                    // Validate file size (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar. Maksimal 2MB.');
                        return;
                    }

                    // Show preview
                    newImagePreview.classList.remove('hidden');
                    
                    // Display image
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        newImageDisplay.src = e.target.result;
                        
                        // Get image dimensions
                        const img = new Image();
                        img.onload = function() {
                            newImageDimensions.textContent = `${this.width} × ${this.height} px`;
                        };
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                    
                    // Display file info
                    newImageName.textContent = file.name;
                    newImageSize.textContent = formatFileSize(file.size);
                    newImageType.textContent = file.type;
                } else {
                    newImagePreview.classList.add('hidden');
                }
            }
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Form submission handler with validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('event-form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Validate form
                    const errors = validateForm();
                    
                    if (errors.length > 0) {
                        showErrors(errors);
                        return false;
                    }
                    
                    // Hide errors if validation passes
                    hideErrors();
                    
                    // Submit form
                    this.submit();
                });
            }

            // Initialize image preview functionality
            setupImagePreview();

            // Auto-hide success messages
            const successMessage = document.querySelector('.bg-gradient-to-r.from-green-50.to-emerald-50');
            if (successMessage) {
                // Add entrance animation
                successMessage.style.opacity = '0';
                successMessage.style.transform = 'translateY(-20px)';
                
                setTimeout(() => {
                    successMessage.style.transition = 'all 0.5s ease-out';
                    successMessage.style.opacity = '1';
                    successMessage.style.transform = 'translateY(0)';
                }, 100);

                // Auto-hide after 5 seconds
                setTimeout(() => {
                    successMessage.style.transition = 'all 0.5s ease-in';
                    successMessage.style.opacity = '0';
                    successMessage.style.transform = 'translateY(-20px)';
                    setTimeout(() => {
                        successMessage.remove();
                    }, 500);
                }, 5000);
            }
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const eventModal = document.getElementById('event-modal');
            const delModal = document.getElementById('delete-modal');
            const viewModal = document.getElementById('view-modal');
            if (event.target == eventModal) closeModal();
            if (event.target == delModal) closeDeleteModal();
            if (event.target == viewModal) closeViewModal();
        }
    </script>
</body>
</html>
