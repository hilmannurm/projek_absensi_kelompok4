-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2025 at 08:07 AM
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
-- Database: `absensi_kelompok4`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_absensi`
--

CREATE TABLE `tb_absensi` (
  `id_absensi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') NOT NULL,
  `keterangan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_absensi`
--

INSERT INTO `tb_absensi` (`id_absensi`, `id_user`, `tanggal`, `status`, `keterangan`) VALUES
(1, 2, '2025-10-06', 'hadir', NULL),
(2, 3, '2025-10-06', 'hadir', NULL),
(3, 4, '2025-10-06', 'izin', 'ada kepentingan keluarga'),
(4, 5, '2025-10-06', 'hadir', NULL),
(5, 6, '2025-10-06', 'hadir', NULL),
(6, 7, '2025-10-06', 'alpa', NULL),
(7, 8, '2025-10-06', 'sakit', 'demam'),
(8, 9, '2025-10-06', 'hadir', NULL),
(9, 10, '2025-10-06', 'hadir', NULL),
(10, 11, '2025-10-06', 'hadir', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_siswa`
--

CREATE TABLE `tb_siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama_siswa` varchar(60) NOT NULL,
  `jk` enum('laki-laki','perempuan') NOT NULL,
  `kelas` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_siswa`
--

INSERT INTO `tb_siswa` (`id_siswa`, `nama_siswa`, `jk`, `kelas`) VALUES
(1, 'Razaqa Artha Prabawa', 'laki-laki', 'XI RPL 2'),
(2, 'Malvien Ramadhan S', 'laki-laki', 'XI RPL 2'),
(3, 'Arifkhy Cahaya Saputra', 'laki-laki', 'XI RPL 2'),
(4, 'Rezka Parsha A', 'laki-laki', 'XI RPL 2'),
(5, 'Almeira A', 'perempuan', 'XI RPL 2'),
(6, 'Yaspa izzraila', 'perempuan', 'XI RPL 2'),
(7, 'Flower Azzahra', 'perempuan', 'XI RPL 2'),
(8, 'Fitri Febriani', 'perempuan', 'XI RPL 2'),
(9, 'Rida Velarani', 'perempuan', 'XI RPL 2'),
(10, 'Zahra Alia', 'perempuan', 'XI RPL 2');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `id_siswa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `username`, `password`, `role`, `id_siswa`) VALUES
(1, 'Hilman', 'hilman123', 'admin', NULL),
(2, 'Razaqa', 'razaqa754', 'user', 1),
(3, 'Malvien', 'malvin346', 'user', 2),
(4, 'Arifkhy', 'arifkhy652', 'user', 3),
(5, 'Rezka', 'rezka215', 'user', 4),
(6, 'Almeira', 'almeira559', 'user', 5),
(7, 'Yaspa', 'yaspa464', 'user', 6),
(8, 'Flower', 'flower892', 'user', 7),
(9, 'Fitri', 'fitri571', 'user', 8),
(10, 'Rida', 'rida425', 'user', 9),
(11, 'Zahra', 'zahra346', 'user', 10),
(71, 'hai', '$2y$10$hgxwBSgPfGZIt6PVLTSNyu0f19uI5..Zj', 'user', NULL),
(72, 'test', '$2y$10$J2z6EsA6SWCEsh9FI77hWOX70.ggzUVBa', 'user', NULL),
(73, 'bagus', '$2y$10$wpgzIlD0CjOLn8iUbB.GPeFERfRpYKXFS', 'user', NULL),
(74, 'kalya', '$2y$10$.wDe4zAG9cBmRhG3Bx2isugGc/z0RjEjV', 'user', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_absensi`
--
ALTER TABLE `tb_absensi`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `id_siswa` (`id_user`);

--
-- Indexes for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_absensi`
--
ALTER TABLE `tb_absensi`
  MODIFY `id_absensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_absensi`
--
ALTER TABLE `tb_absensi`
  ADD CONSTRAINT `tb_absensi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD CONSTRAINT `tb_user_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `tb_siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
