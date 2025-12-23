-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2025 at 01:04 PM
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
-- Database: `sistempegawaiphp`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `idabsensi` int(11) NOT NULL,
  `idpengguna` int(11) NOT NULL,
  `absenmasuk` varchar(25) NOT NULL,
  `absenpulang` varchar(25) NOT NULL,
  `absenmasukstatus` varchar(50) NOT NULL,
  `absenpulangstatus` varchar(50) NOT NULL,
  `fotomasuk` text NOT NULL,
  `fotopulang` text NOT NULL,
  `status` varchar(50) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengajuancuti`
--

CREATE TABLE `pengajuancuti` (
  `idpengajuancuti` int(21) NOT NULL,
  `id` int(21) NOT NULL,
  `waktu` date NOT NULL DEFAULT current_timestamp(),
  `judul` varchar(121) NOT NULL,
  `deskripsi` varchar(121) NOT NULL,
  `tanggalawal` date NOT NULL,
  `tanggalakhir` date NOT NULL,
  `lampiran` varchar(121) NOT NULL,
  `status` varchar(121) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturanpetaawal`
--

CREATE TABLE `pengaturanpetaawal` (
  `option_name` varchar(16) NOT NULL,
  `option_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturanpetaawal`
--

INSERT INTO `pengaturanpetaawal` (`option_name`, `option_value`) VALUES
('default_lat', '-8.251889'),
('default_lng', '115.076818'),
('default_zoom', '15');

-- --------------------------------------------------------

--
-- Table structure for table `penggajian`
--

CREATE TABLE `penggajian` (
  `idpenggajian` int(21) NOT NULL,
  `id` int(21) NOT NULL,
  `tahun` varchar(121) NOT NULL,
  `bulan` varchar(121) NOT NULL,
  `gaji` varchar(121) NOT NULL,
  `lembur` varchar(121) NOT NULL,
  `totalakhir` varchar(121) NOT NULL,
  `catatan` varchar(121) NOT NULL,
  `potongan` varchar(121) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='potongan';

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nip` varchar(25) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `telepon` varchar(12) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `fotoprofil` varchar(255) NOT NULL,
  `level` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `nip`, `nama`, `email`, `password`, `telepon`, `jabatan`, `alamat`, `fotoprofil`, `level`) VALUES
(1, '123', 'Administrator', 'admin@gmail.com', 'admin', '0812345678', 'Admin', '<p>Jl. Palembang</p>\r\n', 'Untitled.png', 'Admin'),
(14, '06173090512', 'Sugeng', 'sugeng@gmail.com', 'sugeng', '084921849124', 'Pegawai', '<p>Jl. Palembang</p>\r\n', 'produk14 (1).jfif', 'Pegawai'),
(15, 'yanto', 'Yanto', 'yanto@gmail.com', 'yanto', '08912859125', 'Pegawai', '<p>Jl. Palembang</p>\r\n', 'user.jpg', 'Pegawai'),
(16, '234', 'Budi', 'budi@gmail.com', '123', '08491289412', 'Pegawai', '<p>Jl. Palembang</p>\r\n', 'produk7 (1).jpg', 'Pegawai'),
(17, '999', 'Vivin', 'vivin@gmail.com', '999', '08591289512', 'Pegawai', '<p>Jl. Palembang</p>\r\n', 'Untitled.png', 'Pegawai'),
(18, '000', 'Agus', 'agus@gmail.com', '000', '08591285912', 'Pegawai', '<p>Jl. Palembang</p>\r\n', 'Untitled.png', 'Pegawai'),
(19, '0710298541', 'Udin', 'udin@gmail.com', 'udin', '08989124242', 'Pegawai', '<p>Jl. Palembang</p>\r\n', 'Untitled.png', 'Pegawai'),
(20, '071412', 'Husen', 'husen@gmail.com', 'husen', '089512895821', 'Pegawai', '<p>Jl. Palembang</p>\r\n', 'Untitled.png', 'Pegawai'),
(21, '', 'Hari Pratomo', 'hari@gmail.com', 'hari', '08951289512', 'Pegawai', '<p>Jl. Palembang</p>\r\n', '3fc2caf6-118c-457d-8a28-8868c1753fda.jpeg', 'Pegawai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`idabsensi`);

--
-- Indexes for table `pengajuancuti`
--
ALTER TABLE `pengajuancuti`
  ADD PRIMARY KEY (`idpengajuancuti`);

--
-- Indexes for table `penggajian`
--
ALTER TABLE `penggajian`
  ADD PRIMARY KEY (`idpenggajian`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `idabsensi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengajuancuti`
--
ALTER TABLE `pengajuancuti`
  MODIFY `idpengajuancuti` int(21) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `penggajian`
--
ALTER TABLE `penggajian`
  MODIFY `idpenggajian` int(21) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
