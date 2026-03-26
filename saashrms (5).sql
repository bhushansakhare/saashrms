-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 26, 2026 at 10:35 AM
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
-- Database: `saashrms`
--

-- --------------------------------------------------------

--
-- Table structure for table `asset_assignments`
--

CREATE TABLE `asset_assignments` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `asset_name` varchar(255) NOT NULL,
  `asset_tag` varchar(50) DEFAULT NULL,
  `assigned_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('assigned','returned','damaged','lost') DEFAULT 'assigned',
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` enum('present','absent','half_day','late','on_leave','holiday','weekend') NOT NULL DEFAULT 'present',
  `working_hours` decimal(5,2) DEFAULT 0.00,
  `overtime_hours` decimal(5,2) DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `marked_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `company_id`, `employee_id`, `attendance_date`, `check_in`, `check_out`, `status`, `working_hours`, `overtime_hours`, `remarks`, `ip_address`, `created_at`, `marked_by`, `updated_at`) VALUES
(1, 1, 1, '2026-03-09', '09:00:00', '18:00:00', 'present', 9.00, 0.00, 'On time', NULL, '2026-03-09 18:43:42', 2, '2026-03-09 22:57:58'),
(2, 1, 2, '2026-03-09', '19:11:56', '18:00:00', 'present', -1.20, 0.00, '', '::1', '2026-03-09 19:11:56', 4, '2026-03-09 22:57:58'),
(3, 1, 4, '2026-03-09', '09:00:00', '18:00:00', 'present', 9.00, 0.00, '', NULL, '2026-03-09 22:57:58', 5, '2026-03-09 22:57:58'),
(4, 1, 3, '2026-03-09', '09:00:00', '18:00:00', 'present', 9.00, 0.00, '', NULL, '2026-03-09 22:57:58', 5, '2026-03-09 22:57:58'),
(5, 1, 3, '2026-03-10', '10:58:44', '18:00:00', 'present', 7.02, 0.00, '', '::1', '2026-03-10 10:58:44', 5, '2026-03-10 11:47:13'),
(6, 1, 8, '2026-03-10', '11:11:31', '18:00:00', 'present', 6.81, 0.00, '', '::1', '2026-03-10 11:11:31', 6, '2026-03-10 11:47:13'),
(7, 1, 9, '2026-03-10', '11:12:51', '18:00:00', 'present', 6.79, 0.00, '', '::1', '2026-03-10 11:12:51', 7, '2026-03-10 11:47:13'),
(8, 1, 2, '2026-03-10', '09:00:00', '18:00:00', 'present', 9.00, 0.00, '', NULL, '2026-03-10 11:47:13', 2, '2026-03-10 11:47:13'),
(9, 1, 4, '2026-03-10', '09:00:00', '18:00:00', 'present', 9.00, 0.00, '', NULL, '2026-03-10 11:47:13', 2, '2026-03-10 11:47:13'),
(10, 1, 1, '2026-03-10', '09:00:00', '18:00:00', 'present', 9.00, 0.00, '', NULL, '2026-03-10 11:47:13', 2, '2026-03-10 11:47:13'),
(11, 1, 13, '2026-03-10', '15:03:00', NULL, 'present', 0.00, 0.00, NULL, '::1', '2026-03-10 15:03:00', 11, '2026-03-10 15:03:00'),
(12, 1, 12, '2026-03-10', '15:03:47', NULL, 'present', 0.00, 0.00, NULL, '::1', '2026-03-10 15:03:47', 10, '2026-03-10 15:03:47'),
(13, 2, 15, '2026-03-10', '15:12:27', NULL, 'present', 0.00, 0.00, NULL, '::1', '2026-03-10 15:12:27', 13, '2026-03-10 15:12:27'),
(14, 1, 3, '2026-03-11', '09:52:27', NULL, 'present', 0.00, 0.00, NULL, '::1', '2026-03-11 09:52:27', 5, '2026-03-11 09:52:27'),
(15, 2, 10, '2026-03-11', '09:53:28', NULL, 'present', 0.00, 0.00, NULL, '::1', '2026-03-11 09:53:28', 9, '2026-03-11 09:53:28'),
(16, 2, 15, '2026-03-11', '10:38:24', NULL, 'present', 0.00, 0.00, NULL, '::1', '2026-03-11 10:38:24', 13, '2026-03-11 10:38:24'),
(17, 2, 14, '2026-03-11', '11:10:37', '11:29:20', 'half_day', 0.31, 0.00, NULL, '::1', '2026-03-11 11:10:37', 12, '2026-03-11 11:29:20'),
(18, 1, 9, '2026-03-11', '11:35:47', NULL, 'present', 0.00, 0.00, NULL, '::1', '2026-03-11 11:35:47', 7, '2026-03-11 11:35:47');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `company_id`, `user_id`, `action_type`, `module`, `description`, `ip_address`, `old_values`, `new_values`, `created_at`) VALUES
(1, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 18:11:20'),
(2, NULL, 1, 'create', 'companies', 'Created company: NextGen IT Solutions (ID: 1)', '::1', NULL, NULL, '2026-03-09 18:12:53'),
(3, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 18:13:18'),
(4, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 18:13:43'),
(5, NULL, 1, 'update', 'users', 'Reset password for user ID: 2', '::1', NULL, NULL, '2026-03-09 18:14:26'),
(6, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 18:14:42'),
(7, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 18:16:01'),
(8, NULL, 1, 'update', 'users', 'Reset password for user ID: 2', '::1', NULL, NULL, '2026-03-09 18:16:08'),
(9, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 18:16:16'),
(10, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:16:27'),
(11, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:21:00'),
(12, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:22:15'),
(13, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 18:32:35'),
(14, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:33:07'),
(15, 1, 2, 'create', 'departments', 'Created department: Engineering', '::1', NULL, NULL, '2026-03-09 18:34:03'),
(16, 1, 2, 'create', 'tasks', 'Created task: Setup Development Environment (ID: 1)', '::1', NULL, NULL, '2026-03-09 18:34:54'),
(17, 1, 2, 'create', 'employees', 'Created employee: John Doe (EMP0001)', '::1', NULL, NULL, '2026-03-09 18:39:01'),
(18, 1, 3, 'login', 'auth', 'User logged in: john.doe@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:39:16'),
(19, 1, 2, 'create', 'attendance', 'Marked attendance for date: 2026-03-09', '::1', NULL, NULL, '2026-03-09 18:43:42'),
(20, 1, 2, 'create', 'performance', 'Created review for employee ID: 1', '::1', NULL, NULL, '2026-03-09 18:43:45'),
(21, 1, 2, 'create', 'performance', 'Created review for employee ID: 1', '::1', NULL, NULL, '2026-03-09 18:44:54'),
(22, 1, 2, 'update', 'leave', 'Leave request #1 approved', '::1', NULL, NULL, '2026-03-09 18:46:16'),
(23, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:50:09'),
(24, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:53:43'),
(25, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 18:54:41'),
(26, 1, 2, 'create', 'departments', 'Created department: Information Technology', '::1', NULL, NULL, '2026-03-09 18:55:20'),
(27, 1, 2, 'create', 'employees', 'Created employee: anal gore (EMP0002)', '::1', NULL, NULL, '2026-03-09 19:01:50'),
(28, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 19:01:53'),
(29, 1, 4, 'login', 'auth', 'User logged in: anal@gmail.com', '::1', NULL, NULL, '2026-03-09 19:01:59'),
(30, 1, 4, 'logout', 'auth', 'User logged out: anal@gmail.com', '::1', NULL, NULL, '2026-03-09 19:02:40'),
(31, 1, 4, 'login', 'auth', 'User logged in: anal@gmail.com', '::1', NULL, NULL, '2026-03-09 19:03:25'),
(32, 1, 4, 'logout', 'auth', 'User logged out: anal@gmail.com', '::1', NULL, NULL, '2026-03-09 19:12:17'),
(33, 1, 3, 'login', 'auth', 'User logged in: john.doe@nextgenit.com', '::1', NULL, NULL, '2026-03-09 19:13:19'),
(34, 1, 3, 'logout', 'auth', 'User logged out: john.doe@nextgenit.com', '::1', NULL, NULL, '2026-03-09 19:17:08'),
(35, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 19:18:03'),
(36, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 19:32:53'),
(37, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 19:33:00'),
(38, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 19:33:03'),
(39, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 20:49:56'),
(40, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 21:26:18'),
(41, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 21:34:16'),
(42, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 21:34:44'),
(43, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-09 21:35:00'),
(44, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 21:35:20'),
(45, 1, 2, 'create', 'employees', 'Created employee: pooja patil (EMP0003)', '::1', NULL, NULL, '2026-03-09 21:41:04'),
(46, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 21:41:26'),
(47, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 21:41:37'),
(48, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 21:42:29'),
(49, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 21:43:37'),
(50, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 21:45:28'),
(51, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 21:46:06'),
(52, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:02:37'),
(53, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:03:02'),
(54, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:06:48'),
(55, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:08:15'),
(56, 1, 2, 'create', 'tasks', 'Created task: fill the xl sheet or employee (ID: 2)', '::1', NULL, NULL, '2026-03-09 22:09:23'),
(57, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:09:44'),
(58, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:09:55'),
(59, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:10:52'),
(60, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:11:08'),
(61, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:33:43'),
(62, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:34:26'),
(63, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:53:15'),
(64, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:53:45'),
(65, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:54:08'),
(66, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:54:20'),
(67, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:57:09'),
(68, 1, 5, 'create', 'attendance', 'Marked attendance for date: 2026-03-09', '::1', NULL, NULL, '2026-03-09 22:57:58'),
(69, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 22:58:48'),
(70, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 22:58:49'),
(71, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 23:04:35'),
(72, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 23:12:42'),
(73, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 23:13:09'),
(74, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 23:13:39'),
(75, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-09 23:14:04'),
(76, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 23:14:49'),
(77, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-09 23:15:45'),
(78, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 10:20:36'),
(79, 1, 2, 'create', 'designations', 'Created designation: Software Engineer', '::1', NULL, NULL, '2026-03-10 10:28:03'),
(80, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 10:28:48'),
(81, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:29:09'),
(82, 1, 5, 'create', 'designations', 'Created designation: Senior QA Engineer', '::1', NULL, NULL, '2026-03-10 10:29:52'),
(83, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:30:19'),
(84, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 10:30:47'),
(85, 1, 2, 'create', 'employees', 'Created employee: ram gore (EMP0001)', '::1', NULL, NULL, '2026-03-10 10:32:38'),
(86, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 10:32:41'),
(87, 1, 6, 'login', 'auth', 'User logged in: ram@gmail.com', '::1', NULL, NULL, '2026-03-10 10:32:55'),
(88, 1, 6, 'logout', 'auth', 'User logged out: ram@gmail.com', '::1', NULL, NULL, '2026-03-10 10:33:42'),
(89, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 10:34:58'),
(90, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 10:36:41'),
(91, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:37:04'),
(92, 1, 5, 'update', 'users', 'Changed password', '::1', NULL, NULL, '2026-03-10 10:38:25'),
(93, 1, 5, 'create', 'employees', 'Created employee: rushi joshi (EMP0001)', '::1', NULL, NULL, '2026-03-10 10:40:12'),
(94, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:40:22'),
(95, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:41:16'),
(96, 1, 5, 'create', 'employees', 'Created employee: rushi joshi (EMP0001)', '::1', NULL, NULL, '2026-03-10 10:42:19'),
(97, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:42:23'),
(98, 1, 7, 'login', 'auth', 'User logged in: rushi@gmail.com', '::1', NULL, NULL, '2026-03-10 10:42:48'),
(99, 1, 7, 'logout', 'auth', 'User logged out: rushi@gmail.com', '::1', NULL, NULL, '2026-03-10 10:43:21'),
(100, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:53:14'),
(101, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 10:59:05'),
(102, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 10:59:45'),
(103, 1, 2, 'update', 'leave', 'Leave request #2 approved', '::1', NULL, NULL, '2026-03-10 10:59:57'),
(104, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 11:00:23'),
(105, 1, 6, 'login', 'auth', 'User logged in: ram@gmail.com', '::1', NULL, NULL, '2026-03-10 11:00:41'),
(106, 1, 6, 'logout', 'auth', 'User logged out: ram@gmail.com', '::1', NULL, NULL, '2026-03-10 11:01:40'),
(107, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 11:02:13'),
(108, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 11:11:03'),
(109, 1, 6, 'login', 'auth', 'User logged in: ram@gmail.com', '::1', NULL, NULL, '2026-03-10 11:11:18'),
(110, 1, 6, 'update', 'users', 'Changed password', '::1', NULL, NULL, '2026-03-10 11:11:59'),
(111, 1, 6, 'logout', 'auth', 'User logged out: ram@gmail.com', '::1', NULL, NULL, '2026-03-10 11:12:20'),
(112, 1, 7, 'login', 'auth', 'User logged in: rushi@gmail.com', '::1', NULL, NULL, '2026-03-10 11:12:35'),
(113, 1, 7, 'update', 'users', 'Changed password', '::1', NULL, NULL, '2026-03-10 11:13:13'),
(114, 1, 7, 'logout', 'auth', 'User logged out: rushi@gmail.com', '::1', NULL, NULL, '2026-03-10 11:13:21'),
(115, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-10 11:32:52'),
(116, NULL, 1, 'create', 'companies', 'Created company: Tech Solutions Pvt Ltd (ID: 2)', '::1', NULL, NULL, '2026-03-10 11:34:38'),
(117, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-10 11:34:59'),
(118, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-10 11:39:10'),
(119, 2, 8, 'create', 'departments', 'Created department: Human Resources', '::1', NULL, NULL, '2026-03-10 11:41:45'),
(120, 2, 8, 'create', 'employees', 'Created employee: rutuja jadhav (EMP0001)', '::1', NULL, NULL, '2026-03-10 11:43:04'),
(121, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-10 11:43:09'),
(122, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-10 11:43:47'),
(123, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-10 11:44:06'),
(124, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 11:46:41'),
(125, 1, 2, 'create', 'attendance', 'Marked attendance for date: 2026-03-10', '::1', NULL, NULL, '2026-03-10 11:47:13'),
(126, 1, 2, 'create', 'payroll', 'Set salary structure for employee ID: 2. Basic: 50000, Gross: 4070000, Net: 4070000', '::1', NULL, NULL, '2026-03-10 11:52:27'),
(127, 1, 2, 'create', 'payroll', 'Set salary structure for employee ID: 3. Basic: 50000, Gross: 4070000, Net: 4070000', '::1', NULL, NULL, '2026-03-10 11:52:59'),
(128, 1, 2, 'create', 'payroll', 'Payroll run created for 3/2026. Employees: 2, Net: 8140000', '::1', NULL, NULL, '2026-03-10 11:54:24'),
(129, 1, 2, 'update', 'reimbursements', 'Reimbursement #1 rejected', '::1', NULL, NULL, '2026-03-10 12:36:40'),
(130, 1, 2, 'update', 'reimbursements', 'Reimbursement #2 approved', '::1', NULL, NULL, '2026-03-10 12:45:17'),
(131, 1, 2, 'create', 'loans', 'Loan created for employee ID: 2, Amount: 50000', '::1', NULL, NULL, '2026-03-10 12:46:15'),
(132, 1, 2, 'create', 'performance', 'Created review for employee ID: 2', '::1', NULL, NULL, '2026-03-10 14:11:28'),
(133, 1, 2, 'create', 'tasks', 'Created task: Prepare Monthly Sales Report (ID: 3)', '::1', NULL, NULL, '2026-03-10 14:12:26'),
(134, 1, 2, 'create', 'onboarding', 'Applied template to employee ID: 2. Tasks: 0', '::1', NULL, NULL, '2026-03-10 14:12:46'),
(135, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-10 14:14:23'),
(136, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 14:14:30'),
(137, 1, 5, 'create', 'departments', 'Created department: Digital Marketing', '::1', NULL, NULL, '2026-03-10 14:15:49'),
(138, 1, 5, 'create', 'designations', 'Created designation: Digital Marketing Executive', '::1', NULL, NULL, '2026-03-10 14:16:23'),
(139, 1, 5, 'create', 'onboarding', 'Applied template to employee ID: 2. Tasks: 0', '::1', NULL, NULL, '2026-03-10 14:21:34'),
(140, 1, 5, 'create', 'exit', 'Initiated exit for employee ID: 1', '::1', NULL, NULL, '2026-03-10 14:24:51'),
(141, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 14:28:32'),
(142, 1, 4, 'login', 'auth', 'User logged in: anal@gmail.com', '::1', NULL, NULL, '2026-03-10 14:28:59'),
(143, 1, 4, 'logout', 'auth', 'User logged out: anal@gmail.com', '::1', NULL, NULL, '2026-03-10 14:30:33'),
(144, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 14:30:40'),
(145, 1, 5, 'create', 'employees', 'Created employee: sony bansode (EMP0001)', '::1', NULL, NULL, '2026-03-10 14:32:52'),
(146, 1, 5, 'create', 'employees', 'Created employee: satish shinde (EMP0005)', '::1', NULL, NULL, '2026-03-10 14:50:18'),
(147, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-10 14:52:47'),
(148, 1, 11, 'login', 'auth', 'User logged in: satish@gmail.com', '::1', NULL, NULL, '2026-03-10 15:02:54'),
(149, 1, 11, 'logout', 'auth', 'User logged out: satish@gmail.com', '::1', NULL, NULL, '2026-03-10 15:03:35'),
(150, 1, 10, 'login', 'auth', 'User logged in: sony@gmail.com', '::1', NULL, NULL, '2026-03-10 15:03:42'),
(151, 1, 10, 'logout', 'auth', 'User logged out: sony@gmail.com', '::1', NULL, NULL, '2026-03-10 15:04:09'),
(152, 1, 4, 'login', 'auth', 'User logged in: anal@gmail.com', '::1', NULL, NULL, '2026-03-10 15:04:15'),
(153, 1, 4, 'logout', 'auth', 'User logged out: anal@gmail.com', '::1', NULL, NULL, '2026-03-10 15:04:48'),
(154, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-10 15:08:53'),
(155, 2, 8, 'create', 'employees', 'Created employee: soham patil (EMP0002)', '::1', NULL, NULL, '2026-03-10 15:10:16'),
(156, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-10 15:11:02'),
(157, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-10 15:11:15'),
(158, 2, 9, 'create', 'employees', 'Created employee: rohan sharma (EMP0003)', '::1', NULL, NULL, '2026-03-10 15:12:05'),
(159, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-10 15:12:10'),
(160, 2, 13, 'login', 'auth', 'User logged in: rohan@gmail.com', '::1', NULL, NULL, '2026-03-10 15:12:22'),
(161, 2, 13, 'logout', 'auth', 'User logged out: rohan@gmail.com', '::1', NULL, NULL, '2026-03-10 15:12:42'),
(162, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-10 17:57:28'),
(163, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-10 18:31:02'),
(164, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-10 18:59:19'),
(165, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-10 18:59:35'),
(166, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-11 09:52:21'),
(167, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-11 09:52:53'),
(168, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-11 09:53:21'),
(169, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-11 10:37:47'),
(170, 2, 13, 'login', 'auth', 'User logged in: rohan@gmail.com', '::1', NULL, NULL, '2026-03-11 10:38:19'),
(171, 2, 13, 'logout', 'auth', 'User logged out: rohan@gmail.com', '::1', NULL, NULL, '2026-03-11 10:39:26'),
(172, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-11 10:39:42'),
(173, 2, 8, 'update', 'reimbursements', 'Reimbursement #3 approved', '::1', NULL, NULL, '2026-03-11 10:40:47'),
(174, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-11 11:10:25'),
(175, 2, 12, 'login', 'auth', 'User logged in: soham@gmail.com', '::1', NULL, NULL, '2026-03-11 11:10:31'),
(176, 2, 12, 'logout', 'auth', 'User logged out: soham@gmail.com', '::1', NULL, NULL, '2026-03-11 11:29:34'),
(177, 1, 7, 'login', 'auth', 'User logged in: rushi@gmail.com', '::1', NULL, NULL, '2026-03-11 11:35:42'),
(178, 1, 7, 'logout', 'auth', 'User logged out: rushi@gmail.com', '::1', NULL, NULL, '2026-03-11 11:36:14'),
(179, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-11 11:56:54'),
(180, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-11 16:31:10'),
(181, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-11 16:53:34'),
(182, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-11 16:54:29'),
(183, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-11 16:54:48'),
(184, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-11 16:55:37'),
(185, 1, 10, 'login', 'auth', 'User logged in: sony@gmail.com', '::1', NULL, NULL, '2026-03-11 16:55:50'),
(186, 1, 10, 'logout', 'auth', 'User logged out: sony@gmail.com', '::1', NULL, NULL, '2026-03-11 16:56:05'),
(187, 1, 10, 'login', 'auth', 'User logged in: sony@gmail.com', '::1', NULL, NULL, '2026-03-11 19:08:09'),
(188, 1, 10, 'logout', 'auth', 'User logged out: sony@gmail.com', '::1', NULL, NULL, '2026-03-11 19:08:14'),
(189, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-11 19:08:21'),
(190, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-11 19:09:08'),
(191, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-12 11:15:55'),
(192, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-12 11:17:17'),
(193, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-12 11:17:35'),
(194, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-12 11:22:25'),
(195, 1, 10, 'login', 'auth', 'User logged in: sony@gmail.com', '::1', NULL, NULL, '2026-03-12 11:22:56'),
(196, 1, 10, 'logout', 'auth', 'User logged out: sony@gmail.com', '::1', NULL, NULL, '2026-03-12 11:24:12'),
(197, 2, 13, 'login', 'auth', 'User logged in: rohan@gmail.com', '::1', NULL, NULL, '2026-03-12 11:26:48'),
(198, 2, 13, 'logout', 'auth', 'User logged out: rohan@gmail.com', '::1', NULL, NULL, '2026-03-12 11:27:37'),
(199, 1, 7, 'login', 'auth', 'User logged in: rushi@gmail.com', '::1', NULL, NULL, '2026-03-12 11:28:03'),
(200, 1, 7, 'logout', 'auth', 'User logged out: rushi@gmail.com', '::1', NULL, NULL, '2026-03-12 11:29:59'),
(201, 1, 6, 'login', 'auth', 'User logged in: ram@gmail.com', '::1', NULL, NULL, '2026-03-12 11:33:15'),
(202, 1, 6, 'logout', 'auth', 'User logged out: ram@gmail.com', '::1', NULL, NULL, '2026-03-12 11:36:21'),
(203, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-12 11:41:42'),
(204, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-12 11:42:23'),
(205, 1, 4, 'login', 'auth', 'User logged in: anal@gmail.com', '::1', NULL, NULL, '2026-03-12 11:42:40'),
(206, 1, 4, 'logout', 'auth', 'User logged out: anal@gmail.com', '::1', NULL, NULL, '2026-03-12 11:43:42'),
(207, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-12 11:44:01'),
(208, 1, 5, 'create', 'documents', 'Uploaded document for employee ID: 2', '::1', NULL, NULL, '2026-03-12 11:45:30'),
(209, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-12 11:48:29'),
(210, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-12 11:48:51'),
(211, 1, 2, 'create', 'payroll', 'Set salary structure for employee ID: 2. Basic: 50000, Gross: 4081000, Net: 4081000', '::1', NULL, NULL, '2026-03-12 11:49:25'),
(212, 1, 2, 'update', 'payroll', 'Payroll run #1 finalized', '::1', NULL, NULL, '2026-03-12 11:50:33'),
(213, 1, 2, 'update', 'loans', 'Loan #1 approved', '::1', NULL, NULL, '2026-03-12 11:50:50'),
(214, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-12 11:50:55'),
(215, 1, 4, 'login', 'auth', 'User logged in: anal@gmail.com', '::1', NULL, NULL, '2026-03-12 11:51:12'),
(216, 1, 4, 'logout', 'auth', 'User logged out: anal@gmail.com', '::1', NULL, NULL, '2026-03-12 11:59:50'),
(217, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:04:13'),
(218, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:11:52'),
(219, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:12:03'),
(220, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:12:52'),
(221, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:14:18'),
(222, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:18:38'),
(223, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:19:12'),
(224, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:19:19'),
(225, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:19:23'),
(226, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:19:51'),
(227, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:19:54'),
(228, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:35:44'),
(229, 2, 9, 'login', 'auth', 'User logged in: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:35:56'),
(230, 2, 9, 'logout', 'auth', 'User logged out: rutuja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:37:17'),
(231, 2, 13, 'login', 'auth', 'User logged in: rohan@gmail.com', '::1', NULL, NULL, '2026-03-13 11:37:42'),
(232, 2, 13, 'logout', 'auth', 'User logged out: rohan@gmail.com', '::1', NULL, NULL, '2026-03-13 11:38:17'),
(233, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-13 11:38:31'),
(234, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-13 11:38:48'),
(235, 2, 8, 'login', 'auth', 'User logged in: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:44:56'),
(236, 2, 8, 'logout', 'auth', 'User logged out: info@techsolutions.com', '::1', NULL, NULL, '2026-03-13 11:49:11'),
(237, 1, 2, 'login', 'auth', 'User logged in: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-13 11:49:37'),
(238, 1, 2, 'logout', 'auth', 'User logged out: contact@nextgenit.com', '::1', NULL, NULL, '2026-03-13 11:52:03'),
(239, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:52:23'),
(240, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 11:53:06'),
(241, 1, 4, 'login', 'auth', 'User logged in: anal@gmail.com', '::1', NULL, NULL, '2026-03-13 11:53:27'),
(242, 1, 4, 'logout', 'auth', 'User logged out: anal@gmail.com', '::1', NULL, NULL, '2026-03-13 11:54:35'),
(243, NULL, 1, 'login', 'auth', 'User logged in: admin@hrms.com', '::1', NULL, NULL, '2026-03-13 14:31:12'),
(244, NULL, 1, 'logout', 'auth', 'User logged out: admin@hrms.com', '::1', NULL, NULL, '2026-03-13 14:31:21'),
(245, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 14:32:14'),
(246, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 14:43:54'),
(247, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 14:43:57'),
(248, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 14:45:36'),
(249, 1, 5, 'login', 'auth', 'User logged in: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 15:27:59'),
(250, 1, 5, 'logout', 'auth', 'User logged out: pooja@gmail.com', '::1', NULL, NULL, '2026-03-13 15:28:10');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `zip_code` varchar(20) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `company_size` varchar(50) DEFAULT NULL,
  `subscription_plan` enum('free','basic','professional','enterprise') DEFAULT 'free',
  `subscription_status` enum('active','expired','cancelled') DEFAULT 'active',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `slug`, `email`, `phone`, `address`, `city`, `state`, `country`, `zip_code`, `logo`, `website`, `industry`, `company_size`, `subscription_plan`, `subscription_status`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'NextGen IT Solutions', 'nextgen-it-solutions', 'contact@nextgenit.com', '9876543210', '120 Tech Park, Andheri East', 'Mumbai', 'Maharashtra', 'India', '431712', '', 'http://www.nextgenit.com', 'information technology', '201-500', 'free', 'active', 1, '2026-03-09 18:12:53', '2026-03-09 18:12:53'),
(2, 'Tech Solutions Pvt Ltd', 'tech-solutions-pvt-ltd', 'info@techsolutions.com', '9876543210', '123, Innovation Park, MG Road', 'Bengaluru', 'Karnataka', 'India', '560001', 'file_69afb4762d84b1.31452989.jpg', 'www.techsolutions.com', 'digital marketing', '11-50', 'free', 'active', 1, '2026-03-10 11:34:38', '2026-03-10 11:34:38');

-- --------------------------------------------------------

--
-- Table structure for table `company_settings`
--

CREATE TABLE `company_settings` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `parent_department_id` int(11) DEFAULT NULL,
  `department_head_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `company_id`, `name`, `code`, `description`, `parent_department_id`, `department_head_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Engineering', NULL, 'Software Engineering Team', NULL, NULL, 1, '2026-03-09 18:34:03', '2026-03-09 18:34:03'),
(2, 1, 'Information Technology', NULL, 'Handles all technical systems, servers, and IT support.', NULL, NULL, 1, '2026-03-09 18:55:20', '2026-03-09 18:55:20'),
(3, 2, 'Human Resources', 'HR001', 'Responsible for recruitment, employee relations, payroll, and HR policy management.', NULL, NULL, 1, '2026-03-10 11:41:45', '2026-03-10 11:41:45'),
(4, 1, 'Digital Marketing', 'DM001', 'Handles all digital marketing activities including SEO, SEM, social media campaigns, content marketing, and online brand promotion.', NULL, NULL, 1, '2026-03-10 14:15:49', '2026-03-10 14:15:49');

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`id`, `company_id`, `name`, `department_id`, `level`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Software Engineer', 2, 1, 'Responsible for developing and maintaining software applications.\r\nReports to the Team Lead.', 1, '2026-03-10 10:28:03', '2026-03-10 10:28:03'),
(2, 1, 'Senior QA Engineer', 2, 2, 'Responsible for testing software products, reporting bugs, and ensuring quality standards.', 1, '2026-03-10 10:29:52', '2026-03-10 10:29:52'),
(3, 1, 'Digital Marketing Executive', 4, 3, 'Responsible for executing digital marketing campaigns, managing social media, and analyzing online performance metrics.', 1, '2026-03-10 14:16:23', '2026-03-10 14:16:23');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employee_code` varchar(20) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `marital_status` varchar(20) DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `nationality` varchar(50) DEFAULT 'Indian',
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `zip_code` varchar(20) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `designation_id` int(11) DEFAULT NULL,
  `shift_id` int(11) DEFAULT NULL,
  `reporting_manager_id` int(11) DEFAULT NULL,
  `date_of_joining` date NOT NULL,
  `employment_type` enum('full_time','part_time','contract','intern') DEFAULT 'full_time',
  `employment_status` enum('active','on_notice','terminated','absconding','retired') DEFAULT 'active',
  `probation_end_date` date DEFAULT NULL,
  `confirmation_date` date DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `aadhar_number` varchar(20) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account_number` varchar(50) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(20) DEFAULT NULL,
  `emergency_contact_relation` varchar(50) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `company_id`, `user_id`, `employee_code`, `first_name`, `last_name`, `email`, `phone`, `gender`, `date_of_birth`, `marital_status`, `blood_group`, `nationality`, `address`, `city`, `state`, `country`, `zip_code`, `department_id`, `designation_id`, `shift_id`, `reporting_manager_id`, `date_of_joining`, `employment_type`, `employment_status`, `probation_end_date`, `confirmation_date`, `pan_number`, `aadhar_number`, `bank_name`, `bank_account_number`, `ifsc_code`, `emergency_contact_name`, `emergency_contact_phone`, `emergency_contact_relation`, `profile_image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'EMP0001', 'John', 'Doe', 'john.doe@nextgenit.com', '9876543210', 'male', NULL, '', '', 'Indian', '', '', '', 'India', '', 1, NULL, NULL, NULL, '2026-01-15', 'full_time', 'on_notice', NULL, NULL, '', '', '', '', '', '', '', '', '', 1, '2026-03-09 18:39:01', '2026-03-10 14:24:51'),
(2, 1, 4, 'EMP0002', 'anal', 'gore', 'anal@gmail.com', '9876543210', 'male', '1999-11-11', 'Single', 'A+', 'Indian', 'Raj corner nanded', 'Nanded', 'Maharashtra', 'India', '431712', 2, NULL, NULL, NULL, '2026-03-01', 'full_time', 'active', '2026-03-31', NULL, 'ADFPS4587K', '4587 9632 1458', 'HDFC Bank', '50200012345678', 'SBIN0000454', 'sahil', '7767565654', 'brother', 'file_69aecbc6552139.50608639.png', 1, '2026-03-09 19:01:50', '2026-03-09 19:01:50'),
(3, 1, 5, 'EMP0003', 'pooja', 'patil', 'pooja@gmail.com', '8876787656', 'female', '1999-12-12', 'Single', 'A-', 'Indian', 'pune', 'pune', 'Maharashtra', 'India', '456765', 2, NULL, NULL, NULL, '2026-02-01', 'full_time', 'active', '2026-02-01', NULL, 'aassd3455', '5654565434554', 'ICICI Bank', '50200034789125', 'scs334', 'rupali', '887678767876', 'sister', 'file_69aef11846ad76.40069861.jpg', 1, '2026-03-09 21:41:04', '2026-03-09 21:41:04'),
(4, 1, 2, 'EMP-ADMIN', 'Company', 'Admin', 'contact@nextgenit.com', NULL, NULL, NULL, NULL, NULL, 'Indian', NULL, NULL, NULL, 'India', NULL, NULL, NULL, NULL, NULL, '2024-01-01', 'full_time', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-09 22:30:31', '2026-03-09 22:30:31'),
(8, 1, 6, 'EMP-DM001', 'ram', 'gore', 'ram@gmail.com', '8746738949', NULL, NULL, NULL, NULL, 'Indian', NULL, NULL, NULL, 'India', NULL, NULL, NULL, NULL, NULL, '2026-03-10', 'full_time', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-10 11:06:41', '2026-03-10 11:06:41'),
(9, 1, 7, 'EMP-FA001', 'rushi', 'joshi', 'rushi@gmail.com', '8765463542', NULL, NULL, NULL, NULL, 'Indian', NULL, NULL, NULL, 'India', NULL, NULL, NULL, NULL, NULL, '2026-03-10', 'full_time', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-10 11:06:41', '2026-03-10 11:06:41'),
(10, 2, 9, 'EMP0001', 'rutuja', 'jadhav', 'rutuja@gmail.com', '8788654323', 'female', '2000-01-01', 'Single', 'B-', 'Indian', 'karve nager pune', 'pune', 'Maharashtra', 'India', '432343', 3, NULL, NULL, NULL, '2026-03-10', 'full_time', 'active', NULL, NULL, '', '', '', '', '', '', '', '', 'file_69afb670812379.54476739.jpg', 1, '2026-03-10 11:43:04', '2026-03-10 11:43:04'),
(12, 1, 10, 'EMP0004', 'sony', 'bansode', 'sony@gmail.com', '8765463542', NULL, NULL, NULL, NULL, 'Indian', NULL, NULL, NULL, 'India', NULL, NULL, NULL, NULL, NULL, '2026-03-10', 'full_time', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-10 14:46:57', '2026-03-10 14:46:57'),
(13, 1, 11, 'EMP0005', 'satish', 'shinde', 'satish@gmail.com', '7845654565', 'male', '1999-11-12', 'Single', 'AB-', 'Indian', 'raj conrner pune', 'pune', 'Maharashtra', 'India', '432123', 4, NULL, NULL, NULL, '2026-03-10', 'full_time', 'active', NULL, NULL, '', '', '', '', '', '', '', '', 'file_69afe2529f2aa2.78259634.png', 1, '2026-03-10 14:50:18', '2026-03-10 14:57:15'),
(14, 2, 12, 'EMP0002', 'soham', 'patil', 'soham@gmail.com', '8765463542', 'male', '2000-02-01', '', '', 'Indian', '', '', '', 'India', '', 3, NULL, NULL, NULL, '2026-03-10', 'full_time', 'active', NULL, NULL, '', '', '', '', '', '', '', '', '', 1, '2026-03-10 15:10:15', '2026-03-10 15:10:16'),
(15, 2, 13, 'EMP0003', 'rohan', 'sharma', 'rohan@gmail.com', '', NULL, NULL, '', '', 'Indian', '', '', '', 'India', '', 3, NULL, NULL, NULL, '2026-03-10', 'full_time', 'active', NULL, NULL, '', '', '', '', '', '', '', '', '', 1, '2026-03-10 15:12:05', '2026-03-10 15:12:05'),
(16, 2, 8, 'EMP0004', 'Company', 'Admin', 'info@techsolutions.com', NULL, NULL, NULL, NULL, NULL, 'Indian', NULL, NULL, NULL, 'India', NULL, NULL, NULL, NULL, NULL, '2026-03-11', 'full_time', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-03-11 11:03:11', '2026-03-11 11:03:11');

-- --------------------------------------------------------

--
-- Table structure for table `employee_documents`
--

CREATE TABLE `employee_documents` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `document_type` varchar(50) NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int(11) DEFAULT 0,
  `uploaded_by` int(11) DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verification_status` enum('pending','verified','rejected') DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_documents`
--

INSERT INTO `employee_documents` (`id`, `company_id`, `employee_id`, `document_type`, `document_name`, `file_path`, `file_size`, `uploaded_by`, `verified_by`, `verification_status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'id_proof', 'Aadhar card', 'file_69b25a02e9d317.14820223.png', 68747, 5, NULL, 'pending', NULL, '2026-03-12 11:45:30', '2026-03-12 11:45:30');

-- --------------------------------------------------------

--
-- Table structure for table `employee_kpis`
--

CREATE TABLE `employee_kpis` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `kpi_id` int(11) NOT NULL,
  `review_period_id` int(11) DEFAULT NULL,
  `target_value` decimal(10,2) DEFAULT 0.00,
  `actual_value` decimal(10,2) DEFAULT 0.00,
  `score` decimal(5,2) DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_kpis`
--

INSERT INTO `employee_kpis` (`id`, `company_id`, `employee_id`, `kpi_id`, `review_period_id`, `target_value`, `actual_value`, `score`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 2, 1, 10.00, 0.00, 0.00, NULL, '2026-03-10 14:09:22', '2026-03-10 14:09:22');

-- --------------------------------------------------------

--
-- Table structure for table `employee_loans`
--

CREATE TABLE `employee_loans` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `loan_type` enum('personal','salary_advance','emergency','housing','education','vehicle','other') NOT NULL DEFAULT 'personal',
  `loan_amount` decimal(12,2) NOT NULL,
  `interest_rate` decimal(5,2) DEFAULT 0.00,
  `tenure_months` int(11) NOT NULL DEFAULT 12,
  `monthly_emi` decimal(12,2) DEFAULT 0.00,
  `total_repayable` decimal(12,2) DEFAULT 0.00,
  `amount_paid` decimal(12,2) DEFAULT 0.00,
  `balance_amount` decimal(12,2) DEFAULT 0.00,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('pending','approved','active','completed','rejected','cancelled') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_loans`
--

INSERT INTO `employee_loans` (`id`, `company_id`, `employee_id`, `loan_type`, `loan_amount`, `interest_rate`, `tenure_months`, `monthly_emi`, `total_repayable`, `amount_paid`, `balance_amount`, `start_date`, `end_date`, `status`, `approved_by`, `approved_at`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'personal', 50000.00, 12.00, 12, 4442.44, 53309.27, 0.00, 53309.27, '2026-01-10', '2027-01-10', 'approved', 2, '2026-03-12 11:50:50', 'Loan sanctioned for personal expenses', '2026-03-10 12:46:15', '2026-03-12 11:50:50');

-- --------------------------------------------------------

--
-- Table structure for table `employee_salary`
--

CREATE TABLE `employee_salary` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `basic_salary` decimal(12,2) NOT NULL,
  `gross_salary` decimal(12,2) NOT NULL,
  `net_salary` decimal(12,2) NOT NULL,
  `ctc` decimal(12,2) DEFAULT 0.00,
  `effective_from` date NOT NULL,
  `is_current` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_salary`
--

INSERT INTO `employee_salary` (`id`, `company_id`, `employee_id`, `basic_salary`, `gross_salary`, `net_salary`, `ctc`, `effective_from`, `is_current`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 50000.00, 4070000.00, 4070000.00, 4070000.00, '2026-03-10', 0, '2026-03-10 11:52:27', '2026-03-12 11:49:25'),
(2, 1, 3, 50000.00, 4070000.00, 4070000.00, 4070000.00, '2026-03-10', 1, '2026-03-10 11:52:59', '2026-03-10 11:52:59'),
(3, 1, 2, 50000.00, 4081000.00, 4081000.00, 4081000.00, '2026-03-10', 1, '2026-03-12 11:49:25', '2026-03-12 11:49:25');

-- --------------------------------------------------------

--
-- Table structure for table `employee_salary_components`
--

CREATE TABLE `employee_salary_components` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_salary_id` int(11) NOT NULL,
  `component_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_salary_components`
--

INSERT INTO `employee_salary_components` (`id`, `company_id`, `employee_salary_id`, `component_id`, `amount`, `created_at`) VALUES
(1, 1, 1, 1, 4020000.00, '2026-03-10 11:52:27'),
(2, 1, 2, 1, 4020000.00, '2026-03-10 11:52:59'),
(3, 1, 3, 1, 4020000.00, '2026-03-12 11:49:25'),
(4, 1, 3, 2, 1000.00, '2026-03-12 11:49:25'),
(5, 1, 3, 3, 10000.00, '2026-03-12 11:49:25');

-- --------------------------------------------------------

--
-- Table structure for table `employee_shifts`
--

CREATE TABLE `employee_shifts` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `effective_from` date NOT NULL,
  `effective_to` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exit_clearances`
--

CREATE TABLE `exit_clearances` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `exit_request_id` int(11) NOT NULL,
  `department` varchar(100) NOT NULL,
  `cleared_by` int(11) DEFAULT NULL,
  `status` enum('pending','cleared','issues_found') DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `cleared_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exit_clearances`
--

INSERT INTO `exit_clearances` (`id`, `company_id`, `exit_request_id`, `department`, `cleared_by`, `status`, `remarks`, `cleared_at`, `created_at`) VALUES
(1, 1, 1, 'HR', NULL, 'pending', NULL, NULL, '2026-03-10 14:24:51'),
(2, 1, 1, 'IT', NULL, 'pending', NULL, NULL, '2026-03-10 14:24:51'),
(3, 1, 1, 'Finance', NULL, 'pending', NULL, NULL, '2026-03-10 14:24:51'),
(4, 1, 1, 'Admin', NULL, 'pending', NULL, NULL, '2026-03-10 14:24:51');

-- --------------------------------------------------------

--
-- Table structure for table `exit_interviews`
--

CREATE TABLE `exit_interviews` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `exit_request_id` int(11) NOT NULL,
  `conducted_by` int(11) DEFAULT NULL,
  `interview_date` date DEFAULT NULL,
  `exit_reason` text DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `would_rejoin` tinyint(1) DEFAULT 0,
  `overall_experience` decimal(3,1) DEFAULT 0.0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exit_requests`
--

CREATE TABLE `exit_requests` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `exit_type` enum('resignation','termination','retirement','absconding') NOT NULL DEFAULT 'resignation',
  `resignation_date` date NOT NULL,
  `last_working_date` date DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `notice_period_days` int(11) DEFAULT 30,
  `status` enum('pending','approved','in_progress','completed','withdrawn') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exit_requests`
--

INSERT INTO `exit_requests` (`id`, `company_id`, `employee_id`, `exit_type`, `resignation_date`, `last_working_date`, `reason`, `notice_period_days`, `status`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'resignation', '2026-03-10', '2026-04-09', '', 30, 'pending', NULL, NULL, '2026-03-10 14:24:51', '2026-03-10 14:24:51');

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `holiday_date` date NOT NULL,
  `type` enum('public','company','optional') DEFAULT 'public',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `holidays`
--

INSERT INTO `holidays` (`id`, `company_id`, `name`, `holiday_date`, `type`, `is_active`, `created_at`) VALUES
(1, 1, 'Republic Day', '2026-01-26', 'public', 1, '2026-03-09 18:40:00'),
(2, 1, 'Independence Day', '2026-08-15', 'public', 1, '2026-03-10 11:49:07'),
(3, 1, 'Diwali', '2026-11-04', 'public', 1, '2026-03-10 11:49:30'),
(4, 1, 'Christmas', '2026-12-25', 'public', 1, '2026-03-10 14:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `hr_policies`
--

CREATE TABLE `hr_policies` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` enum('general','attendance','leave','payroll','conduct','safety','benefits','other') DEFAULT 'general',
  `description` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `version` varchar(20) DEFAULT '1.0',
  `effective_date` date NOT NULL,
  `is_mandatory` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hr_policies`
--

INSERT INTO `hr_policies` (`id`, `company_id`, `title`, `category`, `description`, `content`, `version`, `effective_date`, `is_mandatory`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 2, 'Employee Code of Conduct', 'general', 'Guidelines for professional behavior and workplace ethics.', '1. All employees must maintain professional conduct at all times.  \r\n2. Harassment, discrimination, or bullying of any kind is strictly prohibited.  \r\n3. Confidential information must not be shared outside the company.  \r\n4. Employees should adhere to company dress code and attendance policies.  \r\n5. Violations of this policy may lead to disciplinary action.', '1.0', '2026-03-13', 1, 1, 8, '2026-03-13 11:35:04', '2026-03-13 11:35:04'),
(2, 1, 'Work From Home Policy', 'general', 'Guidelines for remote working and WFH requests.', '1. Employees must submit WFH requests at least 24 hours in advance.  \r\n2. Attendance will be tracked via the HRMS system.  \r\n3. Employees are expected to maintain availability during working hours.  \r\n4. Confidentiality and data security must be strictly followed.  \r\n5. Non-compliance may result in revocation of WFH privileges.', '1.0', '2026-03-13', 1, 1, 2, '2026-03-13 11:51:44', '2026-03-13 11:51:44');

-- --------------------------------------------------------

--
-- Table structure for table `hr_policy_acknowledgements`
--

CREATE TABLE `hr_policy_acknowledgements` (
  `id` int(11) NOT NULL,
  `policy_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `acknowledged_at` datetime DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hr_policy_acknowledgements`
--

INSERT INTO `hr_policy_acknowledgements` (`id`, `policy_id`, `employee_id`, `company_id`, `acknowledged_at`, `ip_address`) VALUES
(1, 1, 10, 2, '2026-03-13 11:37:00', '::1'),
(2, 1, 15, 2, '2026-03-13 11:37:57', '::1'),
(3, 1, 16, 2, '2026-03-13 11:48:58', '::1'),
(4, 2, 4, 1, '2026-03-13 11:51:57', '::1'),
(5, 2, 3, 1, '2026-03-13 11:52:47', '::1'),
(6, 2, 2, 1, '2026-03-13 11:53:56', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `kpi_master`
--

CREATE TABLE `kpi_master` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `target_value` decimal(10,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kpi_master`
--

INSERT INTO `kpi_master` (`id`, `company_id`, `name`, `description`, `department_id`, `unit`, `target_value`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Code Quality', 'Code review score', NULL, '%', 90.00, 1, '2026-03-09 18:39:53', '2026-03-09 18:39:53'),
(2, 1, 'Monthly Sales Target', 'Number of units sold per month by the employee', NULL, 'Units', 100.00, 1, '2026-03-10 14:09:10', '2026-03-10 14:09:10');

-- --------------------------------------------------------

--
-- Table structure for table `leave_balances`
--

CREATE TABLE `leave_balances` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `leave_type_id` int(11) NOT NULL,
  `year` year(4) NOT NULL,
  `total_days` decimal(5,1) DEFAULT 0.0,
  `used_days` decimal(5,1) DEFAULT 0.0,
  `balance_days` decimal(5,1) DEFAULT 0.0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `carried_forward` decimal(5,1) DEFAULT 0.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_balances`
--

INSERT INTO `leave_balances` (`id`, `company_id`, `employee_id`, `leave_type_id`, `year`, `total_days`, `used_days`, `balance_days`, `created_at`, `updated_at`, `carried_forward`) VALUES
(1, 1, 1, 1, '2026', 12.0, 2.0, 10.0, '2026-03-09 18:45:18', '2026-03-09 18:46:16', 0.0),
(2, 1, 3, 1, '2026', 12.0, 1.0, 11.0, '2026-03-10 10:57:41', '2026-03-10 10:59:57', 0.0),
(3, 1, 4, 1, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:00:11', '2026-03-10 11:00:11', 0.0),
(4, 1, 8, 1, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:11:34', '2026-03-10 11:11:34', 0.0),
(5, 1, 9, 1, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:12:49', '2026-03-10 11:12:49', 0.0),
(6, 1, 1, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(7, 1, 1, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(8, 1, 1, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(9, 1, 2, 1, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(10, 1, 2, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(11, 1, 2, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(12, 1, 2, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(13, 1, 3, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(14, 1, 3, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(15, 1, 3, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(16, 1, 4, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(17, 1, 4, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(18, 1, 4, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(19, 1, 8, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(20, 1, 8, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(21, 1, 8, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(22, 1, 9, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(23, 1, 9, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(24, 1, 9, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 11:51:25', '2026-03-10 11:51:25', 0.0),
(25, 1, 13, 1, '2026', 12.0, 0.0, 12.0, '2026-03-10 15:03:06', '2026-03-10 15:03:06', 0.0),
(26, 1, 13, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 15:03:06', '2026-03-10 15:03:06', 0.0),
(27, 1, 13, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 15:03:06', '2026-03-10 15:03:06', 0.0),
(28, 1, 13, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 15:03:06', '2026-03-10 15:03:06', 0.0),
(29, 1, 13, 5, '2026', 12.0, 0.0, 12.0, '2026-03-10 15:03:06', '2026-03-10 15:03:06', 0.0),
(30, 1, 12, 1, '2026', 12.0, 0.0, 12.0, '2026-03-10 15:03:51', '2026-03-10 15:03:51', 0.0),
(31, 1, 12, 2, '2026', 12.0, 0.0, 12.0, '2026-03-10 15:03:51', '2026-03-10 15:03:51', 0.0),
(32, 1, 12, 3, '2026', 15.0, 0.0, 15.0, '2026-03-10 15:03:51', '2026-03-10 15:03:51', 0.0),
(33, 1, 12, 4, '2026', 5.0, 0.0, 5.0, '2026-03-10 15:03:51', '2026-03-10 15:03:51', 0.0),
(34, 1, 12, 5, '2026', 12.0, 0.0, 12.0, '2026-03-10 15:03:51', '2026-03-10 15:03:51', 0.0);

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `leave_type_id` int(11) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `total_days` decimal(4,1) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `admin_remarks` text DEFAULT NULL,
  `applied_on` datetime DEFAULT current_timestamp(),
  `approved_on` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `company_id`, `employee_id`, `leave_type_id`, `from_date`, `to_date`, `total_days`, `reason`, `status`, `approved_by`, `admin_remarks`, `applied_on`, `approved_on`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-03-20', '2026-03-21', 2.0, 'Personal work', 'approved', 2, 'Approved', '2026-03-09 18:45:50', NULL, '2026-03-09 18:45:50', '2026-03-09 18:46:16'),
(2, 1, 3, 1, '2026-03-11', '2026-03-11', 1.0, 'Need to attend a family event.', 'approved', 2, '', '2026-03-10 10:58:26', NULL, '2026-03-10 10:58:26', '2026-03-10 10:59:57');

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `days_per_year` int(11) NOT NULL DEFAULT 12,
  `carry_forward` tinyint(1) DEFAULT 0,
  `max_carry_days` int(11) DEFAULT 0,
  `is_paid` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `company_id`, `name`, `code`, `days_per_year`, `carry_forward`, `max_carry_days`, `is_paid`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Casual Leave', 'CASUA', 12, 0, 0, 1, 1, '2026-03-09 18:34:29', '2026-03-09 18:34:29'),
(2, 1, 'Sick Leave', 'SICKL', 12, 1, 5, 1, 1, '2026-03-10 11:50:37', '2026-03-10 11:50:37'),
(3, 1, 'Paid Leave', 'PAIDL', 15, 1, 5, 1, 1, '2026-03-10 11:50:58', '2026-03-10 11:50:58'),
(4, 1, 'Optional Leave', 'OPTIO', 5, 0, 0, 1, 1, '2026-03-10 11:51:16', '2026-03-10 11:51:16'),
(5, 1, 'Maternity Leave', 'MATER', 12, 1, 0, 1, 1, '2026-03-10 14:20:39', '2026-03-10 14:20:39');

-- --------------------------------------------------------

--
-- Table structure for table `loan_repayments`
--

CREATE TABLE `loan_repayments` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` enum('salary_deduction','manual','bank_transfer') DEFAULT 'salary_deduction',
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `type` enum('info','success','warning','danger') DEFAULT 'info',
  `module` varchar(50) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `company_id`, `user_id`, `title`, `message`, `type`, `module`, `reference_id`, `is_read`, `created_at`) VALUES
(1, 1, 3, 'Leave Approved', 'Your leave request has been approved.', 'success', 'leave', 1, 0, '2026-03-09 18:46:16'),
(2, 1, 5, 'New Task Assigned', 'Task: fill the xl sheet or employee', 'info', 'tasks', 2, 1, '2026-03-09 22:09:23'),
(3, 1, 5, 'New Employee', 'New employee ram gore (EMP0001) has been added.', 'info', 'employees', 0, 1, '2026-03-10 10:32:38'),
(4, 1, 2, 'New Employee', 'New employee rushi joshi (EMP0001) has been added.', 'info', 'employees', 0, 1, '2026-03-10 10:40:12'),
(5, 1, 2, 'New Employee', 'New employee rushi joshi (EMP0001) has been added.', 'info', 'employees', 0, 1, '2026-03-10 10:42:19'),
(6, 1, 2, 'Leave Request', 'pooja patil has applied for leave.', 'info', 'leave', NULL, 1, '2026-03-10 10:58:26'),
(7, 1, 5, 'Leave Approved', 'Your leave request has been approved.', 'success', 'leave', 2, 1, '2026-03-10 10:59:57'),
(8, 1, 5, 'Leave Approved', 'Your leave request has been approved.', 'success', 'leave', NULL, 1, '2026-03-10 10:59:57'),
(9, 2, 9, 'New Employee', 'New employee rutuja jadhav (EMP0001) has been added.', 'info', 'employees', 10, 1, '2026-03-10 11:43:04'),
(10, 1, 7, 'Payroll Processed', 'Payroll for 3/2026 processed for 2 employees.', 'success', 'payroll', 1, 1, '2026-03-10 11:54:24'),
(11, 1, 4, 'New Task Assigned', 'Task: Prepare Monthly Sales Report', 'info', 'tasks', 3, 1, '2026-03-10 14:12:26'),
(12, 1, 2, 'New Employee', 'New employee sony bansode (EMP0001) has been added.', 'info', 'employees', 0, 1, '2026-03-10 14:32:52'),
(13, 1, 2, 'New Employee', 'New employee satish shinde (EMP0005) has been added.', 'info', 'employees', 13, 1, '2026-03-10 14:50:18'),
(14, 2, 9, 'New Employee', 'New employee soham patil (EMP0002) has been added.', 'info', 'employees', 14, 1, '2026-03-10 15:10:16'),
(15, 2, 12, 'New Employee', 'New employee soham patil (EMP0002) has been added.', 'info', 'employees', 14, 0, '2026-03-10 15:10:16'),
(16, 2, 8, 'New Employee', 'New employee rohan sharma (EMP0003) has been added.', 'info', 'employees', 15, 1, '2026-03-10 15:12:05'),
(17, 2, 12, 'New Employee', 'New employee rohan sharma (EMP0003) has been added.', 'info', 'employees', 15, 0, '2026-03-10 15:12:05'),
(18, 1, 4, 'Loan Approved', 'Your loan application has been approved.', 'success', 'loans', 1, 1, '2026-03-12 11:50:50');

-- --------------------------------------------------------

--
-- Table structure for table `onboarding_tasks`
--

CREATE TABLE `onboarding_tasks` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `template_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('documentation','training','it_setup','policy','introduction','other','general','hr','it','admin') DEFAULT 'other',
  `assigned_to` int(11) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed') DEFAULT 'pending',
  `completed_at` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `due_days` int(11) DEFAULT 7,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `onboarding_templates`
--

CREATE TABLE `onboarding_templates` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `items` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `onboarding_templates`
--

INSERT INTO `onboarding_templates` (`id`, `company_id`, `department_id`, `name`, `description`, `items`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'New Hire Checklist', 'Standard onboarding process', NULL, 1, '2026-03-09 18:39:57', '2026-03-09 18:39:57'),
(2, 1, 2, 'Monthly Performance Review', 'Template for evaluating employee performance on a monthly basis, including KPIs, strengths, areas of improvement, and overall rating.', NULL, 1, '2026-03-10 14:13:41', '2026-03-10 14:13:41');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_component_details`
--

CREATE TABLE `payroll_component_details` (
  `id` int(11) NOT NULL,
  `payroll_detail_id` int(11) NOT NULL,
  `component_id` int(11) DEFAULT NULL,
  `component_name` varchar(100) NOT NULL,
  `component_type` enum('earning','deduction') NOT NULL,
  `amount` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_component_details`
--

INSERT INTO `payroll_component_details` (`id`, `payroll_detail_id`, `component_id`, `component_name`, `component_type`, `amount`) VALUES
(1, 1, 1, 'HRA', 'earning', 4020000.00),
(2, 2, 1, 'HRA', 'earning', 4020000.00);

-- --------------------------------------------------------

--
-- Table structure for table `payroll_details`
--

CREATE TABLE `payroll_details` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `payroll_run_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `basic_salary` decimal(12,2) DEFAULT 0.00,
  `gross_salary` decimal(12,2) DEFAULT 0.00,
  `total_deductions` decimal(12,2) DEFAULT 0.00,
  `net_salary` decimal(12,2) DEFAULT 0.00,
  `working_days` int(11) DEFAULT 0,
  `present_days` decimal(5,1) DEFAULT 0.0,
  `leave_days` decimal(5,1) DEFAULT 0.0,
  `overtime_hours` decimal(6,2) DEFAULT 0.00,
  `overtime_amount` decimal(12,2) DEFAULT 0.00,
  `pf_employee` decimal(12,2) DEFAULT 0.00,
  `pf_employer` decimal(12,2) DEFAULT 0.00,
  `esi_employee` decimal(12,2) DEFAULT 0.00,
  `esi_employer` decimal(12,2) DEFAULT 0.00,
  `professional_tax` decimal(12,2) DEFAULT 0.00,
  `tds` decimal(12,2) DEFAULT 0.00,
  `other_deductions` decimal(12,2) DEFAULT 0.00,
  `other_earnings` decimal(12,2) DEFAULT 0.00,
  `status` enum('processed','on_hold','cancelled') DEFAULT 'processed',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_details`
--

INSERT INTO `payroll_details` (`id`, `company_id`, `payroll_run_id`, `employee_id`, `basic_salary`, `gross_salary`, `total_deductions`, `net_salary`, `working_days`, `present_days`, `leave_days`, `overtime_hours`, `overtime_amount`, `pf_employee`, `pf_employer`, `esi_employee`, `esi_employer`, `professional_tax`, `tds`, `other_deductions`, `other_earnings`, `status`, `created_at`) VALUES
(1, 1, 1, 2, 50000.00, 4070000.00, 0.00, 4070000.00, 26, 26.0, 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 'processed', '2026-03-10 11:54:24'),
(2, 1, 1, 3, 50000.00, 4070000.00, 0.00, 4070000.00, 26, 26.0, 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 'processed', '2026-03-10 11:54:24');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_runs`
--

CREATE TABLE `payroll_runs` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `payroll_month` tinyint(4) NOT NULL,
  `payroll_year` smallint(6) NOT NULL,
  `status` enum('draft','processing','completed','cancelled','finalized') DEFAULT 'draft',
  `total_employees` int(11) DEFAULT 0,
  `total_basic` decimal(14,2) DEFAULT 0.00,
  `total_gross` decimal(14,2) DEFAULT 0.00,
  `total_deductions` decimal(14,2) DEFAULT 0.00,
  `total_net` decimal(14,2) DEFAULT 0.00,
  `processed_by` int(11) DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_runs`
--

INSERT INTO `payroll_runs` (`id`, `company_id`, `payroll_month`, `payroll_year`, `status`, `total_employees`, `total_basic`, `total_gross`, `total_deductions`, `total_net`, `processed_by`, `processed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 2026, 'finalized', 2, 100000.00, 8140000.00, 0.00, 8140000.00, 2, NULL, '2026-03-10 11:54:24', '2026-03-12 11:50:33');

-- --------------------------------------------------------

--
-- Table structure for table `payslips`
--

CREATE TABLE `payslips` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `payroll_detail_id` int(11) NOT NULL,
  `payroll_run_id` int(11) DEFAULT NULL,
  `employee_id` int(11) NOT NULL,
  `slip_number` varchar(50) NOT NULL,
  `month` tinyint(4) NOT NULL,
  `year` smallint(6) NOT NULL,
  `generated_at` datetime DEFAULT current_timestamp(),
  `downloaded_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payslips`
--

INSERT INTO `payslips` (`id`, `company_id`, `payroll_detail_id`, `payroll_run_id`, `employee_id`, `slip_number`, `month`, `year`, `generated_at`, `downloaded_at`, `created_at`) VALUES
(1, 1, 1, 1, 2, 'PS-202603-2', 3, 2026, '2026-03-12 11:50:33', NULL, '2026-03-12 11:50:33'),
(2, 1, 2, 1, 3, 'PS-202603-3', 3, 2026, '2026-03-12 11:50:33', NULL, '2026-03-12 11:50:33');

-- --------------------------------------------------------

--
-- Table structure for table `performance_goals`
--

CREATE TABLE `performance_goals` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `review_period_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('individual','team','department','company') DEFAULT 'individual',
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `weightage` decimal(5,2) DEFAULT 0.00,
  `target_value` varchar(255) DEFAULT '0',
  `achieved_value` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','draft','active','in_progress','completed','cancelled') DEFAULT 'pending',
  `progress` int(11) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `achievement_value` varchar(255) DEFAULT NULL,
  `self_score` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `performance_goals`
--

INSERT INTO `performance_goals` (`id`, `company_id`, `employee_id`, `review_period_id`, `title`, `description`, `category`, `start_date`, `due_date`, `weightage`, `target_value`, `achieved_value`, `status`, `progress`, `created_by`, `created_at`, `updated_at`, `achievement_value`, `self_score`) VALUES
(1, 1, 1, NULL, 'Learn React', 'Complete React course', 'individual', NULL, '2026-06-30', 30.00, '100', 0.00, 'pending', 0, NULL, '2026-03-09 18:39:55', '2026-03-09 18:39:55', NULL, 0.00),
(2, 1, 2, 1, 'Increase Sales Conversion', 'Improve client follow-ups and close more deals', 'individual', NULL, '2026-03-12', 20.00, '10', 0.00, 'pending', 0, NULL, '2026-03-10 14:08:07', '2026-03-10 14:08:07', NULL, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `performance_reviews`
--

CREATE TABLE `performance_reviews` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `review_period_id` int(11) DEFAULT NULL,
  `reviewer_id` int(11) DEFAULT NULL,
  `review_type` enum('self','manager','peer','360') DEFAULT 'manager',
  `overall_rating` decimal(3,1) DEFAULT 0.0,
  `strengths` text DEFAULT NULL,
  `improvements` text DEFAULT NULL,
  `reviewer_comments` text DEFAULT NULL,
  `promotion_recommended` tinyint(1) DEFAULT 0,
  `increment_recommended` tinyint(1) DEFAULT 0,
  `increment_percentage` decimal(5,2) DEFAULT 0.00,
  `status` enum('draft','submitted','acknowledged','completed') DEFAULT 'draft',
  `submitted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `performance_reviews`
--

INSERT INTO `performance_reviews` (`id`, `company_id`, `employee_id`, `review_period_id`, `reviewer_id`, `review_type`, `overall_rating`, `strengths`, `improvements`, `reviewer_comments`, `promotion_recommended`, `increment_recommended`, `increment_percentage`, `status`, `submitted_at`, `created_at`, `updated_at`) VALUES
(2, 1, 1, 1, 2, 'manager', 4.5, 'Excellent coder', 'Communication', 'Great employee', 0, 0, 0.00, 'draft', NULL, '2026-03-09 18:44:54', '2026-03-09 18:44:54'),
(3, 1, 2, 2, 2, 'manager', 4.0, 'Strong communication skills, consistent performance, proactive approach', 'Time management, reporting speed', 'Overall, exceeds expectations in most KPIs', 0, 0, 0.00, 'completed', NULL, '2026-03-10 14:11:28', '2026-03-10 14:11:28');

-- --------------------------------------------------------

--
-- Table structure for table `reimbursement_claims`
--

CREATE TABLE `reimbursement_claims` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `claim_date` date NOT NULL,
  `category` enum('travel','food','medical','equipment','other') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `approved_amount` decimal(12,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','paid') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reimbursement_claims`
--

INSERT INTO `reimbursement_claims` (`id`, `company_id`, `employee_id`, `claim_date`, `category`, `amount`, `approved_amount`, `description`, `receipt_path`, `status`, `approved_by`, `approved_at`, `paid_at`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-03-11', 'travel', 3500.00, 3500.00, 'Taxi fare for client meeting in Bengaluru', NULL, 'rejected', 2, NULL, NULL, '', '2026-03-10 12:31:22', '2026-03-10 12:36:40'),
(2, 1, 3, '2026-03-08', 'food', 750.00, 750.00, 'Lunch during client workshop', NULL, 'approved', 2, '2026-03-10 12:45:17', NULL, '', '2026-03-10 12:45:15', '2026-03-10 12:45:17'),
(3, 2, 15, '2026-03-11', 'travel', 1800.00, 1800.00, 'Cab fare for client visit', 'file_69b0f8f39de1f2.03036614.jpg', 'approved', 8, '2026-03-11 10:40:47', NULL, 'ok', '2026-03-11 10:39:07', '2026-03-11 10:40:47');

-- --------------------------------------------------------

--
-- Table structure for table `review_periods`
--

CREATE TABLE `review_periods` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('annual','semi_annual','quarterly','monthly') DEFAULT 'annual',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('upcoming','active','completed') DEFAULT 'upcoming',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review_periods`
--

INSERT INTO `review_periods` (`id`, `company_id`, `name`, `type`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Q1 2026', 'quarterly', '2026-01-01', '2026-03-31', 'active', '2026-03-09 18:44:39', '2026-03-09 18:44:39'),
(2, 1, 'Q1 2026 Review', 'quarterly', '2026-03-11', '2026-03-12', 'upcoming', '2026-03-10 14:10:07', '2026-03-10 14:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `salary_components`
--

CREATE TABLE `salary_components` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('earning','deduction') NOT NULL,
  `is_taxable` tinyint(1) DEFAULT 0,
  `is_fixed` tinyint(1) DEFAULT 1,
  `calculation_type` enum('fixed','percentage') DEFAULT 'fixed',
  `percentage_of_basic` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_components`
--

INSERT INTO `salary_components` (`id`, `company_id`, `name`, `type`, `is_taxable`, `is_fixed`, `calculation_type`, `percentage_of_basic`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'HRA', 'earning', 1, 1, 'percentage', '40', 1, '2026-03-09 18:43:47', '2026-03-09 18:43:47'),
(2, 1, 'Medical Allowance', 'earning', 1, 1, 'fixed', '10.02', 1, '2026-03-10 11:59:54', '2026-03-10 12:00:17'),
(3, 1, 'Provident Fund (PF)', 'earning', 1, 1, 'fixed', '12', 1, '2026-03-10 12:00:43', '2026-03-10 12:00:43');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `grace_minutes` int(11) DEFAULT 15,
  `break_duration` int(11) DEFAULT 60,
  `is_night_shift` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `company_id`, `name`, `start_time`, `end_time`, `grace_minutes`, `break_duration`, `is_night_shift`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Morning Shift', '09:00:00', '18:00:00', 15, 60, 0, 1, '2026-03-09 18:34:41', '2026-03-09 18:34:41'),
(2, 1, 'Day Shift', '09:00:00', '18:00:00', 15, 60, 0, 1, '2026-03-10 11:47:59', '2026-03-10 11:47:59'),
(3, 1, 'Flexible Shift', '09:30:00', '17:30:00', 16, 60, 0, 1, '2026-03-10 14:17:55', '2026-03-10 14:17:55');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` int(11) NOT NULL,
  `level` enum('info','warning','error','critical') DEFAULT 'info',
  `message` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `line` int(11) DEFAULT 0,
  `context` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `assigned_by` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `status` enum('pending','in_progress','completed','on_hold','cancelled') DEFAULT 'pending',
  `parent_task_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `estimated_hours` decimal(6,2) DEFAULT 0.00,
  `actual_hours` decimal(6,2) DEFAULT 0.00,
  `is_recurring` tinyint(1) DEFAULT 0,
  `recurrence_pattern` varchar(50) DEFAULT NULL,
  `progress` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `company_id`, `title`, `description`, `assigned_to`, `assigned_by`, `created_by`, `department_id`, `priority`, `status`, `parent_task_id`, `start_date`, `due_date`, `completed_at`, `estimated_hours`, `actual_hours`, `is_recurring`, `recurrence_pattern`, `progress`, `created_at`, `updated_at`) VALUES
(1, 1, 'Setup Development Environment', 'Install all required tools', NULL, NULL, 2, NULL, 'high', 'pending', NULL, NULL, '2026-03-15', NULL, 0.00, 0.00, 0, NULL, 0, '2026-03-09 18:34:54', '2026-03-09 18:34:54'),
(2, 1, 'fill the xl sheet or employee', 'this is the hr manager task', 3, NULL, 2, NULL, 'low', 'in_progress', NULL, NULL, '2026-03-10', NULL, 0.00, 0.00, 0, NULL, 0, '2026-03-09 22:09:23', '2026-03-10 10:58:37'),
(3, 1, 'Prepare Monthly Sales Report', 'Compile and analyze sales data for March 2026 and prepare a summary report for management.', 2, NULL, 2, NULL, 'medium', 'in_progress', NULL, '2026-03-10', '2026-03-11', NULL, 0.00, 0.00, 1, 'daily', 0, '2026-03-10 14:12:26', '2026-03-10 14:29:49');

-- --------------------------------------------------------

--
-- Table structure for table `task_comments`
--

CREATE TABLE `task_comments` (
  `id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task_time_logs`
--

CREATE TABLE `task_time_logs` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `log_date` date NOT NULL,
  `hours` decimal(5,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax_declarations`
--

CREATE TABLE `tax_declarations` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `financial_year` varchar(10) NOT NULL,
  `section` varchar(20) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `declared_amount` decimal(12,2) DEFAULT 0.00,
  `verified_amount` decimal(12,2) DEFAULT 0.00,
  `proof_path` varchar(255) DEFAULT NULL,
  `status` enum('draft','submitted','approved','rejected') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('super_admin','company_admin','hr_manager','department_manager','finance_admin','employee') NOT NULL DEFAULT 'employee',
  `avatar` varchar(255) DEFAULT NULL,
  `api_token` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `company_id`, `employee_id`, `first_name`, `last_name`, `email`, `password`, `phone`, `role`, `avatar`, `api_token`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'Super', 'Admin', 'admin@hrms.com', '$2y$10$4lPHisC3G2O1RrAayfoa8uLadVtoixJ/vDEpEr7wvFSBBlJvdUJCS', NULL, 'super_admin', NULL, NULL, 1, '2026-03-13 14:31:12', '2026-03-09 18:08:38', '2026-03-13 14:31:12'),
(2, 1, 4, 'Company', 'Admin', 'contact@nextgenit.com', '$2y$10$WaYClLGoF7RrisecPeJB/eQohpLikQaDlMKLftxXGzRrXQtQOmSwi', NULL, 'company_admin', NULL, '15444d75de0aadd54220b72a1aa5bc34b1c9a5ad897107c37431ea3234cd42c1', 1, '2026-03-13 11:49:37', '2026-03-09 18:12:53', '2026-03-13 11:49:37'),
(3, 1, 1, 'John', 'Doe', 'john.doe@nextgenit.com', 'y\0.MbVeVjZv/26DqlzVHNF3hTlTWVvDzf5/bMG', '9876543210', 'employee', NULL, NULL, 1, '2026-03-09 19:13:19', '2026-03-09 18:39:01', '2026-03-09 21:28:52'),
(4, 1, 2, 'anal', 'gore', 'anal@gmail.com', '$2y$10$fyuLdg8ATPULm2ABgf2aWeiGSxaO8ScKW.aixWNoOGNG.0J9LXsSi', '9876543210', 'employee', NULL, NULL, 1, '2026-03-13 11:53:27', '2026-03-09 19:01:50', '2026-03-13 11:53:27'),
(5, 1, 3, 'pooja', 'patil', 'pooja@gmail.com', '$2y$10$FoeM3LbXoC6tDljSfsfwnuLvxNhkQ7U.p23312hyYxsYbRbnVchg6', '8876787656', 'hr_manager', NULL, NULL, 1, '2026-03-13 15:27:59', '2026-03-09 21:41:04', '2026-03-13 15:27:59'),
(6, 1, 8, 'ram', 'gore', 'ram@gmail.com', '$2y$10$3OndHlNGLg7a8ieEhL72v.adErawtb1NbTMSdWuvsCQKIbic65Ir2', '8746738949', 'department_manager', NULL, NULL, 1, '2026-03-12 11:33:15', '2026-03-10 10:32:38', '2026-03-12 11:33:15'),
(7, 1, 9, 'rushi', 'joshi', 'rushi@gmail.com', '$2y$10$Ns0emPhe8HkrODD5GdGJ0ectCRvEjtsBga3zxgVzLC5hkAYIXSKqW', '8765463542', 'finance_admin', NULL, NULL, 1, '2026-03-12 11:28:03', '2026-03-10 10:42:19', '2026-03-12 11:28:03'),
(8, 2, 16, 'Company', 'Admin', 'info@techsolutions.com', '$2y$10$eB/zQIvKeCnH8duJPCZTEuwEOFh601YeUcM.rKN/H1Y3OaS0VOM0m', NULL, 'company_admin', NULL, NULL, 1, '2026-03-13 11:44:56', '2026-03-10 11:34:38', '2026-03-13 11:44:56'),
(9, 2, 10, 'rutuja', 'jadhav', 'rutuja@gmail.com', '$2y$10$2d7SxEF7xaHDeGzrvD/Ga.ZTSPC9zAQnW/.zPXJYVzn1pCompZcf2', '8788654323', 'hr_manager', NULL, NULL, 1, '2026-03-13 11:35:56', '2026-03-10 11:43:04', '2026-03-13 11:35:56'),
(10, 1, 12, 'sony', 'bansode', 'sony@gmail.com', '$2y$10$cpn9tLkitsV40JghRN92F.91vCJBsZWiB7flEyQDCFCF0tiagfmim', '8765463542', 'employee', NULL, NULL, 1, '2026-03-12 11:22:56', '2026-03-10 14:32:52', '2026-03-12 11:22:56'),
(11, 1, 13, 'satish', 'shinde', 'satish@gmail.com', '$2y$10$Db99WwjtNaRwBfJjBi3bAOySOcH81CCq7dYZtiOj54lwB8gSJ0SGu', '7845654565', 'employee', NULL, NULL, 1, '2026-03-10 15:02:54', '2026-03-10 14:57:15', '2026-03-10 15:02:54'),
(12, 2, 14, 'soham', 'patil', 'soham@gmail.com', '$2y$10$AojttwxuWp7aoChVYVQL8eY/PHNiPJuTQq951c9kPuZgKpmvvgkxy', '8765463542', 'hr_manager', NULL, NULL, 1, '2026-03-11 11:10:31', '2026-03-10 15:10:16', '2026-03-11 11:10:31'),
(13, 2, 15, 'rohan', 'sharma', 'rohan@gmail.com', '$2y$10$4naX3.3UBwVUP9BME8ss6eXZR1wn9KGF2yPLgVo2fse9s/lShfdNa', '', 'employee', NULL, NULL, 1, '2026-03-13 11:37:42', '2026-03-10 15:12:05', '2026-03-13 11:37:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_company_employee_date` (`company_id`,`employee_id`,`attendance_date`),
  ADD KEY `idx_date` (`attendance_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_module` (`module`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_is_active` (`is_active`),
  ADD KEY `idx_subscription` (`subscription_plan`,`subscription_status`);

--
-- Indexes for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_company_key` (`company_id`,`setting_key`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `parent_department_id` (`parent_department_id`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_company_email` (`company_id`,`email`),
  ADD UNIQUE KEY `uk_company_code` (`company_id`,`employee_code`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `idx_department` (`department_id`),
  ADD KEY `idx_status` (`employment_status`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_code` (`employee_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `designation_id` (`designation_id`),
  ADD KEY `reporting_manager_id` (`reporting_manager_id`),
  ADD KEY `idx_emp_shift` (`shift_id`);

--
-- Indexes for table `employee_documents`
--
ALTER TABLE `employee_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `employee_kpis`
--
ALTER TABLE `employee_kpis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `kpi_id` (`kpi_id`),
  ADD KEY `review_period_id` (`review_period_id`);

--
-- Indexes for table `employee_loans`
--
ALTER TABLE `employee_loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `employee_salary`
--
ALTER TABLE `employee_salary`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `idx_current` (`is_current`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `employee_salary_components`
--
ALTER TABLE `employee_salary_components`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `employee_salary_id` (`employee_salary_id`),
  ADD KEY `component_id` (`component_id`);

--
-- Indexes for table `employee_shifts`
--
ALTER TABLE `employee_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `shift_id` (`shift_id`);

--
-- Indexes for table `exit_clearances`
--
ALTER TABLE `exit_clearances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `exit_request_id` (`exit_request_id`);

--
-- Indexes for table `exit_interviews`
--
ALTER TABLE `exit_interviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `exit_request_id` (`exit_request_id`);

--
-- Indexes for table `exit_requests`
--
ALTER TABLE `exit_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_date` (`company_id`,`holiday_date`);

--
-- Indexes for table `hr_policies`
--
ALTER TABLE `hr_policies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_policy_company` (`company_id`),
  ADD KEY `idx_policy_active` (`company_id`,`is_active`);

--
-- Indexes for table `hr_policy_acknowledgements`
--
ALTER TABLE `hr_policy_acknowledgements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_policy_employee` (`policy_id`,`employee_id`),
  ADD KEY `idx_ack_employee` (`employee_id`,`company_id`);

--
-- Indexes for table `kpi_master`
--
ALTER TABLE `kpi_master`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `leave_balances`
--
ALTER TABLE `leave_balances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_employee_type_year` (`company_id`,`employee_id`,`leave_type_id`,`year`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `leave_type_id` (`leave_type_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_dates` (`from_date`,`to_date`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `leave_type_id` (`leave_type_id`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`);

--
-- Indexes for table `loan_repayments`
--
ALTER TABLE `loan_repayments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_loan` (`loan_id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`);

--
-- Indexes for table `onboarding_tasks`
--
ALTER TABLE `onboarding_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `onboarding_templates`
--
ALTER TABLE `onboarding_templates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`);

--
-- Indexes for table `payroll_component_details`
--
ALTER TABLE `payroll_component_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payroll_detail_id` (`payroll_detail_id`);

--
-- Indexes for table `payroll_details`
--
ALTER TABLE `payroll_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payroll_run` (`payroll_run_id`),
  ADD KEY `idx_employee` (`employee_id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_period` (`company_id`,`payroll_month`,`payroll_year`);

--
-- Indexes for table `payslips`
--
ALTER TABLE `payslips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_payslip_number` (`slip_number`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `payroll_detail_id` (`payroll_detail_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `performance_goals`
--
ALTER TABLE `performance_goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `idx_period` (`review_period_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `reviewer_id` (`reviewer_id`);

--
-- Indexes for table `reimbursement_claims`
--
ALTER TABLE `reimbursement_claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `review_periods`
--
ALTER TABLE `review_periods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`);

--
-- Indexes for table `salary_components`
--
ALTER TABLE `salary_components`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_level` (`level`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `idx_assigned` (`assigned_to`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_priority` (`priority`),
  ADD KEY `idx_due_date` (`due_date`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `parent_task_id` (`parent_task_id`);

--
-- Indexes for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_id` (`task_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `task_time_logs`
--
ALTER TABLE `task_time_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `task_id` (`task_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `tax_declarations`
--
ALTER TABLE `tax_declarations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company_employee` (`company_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_api_token` (`api_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `company_settings`
--
ALTER TABLE `company_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `employee_documents`
--
ALTER TABLE `employee_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employee_kpis`
--
ALTER TABLE `employee_kpis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employee_loans`
--
ALTER TABLE `employee_loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employee_salary`
--
ALTER TABLE `employee_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employee_salary_components`
--
ALTER TABLE `employee_salary_components`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employee_shifts`
--
ALTER TABLE `employee_shifts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exit_clearances`
--
ALTER TABLE `exit_clearances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `exit_interviews`
--
ALTER TABLE `exit_interviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exit_requests`
--
ALTER TABLE `exit_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hr_policies`
--
ALTER TABLE `hr_policies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hr_policy_acknowledgements`
--
ALTER TABLE `hr_policy_acknowledgements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kpi_master`
--
ALTER TABLE `kpi_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leave_balances`
--
ALTER TABLE `leave_balances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `loan_repayments`
--
ALTER TABLE `loan_repayments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `onboarding_tasks`
--
ALTER TABLE `onboarding_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `onboarding_templates`
--
ALTER TABLE `onboarding_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payroll_component_details`
--
ALTER TABLE `payroll_component_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payroll_details`
--
ALTER TABLE `payroll_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payslips`
--
ALTER TABLE `payslips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `performance_goals`
--
ALTER TABLE `performance_goals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reimbursement_claims`
--
ALTER TABLE `reimbursement_claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `review_periods`
--
ALTER TABLE `review_periods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `salary_components`
--
ALTER TABLE `salary_components`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `task_comments`
--
ALTER TABLE `task_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `task_time_logs`
--
ALTER TABLE `task_time_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tax_declarations`
--
ALTER TABLE `tax_declarations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  ADD CONSTRAINT `asset_assignments_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_assignments_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD CONSTRAINT `company_settings_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `departments_ibfk_2` FOREIGN KEY (`parent_department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `designations`
--
ALTER TABLE `designations`
  ADD CONSTRAINT `designations_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `designations_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employees_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employees_ibfk_3` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employees_ibfk_4` FOREIGN KEY (`designation_id`) REFERENCES `designations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employees_ibfk_5` FOREIGN KEY (`reporting_manager_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employee_documents`
--
ALTER TABLE `employee_documents`
  ADD CONSTRAINT `employee_documents_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_documents_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_kpis`
--
ALTER TABLE `employee_kpis`
  ADD CONSTRAINT `employee_kpis_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_kpis_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_kpis_ibfk_3` FOREIGN KEY (`kpi_id`) REFERENCES `kpi_master` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_kpis_ibfk_4` FOREIGN KEY (`review_period_id`) REFERENCES `review_periods` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employee_loans`
--
ALTER TABLE `employee_loans`
  ADD CONSTRAINT `employee_loans_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_loans_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_salary`
--
ALTER TABLE `employee_salary`
  ADD CONSTRAINT `employee_salary_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_salary_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_salary_components`
--
ALTER TABLE `employee_salary_components`
  ADD CONSTRAINT `employee_salary_components_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_salary_components_ibfk_2` FOREIGN KEY (`employee_salary_id`) REFERENCES `employee_salary` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_salary_components_ibfk_3` FOREIGN KEY (`component_id`) REFERENCES `salary_components` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_shifts`
--
ALTER TABLE `employee_shifts`
  ADD CONSTRAINT `employee_shifts_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_shifts_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_shifts_ibfk_3` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exit_clearances`
--
ALTER TABLE `exit_clearances`
  ADD CONSTRAINT `exit_clearances_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exit_clearances_ibfk_2` FOREIGN KEY (`exit_request_id`) REFERENCES `exit_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exit_interviews`
--
ALTER TABLE `exit_interviews`
  ADD CONSTRAINT `exit_interviews_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exit_interviews_ibfk_2` FOREIGN KEY (`exit_request_id`) REFERENCES `exit_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exit_requests`
--
ALTER TABLE `exit_requests`
  ADD CONSTRAINT `exit_requests_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exit_requests_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `holidays`
--
ALTER TABLE `holidays`
  ADD CONSTRAINT `holidays_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kpi_master`
--
ALTER TABLE `kpi_master`
  ADD CONSTRAINT `kpi_master_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kpi_master_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leave_balances`
--
ALTER TABLE `leave_balances`
  ADD CONSTRAINT `leave_balances_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leave_balances_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leave_balances_ibfk_3` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leave_requests_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leave_requests_ibfk_3` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD CONSTRAINT `leave_types_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `loan_repayments`
--
ALTER TABLE `loan_repayments`
  ADD CONSTRAINT `loan_repayments_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loan_repayments_ibfk_2` FOREIGN KEY (`loan_id`) REFERENCES `employee_loans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loan_repayments_ibfk_3` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `onboarding_tasks`
--
ALTER TABLE `onboarding_tasks`
  ADD CONSTRAINT `onboarding_tasks_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `onboarding_tasks_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `onboarding_templates`
--
ALTER TABLE `onboarding_templates`
  ADD CONSTRAINT `onboarding_templates_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payroll_component_details`
--
ALTER TABLE `payroll_component_details`
  ADD CONSTRAINT `payroll_component_details_ibfk_1` FOREIGN KEY (`payroll_detail_id`) REFERENCES `payroll_details` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payroll_details`
--
ALTER TABLE `payroll_details`
  ADD CONSTRAINT `payroll_details_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payroll_details_ibfk_2` FOREIGN KEY (`payroll_run_id`) REFERENCES `payroll_runs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payroll_details_ibfk_3` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD CONSTRAINT `payroll_runs_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payslips`
--
ALTER TABLE `payslips`
  ADD CONSTRAINT `payslips_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payslips_ibfk_2` FOREIGN KEY (`payroll_detail_id`) REFERENCES `payroll_details` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payslips_ibfk_3` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `performance_goals`
--
ALTER TABLE `performance_goals`
  ADD CONSTRAINT `performance_goals_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `performance_goals_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  ADD CONSTRAINT `performance_reviews_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `performance_reviews_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `performance_reviews_ibfk_3` FOREIGN KEY (`review_period_id`) REFERENCES `review_periods` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `performance_reviews_ibfk_4` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reimbursement_claims`
--
ALTER TABLE `reimbursement_claims`
  ADD CONSTRAINT `reimbursement_claims_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reimbursement_claims_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `review_periods`
--
ALTER TABLE `review_periods`
  ADD CONSTRAINT `review_periods_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `salary_components`
--
ALTER TABLE `salary_components`
  ADD CONSTRAINT `salary_components_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shifts`
--
ALTER TABLE `shifts`
  ADD CONSTRAINT `shifts_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_ibfk_3` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_ibfk_4` FOREIGN KEY (`parent_task_id`) REFERENCES `tasks` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD CONSTRAINT `task_comments_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_time_logs`
--
ALTER TABLE `task_time_logs`
  ADD CONSTRAINT `task_time_logs_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_time_logs_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_time_logs_ibfk_3` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tax_declarations`
--
ALTER TABLE `tax_declarations`
  ADD CONSTRAINT `tax_declarations_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tax_declarations_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
