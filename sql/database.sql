-- Create database
CREATE DATABASE IF NOT EXISTS barang_hilang_db;
USE barang_hilang_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default user (password: admin123)
-- Password hash untuk 'admin123' menggunakan password_hash()
INSERT INTO users (username, password, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Create barang_hilang table
CREATE TABLE IF NOT EXISTS barang_hilang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_barang VARCHAR(100) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    tanggal_hilang DATE NOT NULL,
    deskripsi TEXT,
    status ENUM('Hilang', 'Ditemukan', 'Dalam Pencarian') DEFAULT 'Hilang',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO barang_hilang (nama_barang, lokasi, tanggal_hilang, deskripsi, status) VALUES
('Laptop ASUS ROG', 'Ruang Baca Perpustakaan', '2026-03-20', 'Laptop warna hitam dengan stiker anime', 'Hilang'),
('iPhone 13 Pro', 'Kantin Kampus', '2026-03-18', 'Warna gold, ada case transparan', 'Hilang'),
('Dompet Kulit', 'Parkiran Barat', '2026-03-15', 'Dompet warna coklat, berisi KTP dan ATM', 'Ditemukan'),
('Kacamata Ray-Ban', 'Ruang Kelas 301', '2026-03-10', 'Kacamata hitam dengan lensa gradasi', 'Dalam Pencarian'),
('Power Bank', 'Laboratorium Komputer', '2026-03-05', 'Power bank merk Xiaomi warna putih', 'Hilang'),
('Jam Tangan Smartwatch', 'Aula Serbaguna', '2026-03-01', 'Smartwatch Samsung Galaxy Watch', 'Ditemukan'),
('Headphone Sony', 'Mushola Kampus', '2026-02-28', 'Headphone wireless warna hitam', 'Hilang'),
('Buku Catatan', 'Ruang Baca', '2026-02-25', 'Buku catatan matematika sampul biru', 'Dalam Pencarian'),
('Flashdisk 64GB', 'Lab Bahasa', '2026-02-20', 'Flashdisk warna merah, isi data skripsi', 'Hilang'),
('Jaket Hoodie', 'Gym Center', '2026-02-15', 'Jaket hoodie warna abu-abu ukuran L', 'Ditemukan');