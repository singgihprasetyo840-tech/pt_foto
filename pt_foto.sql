-- Database: pt_foto (complete)
CREATE DATABASE IF NOT EXISTS pt_foto;
USE pt_foto;

CREATE TABLE IF NOT EXISTS pengguna (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  level ENUM('admin','pekerja') NOT NULL DEFAULT 'pekerja'
);

CREATE TABLE IF NOT EXISTS foto_pekerjaan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT,
  nama_file VARCHAR(255),
  keterangan TEXT,
  tanggal_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS notifikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_from INT NULL,
  pesan VARCHAR(255) NOT NULL,
  url VARCHAR(255) DEFAULT NULL,
  is_read TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- sample users (admin + worker)
INSERT IGNORE INTO pengguna (username, password, level) VALUES
('admin', MD5('admin123'), 'admin'),
('budi', MD5('budi123'), 'pekerja'),
('ani', MD5('ani123'), 'pekerja');

-- sample data (no images included)
INSERT INTO foto_pekerjaan (id_pengguna, nama_file, keterangan) VALUES
(2, 'sample1.jpg', 'Pengecekan instalasi listrik'),
(3, 'sample2.jpg', 'Perbaikan AC ruang kantor');
