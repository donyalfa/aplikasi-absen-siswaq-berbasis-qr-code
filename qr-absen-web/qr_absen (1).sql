-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 03:00 AM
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
-- Database: `qr_absen`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id_absensi` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Masuk','Izin','Alpha') NOT NULL DEFAULT 'Alpha',
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `last_scan` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id_absensi`, `id_siswa`, `tanggal`, `status`, `jam_masuk`, `jam_pulang`, `keterangan`, `last_scan`) VALUES
(18, 5, '2025-10-03', 'Masuk', '08:24:36', '08:24:45', NULL, '2025-10-03 01:24:45'),
(19, 4, '2025-10-03', 'Masuk', '08:25:25', '08:25:37', NULL, '2025-10-03 01:25:37'),
(20, 3, '2025-10-03', 'Masuk', '08:26:11', NULL, NULL, '2025-10-03 01:26:11'),
(21, 7, '2025-10-03', 'Izin', '08:29:55', NULL, '', '2025-10-03 01:29:55'),
(23, 2, '2025-10-04', 'Masuk', '07:57:03', NULL, NULL, '2025-10-04 00:57:03'),
(25, 3, '2025-10-04', 'Masuk', '11:03:02', NULL, NULL, '2025-10-04 04:03:02'),
(26, 4, '2025-10-04', 'Masuk', '11:02:56', NULL, NULL, '2025-10-04 04:02:56'),
(28, 7, '2025-10-04', 'Izin', NULL, NULL, 'sakit', NULL),
(29, 8, '2025-10-04', 'Alpha', NULL, NULL, NULL, NULL),
(30, 19, '2025-10-04', 'Masuk', '19:33:06', '19:34:57', 'MATI SURI', '2025-10-04 12:34:57'),
(31, 20, '2025-10-04', 'Masuk', '19:32:47', '19:37:23', NULL, '2025-10-04 12:37:23'),
(32, 21, '2025-10-04', 'Izin', '09:43:34', '19:37:29', 'sakit', '2025-10-04 12:37:29'),
(33, 22, '2025-10-04', 'Masuk', '09:49:46', '19:37:38', NULL, '2025-10-04 12:37:38'),
(34, 23, '2025-10-04', 'Masuk', '11:02:43', NULL, NULL, '2025-10-04 04:02:43'),
(35, 24, '2025-10-04', 'Masuk', '10:30:34', NULL, NULL, '2025-10-04 03:30:34'),
(36, 25, '2025-10-04', 'Masuk', '10:32:00', NULL, NULL, '2025-10-04 03:32:00'),
(37, 26, '2025-10-04', 'Masuk', '10:32:08', NULL, NULL, '2025-10-04 03:32:08'),
(38, 27, '2025-10-04', 'Masuk', '11:37:04', NULL, NULL, '2025-10-04 04:37:04'),
(39, 28, '2025-10-04', 'Masuk', '11:41:21', NULL, NULL, '2025-10-04 04:41:21'),
(40, 1, '2025-10-04', 'Izin', '09:37:31', NULL, 'sakit', '2025-10-04 02:37:31'),
(45, 1, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(46, 2, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(47, 3, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(48, 4, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(49, 5, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(50, 7, '2025-10-06', 'Izin', NULL, NULL, 'sakit', NULL),
(51, 8, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(52, 19, '2025-10-06', 'Masuk', '07:46:37', NULL, NULL, '2025-10-06 00:46:37'),
(53, 20, '2025-10-06', 'Masuk', '07:46:31', NULL, NULL, '2025-10-06 00:46:31'),
(54, 21, '2025-10-06', 'Masuk', '07:46:52', NULL, NULL, '2025-10-06 00:46:52'),
(55, 22, '2025-10-06', 'Masuk', '07:56:09', NULL, NULL, '2025-10-06 00:56:09'),
(56, 23, '2025-10-06', 'Masuk', '07:56:15', NULL, 'MATI SURI', '2025-10-06 00:56:15'),
(57, 24, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(58, 25, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(59, 26, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(60, 27, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(61, 28, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(62, 29, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(63, 30, '2025-10-06', 'Izin', NULL, NULL, 'sakit', NULL),
(64, 31, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(65, 32, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(66, 33, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(67, 34, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(68, 35, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(69, 36, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(70, 37, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(71, 38, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(72, 39, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(73, 40, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL),
(74, 41, '2025-10-06', 'Alpha', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nis` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `aktif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama`, `kelas`, `aktif`) VALUES
(1, '2025001', 'Andi Pratama', 'X-IPA-1', 1),
(2, '2025002', 'Bunga Lestari', 'X-IPA-1', 1),
(3, '2025003', 'Cahyo Nugroho', 'X-IPS-1', 1),
(4, '2025004', 'Dewi Kartika', 'XI-IPA-2', 1),
(5, '2025005', 'Eko Saputra', 'XI-IPS-1', 1),
(7, '2025006', 'catur seno mukti', 'X-IPA-1', 1),
(8, '2025007', 'kurniawan cahaya', 'X-IPA-1', 1),
(19, '101', 'Andi Pratama', '10A', 1),
(20, '102', 'Budi Santoso', '10A', 1),
(21, '103', 'Citra Lestari', '10B', 1),
(22, '104', 'Dedi Nugroho', '10B', 1),
(23, '105', 'Eka Putri', '10C', 1),
(24, '106', 'Fajar Ramadhan', '10C', 1),
(25, '107', 'Gita Amalia', '11A', 1),
(26, '108', 'Hendra Saputra', '11A', 1),
(27, '109', 'Intan Permata', '11B', 1),
(28, '110', 'Joko Susilo', '11B', 1),
(29, '1001', 'anastasia Z', 'X RPL 1', 1),
(30, '1002', 'Siti Rahma', 'X RPL 2', 1),
(31, '1003', 'Ahmad Fauzi', 'X TG 1', 1),
(32, '1004', 'Lia Putri', 'X TG 2', 1),
(33, '1005', 'Budi Santoso', 'XI RPL 1', 1),
(34, '1006', 'Rina Oktaviani', 'XI RPL 2', 1),
(35, '1007', 'Hendra Wijaya', 'XI TG 1', 1),
(36, '1008', 'Maya Lestari', 'XI TG 2', 1),
(37, '1100', 'solikin', 'X RPL 1', 1),
(38, '1101', 'andrean', 'X RPL 2', 1),
(39, '1102', 'mr.ambasing', 'X TG 1', 1),
(40, '1103', 'fortklip', 'X TG 2', 1),
(41, '1104', 'mualainia', 'XI RPL 1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'admin',
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `status`) VALUES
(1, 'admin', '$2y$10$z.aQRo79t1gCkS88RbWxTOc0Wt9UvniJBTcWxIJipFKaYeeYyKCDO', 'admin', 'active'),
(3, 'guru', '$2y$10$ODNTswduCGm6OfCyQQTE3uDLSsQWKpBscYfR.XpklA1hWDyQwkREe', 'user', 'active'),
(6, 'donial', '$2y$10$7DxIHuO4azxZgV7x9ZLtou/g7WygDllKoB9Iqcjn7dU0NVSnFJ4TW', 'admin', 'active'),
(9, 'User32', '$2y$10$LilghYF.js8fkzmUP2VU2ONDunpOacXJS.HeFcXtzuoQo8ji3/StC', 'user', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id_absensi`),
  ADD UNIQUE KEY `uniq_siswa_tanggal` (`id_siswa`,`tanggal`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id_absensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
