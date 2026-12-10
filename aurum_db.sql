-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 12:50 PM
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
-- Database: `aurum_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$WvWiIb8ztj7nAlwlg1it6eK6tAs1zcuBt1hMS7tnb.VgfCtDjAmTK', 'admin@aurum.com', '2026-05-22 13:28:15');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_address` text NOT NULL,
  `work_phone` varchar(20) DEFAULT NULL,
  `cell_phone` varchar(20) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `remarks` text DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_address`, `work_phone`, `cell_phone`, `date_of_birth`, `category`, `quantity`, `remarks`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 'alia', 'karachi', 'nazimabad', '', '03124567889', '2000-01-01', 'Mixed', 3, 'Payment: Online | Note: order done', 100080.00, 'processing', '2026-05-22 13:58:13', '2026-05-22 14:00:00'),
(2, 'areeba', 'karachi', 'nazimabad', '', '03124567889', '2000-01-01', 'Mixed', 5, 'Payment: Online | Note: order done', 93130.00, 'shipped', '2026-05-22 14:06:21', '2026-05-22 14:08:29');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `product_price`, `quantity`) VALUES
(1, 1, 'Diamond Bracelet', 33360.00, 3),
(2, 2, 'Diamond Bracelet', 33360.00, 1),
(3, 2, 'Gold Earrings', 12510.00, 1),
(4, 2, 'Silver Necklace', 16680.00, 1),
(5, 2, 'Gold Pendant', 15290.00, 2);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` enum('Makeup','Jewelry') NOT NULL,
  `image_url` text DEFAULT NULL,
  `stock` int(11) DEFAULT 100,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category`, `image_url`, `stock`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Lipstick', 'Long-lasting matte finish.', 4170.00, 'Makeup', 'assets/images/products/1-lipstick.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(2, 'Gold Earrings', 'Elegant design for parties.', 12510.00, 'Jewelry', 'assets/images/products/2-gold-earrings.webp', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(3, 'Foundation', 'Smooth coverage for all skin types.', 6950.00, 'Makeup', 'assets/images/products/3-foundation.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(4, 'Silver Necklace', 'Minimalist style with charm.', 16680.00, 'Jewelry', 'assets/images/products/4-silver-necklace.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(5, 'Eyeshadow Palette', '12 vibrant shades palette.', 8340.00, 'Makeup', 'assets/images/products/5-eyeshadow-palette.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(6, 'Diamond Bracelet', 'Luxury piece for special occasions.', 33360.00, 'Jewelry', 'assets/images/products/6-diamond-bracelet.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(7, 'Blush Powder', 'Soft glow for natural look.', 5004.00, 'Makeup', 'assets/images/products/7-blush-powder.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(8, 'Gold Ring', 'Classic and timeless design.', 19460.00, 'Jewelry', 'assets/images/products/8-gold-ring.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(9, 'Mascara', 'Volume & length for lashes.', 5560.00, 'Makeup', 'assets/images/products/9-mascara.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(10, 'Gold Pendant', 'Elegant daily wear piece.', 15290.00, 'Jewelry', 'assets/images/products/10-gold-pendant.png', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(11, 'Compact Powder', 'Smooth and matte finish.', 6116.00, 'Makeup', 'assets/images/products/11-compact-powder.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(12, 'Gold Anklet', 'Trendy and stylish accessory.', 9730.00, 'Jewelry', 'assets/images/products/12-gold-anklet.jpg', 100, 1, '2026-05-22 13:28:15', '2026-12-10 11:17:55'),
(13, 'Tint', 'Lip & Cheek Tint is a lightweight makeup product that gives a natural color to lips and cheeks. It blends easily, feels light on the skin, and provides a fresh, long-lasting glow for everyday use.', 1390.00, 'Makeup', 'assets/images/products/13-tint.jpg', 10, 1, '2026-05-22 14:10:38', '2026-12-10 11:45:10'),
(14, 'Gold Chokar', 'A stylish gold chokar that adds a royal and elegant touch to any outfit. Perfect for weddings, parties, and traditional looks with its trendy and graceful design.', 13900.00, 'Jewelry', 'assets/images/products/14-gold-chokar.jpg', 20, 1, '2026-05-22 14:12:55', '2026-12-10 11:17:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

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
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
