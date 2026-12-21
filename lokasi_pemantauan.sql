-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 04:12 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_lusi`
--

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_pemantauan`
--

CREATE TABLE `lokasi_pemantauan` (
  `id` int(11) NOT NULL,
  `nama_lokasi` varchar(120) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi_pemantauan`
--

INSERT INTO `lokasi_pemantauan` (`id`, `nama_lokasi`, `kategori`, `kecamatan`, `status`, `keterangan`, `latitude`, `longitude`) VALUES
(1, 'Titik Pusat Semburan Lumpur (PPLS)', 'Pusat Semburan', 'Porong', 'Bahaya', 'Pusat semburan utama lumpur panas Sidoarjo', -7.526777, 112.712206),
(2, 'Tanggul Penahan Utara', 'Tanggul Pemantauan', 'Porong', 'Waspada', 'Pos pemantauan ketinggian dan kekuatan tanggul sisi utara', -7.5134733, 112.7149857),
(3, 'Tanggul Penahan Barat', 'Tanggul Pemantauan', 'Porong', 'Waspada', 'Pemantauan rembesan dan kekuatan tanggul sisi barat', -7.5229283, 112.7049419),
(4, 'Tanggul Penahan Timur', 'Tanggul Pemantauan', 'Porong', 'Waspada', 'Jalur pengaliran dan tanggul penahan sisi timur', -7.528811, 112.7223812),
(5, 'Titik Pembuangan Sungai Porong', 'Pelepasan Aliran', 'Porong', 'Aktif', 'Area pipa pengaliran air lumpur menuju Kali Porong', -7.5450338, 112.7202704),
(6, 'Kantor PPLS Sidoarjo', 'Posko Mitigasi', 'Porong', 'Aman', 'Pusat koordinasi teknis dan pemantauan semburan lumpur', -7.5235753, 112.6989403),
(7, 'RS Bhayangkara Pusdik Sabhara Porong', 'Fasilitas Kesehatan', 'Porong', 'Aman', 'Rumah sakit rujukan terdekat untuk layanan darurat', -7.5433015, 112.6984244),
(8, 'Puskesmas Porong', 'Fasilitas Kesehatan', 'Porong', 'Aman', 'Layanan kesehatan masyarakat di sekitar area terdampak', -7.5384229, 112.6937852),
(9, 'Stasiun Porong', 'Akses Transportasi', 'Porong', 'Aman', 'Titik pantau jalur rel kereta api aktif di luar tanggul', -7.5382136, 112.7015411),
(10, 'Perumahan Renojoyo', 'Titik Aman / Relokasi', 'Porong', 'Aman', 'Area permukiman aman dan pemantauan warga terdampak', -7.543461, 112.6752572);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lokasi_pemantauan`
--
ALTER TABLE `lokasi_pemantauan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lokasi_pemantauan`
--
ALTER TABLE `lokasi_pemantauan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
