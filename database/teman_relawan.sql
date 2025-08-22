-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2025 at 08:30 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `teman_relawan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `role` enum('admin','super_admin') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`, `nama_lengkap`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$0enI1AScoKbS2.WAPIwxTeGfELbytGFz4BADrhH4UapJ2kNb8j/Le', 'admin@temanrelawan.id', 'Administrator', 'super_admin', '2025-08-20 03:49:08', '2025-08-20 03:59:05');

-- --------------------------------------------------------

--
-- Table structure for table `application_logs`
--

CREATE TABLE `application_logs` (
  `id` int(11) NOT NULL,
  `pendaftar_uuid` varchar(36) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `application_logs`
--

INSERT INTO `application_logs` (`id`, `pendaftar_uuid`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 'answers_submitted', 'Submitted answers for department: sosial', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-20 11:42:05'),
(2, NULL, 'answers_submitted', 'Submitted answers for department: pendidikan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-20 12:06:33'),
(3, NULL, 'answers_submitted', 'Submitted answers for department: sosial', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-20 12:14:03'),
(4, NULL, 'answers_submitted', 'Submitted answers for department: pendidikan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-20 12:17:11'),
(5, NULL, 'answers_submitted', 'Submitted answers for department: sosial', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-21 04:45:36'),
(6, '3cb503c2-e24d-45f1-97a6-383df0e2fc46', 'answers_submitted', 'Submitted answers for department: sosial', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 05:27:15');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `uuid` varchar(36) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `uuid`, `name`, `email`, `whatsapp`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(5, 'ab714075-d54f-4b0e-b479-8d96a59f489a', 'Kuda', 'kuda@gmail.com', '62878-7725-0304', 'test apalah ini', 0, '2025-08-20 17:21:29', '2025-08-22 05:54:42');

-- --------------------------------------------------------

--
-- Table structure for table `departemen`
--

CREATE TABLE `departemen` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departemen`
--

INSERT INTO `departemen` (`id`, `kode`, `nama`, `deskripsi`, `aktif`, `created_at`) VALUES
(1, 'sosial', 'Sosial', 'Departemen yang menangani kegiatan sosial kemasyarakatan', 1, '2025-08-20 03:49:09'),
(2, 'pendidikan', 'Pendidikan', 'Departemen yang menangani kegiatan pendidikan dan pelatihan', 1, '2025-08-20 03:49:09'),
(3, 'medinfo', 'Media & Informasi', 'Departemen yang menangani media dan informasi', 1, '2025-08-20 03:49:09'),
(4, 'topman', 'Topografi & Manajemen', 'Departemen yang menangani topografi dan manajemen', 1, '2025-08-20 03:49:09');

-- --------------------------------------------------------

--
-- Table structure for table `departemen_questions`
--

CREATE TABLE `departemen_questions` (
  `id` int(11) NOT NULL,
  `departemen_kode` varchar(20) NOT NULL,
  `question_text` text NOT NULL,
  `question_order` int(11) NOT NULL DEFAULT 1,
  `is_required` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departemen_questions`
--

INSERT INTO `departemen_questions` (`id`, `departemen_kode`, `question_text`, `question_order`, `is_required`, `created_at`, `updated_at`) VALUES
(1, 'sosial', 'Mengapa kamu tertarik bergabung dengan departemen sosial?', 1, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(2, 'sosial', 'Apa pengalamanmu dalam kegiatan sosial sebelumnya?', 2, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(3, 'sosial', 'Bagaimana cara kamu menangani situasi yang sensitif di lapangan (misalnya membantu warga kurang mampu)?', 3, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(4, 'sosial', 'Apakah kamu bersedia turun langsung ke lapangan dalam berbagai kondisi?', 4, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(5, 'sosial', 'Apa menurutmu peran penting departemen sosial dalam organisasi ini?', 5, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(6, 'sosial', 'Jika diberi tugas mendadak di hari H, bagaimana kamu menanggapinya?', 6, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(7, 'pendidikan', 'Mengapa kamu tertarik dengan kegiatan pendidikan di komunitas?', 1, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(8, 'pendidikan', 'Apakah kamu memiliki pengalaman mengajar atau membimbing anak-anak atau remaja?', 2, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(9, 'pendidikan', 'Materi apa yang paling kamu kuasai dan ingin kamu bagikan ke peserta kegiatan belajar?', 3, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(10, 'pendidikan', 'Bagaimana cara kamu mengatasi peserta yang kurang fokus saat kegiatan belajar berlangsung?', 4, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(11, 'pendidikan', 'Apakah kamu bersedia membuat modul atau materi edukatif?', 5, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(12, 'pendidikan', 'Ide kegiatan edukatif apa yang ingin kamu jalankan jika terpilih?', 6, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(13, 'medinfo', 'Apa pengalamanmu dalam bidang desain, penulisan, atau media sosial?', 1, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(14, 'medinfo', 'Software atau platform desain/penulisan apa yang biasa kamu gunakan?', 2, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(15, 'medinfo', 'Buat satu caption singkat untuk promosi event relawan (maks. 2 kalimat)', 3, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(16, 'medinfo', 'Apakah kamu bersedia bekerja di balik layar dan tetap aktif saat event berlangsung?', 4, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(17, 'medinfo', 'Apakah kamu mampu membuat konten dalam waktu singkat saat dibutuhkan?', 5, 1, '2025-08-20 11:23:50', '2025-08-20 11:23:50'),
(18, 'medinfo', 'Jika harus bekerja sama dengan tim lain untuk publikasi, bagaimana caramu berkoordinasi?', 6, 1, '2025-08-20 11:23:51', '2025-08-20 11:23:51'),
(19, 'topman', 'Apa motivasi kamu bergabung di departemen topman?', 1, 1, '2025-08-20 11:23:51', '2025-08-20 11:23:51'),
(20, 'topman', 'Bagaimana cara kamu mengatur tim dalam situasi deadline ketat?', 2, 1, '2025-08-20 11:23:51', '2025-08-20 11:23:51'),
(21, 'topman', 'Pernahkah kamu menjadi koordinator atau penanggung jawab suatu kegiatan? Ceritakan singkat.', 3, 1, '2025-08-20 11:23:51', '2025-08-20 11:23:51'),
(22, 'topman', 'Bagaimana kamu mengatasi konflik antaranggota dalam sebuah tim?', 4, 1, '2025-08-20 11:23:51', '2025-08-20 11:23:51'),
(23, 'topman', 'Apa yang kamu pahami tentang leadership yang efektif dalam organisasi relawan?', 5, 1, '2025-08-20 11:23:51', '2025-08-20 11:23:51'),
(24, 'topman', 'Jika harus mengatur jadwal kegiatan mendadak, apa langkah pertama yang kamu lakukan?', 6, 1, '2025-08-20 11:23:51', '2025-08-20 11:23:51');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `uuid` varchar(36) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `image_path` varchar(255) DEFAULT NULL COMMENT 'Path to uploaded image file relative to uploads/imgEvent/',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `uuid`, `title`, `description`, `location`, `start_date`, `end_date`, `status`, `image_path`, `created_at`, `updated_at`) VALUES
(8, 'a44c6a91-b6f9-4048-b124-b866c6079509', 'Pengabdian Ramadhan', 'Event yang didedikasikan  untuk bulan ramadhan', 'Jakarta', '2025-08-04 11:30:00', '2025-08-21 11:30:00', 'published', 'event_68a7ff28ac410_1755840296.jpg', '2025-08-21 04:30:20', '2025-08-22 05:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `uuid` varchar(36) NOT NULL,
  `namaPendaftar` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `jabatan` text DEFAULT NULL,
  `noWhatsapp` varchar(20) NOT NULL,
  `usia` int(11) NOT NULL,
  `domisili` varchar(255) NOT NULL,
  `departemen` enum('sosial','pendidikan','medinfo','topman') NOT NULL,
  `event_uuid` varchar(36) DEFAULT NULL,
  `motivasi` text DEFAULT NULL COMMENT 'Motivasi bergabung dengan organisasi',
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','submitted','reviewing','approved','rejected','interview') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `departemen_answers` text DEFAULT NULL COMMENT 'JSON string containing answers to department-specific questions'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendaftar`
--

INSERT INTO `pendaftar` (`uuid`, `namaPendaftar`, `email`, `jabatan`, `noWhatsapp`, `usia`, `domisili`, `departemen`, `event_uuid`, `motivasi`, `tanggal_daftar`, `status`, `created_at`, `updated_at`, `departemen_answers`) VALUES
('3cb503c2-e24d-45f1-97a6-383df0e2fc46', 'Azzam Test Pendaftaran', 'azzam@gmail.com', 'koordinator', '6287877250304', 24, 'Dki Jakarta, Jakarta Selatan', 'sosial', 'a44c6a91-b6f9-4048-b124-b866c6079509', 'Ingin bergabung test', '2025-08-22 05:26:59', 'pending', '2025-08-22 05:26:59', '2025-08-22 18:04:42', 'Q1: test desrkripsi bergabung\n\nQ2: test desrkripsi bergabung\n\nQ3: test desrkripsi bergabung\n\nQ4: test desrkripsi bergabung\n\nQ5: test desrkripsi bergabung\n\nQ6: test desrkripsi bergabung');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar_answers`
--

CREATE TABLE `pendaftar_answers` (
  `id` int(11) NOT NULL,
  `pendaftar_uuid` varchar(36) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendaftar_answers`
--

INSERT INTO `pendaftar_answers` (`id`, `pendaftar_uuid`, `question_id`, `answer_text`, `created_at`, `updated_at`) VALUES
(40, '3cb503c2-e24d-45f1-97a6-383df0e2fc46', 1, 'test desrkripsi bergabung', '2025-08-22 05:27:14', '2025-08-22 05:27:14'),
(41, '3cb503c2-e24d-45f1-97a6-383df0e2fc46', 2, 'test desrkripsi bergabung', '2025-08-22 05:27:14', '2025-08-22 05:27:14'),
(42, '3cb503c2-e24d-45f1-97a6-383df0e2fc46', 3, 'test desrkripsi bergabung', '2025-08-22 05:27:14', '2025-08-22 05:27:14'),
(43, '3cb503c2-e24d-45f1-97a6-383df0e2fc46', 4, 'test desrkripsi bergabung', '2025-08-22 05:27:15', '2025-08-22 05:27:15'),
(44, '3cb503c2-e24d-45f1-97a6-383df0e2fc46', 5, 'test desrkripsi bergabung', '2025-08-22 05:27:15', '2025-08-22 05:27:15'),
(45, '3cb503c2-e24d-45f1-97a6-383df0e2fc46', 6, 'test desrkripsi bergabung', '2025-08-22 05:27:15', '2025-08-22 05:27:15');

-- --------------------------------------------------------

--
-- Stand-in structure for view `pendaftar_complete`
-- (See below for the actual view)
--
CREATE TABLE `pendaftar_complete` (
`uuid` varchar(36)
,`namaPendaftar` varchar(255)
,`email` varchar(255)
,`jabatan` text
,`noWhatsapp` varchar(20)
,`usia` int(11)
,`domisili` varchar(255)
,`departemen` enum('sosial','pendidikan','medinfo','topman')
,`event_uuid` varchar(36)
,`motivasi` text
,`tanggal_daftar` timestamp
,`status` enum('pending','submitted','reviewing','approved','rejected','interview')
,`created_at` timestamp
,`updated_at` timestamp
,`departemen_answers` text
,`departemen_nama` varchar(100)
,`departemen_deskripsi` text
,`event_title` varchar(200)
,`event_description` text
,`event_location` varchar(200)
,`event_start_date` datetime
,`event_end_date` datetime
,`event_status` enum('draft','published','archived')
,`questions_and_answers` mediumtext
);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text DEFAULT NULL,
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure for view `pendaftar_complete`
--
DROP TABLE IF EXISTS `pendaftar_complete`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `pendaftar_complete`  AS SELECT `p`.`uuid` AS `uuid`, `p`.`namaPendaftar` AS `namaPendaftar`, `p`.`email` AS `email`, `p`.`jabatan` AS `jabatan`, `p`.`noWhatsapp` AS `noWhatsapp`, `p`.`usia` AS `usia`, `p`.`domisili` AS `domisili`, `p`.`departemen` AS `departemen`, `p`.`event_uuid` AS `event_uuid`, `p`.`motivasi` AS `motivasi`, `p`.`tanggal_daftar` AS `tanggal_daftar`, `p`.`status` AS `status`, `p`.`created_at` AS `created_at`, `p`.`updated_at` AS `updated_at`, `p`.`departemen_answers` AS `departemen_answers`, `d`.`nama` AS `departemen_nama`, `d`.`deskripsi` AS `departemen_deskripsi`, `e`.`title` AS `event_title`, `e`.`description` AS `event_description`, `e`.`location` AS `event_location`, `e`.`start_date` AS `event_start_date`, `e`.`end_date` AS `event_end_date`, `e`.`status` AS `event_status`, group_concat(concat(`dq`.`question_order`,':',`dq`.`question_text`,'|',coalesce(`pa`.`answer_text`,'')) order by `dq`.`question_order` ASC separator ';;') AS `questions_and_answers` FROM ((((`pendaftar` `p` left join `departemen` `d` on(`p`.`departemen` = `d`.`kode`)) left join `events` `e` on(`p`.`event_uuid` = `e`.`uuid`)) left join `departemen_questions` `dq` on(`d`.`kode` = `dq`.`departemen_kode`)) left join `pendaftar_answers` `pa` on(`p`.`uuid` = `pa`.`pendaftar_uuid` and `dq`.`id` = `pa`.`question_id`)) GROUP BY `p`.`uuid` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `application_logs`
--
ALTER TABLE `application_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_logs_pendaftar` (`pendaftar_uuid`),
  ADD KEY `idx_logs_action` (`action`),
  ADD KEY `idx_logs_created` (`created_at`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD KEY `idx_uuid` (`uuid`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `departemen`
--
ALTER TABLE `departemen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `departemen_questions`
--
ALTER TABLE `departemen_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_dept_order` (`departemen_kode`,`question_order`),
  ADD KEY `idx_dept_questions_kode` (`departemen_kode`),
  ADD KEY `idx_dept_questions_order` (`question_order`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD KEY `idx_uuid` (`uuid`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_start_date` (`start_date`);

--
-- Indexes for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD PRIMARY KEY (`uuid`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_pendaftar_email` (`email`),
  ADD KEY `idx_pendaftar_departemen` (`departemen`),
  ADD KEY `idx_pendaftar_status` (`status`),
  ADD KEY `idx_pendaftar_tanggal` (`tanggal_daftar`),
  ADD KEY `idx_pendaftar_event_uuid` (`event_uuid`);

--
-- Indexes for table `pendaftar_answers`
--
ALTER TABLE `pendaftar_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_pendaftar_question` (`pendaftar_uuid`,`question_id`),
  ADD KEY `idx_pendaftar_answers_uuid` (`pendaftar_uuid`),
  ADD KEY `idx_pendaftar_answers_question` (`question_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sessions_user_id` (`user_id`),
  ADD KEY `idx_sessions_last_activity` (`last_activity`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `application_logs`
--
ALTER TABLE `application_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `departemen`
--
ALTER TABLE `departemen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `departemen_questions`
--
ALTER TABLE `departemen_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pendaftar_answers`
--
ALTER TABLE `pendaftar_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `application_logs`
--
ALTER TABLE `application_logs`
  ADD CONSTRAINT `application_logs_ibfk_1` FOREIGN KEY (`pendaftar_uuid`) REFERENCES `pendaftar` (`uuid`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `departemen_questions`
--
ALTER TABLE `departemen_questions`
  ADD CONSTRAINT `departemen_questions_ibfk_1` FOREIGN KEY (`departemen_kode`) REFERENCES `departemen` (`kode`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD CONSTRAINT `fk_pendaftar_event_uuid` FOREIGN KEY (`event_uuid`) REFERENCES `events` (`uuid`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pendaftar_answers`
--
ALTER TABLE `pendaftar_answers`
  ADD CONSTRAINT `pendaftar_answers_ibfk_1` FOREIGN KEY (`pendaftar_uuid`) REFERENCES `pendaftar` (`uuid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pendaftar_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `departemen_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
