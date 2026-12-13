-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 13, 2026 at 03:17 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kapelokal_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Hot Coffee', 'Freshly brewed hot espresso and classic coffee drinks'),
(2, 'Iced Coffee', 'Chilled espresso beverages and signature cold brews'),
(3, 'Pastries', 'Freshly baked muffins, croissants, and cafe snacks');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `delivery_address` varchar(255) NOT NULL,
  `status` enum('Pending','Preparing','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `order_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_id`, `quantity`, `total_price`, `delivery_address`, `status`, `order_date`) VALUES
(1, 2, 3, 2, 180.00, '123 Rizal Ave, Batangas City', 'Delivered', '2026-12-13 13:22:02'),
(2, 2, 5, 1, 80.00, '123 Rizal Ave, Batangas City', 'Preparing', '2026-12-13 13:22:02'),
(3, 3, 4, 2, 220.00, '45 P. Burgos St, Batangas City', 'Pending', '2026-12-13 13:22:02');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 0,
  `image_path` varchar(255) DEFAULT '',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `description`, `price`, `stock_qty`, `image_path`, `created_at`) VALUES
(1, 1, 'Caramel Macchiato', 'Rich espresso with steamed milk and vanilla caramel drizzle', 130.00, 30, 'assets/uploads/item_1797171316_566.webp', '2026-12-13 13:22:02'),
(2, 1, 'Spanish Latte', 'Smooth espresso blended with sweetened condensed milk', 120.00, 25, 'assets/uploads/item_1797171279_507.webp', '2026-12-13 13:22:02'),
(3, 2, 'Iced Coffee', 'Chilled signature brewed coffee over ice', 90.00, 100, 'assets/uploads/item_1797171207_503.webp', '2026-12-13 13:22:02'),
(4, 2, 'Iced Latte', 'Double-shot espresso poured over cold fresh milk', 110.00, 80, 'assets/uploads/item_1797171132_609.webp', '2026-12-13 13:22:02'),
(5, 3, 'Blueberry Muffin', 'Soft baked muffin loaded with sweet blueberries', 80.00, 60, 'assets/uploads/item_1797171063_326.webp', '2026-12-13 13:22:02'),
(6, 3, 'Butter Croissant', 'Flaky, golden French-style baked croissant', 75.00, 50, 'assets/uploads/item_1797171026_201.webp', '2026-12-13 13:22:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'KapeLokal Admin', 'admin@kapelokal.com', '$2y$10$KUzs.MaRHWPEaNc2EUQ44u9kd6bIn0BJ4X8t4mn0l8WO5k6nmqxb2', 'admin', '2026-12-13 13:22:02'),
(2, 'Juan Dela Cruz', 'juan@email.com', '$2y$10$KUzs.MaRHWPEaNc2EUQ44u9kd6bIn0BJ4X8t4mn0l8WO5k6nmqxb2', 'customer', '2026-12-13 13:22:02'),
(3, 'Maria Santos', 'maria@email.com', '$2y$10$KUzs.MaRHWPEaNc2EUQ44u9kd6bIn0BJ4X8t4mn0l8WO5k6nmqxb2', 'customer', '2026-12-13 13:22:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
