-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 27, 2025 at 02:27 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `in14`
--

-- --------------------------------------------------------

--
-- Table structure for table `faculty_profiles`
--

CREATE TABLE `faculty_profiles` (
  `id` int NOT NULL,
  `employee_no` varchar(50) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `academic_rank` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text,
  `bio` text,
  `specialization` text,
  `degree_bs` varchar(255) DEFAULT NULL,
  `degree_ms` varchar(255) DEFAULT NULL,
  `degree_phd` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `photo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `faculty_profiles`
--

INSERT INTO `faculty_profiles` (`id`, `employee_no`, `last_name`, `first_name`, `middle_name`, `department`, `academic_rank`, `designation`, `email`, `phone`, `address`, `bio`, `specialization`, `degree_bs`, `degree_ms`, `degree_phd`, `status`, `photo_path`, `created_at`) VALUES
(1, 'tgfhf', 'g', 'gfgf', 'fggf', 'gf', 'gfg', 'fgf', 'gfh@fsaf', 'ghgh', 'gfgf', 'gasdgsag', 'gf', 'gf', 'gfgff', 'hjghjhgj', 'Active', 'uploads/fp_1761465463_76f1d705.png', '2025-10-26 07:57:43'),
(2, '45', 'lasala', 'aaron', 's', 'asfsag', 'gfghgfgf', 'gggfgf', 'fggf@gg', 'ghhg', 'mhasfhhasgghjfghjghhgj', 'hgjhghgjhgjh', 'ghghghgghghgjhg,sagasg', 'bsit', '7thgjvhjvhhj', 'hgjhghgjhgj', 'Active', 'uploads/fp_1761467271_7b436adf.jpg', '2025-10-26 08:27:51');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_trainings`
--

CREATE TABLE `faculty_trainings` (
  `id` int NOT NULL,
  `faculty_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `training_date` date DEFAULT NULL,
  `sponsoring_agency` varchar(255) DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `faculty_trainings`
--

INSERT INTO `faculty_trainings` (`id`, `faculty_id`, `title`, `training_date`, `sponsoring_agency`, `venue`, `created_at`) VALUES
(1, 1, 'asfgsa', '2025-10-24', 'asgag', 'wqwafssa', '2025-10-26 07:58:44'),
(2, 1, 'asgsag', '2025-10-28', 'asgsag', 'yyytytu', '2025-10-26 08:16:12'),
(3, 1, 'safknjh', '0676-07-07', 'ghhgghgh', 'hghg', '2025-10-26 08:26:08'),
(4, 2, 'vhsafhhgjhgjghghj', '2025-10-28', 'asgsa', 'asgsa', '2025-10-26 08:28:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `faculty_profiles`
--
ALTER TABLE `faculty_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_no` (`employee_no`);

--
-- Indexes for table `faculty_trainings`
--
ALTER TABLE `faculty_trainings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `faculty_profiles`
--
ALTER TABLE `faculty_profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `faculty_trainings`
--
ALTER TABLE `faculty_trainings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `faculty_trainings`
--
ALTER TABLE `faculty_trainings`
  ADD CONSTRAINT `faculty_trainings_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty_profiles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
