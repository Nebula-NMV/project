-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2025 at 08:26 PM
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
-- Database: `speed1`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`cart_id`, `user_id`, `item_id`, `shop_id`, `amount`, `created_at`) VALUES
(34, 21, 13, 8, 1, '2025-09-20 02:22:42');

-- --------------------------------------------------------

--
-- Table structure for table `codes`
--

CREATE TABLE `codes` (
  `code_id` int(11) NOT NULL,
  `code` varchar(100) NOT NULL,
  `amount` int(11) NOT NULL,
  `code_type` enum('shop','platform') NOT NULL,
  `shop_id` int(11) DEFAULT NULL,
  `discount` int(11) NOT NULL,
  `minimum` int(11) NOT NULL,
  `expires` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `codes`
--

INSERT INTO `codes` (`code_id`, `code`, `amount`, `code_type`, `shop_id`, `discount`, `minimum`, `expires`, `created_at`) VALUES
(10, 'Nebula', 10, 'platform', NULL, 10, 20, '2025-09-20 21:40:00', '2025-09-18 14:40:16'),
(11, 'loveQ10', 10, 'platform', NULL, 10, 11, '2025-09-20 09:31:00', '2025-09-19 02:31:42'),
(12, 'www', 10, 'platform', NULL, 10, 20, '2025-09-21 09:13:00', '2025-09-20 02:13:11');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(11) NOT NULL,
  `expense_title` varchar(255) NOT NULL,
  `expense_detail` text NOT NULL,
  `expense_amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`expense_id`, `expense_title`, `expense_detail`, `expense_amount`, `expense_date`, `created_at`) VALUES
(5, 'ทดสอบ', 'ทดสอบ123', 100.00, '2025-09-18', '2025-09-18 14:19:52');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_type` enum('have','dont_have') NOT NULL,
  `status_item` enum('enable','disable','hidden') NOT NULL,
  `description` mediumtext NOT NULL,
  `img_item` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`item_id`, `item_name`, `shop_id`, `amount`, `price`, `stock_type`, `status_item`, `description`, `img_item`, `created_at`) VALUES
(12, 'ai gen', 8, 5, 10.00, 'have', 'enable', 'เอาไว้ทดสอบการซื้อขายสินค้า', 'item_68cc1ab72bbab.png,item_68cc1ab72bd56.png,item_68cc1ab72be9c.jpg', '2025-09-18 14:44:07'),
(13, 'note', 8, 1, 10.00, 'have', 'enable', 'ยังไม่มี', 'item_68ce0f8a27f36.png,item_68ce0f8a28130.png,item_68ce0f8a28266.png', '2025-09-20 02:20:58');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `tel` varchar(10) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','seller','user') NOT NULL,
  `status` enum('enable','disable','wait','fix') NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `otp` varchar(6) DEFAULT NULL,
  `otp_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`user_id`, `username`, `tel`, `email`, `password`, `role`, `status`, `note`, `created_at`, `otp`, `otp_expires`) VALUES
(17, 'admin', '0882407628', 'nebula.nmv@gmail.com', '$2y$10$L.fW3tgP.N9CiG2BolWEs..biPitnbSPdYbwB4F7.Lm/19AJaGDvO', 'admin', 'enable', NULL, '2025-09-18 14:16:29', NULL, NULL),
(18, 'seller', '0000000000', 'panupongsuriyan6@gmail.com', '$2y$10$8aG0PT4lw549tV8pQDdiwO5pkdz23sjWN8q7LhhWUc5.gph/JPOZ2', 'seller', 'enable', '', '2025-09-18 14:24:10', '$2y$10', '2025-09-20 05:23:18'),
(19, 'seller1', '1111111111', 'panupongsuriyan7@gmail.com', '$2y$10$CEQ6RPl3SeySi.LaOKeR0OrCZz6.aDGdbdFNTnh13mFX2HwdplKhi', 'seller', 'fix', 'โปรดแก้ไขสักอย่าง', '2025-09-18 14:28:40', NULL, NULL),
(20, 'seller2', '2222222222', 'panupongsuriyan8@gmail.com', '$2y$10$5jxnRvSYgSxtcQSWPUouxuzhE6bVdbkRZn2kgXc5h93EhO1HGStUq', 'seller', 'wait', NULL, '2025-09-18 14:38:38', NULL, NULL),
(21, 'user', '0825919724', 'nebula29.6.2000@gmail.com', '$2y$10$vkXBbYvoa6bSxHbO8RNJsOsEZ3.dUU05uzdG1XvbC4CKicgLwjh2S', 'user', 'enable', NULL, '2025-09-18 14:46:56', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `status_order` enum('pending','paid','shipped','completed','cancelled') DEFAULT 'pending',
  `payment` enum('promptpay','creditcard','cod') NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `shop_id`, `status_order`, `payment`, `total_price`, `created_at`) VALUES
(63, 21, 8, 'completed', 'promptpay', 10.00, '2025-09-18 15:01:58'),
(64, 21, 8, 'completed', 'promptpay', 10.00, '2025-08-07 15:02:56'),
(65, 21, 8, '', 'promptpay', 10.00, '2025-09-18 15:37:22'),
(66, 21, 8, 'completed', 'promptpay', 10.00, '2025-09-18 15:39:00'),
(67, 21, 8, '', 'promptpay', 10.00, '2025-09-19 02:39:58'),
(68, 21, 8, '', 'promptpay', 10.00, '2025-09-19 02:40:37'),
(69, 21, 8, '', 'promptpay', 10.00, '2025-09-19 02:49:26'),
(70, 21, 8, '', 'promptpay', 10.00, '2025-09-19 02:49:34'),
(71, 21, 8, 'completed', 'promptpay', 10.00, '2025-09-19 02:50:30'),
(72, 21, 8, '', 'promptpay', 10.00, '2025-09-19 04:42:53'),
(73, 21, 8, '', 'promptpay', 10.00, '2025-09-19 04:43:34'),
(74, 21, 8, '', 'promptpay', 10.00, '2025-09-20 02:23:52'),
(75, 21, 8, 'completed', 'promptpay', 10.00, '2025-09-20 02:24:35');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('success','unsuccess') DEFAULT 'unsuccess'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `item_id`, `amount`, `price`, `status`) VALUES
(54, 63, 12, 1, 10.00, 'unsuccess'),
(55, 64, 12, 1, 10.00, 'success'),
(56, 65, 12, 1, 10.00, 'unsuccess'),
(57, 66, 12, 2, 10.00, 'success'),
(58, 67, 12, 1, 10.00, 'unsuccess'),
(59, 68, 12, 1, 10.00, 'unsuccess'),
(60, 69, 12, 1, 10.00, 'unsuccess'),
(61, 70, 12, 1, 10.00, 'unsuccess'),
(62, 71, 12, 1, 10.00, 'success'),
(63, 72, 12, 1, 10.00, 'unsuccess'),
(64, 73, 12, 1, 10.00, 'unsuccess'),
(65, 74, 12, 2, 10.00, 'unsuccess'),
(66, 75, 12, 2, 10.00, 'success');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `comment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `item_id`, `rating`, `comment`, `comment_date`) VALUES
(3, 21, 12, 4, 'aaaa', '2025-09-19 02:53:05');

-- --------------------------------------------------------

--
-- Table structure for table `shop`
--

CREATE TABLE `shop` (
  `shop_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `shop_name` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `national_id_card` varchar(255) NOT NULL,
  `book_bank_id` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `img_national` varchar(255) NOT NULL,
  `img_book_bank` varchar(255) NOT NULL,
  `user_verification` varchar(255) NOT NULL,
  `img_logo` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop`
--

INSERT INTO `shop` (`shop_id`, `first_name`, `last_name`, `shop_name`, `user_id`, `national_id_card`, `book_bank_id`, `bank_name`, `img_national`, `img_book_bank`, `user_verification`, `img_logo`, `description`, `created_at`) VALUES
(8, 'ภาณุพงศ์', 'สุริยันต์', 'Nebula_Shop', 18, '1740101108844', '111111111111111', 'kasikornbank', '68cc160a6c2a0_Mirage.jpg', '68cc160a6c2a6_30398440-b887-43ac-97fe-79381a3f133e.jpg', '68cc160a6c2a7_Gemini_Generated_Image_lw5vo1lw5vo1lw5v.png', 'logo_68cc1ba275fc4.png', 'ยังไม่มีคำอธิบายร้านค้า บราๆๆๆ', '2025-09-18 14:24:10'),
(9, 'ภภภภ', 'สสสส', 'Nebula_Shop1', 19, '1740101108843', '222222222222222', '', '68cc171846806_Mirage.jpg', '68cc171846811_30398440-b887-43ac-97fe-79381a3f133e.jpg', '68cc171846814_Gemini_Generated_Image_lw5vo1lw5vo1lw5v.png', '', '', '2025-09-18 14:28:40'),
(10, 'ฟฟฟฟฟ', 'หหหหห', 'Nebula_Shop2', 20, '2222222222222', '222222222222221', 'kasikornbank', '68cc196ee53f1_Mirage.jpg', '68cc196ee53f6_30398440-b887-43ac-97fe-79381a3f133e.jpg', '68cc196ee53f7_Gemini_Generated_Image_lw5vo1lw5vo1lw5v.png', '', '', '2025-09-18 14:38:38');

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `stock_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `type` enum('user_pass','gift','link','no_type') NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `gift` varchar(255) DEFAULT NULL,
  `link` text DEFAULT NULL,
  `status` enum('sell','sold') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `buy_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stocks`
--

INSERT INTO `stocks` (`stock_id`, `item_id`, `type`, `username`, `password`, `details`, `gift`, `link`, `status`, `created_at`, `buy_at`) VALUES
(15, 12, 'user_pass', '1', '1', 'สินค้า 1', '', '', 'sold', '2025-09-18 14:44:52', '2025-09-18 15:03:31'),
(16, 12, 'user_pass', '2', '2', 'สินค้า 2', '', '', 'sold', '2025-09-18 14:45:02', '2025-09-18 15:39:39'),
(17, 12, 'user_pass', '3', '3', '3', '', '', 'sold', '2025-09-18 14:45:17', '2025-09-18 15:39:39'),
(18, 12, 'user_pass', '4', '4', '4', '', '', 'sold', '2025-09-18 14:45:23', '2025-09-19 02:51:42'),
(19, 12, 'user_pass', '5', '5', '5', '', '', 'sold', '2025-09-18 14:57:11', '2025-09-20 02:25:10'),
(20, 12, 'user_pass', '6', '6', '6', '', '', 'sold', '2025-09-18 14:58:09', '2025-09-20 02:25:10'),
(21, 12, 'user_pass', '7', '7', '7', '', '', 'sell', '2025-09-18 14:58:16', NULL),
(22, 12, 'user_pass', '8', '8', '8', '', '', 'sell', '2025-09-18 15:43:31', NULL),
(23, 12, 'user_pass', '9', '9', '9', '', '', 'sell', '2025-09-18 15:43:38', NULL),
(24, 12, 'user_pass', '10', '10', '10', '', '', 'sell', '2025-09-18 15:43:44', NULL),
(25, 12, 'user_pass', '11', '11', '11', '', '', 'sell', '2025-09-18 15:43:50', NULL),
(26, 13, 'user_pass', 'e-market', '0123456', 'id game', '', '', 'sell', '2025-09-20 02:21:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_type` enum('deposit','withdraw') NOT NULL,
  `status` enum('pending','completed','failed') NOT NULL DEFAULT 'pending',
  `slip` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `user_id`, `amount`, `transaction_type`, `status`, `slip`, `created_at`) VALUES
(38, 18, 10.00, 'deposit', 'completed', NULL, '2025-09-18 15:03:24'),
(39, 18, 10.00, 'deposit', 'completed', NULL, '2025-09-18 15:28:08'),
(40, 18, 10.00, 'withdraw', 'completed', 'slip_40_1758249460.png', '2025-09-18 15:28:35'),
(41, 18, 19.00, 'deposit', 'completed', NULL, '2025-09-18 15:39:34'),
(42, 18, 10.00, 'withdraw', 'pending', NULL, '2025-09-19 02:47:31'),
(43, 18, 9.50, 'deposit', 'completed', NULL, '2025-09-19 02:51:33'),
(44, 18, 19.00, 'deposit', 'completed', NULL, '2025-09-20 02:25:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `fk_cart_user` (`user_id`),
  ADD KEY `fk_cart_item` (`item_id`),
  ADD KEY `fk_cart_shop` (`shop_id`);

--
-- Indexes for table `codes`
--
ALTER TABLE `codes`
  ADD PRIMARY KEY (`code_id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `fk_codes_shop` (`shop_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `fk_item_shop` (`shop_id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_user` (`user_id`),
  ADD KEY `fk_orders_shop` (`shop_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `fk_orderitems_order` (`order_id`),
  ADD KEY `fk_orderitems_item` (`item_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `shop`
--
ALTER TABLE `shop`
  ADD PRIMARY KEY (`shop_id`),
  ADD UNIQUE KEY `shop_user` (`user_id`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `codes`
--
ALTER TABLE `codes`
  MODIFY `code_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shop`
--
ALTER TABLE `shop`
  MODIFY `shop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_item` FOREIGN KEY (`item_id`) REFERENCES `item` (`item_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_shop` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`shop_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `member` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `codes`
--
ALTER TABLE `codes`
  ADD CONSTRAINT `fk_codes_shop` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`shop_id`) ON DELETE SET NULL;

--
-- Constraints for table `item`
--
ALTER TABLE `item`
  ADD CONSTRAINT `fk_item_shop` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`shop_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_shop` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`shop_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `member` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_orderitems_item` FOREIGN KEY (`item_id`) REFERENCES `item` (`item_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_orderitems_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `shop`
--
ALTER TABLE `shop`
  ADD CONSTRAINT `shop_user` FOREIGN KEY (`user_id`) REFERENCES `member` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `member` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
