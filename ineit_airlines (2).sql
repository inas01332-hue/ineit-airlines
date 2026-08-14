-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 24, 2026 at 08:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ineit_airlines`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `passenger_name` varchar(150) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `flight_number` varchar(50) DEFAULT NULL,
  `departure` varchar(100) DEFAULT NULL,
  `arrival` varchar(100) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Confirmed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `passenger_name`, `email`, `flight_number`, `departure`, `arrival`, `booking_date`, `status`) VALUES
(1, 'abebe kebede', '', 'et578', 'ethiopia', 'dubai', '2026-03-21 09:51:09', 'Confirmed'),
(2, 'eyerus degife', '', 'ET567', 'China', 'Ethiopia', '2026-03-22 16:55:16', 'Confirmed'),
(3, 'test', 'e', 'f1', 'd', 'a', '2026-03-24 19:34:25', 'Confirmed'),
(4, 'test', 'test@test.com', 'ET123', 'DXB', 'LHR', '2026-03-24 19:38:03', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `flights`
--

CREATE TABLE `flights` (
  `id` int(11) NOT NULL,
  `flight_no` varchar(50) DEFAULT NULL,
  `departure` varchar(100) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flights`
--

INSERT INTO `flights` (`id`, `flight_no`, `departure`, `destination`, `date`, `price`) VALUES
(1, 'et608', 'dubai', 'adissababa', '2026-03-31', 780000.00),
(2, 'et608', 'dubai', 'adissababa', '2026-03-31', 780000.00),
(3, 'et608', 'dubai', 'adissababa', '2026-03-31', 780000.00),
(4, 'et608', 'dubai', 'adissababa', '2026-03-31', 780000.00),
(5, 'et909', 'london', 'dubai', '2026-03-27', 99999999.99),
(6, 'et909', 'london', 'dubai', '2026-03-27', 780000.00),
(7, 'et608', 'ethiopia', 'dubai', '2026-03-27', 780000.00),
(8, 'et578', 'gondar', 'hawasa', '2026-03-31', 230000.00),
(9, 'et608', 'london', 'dubai', '2026-03-27', 347000.00),
(10, 'et578', 'ethiopia', 'dubai', '2026-03-31', 890000.00),
(11, 'ET567', 'China', 'Ethiopia', '2026-03-23', 350000.00),
(12, 'et608', 'dubai', 'adissababa', '2026-04-07', 780000.00),
(13, 'et608', 'dubai', 'adissababa', '2026-04-14', 780000.00),
(14, 'et909', 'london', 'dubai', '2026-04-03', 99999999.99),
(15, 'et909', 'london', 'dubai', '2026-04-10', 99999999.99),
(16, 'et608', 'dubai', 'adissababa', '2026-04-21', 780000.00),
(17, 'et608', 'dubai', 'adissababa', '2026-04-28', 780000.00),
(18, 'et608', 'dubai', 'adissababa', '2026-05-05', 780000.00),
(19, 'et608', 'dubai', 'adissababa', '2026-05-12', 780000.00),
(20, 'et608', 'dubai', 'adissababa', '2026-05-19', 780000.00),
(21, 'et608', 'dubai', 'adissababa', '2026-05-26', 780000.00),
(22, 'et608', 'dubai', 'adissababa', '2026-06-02', 780000.00),
(23, 'et608', 'dubai', 'adissababa', '2026-06-09', 780000.00),
(24, 'et608', 'dubai', 'adissababa', '2026-06-16', 780000.00),
(25, 'et608', 'dubai', 'adissababa', '2026-06-23', 780000.00),
(26, 'et909', 'london', 'dubai', '2026-04-17', 99999999.99),
(27, 'et909', 'london', 'dubai', '2026-04-24', 99999999.99),
(28, 'et909', 'london', 'dubai', '2026-05-01', 99999999.99),
(29, 'et909', 'london', 'dubai', '2026-05-08', 99999999.99),
(31, 'et909', 'london', 'dubai', '2026-05-22', 99999999.99),
(32, 'et909', 'london', 'dubai', '2026-05-29', 99999999.99),
(33, 'et909', 'london', 'dubai', '2026-06-05', 99999999.99),
(34, 'et909', 'london', 'dubai', '2026-06-12', 99999999.99),
(35, 'et909', 'london', 'dubai', '2026-06-19', 99999999.99);

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `passenger_name` varchar(150) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `departure_city` varchar(100) DEFAULT NULL,
  `destination_city` varchar(100) DEFAULT NULL,
  `departure_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `passengers` int(11) DEFAULT NULL,
  `travel_class` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `flight_no` varchar(50) DEFAULT NULL,
  `seats` varchar(200) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `booking_ref` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Confirmed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `passenger_name`, `email`, `phone`, `departure_city`, `destination_city`, `departure_date`, `return_date`, `passengers`, `travel_class`, `created_at`, `flight_no`, `seats`, `total_price`, `booking_ref`, `status`) VALUES
(1, NULL, NULL, NULL, 'gjh', 'khh', '2026-03-28', '2026-04-03', 1, 'Economy', '2026-03-18 16:49:13', NULL, NULL, NULL, NULL, 'Confirmed'),
(2, NULL, NULL, NULL, 'dubai', 'adissababa', '2026-03-28', '2026-04-03', 2, 'Business', '2026-03-18 17:19:06', NULL, NULL, NULL, NULL, 'Confirmed'),
(3, NULL, NULL, NULL, 'yyg', 'jyuty', '2026-03-27', '2026-04-11', 1, 'First Class', '2026-03-18 17:21:51', NULL, NULL, NULL, NULL, 'Confirmed'),
(4, 'redeit', 'InasNesru@hotmail.com', '07011111444', 'gjh', 'khh', '2026-03-28', '2026-04-09', 4, 'First Class', '2026-03-18 17:39:16', NULL, NULL, NULL, NULL, 'Confirmed'),
(5, 'redeit', 'InasNesru@hotmail.com', '07011111444', 'gjh', 'khh', '2026-03-28', '2026-04-09', 4, 'First Class', '2026-03-18 17:43:29', NULL, NULL, NULL, NULL, 'Confirmed'),
(6, 'abebe kebede', '', '', 'ethiopia', 'dubai', '2026-03-31', '2026-03-28', 1, 'economy', '2026-03-21 09:51:09', 'et578', '2F', 979000.00, 'IARGTWG5', 'Confirmed'),
(7, 'eyerus degife', '', '', 'China', 'Ethiopia', '2026-03-23', '2026-03-29', 1, 'first', '2026-03-22 16:55:16', 'ET567', '15F', 385000.00, 'IAC009IQ', 'Confirmed'),
(8, 'test', 'e', 'p', 'd', 'a', '2026-03-31', '2026-04-05', 1, 'eco', '2026-03-24 19:34:25', 'f1', 's1', 100.00, 'ref1', 'Confirmed'),
(9, 'test2', 'e', 'p', 'd', 'a', '2026-03-31', '0000-00-00', 1, 'eco', '2026-03-24 19:35:28', 'f1', 's1', 100.00, 'ref2', 'Confirmed'),
(10, 'test', 'test@test.com', '123', 'DXB', 'LHR', '2026-03-31', '0000-00-00', 1, 'economy', '2026-03-24 19:38:03', 'ET123', '1A', 500.00, 'REF123', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `role`) VALUES
(1, 'admin@ineit.com', 'admin123', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `flights`
--
ALTER TABLE `flights`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
