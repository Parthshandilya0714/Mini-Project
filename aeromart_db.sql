-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 22, 2026 at 07:59 PM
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
-- Database: `aeromart_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `m_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `msg_text` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` varchar(20) DEFAULT 'text',
  `is_read` tinyint(1) DEFAULT 0,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`m_id`, `sender_id`, `receiver_id`, `product_id`, `msg_text`, `file_path`, `file_type`, `is_read`, `timestamp`) VALUES
(8, 8, 1, 1, 'Hi, I am interested in your listing. Is it available?', NULL, 'text', 0, '2026-04-03 18:22:00'),
(9, 8, 1, 1, 'is it available or not ??', 'chat_media/1775240540_339_1774808322_default_png.jpeg', 'image', 0, '2026-04-03 18:22:20');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `p_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Active','Sold','Rejected') DEFAULT 'Pending',
  `p_condition` enum('Like New','Minor Dents','Heavily Used') DEFAULT 'Like New',
  `admin_remarks` text DEFAULT NULL,
  `image2_path` varchar(255) DEFAULT '',
  `image3_path` varchar(255) DEFAULT '',
  `model_path` varchar(255) DEFAULT '',
  `image2` varchar(255) DEFAULT '',
  `image3` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`p_id`, `student_id`, `title`, `price`, `category`, `image`, `status`, `p_condition`, `admin_remarks`, `image2_path`, `image3_path`, `model_path`, `image2`, `image3`) VALUES
(1, 1, 'lab manual ', 180, 'Books', '1774806167_lab_manual.png.png', 'Active', 'Like New', NULL, '', '', '', '', ''),
(2, 1, 'cup', 180, 'Hostel', '1774808322_default.png.jpeg', 'Pending', '', NULL, '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `t_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `t_type` enum('Purchase','Recharge','Withdrawal') NOT NULL,
  `p_id` int(11) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `erp_id` varchar(50) DEFAULT 'NIET-PENDING',
  `branch` varchar(50) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `wallet_balance` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `erp_id`, `branch`, `year`, `role`, `wallet_balance`) VALUES
(1, 'sdife', 'test@niet.co.in', '$2y$10$nxPSLXlge.GRPnshZKUDC.Qc9iAJWFY.AM24mQgF79AAp41biBQCa', '0241mcsd043', 'M.Tech(INT)', '2nd', 'student', 734.00),
(2, 'Parth', '0241mcsd043@niet.co.in', '$2y$10$LqY/SVthQhTsBoYo7YM4Te0TIOferhfIkLKnDbvBqooVjtljxP7sy', 'NIET-PENDING', NULL, NULL, 'student', 500.00),
(3, 'Palak', '0241mcsd048@niet.co.in', '$2y$10$vD0LdeM.yaRwcBt.0K888OXU5GMezWtq6Fa8cfrHRq4lgX7aENixa', 'NIET-PENDING', NULL, NULL, 'student', 500.00),
(4, 'Abhay', '0241mcsd046@niet.co.in', '$2y$10$jikrguoMt812XTfx90x4/uih.lNlkhVVgjkcxYweF/iSqTvmfXQsq', '0241mcsd046', 'M.Tech INT', '2nd', 'student', 500.00),
(5, 'suman', 'suman@niet.co.in', '$2y$10$rJQA2phW05PlY5g3RdK3yenWOhMvKOtiv8EPSQUU7qS/mmNzQS8xK', '0241mcsd047', 'M.TECH(INT)', '2nd', 'student', 500.00),
(6, 'Aman', '0241csai032@niet.co.in', '$2y$10$Q9gd/osBy9Q7qF/laWjbZ.G0HtKOX.vtbHhFRgV.ChEGQ33RirA6y', '0241csai032', 'CSE(AI)', '3rd', 'student', 500.00),
(7, 'Ansh Singh', 'anshsingh@niet.co.in', '$2y$10$89Gtsge8vb3YxHO9qj3jT.xQjSCk15Yth8GkVLe6ImeUUEjoJ0ezq', '0241csds043', 'CSE(DS)', '2nd', 'student', 0.00),
(8, 'Palak Tiwari', 'palaktiwari@niet.co.in', '$2y$10$YoWSc0/w6J7/YixVaxcXkuAsqcZbIyBiNfmf0Opg6ZJodwV5Q0iii', '0251mcsd048', 'M.TECH(INT)', '1st', 'student', 0.00),
(9, 'Kush', 'kush@niet.co.in', '$2y$10$elN2jtBHbY.G3o.4dzHoueGnQuSYbISOklBBCzucgVD0b1An2wQr2', '2501mcsd043', 'CSE', '1st', 'student', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `wallet_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`m_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`p_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`t_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`wallet_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `t_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `wallet_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `wallets`
--
ALTER TABLE `wallets`
  ADD CONSTRAINT `wallets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
