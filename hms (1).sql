-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 30, 2025 at 03:10 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `updationDate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `updationDate`) VALUES
(1, 'sayed', 'sayed123', '04-03-2024 11:42:05 AM'),
(2, 'admin', 'admin@111', '');

-- --------------------------------------------------------

--
-- Table structure for table `appointments_new`
--

DROP TABLE IF EXISTS `appointments_new`;
CREATE TABLE IF NOT EXISTS `appointments_new` (
  `id` int NOT NULL AUTO_INCREMENT,
  `doctor_id` int NOT NULL,
  `user_id` int NOT NULL,
  `city_id` int NOT NULL,
  `slot_id` int NOT NULL,
  `service_id` bigint UNSIGNED DEFAULT NULL,
  `consultancyFees` int NOT NULL,
  `patient_condition` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `booking_type` enum('عيادة','أونلاين') COLLATE utf8mb4_general_ci DEFAULT 'عيادة',
  `payment_method` enum('كاش','بطاقة','محفظة') COLLATE utf8mb4_general_ci DEFAULT 'كاش',
  `payment_status` enum('غير مدفوع','مدفوع','معلق') COLLATE utf8mb4_general_ci DEFAULT 'غير مدفوع',
  `booking_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `status` enum('قيد الانتظار','مؤكد','ملغي') COLLATE utf8mb4_general_ci DEFAULT 'قيد الانتظار',
  `checkin_time` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_code` (`booking_code`),
  KEY `fk_app_doctor` (`doctor_id`),
  KEY `fk_app_user` (`user_id`),
  KEY `fk_app_city` (`city_id`),
  KEY `fk_app_slot` (`slot_id`),
  KEY `fk_appointments_service` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointment_files`
--

DROP TABLE IF EXISTS `appointment_files`;
CREATE TABLE IF NOT EXISTS `appointment_files` (
  `id` int NOT NULL AUTO_INCREMENT,
  `appointmentId` int NOT NULL,
  `fileName` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `filePath` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `fileType` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `uploadedAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `appointmentId` (`appointmentId`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_files`
--

INSERT INTO `appointment_files` (`id`, `appointmentId`, `fileName`, `filePath`, `fileType`, `uploadedAt`) VALUES
(1, 13, '471537182_1226373885327008_559670430048840242_n.jpg', 'uploads/appointments/1755212433_471537182_1226373885327008_559670430048840242_n.jpg', 'jpg', '2025-08-14 23:00:33'),
(2, 14, 'ا.webp', 'uploads/appointments/1755256931_ا.webp', 'webp', '2025-08-15 11:22:11'),
(3, 14, 'photo_2024-04-05_05-29-41.jpg', 'uploads/appointments/1755259884_photo_2024-04-05_05-29-41.jpg', 'jpg', '2025-08-15 12:11:24'),
(4, 14, 'ا.webp', 'uploads/appointments/1755260739_ا.webp', 'webp', '2025-08-15 12:25:39'),
(5, 14, 'project_services_directory.txt', 'uploads/appointments/1755263454_project_services_directory.txt', 'txt', '2025-08-15 13:10:54'),
(6, 13, 'c59c8e0965e20588be850d666bdf9c6e.jpg', 'uploads/appointments/1755510940_c59c8e0965e20588be850d666bdf9c6e.jpg', 'jpg', '2025-08-18 09:55:40'),
(7, 13, 'images (1).jpeg', 'uploads/appointments/1755540630_images (1).jpeg', 'jpeg', '2025-08-18 18:10:30'),
(8, 14, 'a0979f24-4da3-4dec-8c71-9f04a72c46e6-400x400.webp', 'uploads/appointments/1755540776_a0979f24-4da3-4dec-8c71-9f04a72c46e6-400x400.webp', 'webp', '2025-08-18 18:12:56'),
(9, 14, '1755510940_c59c8e0965e20588be850d666bdf9c6e.jpg', 'uploads/appointments/1755693105_1755510940_c59c8e0965e20588be850d666bdf9c6e.jpg', 'jpg', '2025-08-20 12:31:45'),
(10, 14, '1755212433_471537182_1226373885327008_559670430048840242_n.jpg', 'uploads/appointments/1755693223_1755212433_471537182_1226373885327008_559670430048840242_n.jpg', 'jpg', '2025-08-20 12:33:43');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
CREATE TABLE IF NOT EXISTS `cities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `governorate_id` int DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_governorate` (`governorate_id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `governorate_id`, `creationDate`, `updationDate`) VALUES
(18, 'الدقي', 2, '2025-08-14 08:35:21', '2025-08-29 03:19:46'),
(19, 'فيصل', 2, '2025-08-14 08:36:32', '2025-08-29 03:19:46'),
(20, 'الدقي', 2, '2025-08-14 08:36:32', '2025-08-29 03:19:46'),
(21, 'المعادي', 1, '2025-08-14 08:36:32', '2025-08-29 03:19:27'),
(22, 'أكتوبر', 2, '2025-08-14 08:36:32', '2025-08-29 03:19:46'),
(23, 'الزمالك', 1, '2025-08-14 08:36:32', '2025-08-29 03:19:27'),
(24, 'مصر الجديدة', 1, '2025-08-14 08:36:32', '2025-08-29 03:19:27'),
(25, 'المهندسين', 2, '2025-08-14 08:36:32', '2025-08-29 03:19:46'),
(26, 'الهرم', 2, '2025-08-14 08:36:32', '2025-08-29 03:19:46'),
(27, 'التجمع الخامس', 1, '2025-08-14 08:36:32', '2025-08-29 03:19:27'),
(28, 'حدائق الأهرام', 2, '2025-08-14 08:36:32', '2025-08-29 03:19:46'),
(29, 'اكتوبر', 2, '2025-08-18 17:27:59', '2025-08-29 03:19:46'),
(30, 'التجمع الخامس ', 1, '2025-08-20 12:21:47', '2025-08-29 03:19:27');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
CREATE TABLE IF NOT EXISTS `companies` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price_list_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `idx_companies_price_list` (`price_list_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `logo`, `price_list_id`) VALUES
(1, 'Metlife', NULL, 13),
(2, 'Med Net', NULL, 13),
(4, 'Globe Med', NULL, 13),
(5, 'Care Plus', NULL, 13),
(6, 'Next Care', NULL, 13),
(7, 'DMS', NULL, 13),
(8, 'SMART', NULL, 13),
(9, 'Medsure', NULL, 13),
(10, 'Med Right', NULL, 13),
(11, 'الأهلي للخدمات الطبية', NULL, 13),
(12, 'Wadi Elneel', NULL, 13),
(13, 'النقابة – المحامين', NULL, 13),
(14, 'النقابة – الصحفيين', NULL, 13),
(15, 'النقابة – المهندسين', NULL, 13),
(16, 'النقابة – المعلمين', NULL, 13),
(18, 'النقابة – الأهلي', NULL, 13),
(19, 'النقابة – الجهاز المركزي للمحاسبات', NULL, 13);

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
CREATE TABLE IF NOT EXISTS `doctors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `doctorName` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city_id` int DEFAULT NULL,
  `address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `docFees` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contactno` bigint DEFAULT NULL,
  `docEmail` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doctorImage` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_city` (`city_id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `doctorName`, `city_id`, `address`, `docFees`, `contactno`, `docEmail`, `doctorImage`, `password`, `creationDate`, `updationDate`) VALUES
(14, 'باسم لاشين', 21, 'صقر قريش شارع 9 عماره 5', '1200', 1202982739, 'basem@example.com', '1755160713_Screenshot 2025-08-11 112311.png', '$2y$10$qaJp6JwGr0mQLBJ6BY.lpO3E/3wIUHBETsAEh7ktnZWLFdjaZddlK', '2025-08-14 08:38:33', '2025-08-29 03:30:55'),
(25, 'دكتور أحمد محمد', 19, 'شارع 21 فيصل', '1000', 1011111111, 'ahmed1@example.com', '1755164447_9810.webp', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(26, 'دكتور محمود علي', 18, 'شارع 2 الدقي', '1200', 1022222222, 'mahmoud2@example.com', '1755164213_1077.webp', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(27, 'دكتورة سارة حسن', 21, 'شارع 3 المعادي', '1500', 1033333333, 'sara3@example.com', '1755164240_1959.jpeg', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(28, 'دكتور كريم سامي', 19, 'شارع 4 أكتوبر', '1300', 1044444444, 'karim4@example.com', '1755164275_5860.webp', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(31, 'دكتور وليد فتحي', 18, 'شارع 7 المهندسين', '1400', 1077777777, 'waleed7@example.com', '1755160713_Screenshot 2025-08-11 112311.png', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(32, 'دكتورة هالة سعيد', 19, 'شارع 8 الهرم', '1200', 1088888888, 'hala8@example.com', '1755160713_Screenshot 2025-08-11 112311.png', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(33, 'دكتور سامح نبيل', 21, 'شارع 9 التجمع الخامس', '1500', 1099999999, 'sameh9@example.com', '1755160713_Screenshot 2025-08-11 112311.png', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(34, 'دكتورة ليلى إبراهيم', 19, 'شارع 10 حدائق الأهرام', '1300', 1010101010, 'leila10@example.com', '1755160713_Screenshot 2025-08-11 112311.png', 'e10adc3949ba59abbe56e057f20f883e', '2025-08-14 09:08:13', '2025-08-29 03:30:55'),
(35, 'دكتور سيد راجح', 18, 'الخشب محطة متروا البحوث عمار 44 الدور الاول', '0', 1202982739, 'sayed@example.com', '1755248677_Picsart_25-08-11_11-46-42-588.jpg', '96e79218965eb72c92a549dd5a330112', '2025-08-15 09:04:37', '2025-08-29 03:30:55'),
(36, 'محمد عمر', 21, 'شارع احمد عربي', '00', 1202982739, 'mohamed@example.com', '1755540408_images (1).jpeg', 'd41d8cd98f00b204e9800998ecf8427e', '2025-08-18 18:06:48', '2025-08-29 03:30:55'),
(37, 'عبدالله جديد', 19, 'البوابه الاولي ', '00', 120254654, 'abdo@example.com', '1755692587_Picsart_25-08-11_11-46-42-588.jpg', 'd41d8cd98f00b204e9800998ecf8427e', '2025-08-20 12:23:07', '2025-08-29 03:30:55');

-- --------------------------------------------------------

--
-- Table structure for table `doctorslog`
--

DROP TABLE IF EXISTS `doctorslog`;
CREATE TABLE IF NOT EXISTS `doctorslog` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uid` int DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `logout` varchar(255) DEFAULT NULL,
  `status` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `doctorslog`
--

INSERT INTO `doctorslog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(1, 1, 'anujk123@test.com', 0x3a3a3100000000000000000000000000, '2024-05-16 05:19:33', NULL, 1),
(2, 1, 'anujk123@test.com', 0x3a3a3100000000000000000000000000, '2024-05-16 09:01:03', '16-05-2024 02:37:32 PM', 1),
(3, NULL, 'sayed', 0x3a3a3100000000000000000000000000, '2025-08-13 19:38:13', NULL, 0),
(4, NULL, 'sayed', 0x3a3a3100000000000000000000000000, '2025-08-13 19:38:25', NULL, 0),
(5, NULL, 'sayed', 0x3a3a3100000000000000000000000000, '2025-08-13 19:38:39', NULL, 0),
(6, NULL, 'admin', 0x3a3a3100000000000000000000000000, '2025-08-13 19:41:05', NULL, 0),
(7, NULL, 'admin', 0x3a3a3100000000000000000000000000, '2025-08-13 19:41:37', NULL, 0),
(8, NULL, 'sayed', 0x3a3a3100000000000000000000000000, '2025-08-13 20:29:48', NULL, 0),
(9, NULL, 'sayed', 0x3a3a3100000000000000000000000000, '2025-08-13 20:30:21', NULL, 0),
(10, NULL, 'sayed', 0x3a3a3100000000000000000000000000, '2025-08-13 20:30:37', NULL, 0),
(11, NULL, 'sayed', 0x3a3a3100000000000000000000000000, '2025-08-13 20:30:53', NULL, 0),
(12, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 09:05:06', NULL, 0),
(13, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 09:05:20', NULL, 0),
(14, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 09:22:14', NULL, 0),
(15, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 09:22:27', NULL, 0),
(16, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 09:23:20', NULL, 0),
(17, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 10:52:18', '15-08-2025 04:26:06 PM', 1),
(18, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 10:59:17', NULL, 1),
(19, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 11:38:35', NULL, 0),
(20, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 11:38:46', NULL, 1),
(21, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 11:39:32', NULL, 1),
(22, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-16 08:16:32', NULL, 1),
(23, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-16 09:29:18', NULL, 1),
(24, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-18 09:46:33', NULL, 0),
(25, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-18 09:58:44', NULL, 1),
(26, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-18 18:12:14', NULL, 1),
(27, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-20 12:33:23', NULL, 1),
(28, 35, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-25 11:55:01', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_requests`
--

DROP TABLE IF EXISTS `doctor_requests`;
CREATE TABLE IF NOT EXISTS `doctor_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `specialization` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `clinic_address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `experience_years` int DEFAULT NULL,
  `cv_file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_proof` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('قيد المراجعة','مقبول','مرفوض') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'قيد المراجعة',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_requests`
--

INSERT INTO `doctor_requests` (`id`, `fullname`, `email`, `phone`, `specialization`, `clinic_address`, `experience_years`, `cv_file`, `payment_proof`, `status`, `created_at`) VALUES
(1, 'بشتت', 's@s', '090909', 'بنمسشس', 'بتنمشمن', 112, NULL, 'pay_68a9b2d1b5f89.webp', '', '2025-08-23 12:23:45'),
(2, 'نلبخح', 'S@S', '0100222233', 'اسنان', 'تبسيشت', 2, 'cv_68aa120827bf1.jpeg', 'pay_68aa120828356.png', 'قيد المراجعة', '2025-08-23 19:10:00'),
(3, 'اعان', 'S@s', '34135453', 'jjjjjjjjjjjjjjjjjj', 'jhlkjlkjlkjl', 2, 'cv_68ac4ef809f5a.png', 'pay_68ac4ef80a771.png', 'قيد المراجعة', '2025-08-25 11:54:32');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedules`
--

DROP TABLE IF EXISTS `doctor_schedules`;
CREATE TABLE IF NOT EXISTS `doctor_schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `doctorId` int NOT NULL,
  `day_of_week` enum('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') COLLATE utf8mb4_general_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_interval_minutes` int NOT NULL DEFAULT '30',
  `capacity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_sched_doctor` (`doctorId`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_schedules`
--

INSERT INTO `doctor_schedules` (`id`, `doctorId`, `day_of_week`, `start_time`, `end_time`, `slot_interval_minutes`, `capacity`, `created_at`) VALUES
(1, 25, 'Sunday', '10:00:00', '12:00:00', 30, 5, '2025-08-29 04:04:36'),
(2, 14, 'Sunday', '09:00:00', '11:00:00', 30, 1, '2025-08-29 09:12:59'),
(3, 14, 'Wednesday', '14:00:00', '16:00:00', 30, 1, '2025-08-29 09:12:59'),
(4, 25, 'Monday', '10:00:00', '12:00:00', 30, 1, '2025-08-29 09:12:59'),
(5, 25, 'Thursday', '15:00:00', '17:00:00', 30, 1, '2025-08-29 09:12:59'),
(6, 26, 'Tuesday', '09:00:00', '11:00:00', 30, 1, '2025-08-29 09:12:59'),
(7, 26, 'Friday', '13:00:00', '15:00:00', 30, 1, '2025-08-29 09:12:59'),
(8, 27, 'Monday', '11:00:00', '13:00:00', 30, 1, '2025-08-29 09:12:59'),
(9, 27, 'Thursday', '14:00:00', '16:00:00', 30, 1, '2025-08-29 09:12:59'),
(10, 28, 'Wednesday', '10:00:00', '12:00:00', 30, 1, '2025-08-29 09:12:59'),
(11, 28, 'Friday', '15:00:00', '17:00:00', 30, 1, '2025-08-29 09:12:59');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_slots`
--

DROP TABLE IF EXISTS `doctor_slots`;
CREATE TABLE IF NOT EXISTS `doctor_slots` (
  `id` int NOT NULL AUTO_INCREMENT,
  `schedule_id` int NOT NULL,
  `slot_date` date NOT NULL,
  `slot_time` time NOT NULL,
  `capacity` int NOT NULL DEFAULT '1',
  `booked_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_schedule_date_time` (`schedule_id`,`slot_date`,`slot_time`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_slots`
--

INSERT INTO `doctor_slots` (`id`, `schedule_id`, `slot_date`, `slot_time`, `capacity`, `booked_count`, `created_at`) VALUES
(1, 1, '2025-09-01', '09:00:00', 1, 0, '2025-08-29 09:16:33'),
(2, 1, '2025-09-01', '09:30:00', 1, 0, '2025-08-29 09:16:33'),
(3, 1, '2025-09-01', '10:00:00', 1, 0, '2025-08-29 09:16:33'),
(4, 1, '2025-09-01', '10:30:00', 1, 0, '2025-08-29 09:16:33'),
(5, 1, '2025-09-04', '14:00:00', 1, 0, '2025-08-29 09:16:33'),
(6, 1, '2025-09-04', '14:30:00', 1, 0, '2025-08-29 09:16:33'),
(7, 1, '2025-09-04', '15:00:00', 1, 0, '2025-08-29 09:16:33'),
(8, 1, '2025-09-04', '15:30:00', 1, 0, '2025-08-29 09:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `governorates`
--

DROP TABLE IF EXISTS `governorates`;
CREATE TABLE IF NOT EXISTS `governorates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `governorates`
--

INSERT INTO `governorates` (`id`, `name`) VALUES
(1, 'القاهرة'),
(2, 'الجيزة');

-- --------------------------------------------------------

--
-- Table structure for table `price_lists`
--

DROP TABLE IF EXISTS `price_lists`;
CREATE TABLE IF NOT EXISTS `price_lists` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `year` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_price_lists_year` (`year`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `price_lists`
--

INSERT INTO `price_lists` (`id`, `year`) VALUES
(8, 2018),
(9, 2019),
(10, 2020),
(11, 2021),
(12, 2022),
(13, 2023);

-- --------------------------------------------------------

--
-- Table structure for table `price_list_items`
--

DROP TABLE IF EXISTS `price_list_items`;
CREATE TABLE IF NOT EXISTS `price_list_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `price_list_id` bigint UNSIGNED NOT NULL,
  `service_id` bigint UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_price_list_service` (`price_list_id`,`service_id`),
  KEY `idx_pli_price_list` (`price_list_id`),
  KEY `idx_pli_service` (`service_id`)
) ENGINE=InnoDB AUTO_INCREMENT=122 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `price_list_items`
--

INSERT INTO `price_list_items` (`id`, `price_list_id`, `service_id`, `price`) VALUES
(19, 8, 23, 120.00),
(20, 9, 23, 150.00),
(21, 10, 23, 150.00),
(22, 11, 23, 200.00),
(23, 12, 23, 250.00),
(24, 13, 23, 250.00),
(25, 8, 22, 200.00),
(26, 9, 22, 250.00),
(27, 10, 22, 250.00),
(28, 11, 22, 200.00),
(29, 12, 22, 300.00),
(30, 13, 22, 350.00),
(31, 8, 24, 300.00),
(32, 9, 24, 400.00),
(33, 10, 24, 400.00),
(34, 11, 24, 400.00),
(35, 12, 24, 400.00),
(36, 13, 24, 250.00),
(37, 8, 25, 200.00),
(38, 9, 25, 550.00),
(39, 10, 25, 550.00),
(40, 11, 25, 550.00),
(41, 12, 25, 550.00),
(42, 13, 25, 600.00),
(43, 8, 26, 700.00),
(44, 9, 26, 250.00),
(45, 10, 26, 750.00),
(46, 11, 26, 1000.00),
(47, 12, 26, 1000.00),
(48, 13, 26, 1200.00),
(49, 8, 27, 300.00),
(50, 9, 27, 350.00),
(51, 10, 27, 250.00),
(52, 11, 27, 350.00),
(53, 12, 27, 350.00),
(54, 13, 27, 450.00),
(55, 8, 17, 200.00),
(56, 9, 17, 440.00),
(57, 10, 17, 440.00),
(58, 11, 17, 250.00),
(59, 12, 17, 250.00),
(60, 13, 17, 350.00),
(61, 8, 15, 300.00),
(62, 9, 15, 350.00),
(63, 10, 15, 350.00),
(64, 11, 15, 400.00),
(65, 12, 15, 400.00),
(66, 13, 15, 500.00),
(67, 8, 30, 300.00),
(68, 9, 30, 400.00),
(69, 10, 30, 400.00),
(70, 11, 30, 500.00),
(71, 12, 30, 500.00),
(72, 13, 30, 350.00),
(73, 8, 34, 450.00),
(74, 9, 34, 600.00),
(75, 10, 34, 600.00),
(76, 11, 34, 400.00),
(77, 12, 34, 700.00),
(78, 13, 34, 850.00),
(79, 8, 20, 200.00),
(80, 9, 20, 150.00),
(81, 10, 20, 200.00),
(82, 11, 20, 200.00),
(83, 12, 20, 200.00),
(84, 13, 20, 250.00),
(85, 8, 8, 800.00),
(86, 9, 8, 1000.00),
(87, 10, 8, 1000.00),
(88, 11, 8, 1000.00),
(89, 12, 8, 1000.00),
(90, 13, 8, 1200.00),
(91, 8, 9, 2000.00),
(92, 9, 9, 2500.00),
(93, 10, 9, 2500.00),
(94, 11, 9, 2500.00),
(95, 12, 9, 2500.00),
(96, 13, 9, 2500.00),
(97, 8, 21, 400.00),
(98, 9, 21, 400.00),
(99, 10, 21, 150.00),
(100, 11, 21, 400.00),
(101, 12, 21, 400.00),
(102, 13, 21, 600.00),
(103, 8, 36, 450.00),
(104, 9, 36, 500.00),
(105, 10, 36, 500.00),
(106, 11, 36, 600.00),
(107, 12, 36, 600.00),
(108, 13, 36, 450.00),
(109, 8, 19, 120.00),
(110, 9, 19, 40.00),
(111, 10, 19, 40.00),
(112, 11, 19, 40.00),
(113, 12, 19, 40.00),
(114, 13, 19, 50.00);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`) VALUES
(8, 'طربوش بورسلين سيراميك للوحدة', NULL),
(9, 'طربوش زيركونيم مصنع بالكمبيوتر', NULL),
(10, 'طربوش مؤقت مصنع بالعيادة', NULL),
(11, 'طربوش مؤقت مصنع بالمعمل', NULL),
(12, 'طقم أسنان كامل أكريلك بالمعمل (عادي)', NULL),
(13, 'نصف طقم أسنان أكريلك بالمعمل (عادي)', NULL),
(14, 'تركيب سنة أو ضرس أكريلك (الأول)', NULL),
(15, 'حشو كمبوزيت', NULL),
(16, 'حشو جلاس أيونمر', NULL),
(17, 'حشو ضرس مملغم', NULL),
(18, 'كشف', NULL),
(19, 'اشعة', NULL),
(20, 'علاج عصب السنة اللبنية', NULL),
(21, 'تركيب طربوش معدن صب غير نفيس بدون وجه', NULL),
(22, 'خلع ضرس العقل عادي', NULL),
(23, 'خلع الضرس او جذر عادي', NULL),
(24, 'خلع جراحي لضرس عقل مدفون في اللثة فقط', NULL),
(25, 'خلع جراحي لضرس عقل مدفون جزئيا في العظم', NULL),
(26, 'خلع جراحي لضرس عقل مدفون كاملا في العظم', NULL),
(27, 'خلع ضرس جراحيا', NULL),
(28, 'استئصال كيس صغير بالفك بدون خلع', NULL),
(29, 'استئصال كيس كبير بالفك بدون خلع', NULL),
(30, 'علاج الجذور بدون حشو للأسنان الأماميه', NULL),
(31, 'اعادة علاج الجذور بدون حشو للأسنان الأماميه', NULL),
(32, 'علاج الجذور بدون حشو للأسنان الأماميه روتاري', NULL),
(33, 'علاج الجذور بدون حشو للضروس الامامية و الخلفية روتاري', NULL),
(34, 'علاج الجذور بدون حشو للضروس الامامية و الخلفية', NULL),
(35, 'اعادة علاج الجذور بدون حشو للضروس الامامية و الخلفية', NULL),
(36, 'دعامة فايبر جلاس', NULL),
(37, 'ازالة الرواسب الجيرية بالفكين (كافيترون)', NULL),
(38, 'تلميع الأسنان', NULL),
(39, 'جراحه اللثة الصديدية لكل جزء من 6 اجزاء بالفك', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactus`
--

DROP TABLE IF EXISTS `tblcontactus`;
CREATE TABLE IF NOT EXISTS `tblcontactus` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contactno` bigint DEFAULT NULL,
  `message` longtext COLLATE utf8mb4_general_ci,
  `PostingDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `AdminRemark` longtext COLLATE utf8mb4_general_ci,
  `LastupdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `IsRead` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcontactus`
--

INSERT INTO `tblcontactus` (`id`, `fullname`, `email`, `contactno`, `message`, `PostingDate`, `AdminRemark`, `LastupdationDate`, `IsRead`) VALUES
(1, 'Anuj kumar', 'anujk30@test.com', 1425362514, 'This is for testing purposes.   This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.This is for testing purposes.', '2024-04-20 16:52:03', NULL, '2024-05-14 09:27:15', NULL),
(2, 'Anuj kumar', 'ak@gmail.com', 1111122233, 'This is for testing', '2024-04-23 13:13:41', 'Contact the patient', '2024-04-27 13:13:57', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblmedicalhistory`
--

DROP TABLE IF EXISTS `tblmedicalhistory`;
CREATE TABLE IF NOT EXISTS `tblmedicalhistory` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `PatientID` int DEFAULT NULL,
  `ToothNumber` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Diagnosis` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `TreatmentDone` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Medications` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Notes` longtext COLLATE utf8mb4_general_ci,
  `NextAppointment` date DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblmedicalhistory`
--

INSERT INTO `tblmedicalhistory` (`ID`, `PatientID`, `ToothNumber`, `Diagnosis`, `TreatmentDone`, `Medications`, `Notes`, `NextAppointment`, `CreationDate`) VALUES
(7, 6, '12', 'تسوس بسيط', 'حشو مؤقت', 'مسكنات فقط', 'المريض يحتاج متابعة بعد أسبوع', '2025-08-22', '2025-08-14 22:02:00'),
(8, 6, '14', 'التهاب لثوي', 'تنظيف الأسنان', 'مطهر فم', 'المريض يحتاج متابعة بعد أسبوعين', '2025-08-29', '2025-08-14 22:02:00'),
(9, 6, '16', 'تسوس متوسط', 'حشو دائم', 'مسكن عند الحاجة', 'ملاحظة: المريض يعاني من حساسية', '2025-09-05', '2025-08-14 22:02:00'),
(10, 6, '18', 'كسر سن', 'تركيب تاج مؤقت', 'مسكنات', 'تقييم بعد شهر', '2025-09-12', '2025-08-14 22:02:00'),
(11, 6, '11', 'تسوس بسيط', 'حشو مؤقت', 'مسكنات فقط', 'المريض بحاجة لمتابعة', '2025-08-25', '2025-08-14 22:02:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblpage`
--

DROP TABLE IF EXISTS `tblpage`;
CREATE TABLE IF NOT EXISTS `tblpage` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `PageType` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PageTitle` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PageDescription` mediumtext COLLATE utf8mb4_general_ci,
  `Email` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `MobileNumber` bigint DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `OpenningTime` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblpage`
--

INSERT INTO `tblpage` (`ID`, `PageType`, `PageTitle`, `PageDescription`, `Email`, `MobileNumber`, `UpdationDate`, `OpenningTime`) VALUES
(1, 'aboutus', 'About Us', '<ul style=\"padding: 0px; margin-right: 0px; margin-bottom: 1.313em; margin-left: 1.655em;\" times=\"\" new=\"\" roman\";=\"\" font-size:=\"\" 14px;=\"\" text-align:=\"\" center;=\"\" background-color:=\"\" rgb(255,=\"\" 246,=\"\" 246);\"=\"\"><li style=\"text-align: left;\"><font color=\"#000000\">The Health Data and Information Management System (HDMIS) is designed for Any Hospital to replace their existing manual, paper based system. The new system is to control the following information; patient information, room availability, staff and operating room schedules, and patient invoices. These services are to be provided in an efficient, cost effective manner, with the goal of reducing the time and resources currently required for such tasks.</font></li><li style=\"text-align: left;\"><font color=\"#000000\">A significant part of the operation of any hospital involves the acquisition, management and timely retrieval of great volumes of information. This information typically involves; patient personal information and medical history, staff information, room and ward scheduling, staff scheduling, operating theater scheduling and various facilities waiting lists. All of this information must be managed in an efficient and cost wise fashion so that an institution\'s resources may be effectively utilized HMS will automate the management of the hospital making it more efficient and error free. It aims at standardizing data, consolidating data ensuring data integrity and reducing inconsistencies.&nbsp;</font></li></ul>', NULL, NULL, '2020-05-20 07:21:52', NULL),
(2, 'contactus', 'Contact Details', 'Chandigarh University,\r\nABC, XYZ, India', 'info@gmail.com', 123567890, '2020-05-20 07:24:07', '9 am To 8 Pm');

-- --------------------------------------------------------

--
-- Table structure for table `tblpatient`
--

DROP TABLE IF EXISTS `tblpatient`;
CREATE TABLE IF NOT EXISTS `tblpatient` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Docid` int DEFAULT NULL,
  `PatientName` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PatientContno` bigint DEFAULT NULL,
  `PatientEmail` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PatientGender` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PatientAdd` longtext COLLATE utf8mb4_general_ci,
  `PatientAge` int DEFAULT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PatientMedhis` longtext COLLATE utf8mb4_general_ci,
  `Allergies` mediumtext COLLATE utf8mb4_general_ci,
  `ToothChart` json DEFAULT NULL,
  `TreatmentPlan` longtext COLLATE utf8mb4_general_ci,
  `LastVisitDate` date DEFAULT NULL,
  `NextAppointment` date DEFAULT NULL,
  `XrayImages` mediumtext COLLATE utf8mb4_general_ci,
  `Notes` longtext COLLATE utf8mb4_general_ci,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblpatient`
--

INSERT INTO `tblpatient` (`ID`, `Docid`, `PatientName`, `PatientContno`, `PatientEmail`, `PatientGender`, `PatientAdd`, `PatientAge`, `profile_picture`, `PatientMedhis`, `Allergies`, `ToothChart`, `TreatmentPlan`, `LastVisitDate`, `NextAppointment`, `XrayImages`, `Notes`, `CreationDate`, `UpdationDate`) VALUES
(6, 1, 'محمد أحمد', 20123456789, 'mohamed.ahmed@example.com', 'ذكر', 'القاهرة، مصر', 35, 'https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png', 'سابقا تم علاج تسوس', 'لا يوجد', '{}', 'حشو ضرس 36', '2025-08-01', '2025-09-01', '', 'ملاحظات إضافية', '2025-08-14 21:22:23', NULL),
(7, 2, 'سارة علي', 20198765432, 'sara.ali@example.com', 'أنثى', 'الإسكندرية، مصر', 28, '', 'مشكلة في اللثة', 'حساسية من بعض الأدوية', '{}', 'تنظيف الأسنان + تبييض', '2025-08-03', '2025-09-05', '', 'ملاحظات إضافية', '2025-08-14 21:22:23', NULL),
(8, 3, 'أحمد مصطفى', 20111223344, 'ahmed.mostafa@example.com', 'ذكر', 'الجيزة، مصر', 42, '', 'حشو ضرس سابق', 'لا يوجد', '{}', 'حشو ضرس 46', '2025-08-02', '2025-09-02', '', 'ملاحظات إضافية', '2025-08-14 21:22:23', NULL),
(9, 6, 'محمد احمد عمر ', 120298273, 'said.rageh66@gmial.com', 'ذكر', 'شارع الشهيدر رجح مدينة قلين', 30, 'uploads/1755335848_profile.jpg', 'حشو عصب قبل كده', 'مادة تالخدير', NULL, 'تركيب طربوش علي اربع جلسات', '2025-08-15', '2025-08-14', '[\"uploads\\/1755335848_xray_0.txt\"]', 'المريض تعبان طينه', '2025-08-16 09:17:28', NULL),
(10, 35, 'السيد محمد ', 20020202, 'ass@mai', 'ذكر', 'عزبة راجب الحمرتاب', 12, 'uploads/1755511339_profile.jpg', 'حشو عصب قبلكده', 'المخدر', NULL, 'حشوا عصب علي تلت جلسات', '2025-08-27', '2025-08-29', '[\"uploads\\/1755511339_xray_0.jpg\"]', 'المريض كان بيسرخ', '2025-08-18 10:02:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

DROP TABLE IF EXISTS `userlog`;
CREATE TABLE IF NOT EXISTS `userlog` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uid` int DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `logout` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userlog`
--

INSERT INTO `userlog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(1, 1, 'johndoe12@test.com', 0x3a3a3100000000000000000000000000, '2024-05-15 03:41:48', '23-08-2025 02:12:53 AM', 1),
(2, 2, 'amitk@gmail.com', 0x3a3a3100000000000000000000000000, '2024-05-16 09:08:06', '16-05-2024 02:41:06 PM', 1),
(3, 6, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-14 22:47:49', NULL, 1),
(4, NULL, 'basem@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 10:56:20', NULL, 0),
(5, 6, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-15 11:10:55', NULL, 1),
(6, 6, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-16 08:41:32', NULL, 1),
(7, 6, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-16 09:28:56', '16-08-2025 02:59:03 PM', 1),
(8, NULL, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-18 18:14:05', NULL, 0),
(9, 6, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-18 18:14:14', NULL, 1),
(10, 6, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-20 12:39:00', NULL, 1),
(11, 6, 'sayed@example.com', 0x3a3a3100000000000000000000000000, '2025-08-21 09:01:24', NULL, 1),
(12, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-22 08:41:11', NULL, 0),
(13, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-22 08:41:35', NULL, 0),
(14, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-22 08:42:38', NULL, 0),
(15, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-22 09:01:51', '22-08-2025 02:33:43 PM', 1),
(16, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-22 09:08:17', NULL, 1),
(17, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-22 19:16:54', NULL, 1),
(18, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-22 19:20:20', NULL, 1),
(19, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-22 20:43:16', NULL, 1),
(20, 15, '01000000000', 0x3a3a3100000000000000000000000000, '2025-08-22 22:18:28', '23-08-2025 07:19:21 AM', 1),
(21, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-23 01:49:47', NULL, 1),
(22, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-23 01:59:14', NULL, 1),
(23, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-23 10:49:53', '23-08-2025 04:27:38 PM', 1),
(24, NULL, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-23 11:21:10', NULL, 0),
(25, 14, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-23 11:21:25', '23-08-2025 04:54:57 PM', 1),
(26, NULL, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-24 18:42:21', NULL, 0),
(27, NULL, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-24 18:42:44', NULL, 0),
(28, 16, '01202020202', 0x3a3a3100000000000000000000000000, '2025-08-24 18:43:54', NULL, 1),
(29, NULL, '22222222222', 0x3a3a3100000000000000000000000000, '2025-08-25 10:45:10', NULL, 0),
(30, NULL, '01111111111', 0x3a3a3100000000000000000000000000, '2025-08-25 10:45:33', NULL, 0),
(31, 17, '01777777777', 0x3a3a3100000000000000000000000000, '2025-08-25 11:16:06', NULL, 1),
(32, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-27 10:53:16', NULL, 0),
(33, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-27 10:53:23', NULL, 0),
(34, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-27 10:53:32', NULL, 0),
(35, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-27 12:48:30', NULL, 1),
(36, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-27 19:23:24', NULL, 0),
(37, NULL, '01044445555', 0x3a3a3100000000000000000000000000, '2025-08-27 19:23:42', NULL, 0),
(38, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-27 19:24:21', NULL, 1),
(39, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-27 19:33:50', NULL, 1),
(40, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-28 05:15:51', '28-08-2025 10:54:05 AM', 1),
(41, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-28 05:24:27', '28-08-2025 11:46:59 AM', 1),
(42, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-28 06:18:05', NULL, 1),
(43, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-28 06:20:09', '28-08-2025 11:54:56 AM', 1),
(44, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-28 06:25:09', NULL, 1),
(45, NULL, '01202982739', 0x3a3a3100000000000000000000000000, '2025-08-28 12:10:33', NULL, 0),
(46, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-28 12:10:45', NULL, 1),
(47, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-28 12:11:12', NULL, 1),
(48, 44, '01044444444', 0x3a3a3100000000000000000000000000, '2025-08-29 09:09:08', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullName` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` longtext COLLATE utf8mb4_general_ci,
  `gender` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `regDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `number_card` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `card_picture` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `idx_users_company` (`company_id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullName`, `address`, `gender`, `email`, `password`, `regDate`, `updationDate`, `phone`, `company_id`, `number_card`, `profile_picture`, `card_picture`) VALUES
(44, 'sayed', '45454584', 'male', NULL, 'da594b8b314157e6b7e20d7d5ea682c8', '2025-08-27 12:46:52', '2025-08-27 15:37:17', '01044444444', 11, '464654', 'user_44.jpg', 'profile_uploads/card_68aefe3cb1c5d.jpg');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments_new`
--
ALTER TABLE `appointments_new`
  ADD CONSTRAINT `fk_app_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_app_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_app_slot` FOREIGN KEY (`slot_id`) REFERENCES `doctor_slots` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_app_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appointments_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `fk_governorate` FOREIGN KEY (`governorate_id`) REFERENCES `governorates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `fk_companies_price_list` FOREIGN KEY (`price_list_id`) REFERENCES `price_lists` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `fk_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD CONSTRAINT `fk_sched_doctor` FOREIGN KEY (`doctorId`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_slots`
--
ALTER TABLE `doctor_slots`
  ADD CONSTRAINT `fk_slot_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `doctor_schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `price_list_items`
--
ALTER TABLE `price_list_items`
  ADD CONSTRAINT `fk_pli_price_list` FOREIGN KEY (`price_list_id`) REFERENCES `price_lists` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pli_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
