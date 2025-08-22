<?php
session_start();
require_once '../classes/Session.php';

// Handle logout
if (isset($_GET['logout'])) {
    Session::logout();
    $logoutMessage = 'Anda telah berhasil logout.';
}

// Redirect if already logged in
if (Session::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Teman Relawan Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <link rel="shortcut icon" type="image/png" href="../frontEnd/assets/image/logo/logotriwhite.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-morphism {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .corporate-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .slide-in {
            animation: slideIn 0.8s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="corporate-gradient min-h-screen flex items-center justify-center relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Animated Background Shapes -->
        <div class="absolute top-10 left-10 w-72 h-72 bg-white opacity-5 rounded-full floating-animation"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-white opacity-3 rounded-full floating-animation" style="animation-delay: -2s;"></div>
        <div class="absolute top-1/2 left-1/4 w-48 h-48 bg-white opacity-4 rounded-full floating-animation" style="animation-delay: -4s;"></div>
        
        <!-- Grid Pattern -->
        <div class="absolute inset-0 bg-grid-white/[0.02] bg-[size:50px_50px]"></div>
    </div>

    <!-- Main Login Container -->
    <div class="glass-morphism rounded-2xl shadow-2xl p-12 w-full max-w-lg slide-in relative z-10">
        
        <!-- Corporate Header -->
        <div class="text-center mb-12">
            <div class="relative mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-5 rounded-xl mx-auto w-24 h-24 flex items-center justify-center shadow-lg">
                    <img src="img/logotriwhite.png" alt="TRI Logo" class="h-14 w-auto">
                </div>
                <div class="absolute -top-2 -right-2 bg-green-500 w-7 h-7 rounded-full flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white text-sm"></i>
                </div>
            </div>
            
            <h1 class="text-4xl font-bold text-gray-800 mb-3">Admin Portal</h1>
            <p class="text-gray-600 font-medium text-lg">Teman Relawan Indonesia</p>
            <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-blue-800 mx-auto mt-4 rounded-full"></div>
        </div>

        <!-- Alert Messages -->
        <div id="success-message" class="<?php echo isset($logoutMessage) ? '' : 'hidden'; ?> bg-green-50 border-l-4 border-green-500 text-green-700 px-5 py-5 rounded-r-lg mb-8 shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-500"></i>
                <p id="success-text" class="font-medium"><?php echo isset($logoutMessage) ? htmlspecialchars($logoutMessage) : ''; ?></p>
            </div>
        </div>

        <!-- Enhanced Loading -->
        <div id="loading" class="hidden text-center py-8">
            <div class="relative">
                <div class="inline-block animate-spin rounded-full h-14 w-14 border-4 border-blue-200"></div>
                <div class="absolute inset-0 inline-block animate-spin rounded-full h-14 w-14 border-4 border-transparent border-t-blue-600"></div>
            </div>
            <p class="mt-5 text-gray-600 font-medium text-lg">Memverifikasi kredensial...</p>
        </div>

        <!-- Professional Login Form -->
        <form id="loginForm" class="space-y-8" novalidate>
            <!-- Username Field -->
            <div class="group">
                <label for="username" class="block text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-user-tie mr-2 text-blue-600"></i>Username
                </label>
                <div class="relative">
                    <input type="text" id="username" name="username"
                        class="w-full px-5 py-4 pl-14 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white group-hover:border-gray-300 text-lg"
                        placeholder="Masukkan username admin">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400 group-hover:text-blue-500 transition-colors duration-300 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Password Field -->
            <div class="group">
                <label for="password" class="block text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-shield-alt mr-2 text-blue-600"></i>Password
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password"
                        class="w-full px-5 py-4 pl-14 pr-14 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white group-hover:border-gray-300 text-lg"
                        placeholder="Masukkan password">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400 group-hover:text-blue-500 transition-colors duration-300 text-lg"></i>
                    </div>
                    <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-blue-600 transition-colors duration-300">
                        <i class="fas fa-eye text-lg" id="eye-icon"></i>
                    </button>
                </div>
            </div>

            <!-- Login Button -->
            <button type="submit" id="login-btn"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white py-5 px-6 rounded-xl font-semibold text-xl transition-all duration-300 transform hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none mt-8">
                <i class="fas fa-sign-in-alt mr-3"></i>Masuk ke Admin Portal
            </button>
            
            <!-- Go to Index Button -->
            <button type="button" onclick="window.location.href='../frontEnd/index.php'"
                class="w-full border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-[1.02] hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-300 mt-4">
                <i class="fas fa-home mr-3"></i>Kembali ke Beranda
            </button>
        </form>

        <!-- Professional Footer -->
        <div class="text-center mt-10 pt-8 border-t border-gray-200">
            <div class="flex items-center justify-center mb-4">
                <div class="w-10 h-px bg-gray-300"></div>
                <i class="fas fa-shield-alt text-gray-400 mx-4 text-lg"></i>
                <div class="w-10 h-px bg-gray-300"></div>
            </div>
            <p class="text-base text-gray-500 font-medium">
                Secure Admin Access Portal
            </p>
            <p class="text-sm text-gray-400 mt-2">
                &copy; <?php echo date('Y'); ?> Teman Relawan Indonesia. All rights reserved.
            </p>
        </div>
    </div>

    <!-- Error Modal -->
    <div id="error-modal" class="hidden fixed top-4 right-4 z-50 max-w-sm w-full">
        <!-- Modal content -->
        <div class="bg-white rounded-2xl px-6 pt-4 pb-6 shadow-2xl border border-red-200">
            <div class="text-left">
                <!-- Error Header with Icon and Close Button -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center h-10 w-10 rounded-full bg-red-100 mr-3">
                            <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Login Gagal
                        </h3>
                    </div>
                    <button type="button" id="close-error-modal" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <!-- Error Message -->
                <p id="modal-error-text" class="text-gray-600 mb-4 ml-13">
                    <!-- Error message will be inserted here -->
                </p>
                
                <!-- Progress Bar -->
                <div class="ml-13">
                    <div class="w-full bg-gray-200 rounded-full h-1 mb-2">
                        <div id="progress-bar" class="bg-red-500 h-1 rounded-full transition-all duration-75 ease-linear" style="width: 100%"></div>
                    </div>
                    <p class="text-xs text-gray-500">Tutup otomatis dalam <span id="countdown">3</span> detik</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let autoCloseTimer = null;
        let progressTimer = null;
        
        // Modal functions
        function showErrorModal(message) {
            const modal = document.getElementById('error-modal');
            const errorText = document.getElementById('modal-error-text');
            const progressBar = document.getElementById('progress-bar');
            const countdown = document.getElementById('countdown');
            
            errorText.textContent = message;
            modal.classList.remove('hidden');
            
            // Reset progress bar and countdown
            progressBar.style.width = '100%';
            countdown.textContent = '3';
            
            // Start auto-close timer
            startAutoCloseTimer();
        }

        function hideErrorModal() {
            const modal = document.getElementById('error-modal');
            modal.classList.add('hidden');
            
            // Clear timers
            if (autoCloseTimer) {
                clearTimeout(autoCloseTimer);
                autoCloseTimer = null;
            }
            if (progressTimer) {
                clearInterval(progressTimer);
                progressTimer = null;
            }
        }
        
        function startAutoCloseTimer() {
            const progressBar = document.getElementById('progress-bar');
            const countdown = document.getElementById('countdown');
            let timeLeft = 3;
            let progress = 100;
            
            // Update countdown and progress bar every 100ms
            progressTimer = setInterval(() => {
                progress -= (100 / 30); // 3 seconds = 30 intervals of 100ms
                progressBar.style.width = Math.max(0, progress) + '%';
                
                // Update countdown every second
                const newTimeLeft = Math.ceil(progress / (100/3));
                if (newTimeLeft !== timeLeft) {
                    timeLeft = newTimeLeft;
                    countdown.textContent = Math.max(0, timeLeft);
                }
                
                if (progress <= 0) {
                    clearInterval(progressTimer);
                    progressTimer = null;
                }
            }, 100);
            
            // Auto close after 3 seconds
            autoCloseTimer = setTimeout(() => {
                hideErrorModal();
            }, 3000);
        }

        // Close modal event listeners
        document.getElementById('close-error-modal').addEventListener('click', hideErrorModal);
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideErrorModal();
            }
        });

        // Toggle password visibility
        document.getElementById('toggle-password').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });

        // Handle login form submission
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Custom validation
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            // Check if fields are empty
            if (!username) {
                showErrorModal('Username harus diisi!');
                document.getElementById('username').focus();
                return;
            }
            
            if (!password) {
                showErrorModal('Password harus diisi!');
                document.getElementById('password').focus();
                return;
            }
            
            const loginBtn = document.getElementById('login-btn');
            const loading = document.getElementById('loading');
            const successMessage = document.getElementById('success-message');
            const successText = document.getElementById('success-text');
            
            // Hide messages
            successMessage.classList.add('hidden');
            
            // Show loading
            loading.classList.remove('hidden');
            loginBtn.disabled = true;
            
            // Get form data
            const data = {
                username: username,
                password: password
            };
            
            try {
                const response = await fetch('../api/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Show success message
                    successText.textContent = result.message;
                    successMessage.classList.remove('hidden');
                    
                    // Store admin data and token
                    localStorage.setItem('admin_data', JSON.stringify(result.data.admin));
                    localStorage.setItem('csrf_token', result.data.csrf_token);
                    
                    // Redirect to dashboard
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 1000);
                    
                } else {
                    // Show error modal
                    showErrorModal(result.message);
                }
                
            } catch (error) {
                console.error('Error:', error);
                showErrorModal('Terjadi kesalahan saat login. Silakan coba lagi.');
            }
            
            // Hide loading
            loading.classList.add('hidden');
            loginBtn.disabled = false;
        });

        // Check if already logged in
        async function checkSession() {
            try {
                const response = await fetch('../api/auth.php?action=check_session');
                const result = await response.json();
                
                if (result.logged_in) {
                    window.location.href = 'dashboard.php';
                }
            } catch (error) {
                console.error('Error checking session:', error);
            }
        }

        // Check session on page load
        checkSession();
    </script>
</body>
</html>
