-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2026 at 03:44 PM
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
-- Database: `phpstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `uId` int(11) NOT NULL,
  `items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`items`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`uId`, `items`) VALUES
(6, '{\"3\":1}');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cId` int(11) NOT NULL,
  `NAME` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cId`, `NAME`, `description`) VALUES
(1, 'Operating Systems', 'Windows and Linux licenses'),
(2, 'Games', 'Steam, Origin, and Epic Games keys'),
(3, 'Antivirus', 'Security software for your PC'),
(4, 'VPN', NULL),
(5, 'Steam', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `oId` int(11) NOT NULL,
  `uId` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `STATUS` enum('pending','completed','canceled') DEFAULT 'pending',
  `payment_method` varchar(10) DEFAULT NULL,
  `oDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`oId`, `uId`, `total`, `STATUS`, `payment_method`, `oDate`) VALUES
(1, 2, 15.00, 'completed', 'PayPal', '2025-12-25 12:49:02'),
(4, 6, 49.00, 'completed', NULL, '2026-01-09 00:09:01'),
(5, 7, 48.00, 'completed', NULL, '2026-01-09 00:31:06'),
(6, 7, 77.00, 'completed', NULL, '2026-01-09 00:33:07'),
(7, 6, 126.00, 'completed', NULL, '2026-01-09 00:40:17'),
(8, 6, 14.00, 'completed', NULL, '2026-01-09 14:39:49');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `oId` int(11) DEFAULT NULL,
  `pId` int(11) DEFAULT NULL,
  `kId` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `oId`, `pId`, `kId`, `price`) VALUES
(1, 1, 1, 2, 15.00),
(3, 4, 3, 5, 49.00),
(4, 5, 8, 9, 28.00),
(5, 6, 3, 12, 49.00),
(6, 6, 8, 10, 28.00),
(7, 7, 3, 13, 49.00),
(8, 7, 3, 14, 49.00),
(9, 7, 8, 11, 28.00),
(10, 8, 1, 1, 14.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `pId` int(11) NOT NULL,
  `cId` int(11) DEFAULT NULL,
  `NAME` varchar(60) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(60) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_offer` tinyint(1) NOT NULL DEFAULT 0,
  `offer_price` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`pId`, `cId`, `NAME`, `description`, `price`, `image_url`, `is_active`, `created_at`, `is_offer`, `offer_price`) VALUES
(1, 1, 'Windows 10 Pro', 'Original License Key for 1 PC', 14.70, 'win10.webp', 1, '2025-12-25 12:49:02', 0, NULL),
(2, 1, 'Windows 11 Home', 'Latest OS from Microsoft', 20.50, 'win11.avif', 0, '2025-12-25 12:49:02', 0, NULL),
(3, 5, 'Elden Ring', 'Steam Key Global', 49.99, 'elden_ring.jpg', 1, '2025-12-25 12:49:02', 1, 24.99),
(8, 3, 'McAfee 12-month', '12 Month of Safe and Secure Desktop / Phone / Tablet - up to 2 Devices with McAfee', 28.59, '61BuSKy5JlL._AC_UF1000,1000_QL80_.jpg', 1, '2025-12-30 14:36:09', 1, 20);

-- --------------------------------------------------------

--
-- Table structure for table `product_keys`
--

CREATE TABLE `product_keys` (
  `kId` int(11) NOT NULL,
  `pId` int(11) DEFAULT NULL,
  `pkey` varchar(255) NOT NULL,
  `STATUS` enum('available','sold','reserved') DEFAULT 'available',
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_keys`
--

INSERT INTO `product_keys` (`kId`, `pId`, `pkey`, `STATUS`, `added_at`) VALUES
(1, 1, 'W10-AAAA-BBBB-CCCC', 'sold', '2025-12-25 12:49:02'),
(2, 1, 'W10-XXXX-YYYY-ZZZZ', 'sold', '2025-12-25 12:49:02'),
(3, 1, 'W10-1111-2222-3333', 'available', '2025-12-25 12:49:02'),
(4, 2, 'W11-QQQQ-WWWW-EEEE', 'sold', '2025-12-25 12:49:02'),
(5, 3, 'STEAM-ER-9999-8888', 'sold', '2025-12-25 12:49:02'),
(6, 1, 'WIN10-KQOW-E398-Y3K1', 'available', '2025-12-30 14:34:19'),
(7, 1, 'WIN10-E938-YMCJ-0482', 'available', '2025-12-30 14:34:19'),
(8, 1, 'WIN10-IU76-99IK-2919', 'available', '2025-12-30 14:34:19'),
(9, 8, 'MC-8475-KJRM-39SW-IE83-SLDK-WO102-KSDW-8043', 'sold', '2025-12-30 14:37:27'),
(10, 8, 'MC-9283-SKE3-OW92-SLOW-SSSS-SQ12-LOEI-2024-1201', 'sold', '2025-12-30 14:37:27'),
(11, 8, 'MC-34850-3911-3939-SKDO-3029-SLXM-1010-0000-1111', 'sold', '2025-12-30 14:37:27'),
(12, 3, 'zfdbfd-cmmg-sbgf-ggf', 'sold', '2025-12-31 19:11:11'),
(13, 3, 'KEWQ-WLSP-1029-1P1', 'sold', '2026-01-09 00:37:33'),
(14, 3, 'WWWW-LOOEP-30DL-DS32-WWW', 'sold', '2026-01-09 00:37:33'),
(15, 3, 'NOT-FOR-SALE-PUNK', 'available', '2026-01-09 00:37:33'),
(16, 3, 'SUKA-PLYAT-CS-GO', 'available', '2026-01-09 00:37:33'),
(17, 8, 'WORST-ANTI-VIRUS-EVER', 'available', '2026-01-09 00:38:34'),
(18, 8, 'DONT-BUY-THIS-SHIT', 'available', '2026-01-09 00:38:34'),
(19, 8, 'IT-IS-ASCAM-PAL', 'available', '2026-01-09 00:38:34'),
(20, 8, 'CIA-TRASH-PRO-GRAM', 'available', '2026-01-09 00:38:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uId` int(11) NOT NULL,
  `uName` varchar(50) NOT NULL,
  `uPass` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uId`, `uName`, `uPass`, `role`, `created_at`) VALUES
(1, 'AdminUser', 'admin123', 'admin', '2025-12-25 12:49:02'),
(2, 'JohnDoe', 'user2024', 'customer', '2025-12-25 12:49:02'),
(3, 'JaneSmith', 'jane_pass', 'customer', '2025-12-25 12:49:02'),
(6, 'abd', '$2y$10$5qvJQggTUQsMdoIfSHmbKeM/5k1QHJDwsuq.0wQAgngvro0HgWgVy', 'admin', '2026-01-08 14:04:19'),
(7, 'khalid', '$2y$10$U/SXIPC.xU60P6/Y1Ixg1uG7v3UJKFglU8N1QTiCBl/XBoQYho2ny', 'customer', '2026-01-08 14:10:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`uId`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cId`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`oId`),
  ADD KEY `uId` (`uId`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `oId` (`oId`),
  ADD KEY `pId` (`pId`),
  ADD KEY `kId` (`kId`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`pId`),
  ADD KEY `cId` (`cId`);

--
-- Indexes for table `product_keys`
--
ALTER TABLE `product_keys`
  ADD PRIMARY KEY (`kId`),
  ADD KEY `pId` (`pId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `oId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `pId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_keys`
--
ALTER TABLE `product_keys`
  MODIFY `kId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`uId`) REFERENCES `users` (`uId`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`uId`) REFERENCES `users` (`uId`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`oId`) REFERENCES `orders` (`oId`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`pId`) REFERENCES `products` (`pId`),
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`kId`) REFERENCES `product_keys` (`kId`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`cId`) REFERENCES `categories` (`cId`);

--
-- Constraints for table `product_keys`
--
ALTER TABLE `product_keys`
  ADD CONSTRAINT `product_keys_ibfk_1` FOREIGN KEY (`pId`) REFERENCES `products` (`pId`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
