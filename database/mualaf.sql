-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 18, 2025 at 10:11 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mualaf`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_donasi`
--

CREATE TABLE `data_donasi` (
  `id_donasi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nominal` int(20) NOT NULL,
  `metode` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_confirmed` tinyint(1) DEFAULT 0,
  `notes_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_donasi`
--

INSERT INTO `data_donasi` (`id_donasi`, `id_user`, `nominal`, `metode`, `created_at`, `is_confirmed`, `notes_admin`) VALUES
(1, 3, 50000, 'Transfer Bank', '2025-08-18 14:08:59', 1, ''),
(3, 3, 60000, 'E-Wallet', '2025-08-18 14:13:44', 1, ''),
(4, 3, 60000, 'E-Wallet', '2025-08-18 14:15:05', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `data_mualaf`
--

CREATE TABLE `data_mualaf` (
  `id_data` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal_pengajuan` datetime NOT NULL,
  `tanggal_pelaksanaan` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_mualaf`
--

INSERT INTO `data_mualaf` (`id_data`, `id_user`, `tanggal_pengajuan`, `tanggal_pelaksanaan`, `created_at`) VALUES
(6, 3, '2025-08-19 00:00:00', NULL, '2025-08-18 17:29:20'),
(7, 3, '2025-08-21 00:00:00', '2025-08-23 12:01:00', '2025-08-18 17:31:14');

-- --------------------------------------------------------

--
-- Table structure for table `dokumentasi`
--

CREATE TABLE `dokumentasi` (
  `id_dokumentasi` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `foto` text NOT NULL,
  `keterangan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokumentasi`
--

INSERT INTO `dokumentasi` (`id_dokumentasi`, `judul`, `foto`, `keterangan`, `created_at`) VALUES
(2, 'Steven Wongso', '68a2eb79ae809.jpeg', 'mualaf dibimbing oleh Ust. Felix', '2025-08-18 08:59:37');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_tausiah`
--

CREATE TABLE `jadwal_tausiah` (
  `id_tausiah` int(11) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `tempat` varchar(100) NOT NULL,
  `nama_kegiatan` varchar(100) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_tausiah`
--

INSERT INTO `jadwal_tausiah` (`id_tausiah`, `waktu`, `tempat`, `nama_kegiatan`, `keterangan`, `created_at`) VALUES
(1, '2025-08-18 14:01:00', 'Masjid Islam Taman Cahaya', 'Pengajian - Pentingnya adab dalam memimpin', 'Dilakukan dalam rangka pengajian mingguan', '2025-08-18 09:40:55');

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id_kontak` int(11) NOT NULL,
  `id_mualaf` int(11) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `subjek` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 0,
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `password`, `alamat`, `no_telp`, `reset_token`, `reset_expires`, `username`, `role`, `update_at`, `created_at`) VALUES
(1, 'Ihsanul qolbi', 'admin@gmail.com', '$2y$10$ttvMDLvtjcQwe0ke.RWHtummkNPQQyznTSpB05tj83JwYRt3IRg0C', 'Jakarta', '08123456789', NULL, NULL, 'admin', 1, '2025-08-06 12:47:23', '2025-08-06 12:46:50'),
(2, 'Nulqolbi', 'nulqolbi@gmail.com', '$2y$10$gCDt.YksBjzLw0/4XKz5Geh4xPOomoNd2XT9UnBvXOtWzQ8eNYVMO', 'jakarta', '057896555', NULL, NULL, 'nulqolbi', 0, '2025-08-06 12:54:35', '2025-08-06 12:54:35'),
(3, 'farid', 'farid@gmail.com', '$2y$10$BVO4aB8UJCqx/ygi.dKonObN06J4pC54HEfVjzzJbu/bWarXr25Wy', 'jakarta', '084582346', NULL, NULL, 'farid', 0, '2025-08-13 14:06:09', '2025-08-06 12:58:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_donasi`
--
ALTER TABLE `data_donasi`
  ADD PRIMARY KEY (`id_donasi`),
  ADD KEY `fk_data_donasi_user` (`id_user`);

--
-- Indexes for table `data_mualaf`
--
ALTER TABLE `data_mualaf`
  ADD PRIMARY KEY (`id_data`),
  ADD KEY `fk_data_mualaf_user` (`id_user`);

--
-- Indexes for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  ADD PRIMARY KEY (`id_dokumentasi`);

--
-- Indexes for table `jadwal_tausiah`
--
ALTER TABLE `jadwal_tausiah`
  ADD PRIMARY KEY (`id_tausiah`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id_kontak`),
  ADD KEY `fk_kontak_data_mualaf` (`id_mualaf`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`,`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_donasi`
--
ALTER TABLE `data_donasi`
  MODIFY `id_donasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `data_mualaf`
--
ALTER TABLE `data_mualaf`
  MODIFY `id_data` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  MODIFY `id_dokumentasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jadwal_tausiah`
--
ALTER TABLE `jadwal_tausiah`
  MODIFY `id_tausiah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id_kontak` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `data_donasi`
--
ALTER TABLE `data_donasi`
  ADD CONSTRAINT `fk_data_donasi_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `data_mualaf`
--
ALTER TABLE `data_mualaf`
  ADD CONSTRAINT `fk_data_mualaf_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `kontak`
--
ALTER TABLE `kontak`
  ADD CONSTRAINT `fk_kontak_data_mualaf` FOREIGN KEY (`id_mualaf`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
