-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2026 at 01:11 AM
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
-- Database: `dbekskul`
--

-- --------------------------------------------------------

--
-- Table structure for table `detailkehadiran`
--

CREATE TABLE `detailkehadiran` (
  `IdKehadiran` int(11) NOT NULL,
  `NIS` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ekskul`
--

CREATE TABLE `ekskul` (
  `idEkskul` int(11) NOT NULL,
  `NamaEkskul` varchar(50) NOT NULL,
  `JadwalEkskul1` varchar(50) NOT NULL,
  `JadwalEkskul2` varchar(50) NOT NULL,
  `NIP` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ekskul`
--

INSERT INTO `ekskul` (`idEkskul`, `NamaEkskul`, `JadwalEkskul1`, `JadwalEkskul2`, `NIP`) VALUES
(23123, 'dfdsf', 'sfsdfsd', '2rwedf', '4434343'),
(3232342, 'eqwweq', 'zccxz', 'zccxz', '4434343');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `NIP` varchar(20) NOT NULL,
  `Namaguru` varchar(50) NOT NULL,
  `TanggalLahir` date NOT NULL,
  `NomorHP` varchar(13) NOT NULL,
  `Alamat` varchar(300) NOT NULL,
  `Password` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`NIP`, `Namaguru`, `TanggalLahir`, `NomorHP`, `Alamat`, `Password`) VALUES
('121212', 'Siapa aja boleh', '2026-06-10', '29119239', 'qkwekqwkeqw', '123123123'),
('4434343', 'Zalika', '2010-01-29', '123456', 'di mana aje', 'iwuw');

-- --------------------------------------------------------

--
-- Table structure for table `kehadiran`
--

CREATE TABLE `kehadiran` (
  `IdKehadiran` int(11) NOT NULL,
  `TanggalKehadiran` date NOT NULL,
  `StatusKehadiran` varchar(10) NOT NULL,
  `IdEkskul` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kehadiran`
--

INSERT INTO `kehadiran` (`IdKehadiran`, `TanggalKehadiran`, `StatusKehadiran`, `IdEkskul`) VALUES
(987, '2026-05-31', 'Non-Aktif', 23123),
(4233, '2026-06-19', 'Event', 3232342);

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `No_Polisi` varchar(15) NOT NULL,
  `Type` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`No_Polisi`, `Type`) VALUES
('B1234JENO', 'Honda ADV 160'),
('B5566RTY', 'Yamaha Aerox');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `idPengumuman` int(11) NOT NULL,
  `TanggalPengumuman` date NOT NULL,
  `IsiPengumuman` text NOT NULL,
  `NIS` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `NIS` int(11) NOT NULL,
  `Namasiswa` varchar(50) NOT NULL,
  `TanggalLahir` date NOT NULL,
  `NomorHP` varchar(13) NOT NULL,
  `Alamat` varchar(300) NOT NULL,
  `Password` varchar(15) NOT NULL,
  `idEkskul1` int(11) NOT NULL,
  `idEkskul2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`NIS`, `Namasiswa`, `TanggalLahir`, `NomorHP`, `Alamat`, `Password`, `idEkskul1`, `idEkskul2`) VALUES
(12121, 'asuuu', '2026-06-27', '000000', 'Yomss', '111111111', 3232342, 23123);

-- --------------------------------------------------------

--
-- Table structure for table `statuskehadiran`
--

CREATE TABLE `statuskehadiran` (
  `statusekskul` varchar(50) NOT NULL,
  `statussiswa` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statuskehadiran`
--

INSERT INTO `statuskehadiran` (`statusekskul`, `statussiswa`) VALUES
('Aktif', 'Hadir'),
('Non-Aktif', 'Izin'),
('Event', 'Alpha');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detailkehadiran`
--
ALTER TABLE `detailkehadiran`
  ADD KEY `kehadiran_ibfk_1` (`IdKehadiran`),
  ADD KEY `siswa_ibfk_4` (`NIS`);

--
-- Indexes for table `ekskul`
--
ALTER TABLE `ekskul`
  ADD PRIMARY KEY (`idEkskul`),
  ADD KEY `fkNIP` (`NIP`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`NIP`);

--
-- Indexes for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD PRIMARY KEY (`IdKehadiran`),
  ADD KEY `kehadiran_ibfk_3` (`IdEkskul`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`No_Polisi`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`idPengumuman`),
  ADD KEY `fkSiswa` (`NIS`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`NIS`),
  ADD KEY `siswa_ibfk_1` (`idEkskul1`),
  ADD KEY `siswa_ibfk_2` (`idEkskul2`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detailkehadiran`
--
ALTER TABLE `detailkehadiran`
  ADD CONSTRAINT `kehadiran_ibfk_1` FOREIGN KEY (`IdKehadiran`) REFERENCES `kehadiran` (`IdKehadiran`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `siswa_ibfk_4` FOREIGN KEY (`NIS`) REFERENCES `siswa` (`NIS`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ekskul`
--
ALTER TABLE `ekskul`
  ADD CONSTRAINT `fkNIP` FOREIGN KEY (`NIP`) REFERENCES `guru` (`NIP`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD CONSTRAINT `kehadiran_ibfk_3` FOREIGN KEY (`IdEkskul`) REFERENCES `ekskul` (`idEkskul`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `fkSiswa` FOREIGN KEY (`NIS`) REFERENCES `siswa` (`NIS`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`idEkskul1`) REFERENCES `ekskul` (`idEkskul`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`idEkskul2`) REFERENCES `ekskul` (`idEkskul`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
