-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 25, 2026 at 04:18 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kenderaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `inbox`
--

CREATE TABLE `inbox` (
  `inbox_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text,
  `status` enum('UNREAD','READ') DEFAULT 'UNREAD',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`) VALUES
(34, 16, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(35, 18, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(36, 19, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(37, 20, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(38, 21, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(39, 22, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(40, 23, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(41, 24, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(42, 28, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(43, 29, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(44, 30, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54'),
(45, 31, 'hello everyone', 'HELLO', 0, '2026-04-25 15:09:54');

-- --------------------------------------------------------

--
-- Table structure for table `parking`
--

CREATE TABLE `parking` (
  `parking_id` int NOT NULL,
  `user_id` int NOT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL,
  `status` varchar(10) DEFAULT 'IN'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parking`
--

INSERT INTO `parking` (`parking_id`, `user_id`, `check_in`, `check_out`, `status`) VALUES
(20, 16, '2026-04-19 05:55:48', '2026-04-19 06:03:20', 'OUT'),
(21, 16, '2026-04-19 06:04:08', '2026-04-19 06:06:54', 'OUT'),
(22, 16, '2026-04-19 06:07:10', '2026-04-19 06:07:28', 'OUT'),
(23, 16, '2026-04-19 06:09:50', '2026-04-19 06:10:00', 'OUT'),
(24, 16, '2026-04-19 06:10:16', '2026-04-19 06:10:26', 'OUT'),
(25, 16, '2026-04-19 06:15:40', '2026-04-19 06:15:47', 'OUT'),
(26, 16, '2026-04-19 07:16:28', '2026-04-19 07:16:29', 'OUT'),
(27, 16, '2026-04-19 07:16:29', '2026-04-19 07:16:29', 'OUT'),
(28, 16, '2026-04-19 07:16:29', '2026-04-19 07:17:09', 'OUT'),
(29, 16, '2026-04-19 07:17:19', '2026-04-19 07:17:19', 'OUT'),
(30, 16, '2026-04-19 07:17:21', '2026-04-19 07:17:21', 'OUT'),
(31, 16, '2026-04-19 07:17:21', '2026-04-19 07:17:22', 'OUT'),
(32, 16, '2026-04-19 07:17:22', '2026-04-19 07:17:22', 'OUT'),
(33, 16, '2026-04-19 07:17:22', '2026-04-19 07:17:22', 'OUT'),
(34, 16, '2026-04-19 07:17:22', '2026-04-19 07:17:22', 'OUT'),
(35, 16, '2026-04-19 07:17:22', '2026-04-19 07:17:23', 'OUT'),
(36, 16, '2026-04-19 07:17:23', '2026-04-19 07:17:23', 'OUT'),
(37, 16, '2026-04-19 07:17:23', '2026-04-19 07:17:23', 'OUT'),
(38, 17, '2026-04-19 08:20:21', '2026-04-19 08:20:21', 'OUT'),
(39, 17, '2026-04-19 08:21:57', '2026-04-19 08:21:57', 'OUT'),
(40, 17, '2026-04-19 08:21:58', '2026-04-19 08:21:58', 'OUT'),
(41, 17, '2026-04-19 08:22:00', '2026-04-19 08:22:01', 'OUT'),
(42, 17, '2026-04-19 08:22:01', '2026-04-19 08:22:02', 'OUT'),
(43, 17, '2026-04-19 08:22:03', '2026-04-19 08:22:03', 'OUT'),
(44, 17, '2026-04-19 08:22:03', '2026-04-19 08:22:20', 'OUT'),
(45, 16, '2026-04-19 08:23:55', '2026-04-19 08:23:55', 'OUT'),
(46, 16, '2026-04-19 08:23:55', '2026-04-19 08:23:55', 'OUT'),
(47, 16, '2026-04-19 08:23:55', '2026-04-19 08:23:56', 'OUT'),
(48, 16, '2026-04-19 08:23:56', '2026-04-19 08:24:08', 'OUT'),
(49, 16, '2026-04-19 08:24:08', '2026-04-19 08:24:08', 'OUT'),
(50, 16, '2026-04-19 08:24:08', '2026-04-19 08:24:09', 'OUT'),
(51, 16, '2026-04-19 08:24:09', '2026-04-19 08:24:09', 'OUT'),
(52, 16, '2026-04-19 08:24:23', '2026-04-19 08:24:24', 'OUT'),
(53, 16, '2026-04-19 08:24:26', '2026-04-19 08:24:28', 'OUT'),
(54, 16, '2026-04-19 08:24:28', '2026-04-19 08:24:30', 'OUT'),
(55, 16, '2026-04-19 08:24:30', '2026-04-19 08:24:30', 'OUT'),
(56, 16, '2026-04-19 08:24:30', '2026-04-19 08:24:30', 'OUT'),
(57, 16, '2026-04-19 08:24:31', '2026-04-19 08:24:31', 'OUT'),
(58, 16, '2026-04-19 08:24:31', '2026-04-19 08:24:31', 'OUT'),
(59, 16, '2026-04-19 08:24:31', '2026-04-19 08:24:31', 'OUT'),
(60, 16, '2026-04-19 08:24:32', '2026-04-19 08:24:32', 'OUT'),
(61, 16, '2026-04-19 08:24:32', '2026-04-19 08:24:32', 'OUT'),
(62, 16, '2026-04-19 08:24:32', '2026-04-19 08:24:33', 'OUT'),
(63, 16, '2026-04-19 08:24:38', '2026-04-19 08:24:39', 'OUT'),
(64, 18, '2026-04-19 08:32:50', '2026-04-19 08:32:51', 'OUT'),
(65, 18, '2026-04-19 08:33:10', '2026-04-19 08:33:10', 'OUT'),
(66, 18, '2026-04-19 08:33:10', '2026-04-19 08:33:10', 'OUT'),
(67, 18, '2026-04-19 08:33:11', '2026-04-19 08:34:21', 'OUT'),
(68, 20, '2026-04-19 08:33:40', '2026-04-19 08:33:54', 'OUT'),
(69, 20, '2026-04-19 08:33:40', '2026-04-19 08:33:54', 'OUT'),
(70, 20, '2026-04-19 08:33:55', '2026-04-19 08:34:03', 'OUT'),
(71, 20, '2026-04-19 08:34:03', '2026-04-19 08:34:05', 'OUT'),
(72, 20, '2026-04-19 08:34:06', '2026-04-19 08:34:06', 'OUT'),
(73, 18, '2026-04-19 08:34:21', '2026-04-19 08:34:21', 'OUT'),
(74, 18, '2026-04-19 08:34:21', '2026-04-19 08:34:21', 'OUT'),
(75, 18, '2026-04-19 08:34:25', '2026-04-19 08:34:26', 'OUT'),
(76, 19, '2026-04-19 08:34:41', '2026-04-19 08:34:41', 'OUT'),
(77, 19, '2026-04-19 08:34:41', '2026-04-19 08:34:42', 'OUT'),
(78, 19, '2026-04-19 08:34:42', NULL, 'IN'),
(79, 18, '2026-04-20 02:44:31', '2026-04-20 02:44:31', 'OUT'),
(80, 18, '2026-04-20 02:44:32', '2026-04-20 02:44:32', 'OUT'),
(81, 18, '2026-04-20 02:44:33', '2026-04-20 02:44:33', 'OUT'),
(82, 18, '2026-04-20 02:44:34', '2026-04-20 02:44:34', 'OUT'),
(83, 18, '2026-04-20 02:44:36', '2026-04-20 02:44:37', 'OUT'),
(84, 18, '2026-04-20 02:44:37', '2026-04-20 02:44:57', 'OUT'),
(85, 21, '2026-04-20 02:44:47', '2026-04-20 02:44:48', 'OUT'),
(86, 21, '2026-04-20 02:44:48', '2026-04-20 02:44:48', 'OUT'),
(87, 21, '2026-04-20 02:44:48', '2026-04-20 02:44:48', 'OUT'),
(88, 21, '2026-04-20 02:44:48', '2026-04-20 02:44:49', 'OUT'),
(89, 21, '2026-04-20 02:44:49', '2026-04-20 03:09:38', 'OUT'),
(90, 18, '2026-04-20 02:44:57', '2026-04-20 02:44:58', 'OUT'),
(91, 18, '2026-04-20 02:44:58', '2026-04-20 02:44:58', 'OUT'),
(92, 18, '2026-04-20 02:45:16', '2026-04-20 02:46:28', 'OUT'),
(93, 18, '2026-04-20 02:46:28', '2026-04-20 02:46:28', 'OUT'),
(94, 18, '2026-04-20 02:46:29', '2026-04-20 03:09:01', 'OUT'),
(95, 16, '2026-04-20 03:07:54', '2026-04-20 03:07:58', 'OUT'),
(96, 16, '2026-04-20 03:08:02', '2026-04-20 03:08:05', 'OUT'),
(97, 16, '2026-04-20 09:35:05', '2026-04-20 09:38:38', 'OUT'),
(98, 16, '2026-04-20 10:49:44', '2026-04-20 10:49:54', 'OUT'),
(99, 16, '2026-04-20 11:16:12', '2026-04-21 00:36:35', 'OUT'),
(100, 23, '2026-04-20 12:03:15', NULL, 'IN'),
(101, 18, '2026-04-20 12:06:04', NULL, 'IN'),
(102, 27, '2026-04-20 15:27:23', '2026-04-20 15:27:34', 'OUT'),
(103, 27, '2026-04-20 15:30:53', '2026-04-20 15:30:59', 'OUT'),
(104, 27, '2026-04-21 00:01:16', '2026-04-21 00:26:39', 'OUT'),
(105, 27, '2026-04-21 00:29:23', '2026-04-21 00:34:35', 'OUT'),
(106, 16, '2026-04-21 00:36:46', '2026-04-21 14:40:37', 'OUT'),
(107, 27, '2026-04-21 00:37:06', '2026-04-21 10:53:15', 'OUT'),
(108, 17, '2026-04-21 10:33:59', NULL, 'IN'),
(109, 16, '2026-04-21 14:41:54', '2026-04-21 14:42:07', 'OUT'),
(110, 16, '2026-04-21 14:49:30', '2026-04-21 14:49:32', 'OUT'),
(111, 16, '2026-04-21 14:49:33', '2026-04-21 14:49:33', 'OUT'),
(112, 16, '2026-04-21 14:49:33', '2026-04-21 14:49:33', 'OUT'),
(113, 16, '2026-04-21 14:49:33', '2026-04-21 14:49:33', 'OUT'),
(114, 16, '2026-04-21 14:49:34', '2026-04-21 14:49:34', 'OUT'),
(115, 16, '2026-04-21 14:49:34', '2026-04-21 14:49:34', 'OUT'),
(116, 16, '2026-04-21 14:49:34', '2026-04-21 14:49:34', 'OUT'),
(117, 16, '2026-04-21 14:49:49', '2026-04-21 14:50:01', 'OUT'),
(118, 16, '2026-04-21 14:54:41', '2026-04-21 14:54:44', 'OUT'),
(119, 16, '2026-04-21 14:54:48', '2026-04-21 14:54:49', 'OUT'),
(120, 16, '2026-04-21 14:57:59', '2026-04-21 15:03:44', 'OUT'),
(121, 16, '2026-04-21 15:31:41', '2026-04-22 07:55:34', 'OUT'),
(122, 16, '2026-04-22 07:56:32', '2026-04-22 07:57:19', 'OUT'),
(123, 16, '2026-04-22 08:04:39', '2026-04-25 11:26:46', 'OUT'),
(124, 28, '2026-04-22 15:16:39', '2026-04-22 15:21:13', 'OUT'),
(125, 28, '2026-04-22 15:23:07', '2026-04-22 15:24:10', 'OUT'),
(126, 16, '2026-04-25 11:27:15', '2026-04-25 12:18:39', 'OUT'),
(127, 16, '2026-04-25 12:23:06', '2026-04-25 12:23:13', 'OUT'),
(128, 16, '2026-04-25 12:23:15', '2026-04-25 12:23:16', 'OUT'),
(129, 16, '2026-04-25 12:23:16', '2026-04-25 12:23:16', 'OUT'),
(130, 16, '2026-04-25 12:23:16', '2026-04-25 12:23:16', 'OUT'),
(131, 16, '2026-04-25 12:23:17', '2026-04-25 12:23:17', 'OUT'),
(132, 16, '2026-04-25 12:23:17', '2026-04-25 12:23:17', 'OUT'),
(133, 16, '2026-04-25 12:23:17', '2026-04-25 12:23:18', 'OUT'),
(134, 16, '2026-04-25 12:23:18', '2026-04-25 12:23:18', 'OUT'),
(135, 16, '2026-04-25 12:23:18', '2026-04-25 12:23:18', 'OUT'),
(136, 16, '2026-04-25 12:23:18', '2026-04-25 12:23:19', 'OUT'),
(137, 16, '2026-04-25 12:23:19', '2026-04-25 12:23:19', 'OUT'),
(138, 16, '2026-04-25 12:23:19', '2026-04-25 12:23:19', 'OUT'),
(139, 16, '2026-04-25 12:29:35', '2026-04-25 12:30:22', 'OUT'),
(140, 16, '2026-04-25 12:36:28', '2026-04-25 12:36:44', 'OUT'),
(141, 16, '2026-04-25 12:38:52', '2026-04-25 12:39:02', 'OUT'),
(142, 16, '2026-04-25 12:39:57', '2026-04-25 12:40:10', 'OUT'),
(143, 16, '2026-04-25 12:40:36', '2026-04-25 12:41:06', 'OUT'),
(144, 16, '2026-04-25 12:43:16', '2026-04-25 12:44:18', 'OUT'),
(145, 16, '2026-04-25 12:45:36', '2026-04-25 12:46:42', 'OUT'),
(146, 16, '2026-04-25 12:46:50', '2026-04-25 12:48:12', 'OUT'),
(147, 16, '2026-04-25 12:48:21', '2026-04-25 12:48:29', 'OUT'),
(148, 16, '2026-04-25 12:48:57', '2026-04-25 12:49:03', 'OUT'),
(149, 16, '2026-04-25 12:53:48', '2026-04-25 12:53:59', 'OUT'),
(150, 16, '2026-04-25 12:59:16', '2026-04-25 12:59:24', 'OUT'),
(151, 16, '2026-04-25 12:59:37', '2026-04-25 12:59:45', 'OUT'),
(152, 16, '2026-04-25 13:05:15', '2026-04-25 13:05:29', 'OUT'),
(153, 16, '2026-04-25 13:05:37', '2026-04-25 13:05:46', 'OUT'),
(154, 16, '2026-04-25 13:06:24', '2026-04-25 13:06:30', 'OUT'),
(155, 16, '2026-04-25 13:07:20', '2026-04-25 13:09:00', 'OUT'),
(156, 16, '2026-04-25 13:09:07', '2026-04-25 13:09:17', 'OUT'),
(157, 16, '2026-04-25 13:09:24', '2026-04-25 13:09:52', 'OUT'),
(158, 31, '2026-04-25 14:05:29', '2026-04-25 14:06:03', 'OUT'),
(159, 16, '2026-04-25 14:13:09', '2026-04-25 14:13:20', 'OUT'),
(160, 16, '2026-04-25 14:13:31', '2026-04-25 14:13:39', 'OUT'),
(161, 16, '2026-04-25 15:05:28', '2026-04-25 15:05:37', 'OUT'),
(162, 16, '2026-04-25 15:05:43', '2026-04-25 15:06:17', 'OUT'),
(163, 31, '2026-04-26 00:02:14', '2026-04-26 00:02:25', 'OUT');

-- --------------------------------------------------------

--
-- Table structure for table `parking_rate`
--

CREATE TABLE `parking_rate` (
  `rate_id` int NOT NULL,
  `rate_type` varchar(20) DEFAULT NULL,
  `price` decimal(10,4) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parking_rate`
--

INSERT INTO `parking_rate` (`rate_id`, `rate_type`, `price`, `updated_at`) VALUES
(1, 'MINUTE', 0.0000, '2026-04-25 06:04:57'),
(2, 'HOUR', 0.0000, '2026-04-25 06:04:53'),
(3, 'SECOND', 1.0000, '2026-04-25 06:04:48');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `request_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `message` text,
  `status` varchar(20) DEFAULT 'PENDING',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `acc_creation_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `qr_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `unique_id` varchar(20) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `status` enum('IN','OUT') DEFAULT 'OUT',
  `vehicle_plate` varchar(20) DEFAULT NULL,
  `vehicle_model` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `name`, `username`, `password`, `email`, `phone_no`, `acc_creation_date`, `qr_code`, `unique_id`, `profile_pic`, `status`, `vehicle_plate`, `vehicle_model`) VALUES
(16, 'Username', 'user01', '$2y$10$fJy.Hal.DGu0UyWx.8D9z.kKGswSvGwhTxEsxGrKxZQIdUPEq5pvq', 'user@gmail.com', '1234567890', '2026-04-18 21:55:15', 'qrcodes/user_16.png', '33ADFB4CEACC9C272386', 'uploads/avatar_16_1777130387.png', 'OUT', 'KPD1234', 'PERODUA AXIA'),
(18, 'Danish Irsyad', 'Fsreey', '$2y$10$YEA9vr07kLcEyxNrLo8PmOejErhkWRbx0JorTF6snyVNb6qVYVVIO', 'reey@gmail.com', '12345', '2026-04-19 00:30:03', 'qrcodes/user_18.png', '1542EFC28DAD35F9FE4A', 'uploads/avatar_18_1776653031.jpg', 'OUT', 'Vsd245', 'Mazda 2'),
(19, 'Ahmad siddiq khalaf bin Ahmad Hafarizam', 'OGvixion', '$2y$10$hkm9k1wBnwgJ.KqvQYQd0OhXNZdiNMj38ggF6MPJRg7kToHiisC1W', 'cdiqk09@gmail.com', '01174115573', '2026-04-19 00:33:21', 'qrcodes/user_19.png', '310B34E2C9EA8F5FCF9C', 'uploads/avatar_19_1776587653.png', 'OUT', 'Sk 8616 A', 'Inspira '),
(20, 'dzafran ', 'didi', '$2y$10$Q3SftT.UPlZTRnep6Z.qwOYcfKvQ9KjhSxPqJ1PFk7ZHicokF0glq', 'dzafranrizal07@gmail.com', '0104568780', '2026-04-19 00:33:24', 'qrcodes/user_20.png', '3F34E42F2B243DD65C8E', NULL, 'OUT', 'WB4512C', 'Alza'),
(21, 'Aliff', 'Ryuu', '$2y$10$l5/t98hwOC7mKN4hjAm3su5eSI07OGu3lIgty84y9s6SggFyhHI.y', 'alep0410@gmail.com', '01345678', '2026-04-19 18:44:30', 'qrcodes/user_21.png', '3B3CD9447F6D572DDC5C', 'uploads/avatar_21_1776653308.jpg', 'OUT', '12RY', 'Bezza'),
(22, 'hakim', 'hakim01', '$2y$10$eZnbT3hQp6Icd8QjVYEr3eYM/YEY0A6d5ZFVKtBaR87y2OGaXBm8a', 'hakim@gmail.com', '1234567890', '2026-04-20 03:59:53', 'qrcodes/user_22.png', '96FFC9ED29C505EDF287', NULL, 'OUT', 'KPD1234', 'PERODUA AXIA'),
(23, 'syafi mustaqim', 'aqim', '$2y$10$ABvN8hhR2BuJkrwt7Fje7.XbtVO6Ar314fmdkpZhIRutJxi3UOXeS', 'syafimustaqim1@gmail.com', '01165482244', '2026-04-20 04:02:09', 'qrcodes/user_23.png', 'AFF312B0F66BD528E446', 'uploads/avatar_23_1776686556.jpg', 'OUT', 'kpd098', 'perodua bezza'),
(24, 'iman', 'ubaidah', '$2y$10$zK4oV5aR3nveL2FbqTnpnOY5q7OYBgdCNXuatQ5VsNcVXZrCgvy5i', 'ddx@gmail.com', '123456789', '2026-04-20 04:03:19', 'qrcodes/user_24.png', '5F0F6AE5D8C9BB1E5A99', 'uploads/avatar_24_1776686627.jpeg', 'OUT', 'XX 12', 'Honda Civic FL5'),
(28, 'suhana', 'suenana', '$2y$10$aH3NcfWqGed5DjuNEEfjUuzaE7TXP/vOHglAKu4VEko0eax4luomu', 'suehaneen0515@gmail.com', '0174292444', '2026-04-21 23:15:10', 'qrcodes/user_28.png', 'FBB3B06F402C07891C55', NULL, 'OUT', 'VEF4295', 'Perodua Alza'),
(29, 'John Doe', 'johndoe123', '$2y$10$dtxa3hpDynEx1qcgEoQ97e6emuox3wZ04lnMAvVybxF372LtWG2CO', 'johndoe@gmail.com', '111111111111111', '2026-04-24 19:53:24', 'qrcodes/user_29.png', 'B49F64EFC834A962F65E', NULL, 'OUT', 'KPD1111', 'HONDA CIVIC'),
(30, 'maria jane', 'mariajane123', '$2y$10$m2RAdzK.w7kBp7Vie2P31OxZaZsm3LnkijbzCHqv8tEzc4Ge2qWuq', 'maria@gmail.com', '111111111111111', '2026-04-24 20:15:20', 'qrcodes/user_30.png', '6E3D4A63F5090EF77144', NULL, 'OUT', 'KPD1111', 'HONDA CIVIC'),
(31, 'Faiz Syahmi', 'faaxyz', '$2y$10$XLvKthm3L0lijJxrur1TFOg8fNBJNU432PcwBumf3RFxsdWE7cRTm', 'faizsyahmi009@gmail.com', '0182967053', '2026-04-24 21:43:41', 'qrcodes/user_31.png', '6241227AF6DB6CE0FCCC', NULL, 'OUT', 'KPD2000', 'LAMBORGHINI');

-- --------------------------------------------------------

--
-- Table structure for table `user_vehicles`
--

CREATE TABLE `user_vehicles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `plate_no` varchar(20) NOT NULL,
  `model` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_vehicles`
--

INSERT INTO `user_vehicles` (`id`, `user_id`, `plate_no`, `model`, `is_active`) VALUES
(6, 31, 'KPD2000', 'SAMSUNG', 1),
(7, 31, 'KPD5000', 'NOKIA', 0);

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int NOT NULL,
  `code` varchar(20) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `is_used` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `amount`, `is_used`, `created_at`) VALUES
(1, 'WELCOME2026', 500.00, 1, '2026-04-25 05:55:11'),
(2, '3D245947', 50.00, 1, '2026-04-25 05:57:42'),
(3, 'WD40', 10.00, 1, '2026-04-25 05:59:25'),
(4, 'RAYA67', 10.00, 1, '2026-04-25 06:00:42'),
(6, 'MERDEKA', 1000.00, 1, '2026-04-25 06:03:07'),
(7, 'MERDEKA67', 50.00, 1, '2026-04-25 06:03:44'),
(8, 'TESTIS', 9999999.00, 1, '2026-04-25 06:06:49'),
(9, 'HELLOWORLD', 15.00, 1, '2026-04-25 15:21:18');

-- --------------------------------------------------------

--
-- Table structure for table `wallet`
--

CREATE TABLE `wallet` (
  `wallet_id` int NOT NULL,
  `user_id` int NOT NULL,
  `balance` decimal(10,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_at` datetime DEFAULT NULL,
  `update_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wallet`
--

INSERT INTO `wallet` (`wallet_id`, `user_id`, `balance`, `created_at`, `updated_at`, `create_at`, `update_at`) VALUES
(3, 16, 215.00, '2026-04-20 16:36:35', '2026-04-25 15:21:44', '2026-04-21 00:36:35', '2026-04-21 00:36:35'),
(4, 28, 200.00, '2026-04-22 07:15:10', '2026-04-25 05:45:05', NULL, NULL),
(5, 29, 0.00, '2026-04-25 03:53:24', '2026-04-25 03:53:24', NULL, NULL),
(6, 30, 0.00, '2026-04-25 04:15:20', '2026-04-25 04:15:20', NULL, NULL),
(7, 31, 1000.50, '2026-04-25 05:43:42', '2026-04-25 16:09:26', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transaction`
--

CREATE TABLE `wallet_transaction` (
  `transaction_id` int NOT NULL,
  `user_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wallet_transaction`
--

INSERT INTO `wallet_transaction` (`transaction_id`, `user_id`, `amount`, `type`, `created_at`) VALUES
(10, 16, 200.00, 'TOPUP', '2026-04-21 06:40:01'),
(11, 16, 5000.00, 'TOPUP', '2026-04-21 07:08:00'),
(12, 16, 9999.00, 'TOPUP', '2026-04-21 07:08:12'),
(13, 16, 99999.00, 'TOPUP', '2026-04-21 07:08:19'),
(14, 16, 9999999.00, 'TOPUP', '2026-04-21 07:08:25'),
(15, 28, 10.00, 'TOPUP', '2026-04-22 07:19:14'),
(16, 16, 200.00, 'TOPUP', '2026-04-25 03:27:36'),
(17, 16, 10.00, 'TOPUP', '2026-04-25 05:09:45'),
(23, 16, 50.00, 'TOPUP', '2026-04-25 05:41:07'),
(24, 16, 200.00, 'TOPUP', '2026-04-25 05:41:25'),
(25, 31, 200.00, 'TOPUP', '2026-04-25 05:43:49'),
(26, 28, 200.00, 'TOPUP', '2026-04-25 05:45:05'),
(27, 16, 10.00, 'VOUCHER_TOPUP', '2026-04-25 06:01:03'),
(28, 16, 50.00, 'VOUCHER_TOPUP', '2026-04-25 06:03:53'),
(29, 31, 1000.00, 'VOUCHER_TOPUP', '2026-04-25 06:04:21'),
(30, 16, 200.00, 'CASH_TOPUP', '2026-04-25 06:06:31'),
(31, 16, 200.00, 'CASH_TOPUP', '2026-04-25 06:06:36'),
(32, 16, 9999999.00, 'VOUCHER_TOPUP', '2026-04-25 06:07:00'),
(33, 16, 200.00, 'CASH_TOPUP', '2026-04-25 07:04:40'),
(34, 16, 15.00, 'VOUCHER_TOPUP', '2026-04-25 15:21:44'),
(35, 31, 999999.00, 'CASH_TOPUP', '2026-04-25 15:36:23'),
(36, 31, 1000.00, 'CASH_TOPUP', '2026-04-25 16:09:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `inbox`
--
ALTER TABLE `inbox`
  ADD PRIMARY KEY (`inbox_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `parking`
--
ALTER TABLE `parking`
  ADD PRIMARY KEY (`parking_id`);

--
-- Indexes for table `parking_rate`
--
ALTER TABLE `parking_rate`
  ADD PRIMARY KEY (`rate_id`),
  ADD UNIQUE KEY `rate_type` (`rate_type`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_vehicles`
--
ALTER TABLE `user_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `wallet`
--
ALTER TABLE `wallet`
  ADD PRIMARY KEY (`wallet_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `wallet_transaction`
--
ALTER TABLE `wallet_transaction`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inbox`
--
ALTER TABLE `inbox`
  MODIFY `inbox_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `parking`
--
ALTER TABLE `parking`
  MODIFY `parking_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT for table `parking_rate`
--
ALTER TABLE `parking_rate`
  MODIFY `rate_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `request_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `user_vehicles`
--
ALTER TABLE `user_vehicles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `wallet`
--
ALTER TABLE `wallet`
  MODIFY `wallet_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wallet_transaction`
--
ALTER TABLE `wallet_transaction`
  MODIFY `transaction_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_vehicles`
--
ALTER TABLE `user_vehicles`
  ADD CONSTRAINT `user_vehicles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet`
--
ALTER TABLE `wallet`
  ADD CONSTRAINT `wallet_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_transaction`
--
ALTER TABLE `wallet_transaction`
  ADD CONSTRAINT `wallet_transaction_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
