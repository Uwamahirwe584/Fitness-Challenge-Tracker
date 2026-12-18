-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 19, 2026 at 09:16 AM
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
-- Database: `fitness_tracker_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `activity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(50) DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT NULL,
  `calories_burned` int(11) DEFAULT NULL,
  `activity_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`activity_id`, `user_id`, `activity_type`, `duration_minutes`, `calories_burned`, `activity_date`) VALUES
(1, 2, 'Running', 30, 300, '2026-02-15'),
(2, 3, 'Cycling', 45, 400, '2026-02-16'),
(3, 4, 'Swimming', 60, 500, '2026-02-17'),
(4, 5, 'Walking', 40, 200, '2026-02-18'),
(5, 6, 'Gym Workout', 50, 450, '2026-02-19'),
(6, 7, 'Yoga', 35, 180, '2026-02-20');

-- --------------------------------------------------------

--
-- Table structure for table `goals`
--

CREATE TABLE `goals` (
  `goal_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `target_value` decimal(10,2) DEFAULT NULL,
  `current_value` decimal(10,2) DEFAULT 0.00,
  `startdate` date DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status` enum('PENDING','IN_PROGRESS','COMPLETED','OVERDUE') DEFAULT 'PENDING'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `goals`
--

INSERT INTO `goals` (`goal_id`, `user_id`, `title`, `description`, `target_value`, `current_value`, `deadline`, `status`) VALUES
(1, 2, 'Weight Loss 5kg', NULL, 5.00, 0.00, '2026-05-01', 'IN_PROGRESS'),
(2, 3, 'Run 100km', 'Complete 100km total running', 100.00, 20.00, '2026-06-01', 'IN_PROGRESS'),
(3, 4, 'Lose 3kg', 'Weight reduction goal', 3.00, 1.00, '2026-05-15', 'IN_PROGRESS'),
(4, 5, 'Burn 2000 calories', 'Monthly calorie burn target', 2000.00, 500.00, '2026-03-30', 'IN_PROGRESS'),
(5, 6, 'Gym 20 sessions', 'Attend gym 20 times', 20.00, 5.00, '2026-04-30', 'PENDING'),
(6, 7, 'Eat healthy', 'Improve diet quality', 1.00, 0.00, '2026-06-10', 'PENDING'),
(7, 2, 'Swim 10km', 'Total swimming distance', 10.00, 2.00, '2026-07-01', 'IN_PROGRESS');

-- --------------------------------------------------------

--
-- Table structure for table `nutrition`
--

CREATE TABLE `nutrition` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_item` varchar(100) DEFAULT NULL,
  `calories_consumed` int(11) DEFAULT NULL,
  `log_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
--
-- Dumping data for table `nutrition`
--

INSERT INTO `nutrition` (`log_id`, `user_id`, `food_item`, `calories_consumed`, `log_date`) VALUES
(1, 2, 'Rice and Beans', 600, '2026-02-15'),
(2, 3, 'Chicken Salad', 450, '2026-02-16'),
(3, 4, 'Burger', 800, '2026-02-17'),
(4, 5, 'Fruits', 300, '2026-02-18'),
(5, 6, 'Pasta', 700, '2026-02-19'),
(6, 7, 'Oatmeal', 350, '2026-02-20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('USER','ADMIN','MANAGER') DEFAULT 'USER',
  `age` int(11) DEFAULT NULL,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `height_cm` decimal(5,2) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `full_name`, `role`, `age`, `weight_kg`, `height_cm`, `created_at`) VALUES
(1, 'admin', '$2y$10$lm5dS0bD0X8XnB0VX9yfe.cQ.4aQKpImxFs2ipGfxlP1IbfgyFDe6', 'admin@fitness.com', 'System Administrator', 'ADMIN', NULL, NULL, NULL, '2026-02-18 19:36:11'),
(2, 'johndoe', '$2y$10$jfg6EPAEC5YyCi3F/Z/3Eu/dEY5qftOEWPqS4NUn7GejyVknlnIKK', 'john@fitness.com', 'John Doe', 'USER', 25, 75.50, 180.00, '2026-02-18 19:36:11'),
(3, 'testuser', '$2y$10$T0rFRxIVcW9nVNMvavNz5eYM2jzctBdgle7LwYcfiHS4F6Jb2ikti', 'test_1771487495076@test.com', 'Test User', 'USER', NULL, NULL, NULL, '2026-02-19 07:51:35'),
(4, 'manager', '$2y$10$w3sxf2BDYKDN8vf2LfjOu.RGkKpdXWfA4Hbv7tmRj5bjYI2/LJrFS', 'manager@gmail.com', 'manager', 'MANAGER', NULL, NULL, NULL, '2026-02-19 08:09:29'),
(5, 'ange', '$2y$10$s2NwJY9Bmgea5yOvBDR0ne/G.J5kf0MvsByXE9UnuF6eN3ryvhKe.', 'ange@gmail.com', 'ange Smith', 'USER', 22, 60.00, 165.00, '2026-02-22 17:41:00'),
(6, 'bob', '$2y$10$S6rXHvZxazxBL1CnNGtr6uTLbWAmydh/vedTvG/BLJhp5D4L8D/W.', 'bob@gmail.com', 'Bob Johnson', 'USER', 30, 85.50, 175.00, '2026-02-22 17:41:00'),
(7, 'charlie', '$2y$10$0tGywb3cFMFCtUv3r.Lo3uhk4kC.JZ5cDkBbgUey4dK9WYE/D77Um', 'charlie@gmail.com', 'Charlie Brown', 'USER', 28, 70.00, 172.00, '2026-02-22 17:41:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`activity_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `goals`
--
ALTER TABLE `goals`
  ADD PRIMARY KEY (`goal_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `nutrition`
--
ALTER TABLE `nutrition`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `activity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `goals`
--
ALTER TABLE `goals`
  MODIFY `goal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `nutrition`
--
ALTER TABLE `nutrition`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `goals`
--
ALTER TABLE `goals`
  ADD CONSTRAINT `goals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `nutrition`
--
ALTER TABLE `nutrition`
  ADD CONSTRAINT `nutrition_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
