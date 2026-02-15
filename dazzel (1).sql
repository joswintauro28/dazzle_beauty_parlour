-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2026 at 11:16 AM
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
-- Database: `dazzel`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'admin@dazzel.com', '$2y$10$DKdf6PXtCanltggf9HSWnuS./YiZv3W/ElYveK3bzcQvlA5VHKRYm');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_name` varchar(100) NOT NULL,
  `contact_number` varchar(15) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `additional_info` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_email`, `service_name`, `booking_date`, `booking_time`, `created_at`, `customer_name`, `contact_number`, `address`, `location`, `pincode`, `additional_info`) VALUES
(3, 'joswintauro2884@gmail.com', 'Hair Spa', '2026-01-29', '06:15', '2026-01-10 20:41:36', 'Joswin Laren Tauro', '7996023299', NULL, NULL, NULL, NULL),
(8, 'joswintauro2884@gmail.com', 'Waxing', '2026-01-30', '18:35', '2026-01-13 10:02:08', 'Joswin Laren Tauro', '7996023299', '1-138,1ST CROSS ROAD PREETHI NAGAR, MUCHIKERE ROAD KULAI POST, MANGALURU CITY', 'Mangalore', '575019', ''),
(9, 'joswintauro2884@gmail.com', 'Facial', '2026-01-15', '17:34', '2026-01-13 10:02:33', 'Joswin Laren Tauro', '7996023299', '1-138,1ST CROSS ROAD PREETHI NAGAR, MUCHIKERE ROAD KULAI POST, MANGALURU CITY', 'Mangalore', '575019', '');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `sent_by` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `customer_email`, `subject`, `message`, `sent_by`, `created_at`) VALUES
(1, 'joswintauro2884@gmail.com', 'feedback', 'i love itcdcvrsfvrvzsvebssdfghjkfd', 'joswintauro2884@gmail.com', '2026-01-10 18:50:36'),
(2, 'joswintauro2884@gmail.com', 'feedback', 'rtyujioptj ', 'joswintauro2884@gmail.com', '2026-01-10 18:50:54'),
(3, 'joswintauro2884@gmail.com', 'feedback', 'rtyujioptj ', 'joswintauro2884@gmail.com', '2026-01-10 18:52:30'),
(4, 'meow2884@gmail.com', 'feedback', 'godddd', 'joswintauro2884@gmail.com', '2026-01-10 18:53:07'),
(5, 'joswintauro2884@gmail.com', 'feedback', 'nice', 'joswintauro2884@gmail.com', '2026-01-11 17:14:07'),
(6, 'joswintauro2884@gmail.com', 'feedback', 'ddd', 'joswintauro2884@gmail.com', '2026-01-13 10:02:58'),
(7, 'joswintauro2884@gmail.com', 'feedback', 'ddd', 'joswintauro2884@gmail.com', '2026-01-13 10:04:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `created_at`) VALUES
(1, 'test@gmail.com', '575019', '2026-01-10 16:16:45'),
(3, 'joswintauro2884@gmail.com', '$2y$10$NsqNio6KU8LEU/EW.8ZPdeRo/0xj47avaoroIBA3yxFMfRFg9.O2.', '2026-01-10 17:06:10'),
(4, 'taurojoswin@gmail.com', '$2y$10$z08Luo1MIa.of3qjiPKeKeZ6nUrp16O3P9COjBA.f5t8LzjUvbYbu', '2026-01-13 10:08:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
