-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2026 at 05:45 AM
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
-- Database: `user_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `message`, `created_at`) VALUES
(1, 'Examinations', 'The date of your examinations is moved on the days march 19 and 20 to give all of you time to settle your accounts. Thank you. To add for the announcement\r\nI would like you all to congratulate Dr. Esguerra for accomplishing a great feat he gets recognized as one of the doctors of the year in Manhattan DC.', '2026-03-12 15:12:46'),
(3, 'maica ku is pal', 'si maica ay kupal na tao', '2026-03-13 05:32:56'),
(4, 'pogi ni azarcon ', 'sobrang pogi ni azarcon yawa', '2026-03-16 05:43:04'),
(5, 'kain lahat', 'kakain tayong lahat mga kupal', '2026-03-18 13:35:44'),
(6, 'kain', 'wahahha', '2026-03-18 13:51:24'),
(7, 'huhu', 'hehe', '2026-03-18 14:04:31'),
(8, 'final exam', 'please settle for your final exams', '2026-03-19 03:23:30');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `time` time NOT NULL,
  `duration` int(11) DEFAULT 1,
  `description` text DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `location`, `time`, `duration`, `description`, `start_date`, `end_date`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Kain Pepe', 'Chevaliers Gym', '12:45:00', 3, 'TES RELEASE', '2026-03-18 12:45:00', '2026-03-18 15:45:00', 'admin', '2026-03-18 12:59:03', '2026-03-18 13:19:43'),
(2, 'kain', 'gym', '13:30:00', 3, 'kakain', '2026-03-12 13:30:00', '2026-03-12 16:30:00', 'admin', '2026-03-18 13:47:15', '2026-03-18 13:47:15'),
(3, 'foundation day', 'Chevaliers Gym', '21:00:00', 3, 'foundation day', '2026-03-02 21:00:00', '2026-03-03 00:00:00', 'admin', '2026-03-18 13:56:38', '2026-03-18 13:56:38'),
(5, 'pogi ni zane', 'Chevaliers Gym', '12:30:00', 1, 'pogi si zane', '2026-03-17 12:30:00', '2026-03-17 13:30:00', 'admin', '2026-03-19 03:22:09', '2026-03-19 03:22:09'),
(6, 'foundation', 'Chevaliers Gym', '12:45:00', 4, 'ehheehe', '2026-03-10 12:45:00', '2026-03-10 16:45:00', 'admin', '2026-03-19 03:38:27', '2026-03-19 03:38:27'),
(8, 'kain lodsikles', 'Chevaliers Gym', '12:33:00', 1, '', '2026-03-03 12:33:00', '2026-03-03 13:33:00', 'admin', '2026-03-19 03:47:34', '2026-03-19 03:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `prelim` decimal(5,2) DEFAULT NULL,
  `midterm` decimal(5,2) DEFAULT NULL,
  `finals` decimal(5,2) DEFAULT NULL,
  `final_grade` decimal(5,2) DEFAULT NULL,
  `remarks` varchar(20) DEFAULT NULL,
  `grade` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `subject_id`, `prelim`, `midterm`, `finals`, `final_grade`, `remarks`, `grade`) VALUES
(1, 5, 1, 1.92, 1.95, 1.20, NULL, NULL, NULL),
(2, 5, 2, 1.20, 2.13, 1.85, NULL, NULL, NULL),
(3, 5, 3, 2.35, 1.20, 1.95, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notification_reads`
--

CREATE TABLE `notification_reads` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `notification_type` enum('announcement','event') NOT NULL,
  `notification_id` int(11) NOT NULL,
  `read_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notification_reads`
--

INSERT INTO `notification_reads` (`id`, `student_id`, `notification_type`, `notification_id`, `read_at`) VALUES
(1, 'Jamaica Estrada', 'announcement', 5, '2026-03-18 13:46:21'),
(2, 'Jamaica Estrada', 'announcement', 4, '2026-03-18 13:46:21'),
(3, 'Jamaica Estrada', 'announcement', 3, '2026-03-18 13:46:21'),
(4, 'Jamaica Estrada', 'announcement', 1, '2026-03-18 13:46:21'),
(5, 'Jamaica Estrada', 'event', 1, '2026-03-18 13:46:21'),
(6, 'Jamaica Estrada', '', 0, '2026-03-18 13:50:47'),
(7, 'Jamaica Estrada', '', 0, '2026-03-18 13:50:55'),
(8, 'Jamaica Estrada', '', 0, '2026-03-18 13:51:00'),
(9, 'Jamaica Estrada', 'announcement', 6, '2026-03-18 13:51:38'),
(10, 'Jamaica Estrada', '', 0, '2026-03-18 13:51:53'),
(11, 'Jamaica Estrada', 'event', 2, '2026-03-18 13:53:54'),
(12, 'Jamaica Estrada', 'announcement', 7, '2026-03-18 14:04:44'),
(13, 'Jamaica Estrada', 'event', 4, '2026-03-18 14:04:44'),
(14, 'Jamaica Estrada', 'event', 3, '2026-03-18 14:04:44'),
(15, 'Jamaica Estrada', 'event', 5, '2026-03-19 03:22:27'),
(16, 'Jamaica Estrada', 'announcement', 8, '2026-03-19 03:23:43'),
(17, 'Jamaica Estrada', 'event', 6, '2026-03-19 03:38:44'),
(18, 'Jamaica Estrada', 'event', 8, '2026-03-19 03:48:30');

-- --------------------------------------------------------

--
-- Table structure for table `password_requests`
--

CREATE TABLE `password_requests` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `new_password` varchar(255) NOT NULL,
  `course` varchar(50) NOT NULL,
  `year` varchar(10) NOT NULL,
  `block` varchar(10) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_requests`
--

INSERT INTO `password_requests` (`id`, `student_id`, `username`, `email`, `new_password`, `course`, `year`, `block`, `status`, `admin_response`, `created_at`, `updated_at`) VALUES
(1, 5, 'Jamaica Estrada', 'bautistazane51@gmail.com', '$2y$10$Qfrjrm1hj8UYp1Y/JEBBguD9SbUQf3V/BlZWy3pQX15Og0qMH.8FG', 'BSIT', '2', 'A', 'approved', 'Your password change request has been approved and your password has been updated.', '2026-03-19 04:30:20', '2026-03-19 04:31:35'),
(2, 5, 'Jamaica Estrada', 'bautistazane51@gmail.com', '$2y$10$YgySFESw0zOQ8FK5pq/QzOh717Cw0VIu16I3Fa8eN8/7N35UcZ/ay', 'BSIT', '2', 'A', 'approved', 'Your password change request has been approved and your password has been updated.', '2026-03-19 04:51:28', '2026-03-19 04:51:55'),
(3, 5, 'Jamaica Estrada', 'bautistazane51@gmail.com', '$2y$10$yLPG1/gql/09wukJGbq0OexLAPFCp4.m2kOlhAYaWhJU/LGxYbjzO', 'BSIT', '2', 'A', 'approved', 'Your password change request has been approved and your password has been updated.', '2026-03-19 14:36:28', '2026-03-19 14:36:49'),
(4, 5, 'Jamaica Estrada', 'bautistazane51@gmail.com', '$2y$10$r2niJmZqlv27T6hfhEDHBeoeegotY5gTC8pFwASHRgJ2AmMmxDv2m', 'BSIT', '2', 'A', 'approved', 'Your password change request has been approved and your password has been updated.', '2026-03-19 14:41:35', '2026-03-19 14:41:40'),
(5, 5, 'Jamaica Estrada', 'bautistazane51@gmail.com', '$2y$10$/KQykaTrniipDrCD00vkXeEh6kNQ09kPngOd0SBk3bn2qk5hYBVF6', 'BSIT', '2', 'A', 'rejected', 'Your password change request has been rejected.', '2026-03-20 04:42:16', '2026-03-20 04:42:34');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `subject_teacher` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `student_id`, `subject_code`, `subject_name`, `subject_teacher`) VALUES
(1, 5, 'NET101', 'Networking 101', 'Jonathan Alberto'),
(2, 5, 'IPT101', 'Integrative Programming', 'Vladimir Figueroa'),
(3, 5, 'Reed4', 'Religious Education 4', 'Renz Valente');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','admin') NOT NULL DEFAULT 'student',
  `course` varchar(10) DEFAULT NULL,
  `year` int(1) DEFAULT NULL,
  `block` varchar(5) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `course`, `year`, `block`, `profile_picture`) VALUES
(1, 'admin', '$2y$10$rLz2txNUHWRDvtuPcCalBOdS0UEZCQ4mO0t2JCyNEL5WkS/unAdVq', 'admin', NULL, NULL, NULL, NULL),
(5, 'Jamaica Estrada', '$2y$10$r2niJmZqlv27T6hfhEDHBeoeegotY5gTC8pFwASHRgJ2AmMmxDv2m', 'student', 'BSIT', 2, 'A', 'uploads/profiles/profile_5_1773893290.jpg'),
(6, 'Lester Marc Cinense', '$2y$10$9jkO6k.wF3MeTV3cM7epo.HF36ugZMahEVl6e8KdRj7f0rkWTw3Uu', 'student', 'BSIT', 2, 'A', 'uploads/profiles/profile_6_1773893346.png'),
(8, 'Zane Bautista', '$2y$10$NXVfg/eKr51IC5BXWdfbJO/UvnOTpvP6TOI1QRKyvXL16AWe3h91W', 'student', 'BSIT', 2, 'A', NULL),
(9, 'Emerson James Bantillo', '$2y$10$XzgAzhAO4dBAguoVm40/jOWpp.Kw7jloxJxZPY2R0k/PPcLnEfHWi', 'student', 'BSIT', 2, 'A', NULL),
(10, 'Carl John Bautista', '$2y$10$QVzn.6nJi.cgsnHf8Q0FuO0cNSQMtalp65W.jMhagtqO/Azg.2Zum', 'student', 'BSCRIM', 1, 'A', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_start_date` (`start_date`),
  ADD KEY `idx_created_by` (`created_by`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `notification_reads`
--
ALTER TABLE `notification_reads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_type` (`student_id`,`notification_type`),
  ADD KEY `idx_notification` (`notification_type`,`notification_id`);

--
-- Indexes for table `password_requests`
--
ALTER TABLE `password_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notification_reads`
--
ALTER TABLE `notification_reads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `password_requests`
--
ALTER TABLE `password_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_requests`
--
ALTER TABLE `password_requests`
  ADD CONSTRAINT `password_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
