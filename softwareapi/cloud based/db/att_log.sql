-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 25, 2023 at 09:12 PM
-- Server version: 10.11.6-MariaDB
-- PHP Version: 8.1.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `itkhama1_zktCloud`
--

-- --------------------------------------------------------

--
-- Table structure for table `att_log`
--

CREATE TABLE `att_log` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `log_date` varchar(255) NOT NULL,
  `log_time` varchar(255) NOT NULL,
  `log_status` varchar(255) DEFAULT NULL,
  `device_sn` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `att_log`
--

INSERT INTO `att_log` (`id`, `user_id`, `log_date`, `log_time`, `log_status`, `device_sn`) VALUES
(1, '1', '2023-12-26', '05:08:33', '', 'CJRJ194260878'),
(2, '1', '2023-12-26', '05:08:59', '', 'CJRJ194260878');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `att_log`
--
ALTER TABLE `att_log`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `att_log`
--
ALTER TABLE `att_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
