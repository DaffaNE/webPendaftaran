<?php
// Body content for Teman Relawan Indonesia homepage
$events = [];
$dbError = false;
$debugInfo = [];

// Try to load events from database using the main project's config
try {
    // Get the main project root (go up from frontEnd/komponen/body to project root)
    $projectRoot = dirname(dirname(dirname(__DIR__)));
    
    // Include the main project's database configuration
    $mainConfigPath = $projectRoot . '/config/config.php';
    $dbPath = $projectRoot . '/classes/Database.php';
    $eventPath = $projectRoot . '/classes/Event.php';
    
    if (file_exists($mainConfigPath) && file_exists($dbPath) && file_exists($eventPath)) {
        // Include main config only if database constants are not defined
        if (!defined('DB_HOST')) {
            @require_once $mainConfigPath;
        }
        require_once $dbPath;
        require_once $eventPath;
        
        // Try to get events with timeout protection
        set_time_limit(10);
        
        $eventModel = new Event();
        $publishedEvents = $eventModel->getAll(1, 4, '', 'published');
        
        if (isset($publishedEvents['data']) && is_array($publishedEvents['data'])) {
            $events = $publishedEvents['data'];
        }
        
        set_time_limit(0);
        
    } else {
        $dbError = true;
        $debugInfo['error'] = 'Database files not found';
    }
    
} catch (Exception $e) {
    $dbError = true;
    $debugInfo['error'] = $e->getMessage();
    error_log("Event loading error: " . $e->getMessage());
}
?>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Hero Section -->
<section
  id="beranda" class="relative bg-cover bg-center bg-no-repeat text-white min-h-[60vh] flex items-center justify-center px-4 sm:px-2 text-center overflow-hidden"
  style="background-image: url('assets/image/example.png');"
>
  <!-- Enhanced overlay with darker gradient -->
  <div class="absolute inset-0 bg-gradient-to-br from-black/85 via-blue-900/80 to-black/90"></div>
  
  <!-- Animated background elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-20 left-10 w-20 h-20 bg-blue-500/10 rounded-full animate-pulse"></div>
    <div class="absolute bottom-32 right-16 w-16 h-16 bg-white/5 rounded-full animate-bounce" style="animation-delay: 1s;"></div>
    <div class="absolute top-1/2 left-1/4 w-12 h-12 bg-blue-400/15 rounded-full animate-ping" style="animation-delay: 2s;"></div>
  </div>
  
  <div class="relative z-10 text-center max-w-3xl animate-fade-in">
    <!-- Main title with enhanced styling -->
    <h1 class="text-4xl md:text-6xl font-bold mb-6 tracking-wide leading-tight" style="font-family: 'Montserrat', sans-serif; background: linear-gradient(135deg, #ffffff 0%, #e3f2fd 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
      TEMAN RELAWAN<br>
      <span class="text-blue-300 font-extrabold">INDONESIA</span>
    </h1>
    
    <!-- Subtitle with improved typography -->
    <p class="text-lg md:text-2xl mb-8 opacity-90 font-medium leading-relaxed" style="font-family: 'Poppins', sans-serif; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">
      Mengabdi dengan hati membangun negeri
    </p>
    
    <!-- Call-to-action buttons with enhanced styling -->
    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
      <button
        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-8 py-4 rounded-xl shadow-xl transition-all duration-300 transform hover:scale-105 hover:shadow-2xl font-semibold text-lg border-2 border-transparent hover:border-blue-300 backdrop-blur-sm"
        style="font-family: 'Poppins', sans-serif;"
        onclick="window.location.href='./halaman/formrekrutmen/formpendaftaran.php'"
      >
        <i class="fas fa-heart mr-2"></i>
        Daftar Jadi Relawan
      </button>
      <button
        id="about-btn"
        class="border-2 border-white/80 text-white hover:bg-white hover:text-gray-800 px-8 py-4 rounded-xl shadow-xl transition-all duration-300 transform hover:scale-105 font-semibold text-lg backdrop-blur-sm hover:backdrop-blur-md"
        style="font-family: 'Poppins', sans-serif;"
        onclick="scrollToAbout()"
      >
        <i class="fas fa-users mr-2"></i>
        Tentang Kami
      </button>
    </div>
  </div>
</section>

<!-- CSS Animations -->
<style>
  @keyframes fade-in {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .animate-fade-in {
    animation: fade-in 1.2s ease-out;
  }
  
  /* Floating animation for background elements */
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
  }
  
  .animate-float {
    animation: float 3s ease-in-out infinite;
  }
</style>

<script>
function scrollToAbout() {
  // Scroll to about section
  document.getElementById('tentang').scrollIntoView({ 
    behavior: 'smooth' 
  });
}
</script>

<!-- About Section -->
<section id="tentang" class="py-16 px-6 bg-gradient-to-br from-gray-50 to-blue-50 relative overflow-hidden">
  <!-- Background decorative elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-10 right-10 w-32 h-32 bg-blue-100/30 rounded-full blur-xl"></div>
    <div class="absolute bottom-20 left-10 w-24 h-24 bg-blue-200/20 rounded-full blur-lg"></div>
    <div class="absolute top-1/2 right-1/4 w-16 h-16 bg-blue-300/15 rounded-full blur-md"></div>
  </div>
  
  <div class="max-w-7xl mx-auto relative z-10">
    <!-- Gambar dan Judul -->
    <div class="grid md:grid-cols-2 gap-12 items-center mb-12">
      <!-- Gambar -->
      <div class="relative group">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-blue-800/20 rounded-xl transform rotate-3 group-hover:rotate-6 transition-transform duration-300"></div>
        <img src="assets/image/Tentangkami.jpeg" alt="Tentang Kami" class="relative w-full rounded-xl shadow-2xl transform group-hover:scale-105 transition-all duration-300 border-4 border-white" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
      </div>

      <!-- Judul -->
      <div class="relative">
        <h2 class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-800 to-blue-600 mb-2 leading-tight" style="font-family: 'Montserrat', sans-serif;">
          Tentang Teman Relawan Indonesia
        </h2>
        <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full mb-6"></div>
      </div>
    </div>
    
    <!-- Teks Deskripsi - Full Width -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white/60 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-white/20">
        <p class="text-gray-700 text-xl leading-relaxed" style="font-family: 'Poppins', sans-serif;">
          <span class="text-blue-600 font-semibold">Teman Relawan Indonesia</span> adalah sebuah komunitas yang bergerak dibidang sosial dan berpusat di wilayah bandung. Komunitas ini didirikan pada tanggal <span class="font-semibold text-blue-700">1 Maret 2022</span> dengan tujuan agar pemuda indonesia memiliki jiwa sosial yang aktif, kreatif dan konstruktif untuk membangun indonesia lebih baik.
        </p>
      </div>
      
      <div class="bg-gradient-to-r from-blue-50 to-white rounded-2xl p-8 shadow-lg border-l-4 border-blue-600">
        <p class="text-gray-700 text-xl leading-relaxed" style="font-family: 'Poppins', sans-serif;">
          Fungsi adanya teman relawan sebagai <span class="text-blue-600 font-semibold">wadah pemuda</span> yang memiliki tujuan sama dengan visi misi teman relawan indonesia serta menjadi wadah pembinaan & pelatihan untuk mengembangkan potensi anggotanya, selain dari pada itu berperan aktif dalam menjaga dan memelihara lingkungan masyarakat untuk lebih produktif dan mandiri.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Section Program -->
<section id="program" class="py-16 px-6 bg-gradient-to-br from-white via-blue-50/30 to-gray-100 relative overflow-hidden">
  <!-- Background decorative elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-16 right-16 w-40 h-40 bg-blue-100/20 rounded-full blur-2xl"></div>
    <div class="absolute bottom-20 left-20 w-32 h-32 bg-blue-200/15 rounded-full blur-xl"></div>
    <div class="absolute top-1/2 right-1/3 w-24 h-24 bg-blue-300/10 rounded-full blur-lg"></div>
    <div class="absolute top-20 left-1/4 w-16 h-16 bg-blue-400/10 rounded-full blur-md"></div>
  </div>
  
  <div class="max-w-screen-xl mx-auto relative z-10">
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-800 to-blue-600 mb-4 leading-tight" style="font-family: 'Montserrat', sans-serif;">
        Program Kami
      </h2>
      <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full mx-auto mb-4"></div>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
        Bergabunglah dengan berbagai program sosial yang berdampak positif untuk masyarakat
      </p>
    </div>

    <?php if (!empty($events) && !$dbError): ?>
      <!-- Events Available - Show Swiper -->
      <div class="relative">
        <!-- Enhanced Navigation Buttons -->
        <div class="swiper-button-prev absolute left-0 top-1/2 -translate-y-1/2 -translate-x-12 z-10 hidden md:flex items-center justify-center w-12 h-12 bg-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-blue-600 hover:bg-blue-50">
          <i class="fas fa-chevron-left text-lg"></i>
        </div>
        <div class="swiper-button-next absolute right-0 top-1/2 -translate-y-1/2 translate-x-12 z-10 hidden md:flex items-center justify-center w-12 h-12 bg-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-blue-600 hover:bg-blue-50">
          <i class="fas fa-chevron-right text-lg"></i>
        </div>
        
        <!-- Swiper Container -->
        <div class="swiper programSwiper">
          <div id="program-list" class="swiper-wrapper">
            <?php foreach ($events as $event): ?>
              <!-- Dynamic Event Card -->
              <div class="swiper-slide">
                <div class="group relative">
                  <!-- Background gradient effect -->
                  <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-blue-800/10 rounded-2xl transform rotate-1 group-hover:rotate-2 transition-transform duration-300"></div>
                  <div class="relative bg-white rounded-2xl shadow-xl overflow-hidden h-96 flex flex-col transform group-hover:scale-105 transition-all duration-300 border border-blue-100">
                    <!-- Enhanced image with overlay -->
                    <div class="relative overflow-hidden">
                      <?php if (!empty($event['image_path'])): ?>
                        <img src="/webPendaftaran/admin/uploads/imgEvent/<?php echo htmlspecialchars($event['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($event['title']); ?>" 
                             class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300" />
                      <?php else: ?>
                        <img src="assets/image/example.png" alt="<?php echo htmlspecialchars($event['title']); ?>" 
                             class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300" />
                      <?php endif; ?>
                      <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                      <div class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlspecialchars($event['location'] ?? 'Bandung'); ?>
                      </div>
                    </div>
                    
                    <div class="p-6 flex flex-col flex-1">
                      <h3 class="text-xl font-bold mb-3 text-gray-800 group-hover:text-blue-600 transition-colors duration-300" style="font-family: 'Montserrat', sans-serif;">
                        <?php echo htmlspecialchars($event['title']); ?>
                      </h3>
                      <p class="text-gray-600 mb-4 flex-1 leading-relaxed" style="font-family: 'Poppins', sans-serif;">
                        <?php echo htmlspecialchars(substr($event['description'] ?? 'Deskripsi event tidak tersedia.', 0, 50)) . '...'; ?>
                      </p>
                      <div class="flex items-center justify-between mb-4">
                        <div class="text-sm text-gray-500">
                          <i class="fas fa-calendar mr-1"></i>
                          <?php echo date('d M Y', strtotime($event['start_date'])); ?>
                        </div>
                        <div class="text-sm text-gray-500">
                          <i class="fas fa-clock mr-1"></i>
                          <?php echo date('H:i', strtotime($event['start_date'])); ?>
                        </div>
                      </div>
                      <a href="halaman/formrekrutmen/formpendaftaran.php?event_uuid=<?php echo urlencode($event['uuid']); ?>"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl" style="font-family: 'Poppins', sans-serif;">
                        <i class="fas fa-user-plus"></i>
                        Daftar Sekarang
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- Enhanced Pagination -->
          <div class="swiper-pagination mt-12 !relative flex justify-center gap-2"></div>
        </div>
      </div>
    <?php else: ?>
      <!-- No Events Available or Error - Show Message -->
      <div class="text-center py-16">
        <div class="max-w-md mx-auto">
          <div class="mb-6">
            <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
          </div>
          <h3 class="text-2xl font-bold text-gray-600 mb-4" style="font-family: 'Montserrat', sans-serif;">
            Belum Ada Event Tersedia
          </h3>
          <p class="text-gray-500 text-lg leading-relaxed mb-6" style="font-family: 'Poppins', sans-serif;">
            Saat ini belum ada event yang tersedia. Silakan kembali lagi nanti untuk melihat program-program terbaru kami.
          </p>
          
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="halaman/formrekrutmen/formpendaftaran.php" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl" 
               style="font-family: 'Poppins', sans-serif;">
              <i class="fas fa-user-plus"></i>
              Daftar Jadi Relawan
            </a>
            <a href="https://www.instagram.com/temanrelawanid/" 
               class="inline-flex items-center gap-2 border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105" 
               style="font-family: 'Poppins', sans-serif;">
              <i class="fab fa-instagram"></i>
              Ikuti Instagram Kami
            </a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Section Dokumentasi Kegiatan -->
<section class="py-16 px-6 bg-gradient-to-br from-gray-50 to-blue-50 relative overflow-hidden" id="galeri">
  <!-- Background decorative elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-20 left-20 w-28 h-28 bg-blue-100/20 rounded-full blur-xl"></div>
    <div class="absolute bottom-32 right-20 w-24 h-24 bg-blue-200/15 rounded-full blur-lg"></div>
    <div class="absolute top-1/2 left-1/3 w-16 h-16 bg-blue-300/10 rounded-full blur-md"></div>
  </div>
  
  <div class="max-w-screen-xl mx-auto relative z-10">
    <!-- Enhanced Header -->
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-800 to-blue-600 mb-4 leading-tight" style="font-family: 'Montserrat', sans-serif;">
        Dokumentasi Kegiatan
      </h2>
      <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full mx-auto mb-4"></div>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
        Lihat momen-momen berharga dari kegiatan sosial dan program volunteer kami
      </p>
    </div>
    
    <!-- Instagram Grid with Enhanced Styling -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      
      <!-- Instagram Post 1 -->
      <div class="relative group">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-blue-800/10 rounded-2xl transform rotate-1 group-hover:rotate-2 transition-transform duration-300"></div>
        <div class="relative bg-white rounded-2xl shadow-xl overflow-hidden border-4 border-white transform group-hover:scale-105 transition-all duration-300">
          <blockquote class="instagram-media !m-0 !w-full !min-w-0 !max-w-none" data-instgrm-permalink="https://www.instagram.com/p/DMu2n6fR45j/?utm_source=ig_web_copy_link&igsh=MTJub2JzcDk0dHZiMg" data-instgrm-version="14" style="margin: 0 !important; width: 100% !important; min-width: auto !important; max-width: none !important;"></blockquote>
        </div>
      </div>
      
      <!-- Instagram Post 2 -->
      <div class="relative group">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-blue-800/10 rounded-2xl transform -rotate-1 group-hover:-rotate-2 transition-transform duration-300"></div>
        <div class="relative bg-white rounded-2xl shadow-xl overflow-hidden border-4 border-white transform group-hover:scale-105 transition-all duration-300">
          <blockquote class="instagram-media !m-0 !w-full !min-w-0 !max-w-none" data-instgrm-permalink="https://www.instagram.com/p/DLoVaCZRiXt/?utm_source=ig_web_copy_link&igsh=OHk1bjN1Ym1seDE1" data-instgrm-version="14" style="margin: 0 !important; width: 100% !important; min-width: auto !important; max-width: none !important;"></blockquote>
        </div>
      </div>
      
      <!-- Instagram Post 3 -->
      <div class="relative group">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-blue-800/10 rounded-2xl transform rotate-1 group-hover:rotate-2 transition-transform duration-300"></div>
        <div class="relative bg-white rounded-2xl shadow-xl overflow-hidden border-4 border-white transform group-hover:scale-105 transition-all duration-300">
          <blockquote class="instagram-media !m-0 !w-full !min-w-0 !max-w-none" data-instgrm-permalink="https://www.instagram.com/p/DLUdMKWRAyT/?utm_source=ig_web_copy_link&igsh=cWx0MDc2OTh3aHV0" data-instgrm-version="14" style="margin: 0 !important; width: 100% !important; min-width: auto !important; max-width: none !important;"></blockquote>
        </div>
      </div>

    </div>
    
    <!-- Call-to-action -->
    <div class="text-center mt-12">
      <a href="https://www.instagram.com/temanrelawanid/" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-8 py-4 rounded-xl shadow-xl transition-all duration-300 transform hover:scale-105 font-semibold text-lg" style="font-family: 'Poppins', sans-serif;">
        <i class="fab fa-instagram text-xl"></i>
        Lihat Lebih Banyak di Instagram
      </a>
    </div>
  </div>
</section>

<!-- Instagram Embed Script -->
<script async src="//www.instagram.com/embed.js"></script>