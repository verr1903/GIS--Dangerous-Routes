-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 05, 2026 at 06:14 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kelompok1`
--

-- --------------------------------------------------------

--
-- Table structure for table `kecelakaan`
--

CREATE TABLE `kecelakaan` (
  `id` int NOT NULL,
  `X` float DEFAULT NULL,
  `Y` float DEFAULT NULL,
  `Nama_Tempa` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Alamat` text COLLATE utf8mb4_general_ci,
  `Foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kecelakaan`
--

INSERT INTO `kecelakaan` (`id`, `X`, `Y`, `Nama_Tempa`, `Alamat`, `Foto`) VALUES
(0, 101.431, 0.566653, 'Simpang Tegal Sari', 'Jl. Yos Sudarso 100, Limbungan Baru, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'image/foto1.png'),
(1, 101.43, 0.569215, 'Simpang 4 Lampu Merah Umban Sari', 'Jl. Yos Sudarso Umban Sari, Kec. Rumbai, Kota Pekanbaru, Riau 28266', 'image/foto2.png'),
(2, 101.429, 0.5752, 'Halte Rumbai', 'Lembah Damai, Rumbai Pesisir, Pekanbaru City, Riau 28266', 'image/foto3.png'),
(3, 101.435, 0.56933, 'Simpang Samping kuburan', 'Lembah Damai, Rumbai Pesisir, Pekanbaru City, Riau 28266', 'image/foto4.png'),
(4, 101.447, 0.570733, 'Bundaran Chevron', 'Jl. Sembilang, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'image/foto5.png'),
(5, 101.447, 0.570733, 'Lampu Merah Jalan Sekolah', 'Simpang Jalan Kayangan Pekanbaru, HC6X+6V2, Limbungan, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'image/foto6.png'),
(6, 101.457, 0.513205, 'Simpang Polda', 'Jl. Ronggo Warsito, Cinta Raja, Kec. Sail, Kota Pekanbaru, Riau 28127', 'image/foto7.png'),
(7, 101.455, 0.495406, 'Depan DPRD', 'Jl. Jend. Sudirman, Tengkerang Sel., Kec. Bukit Raya, Kota Pekanbaru, Riau 28128', 'image/foto8.png'),
(8, 101.424, 0.603234, 'Simpang Bingung', 'Rumbai Bukit, Rumbai, Pekanbaru City, Riau 28265', 'image/foto9.png'),
(9, 101.454, 0.471395, 'Simpang Bandara', 'Pekanbaru, Simpang Tiga, Bukit Raya, Pekanbaru City, Riau 28288', 'image/foto10.png'),
(10, 101.452, 0.461089, 'Simpang Pahlawan Kerja', 'Jl. Pahlawan Kerja, Simpang Tiga, Kec. Bukit Raya, Kota Pekanbaru, Riau 28288', 'image/foto11.png'),
(11, 101.412, 0.57239, 'Tikungan Palas', 'Jl. Palas Mekar, Umban Sari, Kec. Rumbai, Kota Pekanbaru, Riau 28266', 'image/foto12.png'),
(12, 101.397, 0.583331, 'Simpang Sakinah', 'Jl. Palas Mekar, Kec. Rumbai, Kota Pekanbaru, Riau 28265', 'image/foto13.png'),
(13, 101.426, 0.463805, 'Simpang Lanud', 'Jl. Songai, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28289', 'image/foto14.png'),
(14, 101.421, 0.535123, 'Simpang Riau - Kayu Manis', 'Jl. Riau 51,Air Hitam, Kec. Payung Sekaki, Kota Pekanbaru, Riau 28291', 'image/foto15.png'),
(15, 101.433, 0.559133, 'Simpang Sekolah - Hawaii', 'Jl. Yos Sudarso No.217, Limbungan Baru, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau 28266', 'image/foto16.png'),
(16, 101.445, 0.443517, 'Simpang Pahlawan Kerja- Kartama', 'Jl. Kartama, Perhentian Marpoyan, Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28284', 'image/foto17.png'),
(17, 101.418, 0.463896, 'Simpang 4 Pasar Pagi Arengka', 'Jl. Soekarno - Hatta, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28289', 'image/foto18.png'),
(18, 101.368, 0.464372, 'Simpang 4 Panam- Rimbo Panjang', 'Jl. HR. Soebrantas 12, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'image/foto19.png'),
(19, 101.395, 0.487765, 'Simpang Masuk Stadion Utama', 'Jl. SM Amin, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28292', 'image/foto20.png'),
(20, 101.42, 0.51714, 'Simpang 4 soekarno hatta - durian', 'Pekanbaru, Labuh Baru Barat, Payung Sekaki, Pekanbaru City, Riau 28292', 'image/foto21.png'),
(21, 101.42, 0.535083, 'Simpang Riau - Soekarno Hatta', 'Jl. Riau 128, Air Hitam, Kec. Payung Sekaki, Kota Pekanbaru, Riau 28291', 'image/foto22.png'),
(22, 101.433, 0.559133, 'Simpang Arifin Achmad', 'Jl. Arifin Ahmad, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28288', 'image/foto23.png'),
(23, 101.379, 0.46426, 'Simpang Depan Unri', 'Jl. HR Soebrantas, Tuah Karya, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'image/foto24.png'),
(24, 101.376, 0.479263, 'Jalan Bangau Sakti', 'Jl. Bangau Sakti, RT.005/RW.010, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'image/foto25.png'),
(25, 101.372, 0.489885, 'Simpang 4 Naga Sakti', 'Jl. Melati ,Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28292', 'image/foto26.png'),
(26, 101.365, 0.480937, 'Simpang 4 Melati', 'Jl. Melati 1-3, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28291', 'image/foto27.png'),
(27, 101.368, 0.464342, 'Simpang 4 Jalan Raya Pekanbaru-Bankinang', 'Jl. Ke Bangkinang, Tuah Karya, Kec. Tampan, Kota Pekanbaru, Riau 28293', 'image/foto28.png'),
(28, 101.438, 0.423841, 'Arhanud Batalyon', 'Jl. Kaharuddin Nasution, Simpang Tiga, Kec. Bukit Raya, Kota Pekanbaru, Riau 28283', 'image/foto29.png'),
(29, 101.437, 0.480896, 'Simpang 3 Jalan Paus', 'Jl. Paus Ujung 8, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28289', 'image/foto30.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kecelakaan`
--
ALTER TABLE `kecelakaan`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
