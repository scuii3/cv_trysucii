-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 16, 2025 at 02:38 PM
-- Server version: 8.0.44
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_cv_scuii`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `tanggal_lahir`, `alamat`, `email`, `telepon`, `deskripsi`, `foto`) VALUES
(1, 'Try Suci Wulandari ', '2004-11-03', 'Jl. Limusnunggal No. 21, Kecamatan Cibeureum, Kota Sukabumi', 'trysuciwd@gmail.com', '085759860244', 'Seorang mahasiswa semester 5 yang senang belajar & mencoba hal baru.', 'suci.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int UNSIGNED NOT NULL,
  `biodata_id` int UNSIGNED NOT NULL,
  `nama_skill` varchar(100) NOT NULL,
  `level` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `biodata_id`, `nama_skill`, `level`) VALUES
(1, 1, 'Bahasa Inggris', 'B1'),
(2, 1, 'Photos & Videos Editing', 'Basic'),
(3, 1, 'Ms.Office', 'Intermediate'),
(4, 1, 'Public Speaking', 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int UNSIGNED NOT NULL,
  `biodata_id` int UNSIGNED NOT NULL,
  `institusi` varchar(100) NOT NULL,
  `gelar` varchar(100) NOT NULL,
  `tahun_mulai` year NOT NULL,
  `tahun_selesai` year NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `biodata_id`, `institusi`, `gelar`, `tahun_mulai`, `tahun_selesai`) VALUES
(1, 1, 'Universitas Muhammadiyah Sukabumi', 'S1 Teknik Informatika', '2023', '2027'),
(2, 1, 'SMAS Azzainiyyah', 'Ilmu Pengetahuan Sosial', '2020', '2023');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int UNSIGNED NOT NULL,
  `biodata_id` int UNSIGNED NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `perusahaan` varchar(100) NOT NULL,
  `tahun_mulai` date NOT NULL,
  `tahun_selesai` date DEFAULT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `biodata_id`, `posisi`, `perusahaan`, `tahun_mulai`, `tahun_selesai`, `deskripsi`) VALUES
(1, 1, 'Wakil Ketua Osis', 'SMAS Azzainiyyah', '2021-08-01', '2022-08-01', ''),
(2, 1, 'Anggota Humas', 'Himpunan Mahasiswa Teknik Informatika\r\nUMMI', '2024-09-07', '2025-08-15', ''),
(3, 1, 'Anggota PTPS', 'BAWASLU KOTA SUKABUMI', '2024-10-27', '2024-11-29', 'Mengawasi tempat pemungutan suara PEMILU 2024'),
(4, 1, 'BENDAHARA 1', 'BEM Fakultas SAINTEK UMMI', '2025-10-04', '2026-06-01', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
