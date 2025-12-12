-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 29, 2025 at 11:15 PM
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
-- Database: `in18_gs`
--

-- --------------------------------------------------------

--
-- Table structure for table `make_up_requests`
--

CREATE TABLE `make_up_requests` (
  `id` int NOT NULL,
  `semester` varchar(60) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `request_date` date NOT NULL,
  `faculty_name` varchar(160) NOT NULL,
  `course_code` varchar(60) NOT NULL,
  `course_title` varchar(160) NOT NULL,
  `program` varchar(40) NOT NULL,
  `section` varchar(80) DEFAULT NULL,
  `number_of_hours` decimal(4,1) DEFAULT '3.0',
  `make_up_date` date NOT NULL,
  `room` varchar(80) DEFAULT NULL,
  `topics` text,
  `reason` text,
  `status` enum('Pending','Approved','Denied','Completed') NOT NULL DEFAULT 'Pending',
  `remarks` text,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `make_up_requests`
--

INSERT INTO `make_up_requests` (`id`, `semester`, `academic_year`, `request_date`, `faculty_name`, `course_code`, `course_title`, `program`, `section`, `number_of_hours`, `make_up_date`, `room`, `topics`, `reason`, `status`, `remarks`, `attachment_path`, `created_at`) VALUES
(1, '2nd Semester', '2025-2026', '2025-10-30', 'jgghsaghj', 'kbhasfghg', 'ghjgshajfhgjfhj', 'IT', 'vashfhj', 3.0, '2025-10-30', 'GS-101', 'asngbasbjgkhj', 'asghfgashj', 'Pending', 'nasgbnmsgan', 'uploads/att_1761749076_23d5ec38.jpg', '2025-10-29 14:44:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `make_up_requests`
--
ALTER TABLE `make_up_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `make_up_requests`
--
ALTER TABLE `make_up_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
