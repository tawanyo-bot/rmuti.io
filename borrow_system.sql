
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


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
  `parentId` varchar(20) DEFAULT NULL,
  `relation` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `classGroup` varchar(50) DEFAULT NULL,
  `uniformFee` decimal(10,2) DEFAULT NULL,
  `supplyFee` decimal(10,2) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bankAccount` varchar(50) DEFAULT NULL,
  `bankName` varchar(100) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `consent` tinyint(1) DEFAULT NULL,
  `idcard_file` varchar(255) DEFAULT NULL,
  `house_file` varchar(255) DEFAULT NULL,
  `transfer_slip` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `borrow_forms` (`id`, `user_id`, `parentName`, `phone`, `address`, `studentName`, `idcard`, `classYear`, `major`, `eduYear`, `parentId`, `relation`, `dob`, `age`, `classGroup`, `uniformFee`, `supplyFee`, `email`, `bankAccount`, `bankName`, `note`, `consent`, `idcard_file`, `house_file`, `transfer_slip`, `created_at`) VALUES
(10, 3, 'แม่มึง ตาย', '0957834088', '789', 'ทนงทวย อยากเย็ดหีน้องจ๋อมแจ๋ม', '12345678912346', 'ปวช.2', 'ช่างยนต์', '2568', '12345678912347', 'มารดา', '2006-07-08', 20, 'ห้องน้องจ๋อมแจ๋ม', 970.00, 260.00, 'zephyr272423@gmail.com', '123-456-789-22', 'แม่มึง ตาย', 'จะเอาเงินไปตีกระหรี่ น้องจ๋อมแจ๋ม แม่งเล่นตัวไม่ให้กูเย็ดสักที\r\nกูท้อกูรำคาญเลยเลิกคุยแม่งเลย แล้วไปตีกระหรี่อยู่ โรงแรม บีบี โฮเทล ริมบึงแก่นนครเอาง่ายดี\r\n', 1, 'uploads/idcard_file_68fe1ba60e6bf.jpg', 'uploads/house_file_68fe1ba60e763.png', 'uploads/transfer_slip_68fe1ba60e7d3.jpg', '2025-10-26 13:01:26'),
(11, 1, 'พ่อมึง ', '0812345678', '123', 'หีน้องจ๋อมแจ๋ม ดิว่ะ', '12345678912345', 'ปวช.1', 'ช่างยนต์', '2568', '12345678912345', 'บิดา', '2006-05-06', 20, 'ห้องน้องจ๋อมแจ๋ม', 950.00, 260.00, 'sumo0647805668@gamil.com', '123-456-789-11', 'พ่อมึง ตาย', 'ควย', 1, 'uploads/idcard_file_68fe52b799165.png', 'uploads/house_file_68fe52b799278.png', 'uploads/transfer_slip_68fe52b799332.png', '2025-10-26 16:56:23');

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `student_id`, `fullname`, `phone`, `email`, `password`, `created_at`, `role`) VALUES
(1, '888', 'หี ใหญ่', '0812345678', 'sumo0647805668@gamil.com', '$2y$10$qFa2wt75KuhGLq3ihth.l.ZFk/Zrus2/2ANqwcpKPls1BblIqwBCW', '2025-10-25 11:18:30', 'user'),
(2, '777', 'หี ควย ', '0855505560', 'sewkuy6@gmail.com', '$2y$10$knntgtU/IpyLlodwVmXRAOILrIO518xFotS2Lvn/ictu8RmvfkWFa', '2025-10-26 12:01:18', 'admin'),
(3, '666', 'ทนงทวย อยากเย็ดหีน้องจ๋อมแจ๋ม', '0957834088', 'zephyr272423@gmail.com', '$2y$10$aOmNMCCELRVxV667XfePkOZxWT3IeAfweCdUzyz5/9./QvR0xzjJK', '2025-10-26 12:59:05', 'user');


ALTER TABLE `borrow_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);


ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `borrow_forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;


ALTER TABLE `borrow_forms`
  ADD CONSTRAINT `borrow_forms_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;
