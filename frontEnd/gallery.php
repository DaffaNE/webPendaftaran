<?php
// Include configuration
require_once __DIR__ . '/config.php';

// Define base path for includes
$base_path = __DIR__;

// Page-specific variables
$page_title = "Galeri - " . SITE_NAME;
$page_description = "Galeri dokumentasi kegiatan dan momen terbaik Teman Relawan Indonesia";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo $page_title; ?></title>
  <meta name="description" content="<?php echo $page_description; ?>">
  <meta name="keywords" content="<?php echo $site_meta['keywords']; ?>">
  <meta name="author" content="<?php echo $site_meta['author']; ?>">
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="./assets/image/logo/logotriwhite.png">
  <link rel="shortcut icon" type="image/png" href="./assets/image/logo/logotriwhite.png">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  
  <!-- Custom Gallery Styles -->
  <style>
    * {
        font-family: 'Inter', sans-serif;
    }
    
    .hero-gradient {
        background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
        position: relative;
        overflow: hidden;
    }
    
    .hero-gradient::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="8" height="8" patternUnits="userSpaceOnUse"><path d="M 8 0 L 0 0 0 8" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    }
    
    .gallery-item {
        background: linear-gradient(145deg, #ffffff, #f8fafc);
        border: 1px solid #e2e8f0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        position: relative;
    }
    
    .gallery-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border-color: #3B82F6;
    }
    
    .gallery-image {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        object-fit: cover;
        width: 100%;
        height: 100%;
    }
    
    .gallery-item:hover .gallery-image {
        transform: scale(1.1);
    }
    
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }
    
    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }
    
    .gallery-overlay-content {
        text-align: center;
        color: white;
        transform: translateY(20px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .gallery-item:hover .gallery-overlay-content {
        transform: translateY(0);
    }
    
    .filter-btn {
        transition: all 0.3s ease;
        background: white;
        border: 2px solid #e2e8f0;
    }
    
    .filter-btn:hover,
    .filter-btn.active {
        background: linear-gradient(135deg, #3B82F6, #1E40AF);
        color: white;
        border-color: #3B82F6;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px -8px rgba(59, 130, 246, 0.4);
    }
    
    .lightbox {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .lightbox-content {
        max-width: 90%;
        max-height: 90%;
        position: relative;
    }
    
    .lightbox img {
        width: 100%;
        height: auto;
        border-radius: 8px;
    }
    
    .lightbox-close {
        position: absolute;
        top: -40px;
        right: 0;
        background: none;
        border: none;
        color: white;
        font-size: 30px;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    
    .lightbox-close:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }
  </style>
</head>

<body class="bg-gray-50 font-sans">

  <!-- Header -->
  <?php include $base_path . '/komponen/header/header.php'; ?>

  <!-- Hero Section -->
  <section class="hero-gradient py-16 relative">
    <div class="container mx-auto px-4 relative z-10">
      <div class="text-center text-white" data-aos="fade-up">
        <div class="mb-6">
          <span class="inline-block bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 text-sm font-medium mb-4">
            <i class="fas fa-images mr-2"></i>Galeri Dokumentasi
          </span>
        </div>
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
          Galeri TRI
        </h1>
        <p class="text-xl text-blue-100 mb-6 max-w-2xl mx-auto">
          Dokumentasi perjalanan dan momen terbaik Teman Relawan Indonesia dalam berkontribusi untuk masyarakat
        </p>
        <div class="flex flex-wrap justify-center gap-4 text-sm">
          <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
            <i class="fas fa-camera mr-2"></i>100+ Foto
          </div>
          <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
            <i class="fas fa-calendar mr-2"></i>Berbagai Kegiatan
          </div>
          <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
            <i class="fas fa-users mr-2"></i>Semua Cabang
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Filter Section -->
  <section class="py-8 bg-white border-b">
    <div class="container mx-auto px-4">
      <div class="max-w-4xl mx-auto">
        <div class="flex flex-wrap justify-center gap-3" data-aos="fade-up">
          <button class="filter-btn active px-6 py-3 rounded-full font-medium transition-all duration-300" data-filter="all">
            <i class="fas fa-th mr-2"></i>Semua
          </button>
          <button class="filter-btn px-6 py-3 rounded-full font-medium transition-all duration-300" data-filter="program">
            <i class="fas fa-project-diagram mr-2"></i>Program
          </button>
          <button class="filter-btn px-6 py-3 rounded-full font-medium transition-all duration-300" data-filter="kegiatan">
            <i class="fas fa-calendar-alt mr-2"></i>Kegiatan
          </button>
          <button class="filter-btn px-6 py-3 rounded-full font-medium transition-all duration-300" data-filter="volunteer">
            <i class="fas fa-hands-helping mr-2"></i>Volunteer
          </button>
          <button class="filter-btn px-6 py-3 rounded-full font-medium transition-all duration-300" data-filter="tim">
            <i class="fas fa-users mr-2"></i>Tim
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery Section -->
  <section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="galleryGrid">
          
          <!-- Gallery Item 1 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="program" data-aos="fade-up" data-aos-delay="100">
            <img src="./assets/image/Tentangkami.jpeg" alt="Program Edukasi" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Program Edukasi</h3>
                <p class="text-sm opacity-90">Memberikan edukasi kepada masyarakat</p>
              </div>
            </div>
          </div>

          <!-- Gallery Item 2 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="kegiatan" data-aos="fade-up" data-aos-delay="200">
            <img src="./assets/image/Tentangkami.jpeg" alt="Kegiatan Sosial" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Kegiatan Sosial</h3>
                <p class="text-sm opacity-90">Membantu masyarakat yang membutuhkan</p>
              </div>
            </div>
          </div>

          <!-- Gallery Item 3 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="volunteer" data-aos="fade-up" data-aos-delay="300">
            <img src="./assets/image/Tentangkami.jpeg" alt="Aksi Volunteer" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Aksi Volunteer</h3>
                <p class="text-sm opacity-90">Bergotong royong untuk kebaikan</p>
              </div>
            </div>
          </div>

          <!-- Gallery Item 4 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="tim" data-aos="fade-up" data-aos-delay="400">
            <img src="./assets/image/Tentangkami.jpeg" alt="Tim TRI" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Tim TRI</h3>
                <p class="text-sm opacity-90">Kebersamaan dalam berkarya</p>
              </div>
            </div>
          </div>

          <!-- Gallery Item 5 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="program" data-aos="fade-up" data-aos-delay="500">
            <img src="./assets/image/Tentangkami.jpeg" alt="Workshop" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Workshop</h3>
                <p class="text-sm opacity-90">Pelatihan dan pengembangan skill</p>
              </div>
            </div>
          </div>

          <!-- Gallery Item 6 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="kegiatan" data-aos="fade-up" data-aos-delay="600">
            <img src="./assets/image/Tentangkami.jpeg" alt="Bakti Sosial" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Bakti Sosial</h3>
                <p class="text-sm opacity-90">Berbagi kebahagiaan bersama</p>
              </div>
            </div>
          </div>

          <!-- Gallery Item 7 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="volunteer" data-aos="fade-up" data-aos-delay="700">
            <img src="./assets/image/Tentangkami.jpeg" alt="Gotong Royong" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Gotong Royong</h3>
                <p class="text-sm opacity-90">Membangun bersama-sama</p>
              </div>
            </div>
          </div>

          <!-- Gallery Item 8 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="tim" data-aos="fade-up" data-aos-delay="800">
            <img src="./assets/image/Tentangkami.jpeg" alt="Rapat Koordinasi" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Koordinasi</h3>
                <p class="text-sm opacity-90">Sinergi dalam bekerja</p>
              </div>
            </div>
          </div>

          <!-- Additional Gallery Items -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="program" data-aos="fade-up" data-aos-delay="900">
            <img src="./assets/image/Tentangkami.jpeg" alt="Seminar" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Seminar</h3>
                <p class="text-sm opacity-90">Berbagi pengetahuan</p>
              </div>
            </div>
          </div>

          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="kegiatan" data-aos="fade-up" data-aos-delay="1000">
            <img src="./assets/image/Tentangkami.jpeg" alt="Kampanye" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Kampanye</h3>
                <p class="text-sm opacity-90">Menyuarakan kebaikan</p>
              </div>
            </div>
          </div>

          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="volunteer" data-aos="fade-up" data-aos-delay="1100">
            <img src="./assets/image/Tentangkami.jpeg" alt="Aksi Lingkungan" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Aksi Lingkungan</h3>
                <p class="text-sm opacity-90">Menjaga bumi kita</p>
              </div>
            </div>
          </div>

          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="tim" data-aos="fade-up" data-aos-delay="1200">
            <img src="./assets/image/Tentangkami.jpeg" alt="Gathering" class="gallery-image">
            <div class="gallery-overlay">
              <div class="gallery-overlay-content">
                <h3 class="text-lg font-semibold mb-2">Gathering</h3>
                <p class="text-sm opacity-90">Mempererat silaturahmi</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox">
    <div class="lightbox-content">
      <button class="lightbox-close" id="lightboxClose">
        <i class="fas fa-times"></i>
      </button>
      <img id="lightboxImage" src="" alt="">
    </div>
  </div>

  <!-- Footer -->
  <?php include $base_path . '/komponen/footer/footer.php'; ?>

  <!-- Scripts -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    // Initialize AOS
    AOS.init({
      duration: 1000,
      once: true,
      offset: 100
    });

    // Gallery filtering
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(button => {
      button.addEventListener('click', () => {
        // Remove active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');

        const filter = button.getAttribute('data-filter');

        galleryItems.forEach(item => {
          if (filter === 'all' || item.getAttribute('data-category') === filter) {
            item.style.display = 'block';
            setTimeout(() => {
              item.style.opacity = '1';
              item.style.transform = 'scale(1)';
            }, 10);
          } else {
            item.style.opacity = '0';
            item.style.transform = 'scale(0.8)';
            setTimeout(() => {
              item.style.display = 'none';
            }, 300);
          }
        });
      });
    });

    // Lightbox functionality
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxClose = document.getElementById('lightboxClose');

    galleryItems.forEach(item => {
      item.addEventListener('click', () => {
        const imgSrc = item.querySelector('.gallery-image').src;
        const imgAlt = item.querySelector('.gallery-image').alt;
        
        lightboxImage.src = imgSrc;
        lightboxImage.alt = imgAlt;
        lightbox.style.display = 'flex';
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
      });
    });

    // Close lightbox
    lightboxClose.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) {
        closeLightbox();
      }
    });

    // ESC key to close lightbox
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeLightbox();
      }
    });

    function closeLightbox() {
      lightbox.style.display = 'none';
      document.body.style.overflow = 'auto';
    }

    // Load more functionality (placeholder)
    document.querySelector('button').addEventListener('click', function() {
      // This would typically load more images via AJAX
      alert('Fitur "Muat Lebih Banyak" akan segera tersedia!');
    });
  </script>

</body>
</html>
