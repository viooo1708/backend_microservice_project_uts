-- ✅ Buat database
CREATE DATABASE IF NOT EXISTS db_karyawan;
USE db_karyawan;

-- ✅ Tabel Pegawai
CREATE TABLE IF NOT EXISTS tb_pegawai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  jabatan VARCHAR(100),
  tgl_masuk DATE,
  gaji_bulanan INT,
  alamat VARCHAR(255),
  no_telepon VARCHAR(50),
  email VARCHAR(100),
  status_kerja VARCHAR(50)
);

INSERT INTO tb_pegawai (nama, jabatan, tgl_masuk, gaji_bulanan, alamat, no_telepon, email, status_kerja)
VALUES
('Budi Santoso', 'Staff', '2023-02-15', 4000000, 'Jl. Mawar No.1', '08123456789', 'budi@example.com', 'Aktif'),
('Ani Rahmawati', 'Manager', '2022-08-10', 8000000, 'Jl. Melati No.3', '08234567890', 'ani@example.com', 'Aktif');

-- ✅ Tabel User (Login & Register)
CREATE TABLE IF NOT EXISTS tb_user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  nama_lengkap VARCHAR(100)
);

-- ✅ Tambahkan user default admin
INSERT INTO tb_user (username, password, nama_lengkap)
VALUES ('admin', MD5('admin123'), 'Administrator');

-- ✅ Buat user MySQL khusus untuk PHP container
CREATE USER IF NOT EXISTS 'app_user'@'%' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON db_karyawan.* TO 'app_user'@'%';
FLUSH PRIVILEGES;
