<?php
// Jakarta body content component
?>

<!-- Styles for jakarta page -->
<style>
    * {
        font-family: 'Inter', sans-serif;
    }
    
    .hero-gradient {
        background: linear-gradient(135deg, #10B981 0%, #047857 100%);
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
    
    .org-card {
        background: linear-gradient(145deg, #ffffff, #f8fafc);
        border: 1px solid #e2e8f0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .org-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 40px -8px rgba(16, 185, 129, 0.15);
        border-color: #10B981;
    }
    
    .position-badge {
        background: linear-gradient(135deg, #10B981, #047857);
    }
    
    .member-item {
        transition: all 0.2s ease;
        padding: 8px 12px;
        border-radius: 8px;
    }
    
    .member-item:hover {
        background-color: #ECFDF5;
        transform: translateX(4px);
    }
</style>

    <!-- Hero Section -->
    <section class="hero-gradient py-16 relative">
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center text-white" data-aos="fade-up">
                <div class="mb-6">
                    <span class="inline-block bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 text-sm font-medium mb-4">
                        <i class="fas fa-building mr-2"></i>Cabang Jakarta
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Struktur Organisasi
                </h1>
                <p class="text-xl text-green-100 mb-6 max-w-2xl mx-auto">
                    TRI Jakarta Periode <?php echo date('Y') . '/' . (date('Y') + 1); ?>
                </p>
                <div class="flex flex-wrap justify-center gap-4 text-sm">
                    <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
                        <i class="fas fa-users mr-2"></i>29 Anggota
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
                        <i class="fas fa-building mr-2"></i>3 Departemen
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-2">
                        <i class="fas fa-calendar mr-2"></i>Est. 2021
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Organization Structure -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                
                <!-- Badan Pengurus Harian -->
                <div class="mb-12" data-aos="fade-up">
                    <div class="org-card rounded-2xl p-8 shadow-lg">
                        <div class="text-center mb-8">
                            <div class="position-badge w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                                <i class="fas fa-crown text-white text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Badan Pengurus Harian</h2>
                            <p class="text-gray-600">Pimpinan Tertinggi Organisasi</p>
                        </div>
                        <div class="grid md:grid-cols-2 lg:grid-cols-6 gap-6">
                            <div class="text-center">
                                <div class="bg-green-50 p-4 rounded-xl mb-3">
                                    <i class="fas fa-user-tie text-green-600 text-2xl mb-2"></i>
                                    <h3 class="font-semibold text-gray-800">Ketua</h3>
                                </div>
                                <p class="text-gray-700 font-medium">Najla Fathaya</p>
                            </div>
                            <div class="text-center">
                                <div class="bg-green-50 p-4 rounded-xl mb-3">
                                    <i class="fas fa-user-friends text-green-600 text-2xl mb-2"></i>
                                    <h3 class="font-semibold text-gray-800">Wakil Ketua</h3>
                                </div>
                                <p class="text-gray-700 font-medium">Regi Ferbiansyah</p>
                            </div>
                            <div class="text-center">
                                <div class="bg-green-50 p-4 rounded-xl mb-3">
                                    <i class="fas fa-file-alt text-green-600 text-2xl mb-2"></i>
                                    <h3 class="font-semibold text-gray-800">Sekretaris 1</h3>
                                </div>
                                <p class="text-gray-700 font-medium">Amnindy</p>
                            </div>
                            <div class="text-center">
                                <div class="bg-green-50 p-4 rounded-xl mb-3">
                                    <i class="fas fa-file-alt text-green-600 text-2xl mb-2"></i>
                                    <h3 class="font-semibold text-gray-800">Sekretaris 2</h3>
                                </div>
                                <p class="text-gray-700 font-medium">Givasta Hanin</p>
                            </div>
                            <div class="text-center">
                                <div class="bg-green-50 p-4 rounded-xl mb-3">
                                    <i class="fas fa-coins text-green-600 text-2xl mb-2"></i>
                                    <h3 class="font-semibold text-gray-800">Bendahara 1</h3>
                                </div>
                                <p class="text-gray-700 font-medium">Salsabilla Hilwa</p>
                            </div>
                            <div class="text-center">
                                <div class="bg-green-50 p-4 rounded-xl mb-3">
                                    <i class="fas fa-coins text-green-600 text-2xl mb-2"></i>
                                    <h3 class="font-semibold text-gray-800">Bendahara 2</h3>
                                </div>
                                <p class="text-gray-700 font-medium">Dita Adelle</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Departments Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <!-- Departemen Pendidikan -->
                    <div class="org-card rounded-2xl p-6 shadow-lg" data-aos="fade-up" data-aos-delay="100">
                        <div class="text-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full mx-auto flex items-center justify-center mb-3">
                                <i class="fas fa-graduation-cap text-white"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Departemen Pendidikan</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="member-item">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-800">Ketua</span>
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Leader</span>
                                </div>
                                <p class="text-gray-700 mt-1">Firdani Nazula</p>
                            </div>
                            <div class="border-t pt-3">
                                <p class="text-sm font-semibold text-gray-800 mb-2">Anggota:</p>
                                <div class="space-y-2">
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Raisa Savila</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Daffa Nauval</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Netha Nurkida</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Febri Dwi Anggri</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Khoirunniva</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Novita Dwi Fitriani</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Pingkan Nisa Nur Aini</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Departemen Sosial -->
                    <div class="org-card rounded-2xl p-6 shadow-lg" data-aos="fade-up" data-aos-delay="200">
                        <div class="text-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-full mx-auto flex items-center justify-center mb-3">
                                <i class="fas fa-heart text-white"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Departemen Sosial</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="member-item">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-800">Ketua</span>
                                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Leader</span>
                                </div>
                                <p class="text-gray-700 mt-1">Alfaya Zahra Supriyanto</p>
                            </div>
                            <div class="border-t pt-3">
                                <p class="text-sm font-semibold text-gray-800 mb-2">Anggota:</p>
                                <div class="space-y-2">
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Brida Salsabila</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Jihan Raufiah Hayedi</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Nazlifa Zafira Zahrin</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Syahcia Eva Imsari</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Ameliana Nurul</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Muhammad Asil</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Shyvana Dhea Az-Zahra</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Departemen Medinfo -->
                    <div class="org-card rounded-2xl p-6 shadow-lg" data-aos="fade-up" data-aos-delay="300">
                        <div class="text-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full mx-auto flex items-center justify-center mb-3">
                                <i class="fas fa-laptop-code text-white"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Departemen Medinfo</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="member-item">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-800">Ketua</span>
                                    <span class="text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full">Leader</span>
                                </div>
                                <p class="text-gray-700 mt-1">Kharisma Wulandari</p>
                            </div>
                            <div class="border-t pt-3">
                                <p class="text-sm font-semibold text-gray-800 mb-2">Anggota:</p>
                                <div class="space-y-2">
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Dicka Apriyoni</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Sharifha Cahya Azahra</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Anya Celina Stevlin</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Kharun Tri Khairunnisa</p>
                                    </div>
                                    <div class="member-item">
                                        <p class="text-gray-600 text-sm">• Salma Rusdiana</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
                <h2 class="text-2xl font-bold text-gray-800 mb-8">Hubungi TRI Jakarta</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <i class="fas fa-envelope text-green-600 text-2xl mb-3"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Email</h3>
                        <p class="text-gray-600">jakarta@tri.org.id</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <i class="fas fa-phone text-green-600 text-2xl mb-3"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Telepon</h3>
                        <p class="text-gray-600">+62 21 9876 5432</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <i class="fas fa-map-marker-alt text-green-600 text-2xl mb-3"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Alamat</h3>
                        <p class="text-gray-600">Jl. Sudirman No. 456, Jakarta</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Scripts for AOS animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
</script>
