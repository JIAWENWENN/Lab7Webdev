-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2026 at 02:59 AM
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
-- Database: `expenditure_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `domestic_tourists_expenditure`
--

CREATE TABLE `domestic_tourists_expenditure` (
  `id` int(11) NOT NULL,
  `component_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `domestic_tourists_expenditure`
--

INSERT INTO `domestic_tourists_expenditure` (`id`, `component_name`, `amount`, `percentage`, `category`, `created_at`) VALUES
(1, 'Food & beverages', 7756.00, 28.70, 'Consumables', '2026-01-02 01:18:33'),
(2, 'Transport', 7417.00, 27.40, 'Travel', '2026-01-02 01:18:33'),
(3, 'Accommodation', 4985.00, 18.40, 'Lodging', '2026-01-02 01:18:33'),
(4, 'Shopping', 3801.00, 14.10, 'Retail', '2026-01-02 01:18:33'),
(5, 'Packages/Entrance fees', 801.00, 3.00, 'Activities', '2026-01-02 01:18:33'),
(6, 'Other activities', 2249.00, 8.30, 'Miscellaneous', '2026-01-02 01:18:33');

-- --------------------------------------------------------

--
-- Table structure for table `domestic_visitors_expenditure`
--

CREATE TABLE `domestic_visitors_expenditure` (
  `id` int(11) NOT NULL,
  `component_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `domestic_visitors_expenditure`
--

INSERT INTO `domestic_visitors_expenditure` (`id`, `component_name`, `amount`, `percentage`, `category`, `created_at`) VALUES
(1, 'Shopping', 13149.00, 31.10, 'Retail', '2026-01-02 01:18:33'),
(2, 'Transport', 10019.00, 23.70, 'Travel', '2026-01-02 01:18:33'),
(3, 'Food & beverages', 9691.00, 22.90, 'Consumables', '2026-01-02 01:18:33'),
(4, 'Accommodation', 5028.00, 11.90, 'Lodging', '2026-01-02 01:18:33'),
(5, 'Packages/Entrance fees', 1097.00, 2.60, 'Activities', '2026-01-02 01:18:33'),
(6, 'Other activities', 3362.00, 7.90, 'Miscellaneous', '2026-01-02 01:18:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `domestic_tourists_expenditure`
--
ALTER TABLE `domestic_tourists_expenditure`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_component` (`component_name`);

--
-- Indexes for table `domestic_visitors_expenditure`
--
ALTER TABLE `domestic_visitors_expenditure`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_component` (`component_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `domestic_tourists_expenditure`
--
ALTER TABLE `domestic_tourists_expenditure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `domestic_visitors_expenditure`
--
ALTER TABLE `domestic_visitors_expenditure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
