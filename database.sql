-- Sistem Informasi Jurnal Mengajar dan Absensi Siswa
-- Database: sistem_informasi_sekolah

CREATE DATABASE IF NOT EXISTS sistem_informasi_sekolah;
USE sistem_informasi_sekolah;

-- Tabel guru
CREATE TABLE IF NOT EXISTS guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_guru VARCHAR(100) NOT NULL,
    mata_pelajaran VARCHAR(100) NOT NULL
);

-- Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_siswa VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL
);

-- Tabel jurnal_mengajar
CREATE TABLE IF NOT EXISTS jurnal_mengajar (
    id_jurnal INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT NOT NULL,
    tanggal DATE NOT NULL,
    pertemuan_ke INT NOT NULL,
    materi TEXT NOT NULL,
    metode TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE
);

-- Tabel absensi
CREATE TABLE IF NOT EXISTS absensi (
    id_absensi INT AUTO_INCREMENT PRIMARY KEY,
    id_jurnal INT NOT NULL,
    tanggal DATE NOT NULL,
    pertemuan_ke INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_jurnal) REFERENCES jurnal_mengajar(id_jurnal) ON DELETE CASCADE
);

-- Tabel detail_absensi
CREATE TABLE IF NOT EXISTS detail_absensi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_absensi INT NOT NULL,
    id_siswa INT NOT NULL,
    status ENUM('hadir', 'sakit', 'izin', 'alpa') NOT NULL,
    FOREIGN KEY (id_absensi) REFERENCES absensi(id_absensi) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

-- Tabel materi
CREATE TABLE IF NOT EXISTS materi (
    id_materi INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT NOT NULL,
    judul_materi VARCHAR(255) NOT NULL,
    file_materi VARCHAR(255),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE
);

-- Tabel tugas
CREATE TABLE IF NOT EXISTS tugas (
    id_tugas INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT NOT NULL,
    judul_tugas VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    deadline DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE
);

-- Tabel pengumpulan_tugas
CREATE TABLE IF NOT EXISTS pengumpulan_tugas (
    id_pengumpulan INT AUTO_INCREMENT PRIMARY KEY,
    id_tugas INT NOT NULL,
    id_siswa INT NOT NULL,
    file_tugas VARCHAR(255),
    tanggal_kumpul TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    nilai DECIMAL(5,2),
    FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    UNIQUE KEY unique_tugas_siswa (id_tugas, id_siswa)
);

-- Insert data sample guru
INSERT INTO guru (username, password, nama_guru, mata_pelajaran) VALUES 
('farhan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Farhan', 'TIK');

-- Insert data sample siswa
INSERT INTO siswa (username, password, nama_siswa, kelas) VALUES 
('isep', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'isep', 'XII TIK'),
('rifki', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'rifki', 'XII TIK'),
('lifis', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lifis', 'XII TIK');

-- Insert sample jurnal
INSERT INTO jurnal_mengajar (id_guru, tanggal, pertemuan_ke, materi, metode) VALUES 
(1, '2024-11-14', 1, 'Pengenalan Sistem Informasi', 'Ceramah dan Diskusi'),
(1, '2024-11-15', 2, 'Database dan SQL Dasar', 'Praktikum dan Demonstrasi');

-- Insert sample absensi
INSERT INTO absensi (id_jurnal, tanggal, pertemuan_ke) VALUES 
(1, '2024-11-14', 1),
(2, '2024-11-15', 2);

-- Insert sample detail absensi
INSERT INTO detail_absensi (id_absensi, id_siswa, status) VALUES 
(1, 1, 'hadir'), (1, 2, 'hadir'), (1, 3, 'sakit'),
(2, 1, 'hadir'), (2, 2, 'izin'), (2, 3, 'hadir');

-- Insert sample materi
INSERT INTO materi (id_guru, judul_materi, file_materi, deskripsi) VALUES 
(1, 'Pengenalan PHP', 'php_dasar.pdf', 'Materi dasar pemrograman PHP'),
(1, 'Database MySQL', 'mysql_guide.pdf', 'Panduan penggunaan MySQL');

-- Insert sample tugas
INSERT INTO tugas (id_guru, judul_tugas, deskripsi, deadline) VALUES 
(1, 'Tugas PHP Dasar', 'Buat program sederhana menggunakan PHP', '2024-12-01 23:59:00'),
(1, 'Tugas Database', 'Buat database untuk sistem informasi', '2024-12-10 23:59:00');