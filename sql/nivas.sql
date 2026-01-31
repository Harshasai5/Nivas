-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 17, 2025 at 02:01 PM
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
-- Database: `nivas`
--

-- --------------------------------------------------------

--
-- Table structure for table `boys_hostels`
--

CREATE TABLE `boys_hostels` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `facilities` text DEFAULT NULL,
  `location` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `boys_hostels`
--

INSERT INTO `boys_hostels` (`id`, `name`, `price`, `facilities`, `location`, `phone`, `image`) VALUES
(1, 'Collage boys hostel', '100000', 'free wifi\r\ncontinious hot water\r\nunlimited food\r\nstudy room', 'https://maps.app.goo.gl/6Nw6eKedeucoDPJm9', '8374241149', 'cbh_demo.png');

-- --------------------------------------------------------

--
-- Table structure for table `girls_hostels`
--

CREATE TABLE `girls_hostels` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `facilities` text DEFAULT NULL,
  `location` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `girls_hostels`
--

INSERT INTO `girls_hostels` (`id`, `name`, `price`, `facilities`, `location`, `phone`, `image`) VALUES
(1, 'collage girls hostel', '100000', 'Well-ventilated rooms with attached toilets\r\nFace recognition-based automated attendance system\r\n24x7 CCTV surveillance for enhanced security\r\nRound-the-clock security\r\nDedicated sick room and 24/7 medical assistance\r\nHigh-speed Wi-Fi Internet facility for each inmate\r\nWell-equipped, hygienic dining hall and mess facility\r\nIn-house General Stores with Xerox facility\r\n24/7 water supply\r\nUninterrupted power supply with backup\r\nHot water facility (solar-powered geysers)\r\nWashing machines for laundry\r\nIndoor and outdoor games facilities\r\nYoga Hall (Girls Hostel only)', 'https://maps.app.goo.gl/d57UnQu4nDSLZi467', '9398657648', 'cgh_demo.png');

-- --------------------------------------------------------

--
-- Table structure for table `rental_homes`
--

CREATE TABLE `rental_homes` (
  `id` int(11) NOT NULL,
  `home_name` varchar(255) DEFAULT NULL,
  `gender` enum('Boys','Girls') NOT NULL,
  `price` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `location` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_homes`
--

INSERT INTO `rental_homes` (`id`, `home_name`, `gender`, `price`, `address`, `location`, `phone`, `image`) VALUES
(1, 'Manidweedam', 'Girls', '2000', 'back side of avg ', 'https://maps.app.goo.gl/V7of6SkmwGeNrU2p6', '8919892669', 'rh_demo.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `boys_hostels`
--
ALTER TABLE `boys_hostels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `girls_hostels`
--
ALTER TABLE `girls_hostels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rental_homes`
--
ALTER TABLE `rental_homes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `boys_hostels`
--
ALTER TABLE `boys_hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `girls_hostels`
--
ALTER TABLE `girls_hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rental_homes`
--
ALTER TABLE `rental_homes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
