-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2026 at 06:18 PM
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
-- Database: `borrow_forms`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrow_forms`
--

CREATE TABLE `borrow_forms` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `parentName` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `studentName` varchar(100) DEFAULT NULL,
  `idcard` varchar(20) DEFAULT NULL,
  `classYear` varchar(20) DEFAULT NULL,
  `major` varchar(50) DEFAULT NULL,
  `eduYear` varchar(10) DEFAULT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `parentId` varchar(20) DEFAULT NULL,
  `relation` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `classGroup` varchar(50) DEFAULT NULL,
  `uniformFee` decimal(10,2) DEFAULT NULL,
  `supplyFee` decimal(10,2) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bankName` varchar(100) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `consent` tinyint(1) DEFAULT NULL,
  `idcard_file` varchar(255) DEFAULT NULL,
  `house_file` varchar(255) DEFAULT NULL,
  `bookbank_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `address_subdistrict` varchar(100) DEFAULT NULL,
  `address_district` varchar(100) DEFAULT NULL,
  `address_province` varchar(100) DEFAULT NULL,
  `address_zipcode` varchar(20) DEFAULT NULL,
  `self_name` varchar(150) DEFAULT NULL,
  `self_position` varchar(150) DEFAULT NULL,
  `self_idcard` varchar(20) DEFAULT NULL,
  `self_office` varchar(150) DEFAULT NULL,
  `self_department` varchar(150) DEFAULT NULL,
  `self_ministry` varchar(150) DEFAULT NULL,
  `self_house_no` varchar(50) DEFAULT NULL,
  `self_soi` varchar(100) DEFAULT NULL,
  `self_road` varchar(100) DEFAULT NULL,
  `self_subdistrict` varchar(100) DEFAULT NULL,
  `self_district` varchar(100) DEFAULT NULL,
  `self_province` varchar(100) DEFAULT NULL,
  `self_zipcode` varchar(20) DEFAULT NULL,
  `self_phone` varchar(30) DEFAULT NULL,
  `ktb_case` varchar(50) DEFAULT NULL,
  `bank_branch` varchar(100) DEFAULT NULL,
  `bank_type` varchar(50) DEFAULT NULL,
  `bank_name` varchar(150) DEFAULT NULL,
  `bank_account` varchar(50) DEFAULT NULL,
  `notify_sms` tinyint(1) DEFAULT 0,
  `notify_email` tinyint(1) DEFAULT 0,
  `notify_phone` varchar(20) DEFAULT NULL,
  `notify_email_address` varchar(100) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_forms`
--

INSERT INTO `borrow_forms` (`id`, `user_id`, `parentName`, `phone`, `address`, `studentName`, `idcard`, `classYear`, `major`, `eduYear`, `semester`, `parentId`, `relation`, `dob`, `age`, `classGroup`, `uniformFee`, `supplyFee`, `email`, `bankName`, `note`, `consent`, `idcard_file`, `house_file`, `bookbank_file`, `created_at`, `updated_at`, `address_subdistrict`, `address_district`, `address_province`, `address_zipcode`, `self_name`, `self_position`, `self_idcard`, `self_office`, `self_department`, `self_ministry`, `self_house_no`, `self_soi`, `self_road`, `self_subdistrict`, `self_district`, `self_province`, `self_zipcode`, `self_phone`, `ktb_case`, `bank_branch`, `bank_type`, `bank_name`, `bank_account`, `notify_sms`, `notify_email`, `notify_phone`, `notify_email_address`, `status`) VALUES
(26, 7, 'มังกร', '0957834088', 'asd', 'ตะวัน ยศศักดิ์', '1100401268109', 'ปวช.2', 'ไฟฟ้า', '2568', NULL, '11041268109', 'บิดา', '2025-11-06', 20, 'tc2r1', 950.00, 260.00, 'tawanyossak@gmail.com', 'กรุงไทย', 'dfg', 1, 'uploads/idcard_file_69136c11c11cf.jpg', 'uploads/house_file_69136c11c13e5.jpg', '', '2025-11-11 17:02:09', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 'pending'),
(38, 5, 'ธนกร', NULL, '184/7', 'ตะวัน ยศศักดิ์', '1100401268109', 'ปวช.3', 'คอมพิวเตอร์ธุรกิจ', '2568', '1', NULL, NULL, NULL, NULL, NULL, 950.00, 260.00, NULL, NULL, '123', 1, '69a440519cd9c_1772372049.png', '69a440519dcd6_1772372049.jpg', '69a440519dec1_1772372049.jpg', '2026-03-01 13:34:09', '2026-03-01 13:55:35', 'เมือง', 'เมือง', 'ขอนแก่น', '40000', 'ตะวัน ยศศักดิ์', 'นักเรียน', '1100401268109', 'คอม', 'เด็กช่าง', 'ทำทรง', '184/7', '-', '-', 'ในเมือง', 'เมือง', 'ขอนแก่น', '40000', '0926252251', 'external', 'ขอนแก่น', 'กระแสรายวัน', 'กสิกรไทย', '456-9874-123', 1, 0, '0926252251', '', 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `borrow_forms`
--
ALTER TABLE `borrow_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrow_forms`
--
ALTER TABLE `borrow_forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
