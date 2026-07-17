-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2026 at 05:49 PM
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
-- Database: `internlog`
--

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `company_address` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `company_name`, `company_address`, `created_at`, `modified_at`) VALUES
(1, 'Unassigned Company', 'Not assigned', '2026-06-20 08:06:17', '2026-06-20 08:06:17'),
(2, 'Petronas Sdn.Bhd', 'Tower 1, PETRONAS Twin TowersKuala Lumpur City Centre50088 Kuala Lumpur, Malaysia', '2026-06-21 07:36:48', '2026-07-11 04:44:59'),
(3, 'Tenaga Nasional Berhad', 'Jalan Persiaran Damai, Seksyen 11, 40200 Shah Alam, Selangor.', '2026-06-28 07:19:07', '2026-06-28 09:14:08');

-- --------------------------------------------------------

--
-- Table structure for table `daily_logs`
--

CREATE TABLE `daily_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `log_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `week_number` int(11) NOT NULL,
  `task_description` text NOT NULL,
  `activity_details` text DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `hours_worked` decimal(5,2) NOT NULL DEFAULT 0.00,
  `supervisor_status` varchar(50) DEFAULT 'pending',
  `lecturer_status` varchar(50) DEFAULT 'pending',
  `supervisor_comment` text DEFAULT NULL,
  `lecturer_comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_logs`
--

INSERT INTO `daily_logs` (`id`, `user_id`, `company_id`, `log_date`, `start_time`, `end_time`, `week_number`, `task_description`, `activity_details`, `attachment_path`, `hours_worked`, `supervisor_status`, `lecturer_status`, `supervisor_comment`, `lecturer_comment`, `created_at`, `modified_at`) VALUES
(1, 6, 2, '2026-06-20', '08:17:00', '20:19:00', 1, 'coding', 'i use vsc to do a coding', 'uploads/logbook_attachments/cb00eb905e5ac4f38179c098.jpeg', 12.03, 'needs_revision', 'approved', 'do more revision', 'good', '2026-06-20 08:06:17', '2026-07-15 17:34:11'),
(2, 6, 2, '2026-06-20', '20:15:00', '17:15:00', 1, 'help', 'help doing chores', NULL, 12.00, 'approved', 'approved', 'ok good', 'good', '2026-06-20 12:16:07', '2026-06-21 08:37:00'),
(3, 6, 2, '2026-06-25', '09:00:00', '13:00:00', 1, 'Organising and Shelving Library Materials According to Call Numbers', 'During this activity, I was assigned to organise and shelve library materials according to their call numbers and subject categories. Before placing the books on the shelves, I checked the call number labels to ensure that each item was arranged in the correct sequence. I also inspected the shelves to identify misplaced books and returned them to their appropriate locations.\r\n\r\nIn addition, I arranged the books neatly to make them easier for users to find and access. I ensured that the shelves were not overcrowded and that all book spines were clearly visible. This task required careful attention because even a small mistake in the call number arrangement could make it difficult for users to locate the materials.\r\n\r\nThrough this activity, I gained a better understanding of the library classification and shelving system. I also improved my accuracy, concentration, time management, and ability to organise library collections systematically.', NULL, 5.00, 'approved', 'approved', NULL, NULL, '2026-06-25 17:33:23', '2026-06-28 03:45:57'),
(4, 6, 2, '2026-06-26', '08:00:00', '12:00:00', 1, 'Assisting with Book Circulation and User Services', 'During this activity, I assisted with daily circulation tasks at the library service counter. I helped to manage the borrowing and returning of library materials by checking the users’ library accounts and scanning the barcodes of the books. I also ensured that all returned materials were recorded correctly in the library system before they were placed on the trolley for shelving.\r\n\r\nBesides that, I assisted users who had questions about borrowing procedures, loan periods, overdue materials, and book availability. I guided them on how to search for books using the library catalogue and showed them how to identify the location of materials based on the call numbers. I also checked the physical condition of returned books to ensure that there were no missing pages or serious damage.\r\n\r\nThrough this activity, I improved my communication and customer service skills. I also learned the importance of accuracy when handling users’ records and library materials. This task gave me practical experience in managing circulation services and helped me understand how the library supports users in accessing information efficiently.', NULL, 7.00, 'approved', 'approved', NULL, NULL, '2026-06-26 05:37:59', '2026-06-30 02:23:44'),
(7, 5, 3, '2026-06-30', '08:00:00', '17:00:00', 1, 'Presentation', 'Group saya datang awal and dapat full mark', NULL, 8.00, 'approved', 'pending', NULL, NULL, '2026-06-30 02:00:13', '2026-06-30 02:04:06'),
(9, 12, 2, '2026-07-15', '08:22:30', '18:22:38', 1, 'cooking', 'cooking with my supervisor', NULL, 10.00, 'pending', 'pending', NULL, NULL, '2026-07-15 17:23:17', '2026-07-15 17:23:17'),
(10, 12, 2, '2026-07-15', '11:23:24', '20:00:32', 1, 'help', 'i help my supervisor', NULL, 8.62, 'pending', 'pending', NULL, NULL, '2026-07-15 17:24:46', '2026-07-15 17:24:46');

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `intern_id` int(11) NOT NULL,
  `evaluator_id` int(11) NOT NULL,
  `technical_skills` tinyint(4) NOT NULL,
  `communication` tinyint(4) NOT NULL,
  `punctuality` tinyint(4) NOT NULL,
  `teamwork` tinyint(4) NOT NULL,
  `problem_solving` tinyint(4) NOT NULL,
  `overall_rating` decimal(4,2) NOT NULL,
  `comments` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `modified_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `evaluations`
--

INSERT INTO `evaluations` (`id`, `intern_id`, `evaluator_id`, `technical_skills`, `communication`, `punctuality`, `teamwork`, `problem_solving`, `overall_rating`, `comments`, `created_at`, `modified_at`) VALUES
(2, 6, 1, 8, 8, 8, 10, 9, 8.60, '', '2026-06-21 13:49:24', '2026-06-30 02:04:52'),
(3, 5, 3, 10, 10, 9, 9, 10, 9.60, '', '2026-06-30 02:24:30', '2026-07-15 17:31:40');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `modified_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `link`, `is_read`, `created_at`, `modified_at`) VALUES
(1, 9, 'New logbook entry', 'ahmad submitted a new logbook entry for review.', '/admin/logbook', 1, '2026-06-26 05:37:59', '2026-06-26 05:38:23'),
(2, 6, 'Logbook entry approved', 'Your lecturer approved \"Organising and Shelving Library Materials According to Call Numbers\".', '/intern/logbook', 1, '2026-06-26 05:38:35', '2026-06-26 05:38:56'),
(3, 6, 'Logbook entry approved', 'Your lecturer approved \"Assisting with Book Circulation and User Services\".', '/intern/logbook', 1, '2026-06-26 05:40:38', '2026-06-28 03:34:18'),
(4, 6, 'Logbook entry approved', 'Your supervisor approved \"Organising and Shelving Library Materials According to Call Numbers\".', '/intern/logbook', 0, '2026-06-28 03:45:57', '2026-06-28 03:45:57'),
(5, 1, 'New logbook entry', 'FARAH AIN BINTI MOHD PADZLI submitted a new logbook entry for review.', '/admin/logbook', 1, '2026-06-28 10:40:37', '2026-07-11 01:02:05'),
(6, 9, 'New logbook entry', 'FARAH AIN BINTI MOHD PADZLI submitted a new logbook entry for review.', '/admin/logbook', 0, '2026-06-28 10:40:37', '2026-06-28 10:40:37'),
(7, 1, 'New logbook entry', 'FARAH AIN BINTI MOHD PADZLI submitted a new logbook entry for review.', '/admin/logbook', 1, '2026-06-28 10:40:40', '2026-07-11 01:02:05'),
(8, 9, 'New logbook entry', 'FARAH AIN BINTI MOHD PADZLI submitted a new logbook entry for review.', '/admin/logbook', 0, '2026-06-28 10:40:40', '2026-06-28 10:40:40'),
(9, 1, 'New logbook entry', 'FARAH AIN BINTI MOHD PADZLI submitted a new logbook entry for review.', '/admin/logbook', 1, '2026-06-30 02:00:13', '2026-07-11 01:02:05'),
(10, 9, 'New logbook entry', 'FARAH AIN BINTI MOHD PADZLI submitted a new logbook entry for review.', '/admin/logbook', 0, '2026-06-30 02:00:13', '2026-06-30 02:00:13'),
(11, 5, 'Logbook entry approved', 'Your supervisor approved \"Presentation\".', '/intern/logbook', 0, '2026-06-30 02:04:06', '2026-06-30 02:04:06'),
(12, 6, 'Evaluation saved', 'Your internship evaluation is now available.', '/intern/evaluation', 0, '2026-06-30 02:04:52', '2026-06-30 02:04:52'),
(13, 9, 'Evaluation available', 'MUHD AHMAD BIN NASIR\'s supervisor evaluation is now available.', '/admin/evaluation', 0, '2026-06-30 02:04:52', '2026-06-30 02:04:52'),
(14, 6, 'Logbook entry approved', 'Your supervisor approved \"Assisting with Book Circulation and User Services\".', '/intern/logbook', 0, '2026-06-30 02:23:44', '2026-06-30 02:23:44'),
(15, 5, 'Evaluation saved', 'Your internship evaluation is now available.', '/intern/evaluation', 0, '2026-06-30 02:24:30', '2026-06-30 02:24:30'),
(16, 9, 'Evaluation available', 'FARAH AIN BINTI MOHD PADZLI\'s supervisor evaluation is now available.', '/admin/evaluation', 0, '2026-06-30 02:24:30', '2026-06-30 02:24:30'),
(17, 9, 'Intern assigned', 'FARAH ALYA BINTI MOHD has been assigned to you as lecturer.', '/admin/interns', 0, '2026-07-15 17:30:26', '2026-07-15 17:30:26'),
(18, 11, 'Internship staff assigned', 'Your lecturer and supervisor assignment has been updated.', '/intern/profile', 0, '2026-07-15 17:30:26', '2026-07-15 17:30:26'),
(19, 5, 'Evaluation saved', 'Your internship evaluation is now available.', '/intern/evaluation', 0, '2026-07-15 17:31:40', '2026-07-15 17:31:40'),
(20, 9, 'Evaluation available', 'FARAH AIN BINTI MOHD PADZLI\'s supervisor evaluation is now available.', '/admin/evaluation', 0, '2026-07-15 17:31:40', '2026-07-15 17:31:40'),
(21, 6, 'Logbook entry approved', 'Your lecturer approved \"coding\".', '/intern/logbook', 0, '2026-07-15 17:34:11', '2026-07-15 17:34:11');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(128) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `modified_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `email`, `token`, `expires_at`, `used_at`, `created_at`, `modified_at`) VALUES
(1, 1, 'supervisor@gmail.com', '0d3b142f58b9cd985b950ff7f73adbab2e36e312e3a3c706e6435e06afec299d', '2026-06-26 13:55:19', '2026-06-26 12:55:40', '2026-06-26 12:55:19', '2026-06-26 12:55:40'),
(2, 1, 'supervisor@gmail.com', 'f2dd37d0d7b643e2e3738f18fa3745dddd3bebe5447925bcd80703ebb12ea595', '2026-06-26 13:55:40', '2026-06-26 12:59:25', '2026-06-26 12:55:40', '2026-06-26 12:59:25'),
(3, 1, 'supervisor@gmail.com', 'bf1f0bb8cc18b719faa17026922ae1ffeab2a3c3f976662fec43ff55ac03b493', '2026-06-26 13:59:25', '2026-06-26 12:59:46', '2026-06-26 12:59:25', '2026-06-26 12:59:46'),
(4, 1, 'supervisor@gmail.com', 'b4bbdbbf97be76661951491b88c547b6c1bbbdb3b6be1bb7c001641fa54c0cb5', '2026-06-26 14:00:15', NULL, '2026-06-26 13:00:15', '2026-06-26 13:00:15'),
(5, 6, 'ahmad@student.uitm.edu.my', 'b3bb55c01f3ba5e13898507a54b850ad5b4018f8df02df56158e09e7e4ae867c', '2026-06-28 04:24:00', '2026-06-28 03:24:56', '2026-06-28 03:24:00', '2026-06-28 03:24:56'),
(6, 11, '2025242728@student.uitm.edu.my', 'd2a1ca9894c06d287bfc1f309835ac6aa4b0792fa390c766286a67b2e7449584', '2026-07-14 07:48:17', '2026-07-14 06:50:10', '2026-07-14 06:48:17', '2026-07-14 06:50:10'),
(7, 11, '2025242728@student.uitm.edu.my', '01e329c8873730604e75c4b2225d68b401513b28567c94e846d13591a58b15ca', '2026-07-14 07:50:10', '2026-07-14 06:50:39', '2026-07-14 06:50:10', '2026-07-14 06:50:39'),
(8, 12, '2026153736@student.uitm.edu.my', '9429c8212a20cf7d32ff8658db4fd8d76d7c8799b64010a6869cc6f32c7640a5', '2026-07-15 18:18:54', '2026-07-15 17:19:31', '2026-07-15 17:18:54', '2026-07-15 17:19:31');

-- --------------------------------------------------------

--
-- Table structure for table `phinxlog`
--

CREATE TABLE `phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phinxlog`
--

INSERT INTO `phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20260621080000, 'AddInternshipDetailsToUsers', '2026-06-20 23:31:14', '2026-06-20 23:31:14', 0),
(20260621102000, 'AddAssignedAdminIdToUsers', '2026-06-21 05:27:44', '2026-06-21 05:27:44', 0),
(20260626090000, 'AddSemesterSessionToUsers', '2026-06-25 09:58:31', '2026-06-25 09:58:31', 0),
(20260626103000, 'AddLecturerSupervisorAssignmentsToUsers', '2026-06-25 10:35:44', '2026-06-25 10:35:44', 0),
(20260626120000, 'CreatePasswordResets', '2026-06-26 04:51:55', '2026-06-26 04:51:55', 0),
(20260628120000, 'AddProfilePictureAndLogAttachment', '2026-06-27 22:48:28', '2026-06-27 22:48:28', 0),
(20260628123000, 'AddProfilePictureAdjustmentsToUsers', '2026-06-28 00:24:18', '2026-06-28 00:24:18', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `profile_picture_zoom` decimal(4,2) DEFAULT 1.00,
  `profile_picture_x` int(11) DEFAULT 50,
  `profile_picture_y` int(11) DEFAULT 35,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `assigned_admin_id` int(11) DEFAULT NULL,
  `assigned_lecturer_id` int(11) DEFAULT NULL,
  `assigned_supervisor_id` int(11) DEFAULT NULL,
  `degree_programme` varchar(255) DEFAULT NULL,
  `semester_session` varchar(20) DEFAULT NULL,
  `faculty_advisor_name` varchar(255) DEFAULT NULL,
  `department_name` varchar(255) DEFAULT NULL,
  `supervisor_name` varchar(255) DEFAULT NULL,
  `supervisor_phone` varchar(50) DEFAULT NULL,
  `internship_start_date` date DEFAULT NULL,
  `internship_end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `profile_picture`, `profile_picture_zoom`, `profile_picture_x`, `profile_picture_y`, `password`, `role`, `student_id`, `company_id`, `assigned_admin_id`, `assigned_lecturer_id`, `assigned_supervisor_id`, `degree_programme`, `semester_session`, `faculty_advisor_name`, `department_name`, `supervisor_name`, `supervisor_phone`, `internship_start_date`, `internship_end_date`, `created_at`, `modified_at`) VALUES
(1, 'ANIQ ILHAM BIN MOHD', 'supervisor@petronas.com', 'uploads/profile_pictures/avatar_1_1783846981.webp', 1.00, 50, 50, '$2y$10$2Jpu.3s.19yJWkfVdpRxnOS4XbWPAGK.zEkrq4JiViqSLsLF6SHw.', 'supervisor', NULL, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-17 16:29:25', '2026-07-12 09:20:36'),
(2, 'lecturer', 'lecturer@email.com', NULL, 1.00, 50, 35, '$2y$10$8DlizRUGxgxW.4LFmG5Es.WL.Y8ur7VnFpUwJe3LASdeBZrAJ8pNW', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-18 10:26:28', '2026-06-25 18:25:42'),
(3, 'admin', 'admin@gmail.com', 'uploads/profile_pictures/avatar_3_1784136719.webp', 1.00, 50, 50, '$2y$10$mkLR3IPz8Vy0d/sgiaVOtuRlxdkcm/P4skmCz59cxWPIIR6InQE6G', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-18 10:40:21', '2026-07-15 17:31:59'),
(5, 'FARAH AIN BINTI MOHD PADZLI', '2025143537@student.uitm.edu.my', 'uploads/profile_pictures/avatar_5_1782643335.webp', 1.00, 50, 50, '$2y$10$PwNJH6g6WBntuV3vCNwkm.EeIGH8K8pYoyYUbCxEMjdWzSh3tBhEq', 'student', '2025143537', 3, 3, 9, NULL, 'Bachelor of Information System', '2026/1', 'NurHayati Binti Said', 'IT Department', NULL, '', '2026-06-28', '2026-11-28', '2026-06-20 07:03:30', '2026-07-10 13:38:04'),
(6, 'MUHD AHMAD BIN NASIR', '2025637781@student.uitm.edu.my', 'uploads/profile_pictures/avatar_6_1783745125.webp', 1.00, 50, 50, '$2y$10$GsZ3mlKIIMM.kwCuKKB7oe8mGIUDFbHqgv/DUhj4zOlqRXUuReKvK', 'student', '2025243356', 2, 3, 9, 1, 'Bachelor of Information System', '2026/1', 'NurHayati Binti Said', 'IT Department', 'Aniq Ilham Bin Mohd', '0102345678', '2026-06-22', '2026-12-21', '2026-06-20 07:07:50', '2026-07-11 05:59:54'),
(7, 'ABU BIN ALI', '2025748903@student.uitm.edu.my', NULL, 1.00, 50, 35, '$2y$10$pYVHrCa8YBADwjXvGxkSXOlTxMAjXdeHVYFdcgQ8tPW9FtZW9liTS', 'student', '2025369876', 2, 3, 9, 1, 'Bachelor of Information Sytem', '2026/1', NULL, NULL, 'Aniq Ilham Bin Mohd', NULL, NULL, NULL, '2026-06-21 15:30:27', '2026-07-11 06:00:05'),
(8, 'NUR ALYA BIN ZAID', '2024236514@student.uitm.edu.my', NULL, 1.00, 50, 35, '$2y$10$sVExWX9teVScMucARcCNN.finNiTEhlPlKLsPvtJ7bDiHZVMZX.tG', 'student', '2024236514', NULL, 3, 9, NULL, 'Bachelor of Information Sytem', '2026/1', NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-22 01:09:30', '2026-07-10 13:38:04'),
(9, 'NURHAYATI BINTI SAID', 'lecturer@uitm.com', 'uploads/profile_pictures/avatar_9_1783846702.webp', 1.00, 50, 35, '$2y$10$JoXzCa2h.mS./RpSkchOH.uEluiaMB6GgrlblNHev1ejUaJV4Xl6C', 'lecturer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-26 04:40:55', '2026-07-12 09:20:49'),
(10, 'NUR', '2025162718@student.uitm.edu.my', '', 1.00, 50, 35, '$2y$10$0fMj5AI4dKxheVgywe.L1.RJbYXKsbI.kXA.TQrgUgZBltgSDin8y', 'student', '2025162718', NULL, NULL, NULL, NULL, '', '', '', '', '', '', NULL, NULL, '2026-06-30 01:55:22', '2026-07-11 06:01:35'),
(11, 'FARAH ALYA BINTI MOHD', '2025242728@student.uitm.edu.my', 'uploads/profile_pictures/0c712622256a513218dff817.jpeg', 1.00, 50, 35, '$2y$10$nzgQWhYAFrAE/1IdjWqqculPvSfTKOsEWEZ3DTrJJlFyzbWvt7imW', 'student', '2025242728', NULL, NULL, 9, NULL, NULL, NULL, 'NURHAYATI BINTI SAID', NULL, NULL, NULL, NULL, NULL, '2026-07-14 06:47:42', '2026-07-15 17:30:26'),
(12, 'NUR ISYA BINTI MOHD', '2026153736@student.uitm.edu.my', 'uploads/profile_pictures/avatar_12_1784136462.webp', 1.00, 50, 50, '$2y$10$l3QA2.mQyXNSpACWMFis8e0xgASWePuAceVZoMExzxL3tJE.wTFfe', 'student', '2026153736', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-15 17:18:16', '2026-07-15 17:27:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_logs`
--
ALTER TABLE `daily_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evaluations_intern` (`intern_id`),
  ADD KEY `fk_evaluations_evaluator` (`evaluator_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user_id` (`user_id`),
  ADD KEY `idx_notifications_is_read` (`is_read`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `company_id` (`company_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `daily_logs`
--
ALTER TABLE `daily_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `daily_logs`
--
ALTER TABLE `daily_logs`
  ADD CONSTRAINT `daily_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `daily_logs_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `fk_evaluations_evaluator` FOREIGN KEY (`evaluator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_evaluations_intern` FOREIGN KEY (`intern_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
