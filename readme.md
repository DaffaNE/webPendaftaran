# Portal Web Teman Relawan Indonesia

## Gambaran Umum Proyek
Aplikasi web ini berfungsi sebagai portal web resmi Teman Relawan Indonesia (TRI), sebuah organisasi komunitas yang berfokus pada pengabdian sosial, pendidikan, dan pengembangan pemuda di berbagai wilayah Indonesia.

## Tujuan Proyek
- Mengembangkan aplikasi web full-stack dengan antarmuka pengguna dan admin
- Mengimplementasikan sistem autentikasi dan manajemen data yang aman
- Menciptakan sistem rekrutmen relawan yang terintegrasi
- Membangun platform manajemen acara yang handal
- Menyediakan kemampuan pengelolaan cabang daerah

## Arsitektur Teknis

### Komponen Frontend
- Halaman beranda responsif dengan UI/UX modern
- Formulir pendaftaran dinamis dengan validasi
- Galeri dan dokumentasi acara interaktif
- Halaman cabang daerah (Bandung, Jakarta, Palembang)
- Pengecekan status formulir secara real-time
- Sistem navigasi dinamis

### Fitur Backend
- Arsitektur RESTful API
- Sistem autentikasi yang aman
- Manajemen migrasi database
- Fungsionalitas unggah gambar
- Sistem manajemen kontak
- Sistem manajemen acara

## Teknologi yang Digunakan
- **Frontend:**
  - PHP 7.4+
  - HTML5/CSS3
  - JavaScript (ES6+)
  - Tailwind CSS
  - Font Awesome Icons
- **Backend:**
  - Arsitektur PHP OOP
  - Database MySQL
  - Desain RESTful API
- **Alat Pengembangan:**
  - XAMPP (Apache, MySQL)
  - Git Version Control
  - VS Code IDE

## Struktur Proyek
```
webPendaftaran/
├── admin/           # Dashboard dan manajemen admin
├── api/             # Endpoint RESTful API
├── classes/         # Definisi kelas PHP
├── config/          # File konfigurasi
├── database/        # Migrasi dan skema database
├── frontEnd/        # Komponen antarmuka pengguna
│   ├── assets/      # Sumber daya statis
│   ├── halaman/     # Template halaman
│   └── javascript/  # Script sisi klien
└── tests/           # Pengujian unit dan integrasi
```

## Instalasi & Pengaturan
1. Clone repositori
2. Konfigurasi lingkungan XAMPP
3. Import skema database dari `database/teman_relawan.sql`
4. Konfigurasi koneksi database di `config/config.php`
5. Jalankan migrasi: `php migrate.php`

## Pengujian
- Pengujian unit tersedia di direktori `tests/`
- Menjalankan pengujian menggunakan PHPUnit
- Dokumentasi pengujian endpoint API tersedia

## Fitur Keamanan
- Hash kata sandi
- Manajemen sesi
- Validasi input
- Perlindungan XSS
- Perlindungan CSRF

## Dokumentasi
- Dokumentasi API di direktori `api/`
- Skema database di `database/`
- Panduan migrasi di `MIGRATION.md`

## Kontributor
- Pengembang: [Nama Anda]
- Dosen Pembimbing: [Nama Pembimbing]
- Institusi: [Nama Universitas Anda]

---

