<?php
// Include configuration
require_once __DIR__ . '/config.php';

// Define base path for includes
$base_path = __DIR__;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo $site_meta['title']; ?></title>
  <meta name="description" content="<?php echo $site_meta['description']; ?>">
  <meta name="keywords" content="<?php echo $site_meta['keywords']; ?>">
  <meta name="author" content="<?php echo $site_meta['author']; ?>">
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="./assets/image/logo/logotriwhite.png">
  <link rel="shortcut icon" type="image/png" href="./assets/image/logo/logotriwhite.png">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
  
  <!-- Loading Screen Styles -->
  <style>
    .loading-screen {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.5s ease-out;
    }
    
    .loading-screen.fade-out {
      opacity: 0;
      pointer-events: none;
    }
    
    .loading-logo {
      width: 120px;
      height: auto;
      margin-bottom: 30px;
    }
    
    .pulse-circle {
      width: 60px;
      height: 60px;
      border: 3px solid #e0e7ff;
      border-top: 3px solid #3b82f6;
      border-radius: 50%;
      animation: pulse-spin 1s linear infinite;
    }
    
    @keyframes pulse-spin {
      0% {
        transform: rotate(0deg) scale(1);
        opacity: 1;
      }
      50% {
        transform: rotate(180deg) scale(1.1);
        opacity: 0.8;
      }
      100% {
        transform: rotate(360deg) scale(1);
        opacity: 1;
      }
    }
  </style>
</head>

<body class="bg-[#f7f9fc] font-sans">

  <!-- Loading Screen -->
  <div id="loadingScreen" class="loading-screen">
    <img src="./assets/image/logo/logotri.PNG" alt="Logo" class="loading-logo">
    <div class="pulse-circle"></div>
  </div>

  <!-- Header -->
  <?php include $base_path . '/komponen/header/header.php'; ?>

  <!-- Body Content -->
  <?php include $base_path . '/komponen/body/body-content.php'; ?>

  <!-- Footer -->
  <?php include $base_path . '/komponen/footer/footer.php'; ?>

  <!-- Scroll to Top Button -->
  <button id="scrollToTopBtn" class="fixed bottom-6 right-6 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white p-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 z-50 opacity-0 invisible">
    <i class="fas fa-chevron-up text-lg"></i>
  </button>

  <!-- JavaScript Files -->
  <script src="javascript/popupcekstatus.js"></script>

  <!-- Loading Screen JavaScript -->
  <script>
    // Hide loading screen after 0.5 second
    window.addEventListener('load', function() {
      setTimeout(function() {
        const loadingScreen = document.getElementById('loadingScreen');
        if (loadingScreen) {
          loadingScreen.classList.add('fade-out');
          // Remove the element from DOM after fade out completes
          setTimeout(function() {
            loadingScreen.style.display = 'none';
          }, 500);
        }
      }, 500);
    });

    // Scroll to Top Button Functionality
    document.addEventListener('DOMContentLoaded', function() {
      const scrollToTopBtn = document.getElementById('scrollToTopBtn');
      
      // Show/hide button based on scroll position
      function toggleScrollButton() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const documentHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrollPercent = (scrollTop / documentHeight) * 100;
        
        if (scrollPercent >= 80) {
          scrollToTopBtn.classList.remove('opacity-0', 'invisible');
          scrollToTopBtn.classList.add('opacity-100', 'visible');
        } else {
          scrollToTopBtn.classList.add('opacity-0', 'invisible');
          scrollToTopBtn.classList.remove('opacity-100', 'visible');
        }
      }
      
      // Smooth scroll to top function
      function scrollToTop() {
        window.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      }
      
      // Event listeners
      window.addEventListener('scroll', toggleScrollButton);
      scrollToTopBtn.addEventListener('click', scrollToTop);
      
      // Initial check
      toggleScrollButton();
    });
  </script>

  <!-- Swiper JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const swiper = new Swiper(".programSwiper", {
        slidesPerView: 1.2,
        spaceBetween: 20,
        centeredSlides: true,
        loop: true,
        autoplay: {
          delay: 4000,
          disableOnInteraction: false,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
          dynamicBullets: true,
        },
        effect: "slide",
        speed: 800,
        breakpoints: {
          640: {
            slidesPerView: 2,
            spaceBetween: 20,
            centeredSlides: false,
          },
          768: {
            slidesPerView: 2.5,
            spaceBetween: 24,
            centeredSlides: false,
          },
          1024: {
            slidesPerView: 3,
            spaceBetween: 30,
            centeredSlides: false,
          },
        },
      });
    });
  </script>

  <!-- Load popups -->
  <?php include $base_path . '/komponen/popup/popup-loader.php'; ?>

</body>
</html>
