<?php
session_start();
require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/Pendaftar.php';
require_once '../classes/Admin.php';
require_once '../classes/Session.php';
require_once '../classes/Event.php';

// Check if admin is logged in
if (!Session::isLoggedIn()) {
    header('Location: loginAdmin.php');
    exit;
}

$pendaftar = new Pendaftar();
$event = new Event();

// Get all published events for dropdown
$publishedEvents = $event->getAll(1, 100, '', 'published');
$allEvents = $publishedEvents['data'] ?? [];

// Handle CRUD operations
$action = $_POST['action'] ?? $_GET['action'] ?? null;
$message = '';
$messageType = '';

// Handle AJAX request for view details
if (isset($_GET['ajax']) && $_GET['ajax'] === 'view' && isset($_GET['uuid'])) {
    header('Content-Type: application/json');
    try {
        $uuid = $_GET['uuid'];
        $detailData = $pendaftar->findWithAnswers($uuid);
        if ($detailData) {
            echo json_encode(['success' => true, 'data' => $detailData]);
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
            case 'create':
                $data = [
                    'namaPendaftar' => $_POST['namaPendaftar'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'noWhatsapp' => $_POST['noWhatsapp'] ?? '',
                    'usia' => (int)($_POST['usia'] ?? 0),
                    'domisili' => $_POST['domisili'] ?? '',
                    'departemen' => $_POST['departemen'] ?? '',
                    'jabatan' => $_POST['jabatan'] ?? '',
                    'motivasi' => $_POST['motivasi'] ?? '',
                    'event_uuid' => !empty($_POST['event_uuid']) ? $_POST['event_uuid'] : null,
                    'status' => 'pending'
                ];
                
                // Validate the data
                $errors = $pendaftar->validatePendaftar($data);
                if (!empty($errors)) {
                    throw new Exception("Validation failed: " . implode(", ", $errors));
                }
                
                $pendaftar->create($data);
                $message = 'Data pendaftar berhasil ditambahkan';
                $messageType = 'success';
                break;
                
            case 'update':
                $uuid = $_POST['uuid'] ?? '';
                $data = [
                    'namaPendaftar' => $_POST['namaPendaftar'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'jabatan' => $_POST['jabatan'] ?? '',
                    'noWhatsapp' => $_POST['noWhatsapp'] ?? '',
                    'usia' => $_POST['usia'] ?? '',
                    'domisili' => $_POST['domisili'] ?? '',
                    'departemen' => $_POST['departemen'] ?? '',
                    'event_uuid' => !empty($_POST['event_uuid']) ? $_POST['event_uuid'] : null,
                    'status' => $_POST['status'] ?? 'pending'
                ];
                $pendaftar->update($uuid, $data);
                $message = 'Data pendaftar berhasil diperbarui';
                $messageType = 'success';
                break;
                
            case 'delete':
                $uuid = $_POST['uuid'] ?? '';
                $pendaftar->delete($uuid);
                $message = 'Data pendaftar berhasil dihapus';
                $messageType = 'success';
                break;
        }
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get all pendaftar data
$allPendaftar = $pendaftar->findAll();
$totalPendaftar = count($allPendaftar);
$pendingCount = count(array_filter($allPendaftar, fn($p) => $p['status'] === 'pending'));
$approvedCount = count(array_filter($allPendaftar, fn($p) => $p['status'] === 'approved'));
$rejectedCount = count(array_filter($allPendaftar, fn($p) => $p['status'] === 'rejected'));

// Get admin info
$adminInfo = Session::getAdmin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Teman Relawan Indonesia</title>
    <link rel="icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <link rel="shortcut icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    
    <?php include 'components/navbar.php'; ?>

    <?php if ($message): ?>
    <!-- Enhanced Message Alert -->
    <div class="max-w-7xl mx-auto px-4 pt-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-r from-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-50 to-<?php echo $messageType === 'success' ? 'emerald' : 'rose'; ?>-50 border-l-4 border-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-500 rounded-r-xl p-6 shadow-lg mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-500 rounded-full p-3 mr-4">
                            <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> text-white text-2xl"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-800 mb-1">
                            <?php echo $messageType === 'success' ? 'Berhasil!' : 'Perhatian!'; ?>
                        </h3>
                        <p class="text-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-700 text-base">
                            <?php echo htmlspecialchars($message); ?>
                        </p>
                        <?php if ($messageType === 'success'): ?>
                        <div class="mt-3 flex items-center text-sm text-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-600">
                            <i class="fas fa-clock mr-2"></i>
                            <span>Pesan ini akan hilang otomatis dalam beberapa detik</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-shrink-0">
                        <button onclick="this.parentElement.parentElement.parentElement.remove()" 
                                class="text-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-400 hover:text-<?php echo $messageType === 'success' ? 'green' : 'red'; ?>-600 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="max-w-full mx-auto px-6 py-8">
        
        <!-- Page Header -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white bg-opacity-20 rounded-full p-4">
                            <i class="fas fa-tachometer-alt text-3xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Dashboard Manajemen Relawan</h1>
                            <p class="text-blue-100 text-lg">Kelola dan pantau calon relawan Teman Relawan Indonesia</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-blue-100 text-sm">Selamat datang,</div>
                        <div class="text-xl font-semibold"><?php echo htmlspecialchars($adminInfo['nama_lengkap'] ?? 'Admin'); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Volunteers Card -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <div class="bg-white bg-opacity-20 rounded-full p-3 mr-3">
                                <i class="fas fa-users text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Relawan</p>
                                <p class="text-3xl font-bold"><?php echo $totalPendaftar; ?></p>
                            </div>
                        </div>
                        <div class="flex items-center text-blue-100 text-xs">
                            <i class="fas fa-chart-line mr-1"></i>
                            <span>Pendaftar terdaftar</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Review Card -->
            <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <div class="bg-white bg-opacity-20 rounded-full p-3 mr-3">
                                <i class="fas fa-clock text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-amber-100 text-sm font-medium uppercase tracking-wide">Menunggu Review</p>
                                <p class="text-3xl font-bold"><?php echo $pendingCount; ?></p>
                            </div>
                        </div>
                        <div class="flex items-center text-amber-100 text-xs">
                            <i class="fas fa-hourglass-half mr-1"></i>
                            <span>Memerlukan perhatian</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approved Card -->
            <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <div class="bg-white bg-opacity-20 rounded-full p-3 mr-3">
                                <i class="fas fa-check-circle text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-emerald-100 text-sm font-medium uppercase tracking-wide">Disetujui</p>
                                <p class="text-3xl font-bold"><?php echo $approvedCount; ?></p>
                            </div>
                        </div>
                        <div class="flex items-center text-emerald-100 text-xs">
                            <i class="fas fa-thumbs-up mr-1"></i>
                            <span>Relawan aktif</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rejected Card -->
            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <div class="bg-white bg-opacity-20 rounded-full p-3 mr-3">
                                <i class="fas fa-times-circle text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-red-100 text-sm font-medium uppercase tracking-wide">Ditolak</p>
                                <p class="text-3xl font-bold"><?php echo $rejectedCount; ?></p>
                            </div>
                        </div>
                        <div class="flex items-center text-red-100 text-xs">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            <span>Tidak memenuhi syarat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <!-- Table Header -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <div class="bg-blue-600 p-3 rounded-xl">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Database Calon Relawan</h3>
                            <p class="text-gray-600 text-sm">Kelola dan pantau status pendaftar volunteer</p>
                        </div>
                    </div>
                    <div class="flex space-x-4">
                        <button onclick="openAddModal()" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                            <i class="fas fa-user-plus mr-2"></i>Tambah Calon Relawan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table Content -->
    <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-700 to-gray-800">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-user text-blue-400"></i>
                                    <span>Calon Relawan</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-envelope text-green-400"></i>
                                    <span>Kontak</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-building text-purple-400"></i>
                                    <span>Departemen</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-user-tie text-indigo-400"></i>
                                    <span>Jabatan</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-chart-pie text-yellow-400"></i>
                                    <span>Status</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-cogs text-red-400"></i>
                                    <span>Aksi</span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php if (empty($allPendaftar)): ?>
                        <tr>
                            <td colspan="6" class="px-8 py-16 text-center">
                                <div class="flex flex-col items-center justify-center space-y-4">
                                    <div class="bg-gray-100 rounded-full p-6">
                                        <i class="fas fa-users text-gray-400 text-4xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Relawan Terdaftar</h4>
                                        <p class="text-gray-500">Mulai tambahkan calon relawan untuk membangun tim yang solid</p>
                                    </div>
                                    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-colors duration-200">
                                        <i class="fas fa-plus mr-2"></i>Tambah Relawan Pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($allPendaftar as $index => $pendaftar): ?>
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                            <?php echo strtoupper(substr($pendaftar['namaPendaftar'], 0, 1)); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors duration-200">
                                            <?php echo htmlspecialchars($pendaftar['namaPendaftar']); ?>
                                        </div>
                                        <div class="text-sm text-gray-500 flex items-center">
                                            <i class="fab fa-whatsapp text-green-500 mr-1"></i>
                                            <?php echo htmlspecialchars($pendaftar['noWhatsapp'] ?? 'Tidak ada'); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-medium"><?php echo htmlspecialchars($pendaftar['email'] ?? ''); ?></div>
                                <div class="text-sm text-gray-500 flex items-center">
                                    <i class="fas fa-map-marker-alt text-red-500 mr-1"></i>
                                    <?php echo htmlspecialchars($pendaftar['domisili'] ?? 'Tidak diisi'); ?>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <?php
                                $deptColors = [
                                    'sosial' => 'from-green-500 to-emerald-600',
                                    'pendidikan' => 'from-blue-500 to-blue-600',
                                    'medinfo' => 'from-purple-500 to-purple-600',
                                    'topman' => 'from-orange-500 to-red-600'
                                ];
                                $deptColor = $deptColors[$pendaftar['departemen']] ?? 'from-gray-500 to-gray-600';
                                ?>
                                <span class="px-4 py-2 inline-flex text-xs leading-5 font-bold rounded-full bg-gradient-to-r <?php echo $deptColor; ?> text-white shadow-lg transform hover:scale-105 transition-transform duration-200">
                                    <?php echo htmlspecialchars(ucfirst($pendaftar['departemen'] ?? '')); ?>
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-medium">
                                    <?php 
                                    $jabatan = $pendaftar['jabatan'] ?? '';
                                    if ($jabatan) {
                                        // Format jabatan display
                                        $jabatanDisplay = [
                                            'anggota' => 'Anggota',
                                            'koordinator' => 'Koordinator',
                                            'asisten_koordinator' => 'Asisten Koordinator',
                                            'sekretaris' => 'Sekretaris',
                                            'bendahara' => 'Bendahara',
                                            'humas' => 'Hubungan Masyarakat'
                                        ];
                                        echo htmlspecialchars($jabatanDisplay[$jabatan] ?? ucfirst($jabatan));
                                    } else {
                                        echo '<span class="text-gray-400 italic">Tidak diisi</span>';
                                    }
                                    ?>
                                </div>
                                <?php if ($jabatan): ?>
                                <div class="text-xs text-gray-500 flex items-center mt-1">
                                    <i class="fas fa-user-tie text-indigo-500 mr-1"></i>
                                    <span>Posisi yang diminati</span>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <?php
                                $statusConfig = [
                                    'approved' => ['class' => 'from-green-500 to-emerald-600', 'icon' => 'fas fa-check-circle', 'text' => 'Disetujui'],
                                    'rejected' => ['class' => 'from-red-500 to-red-600', 'icon' => 'fas fa-times-circle', 'text' => 'Ditolak'],
                                    'pending' => ['class' => 'from-yellow-500 to-orange-500', 'icon' => 'fas fa-clock', 'text' => 'Pending']
                                ];
                                $status = $statusConfig[$pendaftar['status']] ?? $statusConfig['pending'];
                                ?>
                                <span class="px-4 py-2 inline-flex items-center text-xs leading-5 font-bold rounded-full bg-gradient-to-r <?php echo $status['class']; ?> text-white shadow-lg transform hover:scale-105 transition-transform duration-200">
                                    <i class="<?php echo $status['icon']; ?> mr-1"></i>
                                    <?php echo $status['text']; ?>
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-3">
                                    <button onclick="openViewModal('<?php echo $pendaftar['uuid']; ?>')" 
                                            class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg group">
                                        <i class="fas fa-eye group-hover:scale-110 transition-transform duration-200"></i>
                                        <span class="ml-1 font-medium">Lihat</span>
                                    </button>
                                    <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($pendaftar)); ?>)" 
                                            class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg group">
                                        <i class="fas fa-edit group-hover:scale-110 transition-transform duration-200"></i>
                                        <span class="ml-1 font-medium">Edit</span>
                                    </button>
                                    <button onclick="openDeleteModal('<?php echo $pendaftar['uuid']; ?>')" 
                                            class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg group">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform duration-200"></i>
                                        <span class="ml-1 font-medium">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Pendaftar -->
    <div id="pendaftar-modal" class="fixed inset-0 bg-gray-900 bg-opacity-60 overflow-y-auto h-full w-full hidden backdrop-blur-sm">
        <div class="relative top-8 mx-auto p-6 border-0 w-11/12 md:w-4/5 lg:w-3/4 xl:w-2/3 shadow-2xl rounded-2xl bg-gradient-to-br from-white to-gray-50 max-h-screen overflow-y-auto">
            <div class="mt-3">
                <!-- Modal Header with Gradient -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl p-6 mb-6 text-white">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-user-plus text-2xl" id="modal-icon"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold" id="modal-title">Tambah Calon Relawan</h3>
                                <p class="text-blue-100 text-sm" id="modal-subtitle">Masukkan informasi lengkap calon volunteer</p>
                            </div>
                        </div>
                        <button onclick="closeModal()" class="text-white hover:text-gray-200 transition-colors duration-200 bg-white bg-opacity-20 rounded-full p-2 hover:bg-opacity-30">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                
                <form id="pendaftar-form" method="POST" class="space-y-6">
                    <input type="hidden" name="uuid" id="form-uuid">
                    <input type="hidden" name="action" id="form-action" value="create">
                    
                    <!-- Personal Information Section -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 shadow-lg">
                        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <div class="bg-blue-600 p-2 rounded-full mr-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            Informasi Pribadi
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label for="form-nama" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-signature text-blue-600 mr-2"></i>Nama Lengkap
                                </label>
                                <input type="text" name="namaPendaftar" id="form-nama" required
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md"
                                       placeholder="Masukkan nama lengkap">
                            </div>
                            
                            <div>
                                <label for="form-email" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-envelope text-green-600 mr-2"></i>Email
                                </label>
                                <input type="email" name="email" id="form-email" required
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md"
                                       placeholder="contoh@email.com">
                            </div>
                            
                            <div>
                                <label for="form-whatsapp" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fab fa-whatsapp text-green-500 mr-2"></i>No. WhatsApp
                                </label>
                                <input type="text" name="noWhatsapp" id="form-whatsapp" required
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md"
                                       placeholder="08xxxxxxxxxx">
                            </div>
                            
                            <div>
                                <label for="form-usia" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-birthday-cake text-orange-600 mr-2"></i>Usia
                                </label>
                                <input type="number" name="usia" id="form-usia" min="16" max="70" required
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md"
                                       placeholder="25">
                            </div>
                            
                            <div>
                                <label for="form-domisili" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>Domisili
                                </label>
                                <input type="text" name="domisili" id="form-domisili" required
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md"
                                       placeholder="Kota/Kabupaten">
                            </div>
                            
                            <div>
                                <label for="form-jabatan" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-user-tie text-purple-600 mr-2"></i>Posisi/Jabatan yang Diminati
                                </label>
                                <select name="jabatan" id="form-jabatan"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md">
                                    <option value="">-- Pilih Posisi (Opsional) --</option>
                                    <option value="anggota">👤 Anggota</option>
                                    <option value="koordinator">📋 Koordinator</option>
                                    <option value="asisten_koordinator">🤝 Asisten Koordinator</option>
                                    <option value="sekretaris">📝 Sekretaris</option>
                                    <option value="bendahara">💰 Bendahara</option>
                                    <option value="humas">📢 Hubungan Masyarakat</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-2">Jabatan ini bersifat opsional dan dapat disesuaikan berdasarkan kebutuhan departemen</p>
                            </div>
                        </div>
                    </div>

                    <!-- Department, Event & Status Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Department Selection -->
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6 shadow-lg">
                            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <div class="bg-green-600 p-2 rounded-full mr-3">
                                    <i class="fas fa-building text-white"></i>
                                </div>
                                Departemen Pilihan
                            </h4>
                            <div>
                                <label for="form-departemen" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-users text-green-600 mr-2"></i>Pilih Departemen
                                </label>
                                <select name="departemen" id="form-departemen" required
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md">
                                    <option value="">Pilih Departemen</option>
                                    <option value="sosial" data-icon="fas fa-heart" data-color="text-green-600">
                                        🤝 Sosial - Kegiatan kemasyarakatan
                                    </option>
                                    <option value="pendidikan" data-icon="fas fa-graduation-cap" data-color="text-blue-600">
                                        📚 Pendidikan - Program edukatif
                                    </option>
                                    <option value="medinfo" data-icon="fas fa-bullhorn" data-color="text-purple-600">
                                        📢 Media & Informasi - Publikasi & desain
                                    </option>
                                    <option value="topman" data-icon="fas fa-cogs" data-color="text-orange-600">
                                        ⚙️ Topografi & Manajemen - Koordinasi
                                    </option>
                                </select>
                                <p class="text-xs text-gray-500 mt-2">Pilih departemen sesuai minat dan kemampuan</p>
                            </div>
                        </div>
                        
                        <!-- Event Selection -->
                        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-200 rounded-xl p-6 shadow-lg">
                            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <div class="bg-blue-600 p-2 rounded-full mr-3">
                                    <i class="fas fa-calendar-check text-white"></i>
                                </div>
                                Event Terkait
                            </h4>
                            <div>
                                <label for="form-event" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>Pilih Event (Opsional)
                                </label>
                                <select name="event_uuid" id="form-event"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md">
                                    <option value="">-- Pilih Event (Opsional) --</option>
                                    <?php foreach ($allEvents as $event): ?>
                                    <option value="<?php echo htmlspecialchars($event['uuid']); ?>">
                                        <?php echo htmlspecialchars($event['title']); ?> - <?php echo date('d M Y', strtotime($event['start_date'])); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="text-xs text-gray-500 mt-2">Pilih event jika pendaftaran terkait dengan event tertentu</p>
                            </div>
                        </div>

                        <!-- Status Section (only for edit) -->
                        <div id="status-section" class="bg-gradient-to-br from-purple-50 to-indigo-50 border border-purple-200 rounded-xl p-6 shadow-lg hidden">
                            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <div class="bg-purple-600 p-2 rounded-full mr-3">
                                    <i class="fas fa-chart-pie text-white"></i>
                                </div>
                                Status Aplikasi
                            </h4>
                            <div>
                                <label for="form-status" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-flag text-purple-600 mr-2"></i>Status Saat Ini
                                </label>
                                <select name="status" id="form-status"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white shadow-sm hover:shadow-md">
                                    <option value="pending">⏳ Pending - Menunggu review</option>
                                    <option value="reviewing">🔍 Reviewing - Sedang direview</option>
                                    <option value="interview">💬 Interview - Tahap interview</option>
                                    <option value="approved">✅ Approved - Disetujui</option>
                                    <option value="rejected">❌ Rejected - Ditolak</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-2">Update status berdasarkan progress aplikasi</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                        <button type="button" onclick="closeModal()" 
                                class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                            <i class="fas fa-times mr-2"></i>Batal
                        </button>
                        <button type="submit" 
                                class="bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                            <i class="fas fa-save mr-2"></i><span id="submit-text">Simpan Data</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for Delete Confirmation -->
    <div id="delete-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-5">Hapus Pendaftar</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin menghapus data pendaftar ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="items-center px-4 py-3">
                    <form method="POST" class="inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="uuid" id="delete-uuid">
                        <button type="button" onclick="closeDeleteModal()" 
                                class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600 mr-2">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for View Details -->
    <div id="view-modal" class="fixed inset-0 bg-gray-900 bg-opacity-60 overflow-y-auto h-full w-full hidden backdrop-blur-sm">
        <div class="relative top-4 mx-auto p-6 border-0 w-11/12 xl:w-5/6 2xl:w-4/5 shadow-2xl rounded-2xl bg-gradient-to-br from-white to-gray-50 max-h-screen overflow-y-auto">
            <div class="mt-3">
                <!-- Header with gradient background -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl p-6 mb-6 text-white">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-user-circle text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold">Detail Calon Relawan</h3>
                                <p class="text-blue-100 text-sm">Informasi lengkap pendaftar volunteer</p>
                            </div>
                        </div>
                        <button onclick="closeViewModal()" class="text-white hover:text-gray-200 transition-colors duration-200 bg-white bg-opacity-20 rounded-full p-2 hover:bg-opacity-30">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                
                <div id="view-content" class="space-y-6">
                    <!-- Content will be loaded here -->
                    <div class="flex justify-center items-center py-12">
                        <div class="text-center">
                            <div class="relative">
                                <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mx-auto mb-4"></div>
                            </div>
                            <span class="text-gray-600 text-lg font-medium">Memuat informasi relawan...</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end mt-8 pt-4 border-t border-gray-200">
                    <button onclick="closeViewModal()" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-times mr-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Logout Confirmation -->
    <div id="logout-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-sign-out-alt text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-5">Konfirmasi Logout</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin keluar dari sistem admin? Anda akan dialihkan ke halaman login.
                    </p>
                </div>
                <div class="items-center px-4 py-3">
                    <button type="button" onclick="closeLogoutModal()" 
                            class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600 mr-2">
                        Batal
                    </button>
                    <button type="button" onclick="performLogout()" 
                            class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700">
                        <i class="fas fa-sign-out-alt mr-2"></i>Ya, Logout
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        function openAddModal() {
            // Update modal appearance for adding
            document.getElementById('modal-title').textContent = 'Tambah Calon Relawan';
            document.getElementById('modal-subtitle').textContent = 'Masukkan informasi lengkap calon volunteer';
            document.getElementById('modal-icon').className = 'fas fa-user-plus text-2xl';
            document.getElementById('submit-text').textContent = 'Simpan Data';
            
            // Reset form and hide status section
            document.getElementById('form-action').value = 'create';
            document.getElementById('pendaftar-form').action = '?action=create';
            document.getElementById('pendaftar-form').reset();
            document.getElementById('status-section').classList.add('hidden');
            document.getElementById('pendaftar-modal').classList.remove('hidden');
        }

        function openEditModal(data) {
            // Update modal appearance for editing
            document.getElementById('modal-title').textContent = 'Edit Data Relawan';
            document.getElementById('modal-subtitle').textContent = 'Perbarui informasi dan status aplikasi';
            document.getElementById('modal-icon').className = 'fas fa-user-edit text-2xl';
            document.getElementById('submit-text').textContent = 'Update Data';
            
            // Set form action and show status section
            document.getElementById('form-action').value = 'update';
            document.getElementById('pendaftar-form').action = '?action=update';
            document.getElementById('status-section').classList.remove('hidden');
            
            // Populate form fields
            document.getElementById('form-uuid').value = data.uuid || '';
            document.getElementById('form-nama').value = data.namaPendaftar || '';
            document.getElementById('form-email').value = data.email || '';
            document.getElementById('form-jabatan').value = data.jabatan || '';
            document.getElementById('form-whatsapp').value = data.noWhatsapp || '';
            document.getElementById('form-usia').value = data.usia || '';
            document.getElementById('form-domisili').value = data.domisili || '';
            document.getElementById('form-departemen').value = data.departemen || '';
            document.getElementById('form-event').value = data.event_uuid || '';
            
            // Pre-select the current status
            const statusSelect = document.getElementById('form-status');
            statusSelect.value = data.status || 'pending';
            
            // Ensure the status option exists and is selected
            if (statusSelect.value !== (data.status || 'pending')) {
                // If the current status doesn't exist in options, add it temporarily
                const currentStatus = data.status || 'pending';
                const statusNames = {
                    'pending': '⏳ Pending - Menunggu review',
                    'reviewing': '🔍 Reviewing - Sedang direview', 
                    'interview': '💬 Interview - Tahap interview',
                    'approved': '✅ Approved - Disetujui',
                    'rejected': '❌ Rejected - Ditolak'
                };
                
                // Remove existing options and rebuild with current status selected
                statusSelect.innerHTML = '';
                Object.keys(statusNames).forEach(status => {
                    const option = document.createElement('option');
                    option.value = status;
                    option.textContent = statusNames[status];
                    option.selected = (status === currentStatus);
                    statusSelect.appendChild(option);
                });
            }
            
            document.getElementById('pendaftar-modal').classList.remove('hidden');
        }

        function openDeleteModal(uuid) {
            document.getElementById('delete-uuid').value = uuid;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function openViewModal(uuid) {
            document.getElementById('view-modal').classList.remove('hidden');
            
            // Reset content
            document.getElementById('view-content').innerHTML = `
                <div class="flex justify-center items-center py-8">
                    <i class="fas fa-spinner fa-spin text-blue-600 text-2xl mr-3"></i>
                    <span class="text-gray-600">Memuat data...</span>
                </div>
            `;
            
            // Fetch data via AJAX
            fetch(`?ajax=view&uuid=${uuid}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayViewContent(data.data);
                    } else {
                        document.getElementById('view-content').innerHTML = `
                            <div class="text-center py-8">
                                <i class="fas fa-exclamation-triangle text-red-500 text-3xl mb-3"></i>
                                <p class="text-red-600">${data.message}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('view-content').innerHTML = `
                        <div class="text-center py-8">
                            <i class="fas fa-exclamation-triangle text-red-500 text-3xl mb-3"></i>
                            <p class="text-red-600">Terjadi kesalahan saat memuat data</p>
                        </div>
                    `;
                });
        }

        function displayViewContent(data) {
            const formatDate = (dateString) => {
                if (!dateString) return 'Tidak diisi';
                return new Date(dateString).toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };

            const getStatusBadge = (status) => {
                const statusConfig = {
                    'pending': { 
                        class: 'bg-gradient-to-r from-yellow-500 to-orange-500 text-white shadow-lg', 
                        text: 'Menunggu Review',
                        icon: 'fas fa-clock'
                    },
                    'approved': { 
                        class: 'bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg', 
                        text: 'Disetujui',
                        icon: 'fas fa-check-circle'
                    },
                    'rejected': { 
                        class: 'bg-gradient-to-r from-red-500 to-red-600 text-white shadow-lg', 
                        text: 'Ditolak',
                        icon: 'fas fa-times-circle'
                    },
                    'reviewing': { 
                        class: 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg', 
                        text: 'Sedang Direview',
                        icon: 'fas fa-search'
                    },
                    'interview': { 
                        class: 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg', 
                        text: 'Interview',
                        icon: 'fas fa-comments'
                    }
                };
                
                const config = statusConfig[status] || statusConfig['pending'];
                return `
                    <span class="px-4 py-2 inline-flex items-center text-sm font-bold rounded-full ${config.class} transform hover:scale-105 transition-transform duration-200">
                        <i class="${config.icon} mr-2"></i>
                        ${config.text}
                    </span>
                `;
            };

            let questionsHtml = '';
            if (data.questions_answers && data.questions_answers.length > 0) {
                questionsHtml = data.questions_answers.map(qa => `
                    <div class="bg-white rounded-lg p-5 shadow-sm border border-purple-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-start space-x-3 mb-3">
                            <div class="bg-purple-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold flex-shrink-0">
                                ${qa.question_order}
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800 mb-3 leading-relaxed">
                                    ${qa.question_text}
                                </p>
                                <div class="bg-gradient-to-r from-gray-50 to-gray-100 p-4 rounded-lg border-l-4 border-purple-400">
                                    <p class="text-sm text-gray-700 leading-relaxed">${qa.answer_text || '<em class="text-gray-500">Belum dijawab</em>'}</p>
                                    ${qa.answer_date ? `<div class="flex items-center mt-3 text-xs text-gray-500">
                                        <i class="fas fa-clock mr-1"></i>
                                        <span>Dijawab: ${formatDate(qa.answer_date)}</span>
                                    </div>` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                questionsHtml = `
                    <div class="col-span-full">
                        <div class="bg-white rounded-lg p-8 text-center border border-purple-100">
                            <i class="fas fa-question-circle text-purple-300 text-4xl mb-4"></i>
                            <p class="text-gray-500 italic text-lg">Belum ada pertanyaan untuk departemen ini</p>
                            <p class="text-gray-400 text-sm mt-2">Pertanyaan departemen akan muncul setelah sistem dikonfigurasi</p>
                        </div>
                    </div>
                `;
            }

            document.getElementById('view-content').innerHTML = `
                <!-- Personal Information Header Card -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="bg-blue-600 p-3 rounded-full mr-4">
                                <i class="fas fa-user text-white text-lg"></i>
                            </div>
                            Profil Calon Relawan
                        </h4>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Status Aplikasi</div>
                            <div class="mt-1">${getStatusBadge(data.status)}</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border">
                                <i class="fas fa-signature text-blue-600 text-xl mb-2"></i>
                                <div class="text-xs text-gray-500 uppercase tracking-wide">Nama</div>
                                <div class="font-semibold text-gray-800 text-sm mt-1">${data.namaPendaftar || 'Tidak diisi'}</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border">
                                <i class="fas fa-envelope text-green-600 text-xl mb-2"></i>
                                <div class="text-xs text-gray-500 uppercase tracking-wide">Email</div>
                                <div class="font-semibold text-gray-800 text-sm mt-1 break-words">${data.email || 'Tidak diisi'}</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border">
                                <i class="fab fa-whatsapp text-green-500 text-xl mb-2"></i>
                                <div class="text-xs text-gray-500 uppercase tracking-wide">WhatsApp</div>
                                <div class="font-semibold text-gray-800 text-sm mt-1">${data.noWhatsapp || 'Tidak diisi'}</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border">
                                <i class="fas fa-birthday-cake text-orange-600 text-xl mb-2"></i>
                                <div class="text-xs text-gray-500 uppercase tracking-wide">Usia</div>
                                <div class="font-semibold text-gray-800 text-sm mt-1">${data.usia || 'Tidak diisi'} tahun</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border">
                                <i class="fas fa-map-marker-alt text-red-600 text-xl mb-2"></i>
                                <div class="text-xs text-gray-500 uppercase tracking-wide">Domisili</div>
                                <div class="font-semibold text-gray-800 text-sm mt-1">${data.domisili || 'Tidak diisi'}</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border">
                                <i class="fas fa-calendar-alt text-purple-600 text-xl mb-2"></i>
                                <div class="text-xs text-gray-500 uppercase tracking-wide">Tgl Daftar</div>
                                <div class="font-semibold text-gray-800 text-sm mt-1">${formatDate(data.tanggal_daftar)}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Department & Motivation in horizontal layout -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <!-- Department Information -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6 shadow-lg">
                        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <div class="bg-green-600 p-3 rounded-full mr-4">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            Departemen Pilihan
                        </h4>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-green-100">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-green-700">${data.departemen_nama || data.departemen || 'Tidak dipilih'}</span>
                                <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                    ${data.departemen?.toUpperCase() || 'N/A'}
                                </div>
                            </div>
                            <div class="text-gray-600 leading-relaxed">
                                ${data.departemen_deskripsi || 'Tidak ada deskripsi departemen tersedia.'}
                            </div>
                        </div>
                    </div>

                    <!-- Motivation -->
                    <div class="bg-gradient-to-br from-red-50 to-pink-50 border border-red-200 rounded-xl p-6 shadow-lg">
                        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <div class="bg-red-600 p-3 rounded-full mr-4">
                                <i class="fas fa-heart text-white"></i>
                            </div>
                            Motivasi Bergabung
                        </h4>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-red-100 min-h-[120px]">
                            <div class="text-gray-700 leading-relaxed italic">
                                "${data.motivasi || 'Calon relawan belum memberikan motivasi bergabung.'}"
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Event Information (if available) -->
                ${data.event_uuid ? `
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-calendar-check text-blue-600 mr-2"></i>
                        Event Terkait
                    </h4>
                    <div class="flex flex-col md:flex-row gap-5">
                        ${data.event_image_path ? `
                        <div class="md:w-1/4 flex-shrink-0">
                            <img src="../admin/uploads/imgEvent/${data.event_image_path}" alt="${data.event_title}" class="w-full max-h-48 object-cover rounded border border-gray-200">
                        </div>
                        ` : ''}
                        
                        <div class="flex-1">
                            <div class="border-l-4 border-blue-500 pl-4 py-1">
                                <h3 class="text-xl font-bold text-gray-800">${data.event_title || 'Tidak ada judul'}</h3>
                                <p class="text-gray-600 mt-1">${data.event_description || 'Tidak ada deskripsi'}</p>
                            </div>
                            
                            <div class="mt-4 space-y-2 text-gray-700">
                                <div class="flex items-start">
                                    <i class="fas fa-calendar-alt text-blue-600 mt-1 mr-3 w-4 text-center"></i>
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:gap-3 w-full">
                                        <div class="font-medium">
                                            ${new Date(data.event_start_date).toLocaleDateString('id-ID', {
                                                day: '2-digit',
                                                month: 'long',
                                                year: 'numeric'
                                            })} pukul ${new Date(data.event_start_date).toLocaleTimeString('id-ID', {
                                                hour: '2-digit',
                                                minute: '2-digit'
                                            })}
                                        </div>
                                        
                                        ${data.event_end_date ? `
                                        <div class="hidden sm:block text-gray-500 font-bold">—</div>
                                        <div class="flex sm:hidden justify-center my-1">
                                            <div class="w-8 h-px bg-gray-300"></div>
                                        </div>
                                        
                                        <div>
                                            ${new Date(data.event_end_date).toLocaleDateString('id-ID', {
                                                day: '2-digit',
                                                month: 'long',
                                                year: 'numeric'
                                            })} pukul ${new Date(data.event_end_date).toLocaleTimeString('id-ID', {
                                                hour: '2-digit',
                                                minute: '2-digit'
                                            })}
                                        </div>
                                        ` : ''}
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-red-600 mr-3 w-4 text-center"></i>
                                    <span>${data.event_location || 'Lokasi tidak ditentukan'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                ` : ''}

                <!-- Department Questions & Answers -->
                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 border border-purple-200 rounded-xl p-6 shadow-lg">
                    <h4 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                        <div class="bg-purple-600 p-3 rounded-full mr-4">
                            <i class="fas fa-question-circle text-white"></i>
                        </div>
                        Pertanyaan & Jawaban Departemen
                    </h4>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        ${questionsHtml}
                    </div>
                </div>
            `;
        }

        function closeModal() {
            document.getElementById('pendaftar-modal').classList.add('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        function closeViewModal() {
            document.getElementById('view-modal').classList.add('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logout-modal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const pendaftarModal = document.getElementById('pendaftar-modal');
            const deleteModal = document.getElementById('delete-modal');
            const viewModal = document.getElementById('view-modal');
            const logoutModal = document.getElementById('logout-modal');
            
            if (event.target == pendaftarModal) {
                closeModal();
            }
            if (event.target == deleteModal) {
                closeDeleteModal();
            }
            if (event.target == viewModal) {
                closeViewModal();
            }
            if (event.target == logoutModal) {
                closeLogoutModal();
            }
        }

        // Auto-hide success messages - target only message alerts within max-w-7xl container, not navbar
        const successMessage = document.querySelector('.max-w-7xl .bg-gradient-to-r');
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

        document.addEventListener('DOMContentLoaded', function() {
            // Phone number formatting
            document.getElementById('form-whatsapp').addEventListener('input', function(e) {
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
                
                e.target.value = value;
            });

            // Form validation
            document.getElementById('pendaftar-form').addEventListener('submit', function(e) {
                const nama = document.getElementById('form-nama').value.trim();
                const email = document.getElementById('form-email').value.trim();
                const wa = document.getElementById('form-whatsapp').value.trim();
                const usia = document.getElementById('form-usia').value;
                const domisili = document.getElementById('form-domisili').value.trim();
                const departemen = document.getElementById('form-departemen').value;
                
                let errors = [];
                
                // Basic validation
                if (!nama) errors.push('Nama lengkap wajib diisi');
                if (!email) errors.push('Email aktif wajib diisi');
                if (!wa) errors.push('Nomor WhatsApp wajib diisi');
                if (!usia) errors.push('Usia wajib diisi');
                if (!domisili) errors.push('Domisili wajib diisi');
                if (!departemen) errors.push('Departemen wajib dipilih');
                
                // Age validation
                if (usia && (usia < 16 || usia > 70)) {
                    errors.push('Usia harus antara 16-70 tahun');
                }
                
                // Email validation
                if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    errors.push('Format email tidak valid');
                }
                
                // WhatsApp validation
                if (wa && !/^(\+?62|0)[0-9]{8,13}$/.test(wa)) {
                    errors.push('Format nomor WhatsApp tidak valid');
                }
                
                if (errors.length > 0) {
                    e.preventDefault();
                    alert('Error:\n' + errors.join('\n'));
                }
            });
        });
    </script>
</body>
</html>
