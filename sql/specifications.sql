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
-- Table structure for table `specifications`
--

CREATE TABLE `specifications` (
  `id` int(11) NOT NULL,
  `product` int(11) NOT NULL,
  `spec_key` varchar(100) NOT NULL,
  `spec_value` text NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Specifications for each product';

--
-- Dumping data for table `specifications`
--

INSERT INTO `specifications` (`id`, `product`, `spec_key`, `spec_value`, `created_on`, `updated_on`) VALUES
(1, 1, 'Weight', '57.3 lbs', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(2, 1, 'Dimensions', '20\" x 13.3\" x 13.3\"', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(3, 1, 'Output Ports', '4 AC (pure sine wave), 1 30A, 2x USB-A 5V @3A each, 2x USB-C 20V @ 3A (60W max), 1 12V @ 15A', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(4, 1, 'Input', '1 24V Anderson™ Compatible', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(5, 1, 'Watt Hours', '1,612', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(6, 1, 'Battery Chemistry', 'LiFePO4', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(7, 1, 'Power Output/Inverter', '3,000W continuous / 6,000 surge', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(8, 1, 'Life Cycles', '3,500+', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(9, 1, 'Charge Retention', '1+ year', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(10, 1, 'Certifications', 'CE, FCC, RoHS', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(11, 1, 'Charge Capacity (AC)', '102-130 / max 45-65Hz', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(12, 1, 'Minimum Charge Time', '2h 35m', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(13, 1, 'Charge Capacity (Solar/DC)', '600W 24~ 60V MPPT', '2025-02-06 05:14:34', '2025-02-06 05:14:34'),
(14, 2, 'Weight', '50.7 lbs.', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(15, 2, 'Dimensions', '16.9\" x 10.2\" x 9.8\"', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(16, 2, 'Watt Hours', '2,688', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(17, 2, 'Battery Chemistry', 'LiFePO4', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(18, 2, 'Life Cycles', '3,500+', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(19, 2, 'Charge Retention', '1+ year', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(20, 2, 'Minimum Charge Time', '4h 30m with main Safari™ unit', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(21, 3, 'Weight', '18 lbs.', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(22, 3, 'Dimensions', '13.25\" x 7.25\" x 7.25\"', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(23, 3, 'Output Ports', '2 AC (pure sine wave), 2x USB-A 5V @ 2.4A each, 2x USB-C 20V @ 3A (60W max), 1 12V @ 15A', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(24, 3, 'Input', 'AC, 12V Anderson™ Compatible, 12V USB', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(25, 3, 'Watt Hours', '665Wh', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(26, 3, 'Battery Chemistry', 'LiFePO4', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(27, 3, 'Power Output/Inverter', '530W Pure Sine Wave', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(28, 3, 'Life Cycles', '3,500+', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(29, 3, 'Charge Retention', '1+ year', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(30, 3, 'Charge Capacity (AC)', '13-22V, 10A, 150W', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(31, 3, 'Minimum Charge Time', '4-5 hours via AC, 4-6 hours solar', '2025-02-06 05:22:41', '2025-02-06 05:22:41'),
(32, 4, 'Weight', '72.31 lbs', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(33, 4, 'Dimensions', '13.85\" x 7.64\" x 7.64', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(34, 4, 'Amp Hours', '280', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(35, 4, 'Discharge', '150A continuous / 280A (50 seconds)', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(36, 4, 'Charge retention', '1+ years', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(37, 4, 'Operating Temperature', '32° to 113° F. Internal heating component keeps battery at optimal temperature.', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(38, 4, 'Post material', 'Stainless steel', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(39, 4, 'Warranty', 'Limited lifetime', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(40, 5, 'Weight', '25.5 lbs.', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(41, 5, 'Dimensions', '10.2\" x 6.6\" x 8.8\" (9.8\" with posts)', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(42, 5, 'Chemistry', 'LiFePO4', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(43, 5, 'Capacity', '1,344Wh / 105Ah', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(44, 5, 'Output', '150A continuous discharge', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(45, 5, 'Life cycles', '3,500+ at 100% depth of discharge', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(46, 5, 'Charge retention', '2 years', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(47, 5, 'Operating Temperature', '32° to 113° F. Internal heating component keeps battery at optimal temperature.', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(48, 5, 'Maximum Charge Rate', '100A', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(49, 5, 'Certifications', 'FCC, UL, 1642, RoHS, CE', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(50, 5, 'Warranty', 'Limited lifetime', '2025-02-06 05:29:12', '2025-02-06 05:29:12'),
(51, 6, 'Weight', '25.5 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(52, 6, 'Dimensions', '10.2\" x 6.6\" x 8.8\" (9.8\" with posts)', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(53, 6, 'Chemistry', 'LiFePO4', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(54, 6, 'Capacity', '1,344Wh / 105Ah', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(55, 6, 'Output', '150A continuous discharge', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(56, 6, 'Life cycles', '3,500+ at 100% depth of discharge', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(57, 6, 'Charge retention', '2 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(58, 6, 'Operating Temperature', '32° to 113° F', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(59, 6, 'Maximum Charge Rate', '100A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(60, 6, 'Certifications', 'FCC, UL, 1642, RoHS, CE', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(61, 6, 'Warranty', 'Limited lifetime', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(62, 7, 'Weight', '17 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(63, 7, 'Dimensions', '10.2\" x 6.2\" x 8.8\" (9.8\" with posts)', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(64, 7, 'Chemistry', 'LiFePO4', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(65, 7, 'Capacity', '716Wh / 56Ah', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(66, 7, 'Output', '100A continuous discharge', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(67, 7, 'Life cycles', '3,500+ at 100% depth of discharge', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(68, 7, 'Charge retention', '2 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(69, 7, 'Operating Temperature', '32° to 113° F', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(70, 7, 'Maximum Charge Rate', '50A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(71, 7, 'Certifications', 'FCC, UL, 1642, RoHS, CE', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(72, 7, 'Warranty', '10 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(73, 8, 'Weight', '5.2 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(74, 8, 'Dimensions', '7.1\" x 3.0\" x 6.6\" (7.1\" with wingnuts)', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(75, 8, 'Chemistry', 'LiFePO4', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(76, 8, 'Capacity', '256Wh / 20Ah', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(77, 8, 'Output', '35A continuous discharge', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(78, 8, 'Life cycles', '2,500+ at 100% depth of discharge', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(79, 8, 'Charge retention', '1 year', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(80, 8, 'Operating Temperature', '32° to 113° F', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(81, 8, 'Maximum Charge Rate', '20A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(82, 8, 'Certifications', 'FCC, RoHS, CE', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(83, 8, 'Warranty', '7 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(84, 9, 'Weight', '2 lbs', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(85, 9, 'Dimensions', '8.5\" x 3.5\" x 1.3\"', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(86, 9, 'Chemistry', 'Lithium NCA', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(87, 9, 'Capacity', '99.9Wh / 27,000mAh', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(88, 9, 'Input', 'via USB-C (Charging Cable & Adapter Included)', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(89, 9, 'Output Ports', '3X Qi Wireless Charger – 10W / 5W /2W, 2X USB-A Ports – 5V @ 2.4A Each, 1X USB-C Port – PD 60W / 85W', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(90, 9, 'Life cycles', '1,000+', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(91, 9, 'Charge retention', '1 year', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(92, 9, 'Warranty', '5 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(93, 10, 'Weight', '10.2 oz.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(94, 10, 'Dimensions', '8.5\" x 3.5\" x 1.3\"', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(95, 10, 'Chemistry', 'Lithium-Ion', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(96, 10, 'Capacity', '10,000mAh/37Wh', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(97, 10, 'Output Ports (USB)', '2x USB-A, 1x USB-C', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(98, 10, 'USB-C Input/Output', 'PD18W / PD20W', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(99, 10, 'USB-A1 & USB-A2 Output', 'Up to 18W', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(100, 10, 'Certifications', 'FCC, RoHS', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(101, 10, 'Warranty', '5 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(102, 11, 'Weight', '1.2 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(103, 11, 'Dimensions', '6.8\" x 3.7\" x 1\"', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(104, 11, 'Outputs', 'Wireless Charger – 10W, 2X USB-A Ports – 5V @ 3A Each, 1X USB-C Port – 5V @ 3A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(105, 11, 'Input', 'Micro USB or via USB-C (Micro USB Charging Cable Included)', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(106, 11, 'Charge Time (Wall)', '8+ hours', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(107, 11, 'Battery', 'Lithium Polymer', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(108, 11, 'Life Cycles', '300+', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(109, 11, 'Rated Capacity', '20,000mAh/74Wh', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(110, 11, 'Warranty', '5 year', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(111, 11, 'Certification', 'FCC Part 15 Subpart B, RoHS, CE', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(112, 12, 'Weight', '0.48 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(113, 12, 'Dimensions', '5.3\" x 2.75\" x 0.78\"', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(114, 12, 'Output', '(USB-A) 5V @ 2.1A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(115, 12, 'Input', '(USB-C) 5V @ 2.1A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(116, 12, 'Charge Time (Wall)', '8+ hours', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(117, 12, 'Battery', 'Lithium Polymer', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(118, 12, 'Life Cycles', '300+', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(119, 12, 'Rated Capacity', '8,000mAh/29.6Wh', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(120, 12, 'Warranty', '5 year', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(121, 12, 'Flashlight', '200 Lumens', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(122, 13, 'Weight', '8.5 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(123, 13, 'Dimensions', '23.5\" x 40.875\" x 0.75\" (unfolded), 23.5\" x 20.4375\" x 1.5\"', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(124, 13, 'Rated Power', '100W / 24V @ 2.78A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(125, 13, 'Panel Type', 'Monocrystalline', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(126, 13, 'Life Cycles', '20 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(127, 13, 'Warranty', '5 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(128, 13, 'Short-Circuit Current (ISC) / Open Circuit Voltage (VOC)', '3.13A / 43.2V', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(129, 13, 'Maximum Power Point Current (Impp) / Maximum Power Point Voltage (Vmpp)', '2.85A / 35V', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(130, 14, 'Weight', '8.5 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(131, 14, 'Dimensions', '23.5\" x 40.875\" x 0.75\" (unfolded), 23.5\" x 20.4375\" x 1.5\"', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(132, 14, 'Rated Power', '100W / 12V @ 5.84A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(133, 14, 'Panel Type', 'Monocrystalline', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(134, 14, 'Life Cycles', '20 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(135, 14, 'Warranty', '5 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(136, 14, 'Short-Circuit Current (ISC) / Open Circuit Voltage (VOC)', '6.14A / 20.52V', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(137, 14, 'Maximum Power Point Current (Impp) / Maximum Power Point Voltage (Vmpp)', '2.85A / 35V', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(138, 15, 'Weight', '3 lbs.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(139, 15, 'Dimensions', '11.25\" x 11.25\" x 1.63\" (folded), 46\" x 11.25\" x 0.75\" (unfolded)', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(140, 15, 'Rated Power', '50W', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(141, 15, 'Panel Type', 'Monocrystalline', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(142, 15, 'Life Cycles', '20 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(143, 15, 'USB-A Output', '5V @ 3A (15W max)', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(144, 15, 'USB-C Output', '5V @ 3A, 12V @ 2,25A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(145, 15, 'VOC Output', '22 VOC', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(146, 15, 'Max Barrel Output', '18V @ 2.7A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(147, 15, 'Barrel Port Size', '5.5mm x 2.1mm', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(148, 15, 'Warranty', '5 years', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(149, 16, 'Weight', '8.3 oz.', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(150, 16, 'Dimensions', '7.8\" x 14.5\"', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(151, 16, 'Output Port', 'USB-A 5V @ 1.5A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(152, 16, 'Max power (Pmax)', '10W', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(153, 16, 'Max voltage (Vmp)', 't6.16V', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(154, 16, 'Open circuit voltage (VoC)', '7.39V', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(155, 16, 'Short circuit current (Isc)', '1.71A', '2025-02-06 05:59:10', '2025-02-06 05:59:10'),
(156, 17, 'Description', 'Safely regulates solar input for charging your Lion batteries. It monitors and adjusts its input to regulate the current from your solar system. The Savanna CC™ maintains optimal power output from your solar panels', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(157, 17, 'Solar Input', '30A, 400W max', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(158, 17, 'Controller type', 'Maximum Power Point Tracking (MPPT) charge controller', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(159, 18, 'Description', 'Charges 12V lithium batteries', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(160, 18, 'Charging rate', '45A, 14.6 VDC, 650W', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(161, 18, 'Optimal batteries', '50Ah, 100Ah, and 200Ah lithium batteries', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(162, 18, 'Compatibility', 'All 12V Lion Energy lithium batteries that are 50Ah and greater', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(163, 18, 'Chemistry', 'LiFePO4 compatible', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(164, 19, 'Description', 'Pure sine wave inverter for lithium systems. 12V DC to 110V/120V AC converter', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(165, 19, 'Output (continuous)', '2,000W', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(166, 19, 'Output (peak)', '2,500W', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(167, 19, 'Conversion efficiency', '>90%', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(168, 20, 'Certification', 'Tested and certified MIL-Spec by the US Military', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(169, 20, 'Protection Level', 'EMP, HEMP, or other transient EMIs', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(170, 20, 'MIL-SPEC Standard', 'MIL-SPEC-461G R5-10', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(171, 20, 'Dimensions', 'Exterior 16\" x 20.5\" x 26.8\" Interior 15\" x 19.5\" x 26\"', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(172, 21, 'Box Weight', '2 lbs.', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(173, 21, 'Watts', '2 watts per light bulb', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(174, 21, 'Box Dimensions', '11\" x 9\" x 3\"', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(175, 22, 'Compatibility', 'Anderson™ compatible connectors', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(176, 22, 'Amperage', '25A', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(177, 23, 'Dimensions', '13\" x 3\" x .2\"', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(178, 23, 'Eyelet inner diameter', '6 mm', '2025-02-06 06:32:20', '2025-02-06 06:32:20'),
(179, 27, 'Max PV input power', '12kW/15kW', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(180, 27, 'MPPT input voltage range', '120-500V', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(181, 27, 'Max input current per MPPT', '14A*4', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(182, 27, 'Max short circuit current per MPPT', '22A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(183, 27, 'AC solal max', '8kW', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(184, 27, 'Max continuous discharge rate', '8kW (12kW inverter) / 10kW (15kW inverter)', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(185, 27, 'Max apparent power output', '8.8kW (12kW inverter) / 11kW (15kW inverter)', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(186, 27, 'Nominal AC output current', '33.3A (12kW inverter) / 41.7A (15kW inverter)', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(187, 27, 'Max AC power output', '36.7A (12kW inverter) / 45.8A (15kW inverter)', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(188, 27, 'Output voltage range', 'On-grid: 120V / 240V split-phase. Off-grid: 110-120V / 220-240V split-phase', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(189, 27, 'Grid frequency (optional)', '60Hz', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(190, 27, 'Max grid passthrough', '100A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(191, 27, 'Output THDI', 'On-grid: <3%. Off-grid: <2%', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(192, 27, 'Maximum output fault current', '71.5A (1 cycle) / 72.0A (3 cycles)', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(193, 27, '(AC) and duration', ' /72.4 (5 cycles)', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(194, 27, 'Power factor range EPS', '-0.8~+0.8', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(195, 27, 'Battery voltage range', '40V~60V', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(196, 27, 'Max charging current', '190A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(197, 27, 'Max discharging current', '190A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(198, 27, 'Humidity', '0-95%', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(199, 27, 'Ingress protection', 'Type 3R, IP65', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(200, 27, 'Max efficiency', '97.8%', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(201, 27, 'PV DC AFCI', 'Type 1', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(202, 27, 'PV RSS', 'Tigo RSS Transmitters (RS2)', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(203, 27, 'Inverter weight', '110 lbs.', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(204, 27, 'Inverter dimensions', '33.6\"x18.50\"x10.08\"', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(205, 27, 'Compliance', 'UL9540, UL1741:2021, UL1741 SB:2021, UL1741 SA:2018, UL1699B:2018, IEEE Std 1547:2018, IEEE Std 1547a:2020, IEEE Std 1547.1:2020, CPUC Rule21:2017, FCC 15 class-B', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(206, 27, 'Battery type', 'Lithium Iron Phosphate', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(207, 27, 'Voltage range', '40-58.4VDC', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(208, 27, 'Rated voltage', '51.2VDC', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(209, 27, 'Capacity', '14.3kWh', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(210, 27, 'Usable capacity', '90%', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(211, 27, 'ISC rating (SCCR)', '42.9kWh', '2025-02-27 01:31:47', '2025-02-27 06:33:08'),
(212, 27, 'Parallelable capacity', '42.9kWh max', '2025-02-27 01:31:47', '2025-02-27 06:33:03'),
(213, 27, 'Max parallelable overcurrent protective device', '240A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(214, 27, 'Quantity', '3 max', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(215, 27, 'Charging temperature range / current', '32° to 131°F / 150A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(216, 27, 'Discharging temperature range / current', '-4° to 131° / 160A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(217, 27, 'Derate range', 'Below 50°F, above 104°F', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(218, 27, 'Battery weight', '290 lbs.', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(219, 27, 'Battery dimensions', '44.4\"x18.5\"9.75\"', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(220, 27, 'Compliance', 'UL1973, UL9540, UL9540A', '2025-02-27 01:31:47', '2025-02-27 01:31:47'),
(221, 25, 'Max PV Input', '12kW', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(222, 25, 'MPPT input voltage', '120-500V', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(223, 25, 'Max input current', '14A*4', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(224, 25, 'Max short circuit current', '22A', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(225, 25, 'AC solar max', '9kW', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(226, 25, 'Rated output power', '8kW', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(227, 25, 'Rated output current', '33.3A', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(228, 25, 'Grid voltage', '120V/240V split phase', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(229, 25, 'Grid frequency (optional)', '60Hz', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(230, 25, 'Power factor range', '-0.8~+0.8', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(231, 25, 'Grid passthrough', '100A', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(232, 25, 'Battery voltage range', '40V~60V', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(233, 25, 'Max charging current', '190A', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(234, 25, 'Max discharging current', '190A', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(235, 25, 'Ingress Protection (IP)', 'Type 3R, IP65', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(236, 25, 'Inverter dimensions', '853mm x 470mm x 256mm', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(237, 25, 'Weight', '50kg', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(238, 25, 'Max efficiency', '97.8%', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(239, 25, 'Battery type', 'Lithium Iron Posphate', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(240, 25, 'Voltage range', '40-55.6VDC', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(241, 25, 'Capacity', '14.3kWh', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(242, 25, 'Parallelable capacity', '42.9kWh max per inverter', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(243, 25, 'Quantity', '3 max per inverter', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(244, 25, 'Charging temperature range / current', '32°F to 122°F / 150A', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(245, 25, 'Discharging temperature range / current', '-4° to 122°F / 160A', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(246, 25, 'Battery weight', '132kg', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(247, 25, 'Battery dimensions', '1128mm x 470mm x 248mm', '2025-02-27 05:53:55', '2025-02-27 05:53:55'),
(248, 25, 'Battery compliance', 'UL1973, UL9540, UL9540A', '2025-02-27 05:53:55', '2025-02-27 05:53:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `specifications`
--
ALTER TABLE `specifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products` (`product`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `specifications`
--
ALTER TABLE `specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=249;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `specifications`
--
ALTER TABLE `specifications`
  ADD CONSTRAINT `products` FOREIGN KEY (`product`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
