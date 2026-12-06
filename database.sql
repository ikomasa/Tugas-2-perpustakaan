CREATE DATABASE IF NOT EXISTS perpustakaan_db CHARACTER SET utf8mb4;
USE perpustakaan_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  tahun INT NOT NULL,
  stok INT NOT NULL DEFAULT 0
);

INSERT INTO buku (judul, penulis, tahun, stok) VALUES
('Belajar PHP Dasar','Andi Wijaya',2021,5),
('Pemrograman Web dengan PHP dan MySQL','Budi Santoso',2022,3),
('Basis Data untuk Pemula','Cantika Putri',2019,4),
('Algoritma dan Struktur Data','Dewi Lestari',2020,2),
('Java untuk Pemula','Eka Pratama',2023,6),
('Dasar-Dasar Pemrograman Web','Fajar Nugroho',2018,7),
('HTML dan CSS untuk Pemula','Gita Anggraini',2020,8),
('JavaScript Modern Praktis','Hendra Saputra',2022,5),
('Pemrograman Berorientasi Objek dengan PHP','Indah Permata',2021,6),
('Konsep dan Implementasi MySQL','Joko Susilo',2019,4),
('Sistem Informasi Manajemen','Kartika Dewi',2017,3),
('Analisis dan Perancangan Sistem Informasi','Lukman Hakim',2020,5),
('Rekayasa Perangkat Lunak','Maya Sari',2018,4),
('Jaringan Komputer Dasar','Nanda Prakoso',2016,6),
('Keamanan Sistem Informasi','Oka Wirawan',2023,3),
('Interaksi Manusia dan Komputer','Putu Ananda',2021,5),
('Desain UI/UX untuk Aplikasi Web','Ratna Kusuma',2022,4),
('Analisis Bisnis dan Data','Surya Adiputra',2024,6),
('Sistem Peramalan dengan Python','Tia Maharani',2023,2),
('Pengantar Basis Data Relasional','Udin Hermawan',2015,5),
('Algoritma Pemrograman dengan Java','Vina Oktaviani',2019,7),
('Pemrograman Berorientasi Objek dengan Java','Wayan Suardana',2021,6),
('Manajemen Proyek Teknologi Informasi','Xaverius Putra',2020,3),
('Pengembangan Sistem Backend','Yoga Pratama',2024,8),
('Pengantar Kecerdasan Buatan','Zahra Amelia',2025,4);
