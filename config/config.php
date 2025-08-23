<?php
/**
 * Database Configuration
 * Teman Relawan Indonesia
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'temt8941_teman_relawan');
define('DB_USER', 'temt8941_angga');
define('DB_PASS', 'Cilkucil2013@');

// Application Configuration
// Determine the base URL dynamically
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$document_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$app_root_path = str_replace('\\', '/', dirname(__DIR__));
$web_path = str_replace($document_root, '', $app_root_path);

define('BASE_URL', $protocol . '://' . $host . $web_path . '/');
define('BASE_PATH', $app_root_path . '/');


// Security Configuration
define('SECRET_KEY', 'your-secret-key-here-change-this-in-production');
define('SESSION_LIFETIME', 3600); // 1 hour

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Autoloader
spl_autoload_register(function ($class) {
    $file = BASE_PATH . 'classes/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
