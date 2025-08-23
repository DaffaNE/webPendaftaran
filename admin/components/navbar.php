<?php
// Get admin info
$adminInfo = Session::getAdmin();
?>

<!-- Navigation -->
<nav class="bg-gradient-to-r from-blue-800 to-blue-900 text-white shadow-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Navigation Bar -->
        <div class="flex justify-between items-center py-4">
            <!-- Logo and Brand -->
            <div class="flex items-center space-x-4 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div>
                        <img src="./img/logotriwhite.png" alt="Logo" class="h-8 w-auto">
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="text-lg sm:text-xl font-bold text-white">Admin Dashboard</h1>
                        <p class="text-blue-200 text-xs">Teman Relawan Indonesia</p>
                    </div>
                </div>
            </div>

            <!-- Desktop Navigation Menu -->
            <div class="hidden lg:flex items-center space-x-2 flex-1 justify-center mx-8">
                <a href="./dashboard.php" class="flex items-center px-3 py-2 rounded-lg text-white bg-blue-700 hover:bg-blue-600 transition-all duration-300 transform hover:scale-105 whitespace-nowrap">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>
                

                <!-- Departemen Dropdown -->
                <div class="relative group">
                    <button class="flex items-center px-3 py-2 rounded-lg text-blue-100 hover:text-white hover:bg-blue-700 transition-all duration-300 whitespace-nowrap">
                        <i class="fas fa-building mr-2 text-sm"></i>
                        <span class="font-medium text-sm">Departemen</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <a href="./coming_soon.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200 rounded-t-lg">
                            <i class="fas fa-list mr-3 text-blue-500"></i>Kelola Departemen
                        </a>
                    </div>
                </div>

                <!-- Event Dropdown -->
                <div class="relative group">
                    <button class="flex items-center px-3 py-2 rounded-lg text-blue-100 hover:text-white hover:bg-blue-700 transition-all duration-300 whitespace-nowrap">
                        <i class="fas fa-calendar-alt mr-2 text-sm"></i>
                        <span class="font-medium text-sm">Event</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <a href="./events.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200 rounded-t-lg">
                            <i class="fas fa-list mr-3 text-blue-500"></i>Daftar Event
                        </a>
                        <a href="./coming_soon.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200">
                            <i class="fas fa-images mr-3 text-purple-500"></i>Galeri Event
                        </a>
                    </div>
                </div>

                <!-- Contact Dropdown -->
                <div class="relative group">
                    <button class="flex items-center px-3 py-2 rounded-lg text-blue-100 hover:text-white hover:bg-blue-700 transition-all duration-300 whitespace-nowrap">
                        <i class="fas fa-address-book mr-2 text-sm"></i>
                        <span class="font-medium text-sm">Kontak</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <a href="./contacts.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200 rounded-t-lg">
                            <i class="fas fa-inbox mr-3 text-blue-500"></i>Pesan Masuk
                        </a>
                    </div>
                </div>

                <!-- Admin Dropdown -->
                <div class="relative group">
                    <button class="flex items-center px-3 py-2 rounded-lg text-blue-100 hover:text-white hover:bg-blue-700 transition-all duration-300 whitespace-nowrap">
                        <i class="fas fa-user-shield mr-2 text-sm"></i>
                        <span class="font-medium text-sm">Admin</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <a href="./coming_soon.php" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200 rounded-t-lg">
                            <i class="fas fa-users-cog mr-3 text-blue-500"></i>Kelola Admin
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <div class="lg:hidden flex items-center">
                <button id="mobile-menu-toggle" class="inline-flex items-center justify-center p-2 rounded-md text-blue-200 hover:text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white transition-colors duration-200">
                    <span class="sr-only">Open main menu</span>
                    <!-- Hamburger icon -->
                    <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Close icon (hidden by default) -->
                    <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- User Profile and Logout -->
            <div class="hidden lg:flex items-center space-x-3 flex-shrink-0">
                <button onclick="confirmLogout()" class="flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-sign-out-alt mr-2 text-sm"></i>
                    <span class="font-medium text-sm">Logout</span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="lg:hidden hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 border-t border-blue-700">
                <a href="./dashboard.php" class="flex items-center px-3 py-2 text-white bg-blue-700 rounded-md text-base font-medium">
                    <i class="fas fa-tachometer-alt mr-3 text-sm"></i>Dashboard
                </a>
                
                <!-- Mobile Pendaftar -->
                <div class="space-y-1">
                    <button class="mobile-dropdown-toggle flex items-center justify-between w-full px-3 py-2 text-blue-100 hover:text-white hover:bg-blue-700 rounded-md text-base font-medium transition-colors duration-200 focus:outline-none">
                        <span class="flex items-center">
                            <i class="fas fa-users mr-3 text-sm"></i>Pendaftar
                        </span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="mobile-dropdown-content hidden ml-6 space-y-1">
                        <a href="./dashboard.php" class="flex items-center px-3 py-2 text-blue-200 hover:text-white hover:bg-blue-700 rounded-md text-sm">
                            <i class="fas fa-list mr-3 text-xs"></i>Daftar Pendaftar
                        </a>
                    </div>
                </div>

                <!-- Mobile Departemen -->
                <div class="space-y-1">
                    <button class="mobile-dropdown-toggle flex items-center justify-between w-full px-3 py-2 text-blue-100 hover:text-white hover:bg-blue-700 rounded-md text-base font-medium transition-colors duration-200 focus:outline-none">
                        <span class="flex items-center">
                            <i class="fas fa-building mr-3 text-sm"></i>Departemen
                        </span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="mobile-dropdown-content hidden ml-6 space-y-1">
                        <a href="./coming_soon.php" class="flex items-center px-3 py-2 text-blue-200 hover:text-white hover:bg-blue-700 rounded-md text-sm">
                            <i class="fas fa-list mr-3 text-xs"></i>Kelola Departemen
                        </a>
                    </div>
                </div>

                <!-- Mobile Event -->
                <div class="space-y-1">
                    <button class="mobile-dropdown-toggle flex items-center justify-between w-full px-3 py-2 text-blue-100 hover:text-white hover:bg-blue-700 rounded-md text-base font-medium transition-colors duration-200 focus:outline-none">
                        <span class="flex items-center">
                            <i class="fas fa-calendar-alt mr-3 text-sm"></i>Event
                        </span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="mobile-dropdown-content hidden ml-6 space-y-1">
                        <a href="./events.php" class="flex items-center px-3 py-2 text-blue-200 hover:text-white hover:bg-blue-700 rounded-md text-sm">
                            <i class="fas fa-list mr-3 text-xs"></i>Daftar Event
                        </a>
                        <a href="./coming_soon.php" class="flex items-center px-3 py-2 text-blue-200 hover:text-white hover:bg-blue-700 rounded-md text-sm">
                            <i class="fas fa-images mr-3 text-xs"></i>Galeri Event
                        </a>
                    </div>
                </div>

                <!-- Mobile Contact -->
                <div class="space-y-1">
                    <button class="mobile-dropdown-toggle flex items-center justify-between w-full px-3 py-2 text-blue-100 hover:text-white hover:bg-blue-700 rounded-md text-base font-medium transition-colors duration-200 focus:outline-none">
                        <span class="flex items-center">
                            <i class="fas fa-address-book mr-3 text-sm"></i>Kontak
                        </span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="mobile-dropdown-content hidden ml-6 space-y-1">
                        <a href="./contacts.php" class="flex items-center px-3 py-2 text-blue-200 hover:text-white hover:bg-blue-700 rounded-md text-sm">
                            <i class="fas fa-inbox mr-3 text-xs"></i>Pesan Masuk
                        </a>
                    </div>
                </div>

                <!-- Mobile Admin -->
                <div class="space-y-1">
                    <button class="mobile-dropdown-toggle flex items-center justify-between w-full px-3 py-2 text-blue-100 hover:text-white hover:bg-blue-700 rounded-md text-base font-medium transition-colors duration-200 focus:outline-none">
                        <span class="flex items-center">
                            <i class="fas fa-user-shield mr-3 text-sm"></i>Admin
                        </span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="mobile-dropdown-content hidden ml-6 space-y-1">
                        <a href="./coming_soon.php" class="flex items-center px-3 py-2 text-blue-200 hover:text-white hover:bg-blue-700 rounded-md text-sm">
                            <i class="fas fa-users-cog mr-3 text-xs"></i>Kelola Admin
                        </a>
                    </div>
                </div>

                <!-- Mobile User Profile -->
                <div class="border-t border-blue-700 pt-4 mt-4">
                    <div class="flex items-center px-3 py-2 bg-blue-700 rounded-md mb-3">
                        <div class="bg-blue-500 p-2 rounded-full mr-3 flex-shrink-0">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-white font-medium text-sm truncate"><?php echo htmlspecialchars($adminInfo['admin_name'] ?? 'Admin'); ?></p>
                            <p class="text-blue-200 text-xs">Administrator</p>
                        </div>
                    </div>
                    <button onclick="confirmLogout()" class="flex items-center w-full px-3 py-2 bg-red-600 hover:bg-red-700 rounded-md transition-colors duration-200 text-base font-medium">
                        <i class="fas fa-sign-out-alt mr-3 text-sm"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const dropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');
    
    // Get hamburger and close icons
    const hamburgerIcon = mobileMenuToggle.querySelector('svg:first-of-type');
    const closeIcon = mobileMenuToggle.querySelector('svg:last-of-type');

    // Toggle mobile menu
    mobileMenuToggle.addEventListener('click', function() {
        const isHidden = mobileMenu.classList.contains('hidden');
        
        if (isHidden) {
            // Show menu
            mobileMenu.classList.remove('hidden');
            hamburgerIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        } else {
            // Hide menu
            mobileMenu.classList.add('hidden');
            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            
            // Close all open dropdowns
            dropdownToggles.forEach(toggle => {
                const content = toggle.nextElementSibling;
                const icon = toggle.querySelector('i:last-child');
                if (content && !content.classList.contains('hidden')) {
                    content.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                }
            });
        }
    });

    // Handle mobile dropdown toggles
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const icon = this.querySelector('i:last-child');
            
            if (content && icon) {
                content.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            }
        });
    });

    // Close mobile menu when window is resized to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            mobileMenu.classList.add('hidden');
            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            
            // Close all open dropdowns
            dropdownToggles.forEach(toggle => {
                const content = toggle.nextElementSibling;
                const icon = toggle.querySelector('i:last-child');
                if (content && !content.classList.contains('hidden')) {
                    content.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                }
            });
        }
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInsideNav = mobileMenuToggle.contains(event.target) || mobileMenu.contains(event.target);
        
        if (!isClickInsideNav && !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.add('hidden');
            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            
            // Close all open dropdowns
            dropdownToggles.forEach(toggle => {
                const content = toggle.nextElementSibling;
                const icon = toggle.querySelector('i:last-child');
                if (content && !content.classList.contains('hidden')) {
                    content.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                }
            });
        }
    });
});

function confirmLogout() {
    document.getElementById('logout-modal').classList.remove('hidden');
}

function closeLogoutModal() {
    document.getElementById('logout-modal').classList.add('hidden');
}

function performLogout() {
    window.location.href = './loginAdmin.php?logout=1';
}
</script>