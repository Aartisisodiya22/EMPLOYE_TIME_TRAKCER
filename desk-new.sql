-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 27, 2024 at 09:14 AM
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
-- Database: `desk-new`
--

-- --------------------------------------------------------

--
-- Table structure for table `assign_project_emp`
--

CREATE TABLE `assign_project_emp` (
  `id` int NOT NULL,
  `emp_id` int NOT NULL,
  `emp_name` varchar(190) NOT NULL,
  `project_id` int NOT NULL,
  `project_name` varchar(190) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `assign_project_emp`
--

INSERT INTO `assign_project_emp` (`id`, `emp_id`, `emp_name`, `project_id`, `project_name`, `created_at`) VALUES
(1, 2, 'Haresh', 1, 'Hindi Project', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login_record`
--

CREATE TABLE `login_record` (
  `id` int NOT NULL,
  `user_id` varchar(30) NOT NULL,
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `login_time` datetime NOT NULL,
  `logout_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_record`
--

INSERT INTO `login_record` (`id`, `user_id`, `name`, `login_time`, `logout_time`) VALUES
(1, '1', 'aarti', '2024-04-26 18:33:16', '2024-04-27 08:37:16'),
(2, '1', 'aarti', '2024-04-26 18:33:49', '2024-04-27 08:37:16'),
(3, '1', 'aarti', '2024-04-26 18:37:35', '2024-04-27 08:37:16'),
(4, '1', 'aarti', '2024-04-26 18:38:08', '2024-04-27 08:37:16'),
(5, '1', 'aarti', '2024-04-26 18:42:09', '2024-04-27 08:37:16'),
(6, '1', 'aarti', '2024-04-26 18:42:23', '2024-04-27 08:37:16'),
(7, '3', 'Dhairya', '2024-04-26 19:16:19', '2024-04-27 07:37:29'),
(8, '3', 'Dhairya', '2024-04-26 19:16:36', '2024-04-27 07:37:29'),
(9, '1', 'aarti', '2024-04-26 19:16:44', '2024-04-27 08:37:16'),
(10, '1', 'aarti', '2024-04-27 04:03:25', '2024-04-27 08:37:16'),
(11, '1', 'aarti', '2024-04-27 04:38:22', '2024-04-27 08:37:16'),
(12, '1', 'aarti', '2024-04-27 04:38:29', '2024-04-27 08:37:16'),
(13, '3', 'Dhairya', '2024-04-27 05:21:58', '2024-04-27 07:37:29'),
(14, '1', 'aarti', '2024-04-27 05:30:00', '2024-04-27 08:37:16'),
(15, '3', 'Dhairya', '2024-04-27 05:30:49', '2024-04-27 07:37:29'),
(16, '1', 'aarti', '2024-04-27 05:40:42', '2024-04-27 08:37:16'),
(17, '3', 'Dhairya', '2024-04-27 05:41:36', '2024-04-27 07:37:29'),
(18, '3', 'Dhairya', '2024-04-27 05:42:13', '2024-04-27 07:37:29'),
(19, '1', 'aarti', '2024-04-27 06:20:56', '2024-04-27 08:37:16'),
(20, '3', 'Dhairya', '2024-04-27 07:01:25', '2024-04-27 07:37:29'),
(21, '1', 'aarti', '2024-04-27 07:04:08', '2024-04-27 08:37:16'),
(22, '3', 'Dhairya', '2024-04-27 07:05:06', '2024-04-27 07:37:29'),
(23, '3', 'Dhairya', '2024-04-27 07:05:52', '2024-04-27 07:37:29'),
(24, '1', 'aarti', '2024-04-27 07:05:59', '2024-04-27 08:37:16'),
(25, '1', 'aarti', '2024-04-27 07:07:05', '2024-04-27 08:37:16'),
(26, '1', 'aarti', '2024-04-27 07:23:40', '2024-04-27 08:37:16'),
(27, '1', 'aarti', '2024-04-27 07:24:29', '2024-04-27 08:37:16'),
(28, '1', 'aarti', '2024-04-27 07:25:36', '2024-04-27 08:37:16'),
(29, '1', 'aarti', '2024-04-27 07:27:16', '2024-04-27 08:37:16'),
(30, '1', 'aarti', '2024-04-27 07:28:33', '2024-04-27 08:37:16'),
(31, '1', 'aarti', '2024-04-27 07:30:11', '2024-04-27 08:37:16'),
(32, '1', 'aarti', '2024-04-27 07:30:46', '2024-04-27 08:37:16'),
(33, '1', 'aarti', '2024-04-27 07:31:31', '2024-04-27 08:37:16'),
(34, '1', 'aarti', '2024-04-27 07:31:49', '2024-04-27 08:37:16'),
(35, '1', 'aarti', '2024-04-27 07:31:57', '2024-04-27 08:37:16'),
(36, '3', 'Dhairya', '2024-04-27 07:32:05', '2024-04-27 07:37:29'),
(37, '3', 'Dhairya', '2024-04-27 07:33:58', '2024-04-27 07:37:29'),
(38, '3', 'Dhairya', '2024-04-27 07:34:04', '2024-04-27 07:37:29'),
(39, '3', 'Dhairya', '2024-04-27 07:34:48', '2024-04-27 07:37:29'),
(40, '3', 'Dhairya', '2024-04-27 07:37:26', '2024-04-27 07:37:29'),
(41, '1', 'aarti', '2024-04-27 07:37:35', '2024-04-27 08:37:16'),
(42, '1', 'aarti', '2024-04-27 07:48:41', '2024-04-27 08:37:16'),
(43, '1', 'aarti', '2024-04-27 08:30:30', '2024-04-27 08:37:16'),
(44, '1', 'aarti', '2024-04-27 08:36:24', '2024-04-27 08:37:16'),
(45, '4', 'prachi', '2024-04-27 08:37:33', '2024-04-27 08:38:55'),
(46, '1', 'aarti', '2024-04-27 08:38:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `created_at`) VALUES
(11, 'fdfdf', '2024-04-27 14:03:23'),
(12, 'wef', '2024-04-27 14:06:45'),
(13, 'sadsfsdf', '2024-04-27 14:06:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `type` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `password`, `email`, `type`, `created_at`, `updated_at`) VALUES
(1, 'aarti', '$2y$10$PJdwiM/yUobBjoqyxuAvFOreYFbGuV90qxgLFi0wXPP/fj3C/RpKq', 'aarti@gmail.com', 1, '2024-04-26 17:33:53', NULL),
(4, 'prachi', '$2y$10$095/zBNawGr0/OFnV9/paO0vM7P1jjN6qrtrV6FeLtiLAY2IBlJCK', 'prachi@123', 2, '2024-04-27 08:36:17', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assign_project_emp`
--
ALTER TABLE `assign_project_emp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_record`
--
ALTER TABLE `login_record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assign_project_emp`
--
ALTER TABLE `assign_project_emp`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login_record`
--
ALTER TABLE `login_record`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
