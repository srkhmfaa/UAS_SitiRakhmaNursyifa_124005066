-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2026 at 10:34 AM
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
-- Database: `db_kos`
--

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int(11) NOT NULL,
  `nomor_kamar` varchar(10) NOT NULL,
  `tipe` varchar(50) NOT NULL,
  `harga_per_bulan` decimal(10,2) NOT NULL,
  `status` enum('tersedia','terisi','maintenance') DEFAULT 'tersedia',
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id_kamar`, `nomor_kamar`, `tipe`, `harga_per_bulan`, `status`, `keterangan`) VALUES
(1, 'A1', 'Standard', 500000.00, 'terisi', 'Kamar standar lantai 1, dekat kamar mandi'),
(2, 'A2', 'Standard', 500000.00, 'terisi', 'Kamar standar lantai 1, view taman'),
(3, 'A3', 'Standard', 500000.00, 'terisi', 'Kamar standar lantai 1, dekat dapur'),
(4, 'B1', 'Deluxe', 750000.00, 'terisi', 'Kamar deluxe lantai 2, AC dan lemari besar'),
(5, 'B2', 'Deluxe', 750000.00, 'terisi', 'Kamar deluxe lantai 2, AC dan meja belajar'),
(6, 'B3', 'Deluxe', 750000.00, 'terisi', 'Kamar deluxe lantai 2, sedang renovasi cat'),
(7, 'C1', 'VIP', 1200000.00, 'terisi', 'Kamar VIP lantai 3, AC, TV, kamar mandi dalam'),
(8, 'C2', 'VIP', 1200000.00, 'terisi', 'Kamar VIP lantai 3, AC, TV, balkon'),
(9, 'C3', 'VIP', 1200000.00, 'terisi', 'Kamar VIP lantai 3, AC, TV, view kota'),
(10, 'D1', 'Ekonomi', 350000.00, 'terisi', 'Kamar ekonomi lantai 1, tanpa AC, kipas angin'),
(11, 'D2', 'Ekonomi', 350000.00, 'tersedia', 'Kamar ekonomi lantai 1, kipas angin, dekat toilet'),
(12, 'D3', 'Ekonomi', 350000.00, 'tersedia', 'Kamar ekonomi lantai 1, kipas angin, view halaman'),
(13, 'E1', 'Standard', 500000.00, 'tersedia', 'Kamar standar lantai 2, dekat kamar mandi bersama'),
(14, 'E2', 'Deluxe', 750000.00, 'tersedia', 'Kamar deluxe lantai 2, AC, meja kerja, lemari pakaian'),
(15, 'E3', 'VIP', 1200000.00, 'tersedia', 'Kamar VIP lantai 3, AC, TV, kamar mandi dalam, balkon');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_penyewa` int(11) DEFAULT NULL,
  `bulan_bayar` varchar(20) DEFAULT NULL,
  `jumlah` decimal(10,2) DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `metode` enum('tunai','transfer','dompet digital') DEFAULT 'tunai',
  `status` enum('lunas','belum lunas') DEFAULT 'belum lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_penyewa`, `bulan_bayar`, `jumlah`, `tanggal_bayar`, `metode`, `status`) VALUES
(1, 1, '2025-01', 500000.00, '2025-01-02', 'tunai', 'lunas'),
(2, 2, '2025-02', 750000.00, '2025-02-03', 'transfer', 'lunas'),
(3, 3, '2025-03', 1200000.00, '2025-03-04', 'dompet digital', 'lunas'),
(4, 4, '2025-01', 500000.00, '2025-01-16', 'tunai', 'lunas'),
(5, 5, '2025-02', 500000.00, '2025-02-16', 'transfer', 'lunas'),
(6, 6, '2025-03', 750000.00, '2025-03-16', 'tunai', 'lunas'),
(7, 7, '2025-04', 750000.00, '2025-04-02', 'dompet digital', 'belum lunas'),
(8, 8, '2025-04', 1200000.00, '2025-04-16', 'transfer', 'belum lunas'),
(9, 9, '2025-05', 1200000.00, '2025-05-02', 'tunai', 'lunas'),
(10, 10, '2025-05', 350000.00, '2025-05-16', 'transfer', 'belum lunas');

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `id_penyewa` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat_asal` text DEFAULT NULL,
  `id_kamar` int(11) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id_penyewa`, `nama`, `no_hp`, `email`, `alamat_asal`, `id_kamar`, `tanggal_masuk`, `tanggal_keluar`) VALUES
(1, 'Budi Santoso', '081234567801', 'budi@gmail.com', 'Jl. Merdeka No.1, Bandung', 3, '2025-01-01', '2025-12-31'),
(2, 'Siti Rahayu', '081234567802', 'siti@gmail.com', 'Jl. Sudirman No.2, Jakarta', 5, '2025-02-01', '2025-12-31'),
(3, 'Ahmad Fauzi', '081234567803', 'ahmad@gmail.com', 'Jl. Diponegoro No.3, Surabaya', 8, '2025-03-01', '2025-12-31'),
(4, 'Dewi Lestari', '081234567804', 'dewi@gmail.com', 'Jl. Gatot Subroto No.4, Medan', 1, '2025-01-15', '2025-12-31'),
(5, 'Rizky Pratama', '081234567805', 'rizky@gmail.com', 'Jl. Ahmad Yani No.5, Semarang', 2, '2025-02-15', '2025-12-31'),
(6, 'Nurul Hidayah', '081234567806', 'nurul@gmail.com', 'Jl. Imam Bonjol No.6, Makassar', 4, '2025-03-15', '2025-12-31'),
(7, 'Eko Wahyudi', '081234567807', 'eko@gmail.com', 'Jl. Veteran No.7, Yogyakarta', 6, '2025-04-01', '2025-12-31'),
(8, 'Fitri Handayani', '081234567808', 'fitri@gmail.com', 'Jl. Pahlawan No.8, Malang', 7, '2025-04-15', '2025-12-31'),
(9, 'Hendra Gunawan', '081234567809', 'hendra@gmail.com', 'Jl. Hayam Wuruk No.9, Bali', 9, '2025-05-01', '2025-12-31'),
(10, 'Indah Permata', '081234567810', 'indah@gmail.com', 'Jl. Raya Darmo No.10, Bogor', 10, '2025-05-15', '2025-12-31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_penyewa` (`id_penyewa`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id_penyewa`),
  ADD KEY `id_kamar` (`id_kamar`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id_penyewa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id_penyewa`);

--
-- Constraints for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD CONSTRAINT `penyewa_ibfk_1` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
