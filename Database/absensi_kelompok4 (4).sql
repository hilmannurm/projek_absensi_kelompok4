-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 24, 2025 at 05:51 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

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
  `id_absensi` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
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
(10, 11, '2025-10-06', 'hadir', NULL),
(13, 78, '2025-11-24', 'hadir', ''),
(14, 79, '2025-11-24', 'izin', 'pe');

-- --------------------------------------------------------

--
-- Table structure for table `tb_siswa`
--

CREATE TABLE `tb_siswa` (
  `id_siswa` int NOT NULL,
  `nama_siswa` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `jk` enum('laki-laki','perempuan') COLLATE utf8mb4_general_ci NOT NULL,
  `kelas` varchar(30) COLLATE utf8mb4_general_ci NOT NULL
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
(10, 'Zahra Alia', 'perempuan', 'XI RPL 2'),
(11, 'ewjjfbj', 'laki-laki', 'XI RPL 2'),
(12, 'haygdy', 'perempuan', 'XI RPL 2'),
(13, 'laragon', 'laki-laki', 'XI RPL 2'),
(14, 'hahah', 'laki-laki', 'XI RPL 2');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci NOT NULL,
  `id_siswa` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `username`, `password`, `role`, `id_siswa`) VALUES
(1, 'Hilman', '$2y$10$wHXw4jbNS6hK2jd.4f97ze.GoLR3fkBemSNL/OljnlSo/V3uWLuy6', 'admin', NULL),
(2, 'Razaqa', '$2y$10$iC.PhEMZAxHa8EQqBoGFfukBZPC3aOXV05XvvZJH7Yxw9iJVQB6MC', 'user', 1),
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
(73, 'bagus', '$2y$10$wpgzIlD0CjOLn8iUbB.GPeFERfRpYKXFS', 'user', NULL),
(74, 'kalya', '$2y$10$.wDe4zAG9cBmRhG3Bx2isugGc/z0RjEjV', 'user', NULL),
(75, 'dia', '$2y$10$IMaJWed/4mo7.BNWoPAyJuDtkNfUffWFgeXi8lOFVEohDPX4vdjMW', 'user', NULL),
(76, 'ewjjfbj', '123', 'user', 11),
(77, 'haygdy', '123', 'user', 12),
(78, 'laragon', '123', 'user', 13),
(79, 'hahah', '123', 'user', 14);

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
  MODIFY `id_absensi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  MODIFY `id_siswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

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
