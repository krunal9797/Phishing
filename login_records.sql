-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 27, 2026 at 08:08 PM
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
-- Database: `phish`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_records`
--

DROP TABLE IF EXISTS `login_records`;
CREATE TABLE IF NOT EXISTS `login_records` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL DEFAULT 'password',
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `action` varchar(100) NOT NULL DEFAULT 'login',
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_records`
--

INSERT INTO `login_records` (`id`, `type`, `email`, `password`, `timestamp`, `action`, `deleted_at`) VALUES
(1, 'facebook', 'gamitkrunal7777@gmail.com', '$2y$10$EPSKfDEcnfa1tkE/7P93BekY5lMqWNi6onvYTU1E46F4zPBSH0p/a', '2026-12-27 19:34:41', 'login', NULL),
(2, 'google', 'gamitkrunal7997@gmail.com', '$2y$10$NCuwXlkmssJb1z8cih99EOUZ40nJqnroIBLCvTkCU0ag31vbxtpsi', '2026-12-27 19:39:26', 'login', NULL),
(3, 'google', 'gamitkrunal7997@gmail.com', '$2y$10$8XqBdS826pevvTbaVq5ch.U5p03DNrPu3HX7CXKmWBF36PL6.zxNm', '2026-12-27 19:39:29', 'login', NULL),
(4, 'google', 'gamitkrunal7997@gmail.com', '$2y$10$v04MWMEC.HCyrbZ41AtNLeo1d6.PKAppI5keNxvEjF2XON9mdczlm', '2026-12-27 19:41:34', 'login', NULL),
(5, 'Khakhi', 'gamitkrunal7777@gmail.com', '$2y$10$sxPP3T622ZVpPRjCZC0RCuG4cSvAuV80Wt4F9FrrO4JA6L.jqrxf2', '2026-12-27 19:58:18', 'login', '2026-12-28 01:32:29');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
