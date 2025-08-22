<?php
// Navigation helper functions

/**
 * Get current page name
 */
function getCurrentPage() {
    $current_file = basename($_SERVER['PHP_SELF']);
    return pathinfo($current_file, PATHINFO_FILENAME);
}

/**
 * Check if current page matches given page
 */
function isCurrentPage($page) {
    return getCurrentPage() === $page;
}

/**
 * Get active navigation class
 */
function getNavClass($page, $activeClass = 'text-blue-600 font-semibold', $defaultClass = 'text-gray-700 hover:text-blue-600') {
    return isCurrentPage($page) ? $activeClass : $defaultClass;
}

/**
 * Generate navigation menu items
 */
function getNavigationMenu() {
    return [
        'index' => [
            'title' => 'Home',
            'url' => './index.php',
            'icon' => 'fas fa-home'
        ],
        'about' => [
            'title' => 'About',
            'url' => './about.php',
            'icon' => 'fas fa-info-circle'
        ],
        'program' => [
            'title' => 'Program',
            'url' => './halaman/programkita/programkita.html',
            'icon' => 'fas fa-project-diagram'
        ],
        'galeri' => [
            'title' => 'Galeri',
            'url' => './#galeri',
            'icon' => 'fas fa-images'
        ],
        'contact' => [
            'title' => 'Contact',
            'url' => '#',
            'icon' => 'fas fa-phone',
            'onclick' => 'openWhatsApp()'
        ]
    ];
}
?>
