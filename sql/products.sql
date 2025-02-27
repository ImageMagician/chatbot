-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2025 at 03:38 PM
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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `category` int(11) NOT NULL,
  `product_link` varchar(255) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `category`, `product_link`, `created_on`, `updated_on`) VALUES
(1, 'Safari', 1, 'https://lionenergy.com/products/lion-safari', '2025-02-05 20:58:19', '2025-02-19 18:07:05'),
(2, 'Safari XP', 1, 'https://lionenergy.com/products/lion-energy-safari-expansion-pack-xp', '2025-02-05 20:58:19', '2025-02-05 21:24:32'),
(3, 'Summit', 1, 'https://lionenergy.com/products/lion-summit', '2025-02-05 20:58:19', '2025-02-05 21:24:35'),
(4, 'UT 3500 BT-H', 2, 'https://lionenergy.com/products/ut-3500-bt-h', '2025-02-05 20:58:19', '2025-02-05 21:24:38'),
(5, 'UT 1300 BT-H', 2, 'https://lionenergy.com/products/ut-1300-bt-h', '2025-02-05 20:58:19', '2025-02-05 21:24:41'),
(6, 'UT 1300 BT', 2, 'https://lionenergy.com/products/ut-1300', '2025-02-05 20:58:19', '2025-02-05 21:24:44'),
(7, 'UT 700', 2, 'https://lionenergy.com/products/ut-700', '2025-02-05 20:58:19', '2025-02-05 21:24:46'),
(8, 'UT 250', 2, 'https://lionenergy.com/products/ut-250', '2025-02-05 20:58:19', '2025-02-05 21:24:49'),
(9, 'Eclipse Mag', 3, 'https://lionenergy.com/products/eclipse-mag', '2025-02-05 20:58:19', '2025-02-05 21:25:38'),
(10, 'Cub', 3, 'https://lionenergy.com/products/lion-cub', '2025-02-05 20:58:19', '2025-02-05 21:25:40'),
(11, 'Prowler', 3, 'https://lionenergy.com/products/lion-prowler', '2025-02-05 20:58:19', '2025-02-05 21:25:43'),
(12, 'Solar Power Bank', 3, 'https://lionenergy.com/products/lion-energy-solar-power-bank', '2025-02-05 20:58:19', '2025-02-05 21:25:45'),
(13, '100W 24V Solar Panel', 4, 'https://lionenergy.com/products/lion-100w-24v-solar-panel', '2025-02-05 21:05:57', '2025-02-05 21:27:12'),
(14, '100W 12V Solar Panel', 4, 'https://lionenergy.com/products/100w-lw-12v-solar-panel', '2025-02-05 21:05:57', '2025-02-05 21:27:15'),
(15, '50W 12V Solar Panel', 4, 'https://lionenergy.com/products/lion-50w-solar-panel', '2025-02-05 21:05:57', '2025-02-05 21:27:17'),
(16, '10W 6V Solar Panel', 4, 'https://lionenergy.com/products/lion-energy-10w-solar-panel-usb-a', '2025-02-05 21:05:57', '2025-02-05 21:27:19'),
(17, 'Savanna CC', 5, 'https://lionenergy.com/products/savanna-cc', '2025-02-05 21:17:35', '2025-02-05 21:27:22'),
(18, 'Savanna BC', 5, 'https://lionenergy.com/products/savanna-battery-charger', '2025-02-05 21:17:35', '2025-02-05 21:27:24'),
(19, 'Savanna IV', 5, 'https://lionenergy.com/products/savanna-iv-inverter-2000w', '2025-02-05 21:17:35', '2025-02-05 21:27:27'),
(20, 'EMP Bag', 5, 'https://lionenergy.com/products/emp-bag', '2025-02-05 21:01:25', '2025-02-05 21:27:29'),
(21, 'LED Light String', 5, 'https://lionenergy.com/products/outdoor-led-string-lights', '2025-02-05 21:01:25', '2025-02-05 21:27:31'),
(22, 'Solar Extension Cord', 5, 'https://lionenergy.com/products/anderson-cable', '2025-02-05 21:01:25', '2025-02-05 21:27:33'),
(23, 'Battery Warmer', 5, 'https://lionenergy.com/products/battery-warmer', '2025-02-05 21:01:25', '2025-02-05 21:27:35'),
(25, 'Sanctuary', 7, 'https://lionenergy.com/pages/sanctuary', '2025-02-20 22:06:12', '2025-02-20 22:06:57'),
(26, 'POWERSave', 7, 'https://lionenergy.com/pages/powersave', '2025-02-26 23:38:42', '2025-02-26 23:38:42'),
(27, 'Sanctuary 2', 7, 'https://lionenergy.com/pages/sanctuary', '2025-02-26 23:38:42', '2025-02-26 23:38:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product` (`product_name`),
  ADD KEY `category` (`category`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `categories` FOREIGN KEY (`category`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
