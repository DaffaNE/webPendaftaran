<?php
// Coming Soon body content component
?>

<!-- Coming Soon Section -->
<section class="min-h-[70vh] flex items-center justify-center px-4 py-16">
  <div class="text-center max-w-2xl mx-auto">
    
    <!-- Icon -->
    <div class="mb-8">
      <div class="w-24 h-24 mx-auto bg-blue-100 rounded-full flex items-center justify-center">
        <i class="fas fa-tools text-4xl text-blue-600"></i>
      </div>
    </div>

    <!-- Title -->
    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
      Coming Soon
    </h1>

    <!-- Subtitle -->
    <p class="text-xl text-gray-600 mb-8">
      Halaman ini sedang dalam tahap pengembangan
    </p>

    <!-- Description -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
      <p class="text-gray-700 leading-relaxed mb-6">
        Kami sedang bekerja keras untuk menghadirkan konten terbaik untuk Anda. 
        Halaman ini akan segera tersedia dengan fitur-fitur menarik yang dapat membantu 
        Anda dalam berinteraksi dengan komunitas Teman Relawan Indonesia.
      </p>
      
      <div class="grid md:grid-cols-3 gap-6 text-center">
        <div class="p-4">
          <div class="w-12 h-12 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-3">
            <i class="fas fa-users text-blue-600"></i>
          </div>
          <h3 class="font-semibold text-gray-800 mb-2">Anggota</h3>
          <p class="text-sm text-gray-600">Daftar anggota dari berbagai daerah</p>
        </div>
        
        <div class="p-4">
          <div class="w-12 h-12 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-3">
            <i class="fas fa-images text-green-600"></i>
          </div>
          <h3 class="font-semibold text-gray-800 mb-2">Galeri</h3>
          <p class="text-sm text-gray-600">Dokumentasi kegiatan dan program</p>
        </div>
        
        <div class="p-4">
          <div class="w-12 h-12 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-3">
            <i class="fas fa-project-diagram text-purple-600"></i>
          </div>
          <h3 class="font-semibold text-gray-800 mb-2">Program</h3>
          <p class="text-sm text-gray-600">Program unggulan dan kegiatan rutin</p>
        </div>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="space-y-4">
      <p class="text-gray-600">
        Tetap terhubung dengan kami melalui:
      </p>
      
      <div class="flex justify-center gap-4">
        <button 
          onclick="openWhatsApp()" 
          class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-300 flex items-center gap-2"
        >
          <i class="fab fa-whatsapp"></i>
          WhatsApp
        </button>
        
        <a 
          href="./index.php" 
          class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-300 flex items-center gap-2"
        >
          <i class="fas fa-home"></i>
          Kembali ke Beranda
        </a>
      </div>
    </div>

    <!-- Progress Indicator -->
    <div class="mt-12 bg-gray-200 rounded-full h-2 max-w-md mx-auto">
      <div class="bg-gradient-to-r from-blue-500 to-green-500 h-2 rounded-full animate-pulse" style="width: 65%"></div>
    </div>
    <p class="text-sm text-gray-500 mt-2">Progress pengembangan: 65%</p>
  </div>
</section>

<!-- WhatsApp Function -->
<script>
  function openWhatsApp() {
    window.open('https://wa.me/<?php echo defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : '62895337811318'; ?>?text=Halo%20saya%20ingin%20mengetahui%20lebih%20lanjut%20tentang%20Teman%20Relawan%20Indonesia.', '_blank');
  }
</script>
