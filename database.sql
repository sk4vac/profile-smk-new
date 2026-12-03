-- Database: smk_bnb_forum
CREATE DATABASE IF NOT EXISTS `smk_bnb_forum` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smk_bnb_forum`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `nis` VARCHAR(30) NOT NULL,
    `kelas` VARCHAR(30) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('siswa', 'admin') NOT NULL DEFAULT 'siswa',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_kategori` VARCHAR(60) NOT NULL,
    `slug` VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `articles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `category_id` INT NOT NULL,
    `judul` VARCHAR(200) NOT NULL,
    `konten` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_articles_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `comments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `article_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `komentar` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_comments_article` FOREIGN KEY (`article_id`) REFERENCES `articles`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Seed categories
INSERT INTO `categories` (`nama_kategori`, `slug`) VALUES
('Pengumuman', 'pengumuman'),
('Teknologi & RPL', 'teknologi-rpl'),
('Kegiatan OSIS', 'kegiatan-osis'),
('Prestasi Siswa', 'prestasi-siswa'),
('Opini & Edukasi', 'opini-edukasi');

-- Seed demo users (password: 'password123' hashed with bcrypt)
INSERT INTO `users` (`nama`, `nis`, `kelas`, `username`, `password`, `role`) VALUES
('Admin Sekolah', '000000', 'Staff', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi Santoso', '20240101', 'XI RPL 1', 'budi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa'),
('Siti Aminah', '20240102', 'XII TKJ 2', 'siti', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa');

-- Seed sample articles
INSERT INTO `articles` (`user_id`, `category_id`, `judul`, `konten`) VALUES
(1, 1, 'Selamat Datang di Forum Artikel SMK Bangun Nusa Bangsa',
'Halo seluruh siswa SMK Bangun Nusa Bangsa!\n\nWebsite forum ini dibuat sebagai wadah bagi seluruh siswa untuk berbagi ide, menulis artikel teknologi, laporan kegiatan ekstrakurikuler, maupun opini positif seputar dunia pendidikan dan kejuruan.\n\nSilakan login atau daftar menggunakan NIS dan kelas kalian untuk mulai menulis artikel dan berdiskusi secara sehat.'),
(2, 2, 'Tips Belajar PHP & MariaDB untuk Persiapan UKK RPL',
'Halo teman-teman kelas XI dan XII RPL!\n\nMenjelang Uji Kompetensi Keahlian (UKK), ada beberapa hal dasar yang wajib kita kuasai:\n1. Memahami relasi tabel (Primary Key & Foreign Key) di MariaDB.\n2. Menggunakan PDO dengan Prepared Statements agar aman dari SQL Injection.\n3. Membiasakan sanitasi output dengan htmlspecialchars() untuk mencegah XSS.\n\nSemangat belajar dan jangan ragu bertanya di kolom komentar!'),
(3, 3, 'Persiapan Lomba Kebersihan Kelas & Pentas Seni Semester Genap',
'OSIS SMK Bangun Nusa Bangsa akan mengadakan lomba kebersihan kelas sekaligus pentas seni pada akhir bulan ini.\n\nSetiap kelas diharapkan menyiapkan perwakilan maksimal 2 penampilan dan menjaga kerapian taman kelas masing-masing. Mari kita sukseskan bersama!');

-- Seed sample comments
INSERT INTO `comments` (`article_id`, `user_id`, `komentar`) VALUES
(2, 3, 'Terima kasih tipsnya Budi! Sangat membantu buat persiapan UKK nanti.'),
(2, 1, 'Mantap, teruskan berbagi materi bermanfaat seperti ini ya.');
