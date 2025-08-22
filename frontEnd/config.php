<?php
// Configuration file for Teman Relawan Indonesia website

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define website configuration
define('SITE_NAME', 'Teman Relawan Indonesia');
define('SITE_URL', 'http://localhost/webPendaftaran/frontEnd');
define('ADMIN_EMAIL', 'info@temanrelawan.org');
define('WHATSAPP_NUMBER', '62895337811318');

// Define paths
define('BASE_PATH', __DIR__);
define('ASSETS_PATH', BASE_PATH . '/assets');
define('COMPONENTS_PATH', BASE_PATH . '/komponen');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Functions that can be used across the website
function getAssetUrl($path) {
    return './assets/' . ltrim($path, '/');
}

function getComponentPath($component) {
    return BASE_PATH . '/komponen/' . ltrim($component, '/');
}

function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function getCurrentYear() {
    return date('Y');
}

// Common meta tags and SEO data
$site_meta = [
    'title' => 'Teman Relawan Indonesia - Mengabdi dengan hati membangun negeri',
    'description' => 'Komunitas relawan yang bergerak di bidang sosial untuk membangun Indonesia lebih baik melalui kegiatan volunteering dan pemberdayaan masyarakat.',
    'keywords' => 'relawan, volunteer, indonesia, komunitas, sosial, bandung, pemuda',
    'author' => 'Teman Relawan Indonesia',
    'image' => getAssetUrl('image/logo/logotri.PNG')
];
?>
