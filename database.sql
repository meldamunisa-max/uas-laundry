CREATE DATABASE IF NOT EXISTS uas_laundry;
USE uas_laundry;

CREATE TABLE petugas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL UNIQUE,
  alamat VARCHAR(255) NOT NULL
);

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL,
  berat DECIMAL(5,2) NOT NULL,
  paket ENUM('reguler','kilat') NOT NULL,
  catatan TEXT,
  kategori ENUM('biasa','noda','rawan_luntur') NOT NULL DEFAULT 'biasa',
  saran_ai VARCHAR(255) NULL,
  status ENUM('diterima','dicuci','disetrika','siap','diambil','batal') NOT NULL DEFAULT 'diterima',
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id)
);