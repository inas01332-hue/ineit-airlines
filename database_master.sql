-- Master Database File for Ineit Airlines
-- Generated for School Presentation

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Table structure for table `flights`
CREATE TABLE IF NOT EXISTS `flights` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `flight_no` varchar(50) DEFAULT NULL,
  `departure` varchar(100) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `flights`
INSERT INTO `flights` (`flight_no`, `departure`, `destination`, `date`, `price`) VALUES
('ET608', 'Dubai', 'Addis Ababa', '2026-03-31', 780000.00),
('ET909', 'London', 'Dubai', '2026-03-27', 347000.00),
('ET578', 'Ethiopia', 'Dubai', '2026-03-27', 780000.00),
('ET578', 'Gondar', 'Hawasa', '2026-03-31', 230000.00),
('ET567', 'China', 'Ethiopia', '2026-03-23', 350000.00);

-- Table structure for table `bookings`
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `passenger_name` varchar(150) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `flight_number` varchar(50) DEFAULT NULL,
  `departure` varchar(100) DEFAULT NULL,
  `arrival` varchar(100) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Confirmed',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `reservations`
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `status` varchar(50) DEFAULT 'Confirmed',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `users`
INSERT INTO `users` (`email`, `password`, `role`) VALUES
('admin@ineit.com', 'admin123', 'admin');

COMMIT;
