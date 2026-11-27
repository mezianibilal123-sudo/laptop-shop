-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 09:41 AM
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
-- Database: `shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, ' Laptops & Computers'),
(2, ' Smartphones'),
(3, 'Accessories & Gear');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `status` enum('pending','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `paymethod` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `address`, `city`, `status`, `created_at`, `paymethod`, `user_id`) VALUES
(1, 'Bilal Meziani', '0777837054', 'Des Forces Armée Royales', 'Rabat', 'pending', '2026-08-16 15:55:11', 'cod', 9),
(2, 'Bilal Meziani', '0777837054', 'Des Forces Armée Royales', 'Fes', 'pending', '2026-08-16 15:57:07', 'cod', 9),
(3, 'Bilal Meziani', '0777837054', 'Des Forces Armée Royales', 'Fes', 'pending', '2026-08-16 17:15:02', 'cod', 9),
(4, 'Bilal Meziani', '0777837054', 'Des Forces Armée Royales', 'Fes', 'pending', '2026-08-19 18:04:37', 'cod', 9),
(5, 'marwan', '0666327612', 'salam 54', 'Fes', 'pending', '2026-08-19 20:13:12', 'cod', 11),
(6, 'Bilal Meziani', '0777837054', 'Des Forces Armée Royales', 'Fes', 'pending', '2026-09-01 16:16:03', 'cod', 9),
(7, 'Bilal Meziani', '0777837054', 'Des Forces Armée Royales', 'Fes', 'pending', '2026-09-04 23:31:22', 'cod', 9),
(8, 'karimo', '0707055447', 'hey al azhar number 3', 'Marrakech', 'pending', '2026-11-21 20:31:27', 'cod', 16),
(9, 'karimo', '0777054322', 'hay l wayfa ', 'Marrakech', 'pending', '2026-11-21 20:32:05', 'cod', 16);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(5, 5, 29, 1, 1222.00),
(6, 6, 28, 1, 1599.00),
(7, 7, 29, 1, 1222.00),
(8, 8, 28, 1, 1500.00),
(9, 9, 29, 1, 1222.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `brand` varchar(30) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `brand`, `category_id`, `name`, `price`, `quantity`, `created_at`) VALUES
(28, 'lenove', 1, 'lenovo slim 7i ', 1500.00, 10, '2026-08-18 18:11:35'),
(29, 'hp', 1, 'hp dertsca', 1222.00, 25, '2026-08-18 18:17:54'),
(51, 'HP Pavilion 15', 1, 'Core i5, 8GB RAM, 512GB SSD', 6500.00, 15, '2026-11-27 08:36:10'),
(52, 'Lenovo IdeaPad 3', 1, 'Ryzen 5, 8GB RAM, 256GB SSD', 5200.00, 20, '2026-11-27 08:36:10'),
(53, 'Dell Inspiron 15', 1, 'Core i7, 16GB RAM, 512GB SSD', 6900.00, 10, '2026-11-27 08:36:10'),
(54, 'ASUS VivoBook 15', 1, 'Core i5, 8GB RAM, 512GB SSD', 5800.00, 12, '2026-11-27 08:36:10'),
(55, 'Acer Aspire 5', 1, 'Core i5, 16GB RAM, 512GB SSD', 5400.00, 18, '2026-11-27 08:36:10'),
(56, 'Samsung Galaxy A54', 2, '128GB, 6.4 inch AMOLED', 3600.00, 30, '2026-11-27 08:36:10'),
(57, 'iPhone 13', 2, '128GB, A15 Bionic', 6200.00, 8, '2026-11-27 08:36:10'),
(58, 'Xiaomi Redmi Note 12', 2, '128GB, 6.67 inch AMOLED', 2300.00, 40, '2026-11-27 08:36:10'),
(59, 'Oppo Reno 8', 2, '256GB, 50MP camera', 3100.00, 22, '2026-11-27 08:36:10'),
(60, 'Realme 11', 2, '128GB, 5000mAh battery', 2000.00, 35, '2026-11-27 08:36:10'),
(61, 'Logitech Wireless Mouse', 3, 'Wireless, 2.4GHz USB receiver', 150.00, 60, '2026-11-27 08:36:10'),
(62, 'Mechanical Keyboard', 3, 'RGB backlight, blue switches', 350.00, 25, '2026-11-27 08:36:10'),
(63, 'USB-C Charger 65W', 3, 'Fast charging for laptops and phones', 220.00, 50, '2026-11-27 08:36:10'),
(64, 'Laptop Backpack', 3, 'Water-resistant, fits 15.6 inch', 280.00, 45, '2026-11-27 08:36:10'),
(65, 'Bluetooth Headphones', 3, 'Wireless, 20h battery life', 400.00, 28, '2026-11-27 08:36:10');

-- --------------------------------------------------------

--
-- Table structure for table `users_info`
--

CREATE TABLE `users_info` (
  `id` int(11) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `profile_image` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_info`
--

INSERT INTO `users_info` (`id`, `full_name`, `email`, `password`, `role`, `profile_image`) VALUES
(2, 'walid', 'walid@gmail.com', '$2y$10$sejZhBVPcclm4EBRFS7lAekD7TAif.WvC1zax.4lsvAHbONtfo0vG', 'admin', ''),
(5, 'karim', 'karim@gmail.com', '$2y$10$w9qUF9XpYTu9uiFLKjPNOOHQdpOqXAJQR3PI6EsAt728Q7c/wrqVm', 'user', ''),
(9, 'bilal', 'bilalgood124@gmail.com', '$2y$10$rhk/cpW/TIP5KzlScICi/OY0Xuc/k1WwGg7PCczE.OwES4TKrc3vq', 'user', 'avatar_9_1790294468.png'),
(11, '', 'marwan@gmail.com', '$2y$10$Ab0X3W1Ts9SC2GO57zgs1uhepn5zbw6AS1ILKBXil/7.JjYYBnAx.', 'user', 'avatar_11_1790296388.png'),
(12, 'ana', 'ana@gmail.com', '$2y$10$X9feQcY6mA13dS9yfQionelCW5H1cvLeZDReumiEfzuPZ9HCEvIcS', 'user', ''),
(16, 'krimo', 'karimo@gmail.com', '$2y$10$cspieWWsrTqizrTmcxrmfuCb5.HddPk5pjKooNmrYxiKDBWNjo/nG', 'user', 'avatar_16_1795768678.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users_info`
--
ALTER TABLE `users_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `users_info`
--
ALTER TABLE `users_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
