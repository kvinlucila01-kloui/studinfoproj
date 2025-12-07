-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 05:49 AM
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
-- Database: `studinfo_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_12_02_115222_create_sessions_table', 2),
(4, '2025_12_02_115828_create_users_table', 2),
(5, '2025_12_02_125236_add_missing_fields_to_students_table', 3),
(6, '2025_12_02_131344_add_student_fields_to_users_table', 4),
(7, '2025_12_02_131457_fix_student_address_fields', 5),
(8, '2025_12_03_064306_add_gender_to_users_and_students', 6),
(9, '2025_12_04_055317_add_status_to_students_table', 7),
(10, '2025_12_04_072238_create_schedules_table', 8),
(13, '2025_12_04_072341_create_schedule_classes_table', 9),
(14, '2025_12_04_105454_add_year_level_to_schedules_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `college` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `year_level` varchar(255) DEFAULT NULL,
  `section` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `college`, `course`, `year_level`, `section`, `created_at`, `updated_at`) VALUES
(15, 'Engineering', 'BS Civil Engineering', '1st Year', 'A', '2025-12-05 22:17:29', '2025-12-05 22:17:29'),
(16, 'Education', 'BSE English', '1st Year', 'A', '2025-12-06 05:14:05', '2025-12-06 05:14:05');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_classes`
--

CREATE TABLE `schedule_classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `schedule_id` bigint(20) UNSIGNED NOT NULL,
  `subject` varchar(255) NOT NULL,
  `instructor` varchar(255) NOT NULL,
  `day` varchar(255) NOT NULL,
  `room` varchar(255) DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedule_classes`
--

INSERT INTO `schedule_classes` (`id`, `schedule_id`, `subject`, `instructor`, `day`, `room`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(13, 15, 'Calculus 1', 'John Ryan', 'Monday', 'Lec 1', '07:00:00', '17:00:00', '2025-12-05 22:17:47', '2025-12-05 22:17:47'),
(14, 15, 'Engineering Physics', 'john', 'Tuesday', 'Lec 2', '08:00:00', '12:00:00', '2025-12-05 22:18:18', '2025-12-05 22:18:18'),
(15, 15, 'Engineering Chemistry', 'EYYS', 'Wednesday', 'Lec 2', '10:00:00', '16:00:00', '2025-12-05 22:18:51', '2025-12-05 22:18:51'),
(16, 15, 'Engineering Drawing', 'john', 'Thursday', 'Lec 2', '08:00:00', '15:00:00', '2025-12-05 22:19:22', '2025-12-05 22:19:22'),
(17, 15, 'Computer-Aided Drafting', 'asdasd', 'Friday', 'Lec 3', '07:00:00', '12:00:00', '2025-12-05 22:19:42', '2025-12-05 22:19:42'),
(18, 15, 'PE 1', 'EYYS', 'Saturday', 'Lec 1', '10:00:00', '14:00:00', '2025-12-05 22:20:02', '2025-12-05 22:20:02'),
(19, 15, 'NSTP 1', 'john', 'Sunday', 'Lec 2', '07:00:00', '12:00:00', '2025-12-05 22:20:28', '2025-12-05 22:20:28'),
(20, 15, 'Understanding the Self', 'john', 'Tuesday', 'Lec 2', '13:00:00', '15:00:00', '2025-12-05 22:20:59', '2025-12-05 22:20:59'),
(21, 15, 'NSTP 2', 'John Ryan', 'Sunday', 'Lec 1', '15:00:00', '16:00:00', '2025-12-06 01:57:48', '2025-12-06 01:57:48'),
(22, 15, 'Engineering Chemistry', 'john', 'Saturday', 'Lec 1', '16:00:00', '18:00:00', '2025-12-06 01:58:42', '2025-12-06 01:58:42'),
(23, 16, 'English Grammar & Linguistics', 'John Ryan', 'Saturday', 'Lec 1', '07:00:00', '12:00:00', '2025-12-06 05:14:23', '2025-12-06 05:14:23'),
(24, 16, 'English Grammar & Linguistics', 'John Ryan', 'Monday', 'Lec 1', '07:00:00', '15:00:00', '2025-12-06 05:14:39', '2025-12-06 05:14:39'),
(25, 16, 'Mathematics in the Modern World', 'john', 'Tuesday', 'Lab 1', '07:00:00', '14:00:00', '2025-12-06 05:15:01', '2025-12-06 05:15:01'),
(26, 16, 'Purposive Communication', 'John', 'Wednesday', 'Lec 3', '12:00:00', '15:00:00', '2025-12-06 05:15:29', '2025-12-06 05:15:29'),
(27, 16, 'Intro to Literature', 'John', 'Thursday', 'Lec 4', '08:00:00', '14:00:00', '2025-12-06 05:16:21', '2025-12-06 05:16:21');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('gaUBxkjjPNphAFdWc85TdZEO177RHMJVKzKkn2u6', 13, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSE5YeE51ajB5UzQzSUxidG1iZ0xJWXZsTmFZSVBsTnNybnYxYjIzZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zdHVkZW50L3Byb2ZpbGUiO3M6NToicm91dGUiO3M6MTU6InN0dWRlbnQucHJvZmlsZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEzO30=', 1765078314);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `birthday` date DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `student_number` varchar(255) NOT NULL,
  `lrn` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `college` varchar(255) DEFAULT NULL,
  `course` varchar(255) DEFAULT NULL,
  `year_level` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `status` enum('active','dropped') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `academic_year` varchar(255) DEFAULT NULL,
  `house_no` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `barangay` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `first_name`, `middle_name`, `last_name`, `birthday`, `gender`, `student_number`, `lrn`, `phone`, `city`, `college`, `course`, `year_level`, `section`, `status`, `created_at`, `updated_at`, `academic_year`, `house_no`, `street`, `barangay`, `province`, `zip`) VALUES
(8, 10, 'French Kevin', 'Mangundayao', 'Lucila', '2005-02-04', 'Male', '0323-4345', '10002390343', '+63 963 292 0762', 'San Antonio', 'CCS', 'BS Information Technology', '1st Year', 'A', 'active', '2025-12-03 00:11:27', '2025-12-05 05:03:59', '2024-2025', '069', 'Purok 2', 'Pury', 'Quezon', '4324'),
(11, 13, 'Khen Louisse', 'Maglabe', 'Corpuz', '2007-03-01', 'Female', '0323-4347', '2567688454', '+63 963 292 0764', 'City of Lucena', 'Engineering', 'BS Civil Engineering', '1st Year', 'A', 'active', '2025-12-03 22:48:27', '2025-12-06 19:25:09', '2024-2025', '069', 'nyek st', 'Barangay 9 (Pob.)', 'Quezon', '4301'),
(13, 15, 'Lance', 'Mangundayao', 'Lucila', '2002-01-02', 'Male', '0323-4345', '2456454', '+63 963 292 0766', 'City of Lucena', 'Engineering', 'BS Civil Engineering', '2nd Year', 'A', 'active', '2025-12-05 06:56:07', '2025-12-05 06:56:07', '2024-2025', '069', 'nyek st', 'Barangay 6 (Pob.)', 'Quezon', '4301'),
(14, 16, 'French', 'Maglabe', 'Corpuz', '2000-01-02', 'Male', '0323-4345', '2567688454', '+63 963 292 0762', 'Luisiana', 'Education', 'BSE English', '1st Year', 'A', 'active', '2025-12-06 05:13:43', '2025-12-06 05:13:43', '2024-2025', '069', 'nyek st', 'San Buenaventura', 'Laguna', '4032');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `house_no` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `barangay` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `middle_name`, `last_name`, `email`, `password`, `role`, `created_at`, `updated_at`, `phone`, `birthday`, `gender`, `house_no`, `street`, `barangay`, `city`, `province`, `zip`) VALUES
(1, 'Admin', NULL, NULL, 'admin@studinfo.com', 'Admin_123', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'French', 'Mangundayao', 'Lucila', 'kevinlucila123@gmail.com', '1234', 'student', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'wwwd', 'wdwdwd', 'wddsd', 'kvinlucila1@gmail.com', '12345678', 'student', '2025-12-03 00:11:27', '2025-12-03 01:18:57', '+63 963 292 0766', '7755-02-04', 'Male', '069', 'adsd', 'dfdsfs', 'dfsdf', 'sdfs', '12232'),
(13, 'Khen Louisse', 'Maglabe', 'Corpuz', 'louisse@gmail.com', 'Lucilaako_123', 'student', '2025-12-03 22:48:27', '2025-12-03 22:48:27', '+63 963 292 0764', '2007-03-01', 'Female', '069', 'sheesh st', 'pury', 'san antonio', 'quezon', '4324'),
(15, 'Lance', 'Mangundayao', 'Lucila', 'lance@gmail.com', 'Lucilaako_123', 'student', '2025-12-05 06:56:07', '2025-12-05 06:56:07', '+63 963 292 0766', '2002-01-02', 'Male', '069', 'nyek st', 'Barangay 6 (Pob.)', 'City of Lucena', 'Quezon', '4301'),
(16, 'French', 'Maglabe', 'Corpuz', 'kevin@gmail.com', 'Lucilaako_123', 'student', '2025-12-06 05:13:43', '2025-12-06 05:13:43', '+63 963 292 0762', '2000-01-02', 'Male', '069', 'nyek st', 'San Buenaventura', 'Luisiana', 'Laguna', '4032');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `schedules_college_course_section_unique` (`college`,`course`,`section`);

--
-- Indexes for table `schedule_classes`
--
ALTER TABLE `schedule_classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedule_classes_schedule_id_day_index` (`schedule_id`,`day`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `schedule_classes`
--
ALTER TABLE `schedule_classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `schedule_classes`
--
ALTER TABLE `schedule_classes`
  ADD CONSTRAINT `schedule_classes_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
