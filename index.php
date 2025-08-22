<?php
/**
 * Setup and Main Index File
 * Teman Relawan Indonesia
 */

// Initialize session for setup process
session_start();

// Check if we're in setup mode
if (!file_exists('config/config.php')) {
    $setupFile = __DIR__ . '/setup.php';
    if (!file_exists($setupFile)) {
        die('Setup file missing. Please ensure setup.php exists in the root directory.');
    }
    header('Location: /webPendaftaran/setup.php');
    exit;
}

// Normal application mode
require_once 'config/config.php';
require_once 'classes/Database.php';

// Function to check database connection and tables
function checkDatabaseSetup() {
    try {
        $db = Database::getInstance();
        $connection = $db->getConnection();
        
        // Check if essential tables exist
        $requiredTables = ['admin', 'pendaftar', 'departemen', 'events'];
        $missingTables = [];
        
        foreach ($requiredTables as $table) {
            $query = "SHOW TABLES LIKE '$table'";
            $result = $connection->query($query);
            if ($result->rowCount() === 0) {
                $missingTables[] = $table;
            }
        }
        
        return [
            'connected' => true,
            'missing_tables' => $missingTables
        ];
    } catch (Exception $e) {
        return [
            'connected' => false,
            'error' => $e->getMessage()
        ];
    }
}

// Check if this is a database migration request
if (isset($_POST['action']) && $_POST['action'] === 'migrate') {
    header('Content-Type: application/json');
    try {
        // Execute migration script
        require_once 'database/migrate.php';
        echo json_encode(['success' => true, 'message' => 'Database migration completed successfully']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

// Get database status
$dbStatus = checkDatabaseSetup();

// If database needs setup and user is not in setup process
if (!$dbStatus['connected'] || !empty($dbStatus['missing_tables'])) {
    // Show setup interface
    include 'setup_interface.php';
    exit;
}

// Normal routing for established application
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Remove /webPendaftaran from the path if it exists
$basePath = '/webPendaftaran';
$path = str_replace($basePath, '', $path);

switch ($path) {
    case '/':
    case '/index.php':
        header('Location: frontEnd/index.php');
        break;
        
    case '/admin':
        header('Location: admin/loginAdmin.php');
        break;
        
    case '/daftar':
        header('Location: frontEnd/halaman/formrekrutmen/formpendaftaran.php');
        break;
        
    default:
        // Check if it's a static file request
        if (file_exists(__DIR__ . $path)) {
            return false; // Let the server handle it
        }
        
        // 404 page
        http_response_code(404);
        echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-6xl font-bold text-gray-700 mb-4">404</h1>
        <p class="text-xl text-gray-600 mb-8">Halaman yang Anda cari tidak ditemukan</p>
        <a href="/" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>';
        break;
}
?>
