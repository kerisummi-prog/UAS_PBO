CREATE DATABASE IF NOT EXISTS db_pbo_bioskop CHARACTER SET utf8mb4;
USE db_pbo_bioskop;
CREATE TABLE IF NOT EXISTS film (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE,
  genre VARCHAR(80) NOT NULL,
  durasi INT UNSIGNED NOT NULL,
  foto VARCHAR(100) NULL
);
CREATE TABLE IF NOT EXISTS studio (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE,
  kapasitas INT UNSIGNED NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'tersedia'
);
CREATE TABLE IF NOT EXISTS jadwal (
  id INT AUTO_INCREMENT PRIMARY KEY,
  film_id INT NOT NULL,
  studio_id INT NOT NULL,
  tanggal DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (film_id) REFERENCES film(id),
  FOREIGN KEY (studio_id) REFERENCES studio(id)
);
INSERT IGNORE INTO film (id,nama,genre,durasi) VALUES (1,'Petualangan Senja','Drama',120);
INSERT INTO studio (nama,kapasitas) VALUES ('Studio 1',30),('Studio 2',40),('Studio 3',50),('Studio 4',60)
  ON DUPLICATE KEY UPDATE kapasitas=VALUES(kapasitas);
