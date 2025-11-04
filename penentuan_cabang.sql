-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2025 at 09:20 AM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `penentuan_cabang`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `level` enum('admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama`, `email`, `password`, `level`) VALUES
(3, 'admin1', 'admin1@gmail.com', 'admin1', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `alternatif`
--

CREATE TABLE `alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `kepadatan_penduduk` int(11) DEFAULT NULL,
  `aksesibilitas` int(11) DEFAULT NULL,
  `keamanan` int(11) DEFAULT NULL,
  `tingkat_persaingan` int(11) DEFAULT NULL,
  `harga_sewa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `alternatif`
--

INSERT INTO `alternatif` (`id_alternatif`, `id_lokasi`, `kepadatan_penduduk`, `aksesibilitas`, `keamanan`, `tingkat_persaingan`, `harga_sewa`) VALUES
(121, 5, 5, 5, 5, 4, 3),
(122, 6, 4, 5, 4, 4, 3),
(123, 7, 5, 4, 3, 5, 3),
(124, 8, 3, 3, 3, 3, 3),
(125, 9, 5, 4, 4, 4, 3),
(126, 10, 2, 3, 3, 3, 2),
(127, 12, 5, 5, 4, 3, 3),
(128, 13, 4, 5, 4, 4, 3),
(129, 14, 2, 3, 3, 3, 2),
(130, 15, 2, 3, 4, 3, 1),
(131, 16, 4, 3, 3, 4, 1),
(132, 17, 2, 4, 4, 2, 2),
(133, 18, 3, 3, 3, 3, 2),
(134, 19, 2, 4, 4, 3, 2),
(135, 20, 2, 4, 4, 3, 3),
(136, 21, 3, 4, 5, 3, 3),
(137, 22, 5, 4, 4, 4, 3),
(138, 23, 5, 4, 4, 4, 2),
(139, 24, 3, 3, 3, 3, 3),
(140, 25, 5, 3, 3, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `hasil`
--

CREATE TABLE `hasil` (
  `id` int(11) NOT NULL,
  `id_lokasi` int(11) DEFAULT NULL,
  `nilai` double DEFAULT NULL,
  `ranking` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hasil`
--

INSERT INTO `hasil` (`id`, `id_lokasi`, `nilai`, `ranking`) VALUES
(1, 5, 0.7576, 2),
(2, 6, 0.678, 8),
(3, 7, 0.6304, 13),
(4, 8, 0.5493, 17),
(5, 9, 0.6867, 6),
(6, 10, 0.5355, 19),
(7, 12, 0.7495, 3),
(8, 13, 0.678, 9),
(9, 14, 0.5355, 20),
(10, 15, 0.6631, 10),
(11, 16, 0.7049, 5),
(12, 17, 0.6516, 12),
(13, 18, 0.5889, 15),
(14, 19, 0.6079, 14),
(15, 20, 0.568, 16),
(16, 21, 0.6562, 11),
(17, 22, 0.6867, 7),
(18, 23, 0.7313, 4),
(19, 24, 0.5493, 18),
(20, 25, 0.7785, 1);

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id_lokasi` int(11) NOT NULL,
  `nama_lokasi` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id_lokasi`, `nama_lokasi`) VALUES
(5, 'Transmart Padang, Jl. Khatib Sulaiman No.85, Ulak Karang Selatan, Padang Utara'),
(6, '\"Basko Grand Mall, Jl. Prof. Dr. Hamka, Air Tawar Barat, 	Koto Tangah\"'),
(7, 'Pasar Raya Padang, Jl. Pasar Raya, Kampung Jao, Padang Barat'),
(8, 'Ruko Siteba Gajah Mada, Jl. Gajah Mada, Siteba Nanggalo'),
(9, 'Andalas Plaza II, Jl. Andalas No.115, Andalas, Padang Timur'),
(10, 'Ruko Lubuk Buaya Jl. Adinegoro, depan SMA 13 Padang, Lubuk Buaya Koto Tangah'),
(12, 'Kompleks Ruko Simpang Haru Jl. Kom. Yos Sudarso, dekat Stasiun Padang Padang Timur'),
(13, 'Ruko Marapalam Jl. S. Parman, dekat Simpang Marapalam Padang Timur'),
(14, 'Ruko Belimbing Raya Jl. Raya Belimbing, depan SDN 35 Belimbing Kuranji'),
(15, 'Ruko Kalawi Permai Jl. Kalawi Raya, dekat Kampus UNP Fakultas Pertanian Kuranji'),
(16, 'Jl Pasar Baru arah ke kampus Universitas Andalas'),
(17, 'Ruko Aia Pacah Jl. Khatib Sulaiman, dekat kantor Balaikota Padang Koto Tangah'),
(18, 'Kompleks Tabing Raya Jl. Sutan Syahrir, Tabing Banda Gadang Koto Tangah'),
(19, 'Kompleks Dadok Raya Jl. Adinegoro, Dadok Tunggul Hitam, dekat RS Siti Rahmah Koto Tangah'),
(20, 'Ruko Pasar Ambacang Jl. By Pass, Pasar Ambacang, dekat Universitas Andalas Kuranji'),
(21, 'Ruko Lolong Belanti Jl. Veteran, dekat SMA Negeri 1 Padang Padang Utara'),
(22, 'Ruko Jati Baru Jl. Jati Baru, dekat SMAN 3 Padang Padang Timur'),
(23, 'Komplek Rawang Timur Jl. Raya By Pass Rawang Timur, dekat Padang Grand Mosque Padang Selatan'),
(24, 'Ruko Tarandam Jl. Tarandam, dekat Terminal Tarandam & kampus Universitas Putra Indonesia YPTK Padang Timur'),
(25, 'Kompleks Ruko Bandar Buat Jl. By Pass KM 10, dekat Pasar Bandar Buat Lubuk Kilangan');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_kriteria`
--

CREATE TABLE `nilai_kriteria` (
  `id_nilai` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `kepadatan_penduduk` int(11) NOT NULL,
  `aksesibilitas` varchar(225) NOT NULL,
  `keamanan` varchar(220) NOT NULL,
  `tingkat_persaingan` int(11) NOT NULL,
  `harga_sewa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `nilai_kriteria`
--

INSERT INTO `nilai_kriteria` (`id_nilai`, `id_lokasi`, `kepadatan_penduduk`, `aksesibilitas`, `keamanan`, `tingkat_persaingan`, `harga_sewa`) VALUES
(24, 5, 9200, 'sangat mudah', 'sangat aman', 7, 80000000),
(25, 6, 8900, 'sangat mudah', 'aman', 8, 78000000),
(26, 7, 10000, 'mudah', 'cukup aman', 9, 80000000),
(27, 8, 8300, 'cukup mudah', 'cukup aman', 6, 75000000),
(28, 9, 9500, 'mudah', 'aman', 7, 78000000),
(29, 10, 7800, 'cukup mudah', 'cukup aman', 5, 65000000),
(30, 12, 9100, 'sangat mudah', 'aman', 6, 78000000),
(31, 13, 8900, 'sangat mudah', 'aman', 7, 75000000),
(32, 14, 8000, 'cukup mudah', 'cukup aman', 6, 68000000),
(33, 15, 7900, 'cukup mudah', 'aman', 6, 60000000),
(34, 16, 8700, 'cukup mudah', 'cukup aman', 8, 58000000),
(35, 17, 7700, 'mudah', 'aman', 4, 70000000),
(36, 18, 8100, 'cukup mudah', 'cukup aman', 5, 65000000),
(37, 19, 7900, 'mudah', 'aman', 5, 70000000),
(38, 20, 8000, 'mudah', 'aman', 6, 75000000),
(39, 21, 8400, 'mudah', 'sangat aman', 5, 75000000),
(40, 22, 9300, 'mudah', 'aman', 7, 78000000),
(41, 23, 9400, 'mudah', 'aman', 7, 68000000),
(42, 24, 8500, 'cukup mudah', 'cukup aman', 6, 78000000),
(43, 25, 9500, 'cukup mudah', 'cukup aman', 6, 60000000),
(44, 27, 15000, 'mudah', 'aman', 10, 80000000);

-- --------------------------------------------------------

--
-- Table structure for table `proses`
--

CREATE TABLE `proses` (
  `id_proses` int(11) NOT NULL,
  `id_lokasi` int(11) DEFAULT NULL,
  `wsm` double DEFAULT NULL,
  `wpm` double DEFAULT NULL,
  `waspas` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `proses`
--

INSERT INTO `proses` (`id_proses`, `id_lokasi`, `wsm`, `wpm`, `waspas`) VALUES
(1, 5, 0.7917, 0.7235, 0.7576),
(2, 6, 0.7017, 0.6544, 0.678),
(3, 7, 0.6567, 0.6041, 0.6304),
(4, 8, 0.5567, 0.542, 0.5493),
(5, 9, 0.7117, 0.6617, 0.6867),
(6, 10, 0.54, 0.5311, 0.5355),
(7, 12, 0.7767, 0.7224, 0.7495),
(8, 13, 0.7017, 0.6544, 0.678),
(9, 14, 0.54, 0.5311, 0.5355),
(10, 15, 0.68, 0.6462, 0.6631),
(11, 16, 0.715, 0.6948, 0.7049),
(12, 17, 0.67, 0.6332, 0.6516),
(13, 18, 0.59, 0.5877, 0.5889),
(14, 19, 0.62, 0.5958, 0.6079),
(15, 20, 0.5867, 0.5494, 0.568),
(16, 21, 0.6767, 0.6358, 0.6562),
(17, 22, 0.7117, 0.6617, 0.6867),
(18, 23, 0.745, 0.7176, 0.7313),
(19, 24, 0.5567, 0.542, 0.5493),
(20, 25, 0.79, 0.7671, 0.7785);

-- --------------------------------------------------------

--
-- Table structure for table `tb_kriteria`
--

CREATE TABLE `tb_kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `kriteria` varchar(225) NOT NULL,
  `nama_kriteria` varchar(225) NOT NULL,
  `bobot` double NOT NULL,
  `jenis` enum('cost','benefit') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_kriteria`
--

INSERT INTO `tb_kriteria` (`id_kriteria`, `kriteria`, `nama_kriteria`, `bobot`, `jenis`) VALUES
(3, 'Kepadatan Penduduk', 'K1', 0.25, 'benefit'),
(4, 'Aksesibilitas', 'K2', 0.2, 'benefit'),
(5, 'Keamanan', 'K3', 0.2, 'benefit'),
(6, 'Persaingan', 'K4', 0.15, 'cost'),
(8, 'Harga Sewa', 'K5', 0.2, 'cost');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id_alternatif`),
  ADD KEY `id_lokasi` (`id_lokasi`);

--
-- Indexes for table `hasil`
--
ALTER TABLE `hasil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indexes for table `nilai_kriteria`
--
ALTER TABLE `nilai_kriteria`
  ADD PRIMARY KEY (`id_nilai`);

--
-- Indexes for table `proses`
--
ALTER TABLE `proses`
  ADD PRIMARY KEY (`id_proses`);

--
-- Indexes for table `tb_kriteria`
--
ALTER TABLE `tb_kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT for table `hasil`
--
ALTER TABLE `hasil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `nilai_kriteria`
--
ALTER TABLE `nilai_kriteria`
  MODIFY `id_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `proses`
--
ALTER TABLE `proses`
  MODIFY `id_proses` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_kriteria`
--
ALTER TABLE `tb_kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD CONSTRAINT `alternatif_ibfk_1` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id_lokasi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
