-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 01:40 PM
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
-- Database: `pengaduan_masyarakat`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(10) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'Infrastruktur'),
(2, 'Kebersihan'),
(8, 'Keamanan'),
(11, 'lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi_laporan` text NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diproses','selesai','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `user_id`, `kategori_id`, `judul`, `isi_laporan`, `lokasi`, `foto`, `status`, `created_at`) VALUES
(1, 2, 1, 'Jalan berlubang di depan sekolah', 'Jalan rusak dan membahayakan pengendara', 'Jl. Ramaya No. 1', NULL, 'selesai', '2026-11-17 08:04:04'),
(2, 3, 1, 'jalan berlubang di depan sekolah SMA 1', 'Jalan nya rusak Berlubang Besar,hingga siswa sma susah untuk melewatinya', 'jl.bangkar raya 01', 'foto_6afc10de4869a.jpg', 'ditolak', '2026-11-17 08:31:26'),
(3, 3, 1, 'Jalan berlubang di depan sekolah', 'jalannya rusak dan para siswa susah untuk melewatinya', 'jl.bangkar raya 01', 'foto_6afc12168f8fc.jpg', 'selesai', '2026-11-17 08:36:38'),
(4, 4, 8, 'Laporan dan pertanyaan mengenai maraknya pencurian', 'banyak warga menegeluh tentang keamanan di sekitar komplek cendana karna kekurangan para penjaga pos rondanya', 'gang cendana 2 raya', 'foto_6afc1993245b1.jpg', 'selesai', '2026-11-17 09:08:35'),
(5, 5, 2, 'kebersihan di area lingkungan komplek cendana 2 raya', 'di komplek cendana 2 ,terlihat banyak sampah yang tersumbat di sekitar selekon ,dan menimbulkan genangan banjir di jalan sekitarnya ,kami harap ,bisa bergoto royong sesama di komplek dengan memberitahukan di sekitar warga cendana agar kita bisa bergoto royong bersama unutk membersihkan sampah yang ada di selekan.', 'komplek cendana 2 raya', 'foto_6afc45e3e0fb4.jpg', 'selesai', '2026-11-17 12:17:39'),
(6, 4, 1, 'Jalan berlubang di depan sekolah SMK 4', 'jalan rusak di sekolah smk 4', 'gang cendana 3 raya', 'foto_6afd07829a009.jpg', 'selesai', '2026-11-18 02:03:46'),
(7, 7, 11, 'gotong royong  bersama di komplek ribang', 'para warga komplek ribang akan melaksanakan gotong royong bersama  setelah solat dzuhur sekitar jam 2 siang dan kami memberitahukan setiap warga yang datan bisa membawa alat gotong royong nya masing masing', 'Jl.Cemara 4', 'foto_6b0ad94a22d13.jpg', 'selesai', '2026-11-28 13:38:18');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan`
--

CREATE TABLE `tanggapan` (
  `id` int(10) NOT NULL,
  `pengaduan_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `isi_tanggapan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan`
--

INSERT INTO `tanggapan` (`id`, `pengaduan_id`, `admin_id`, `isi_tanggapan`, `created_at`) VALUES
(1, 1, 1, 'Laporan Anda sedang kami tindak lanjuti oleh dinas terkait.', '2026-11-17 08:21:14'),
(2, 3, 1, 'Laporan Anda sedang kami tindak lanjuti oleh dinas terkait.', '2026-11-17 08:38:30'),
(3, 2, 1, 'Maaf foto nya tidak ada terkirim disini', '2026-11-17 08:40:16'),
(4, 5, 1, 'Laporan anda sudah kami tanggapi, mohon untuk menunggu prosesnya', '2026-11-17 12:22:09'),
(5, 7, 1, 'baik pengaduan anda sudah terlaksanakan', '2026-11-30 11:01:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `role` enum('masyarakat','admin') NOT NULL DEFAULT 'masyarakat',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `no_hp`, `role`, `created_at`) VALUES
(1, 'NAZELA NUR SHIFA', 'zela@gmail.com', '$2y$10$BdCeWPkmBIbEC8I3ek5b7e8FaTL156XTCxz6By0HqXFlPf2Bneqie', '085166608086', 'admin', '2026-11-17 07:16:33'),
(2, 'Sril', 'sril@gmail.com', '$2y$10$NSwFI1lK4TRwIc7lR.3zFe85Fy0uYHHunCk5XdIXqcrXSnCHpj6B.', '087775990905', 'masyarakat', '2026-11-17 07:42:40'),
(3, 'ocha', 'ocha@gmail.com', '$2y$10$SCy5xI7Y3n.f.J0n.l9Y5OqeCZ2JJH1BTovIiC.5jFO4s1ETpoNsy', '081254678912', 'masyarakat', '2026-11-17 08:29:25'),
(4, 'intan', 'intan@gmail.com', '$2y$10$B8gSBouwcwApeW3OFCRW2Ox0ozpqX8fxWlG2A9Ty5YZJr.bRoy.Ve', '085166607978', 'masyarakat', '2026-11-17 09:02:32'),
(5, 'oktavia', 'okta@gmail.com', '$2y$10$aeoeaBCuLsX/oWw6yzsCaO5YV.YHlSMD0I8BaPZRdW.IdvWKe7sOS', '082162205971', 'masyarakat', '2026-11-17 10:43:58'),
(7, 'Mala', 'mala12@gmail.com', '$2y$10$Rz4Q3r9Q9AoB1HH.Y68T8uFYpEZzWFeeFBOfjhfvChsMSeteUMk0y', '088866728316', 'masyarakat', '2026-11-28 13:33:18'),
(8, 'ferdy', 'ferdy12@gmail.com', '$2y$10$PSaakguuI3aFNVV3JdWehefss.nEMOIVd5xPtPImWTn3NXO7Gt9K6', '085155508079', 'masyarakat', '2026-11-30 08:54:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tanggapan`
--
ALTER TABLE `tanggapan`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
