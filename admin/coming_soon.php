<?php
session_start();
require_once '../config/config.php';
require_once '../classes/Session.php';

// Check if admin is logged in
if (!Session::isLoggedIn()) {
    header('Location: loginAdmin.php');
    exit;
}

$adminInfo = Session::getAdmin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon - Teman Relawan Indonesia</title>
    <link rel="icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <link rel="shortcut icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    
    <?php include 'components/navbar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow flex items-center justify-center">
        <div class="max-w-4xl mx-auto px-6 py-12 text-center">
            <div class="bg-white rounded-2xl shadow-xl p-12 border border-gray-200">
                <div class="flex justify-center mb-8">
                    <div class="bg-blue-100 p-6 rounded-full">
                        <i class="fas fa-tools text-blue-600 text-4xl"></i>
                    </div>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Fitur Sedang Dalam Pengembangan</h1>
                <p class="text-gray-600 text-lg mb-8">
                    Kami sedang bekerja keras untuk menyiapkan fitur ini. Silakan kembali lagi nanti!
                </p>
                <div class="flex justify-center">
                    <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>

</body>
</html>