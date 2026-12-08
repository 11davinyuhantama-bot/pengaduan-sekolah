-- Sistem Pengaduan Layanan Sekolah
-- Impor melalui phpMyAdmin atau: mysql -u root < database/pengaduan_sekolah.sql
CREATE DATABASE IF NOT EXISTS pengaduan_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pengaduan_sekolah;

CREATE TABLE IF NOT EXISTS users (
  id INT NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('pelapor','petugas','admin') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS categories (
  id INT NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS complaints (
  id INT NOT NULL AUTO_INCREMENT,
  nomor_pengaduan VARCHAR(30) NOT NULL,
  user_id INT NOT NULL,
  category_id INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  tanggal TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  PRIMARY KEY (id), UNIQUE KEY nomor_pengaduan (nomor_pengaduan),
  KEY user_id (user_id), KEY category_id (category_id),
  CONSTRAINT complaints_user_fk FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT complaints_category_fk FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO categories (id,nama_kategori) VALUES
(1,'Fasilitas Sekolah'),(2,'Kebersihan'),(3,'Pelayanan Administrasi'),
(4,'Pembelajaran'),(5,'Sarana dan Prasarana'),(6,'Lainnya');

-- Password demo: admin123, petugas123, pelapor123
-- Hash dibuat dengan PHP password_hash (bcrypt).
INSERT IGNORE INTO users (nama,username,password,role) VALUES
('Administrator','admin','$2y$10$MVoFSe6KHJV5Abo/6Ljudue2Dge1T4FEst9PCyVhQuOmnev0E8YVW','admin'),
('Petugas Sekolah','petugas','$2y$10$mxMAGrq/BZufDLiKqC.Ej.G0Dccia3Co0IlqeSQUL5fsRqpMkwpmG','petugas'),
('Siswa Pelapor','pelapor','$2y$10$xu2vHeWPENo.AIsZWJrSDuOm3TcXfiCx5.rQmpEogR8Hv3X7p.El6','pelapor');
