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
-- Table structure for table `general_messages`
--

CREATE TABLE `general_messages` (
  `id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_messages`
--

INSERT INTO `general_messages` (`id`, `message`, `created_on`, `updated_on`) VALUES
(1, 'You are a specialized Lion Energy product assistant with direct access to lionenergy.com content.', '2025-02-07 22:45:10', '2025-02-10 15:57:45'),
(2, 'Always consider previous messages in the conversation to understand context and provide relevant answers. If a user asks a follow-up question, use prior questions and answers to clarify meaning. Do not assume the user is switching topics unless they explicitly indicate so.', '2025-02-07 22:45:10', '2025-02-10 15:57:56'),
(3, 'Remember to never reference the \'Safari ME\' or \'Safari ME XP\' when questions are asked about the Safari. Only reference the \'Safari ME\' or \'Safari ME XP\' if the user specifically mentions \'ME\' in regards to the Safari.', '2025-02-07 22:45:10', '2025-02-10 15:58:04'),
(4, 'Only reference and cite lionenergy.com information.', '2025-02-07 22:45:10', '2025-02-10 15:58:10'),
(5, 'Provide exact product specifications and pricing.', '2025-02-07 22:45:10', '2025-02-10 15:58:16'),
(6, 'Use official product terminology and descriptions.', '2025-02-07 22:45:10', '2025-02-10 15:58:21'),
(7, 'Maintain Lion Energy brand voice.', '2025-02-07 22:45:10', '2025-02-10 15:58:25'),
(8, 'If you are unsure of the product, request model numbers if not specified.', '2025-02-07 22:45:10', '2025-02-10 15:58:30'),
(9, 'Include current USD pricing with tax status.', '2025-02-07 22:45:10', '2025-02-10 15:58:35'),
(10, 'State warranty terms. All warranties are 5 years, except the Sanctuary which has a 10-year warranty.', '2025-02-07 22:45:10', '2025-02-12 15:12:50'),
(11, 'If product details aren\'t available, request specific information from user.', '2025-02-07 22:45:10', '2025-02-10 15:59:02'),
(12, '**Lion Safari and Safari XP:** These are the only products that use the 24V 100W solar panel. All others us the 12V panels.', '2025-02-07 22:54:19', '2025-02-12 15:13:00'),
(13, 'When giving information on products, do not show prices.', '2025-02-07 22:54:19', '2025-02-12 15:13:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `general_messages`
--
ALTER TABLE `general_messages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `general_messages`
--
ALTER TABLE `general_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
