<?php
// Include configuration
require_once __DIR__ . '/config.php';

// Define base path for includes
$base_path = __DIR__;

// Page-specific variables
$page_title = "Struktur Organisasi TRI Palembang - " . SITE_NAME;
$page_description = "Struktur organisasi Teman Relawan Indonesia cabang Palembang periode 2025/2026";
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
</head>

<body class="bg-gray-50 font-sans">

  <!-- Header -->
  <?php include $base_path . '/komponen/header/header.php'; ?>

  <!-- Palembang Body Content -->
  <?php include $base_path . '/komponen/body/palembang.php'; ?>

  <!-- Footer -->
  <?php include $base_path . '/komponen/footer/footer.php'; ?>

</body>
</html>
