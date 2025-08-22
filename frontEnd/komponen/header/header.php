<?php
// Header component for Teman Relawan Indonesia
// Include config if not already included
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../config.php';
}
?>
<!-- Add Google Fonts for Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<header class="bg-white shadow-md py-4 relative z-50" style="font-family: 'Poppins', sans-serif;">
  <div class="max-w-screen-xl mx-auto px-6">
    <div class="flex items-center justify-between">
      
      <!-- Logo -->
      <div class="flex items-center gap-4 md:gap-6">
        <a href="./index.php">
          <img src="./assets/image/logo/logotri.PNG" alt="Logo TRI" class="h-10 w-auto" />
        </a>
        <a href="#">
          <img src="./assets/image/logo/logobantuteman.png" alt="Logo Bantu Teman" class="h-10 w-auto" />
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <button id="mobileMenuButton" class="md:hidden flex items-center p-2 text-gray-700 hover:text-blue-600 focus:outline-none">
        <svg id="hamburgerIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center gap-6 text-sm md:text-base">
        <!-- Home -->
        <a href="./index.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Home</a>

        <!-- Anggota: Dropdown -->
        <div class="relative group">
          <a href="#" class="text-gray-700 hover:text-blue-600 flex items-center py-2 transition duration-300">
            Anggota
            <i class="fas fa-chevron-down text-xs ml-1 transition-transform duration-200 group-hover:rotate-180"></i>
          </a>
          <!-- Dropdown -->
          <div class="absolute left-0 top-full pt-2 hidden group-hover:block z-50">
            <div class="bg-white shadow-lg rounded-md w-48 border border-gray-200">
              <a href="./bandung.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>Bandung
              </a>
              <a href="./jakarta.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-map-marker-alt mr-2 text-green-500"></i>Jakarta
              </a>
              <a href="./palembang.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>Palembang
              </a>
            </div>
          </div>
        </div>

        <!-- Galeri: Dropdown -->
        <div class="relative group">
          <a href="./gallery.php" class="text-gray-700 hover:text-blue-600 flex items-center py-2 transition duration-300">
            Galeri
          </a>
        </div>

        <!-- Program: Dropdown -->
        <div class="relative group">
          <a href="./simple-coming-soon.php" class="text-gray-700 hover:text-blue-600 flex items-center py-2 transition duration-300">
            Program
            <i class="fas fa-chevron-down text-xs ml-1 transition-transform duration-200 group-hover:rotate-180"></i>
          </a>
          <!-- Dropdown -->
          <div class="absolute left-0 top-full pt-2 hidden group-hover:block z-50">
            <div class="bg-white shadow-lg rounded-md w-48 border border-gray-200">
              <a href="./simple-coming-soon.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-graduation-cap mr-2 text-blue-500"></i>Program Edukasi
              </a>
              <a href="./simple-coming-soon.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-heart mr-2 text-red-500"></i>Program Sosial
              </a>
              <a href="./simple-coming-soon.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-hands-helping mr-2 text-green-500"></i>Program Volunteer
              </a>
            </div>
          </div>
        </div>

        <!-- Contact -->
        <a href="./contact.php" 
           class="border-2 border-green-600 text-green-600 hover:bg-green-600 hover:text-white px-6 py-2.5 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center gap-2 font-semibold">
          <i class="fas fa-envelope text-sm"></i>
          Contact
        </a>

        <!-- Daftar -->
        <a href="./halaman/formrekrutmen/formpendaftaran.php#daftarrelawan" 
           class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-2.5 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center gap-2 font-semibold">
          <i class="fas fa-user-plus text-sm"></i>
          Daftar
        </a>
      </nav>
    </div>

    <!-- Mobile Navigation Menu -->
    <div id="mobileMenu" class="md:hidden hidden absolute top-full left-0 right-0 bg-white shadow-lg border-t border-gray-200 z-40">
      <div class="px-6 py-4 space-y-4">
        
        <!-- Home -->
        <a href="./index.php" class="block text-gray-700 hover:text-blue-600 transition duration-300 py-2">Home</a>

        <!-- Anggota: Mobile Dropdown -->
        <div class="relative">
          <button class="mobile-dropdown-toggle flex items-center justify-between w-full text-gray-700 hover:text-blue-600 transition duration-300 py-2">
            Anggota
            <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
          </button>
          <div class="mobile-dropdown-content hidden pl-4 pt-2 space-y-2">
            <a href="./bandung.php" class="block text-sm text-gray-600 hover:text-blue-600 transition duration-300 py-1">
              <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>Bandung
            </a>
            <a href="./jakarta.php" class="block text-sm text-gray-600 hover:text-blue-600 transition duration-300 py-1">
              <i class="fas fa-map-marker-alt mr-2 text-green-500"></i>Jakarta
            </a>
            <a href="./palembang.php" class="block text-sm text-gray-600 hover:text-blue-600 transition duration-300 py-1">
              <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>Palembang
            </a>
          </div>
        </div>

        <!-- Galeri -->
        <a href="./gallery.php" class="block text-gray-700 hover:text-blue-600 transition duration-300 py-2">Galeri</a>

        <!-- Program: Mobile Dropdown -->
        <div class="relative">
          <button class="mobile-dropdown-toggle flex items-center justify-between w-full text-gray-700 hover:text-blue-600 transition duration-300 py-2">
            Program
            <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
          </button>
          <div class="mobile-dropdown-content hidden pl-4 pt-2 space-y-2">
            <a href="./simple-coming-soon.php" class="block text-sm text-gray-600 hover:text-blue-600 transition duration-300 py-1">
              <i class="fas fa-graduation-cap mr-2 text-blue-500"></i>Program Edukasi
            </a>
            <a href="./simple-coming-soon.php" class="block text-sm text-gray-600 hover:text-blue-600 transition duration-300 py-1">
              <i class="fas fa-heart mr-2 text-red-500"></i>Program Sosial
            </a>
            <a href="./simple-coming-soon.php" class="block text-sm text-gray-600 hover:text-blue-600 transition duration-300 py-1">
              <i class="fas fa-hands-helping mr-2 text-green-500"></i>Program Volunteer
            </a>
          </div>
        </div>

        <!-- Contact -->
        <a href="./contact.php" 
           class="block border-2 border-green-600 text-green-600 hover:bg-green-600 hover:text-white px-6 py-2.5 rounded-lg transition-all duration-300 text-center font-semibold">
          <i class="fas fa-envelope text-sm mr-2"></i>
          Contact
        </a>

        <!-- Daftar -->
        <a href="./halaman/formrekrutmen/formpendaftaran.php#daftarrelawan" 
           class="block bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-2.5 rounded-lg transition-all duration-300 text-center font-semibold mt-4">
          <i class="fas fa-user-plus text-sm mr-2"></i>
          Daftar
        </a>
      </div>
    </div>
  </div>

  <!-- Mobile Navigation JavaScript -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const mobileMenuButton = document.getElementById('mobileMenuButton');
      const mobileMenu = document.getElementById('mobileMenu');
      const hamburgerIcon = document.getElementById('hamburgerIcon');
      const closeIcon = document.getElementById('closeIcon');
      const dropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');

      // Toggle mobile menu
      mobileMenuButton.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
        hamburgerIcon.classList.toggle('hidden');
        closeIcon.classList.toggle('hidden');
      });

      // Handle mobile dropdown toggles
      dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
          const content = this.nextElementSibling;
          const icon = this.querySelector('i');
          
          content.classList.toggle('hidden');
          icon.classList.toggle('rotate-180');
        });
      });

      // Close mobile menu when clicking outside
      document.addEventListener('click', function(event) {
        if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
          mobileMenu.classList.add('hidden');
          hamburgerIcon.classList.remove('hidden');
          closeIcon.classList.add('hidden');
        }
      });

      // Close mobile menu on window resize to desktop
      window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
          mobileMenu.classList.add('hidden');
          hamburgerIcon.classList.remove('hidden');
          closeIcon.classList.add('hidden');
        }
      });
    });
  </script>
</header>
