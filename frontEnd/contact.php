<?php
// Include configuration
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Contact.php';

// Define base path for includes (avoid redefining if already set)
$base_path = __DIR__;

// Include frontend config only if needed constants aren't already defined
if (!defined('SITE_NAME')) {
    @require_once __DIR__ . '/config.php';
}

// Add site metadata
$site_meta = [
    'title' => 'Teman Relawan Indonesia - Mengabdi dengan hati membangun negeri',
    'description' => 'Komunitas relawan yang bergerak di bidang sosial untuk membangun Indonesia lebih baik melalui kegiatan volunteering dan pemberdayaan masyarakat.',
    'keywords' => 'relawan, volunteer, indonesia, komunitas, sosial, bandung, pemuda',
    'author' => 'Teman Relawan Indonesia',
    'image' => './assets/image/logo/logotri.PNG'
];

// Handle form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $contact = new Contact();
        
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'whatsapp' => trim($_POST['whatsapp'] ?? ''),
            'message' => trim($_POST['question'] ?? '')
        ];
        
        // Check for recent submission from same email (spam protection)
        if ($contact->checkRecentSubmission($data['email'])) {
            $error_message = 'Anda sudah mengirim pesan dalam 24 jam terakhir. Silakan tunggu sebelum mengirim pesan lagi.';
        } else {
            // Create contact
            $result = $contact->create($data);
            
            if ($result['success']) {
                $success_message = 'Terima kasih! Pertanyaan Anda telah terkirim. Tim kami akan segera menghubungi Anda.';
                
                // Clear form data after successful submission
                $_POST = [];
            }
        }
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Kontak - <?php echo $site_meta['title']; ?></title>
    <meta name="description" content="Hubungi Tim Teman Relawan Indonesia untuk pertanyaan atau informasi lebih lanjut">
    <meta name="keywords" content="kontak, hubungi, teman relawan indonesia, volunteer, bantuan">
    <meta name="author" content="<?php echo $site_meta['author']; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="./assets/image/logo/logotriwhite.png">
    <link rel="shortcut icon" type="image/png" href="./assets/image/logo/logotriwhite.png">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-[#f7f9fc] font-sans">

    <!-- Header -->
    <?php include $base_path . '/komponen/header/header.php'; ?>

    <!-- Contact Section -->
    <section class="py-16 px-6 bg-gradient-to-br from-gray-50 to-blue-50 relative overflow-hidden min-h-screen">
        <!-- Background decorative elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 right-20 w-32 h-32 bg-blue-100/30 rounded-full blur-xl"></div>
            <div class="absolute bottom-32 left-20 w-24 h-24 bg-blue-200/20 rounded-full blur-lg"></div>
            <div class="absolute top-1/2 right-1/4 w-16 h-16 bg-blue-300/15 rounded-full blur-md"></div>
            <div class="absolute top-32 left-1/3 w-20 h-20 bg-blue-400/10 rounded-full blur-lg"></div>
        </div>
        
        <div class="max-w-5xl mx-auto relative z-10">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-800 to-blue-600 mb-4 leading-tight" style="font-family: 'Montserrat', sans-serif;">
                    Hubungi Kami
                </h1>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full mx-auto mb-4"></div>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                    Ada pertanyaan atau ingin bergabung? Jangan ragu untuk menghubungi tim Teman Relawan Indonesia
                </p>
            </div>

            <!-- Contact Form Container -->
            <div class="relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-blue-800/10 rounded-3xl transform rotate-1 group-hover:rotate-2 transition-transform duration-300"></div>
                <div class="relative bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl p-8 md:p-12 border border-white/20" style="width: 80%; margin: 0 auto;">
                    
                    <!-- Success Message -->
                    <?php if (!empty($success_message)): ?>
                        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <div><?php echo $success_message; ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Error Message -->
                    <?php if (!empty($error_message)): ?>
                        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <div><?php echo $error_message; ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Contact Form -->
                    <form method="POST" action="" class="space-y-6">
                        <!-- Name Field -->
                        <div class="group">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">
                                <i class="fas fa-user mr-2 text-blue-600"></i>Nama Lengkap
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-white/70 backdrop-blur-sm hover:bg-white/90 group-hover:shadow-lg"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="Masukkan nama lengkap Anda"
                            >
                        </div>

                        <!-- Email Field -->
                        <div class="group">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">
                                <i class="fas fa-envelope mr-2 text-blue-600"></i>Email
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-white/70 backdrop-blur-sm hover:bg-white/90 group-hover:shadow-lg"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="contoh@email.com"
                            >
                        </div>

                        <!-- WhatsApp Field -->
                        <div class="group">
                            <label for="whatsapp" class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">
                                <i class="fab fa-whatsapp mr-2 text-green-600"></i>Nomor WhatsApp
                            </label>
                            <input 
                                type="tel" 
                                id="whatsapp" 
                                name="whatsapp" 
                                value="<?php echo htmlspecialchars($_POST['whatsapp'] ?? ''); ?>"
                                required
                                maxlength="13"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-white/70 backdrop-blur-sm hover:bg-white/90 group-hover:shadow-lg"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="62xxxxxxxxxx"
                            >
                        </div>

                        <!-- Question Field -->
                        <div class="group">
                            <label for="question" class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">
                                <i class="fas fa-question-circle mr-2 text-blue-600"></i>Pertanyaan atau Pesan
                            </label>
                            <textarea 
                                id="question" 
                                name="question" 
                                rows="6"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 bg-white/70 backdrop-blur-sm hover:bg-white/90 group-hover:shadow-lg resize-none"
                                style="font-family: 'Poppins', sans-serif;"
                                placeholder="Tulis pertanyaan atau pesan Anda di sini..."
                            ><?php echo htmlspecialchars($_POST['question'] ?? ''); ?></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center pt-4">
                            <button 
                                type="submit"
                                class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-8 py-4 rounded-xl shadow-xl transition-all duration-300 transform hover:scale-105 hover:shadow-2xl font-semibold text-lg border-2 border-transparent hover:border-blue-300"
                                style="font-family: 'Poppins', sans-serif;"
                            >
                                <i class="fas fa-paper-plane"></i>
                                Kirim Pesan
                            </button>
                        </div>
                    </form>

                    <!-- Contact Info -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 text-center" style="font-family: 'Montserrat', sans-serif;">
                            Atau Hubungi Kami Langsung
                        </h3>
                        <div class="grid md:grid-cols-3 gap-6 text-center">
                            <div class="group">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors duration-300">
                                    <i class="fas fa-envelope text-blue-600 text-xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">Email</h4>
                                <p class="text-gray-600 text-sm" style="font-family: 'Poppins', sans-serif;">info@temanrelawan.id</p>
                            </div>
                            
                            <div class="group">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-green-200 transition-colors duration-300">
                                    <i class="fab fa-whatsapp text-green-600 text-xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">WhatsApp</h4>
                                <p class="text-gray-600 text-sm" style="font-family: 'Poppins', sans-serif;">+62 812-3456-7890</p>
                            </div>
                            
                            <div class="group">
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-200 transition-colors duration-300">
                                    <i class="fab fa-instagram text-purple-600 text-xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">Instagram</h4>
                                <p class="text-gray-600 text-sm" style="font-family: 'Poppins', sans-serif;">@temanrelawanid</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include $base_path . '/komponen/footer/footer.php'; ?>

    <!-- JavaScript Files -->
    <script src="javascript/popupcekstatus.js"></script>
    <script src="javascript/contact-form-handler.js"></script>

    <!-- Form Enhancement Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add floating label effect
            const inputs = document.querySelectorAll('input, textarea');
            
            inputs.forEach(input => {
                // Add focus effects
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
                
                // Phone number formatting
                if (input.name === 'whatsapp') {
                    input.addEventListener('input', function() {
                        let value = this.value.replace(/\D/g, '');
                        if (value.startsWith('0')) {
                            value = '62' + value.substring(1);
                        }
                        if (!value.startsWith('62') && value.length > 0) {
                            value = '62' + value;
                        }
                        
                        // Format: 62812-3456-7890
                        if (value.length > 2) {
                            value = value.substring(0, 2) + value.substring(2).replace(/(\d{3})(\d{4})(\d{4})/, '$1-$2-$3');
                        }
                        
                        this.value = value;
                    });
                }
            });
        });
    </script>

    <style>
        .group.focused input,
        .group.focused textarea {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
        }
        
        .group.focused label {
            color: #2563eb;
        }
        
        .field-error {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .notification-toast {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Loading state for submit button */
        button[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        /* Enhanced focus states */
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Success state */
        .border-green-500 {
            border-color: #10b981 !important;
        }
        
        /* Error state */
        .border-red-500 {
            border-color: #ef4444 !important;
        }
    </style>

</body>
</html>
