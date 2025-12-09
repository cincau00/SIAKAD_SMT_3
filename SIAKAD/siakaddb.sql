-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 03:52 PM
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
-- Database: `siakaddb`
--

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id` int(5) NOT NULL,
  `nidn` varchar(12) NOT NULL,
  `fakultas` varchar(2) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `gender` enum('P','L') NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id`, `nidn`, `fakultas`, `nama`, `gender`, `alamat`, `waktu`) VALUES
(2, '11111', '4', 'syahrini binti yusuf', 'P', 'semarang', '2025-12-01 20:36:42'),
(3, '22222', '1', 'muhammad sumbul ', 'L', 'jatinegara', '2025-12-01 20:45:16'),
(4, '33333', '5', 'septiana', 'P', 'padamara', '2025-12-01 20:45:55'),
(5, '1122233', '2', 'Sobirin', 'L', 'kalimantan tengah', '2025-12-03 14:04:54');

-- --------------------------------------------------------

--
-- Table structure for table `mhs`
--

CREATE TABLE `mhs` (
  `id` int(5) NOT NULL,
  `nim` varchar(12) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `gender` enum('P','L') NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `waktu` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mhs`
--

INSERT INTO `mhs` (`id`, `nim`, `prodi`, `nama`, `gender`, `alamat`, `waktu`) VALUES
(9, '0001', '2', 'suni haji kalidi', 'L', 'proliman kidul', '2025-11-17 07:56:31'),
(10, '0002', '3', 'uum', 'P', 'purwokerto', '2025-11-17 07:57:02'),
(11, '0003', '1', 'perito', 'L', 'patriot', '2025-11-20 03:15:42'),
(12, '0004', '2', 'coreng', 'P', 'proliman', '2025-11-27 03:09:12'),
(14, '0005', '1', 'yahya', 'L', 'bogor', '2025-11-30 12:25:09');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(5) NOT NULL,
  `nrp` varchar(12) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `gender` enum('P','L') NOT NULL,
  `jabatan` varchar(25) NOT NULL,
  `status` enum('tetap','kontrak') NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nrp`, `nama`, `gender`, `jabatan`, `status`, `alamat`, `waktu`) VALUES
(2, '101010', 'joko', 'L', '', 'tetap', 'kebumen kidul', '2025-12-01 20:35:12'),
(3, '202020', 'bunga', 'P', '', 'tetap', 'kalimantan', '2025-12-01 20:35:41'),
(5, '303030', 'kayla', 'P', '', 'kontrak', 'bekasi', '2025-12-01 21:09:54'),
(6, '53436', 'sinta', 'P', '', 'tetap', 'tangerang', '2025-12-02 08:51:11'),
(7, '444567', 'yosep', 'L', '', 'kontrak', 'surabaya', '2025-12-04 11:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(12) NOT NULL,
  `password` varchar(32) NOT NULL,
  `level` enum('mhs','dosen','pegawai','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `level`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin'),
(3, 'mahasiswa', '5787be38ee03a9ae5360f54d9026465f', 'mhs'),
(4, 'dosen', 'ce28eed1511f631af6b2a7bb0a85d636', 'dosen'),
(5, 'pegawai', '047aeeb234644b9e2d4138ed3bc7976a', 'pegawai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mhs`
--
ALTER TABLE `mhs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mhs`
--
ALTER TABLE `mhs`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
