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
        max-width: 80vw;
        max-height: 80vh;
        position: relative;
    }
    
    .lightbox img {
        width: 100%;
        height: auto;
        max-height: 80vh;
        object-fit: contain;
        border-radius: 8px;
    }
    
    .lightbox-close {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0,0,0,0.5);
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
        z-index: 10001;
    }
    
    .lightbox-close:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }

    .lightbox-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: none;
        font-size: 24px;
        cursor: pointer;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 10000;
    }

    .lightbox-nav:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .lightbox-prev {
        left: -60px;
    }

    .lightbox-next {
        right: -60px;
    }

    .lightbox-counter {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        background: rgba(0,0,0,0.5);
        padding: 5px 15px;
        border-radius: 15px;
        font-size: 14px;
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
            <i class="fas fa-camera mr-2"></i>100 Foto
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


  <!-- Gallery Section -->
  <section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="galleryGrid">
          
          <!-- Gallery Item 1 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="program" data-aos="fade-up" data-aos-delay="100">
            <img src="./assets/image/galeri1.JPG" alt="Program Edukasi" class="gallery-image">
          </div>

          <!-- Gallery Item 2 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="kegiatan" data-aos="fade-up" data-aos-delay="200">
            <img src="./assets/image/galeri2.JPG" alt="Kegiatan Sosial" class="gallery-image">
          </div>

          <!-- Gallery Item 3 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="volunteer" data-aos="fade-up" data-aos-delay="300">
            <img src="./assets/image/galeri3.JPG" alt="Aksi Volunteer" class="gallery-image">
          </div>

          <!-- Gallery Item 4 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="tim" data-aos="fade-up" data-aos-delay="400">
            <img src="./assets/image/galeri4.JPG" alt="Tim TRI" class="gallery-image">
          </div>

          <!-- Gallery Item 5 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="program" data-aos="fade-up" data-aos-delay="500">
            <img src="./assets/image/galeri5.JPG" alt="Workshop" class="gallery-image">
          </div>

          <!-- Gallery Item 6 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="kegiatan" data-aos="fade-up" data-aos-delay="600">
            <img src="./assets/image/galeri6.JPG" alt="Bakti Sosial" class="gallery-image">
          </div>

          <!-- Gallery Item 7 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="volunteer" data-aos="fade-up" data-aos-delay="700">
            <img src="./assets/image/galeri7.JPG" alt="Gotong Royong" class="gallery-image">
          </div>

          <!-- Gallery Item 8 -->
          <div class="gallery-item rounded-xl shadow-lg overflow-hidden aspect-square cursor-pointer" data-category="tim" data-aos="fade-up" data-aos-delay="800">
            <img src="./assets/image/galeri8.JPG" alt="Rapat Koordinasi" class="gallery-image">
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
      <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fas fa-chevron-left"></i></button>
      <img id="lightboxImage" src="" alt="">
      <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fas fa-chevron-right"></i></button>
      <div class="lightbox-counter" id="lightboxCounter"></div>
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
    const lightboxPrev = document.getElementById('lightboxPrev');
    const lightboxNext = document.getElementById('lightboxNext');
    const lightboxCounter = document.getElementById('lightboxCounter');
    let currentIndex = 0;

    const galleryImageElements = document.querySelectorAll('.gallery-item');
    const galleryImages = Array.from(galleryImageElements).map(item => {
        return {
            src: item.querySelector('.gallery-image').src,
            alt: item.querySelector('.gallery-image').alt
        };
    });

    function showImage(index) {
        if (index >= 0 && index < galleryImages.length) {
            const image = galleryImages[index];
            lightboxImage.src = image.src;
            lightboxImage.alt = image.alt;
            currentIndex = index;
            lightboxCounter.textContent = `${index + 1} / ${galleryImages.length}`;
        }
    }

    galleryImageElements.forEach((item, index) => {
      item.addEventListener('click', () => {
        lightbox.style.display = 'flex';
        showImage(index);
        document.body.style.overflow = 'hidden';
      });
    });

    // Close lightbox
    function closeLightbox() {
      lightbox.style.display = 'none';
      document.body.style.overflow = 'auto';
    }

    lightboxClose.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) {
        closeLightbox();
      }
    });

    // Navigate with keys and buttons
    function navigate(direction) {
        const newIndex = currentIndex + direction;
        if (newIndex >= 0 && newIndex < galleryImages.length) {
            showImage(newIndex);
        }
    }

    lightboxPrev.addEventListener('click', () => navigate(-1));
    lightboxNext.addEventListener('click', () => navigate(1));

    document.addEventListener('keydown', (e) => {
      if (lightbox.style.display === 'flex') {
          if (e.key === 'Escape') {
            closeLightbox();
          } else if (e.key === 'ArrowLeft') {
            navigate(-1);
          } else if (e.key === 'ArrowRight') {
            navigate(1);
          }
      }
    });

    // Load more functionality (placeholder)
    document.querySelector('button').addEventListener('click', function() {
      // This would typically load more images via AJAX
      alert('Fitur "Muat Lebih Banyak" akan segera tersedia!');
    });
  </script>

// Add this script at the bottom of the file before closing body tag
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const galleryImages = document.querySelectorAll('#galleryGrid .gallery-image');
        const imageCount = galleryImages.length;
        
        const counterBadge = document.querySelector('.flex.flex-wrap.justify-center.gap-4.text-sm div:first-child');
        if (counterBadge) {
            counterBadge.innerHTML = `<i class="fas fa-camera mr-2"></i>${imageCount} Foto`;
        }
    });
</script>

</body>
</html>