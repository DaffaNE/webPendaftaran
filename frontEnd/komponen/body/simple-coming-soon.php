<?php
// Simple Coming Soon body content component
?>

<!-- Simple Coming Soon Section -->
<section class="min-h-[80vh] flex items-center justify-center px-4">
  <div class="text-center max-w-lg mx-auto">
    
    <!-- Construction Icon -->
    <div class="mb-8">
      <div class="w-20 h-20 mx-auto bg-yellow-100 rounded-full flex items-center justify-center">
        <i class="fas fa-hard-hat text-3xl text-yellow-600"></i>
      </div>
    </div>

    <!-- Title -->
    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
      🚧 Coming Soon
    </h1>

    <!-- Message -->
    <p class="text-lg text-gray-600 mb-8">
      Halaman ini sedang dalam pengembangan.<br>
      Mohon bersabar, kami akan segera kembali!
    </p>

    <!-- Back Button -->
    <a 
      href="./index.php" 
      class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-300"
    >
      <i class="fas fa-arrow-left"></i>
      Kembali ke Beranda
    </a>

    <!-- Contact Info -->
    <div class="mt-8 text-sm text-gray-500">
      <p>Ada pertanyaan? Hubungi kami:</p>
      <button 
        onclick="openWhatsApp()" 
        class="text-green-600 hover:text-green-700 font-medium"
      >
        <i class="fab fa-whatsapp mr-1"></i>
        WhatsApp
      </button>
    </div>
  </div>
</section>

<!-- WhatsApp Function -->
<script>
  function openWhatsApp() {
    window.open('https://wa.me/<?php echo defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : '62895337811318'; ?>?text=Halo%20saya%20ingin%20mengetahui%20lebih%20lanjut%20tentang%20Teman%20Relawan%20Indonesia.', '_blank');
  }
</script>
