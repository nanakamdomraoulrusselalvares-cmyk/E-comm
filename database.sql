-- database.sql
-- E-commerce Database Schema

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Database: `ecommerce_db`
CREATE DATABASE IF NOT EXISTS `ecommerce_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ecommerce_db`;

-- --------------------------------------------------------
-- Table: categories
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert categories
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Electronics', 'electronics', 'Latest gadgets and electronic devices'),
('Fashion', 'fashion', 'Trendy clothing and accessories'),
('Home & Living', 'home-living', 'Furniture and home decor'),
('Sports', 'sports', 'Sports equipment and activewear');

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `is_admin`) VALUES
('Admin User', 'admin@shop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- --------------------------------------------------------
-- Table: products
-- --------------------------------------------------------
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `gallery` text DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample products
INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `price`, `sale_price`, `sku`, `stock_quantity`, `image`, `featured`, `status`) VALUES
(1, 'Wireless Noise-Canceling Headphones', 'wireless-headphones', 'Premium wireless headphones with active noise cancellation, 30-hour battery life, and crystal-clear audio.', 299.99, 249.99, 'WH-1000', 50, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500', 1, 'active'),
(1, 'Smart Watch Pro', 'smart-watch-pro', 'Advanced smartwatch with health monitoring, GPS, and 7-day battery life.', 399.99, NULL, 'SW-PRO-01', 35, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500', 1, 'active'),
(1, 'Ultra-Thin Laptop', 'ultra-thin-laptop', 'Powerful laptop with 16GB RAM, 512GB SSD, and stunning 4K display.', 1299.99, 1099.99, 'LAP-UT-16', 20, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=500', 1, 'active'),
(2, 'Premium Leather Jacket', 'leather-jacket', 'Handcrafted genuine leather jacket with timeless design.', 449.99, NULL, 'LJ-PM-01', 25, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500', 1, 'active'),
(2, 'Designer Sneakers', 'designer-sneakers', 'Limited edition designer sneakers with premium materials.', 189.99, 149.99, 'SNK-DS-01', 40, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 1, 'active'),
(3, 'Minimalist Desk Lamp', 'minimalist-lamp', 'Modern LED desk lamp with adjustable brightness and color temperature.', 79.99, NULL, 'DL-ML-01', 60, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500', 0, 'active'),
(3, 'Ergonomic Office Chair', 'ergonomic-chair', 'Premium ergonomic chair with lumbar support and adjustable features.', 599.99, 499.99, 'CH-ER-01', 15, 'https://images.unsplash.com/photo-1580480055273-228ff5388ef8?w=500', 1, 'active'),
(4, 'Professional Yoga Mat', 'yoga-mat', 'Extra thick yoga mat with non-slip surface and carrying strap.', 49.99, NULL, 'YM-PR-01', 100, 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=500', 0, 'active'),
(1, 'Bluetooth Speaker', 'bluetooth-speaker', 'Portable wireless speaker with 360° sound and waterproof design.', 129.99, 99.99, 'BS-BT-01', 75, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500', 0, 'active'),
(2, 'Classic Denim Jeans', 'classic-jeans', 'Premium quality denim jeans with perfect fit and comfort.', 89.99, NULL, 'DJ-CL-01', 80, 'https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?w=500', 0, 'active');

-- --------------------------------------------------------
-- Table: orders
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_name` varchar(100) NOT NULL,
  `shipping_email` varchar(150) NOT NULL,
  `shipping_phone` varchar(20) DEFAULT NULL,
  `shipping_address` text NOT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `shipping_postal_code` varchar(20) DEFAULT NULL,
  `shipping_country` varchar(100) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: order_items
-- --------------------------------------------------------
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: cart
-- --------------------------------------------------------
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;