-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 10:39 AM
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
-- Database: `buyers_king`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total_price` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `product_id`, `quantity`, `total_price`, `order_date`) VALUES
(1, 3, 3, 1, 20, '2026-01-26 04:16:30'),
(2, 2, 3, 1, 20, '2026-01-26 04:23:21'),
(3, 2, 3, 3, 60, '2026-01-26 04:23:52'),
(4, 2, 10, 3, 54000, '2026-01-26 04:30:06'),
(5, 2, 10, 1, 18000, '2026-01-26 04:32:11'),
(6, 2, 9, 3, 60000, '2026-01-26 04:32:46'),
(7, 2, 5, 4, 80000, '2026-01-26 04:34:09'),
(8, 2, 5, 4, 80000, '2026-01-26 04:35:47'),
(9, 2, 9, 1, 20000, '2026-01-26 04:41:27'),
(10, 2, 6, 3, 45000, '2026-01-27 16:01:25'),
(11, 2, 5, 1, 20000, '2026-01-27 17:24:00'),
(12, 2, 5, 1, 20000, '2026-01-27 17:28:25'),
(13, 2, 5, 4, 80000, '2026-01-27 17:36:21'),
(14, 2, 5, 4, 80000, '2026-01-27 17:44:12'),
(15, 2, 7, 9, 135000, '2026-01-27 17:50:57'),
(16, 2, 5, 3, 60000, '2026-01-27 17:54:01');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock`, `image`) VALUES
(5, 'nasi Goreng', 20000, 7, 'assets/products/nasi_goreng.jpg'),
(6, 'Sate', 15000, 13, 'assets/products/sate.jpg\r\n'),
(7, 'Ayam Geprek', 15000, 1, 'assets/products/ayam_geprek.jpg\r\n'),
(8, 'Soto', 15000, 8, 'assets/products/soto.jpg\r\n'),
(9, 'Ayam Penyet', 20000, 17, 'assets/products/ayam_penyet.jpg\r\n'),
(10, 'Nasi uduk', 18000, 10, 'assets/products/nasi_uduk.jpg\r\n'),
(11, 'Nasi Kuning', 14000, 9, 'assets/products/nasi_kuning.jpg\r\n'),
(13, 'Bakso', 12000, 18, 'assets/products/1769658179_5f987b42d0c89d80b849d4e2abc69013.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','buyer') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(2, 'admin', '$2y$10$LIprXQUMu5oDvTI1Z1qSIOFQoHeVVwdClFMtbdy.QUhcKYygCdkWG', 'admin'),
(3, 'buyer', '$2y$10$LIprXQUMu5oDvTI1Z1qSIOFQoHeVVwdClFMtbdy.QUhcKYygCdkWG', 'buyer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
