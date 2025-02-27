-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2025 at 03:36 PM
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
-- Database: `aifaq`
--

-- --------------------------------------------------------

--
-- Table structure for table `user_login_tokens`
--

CREATE TABLE `user_login_tokens` (
  `id` int(11) NOT NULL,
  `user_id` int(50) NOT NULL,
  `token` varchar(150) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_login_tokens`
--

INSERT INTO `user_login_tokens` (`id`, `user_id`, `token`, `created_on`) VALUES
(5, 11, '7826d4bad1041577128bdc723b5a9ab0ad74a44ee745261e9a577f19352cb64f5aa431fa203a06116ad1051ac712e8c7f8dce70351755e92dce44edbc3f4b2f2', '2025-02-14 23:31:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_login_tokens`
--
ALTER TABLE `user_login_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_login_tokens`
--
ALTER TABLE `user_login_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_login_tokens`
--
ALTER TABLE `user_login_tokens`
  ADD CONSTRAINT `users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
