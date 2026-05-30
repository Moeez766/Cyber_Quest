git-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 27, 2026 at 10:03 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cyberquest`
--

-- --------------------------------------------------------

--
-- Table structure for table `challenges`
--

DROP TABLE IF EXISTS `challenges`;
CREATE TABLE IF NOT EXISTS `challenges` (
  `id` int NOT NULL AUTO_INCREMENT,
  `internal_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'EASY',
  `points` int DEFAULT '50',
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `internal_name` (`internal_name`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `challenges`
--

INSERT INTO `challenges` (`id`, `internal_name`, `display_name`, `category`, `difficulty`, `points`, `is_active`) VALUES
(1, 'sql_bypass', '01 // Admin Bypass', 'SQL INJECTION', 'HARD', 50, 1),
(2, 'xss_rogue', '02 // Rogue Script', 'CROSS-SITE SCRIPTING', 'MEDIUM', 40, 1),
(3, 'crypto_caesar', '03 // Intercepted Transmission', 'CRYPTOGRAPHY', 'HARD', 50, 1),
(4, 'osint_employee', '04 // Corporate Recon', 'OSINT', 'MEDIUM', 50, 1),
(5, 'stego_strings', '05 // File Intercept', 'STEGANOGRAPHY', 'EASY', 25, 1);

-- --------------------------------------------------------

--
-- Table structure for table `hint_unlocks`
--

DROP TABLE IF EXISTS `hint_unlocks`;
CREATE TABLE IF NOT EXISTS `hint_unlocks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `challenge_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unlocked_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hint_unlocks`
--

INSERT INTO `hint_unlocks` (`id`, `user_id`, `challenge_name`, `unlocked_at`) VALUES
(1, 1, 'xss_reflected', '2026-05-19 09:25:37'),
(2, 1, 'sqli_bypass', '2026-05-19 10:32:50'),
(3, 1, 'osint_source', '2026-05-22 10:18:16');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `message`, `created_at`) VALUES
(1, 1, 'helloooo', '2026-05-26 08:25:06'),
(2, 12, 'ready for todays challanges😎', '2026-05-26 08:26:41'),
(3, 1, 'lets goooo', '2026-05-26 08:27:28'),
(4, 1, 'feeling on fire🔥', '2026-05-26 08:33:22'),
(6, 12, 'ola', '2026-05-27 08:23:33'),
(7, 1, 'who\'s ready', '2026-05-27 08:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `solves`
--

DROP TABLE IF EXISTS `solves`;
CREATE TABLE IF NOT EXISTS `solves` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `challenge_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `solved_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_solve` (`user_id`,`challenge_name`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solves`
--

INSERT INTO `solves` (`id`, `user_id`, `challenge_name`, `solved_at`) VALUES
(1, 1, 'xss_reflected', '2026-05-13 11:05:52'),
(2, 1, 'sqli_bypass', '2026-05-13 11:06:22'),
(3, 5, 'sqli_bypass', '2026-05-13 13:11:55'),
(4, 1, 'osint_source', '2026-05-13 15:35:52'),
(5, 11, 'crypto_caesar', '2026-05-13 16:07:06'),
(6, 11, 'stego_strings', '2026-05-13 16:10:04'),
(7, 11, 'sqli_bypass', '2026-05-13 16:45:46');

-- --------------------------------------------------------

--
-- Table structure for table `target_admin_users`
--

DROP TABLE IF EXISTS `target_admin_users`;
CREATE TABLE IF NOT EXISTS `target_admin_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'admin',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `target_admin_users`
--

INSERT INTO `target_admin_users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'SuperSecretSuperLongPassword123!@#', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `score` int DEFAULT '0',
  `role` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `score`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$khvKkGiqD5vAE4cw5zY2buuoM2cyvopcTPeVRdmdYv1OobLQ9hVs6', 115, 'admin', '2026-05-22 08:30:02'),
(2, 't_user', '$2y$10$VsbIHGo39aPm0VXklloydugE3vceM.bmzqczgMgnkwxLpZJF58AwK', 50, 'user', '2026-05-22 08:30:02'),
(9, 'Playboy', '$2y$10$2Reyjgk7CE6JJJDde3PQiursH2pYeqqa0HZ12A9esP6EtE0f0OAUq', 100, 'user', '2026-05-22 08:30:02'),
(10, 'Yippe', '$2y$10$b8AhRNQ3BK79ujFBRtrqJOfodvZiHmTgtaQDEzLl8rSx.5htPpxy.', 10, 'user', '2026-05-22 08:30:02'),
(11, 'MKSV', '$2y$10$v.nNeKjqBfT6ujyQYomZ6uokfsUT57rCLegAuV8fLG02SgBSZo/4K', 105, 'user', '2026-05-22 08:30:02'),
(12, 'user', '$2y$10$cg/yzdbutKjUbqv2w0n4UOEsa80aQwUXmc4bG7U/vGtaw36IF.A4u', 40, 'user', '2026-05-22 08:35:36'),
(13, 'user1', '$2y$10$xhiz5TfqRI36mItWihJ4pu3qiPnG51SjYW8Ac.VC1300gBaMkA6ui', 0, 'user', '2026-05-27 09:34:45');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
