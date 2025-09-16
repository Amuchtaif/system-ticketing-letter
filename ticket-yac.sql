-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 11:12 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ticket-yac`
--

-- --------------------------------------------------------

--
-- Table structure for table `divisions`
--

CREATE TABLE `divisions` (
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divisions`
--

INSERT INTO `divisions` (`code`, `name`) VALUES
('BENDAHARA', 'Bendahara'),
('BIDIK', 'Bidang Pendidikan'),
('PERSONALIA', 'Personalia');

-- --------------------------------------------------------

--
-- Table structure for table `letters`
--

CREATE TABLE `letters` (
  `id` bigint(20) NOT NULL,
  `letter_number` varchar(100) DEFAULT NULL,
  `seq` int(11) NOT NULL,
  `seq_year` int(11) NOT NULL,
  `division_code` varchar(20) NOT NULL,
  `from_unit` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('draft','submitted','approved_bidik','signed_personalia','processed_bendahara','completed','rejected') DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `letter_history`
--

CREATE TABLE `letter_history` (
  `id` bigint(20) NOT NULL,
  `letter_id` bigint(20) NOT NULL,
  `status` varchar(100) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `letter_sequence`
--

CREATE TABLE `letter_sequence` (
  `year` int(11) NOT NULL,
  `division_code` varchar(20) NOT NULL,
  `last_seq` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(5, 'bendahara'),
(3, 'bidik'),
(4, 'personalia'),
(2, 'unit');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `unit_name` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `role_id`, `unit_name`, `created_at`) VALUES
(1, 'admin', '$2y$10$d7.7VSKAeE732xYEU0S/hOIyr.AzvlU2egugNYlMsCEjha2V8koqy', 'Administrator', 1, 'admin', '2025-09-15 15:01:25'),
(2, 'sd_user', '$2y$10$d7.7VSKAeE732xYEU0S/hOIyr.AzvlU2egugNYlMsCEjha2V8koqy', 'User SD Islam', 2, 'SDIT', '2025-09-15 15:01:25'),
(3, 'mts_user', '$2y$10$d7.7VSKAeE732xYEU0S/hOIyr.AzvlU2egugNYlMsCEjha2V8koqy', 'User MTs', 2, 'MTs Assunnah', '2025-09-15 15:01:25'),
(4, 'ma_user', '$2y$10$d7.7VSKAeE732xYEU0S/hOIyr.AzvlU2egugNYlMsCEjha2V8koqy', 'User MA', 2, 'MA Assunnah', '2025-09-15 15:01:25'),
(5, 'bidik', '$2y$10$d7.7VSKAeE732xYEU0S/hOIyr.AzvlU2egugNYlMsCEjha2V8koqy', 'Bidang Pendidikan', 3, 'Bidik', '2025-09-15 15:01:25'),
(6, 'personalia', '$2y$10$d7.7VSKAeE732xYEU0S/hOIyr.AzvlU2egugNYlMsCEjha2V8koqy', 'Staf Personalia', 4, 'Personalia', '2025-09-15 15:01:25'),
(7, 'bendahara', '$2y$10$d7.7VSKAeE732xYEU0S/hOIyr.AzvlU2egugNYlMsCEjha2V8koqy', 'Staf Bendahara', 5, 'Bendahara', '2025-09-15 15:01:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`code`);

--
-- Indexes for table `letters`
--
ALTER TABLE `letters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `letter_number` (`letter_number`),
  ADD KEY `division_code` (`division_code`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `letter_history`
--
ALTER TABLE `letter_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `letter_id` (`letter_id`),
  ADD KEY `changed_by` (`changed_by`);

--
-- Indexes for table `letter_sequence`
--
ALTER TABLE `letter_sequence`
  ADD PRIMARY KEY (`year`,`division_code`),
  ADD KEY `division_code` (`division_code`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `letters`
--
ALTER TABLE `letters`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `letter_history`
--
ALTER TABLE `letter_history`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `letters`
--
ALTER TABLE `letters`
  ADD CONSTRAINT `letters_ibfk_1` FOREIGN KEY (`division_code`) REFERENCES `divisions` (`code`),
  ADD CONSTRAINT `letters_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `letter_history`
--
ALTER TABLE `letter_history`
  ADD CONSTRAINT `letter_history_ibfk_1` FOREIGN KEY (`letter_id`) REFERENCES `letters` (`id`),
  ADD CONSTRAINT `letter_history_ibfk_2` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `letter_sequence`
--
ALTER TABLE `letter_sequence`
  ADD CONSTRAINT `letter_sequence_ibfk_1` FOREIGN KEY (`division_code`) REFERENCES `divisions` (`code`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
