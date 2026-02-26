-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 05:27 PM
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
-- Database: `bncc`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `id_account` int(10) UNSIGNED NOT NULL,
  `username_account` varchar(100) NOT NULL,
  `email_account` varchar(150) NOT NULL,
  `password_account` varchar(255) NOT NULL,
  `salt_account` varchar(255) NOT NULL,
  `role_account` enum('admin','user') NOT NULL DEFAULT 'user',
  `login_count_account` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`id_account`, `username_account`, `email_account`, `password_account`, `salt_account`, `role_account`, `login_count_account`, `created_at`) VALUES
(1, 'admin', 'admin@bncc.ac.th', 'placeholder', 'placeholder', 'admin', 0, '2026-02-26 23:27:25');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `id_member` int(10) UNSIGNED NOT NULL,
  `id_account` int(10) UNSIGNED NOT NULL,
  `prefix` enum('นาย','นางสาว') NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `class_level` varchar(50) NOT NULL,
  `major` varchar(100) NOT NULL,
  `major_work` varchar(100) NOT NULL,
  `birthdate` date NOT NULL,
  `house_no` varchar(20) NOT NULL DEFAULT '',
  `soi` varchar(100) NOT NULL DEFAULT '',
  `road` varchar(100) NOT NULL DEFAULT '',
  `subdistrict` varchar(100) NOT NULL DEFAULT '',
  `district` varchar(100) NOT NULL DEFAULT '',
  `province` varchar(100) NOT NULL DEFAULT '',
  `zipcode` varchar(10) NOT NULL DEFAULT '',
  `phone` varchar(20) NOT NULL DEFAULT '',
  `father_name` varchar(200) NOT NULL DEFAULT '',
  `mother_name` varchar(200) NOT NULL DEFAULT '',
  `guardian_prefix` enum('นาย','นาง','นางสาว') NOT NULL DEFAULT 'นาย',
  `guardian_name` varchar(200) NOT NULL DEFAULT '',
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id_news` int(10) UNSIGNED NOT NULL,
  `title` varchar(300) NOT NULL,
  `content` text NOT NULL,
  `image_url` varchar(500) NOT NULL DEFAULT '',
  `link_url` varchar(500) NOT NULL DEFAULT '',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id_news`, `title`, `content`, `image_url`, `link_url`, `start_date`, `end_date`, `is_active`, `created_by`, `created_at`) VALUES
(1, 'เปิดรับสมัครสมาชิก อวท. ประจำปีการศึกษา 2568', 'องค์การนักวิชาชีพในอนาคตแห่งประเทศไทย วิทยาลัยพณิชยการบางนา เปิดรับสมัครสมาชิกใหม่แล้ววันนี้ นักเรียน-นักศึกษาทุกระดับชั้นสามารถสมัครได้ผ่านระบบออนไลน์ โดยไม่มีค่าใช้จ่าย', '', 'samak.html', '2025-05-01', '2025-06-30', 1, 1, '2026-02-26 23:27:25'),
(2, 'ผลการประกวด/แข่งขันทักษะวิชาชีพ ระดับจังหวัด ปีการศึกษา 2567', 'ขอแสดงความยินดีกับนักเรียน-นักศึกษาที่ได้รับรางวัลจากการแข่งขันทักษะวิชาชีพ ระดับจังหวัด ประจำปีการศึกษา 2567 สร้างชื่อเสียงให้กับวิทยาลัยพณิชยการบางนา', '', '', '2025-04-01', NULL, 1, 1, '2026-02-26 23:27:25'),
(3, 'กำหนดการประชุมใหญ่สามัญ อวท. ปีการศึกษา 2568', 'อวท. วิทยาลัยพณิชยการบางนา ขอเชิญสมาชิกทุกท่านเข้าร่วมประชุมใหญ่สามัญประจำปีการศึกษา 2568 เพื่อเลือกตั้งคณะกรรมการชุดใหม่', '', '', '2025-03-15', NULL, 1, 1, '2026-02-26 23:27:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id_account`),
  ADD UNIQUE KEY `email_account` (`email_account`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id_member`),
  ADD KEY `fk_member_account` (`id_account`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id_news`),
  ADD KEY `fk_news_account` (`created_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id_account` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `id_member` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id_news` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `fk_member_account` FOREIGN KEY (`id_account`) REFERENCES `account` (`id_account`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `fk_news_account` FOREIGN KEY (`created_by`) REFERENCES `account` (`id_account`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
