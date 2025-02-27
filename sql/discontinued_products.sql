-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2025 at 03:37 PM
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
-- Table structure for table `discontinued_products`
--

CREATE TABLE `discontinued_products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discontinued_products`
--

INSERT INTO `discontinued_products` (`id`, `product_name`, `created_on`, `updated_on`) VALUES
(1, 'Safari ME', '2025-02-07 22:31:55', '2025-02-07 22:31:55'),
(2, 'Safari ME XP', '2025-02-07 22:31:55', '2025-02-07 22:31:55'),
(3, 'Safari LT', '2025-02-07 22:32:16', '2025-02-07 22:32:16'),
(4, 'Cub Go', '2025-02-07 22:32:16', '2025-02-07 22:32:16'),
(5, 'Trek', '2025-02-07 22:32:26', '2025-02-07 22:32:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `discontinued_products`
--
ALTER TABLE `discontinued_products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `discontinued_products`
--
ALTER TABLE `discontinued_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
