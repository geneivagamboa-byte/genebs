-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 22, 2025 at 07:25 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `reservation_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `reservation_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  PRIMARY KEY (`reservation_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `full_name`, `email`, `phone`, `address`, `checkin`, `checkout`) VALUES
(1, 'egenbs', 'geneivagamboa@gmail.com', '-0-998765', 'san gab', '2025-10-05', '2025-10-10'),
(2, 'egenbs', 'geneivagamboa@gmail.com', '-0-998765', 'san gab', '2025-10-05', '2025-10-10'),
(3, 'egenbs', 'geneivagamboa@gmail.com', '-0-998765', 'san gab', '2025-10-05', '2025-10-10'),
(4, 'egenbs', 'geneivagamboa@gmail.com', '-0-998765', 'san gab', '2025-10-05', '2025-10-10'),
(5, 'egenbs', 'geneivagamboa@gmail.com', '-0-998765', 'san gab', '2025-10-05', '2025-10-10'),
(6, 'egenbs', 'geneivagamboa@gmail.com', '-0-998765', 'san gab', '2025-10-05', '2025-10-10');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
