<?php
// Footer component for Teman Relawan Indonesia
// Include config if not already included
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../config.php';
}
?>
<footer class="relative bg-slate-900 text-white mt-20 overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute inset-0 opacity-10">
    <div class="absolute inset-0 bg-blue-500/20"></div>
    <div class="absolute top-0 left-0 w-full h-full" style="background-image: radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 30px 30px;"></div>
  </div>
  
  <div class="relative max-w-7xl mx-auto px-6 py-16">

    <!-- Top Section: Logo and Mission Statement -->
    <div class="text-center mb-16">
      <div class="flex justify-center mb-6">
        <div class="relative group">
          <img src="./assets/image/logo/logotriwhite.png" alt="Logo Teman Relawan Indonesia"
               class="h-24 md:h-28 lg:h-32 object-contain drop-shadow-2xl transition-all duration-500 group-hover:scale-110" />
          <div class="absolute inset-0 bg-blue-500/20 rounded-full blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>
      </div>
      <h2 class="text-2xl md:text-3xl font-bold mb-4 text-blue-400">
        Teman Relawan Indonesia
      </h2>
      <p class="text-gray-300 max-w-2xl mx-auto text-lg leading-relaxed">
        Bersama membangun Indonesia yang lebih baik melalui aksi nyata dan kepedulian sosial
      </p>
      <div class="flex justify-center mt-6">
        <div class="w-24 h-1 bg-blue-500 rounded-full"></div>
      </div>
    </div>

    <!-- Navigation Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-16">

      <!-- Program -->
      <div class="space-y-4">
        <h3 class="text-xl font-bold text-white mb-6 relative">
          <span class="text-blue-400">Program Kami</span>
          <div class="absolute bottom-0 left-0 w-12 h-0.5 bg-blue-500"></div>
        </h3>
        <ul class="space-y-3">
          <li><a href="./halaman/programkita/programkita.html" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Daftar Program</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Arsip Kegiatan</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Program Unggulan</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Laporan Kegiatan</span>
          </a></li>
        </ul>
      </div>

      <!-- Tentang Kami -->
      <div class="space-y-4">
        <h3 class="text-xl font-bold text-white mb-6 relative">
          <span class="text-blue-400">Tentang Kami</span>
          <div class="absolute bottom-0 left-0 w-12 h-0.5 bg-blue-500"></div>
        </h3>
        <ul class="space-y-3">
          <li><a href="./#tentang" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Sejarah</span>
          </a></li>
          <li><a href="./#tentang" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Visi & Misi</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Tim Kami</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Struktur Organisasi</span>
          </a></li>
        </ul>
      </div>

      <!-- Layanan -->
      <div class="space-y-4">
        <h3 class="text-xl font-bold text-white mb-6 relative">
          <span class="text-blue-400">Layanan</span>
          <div class="absolute bottom-0 left-0 w-12 h-0.5 bg-blue-500"></div>
        </h3>
        <ul class="space-y-3">
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Konsultasi Sosial</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Pelatihan Volunteer</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Kemitraan</span>
          </a></li>
          <li><a href="#" class="group flex items-center text-gray-300 hover:text-white transition-all duration-300">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3 group-hover:bg-blue-400 transition-colors duration-300"></div>
            <span class="group-hover:translate-x-1 transition-transform duration-300">Donasi</span>
          </a></li>
        </ul>
      </div>

      <!-- Hubungi Kami -->
      <div class="space-y-4">
        <h3 class="text-xl font-bold text-white mb-6 relative">
          <span class="text-blue-400">Hubungi Kami</span>
          <div class="absolute bottom-0 left-0 w-12 h-0.5 bg-blue-500"></div>
        </h3>
        
        <!-- Contact Info -->
        <div class="space-y-4 mb-6">
          <div class="flex items-center text-gray-300 group">
            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
              <i class="fas fa-phone-alt text-white text-sm"></i>
            </div>
            <div>
              <p class="text-sm text-gray-400">Telepon</p>
              <p class="font-medium">+62 895-3378-11318</p>
            </div>
          </div>
          
          <div class="flex items-center text-gray-300 group">
            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
              <i class="fas fa-envelope text-white text-sm"></i>
            </div>
            <div>
              <p class="text-sm text-gray-400">Email</p>
              <p class="font-medium">info@temanrelawan.org</p>
            </div>
          </div>
          
          <div class="flex items-center text-gray-300 group">
            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
              <i class="fas fa-map-marker-alt text-white text-sm"></i>
            </div>
            <div>
              <p class="text-sm text-gray-400">Alamat</p>
              <p class="font-medium">Jakarta, Indonesia</p>
            </div>
          </div>
        </div>

        <!-- Social Media -->
        <div class="space-y-3">
          <p class="text-sm font-medium text-gray-300">Ikuti Kami</p>
          <div class="flex gap-3">
            <a href="#" class="group relative w-11 h-11 bg-pink-600 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:rotate-6">
              <i class="fab fa-instagram text-white text-lg"></i>
              <div class="absolute inset-0 bg-pink-600 rounded-xl opacity-0 group-hover:opacity-20 blur-lg transition-opacity duration-300"></div>
            </a>
            <a href="#" class="group relative w-11 h-11 bg-blue-700 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:rotate-6">
              <i class="fab fa-linkedin-in text-white text-lg"></i>
              <div class="absolute inset-0 bg-blue-700 rounded-xl opacity-0 group-hover:opacity-20 blur-lg transition-opacity duration-300"></div>
            </a>
            <a href="#" class="group relative w-11 h-11 bg-red-600 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:rotate-6">
              <i class="fab fa-youtube text-white text-lg"></i>
              <div class="absolute inset-0 bg-red-600 rounded-xl opacity-0 group-hover:opacity-20 blur-lg transition-opacity duration-300"></div>
            </a>
            <a href="#" class="group relative w-11 h-11 bg-green-600 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:rotate-6">
              <i class="fab fa-whatsapp text-white text-lg"></i>
              <div class="absolute inset-0 bg-green-600 rounded-xl opacity-0 group-hover:opacity-20 blur-lg transition-opacity duration-300"></div>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Newsletter Section -->
    <div class="bg-blue-800/30 rounded-2xl p-8 mb-12 border border-blue-500/20 backdrop-blur-sm">
      <div class="text-center md:text-left md:flex md:items-center md:justify-between">
        <div class="mb-6 md:mb-0">
          <h3 class="text-2xl font-bold text-white mb-2">Bergabung dengan Newsletter Kami</h3>
          <p class="text-gray-300">Dapatkan update terbaru tentang program dan kegiatan kami</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 md:ml-8">
          <input type="email" placeholder="Masukkan email Anda" 
                 class="px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm min-w-[250px]" disabled>
          <button class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-transparent">
            Berlangganan
          </button>
        </div>
      </div>
    </div>

    <!-- Bottom Section -->
    <div class="border-t border-white/10 pt-8">
      <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
        
        <!-- Copyright -->
        <div class="text-center lg:text-left">
          <p class="text-gray-300 text-sm mb-2">
            © <?php echo date('Y'); ?> <span class="font-semibold text-white">Teman Relawan Indonesia</span>. All rights reserved.
          </p>
          <p class="text-gray-400 text-xs">
            Dibuat dengan <span class="text-red-400">❤</span> untuk Indonesia yang lebih baik
          </p>
        </div>

        <!-- Links -->
        <div class="flex flex-wrap justify-center gap-6 text-sm">
          <a href="#" class="text-gray-300 hover:text-white transition-colors duration-300 hover:underline">Kebijakan Privasi</a>
          <a href="#" class="text-gray-300 hover:text-white transition-colors duration-300 hover:underline">Syarat & Ketentuan</a>
          <a href="#" class="text-gray-300 hover:text-white transition-colors duration-300 hover:underline">Peta Situs</a>
          <a href="#" class="text-gray-300 hover:text-white transition-colors duration-300 hover:underline">FAQ</a>
          <a href="#" class="text-gray-300 hover:text-white transition-colors duration-300 hover:underline">Karir</a>
        </div>

        <!-- Back to Top -->
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                class="group flex items-center gap-2 px-4 py-2 bg-blue-500/20 border border-blue-500/30 rounded-lg text-gray-300 hover:text-white hover:bg-blue-500/30 transition-all duration-300">
          <span class="text-sm">Kembali ke Atas</span>
          <i class="fas fa-arrow-up text-xs group-hover:-translate-y-1 transition-transform duration-300"></i>
        </button>
      </div>
    </div>
  </div>
</footer>
