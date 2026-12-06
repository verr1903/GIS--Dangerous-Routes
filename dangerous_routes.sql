-- Dangerous Routes Database Export
-- Database: dangerous_routes
-- Generated: 2026-12-06 06:36:31

CREATE DATABASE IF NOT EXISTS `dangerous_routes` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dangerous_routes`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `kecelakaan`;
CREATE TABLE `kecelakaan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `X` float DEFAULT NULL,
  `Y` float DEFAULT NULL,
  `Nama_Tempa` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Alamat` text COLLATE utf8mb4_general_ci,
  `kecamatan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '-',
  `tingkat_rawan` enum('Tinggi','Sedang','Rendah') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Sedang',
  `Foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('0', '101.431', '0.566653', 'Simpang Tegal Sari', 'Jl. Yos Sudarso 100, Limbungan Baru, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'Rumbai Pesisir', 'Tinggi', 'image/foto1.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('1', '101.43', '0.569215', 'Simpang 4 Lampu Merah Umban Sari', 'Jl. Yos Sudarso Umban Sari, Kec. Rumbai, Kota Pekanbaru, Riau 28266', 'Rumbai', 'Tinggi', 'image/foto2.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('2', '101.429', '0.5752', 'Halte Rumbai', 'Lembah Damai, Rumbai Pesisir, Pekanbaru City, Riau 28266', 'Rumbai Pesisir', 'Rendah', 'image/foto3.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('3', '101.435', '0.56933', 'Simpang Samping kuburan', 'Lembah Damai, Rumbai Pesisir, Pekanbaru City, Riau 28266', 'Rumbai Pesisir', 'Rendah', 'image/foto4.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('4', '101.447', '0.570733', 'Bundaran Chevron', 'Jl. Sembilang, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'Rumbai Pesisir', 'Sedang', 'image/foto5.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('5', '101.447', '0.570733', 'Lampu Merah Jalan Sekolah', 'Simpang Jalan Kayangan Pekanbaru, HC6X+6V2, Limbungan, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'Rumbai Pesisir', 'Sedang', 'image/foto6.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('6', '101.457', '0.513205', 'Simpang Polda', 'Jl. Ronggo Warsito, Cinta Raja, Kec. Sail, Kota Pekanbaru, Riau 28127', 'Sail', 'Tinggi', 'image/foto7.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('7', '101.455', '0.495406', 'Depan DPRD', 'Jl. Jend. Sudirman, Tengkerang Sel., Kec. Bukit Raya, Kota Pekanbaru, Riau 28128', 'Bukit Raya', 'Tinggi', 'image/foto8.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('8', '101.424', '0.603234', 'Simpang Bingung', 'Rumbai Bukit, Rumbai, Pekanbaru City, Riau 28265', 'Rumbai', 'Sedang', 'image/foto9.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('9', '101.454', '0.471395', 'Simpang Bandara', 'Pekanbaru, Simpang Tiga, Bukit Raya, Pekanbaru City, Riau 28288', 'Bukit Raya', 'Tinggi', 'image/foto10.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('10', '101.452', '0.461089', 'Simpang Pahlawan Kerja', 'Jl. Pahlawan Kerja, Simpang Tiga, Kec. Bukit Raya, Kota Pekanbaru, Riau 28288', 'Bukit Raya', 'Sedang', 'image/foto11.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('11', '101.412', '0.57239', 'Tikungan Palas', 'Jl. Palas Mekar, Umban Sari, Kec. Rumbai, Kota Pekanbaru, Riau 28266', 'Rumbai', 'Sedang', 'image/foto12.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('12', '101.397', '0.583331', 'Simpang Sakinah', 'Jl. Palas Mekar, Kec. Rumbai, Kota Pekanbaru, Riau 28265', 'Rumbai', 'Rendah', 'image/foto13.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('13', '101.426', '0.463805', 'Simpang Lanud', 'Jl. Songai, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28289', 'Marpoyan Damai', 'Sedang', 'image/foto14.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('14', '101.421', '0.535123', 'Simpang Riau - Kayu Manis', 'Jl. Riau 51,Air Hitam, Kec. Payung Sekaki, Kota Pekanbaru, Riau 28291', 'Payung Sekaki', 'Sedang', 'image/foto15.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('15', '101.433', '0.559133', 'Simpang Sekolah - Hawaii', 'Jl. Yos Sudarso No.217, Limbungan Baru, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'Rumbai Pesisir', 'Sedang', 'image/foto16.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('16', '101.445', '0.443517', 'Simpang Pahlawan Kerja- Kartama', 'Jl. Kartama, Perhentian Marpoyan, Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28284', 'Marpoyan Damai', 'Sedang', 'image/foto17.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('17', '101.418', '0.463896', 'Simpang 4 Pasar Pagi Arengka', 'Jl. Soekarno - Hatta, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28289', 'Marpoyan Damai', 'Tinggi', 'image/foto18.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('18', '101.368', '0.464372', 'Simpang 4 Panam- Rimbo Panjang', 'Jl. HR. Soebrantas 12, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'Tampan', 'Tinggi', 'image/foto19.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('19', '101.395', '0.487765', 'Simpang Masuk Stadion Utama', 'Jl. SM Amin, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28292', 'Tampan', 'Sedang', 'image/foto20.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('20', '101.42', '0.51714', 'Simpang 4 soekarno hatta - durian', 'Pekanbaru, Labuh Baru Barat, Payung Sekaki, Pekanbaru City, Riau 28292', 'Payung Sekaki', 'Tinggi', 'image/foto21.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('21', '101.42', '0.535083', 'Simpang Riau - Soekarno Hatta', 'Jl. Riau 128, Air Hitam, Kec. Payung Sekaki, Kota Pekanbaru, Riau 28291', 'Payung Sekaki', 'Tinggi', 'image/foto22.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('22', '101.433', '0.559133', 'Simpang Arifin Achmad', 'Jl. Arifin Ahmad, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28288', 'Marpoyan Damai', 'Tinggi', 'image/foto23.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('23', '101.379', '0.46426', 'Simpang Depan Unri', 'Jl. HR Soebrantas, Tuah Karya, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'Tampan', 'Tinggi', 'image/foto24.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('24', '101.376', '0.479263', 'Jalan Bangau Sakti', 'Jl. Bangau Sakti, RT.005/RW.010, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'Tampan', 'Rendah', 'image/foto25.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('25', '101.372', '0.489885', 'Simpang 4 Naga Sakti', 'Jl. Melati ,Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28292', 'Tampan', 'Sedang', 'image/foto26.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('26', '101.365', '0.480937', 'Simpang 4 Melati', 'Jl. Melati 1-3, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28291', 'Tampan', 'Rendah', 'image/foto27.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('27', '101.368', '0.464342', 'Simpang 4 Jalan Raya Pekanbaru-Bankinang', 'Jl. Ke Bangkinang, Tuah Karya, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'Tampan', 'Tinggi', 'image/foto28.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('28', '101.438', '0.423841', 'Arhanud Batalyon', 'Jl. Kaharuddin Nasution, Simpang Tiga, Kec. Bukit Raya, Kota Pekanbaru, Riau 28283', 'Bukit Raya', 'Sedang', 'image/foto29.png');
INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `kecamatan`, `tingkat_rawan`, `Foto`) VALUES ('29', '101.437', '0.480896', 'Simpang 3 Jalan Paus', 'Jl. Paus Ujung 8, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28289', 'Marpoyan Damai', 'Rendah', 'image/foto30.png');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `created_at`) VALUES ('1', 'admin', '$2y$10$LdTptZ16GCecLTdpIumdxOnVOlgnr4vvA0Dq6vuu9hBIN2ieCJVLq', 'admin', '2026-12-05 18:25:25');

DROP TABLE IF EXISTS `usulan_rawan`;
CREATE TABLE `usulan_rawan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nama_Tempa` varchar(255) NOT NULL,
  `X` double NOT NULL,
  `Y` double NOT NULL,
  `Alamat` text NOT NULL,
  `kecamatan` varchar(100) NOT NULL DEFAULT '-',
  `tingkat_rawan` enum('Tinggi','Sedang','Rendah') NOT NULL DEFAULT 'Sedang',
  `Foto` varchar(255) DEFAULT '',
  `nama_pengusul` varchar(100) NOT NULL DEFAULT 'Masyarakat',
  `keterangan` text,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

COMMIT;
