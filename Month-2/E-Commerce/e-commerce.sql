-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 09:35 AM
-- Server version: 8.0.46-0ubuntu0.24.04.6
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e-commerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `agent_conversations`
--

CREATE TABLE `agent_conversations` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `participant_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `participant_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `agent_conversation_messages`
--

CREATE TABLE `agent_conversation_messages` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversation_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `participant_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `participant_id` bigint UNSIGNED DEFAULT NULL,
  `agent` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachments` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `steps` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `usage` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0', 'i:2;', 1796725367),
('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer', 'i:1796725367;', 1796725367);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `department` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `department`, `name`, `slug`, `image`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Mobiles & Wearables', 'Smartphones', 'smartphones', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600', 'Latest smartphones and mobile devices', '2026-11-23 11:41:01', '2026-11-27 09:29:35'),
(2, 'Computing', 'Laptops', 'laptops', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600', 'Laptops for work, gaming and personal use', '2026-11-23 11:41:01', '2026-11-27 09:30:00'),
(3, 'Audio & Imaging', 'Headphones', 'headphones', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600', 'Wireless and wired headphones', '2026-11-23 11:41:01', '2026-11-27 09:30:26'),
(4, 'Mobiles & Wearables', 'Smartwatches', 'smartwatches', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600', 'Smartwatches and fitness trackers', '2026-11-23 11:41:01', '2026-11-27 09:29:44'),
(5, 'Audio & Imaging', 'Cameras', 'cameras', 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=600', 'Digital cameras and photography equipment', '2026-11-23 11:41:01', '2026-11-27 09:30:35'),
(6, 'Gaming & More', 'Gaming', 'gaming', 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=600', 'Gaming consoles and accessories', '2026-11-23 11:41:01', '2026-11-27 09:30:59'),
(7, 'Computing', 'Accessories', 'accessories', 'categories/images.jpeg', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Libero vel unde quod maxime delectus nesciunt. Odit, pariatur? Nostrum exercitationem dolores fuga dignissimos inventore minus nobis est, molestiae repellat corrupti nihil.', '2026-11-23 11:41:01', '2026-12-07 05:36:15'),
(8, 'Audio & Imaging', 'Speakers', 'speakers', 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=600', 'Bluetooth and smart speakers', '2026-11-23 11:41:01', '2026-11-27 09:30:43'),
(9, 'Audio & Imaging', 'Audio', 'audio', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRN-mmPDWFKoVqLnl1lgJ5FufEsNu5dGFrQlWRtr3W12w&s=10', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium quam quia amet omnis fugit aspernatur odio necessitatibus modi itaque obcaecati. Iste, consectetur voluptates officiis aliquam impedit eius in nostrum quae?', '2026-12-04 10:33:57', '2026-12-04 10:33:57'),
(12, 'Mobiles & Wearables', 'My Category', 'my-category', 'categories/photo-1516035069371-29a1b244cc32.jpeg', 'category.editview category.editview category.editview category.editview category.editview', '2026-12-07 06:16:05', '2026-12-07 06:16:05');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(4, '0001_01_01_000000_create_users_table', 1),
(10, '0001_01_01_000001_create_cache_table', 2),
(11, '0001_01_01_000002_create_jobs_table', 2),
(12, '2026_11_25_095916_create_wishlists_table', 2),
(13, '2026_11_30_055213_create_contacts_table', 2),
(14, '2026_12_01_041551_add_razorpay_columns_to_payments_table', 2),
(15, '2026_12_08_144239_create_agent_conversations_table', 3),
(16, '2026_12_08_104537_create_agent_conversations_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `address_id` bigint UNSIGNED NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `order_status` enum('placed','processing','shipped','delivered','cancelled') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `address_id`, `order_number`, `total_amount`, `payment_status`, `order_status`, `created_at`, `updated_at`) VALUES
(54, 2, 11, 'ORD-XO2TVLLORJ', 158997.00, 'paid', 'placed', '2026-12-01 04:16:08', '2026-12-02 04:27:19'),
(55, 2, 11, 'ORD-FDMZAJMDGP', 35999.00, 'paid', 'delivered', '2026-12-01 04:25:16', '2026-12-07 11:26:01'),
(56, 2, 11, 'ORD-BSGJSSW4QO', 72999.00, 'paid', 'processing', '2026-12-01 04:54:38', '2026-12-01 04:54:38'),
(57, 2, 11, 'ORD-J4GGA1PINF', 109900.00, 'paid', 'shipped', '2026-12-01 06:52:18', '2026-12-07 11:25:41'),
(58, 2, 21, 'ORD-WOZIVVXPE0', 109900.00, 'paid', 'cancelled', '2026-12-01 22:42:46', '2026-12-07 11:33:43'),
(59, 2, 22, 'ORD-XWTOOL2ECY', 182899.00, 'paid', 'placed', '2026-12-02 00:19:00', '2026-12-02 00:19:00'),
(60, 7, 11, 'ORD-XWTOOL2ECA', 182899.00, 'paid', 'placed', '2026-12-07 00:19:00', '2026-12-07 00:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
(60, 54, 23, 1, 36999.00, 36999.00, '2026-12-01 04:16:08', '2026-12-01 04:16:08'),
(61, 54, 28, 1, 84999.00, 84999.00, '2026-12-01 04:16:08', '2026-12-01 04:16:08'),
(62, 54, 31, 1, 36999.00, 36999.00, '2026-12-01 04:16:08', '2026-12-01 04:16:08'),
(63, 55, 6, 1, 35999.00, 35999.00, '2026-12-01 04:25:16', '2026-12-01 04:25:16'),
(64, 56, 2, 1, 72999.00, 72999.00, '2026-12-01 04:54:38', '2026-12-01 04:54:38'),
(65, 57, 1, 1, 109900.00, 109900.00, '2026-12-01 06:52:18', '2026-12-01 06:52:18'),
(66, 58, 1, 1, 109900.00, 109900.00, '2026-12-01 22:42:46', '2026-12-01 22:42:46'),
(67, 59, 2, 1, 72999.00, 72999.00, '2026-12-02 00:19:00', '2026-12-02 00:19:00'),
(68, 59, 1, 1, 109900.00, 109900.00, '2026-12-02 00:19:00', '2026-12-02 00:19:00'),
(69, 60, 2, 1, 72999.00, 72999.00, '2026-12-07 04:54:38', '2026-12-07 04:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `payment_method` enum('cod','upi','card','net_banking','razorpay') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `transaction_id` varchar(150) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','success','failed') DEFAULT 'pending',
  `payment_date` timestamp NULL DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `transaction_id`, `amount`, `payment_status`, `payment_date`, `razorpay_order_id`, `razorpay_payment_id`, `created_at`, `updated_at`) VALUES
(51, 54, 'razorpay', 'pay_U6jo41l5ytTU7j', 158997.00, 'success', '2026-12-01 04:16:08', 'order_U6jnnuFveFPIPQ', 'pay_U6jo41l5ytTU7j', '2026-12-01 04:16:08', '2026-12-01 04:16:08'),
(52, 55, 'razorpay', 'pay_U6jxgqvRkli6FO', 35999.00, 'success', '2026-12-01 04:25:16', 'order_U6jx49sTy68ff2', 'pay_U6jxgqvRkli6FO', '2026-12-01 04:25:16', '2026-12-01 04:25:16'),
(53, 56, 'razorpay', 'pay_U6kRYKHDsFfczo', 72999.00, 'success', '2026-12-01 04:54:38', 'order_U6kQ6GPSo4PPa2', 'pay_U6kRYKHDsFfczo', '2026-12-01 04:54:38', '2026-12-01 04:54:38'),
(54, 57, 'razorpay', 'pay_U6mSyjYAriK0d8', 109900.00, 'success', '2026-12-01 06:52:18', 'order_U6mSkJ0aMQC9fn', 'pay_U6mSyjYAriK0d8', '2026-12-01 06:52:18', '2026-12-01 06:52:18'),
(55, 58, 'razorpay', 'pay_U72ewwNybGyBIo', 109900.00, 'success', '2026-12-01 22:42:46', 'order_U72eqXHjO0xPKZ', 'pay_U72ewwNybGyBIo', '2026-12-01 22:42:46', '2026-12-01 22:42:46'),
(56, 59, 'razorpay', 'pay_U74IauhY5vLQBk', 182899.00, 'success', '2026-12-02 00:19:00', 'order_U74IP2R6wdicIL', 'pay_U74IauhY5vLQBk', '2026-12-02 00:19:00', '2026-12-02 00:19:00'),
(58, 60, 'razorpay', 'pay_U6jxgqvRkli6FO', 35999.00, 'success', '2026-12-01 04:25:16', 'order_U6jx49sTy68ff1', 'pay_U6jxgqvRkli6F1', '2026-12-07 04:25:16', '2026-12-07 04:25:16');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `discount` int DEFAULT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `stock` int UNSIGNED DEFAULT '0',
  `image` varchar(500) DEFAULT NULL,
  `product_images` json DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `discount`, `discount_price`, `stock`, `image`, `product_images`, `brand`, `created_at`, `updated_at`) VALUES
(1, 1, 'Apple iPhone 16 Pro', 'apple-iphone-16-pro', 'Premium smartphone with advanced camera and powerful performance.', 119900.00, 8, 109900.00, 25, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800', '[\"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800\", \"https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800\"]', 'Apple', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(2, 1, 'Samsung Galaxy S24', 'samsung-galaxy-s24', 'Flagship smartphone with AMOLED display.', 79999.00, 9, 72999.00, 30, 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800', '[\"https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800\", \"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800\"]', 'Samsung', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(3, 1, 'Google Pixel 9', 'google-pixel-9', 'Smartphone with advanced computational photography.', 79999.00, 6, 74999.00, 20, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800', '[\"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800\", \"https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800\"]', 'Google', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(4, 1, 'OnePlus 12', 'oneplus-12', 'High-performance smartphone with fast charging.', 64999.00, 8, 59999.00, 35, 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800', '[\"https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800\", \"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800\"]', 'OnePlus', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(5, 1, 'Xiaomi 14', 'xiaomi-14', 'Powerful smartphone with premium camera features.', 69999.00, 7, 64999.00, 18, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800', '[\"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800\", \"https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800\"]', 'Xiaomi', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(6, 1, 'Samsung Galaxy A55', 'samsung-galaxy-a55', 'Mid-range smartphone with a beautiful display.', 39999.00, 10, 35999.00, 40, 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800', '[\"https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800\", \"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800\"]', 'Samsung', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(7, 1, 'Nothing Phone 2', 'nothing-phone-2', 'Distinctive smartphone with transparent-inspired design.', 44999.00, 11, 39999.00, 22, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800', '[\"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800\", \"https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800\"]', 'Nothing', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(8, 2, 'Apple MacBook Air M3', 'apple-macbook-air-m3', 'Lightweight laptop with powerful Apple Silicon performance.', 114900.00, 9, 104900.00, 15, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800', '[\"https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800\", \"https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800\"]', 'Apple', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(9, 2, 'Dell XPS 15', 'dell-xps-15', 'Premium laptop for professionals and creators.', 159999.00, 6, 149999.00, 12, 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800', '[\"https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800\", \"https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800\"]', 'Dell', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(10, 2, 'HP Pavilion 15', 'hp-pavilion-15', 'Everyday laptop for productivity and entertainment.', 69999.00, 7, 64999.00, 25, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800', '[\"https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800\", \"https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800\"]', 'HP', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(11, 2, 'Lenovo IdeaPad Slim 5', 'lenovo-ideapad-slim-5', 'Slim laptop with excellent multitasking performance.', 74999.00, 7, 69999.00, 20, 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800', '[\"https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800\", \"https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800\"]', 'Lenovo', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(12, 2, 'Asus ROG Strix G16', 'asus-rog-strix-g16', 'Gaming laptop with high-performance graphics.', 149999.00, 7, 139999.00, 10, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800', '[\"https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800\", \"https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800\"]', 'Asus', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(13, 2, 'Acer Aspire 7', 'acer-aspire-7', 'Versatile laptop for work and casual gaming.', 59999.00, 8, 54999.00, 28, 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800', '[\"https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800\", \"https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800\"]', 'Acer', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(14, 2, 'MSI Katana 15', 'msi-katana-15', 'Powerful gaming laptop with dedicated graphics.', 119999.00, 8, 109999.00, 14, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800', '[\"https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800\", \"https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800\"]', 'MSI', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(15, 3, 'Sony WH-1000XM5', 'sony-wh-1000xm5', 'Premium noise-cancelling wireless headphones.', 29990.00, 10, 26990.00, 5, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800', '[\"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800\", \"https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800\", \"https://images.unsplash.com/photo-1545127398-14699f92334b?w=800\"]', 'Sony', '2026-11-23 11:43:35', '2026-12-02 08:33:40'),
(16, 3, 'Bose QuietComfort Ultra', 'bose-quietcomfort-ultra', 'Wireless headphones with immersive audio.', 34990.00, 9, 31990.00, 18, 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800', '[\"https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800\", \"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800\"]', 'Bose', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(17, 3, 'JBL Tune 770NC', 'jbl-tune-770nc', 'Wireless headphones with active noise cancellation.', 7999.00, 19, 6499.00, 45, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800', '[\"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800\", \"https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800\"]', 'JBL', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(18, 3, 'Apple AirPods Max', 'apple-airpods-max', 'Over-ear headphones with high-fidelity audio.', 59900.00, 8, 54900.00, 12, 'https://images.unsplash.com/photo-1545127398-14699f92334b?w=800', '[\"https://images.unsplash.com/photo-1545127398-14699f92334b?w=800\", \"https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800\"]', 'Apple', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(19, 3, 'Sennheiser HD 450BT', 'sennheiser-hd-450bt', 'Comfortable wireless headphones with deep bass.', 12990.00, 15, 10990.00, 22, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800', '[\"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800\", \"https://images.unsplash.com/photo-1545127398-14699f92334b?w=800\"]', 'Sennheiser', '2026-11-23 11:43:35', '2026-11-24 23:47:59'),
(20, 3, 'Boat Rockerz 550', 'boat-rockerz-550', 'Affordable wireless headphones for daily use.', 2499.00, 20, 1999.00, 60, 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800', '[\"https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800\", \"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800\"]', 'Boat', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(21, 4, 'Apple Watch Series 10', 'apple-watch-series-10', 'Advanced smartwatch with modern health features.', 46900.00, 6, 43900.00, 20, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800', '[\"https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800\", \"https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800\"]', 'Apple', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(22, 4, 'Samsung Galaxy Watch 7', 'samsung-galaxy-watch-7', 'Smartwatch with fitness and activity tracking.', 32999.00, 9, 29999.00, 18, 'https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800', '[\"https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800\", \"https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800\"]', 'Samsung', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(23, 4, 'Google Pixel Watch 3', 'google-pixel-watch-3', 'Smartwatch with a sleek design and smart features.', 39999.00, 8, 36999.00, 15, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800', '[\"https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800\", \"https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800\"]', 'Google', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(24, 4, 'Amazfit GTR 4', 'amazfit-gtr-4', 'Smart fitness watch with long battery life.', 16999.00, 12, 14999.00, 25, 'https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800', '[\"https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800\", \"https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800\"]', 'Amazfit', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(25, 4, 'Noise ColorFit Pro 5', 'noise-colorfit-pro-5', 'Stylish smartwatch for everyday fitness tracking.', 4999.00, 20, 3999.00, 50, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800', '[\"https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800\", \"https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800\"]', 'Noise', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(26, 4, 'Fire-Boltt Phoenix Pro', 'fire-boltt-phoenix-pro', 'Affordable smartwatch with a modern display.', 2999.00, 23, 2299.00, 45, 'https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800', '[\"https://images.unsplash.com/photo-1617625802912-cde586faf331?w=800\", \"https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800\"]', 'Fire-Boltt', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(27, 5, 'Canon EOS R50', 'canon-eos-r50', 'Mirrorless camera for photography and video creation.', 79999.00, 6, 75199.06, 13, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800', '[\"https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800\"]', 'Canon', '2026-11-23 11:43:35', '2026-12-03 11:59:22'),
(28, 5, 'Sony Alpha A6400', 'sony-alpha-a6400', 'Mirrorless camera with excellent autofocus.', 89999.00, 6, 84999.00, 10, 'https://images.unsplash.com/photo-1621958054700-7af166501105?w=800', '[\"https://images.unsplash.com/photo-1621958054700-7af166501105?w=800\", \"https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800\"]', 'Sony', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(29, 5, 'Nikon Z50', 'nikon-z50', 'Compact mirrorless camera for creators.', 74999.00, 7, 69999.00, 14, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800', '[\"https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800\", \"https://images.unsplash.com/photo-1621958054700-7af166501105?w=800\"]', 'Nikon', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(30, 5, 'Fujifilm X-T30 II', 'fujifilm-x-t30-ii', 'Stylish camera with advanced image quality.', 99999.00, 5, 94999.00, 8, 'https://images.unsplash.com/photo-1621958054700-7af166501105?w=800', '[\"https://images.unsplash.com/photo-1621958054700-7af166501105?w=800\", \"https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800\"]', 'Fujifilm', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(31, 5, 'GoPro Hero 12', 'gopro-hero-12', 'Action camera for outdoor adventures.', 39999.00, 8, 36999.00, 20, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800', '[\"https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800\", \"https://images.unsplash.com/photo-1621958054700-7af166501105?w=800\"]', 'GoPro', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(32, 5, 'DJI Osmo Pocket 3', 'dji-osmo-pocket-3', 'Compact camera with stabilized video recording.', 51999.00, 6, 48999.00, 15, 'https://images.unsplash.com/photo-1621958054700-7af166501105?w=800', '[\"https://images.unsplash.com/photo-1621958054700-7af166501105?w=800\", \"https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800\"]', 'DJI', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(33, 6, 'Sony PlayStation 5', 'sony-playstation-5', 'Next-generation gaming console.', 54990.00, 9, 49990.00, 15, 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=800', '[\"https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=800\", \"https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=800\"]', 'Sony', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(34, 6, 'Xbox Series X', 'xbox-series-x', 'High-performance gaming console.', 52990.00, 8, 48990.00, 12, 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=800', '[\"https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=800\", \"https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=800\"]', 'Microsoft', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(35, 6, 'Logitech G Pro Mouse', 'logitech-g-pro-mouse', 'Gaming mouse with accurate tracking.', 9999.00, 15, 8499.00, 35, 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800', '[\"https://images.unsplash.com/photo-1527814050087-3793815479db?w=800\", \"https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=800\"]', 'Logitech', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(36, 6, 'Razer BlackWidow Keyboard', 'razer-blackwidow-keyboard', 'Mechanical gaming keyboard with RGB lighting.', 12999.00, 15, 10999.00, 20, 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=800', '[\"https://images.unsplash.com/photo-1595225476474-87563907a212?w=800\", \"https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800\"]', 'Razer', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(37, 6, 'Xbox Wireless Controller', 'xbox-wireless-controller', 'Wireless controller for comfortable gaming.', 5999.00, 17, 4999.00, 40, 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=800', '[\"https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=800\", \"https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=800\"]', 'Microsoft', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(38, 6, 'Gaming Headset RGB', 'gaming-headset-rgb', 'Over-ear gaming headset with immersive sound.', 4999.00, 20, 3999.00, 32, 'https://images.unsplash.com/photo-1599669454699-248893623440?w=800', '[\"https://images.unsplash.com/photo-1599669454699-248893623440?w=800\", \"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800\"]', 'HyperX', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(39, 7, 'Logitech Wireless Mouseeee', 'logitech-wireless-mouse', 'Ergonomic wireless mouse for work and study.', 1499.00, 20, 1199.20, 70, 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800', '[\"https://images.unsplash.com/photo-1527814050087-3793815479db?w=800\", \"https://images.unsplash.com/photo-1527814050087-3793815479db?w=800\", \"https://images.unsplash.com/photo-1527814050087-3793815479db?w=800\", \"https://images.unsplash.com/photo-1527814050087-3793815479db?w=800\", \"products/images.jpeg\", \"products/images.jpeg\"]', 'Logitech', '2026-11-23 11:43:35', '2026-12-03 23:43:20'),
(40, 7, 'Mechanical Keyboard', 'mechanical-keyboard', 'Premium mechanical keyboard for productivity.', 4999.00, 20, 3999.00, 40, 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=800', '[\"https://images.unsplash.com/photo-1595225476474-87563907a212?w=800\", \"https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800\"]', 'Keychron', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(41, 7, 'Anker Power Bank', 'anker-power-bank', 'Portable power bank with fast charging.', 3999.00, 18, 3299.00, 55, 'https://images.unsplash.com/photo-1609592806596-b43bada3f1a3?w=800', '[\"https://images.unsplash.com/photo-1609592806596-b43bada3f1a3?w=800\", \"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800\"]', 'Anker', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(42, 7, 'USB-C Fast Charger', 'usb-c-fast-charger', 'Compact fast charger for compatible devices.', 1999.00, 25, 1499.00, 80, 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800', '[\"https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800\", \"https://images.unsplash.com/photo-1609592806596-b43bada3f1a3?w=800\"]', 'Anker', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(43, 7, 'Portable SSD 1TB', 'portable-ssd-1tb', 'High-speed external storage device.', 8999.00, 11, 7999.00, 25, 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=800', '[\"https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=800\", \"https://images.unsplash.com/photo-1609592806596-b43bada3f1a3?w=800\"]', 'Samsung', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(44, 7, 'USB-C Hub 7-in-1', 'usb-c-hub-7-in-1', 'Multiport adapter for laptops and tablets.', 3499.00, 20, 2799.00, 45, 'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=800', '[\"https://images.unsplash.com/photo-1625842268584-8f3296236761?w=800\", \"https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800\"]', 'Ugreen', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(45, 8, 'JBL Flip 6', 'jbl-flip-6', 'Portable Bluetooth speaker with powerful sound.', 11999.00, 17, 9999.00, 30, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800', '[\"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800\", \"https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800\"]', 'JBL', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(46, 8, 'Sony SRS-XB23', 'sony-srs-xb23', 'Compact wireless speaker with extra bass.', 7999.00, 13, 6999.00, 25, 'https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800', '[\"https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800\", \"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800\"]', 'Sony', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(47, 8, 'Bose SoundLink Flex', 'bose-soundlink-flex', 'Premium portable speaker with balanced sound.', 14999.00, 13, 12999.00, 18, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800', '[\"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800\", \"https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800\"]', 'Bose', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(48, 8, 'Amazon Echo Dot', 'amazon-echo-dot', 'Smart speaker with voice assistant functionality.', 5499.00, 18, 4499.00, 40, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800', '[\"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800\", \"https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800\"]', 'Amazon', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(49, 8, 'Marshall Emberton II', 'marshall-emberton-ii', 'Premium portable speaker with classic styling.', 17999.00, 11, 15999.00, 12, 'https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800', '[\"https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800\", \"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800\"]', 'Marshall', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(50, 8, 'Boat Stone 1200', 'boat-stone-1200', 'Portable Bluetooth speaker for outdoor listening.', 4999.00, 20, 3999.00, 35, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800', '[\"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800\", \"https://images.unsplash.com/photo-1608156639585-b3a032ef9689?w=800\"]', 'Boat', '2026-11-23 11:43:35', '2026-11-24 23:48:00'),
(56, 1, 'Product', 'product', 'product.editproduct.editproduct.editproduct.editproduct.edit product.edit product.edit v', 20000.00, 20, 16000.00, 0, NULL, '[]', 'Canon', '2026-12-04 01:15:28', '2026-12-04 01:15:28'),
(57, 4, 'joihbhj', 'dfejigrbji', '9utr56dserxdfcgv nhvcfgxdtrt67yiu', 1599.00, 60, 639.60, 15, 'products/photo-1516035069371-29a1b244cc32.jpeg', '[\"products/photo-1516035069371-29a1b244cc32.jpeg\", \"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR3IVeFtEXa6Y239do4nhBrKG2Och-YwplXioxN5alhEw&s\", \"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6kx1vhjX5BmYgfkhjrr8fFHIp4u31iNKISKcHvVsRnA&s\"]', 'hug', '2026-12-04 01:17:31', '2026-12-04 01:53:53');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('b4mcJ6D77jLLdCNjToTmsdzSxWQl9e1egicBfV6t', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJiYXVzQzc3WWgzOWFwOTRlREZMRnpuQTQwcjRDQmZEb2NlajZzWTI4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1796728742),
('wtX9OsVge3mjwEdKNNHgdtLMbzSpO0sXXCzHEyZX', 2, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJzN3cyU3NHSXM5VnhLUUp5WnJWNkxkRnhtNXk1TzNuRDJyUkxDendYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9zaG9wcGluZy1hc3Npc3RhbmNlIiwicm91dGUiOiJzaG9wcGluZy1hc3Npc3RhbnQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiIyNDZmMTFhOGU5OTY1ODI4MDYzMjg3ZjRlZjIyMTNjNDMzNDI3OGY5NDVjY2Q4YmEzODk2NWY5NjJmMmMwN2UwIn0=', 1796726111);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('customer','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `password`, `profile_image`, `role`, `status`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'kdjbhfd', 'dsbfhbdf', 'example123@gmail.com', NULL, '$2y$12$rsWcL18SFTNdZ1KAzYnh/umPAtY4jF2281gH1Z71KZtUm04sGsmoO', NULL, 'customer', 'active', NULL, NULL, '2026-11-23 01:12:35', '2026-11-23 01:12:35'),
(2, 'AB', 'CD', 'abcd123@gmail.com', '9898989898', '$2y$12$f/zdKcq43aRsbHWmuMqK8O9CYg8zp6GLf2VNZ6fPKfVJT3pdhlyae', 'profile-images/JiWEAbB6zb6CtOBeDPKbhlCTsHExDPNje11J8vJu.jpg', 'admin', 'active', NULL, NULL, '2026-11-23 03:07:25', '2026-12-01 01:46:21'),
(7, 'Dainik', 'Makwana', 'dainik.m@applocum.org', '1234567890', '$2y$12$tMPxFv9PfyjuVhyd/.u/k.EH4SB2FhH9dkEQdEyJL0pZ0v/SEbqba', NULL, 'customer', 'active', NULL, NULL, '2026-11-30 01:22:57', '2026-11-30 01:22:57');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `address_type` enum('home','office') DEFAULT 'home',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `full_name`, `phone`, `address`, `city`, `state`, `pincode`, `address_type`, `created_at`, `updated_at`) VALUES
(11, 2, 'MAkwana Dainik', '9876543211', 'Satellite Road', 'Ahmedabad', 'Gujarat', '380015', 'home', '2026-11-23 11:42:07', '2026-12-01 01:34:55'),
(12, 3, 'Priya Patel', '9876543212', 'Vastrapur', 'Ahmedabad', 'Gujarat', '380015', 'home', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(13, 4, 'Amit Verma', '9876543213', 'Andheri West', 'Mumbai', 'Maharashtra', '400058', 'home', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(14, 5, 'Neha Shah', '9876543214', 'Bandra', 'Mumbai', 'Maharashtra', '400050', 'office', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(15, 6, 'Karan Mehta', '9876543215', 'Adajan', 'Surat', 'Gujarat', '395009', 'home', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(16, 7, 'Sneha Joshi', '9876543216', 'Navrangpura', 'Ahmedabad', 'Gujarat', '380009', 'home', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(17, 8, 'Vikas Gupta', '9876543217', 'Malviya Nagar', 'Jaipur', 'Rajasthan', '302017', 'home', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(18, 9, 'Anjali Desai', '9876543218', 'Baner', 'Pune', 'Maharashtra', '411045', 'home', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(19, 10, 'Rohan Kapoor', '9876543219', 'Connaught Place', 'Delhi', 'Delhi', '110001', 'office', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(20, 11, 'Meera Joshi', '9876543220', 'Indiranagar', 'Bengaluru', 'Karnataka', '560038', 'home', '2026-11-23 11:42:07', '2026-11-23 11:42:07'),
(21, 2, 'ABCDE', '1234567890', 'A/201 Samanvay Residency', 'Ahmedabad', 'Gujarat', '123456', 'office', '2026-12-01 00:50:40', '2026-12-01 06:50:47'),
(22, 2, 'hugfytxfcgvh', '9876543211', 'jiytfdcfgbn', 'Ahmedabad', 'Gujarat', '654321', 'office', '2026-12-01 01:35:25', '2026-12-01 01:35:25');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agent_conversations`
--
ALTER TABLE `agent_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participant_updated_at_index` (`participant_type`,`participant_id`,`updated_at`);

--
-- Indexes for table `agent_conversation_messages`
--
ALTER TABLE `agent_conversation_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversation_index` (`conversation_id`,`participant_type`,`participant_id`,`updated_at`),
  ADD KEY `participant_index` (`participant_type`,`participant_id`,`agent`),
  ADD KEY `agent_conversation_messages_conversation_id_index` (`conversation_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_product` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `fk_orders_user` (`user_id`),
  ADD KEY `fk_orders_address` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_product` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `payments_razorpay_order_id_unique` (`razorpay_order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_addresses_user` (`user_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_user_id_foreign` (`user_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_address` FOREIGN KEY (`address_id`) REFERENCES `user_addresses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
