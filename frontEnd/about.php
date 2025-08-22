<?php
// Include configuration
require_once __DIR__ . '/config.php';

// Define base path for includes
$base_path = __DIR__;

// Page-specific variables
$page_title = "About Us - " . SITE_NAME;
$page_description = "Learn more about Teman Relawan Indonesia, our mission, vision, and the team behind our community.";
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body class="bg-[#f7f9fc] font-sans">

  <!-- Header -->
  <?php include $base_path . '/komponen/header/header.php'; ?>

  <!-- Page Content -->
  <main class="py-16 px-6">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">About Teman Relawan Indonesia</h1>
      
      <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Our Story</h2>
        <p class="text-gray-600 leading-relaxed mb-4">
          This is an example of how to create additional pages using the same modular PHP structure. 
          You can easily create new pages by following this template.
        </p>
        
        <h3 class="text-xl font-semibold text-gray-800 mb-3">Key Features:</h3>
        <ul class="list-disc list-inside text-gray-600 space-y-2">
          <li>Same header and footer components</li>
          <li>Consistent styling with Tailwind CSS</li>
          <li>Dynamic meta tags and page titles</li>
          <li>Easy to maintain and extend</li>
        </ul>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <?php include $base_path . '/komponen/footer/footer.php'; ?>

</body>
</html>
