-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 12, 2026 at 11:01 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u532655452_giftandgiggles`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `short_description`, `content`, `image`, `status`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(7, 'How AI Is Changing Everyday Life', 'how-ai-is-changing-everyday-life', 'Artificial Intelligence is transforming healthcare, education, and businesses faster than ever. This blog explains how AI impacts daily life in simple terms.', 'Introduction\r\nArtificial Intelligence (AI) has become a part of our daily lives. From smartphones to online shopping, AI is everywhere.\r\n\r\nHow AI Is Used Today\r\nAI helps in voice assistants, recommendation systems, medical diagnosis, and fraud detection.', 'blogs/5YKNNhAzm0QOGfj25C7dPegRWaXl3OBqIsdSVpXQ.png', 'published', NULL, NULL, '2026-02-09 06:02:09', '2026-02-09 06:02:09');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','converted') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(5, 31, 'active', '2026-04-08 12:19:42', '2026-05-04 10:37:34');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `actual_price` decimal(10,2) NOT NULL,
  `discount` decimal(5,2) DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `vendor_id`, `parent_id`, `user_id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(12, NULL, NULL, 1, 'Fashion', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-03-28 02:08:31', '2026-03-28 02:34:52'),
(14, NULL, 12, 1, 'Women clothing', 'storage/categories/1774683914_69c7870a460e7.jpg', '2026-03-28 02:15:14', '2026-03-28 02:15:14'),
(15, NULL, 12, 1, 'Men clothing', 'storage/categories/1774683966_69c7873e4d760.jpg', '2026-03-28 02:16:06', '2026-03-28 02:16:06'),
(20, NULL, NULL, 1, 'Beauty & Personal Care', 'storage/categories/1774684637_69c789dd83253.jpg', '2026-03-28 02:27:17', '2026-03-28 02:27:17'),
(21, NULL, 20, 1, 'Skincare', 'storage/categories/1774684653_69c789edeba09.jpg', '2026-03-28 02:27:33', '2026-03-28 02:27:33'),
(22, NULL, NULL, 1, 'books', NULL, '2026-05-03 15:26:54', '2026-05-03 15:26:54'),
(23, NULL, 22, 1, 'Motivational books', NULL, '2026-05-03 15:29:53', '2026-05-03 15:29:53'),
(24, NULL, 22, 1, 'Self help books', NULL, '2026-05-03 15:30:09', '2026-05-03 15:30:09'),
(25, NULL, NULL, 1, 'Electronics', 'storage/categories/1777874095_69f834af7f004.jpg', '2026-05-04 05:13:46', '2026-05-04 05:54:55'),
(26, NULL, NULL, 1, 'Home & Kitchen', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(27, NULL, NULL, 1, 'Sports & Fitness', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(28, NULL, NULL, 1, 'Toys & Games', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(29, NULL, NULL, 1, 'Groceries', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(30, NULL, NULL, 1, 'Automobile', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(31, NULL, NULL, 1, 'Health & Wellness', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(32, NULL, NULL, 1, 'Jewelry', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(33, NULL, NULL, 1, 'Footwear', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(34, NULL, NULL, 1, 'Stationery', 'storage/categories/1774685092_69c78ba4d81d7.png', '2026-05-04 05:13:46', '2026-05-04 05:13:46'),
(35, NULL, 25, 1, 'Mobiles', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(36, NULL, 25, 1, 'Laptops', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(37, NULL, 26, 1, 'Kitchen Appliances', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(38, NULL, 26, 1, 'Home Decor', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(39, NULL, 27, 1, 'Gym Equipment', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(40, NULL, 27, 1, 'Outdoor Sports', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(41, NULL, 28, 1, 'Kids Toys', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(42, NULL, 28, 1, 'Board Games', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(43, NULL, 29, 1, 'Fruits & Vegetables', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(44, NULL, 29, 1, 'Packaged Foods', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(45, NULL, 30, 1, 'Car Accessories', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(46, NULL, 30, 1, 'Bike Accessories', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(47, NULL, 31, 1, 'Supplements', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(48, NULL, 31, 1, 'Personal Care', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(49, NULL, 32, 1, 'Gold Jewelry', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(50, NULL, 32, 1, 'Artificial Jewelry', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(51, NULL, 33, 1, 'Men Footwear', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(52, NULL, 33, 1, 'Women Footwear', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(53, NULL, 34, 1, 'Office Supplies', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(54, NULL, 34, 1, 'School Supplies', NULL, '2026-05-04 05:19:27', '2026-05-04 05:19:27'),
(55, NULL, NULL, 1, 'test', 'storage/categories/1777875919_69f83bcf9a9eb.webp', '2026-05-04 06:25:19', '2026-05-04 06:25:19');

-- --------------------------------------------------------

--
-- Table structure for table `checkouts`
--

CREATE TABLE `checkouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `actual_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(10,2) NOT NULL,
  `total_discount` decimal(10,2) DEFAULT 0.00,
  `shipping` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `payment_method` enum('cod','online') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `checkouts`
--

INSERT INTO `checkouts` (`id`, `user_id`, `product_id`, `product_name`, `product_image`, `price`, `actual_price`, `quantity`, `subtotal`, `total_discount`, `shipping`, `total`, `name`, `phone`, `address`, `payment_method`, `created_at`, `updated_at`, `size`, `color`) VALUES
(83, 31, 77, 'Women Floral Printed Kurti Set', 'storage/products/1774712000_kurti-img1-removebg-preview.png', 1499.25, 1999.00, 1, 1499.25, 499.75, 0.00, 1769.12, 'John', '6235698745', '', 'online', '2026-04-20 04:13:52', '2026-04-20 04:13:52', 'M', 'Yellow'),
(84, 31, 87, 'Festive Kurti 8', 'storage/products/1777873625_kurti7.jpg', 1699.00, 1999.00, 1, 1699.00, 300.00, 0.00, 2004.82, 'John', '6235698745', '', 'online', '2026-05-04 06:42:16', '2026-05-04 06:42:16', 'M', 'Yellow'),
(86, 31, 82, 'Casual Kurti Set 3', 'storage/products/1777873524_kurti2.webp', 1199.00, 1999.00, 1, 1199.00, 800.00, 0.00, 1414.82, 'John', '6235698745', '', 'online', '2026-05-04 10:38:15', '2026-05-04 10:38:15', 'XL', 'Green');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_24_122235_create_vendors_table', 1),
(12, '2026_01_27_062643_create_categories_table', 2),
(13, '2026_01_27_071733_create_products_table', 2),
(14, '2026_01_27_114212_create_blogs_table', 2),
(15, '2026_01_28_054250_create_sliders_table', 2),
(16, '2026_01_28_072143_create_reviews_table', 2),
(17, '2026_01_28_093352_create_orders_table', 2),
(19, '2026_01_28_095452_create_order_items_table', 3),
(20, '2026_03_12_090336_add_google_id_to_users_table', 4),
(21, '2026_03_12_094254_add_facebook_id_to_users_table', 5),
(22, '2026_03_12_095749_add_remember_token_to_users_table', 6),
(23, '2026_03_13_085516_add_sub_category_id_to_products_table', 7),
(24, '2026_03_16_112522_add_extra_fields_to_products_table', 8),
(25, '2026_03_16_112643_add_system_fields_to_tables', 9),
(26, '2026_03_16_114708_create_product_variants_table', 10),
(27, '2026_03_16_114805_create_product_images_table', 11),
(28, '2026_03_17_051149_add_otp_and_country_fields_to_users_and_vendors_tables', 12),
(29, '2026_03_18_082733_create_reviews_table', 13),
(30, '2026_03_18_082814_create_review_images_table', 14),
(31, '2026_03_18_113057_add_order_id_to_reviews', 15),
(32, '2026_03_18_120413_add_video_to_reviews_table', 16),
(33, '2026_03_19_065319_add_variant_to_order_items_table', 17),
(34, '2026_03_19_075251_add_variant_to_checkouts_table', 18),
(35, '2026_03_19_092705_add_shipping_and_delivery_days_to_orders_table', 19),
(36, '2026_03_19_100657_create_notifications_table', 20),
(37, '2026_03_19_100824_create_notification_users_table', 21),
(38, '2026_03_19_112808_create_notification_users_table', 22),
(39, '2026_03_28_064040_create_categories_table', 23),
(40, '2026_03_28_064525_create_categories_table', 24),
(41, '2026_03_28_085316_add_shipping_delivery_to_products_table', 25),
(42, '2026_04_09_065727_add_shipping_to_orders_table', 26),
(43, '2026_04_20_060842_create_user_addresses_table', 27);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('order','discount','promotion','approval','banner','general') NOT NULL DEFAULT 'general',
  `sender_id` bigint(20) UNSIGNED DEFAULT NULL,
  `target_type` enum('all','user','vendor','specific') NOT NULL DEFAULT 'all',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `message`, `type`, `sender_id`, `target_type`, `created_at`, `updated_at`) VALUES
(12, 'Discount', 'test', 'discount', 1, 'user', '2026-04-09 01:39:08', '2026-04-09 01:39:08'),
(13, 'EOSS', 'Request participation', 'promotion', 1, 'vendor', '2026-05-03 15:31:30', '2026-05-03 15:31:30');

-- --------------------------------------------------------

--
-- Table structure for table `notification_users`
--

CREATE TABLE `notification_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notification_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_users`
--

INSERT INTO `notification_users` (`id`, `notification_id`, `user_id`, `vendor_id`, `is_read`, `created_at`, `updated_at`) VALUES
(44, 12, 31, NULL, 0, '2026-04-09 01:39:08', '2026-04-09 01:39:08'),
(45, 13, NULL, 25, 1, '2026-05-03 15:31:30', '2026-05-04 06:46:01'),
(46, 13, NULL, 26, 0, '2026-05-03 15:31:30', '2026-05-03 15:31:30');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','processing','delivered','cancelled') DEFAULT 'pending',
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` enum('pending','success','failed') DEFAULT 'pending',
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `gst_amount` decimal(10,2) DEFAULT NULL,
  `shipping` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_days` int(11) NOT NULL DEFAULT 3,
  `delivery_days` int(11) NOT NULL DEFAULT 5,
  `currency` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `status`, `user_id`, `name`, `phone`, `address`, `payment_method`, `payment_status`, `razorpay_order_id`, `razorpay_payment_id`, `total`, `gst_amount`, `shipping`, `shipping_days`, `delivery_days`, `currency`, `country`, `created_at`, `updated_at`) VALUES
(89, 'delivered', 31, 'John', '6235698745', 'Bhopal', 'cod', 'success', NULL, NULL, 1769.12, 269.87, 0.00, 3, 5, NULL, NULL, '2026-04-08 12:34:53', '2026-04-08 12:40:19'),
(90, 'pending', 31, 'John', '6235698745', 'Delhi', 'cod', 'pending', NULL, NULL, 1769.12, 269.87, 0.00, 3, 5, NULL, NULL, '2026-04-08 12:43:23', '2026-04-08 23:41:11'),
(91, 'processing', 31, 'Eliot Johnson', '1212121212', 'bhopal', 'cod', 'pending', NULL, NULL, 1769.12, 269.87, 0.00, 3, 5, NULL, NULL, '2026-04-08 12:58:38', '2026-04-08 12:58:38'),
(92, 'processing', 31, 'test', '1212121212', 'bhopal', 'cod', 'pending', NULL, NULL, 1769.12, 269.87, 0.00, 3, 5, NULL, NULL, '2026-04-08 13:04:48', '2026-04-08 13:04:48'),
(93, 'processing', 31, 'Mack', '1234567897', 'bhopal', 'cod', 'pending', NULL, NULL, 5307.35, 809.60, 0.00, 3, 5, NULL, NULL, '2026-04-08 13:20:18', '2026-04-08 13:20:18'),
(97, 'delivered', 31, 'Eliot Johnson', '1234567891', 'bhopal', 'cod', 'success', NULL, NULL, 1769.12, 269.87, 0.00, 10, 15, NULL, NULL, '2026-04-08 13:37:50', '2026-04-08 23:35:27'),
(98, 'processing', 31, 'Jack', '1212121212', 'bhopal', 'online', 'pending', NULL, NULL, 1769.12, 269.87, 0.00, 10, 15, NULL, NULL, '2026-04-09 01:11:27', '2026-04-09 01:11:27'),
(99, 'processing', 31, 'Mack', '1212121212', 'bhopal', 'cod', 'pending', NULL, NULL, 1769.12, 269.87, 0.00, 10, 15, NULL, NULL, '2026-04-09 01:20:31', '2026-04-09 01:20:31'),
(100, 'delivered', 31, 'jonn', '1234567891', 'delhi', 'cod', 'success', NULL, NULL, 1769.12, 269.87, 0.00, 10, 15, NULL, NULL, '2026-04-09 01:33:34', '2026-05-03 15:06:29'),
(102, 'processing', 31, 'anjali', '1212121212', 'bhopal', 'cod', 'pending', NULL, NULL, 1769.12, 269.87, 50.00, 10, 15, NULL, NULL, '2026-04-20 04:14:39', '2026-04-20 04:14:39'),
(103, 'processing', 31, 'mack', '1212121212', 'bhopal', 'online', 'pending', NULL, NULL, 1769.12, 269.87, 50.00, 10, 15, NULL, NULL, '2026-04-20 04:15:06', '2026-04-20 04:15:06'),
(108, 'processing', 31, 'Jack', '1212121212', 'delhi', 'cod', 'pending', NULL, NULL, 5306.46, 809.46, 0.00, 10, 15, NULL, NULL, '2026-05-04 08:51:16', '2026-05-04 08:51:16'),
(109, 'processing', 31, 'Mack', '1212121212', 'bhopal', 'cod', 'pending', NULL, NULL, 1414.82, 215.82, 50.00, 10, 15, NULL, NULL, '2026-05-04 08:52:12', '2026-05-04 08:52:12'),
(110, 'processing', 31, 'Eliot Johnson', '1212121212', 'bhopal', 'cod', 'pending', NULL, NULL, 1414.82, 215.82, 50.00, 10, 15, NULL, NULL, '2026-05-04 10:38:30', '2026-05-04 10:38:30');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`, `size`, `color`) VALUES
(45, 89, 77, 1, 1499.25, '2026-04-08 12:34:53', '2026-04-08 12:34:53', 'M', 'Yellow'),
(46, 90, 77, 1, 1499.25, '2026-04-08 12:43:23', '2026-04-08 12:43:23', 'M', 'Yellow'),
(47, 91, 77, 1, 1499.25, '2026-04-08 12:58:38', '2026-04-08 12:58:38', 'M', 'Yellow'),
(48, 92, 77, 1, 1499.25, '2026-04-08 13:04:48', '2026-04-08 13:04:48', 'M', 'Yellow'),
(49, 93, 77, 3, 4497.75, '2026-04-08 13:20:18', '2026-04-08 13:20:18', NULL, NULL),
(53, 97, 77, 1, 1499.25, '2026-04-08 13:37:50', '2026-04-08 13:37:50', NULL, NULL),
(54, 98, 77, 1, 1499.25, '2026-04-09 01:11:27', '2026-04-09 01:11:27', NULL, NULL),
(55, 99, 77, 1, 1499.25, '2026-04-09 01:20:31', '2026-04-09 01:20:31', NULL, NULL),
(56, 100, 77, 1, 1499.25, '2026-04-09 01:33:34', '2026-04-09 01:33:34', NULL, NULL),
(58, 102, 77, 1, 1499.25, '2026-04-20 04:14:39', '2026-04-20 04:14:39', 'M', 'Yellow'),
(59, 103, 77, 1, 1499.25, '2026-04-20 04:15:06', '2026-04-20 04:15:06', 'M', 'Yellow'),
(64, 108, 83, 3, 4497.00, '2026-05-04 08:51:16', '2026-05-04 08:51:16', NULL, NULL),
(65, 109, 82, 1, 1199.00, '2026-05-04 08:52:12', '2026-05-04 08:52:12', 'XL', 'Green'),
(66, 110, 82, 1, 1199.00, '2026-05-04 10:38:30', '2026-05-04 10:38:30', 'XL', 'Green');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(50) NOT NULL DEFAULT 'razorpay',
  `provider_order_id` varchar(255) DEFAULT NULL,
  `provider_payment_id` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `status` enum('initiated','success','failed') NOT NULL DEFAULT 'initiated',
  `payment_method` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sub_cat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `mrp` decimal(10,2) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `actual_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `platform_discount` decimal(5,2) DEFAULT NULL,
  `gst_percentage` decimal(5,2) DEFAULT NULL,
  `shipping_charge` decimal(10,2) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `variants` longtext DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `likes` int(11) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `shipping_days` int(11) DEFAULT NULL,
  `delivery_days` int(11) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `description` text DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sub_cat_id`, `vendor_id`, `name`, `price`, `mrp`, `cost_price`, `actual_price`, `discount`, `platform_discount`, `gst_percentage`, `shipping_charge`, `size`, `color`, `variants`, `video`, `likes`, `stock`, `shipping_days`, `delivery_days`, `status`, `description`, `images`, `image`, `created_at`, `updated_at`) VALUES
(77, 12, 14, 25, 'Women Floral Printed Kurti Set', 1499.25, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873803_kurti9.jpg', '2026-03-28 03:40:01', '2026-05-04 05:50:03'),
(78, 12, 14, 25, 'alpha book', 880.00, NULL, NULL, 1100.00, 20.00, NULL, 18.00, NULL, '[\"XXL\"]', '[{\"code\":\"#000000\",\"name\":\"purple\"}]', NULL, NULL, NULL, 4, 0, 0, 'active', 'self help book', NULL, 'storage/products/1777820376_20260416_082743.jpg', '2026-05-03 14:59:36', '2026-05-03 14:59:36'),
(79, 12, 14, 25, 'alpha book', 880.00, NULL, NULL, 1100.00, 20.00, NULL, 18.00, NULL, '[\"XXL\"]', '[{\"code\":\"#000000\",\"name\":\"purple\"}]', NULL, NULL, NULL, 4, 0, 0, 'active', 'self help book', NULL, 'storage/products/1777820383_20260416_082743.jpg', '2026-05-03 14:59:43', '2026-05-03 14:59:43'),
(80, 12, 14, 25, 'Stylish Kurti Set 1', 1299.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1774712000_kurti-img1-removebg-preview.png', '2026-05-04 05:30:08', '2026-05-04 05:30:08'),
(81, 12, 14, 25, 'Designer Kurti Set 2', 1399.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873272_kurti1.webp', '2026-05-04 05:30:08', '2026-05-04 05:41:12'),
(82, 12, 14, 25, 'Casual Kurti Set 3', 1199.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873524_kurti2.webp', '2026-05-04 05:30:08', '2026-05-04 05:45:24'),
(83, 12, 14, 25, 'Party Wear Kurti 4', 1499.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873541_kurti3.webp', '2026-05-04 05:30:08', '2026-05-04 05:45:41'),
(84, 12, 14, 25, 'Printed Kurti 5', 1099.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873556_kurti5.webp', '2026-05-04 05:30:08', '2026-05-04 05:45:56'),
(85, 12, 14, 25, 'Elegant Kurti 6', 1599.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873573_kurti4.webp', '2026-05-04 05:30:08', '2026-05-04 05:46:13'),
(86, 12, 14, 25, 'Summer Kurti 7', 999.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873590_kurti6.jpg', '2026-05-04 05:30:08', '2026-05-04 05:46:30'),
(87, 12, 14, 25, 'Festive Kurti 8', 1699.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873625_kurti7.jpg', '2026-05-04 05:30:08', '2026-05-04 05:47:05'),
(88, 12, 14, 25, 'Trendy Kurti 9', 1349.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873715_kurti8.jpg', '2026-05-04 05:30:08', '2026-05-04 05:48:35'),
(89, 12, 14, 25, 'Ethnic Kurti 10', 1449.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873730_kurti10.jpg', '2026-05-04 05:30:08', '2026-05-04 05:48:50'),
(90, 12, 14, 25, 'Classic Kurti 11', 1249.00, NULL, NULL, 1999.00, 25.00, NULL, 18.00, NULL, '[\"S\",\"M\"]', '[{\"code\":\"#d51010\",\"name\":\"Red\"},{\"code\":\"#000000\",\"name\":\"Black\"},{\"code\":\"#d0ca16\",\"name\":\"Yellow\"},{\"code\":\"#1a80e0\",\"name\":\"Blue\"}]', NULL, NULL, NULL, 47, 10, 15, 'active', 'This elegant floral printed kurti set is perfect for daily wear and casual outings. \r\nMade with soft breathable fabric, it provides comfort and style together. \r\nAvailable in multiple sizes and trendy colors to suit your personality.', NULL, 'storage/products/1777873787_kurti11.jpg', '2026-05-04 05:30:08', '2026-05-04 05:49:47'),
(95, 12, 14, 25, 'test', 600.00, NULL, NULL, 800.00, 25.00, NULL, 5.00, NULL, '[\"S\"]', '[{\"code\":\"#3616d4\",\"name\":\"blue\"}]', NULL, NULL, NULL, 50, 10, 15, 'inactive', 'test', NULL, 'storage/products/1777887539_kurti1.webp', '2026-05-04 09:38:59', '2026-05-04 09:39:27');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `created_at`, `updated_at`) VALUES
(17, 77, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-03-28 10:03:49', '2026-03-28 10:03:49'),
(18, 77, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-03-28 10:03:49', '2026-03-28 10:03:49'),
(19, 78, 'storage/products/69f762d8e7fc7_20260416_082757.jpg', '2026-05-03 14:59:36', '2026-05-03 14:59:36'),
(20, 79, 'storage/products/69f762df17752_20260416_082757.jpg', '2026-05-03 14:59:43', '2026-05-03 14:59:43'),
(21, 90, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(22, 89, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(23, 88, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(24, 87, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(25, 86, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(26, 85, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(27, 84, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(28, 83, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(29, 82, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(30, 81, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(31, 80, 'storage/products/69c7f4dd5718f_kurti-img2.png', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(32, 90, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(33, 89, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(34, 88, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(35, 87, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(36, 86, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(37, 85, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(38, 84, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(39, 83, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(40, 82, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(41, 81, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(42, 80, 'storage/products/69c7f4dd57ea5_kurti-img3.webp', '2026-05-04 05:30:47', '2026-05-04 05:30:47'),
(52, 95, 'storage/products/69f869330df90_kurti1.webp', '2026-05-04 09:38:59', '2026-05-04 09:38:59'),
(53, 95, 'storage/products/69f869330e891_kurti2.webp', '2026-05-04 09:38:59', '2026-05-04 09:38:59'),
(54, 95, 'storage/products/69f869330ee38_kurti3.webp', '2026-05-04 09:38:59', '2026-05-04 09:38:59');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `mrp` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `color`, `price`, `mrp`, `stock`, `created_at`, `updated_at`) VALUES
(241, 78, 'XXL', 'purple', 880.00, 1100.00, 4, '2026-05-03 14:59:36', '2026-05-03 14:59:36'),
(242, 79, 'XXL', 'purple', 880.00, 1100.00, 4, '2026-05-03 14:59:43', '2026-05-03 14:59:43'),
(253, 80, 'S', 'Black', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(264, 80, 'S', 'Red', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(275, 80, 'S', 'Blue', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(286, 80, 'S', 'Yellow', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(297, 80, 'S', 'Green', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(308, 80, 'M', 'Black', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(319, 80, 'M', 'Red', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(330, 80, 'M', 'Blue', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(341, 80, 'M', 'Yellow', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(352, 80, 'M', 'Green', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(363, 80, 'XL', 'Black', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(374, 80, 'XL', 'Red', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(385, 80, 'XL', 'Blue', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(396, 80, 'XL', 'Yellow', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(407, 80, 'XL', 'Green', 1499.25, 1999.00, 50, '2026-05-04 05:31:00', '2026-05-04 05:31:00'),
(513, 81, 'S', 'Black', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(514, 81, 'S', 'Red', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(515, 81, 'S', 'Blue', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(516, 81, 'S', 'Yellow', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(517, 81, 'S', 'Green', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(518, 81, 'M', 'Black', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(519, 81, 'M', 'Red', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(520, 81, 'M', 'Blue', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(521, 81, 'M', 'Yellow', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(522, 81, 'M', 'Green', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(523, 81, 'XL', 'Black', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(524, 81, 'XL', 'Red', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(525, 81, 'XL', 'Blue', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(526, 81, 'XL', 'Yellow', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(527, 81, 'XL', 'Green', 1399.00, 1999.00, 47, '2026-05-04 05:41:12', '2026-05-04 05:41:12'),
(528, 82, 'S', 'Black', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(529, 82, 'S', 'Red', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(530, 82, 'S', 'Blue', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(531, 82, 'S', 'Yellow', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(532, 82, 'S', 'Green', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(533, 82, 'M', 'Black', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(534, 82, 'M', 'Red', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(535, 82, 'M', 'Blue', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(536, 82, 'M', 'Yellow', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(537, 82, 'M', 'Green', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(538, 82, 'XL', 'Black', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(539, 82, 'XL', 'Red', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(540, 82, 'XL', 'Blue', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(541, 82, 'XL', 'Yellow', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(542, 82, 'XL', 'Green', 1199.00, 1999.00, 47, '2026-05-04 05:45:24', '2026-05-04 05:45:24'),
(543, 83, 'S', 'Black', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(544, 83, 'S', 'Red', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(545, 83, 'S', 'Blue', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(546, 83, 'S', 'Yellow', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(547, 83, 'S', 'Green', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(548, 83, 'M', 'Black', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(549, 83, 'M', 'Red', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(550, 83, 'M', 'Blue', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(551, 83, 'M', 'Yellow', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(552, 83, 'M', 'Green', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(553, 83, 'XL', 'Black', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(554, 83, 'XL', 'Red', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(555, 83, 'XL', 'Blue', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(556, 83, 'XL', 'Yellow', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(557, 83, 'XL', 'Green', 1499.00, 1999.00, 47, '2026-05-04 05:45:41', '2026-05-04 05:45:41'),
(558, 84, 'S', 'Black', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(559, 84, 'S', 'Red', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(560, 84, 'S', 'Blue', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(561, 84, 'S', 'Yellow', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(562, 84, 'S', 'Green', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(563, 84, 'M', 'Black', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(564, 84, 'M', 'Red', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(565, 84, 'M', 'Blue', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(566, 84, 'M', 'Yellow', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(567, 84, 'M', 'Green', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(568, 84, 'XL', 'Black', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(569, 84, 'XL', 'Red', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(570, 84, 'XL', 'Blue', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(571, 84, 'XL', 'Yellow', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(572, 84, 'XL', 'Green', 1099.00, 1999.00, 47, '2026-05-04 05:45:56', '2026-05-04 05:45:56'),
(573, 85, 'S', 'Black', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(574, 85, 'S', 'Red', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(575, 85, 'S', 'Blue', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(576, 85, 'S', 'Yellow', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(577, 85, 'S', 'Green', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(578, 85, 'M', 'Black', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(579, 85, 'M', 'Red', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(580, 85, 'M', 'Blue', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(581, 85, 'M', 'Yellow', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(582, 85, 'M', 'Green', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(583, 85, 'XL', 'Black', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(584, 85, 'XL', 'Red', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(585, 85, 'XL', 'Blue', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(586, 85, 'XL', 'Yellow', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(587, 85, 'XL', 'Green', 1599.00, 1999.00, 47, '2026-05-04 05:46:13', '2026-05-04 05:46:13'),
(588, 86, 'S', 'Black', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(589, 86, 'S', 'Red', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(590, 86, 'S', 'Blue', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(591, 86, 'S', 'Yellow', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(592, 86, 'S', 'Green', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(593, 86, 'M', 'Black', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(594, 86, 'M', 'Red', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(595, 86, 'M', 'Blue', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(596, 86, 'M', 'Yellow', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(597, 86, 'M', 'Green', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(598, 86, 'XL', 'Black', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(599, 86, 'XL', 'Red', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(600, 86, 'XL', 'Blue', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(601, 86, 'XL', 'Yellow', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(602, 86, 'XL', 'Green', 999.00, 1999.00, 47, '2026-05-04 05:46:30', '2026-05-04 05:46:30'),
(603, 87, 'S', 'Black', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(604, 87, 'S', 'Red', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(605, 87, 'S', 'Blue', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(606, 87, 'S', 'Yellow', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(607, 87, 'S', 'Green', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(608, 87, 'M', 'Black', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(609, 87, 'M', 'Red', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(610, 87, 'M', 'Blue', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(611, 87, 'M', 'Yellow', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(612, 87, 'M', 'Green', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(613, 87, 'XL', 'Black', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(614, 87, 'XL', 'Red', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(615, 87, 'XL', 'Blue', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(616, 87, 'XL', 'Yellow', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(617, 87, 'XL', 'Green', 1699.00, 1999.00, 47, '2026-05-04 05:47:05', '2026-05-04 05:47:05'),
(618, 88, 'S', 'Black', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(619, 88, 'S', 'Red', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(620, 88, 'S', 'Blue', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(621, 88, 'S', 'Yellow', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(622, 88, 'S', 'Green', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(623, 88, 'M', 'Black', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(624, 88, 'M', 'Red', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(625, 88, 'M', 'Blue', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(626, 88, 'M', 'Yellow', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(627, 88, 'M', 'Green', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(628, 88, 'XL', 'Black', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(629, 88, 'XL', 'Red', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(630, 88, 'XL', 'Blue', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(631, 88, 'XL', 'Yellow', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(632, 88, 'XL', 'Green', 1349.00, 1999.00, 47, '2026-05-04 05:48:35', '2026-05-04 05:48:35'),
(633, 89, 'S', 'Black', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(634, 89, 'S', 'Red', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(635, 89, 'S', 'Blue', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(636, 89, 'S', 'Yellow', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(637, 89, 'S', 'Green', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(638, 89, 'M', 'Black', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(639, 89, 'M', 'Red', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(640, 89, 'M', 'Blue', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(641, 89, 'M', 'Yellow', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(642, 89, 'M', 'Green', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(643, 89, 'XL', 'Black', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(644, 89, 'XL', 'Red', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(645, 89, 'XL', 'Blue', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(646, 89, 'XL', 'Yellow', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(647, 89, 'XL', 'Green', 1449.00, 1999.00, 47, '2026-05-04 05:48:50', '2026-05-04 05:48:50'),
(648, 90, 'S', 'Black', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(649, 90, 'S', 'Red', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(650, 90, 'S', 'Blue', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(651, 90, 'S', 'Yellow', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(652, 90, 'S', 'Green', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(653, 90, 'M', 'Black', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(654, 90, 'M', 'Red', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(655, 90, 'M', 'Blue', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(656, 90, 'M', 'Yellow', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(657, 90, 'M', 'Green', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(658, 90, 'XL', 'Black', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(659, 90, 'XL', 'Red', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(660, 90, 'XL', 'Blue', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(661, 90, 'XL', 'Yellow', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(662, 90, 'XL', 'Green', 1249.00, 1999.00, 47, '2026-05-04 05:49:47', '2026-05-04 05:49:47'),
(663, 77, 'S', 'Black', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(664, 77, 'S', 'Red', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(665, 77, 'S', 'Blue', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(666, 77, 'S', 'Yellow', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(667, 77, 'S', 'Green', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(668, 77, 'M', 'Black', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(669, 77, 'M', 'Red', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(670, 77, 'M', 'Blue', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(671, 77, 'M', 'Yellow', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(672, 77, 'M', 'Green', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(673, 77, 'XL', 'Black', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(674, 77, 'XL', 'Red', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(675, 77, 'XL', 'Blue', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(676, 77, 'XL', 'Yellow', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(677, 77, 'XL', 'Green', 1499.25, 1999.00, 47, '2026-05-04 05:50:03', '2026-05-04 05:50:03'),
(678, 95, 'S', 'blue', 600.00, 800.00, 50, '2026-05-04 09:38:59', '2026-05-04 09:38:59');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `review` text NOT NULL,
  `video` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `order_id`, `user_id`, `name`, `rating`, `review`, `video`, `created_at`, `updated_at`) VALUES
(11, 77, 97, 31, 'John', 3, 'Amazing', NULL, '2026-04-08 23:36:54', '2026-04-08 23:36:54');

-- --------------------------------------------------------

--
-- Table structure for table `review_images`
--

CREATE TABLE `review_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `review_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `review_images`
--

INSERT INTO `review_images` (`id`, `review_id`, `image`, `created_at`, `updated_at`) VALUES
(8, 11, 'storage/reviews/1775711214_kurti-img1-removebg-preview.png', '2026-04-08 23:36:54', '2026-04-08 23:36:54');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('DHWpwOr5Cd3FlFyrP6ukno00G81EMWuWtfWQcn9y', NULL, '2a02:4780:1::3', 'Go-http-client/2.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNU9ISlo1bUJRRmdyY2w0ZWx5YWk1Y2pRa3o5c2JPbXpEU3JxUmVjOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1778289247),
('Eu3iekX2wNjYD9O8aM9euTbwUzUhfPvMw2RzVEdp', NULL, '2a02:4780:1::3', 'Go-http-client/2.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ3Jha2lDdTY2OWxkZldPSGxPTGFmOEU0c2ZXdFk3TjVzTUgwNFVZTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1778466067),
('i0RTYy65vFIqEETv6QRGrxnRH3rP3e0eNjkvWl2S', NULL, '2a02:4780:1::3', 'Go-http-client/2.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiendmbTYzWUgwVTNzUnd6R0V6WkVYMFozYThhSzY3ZU9acVhiUXFLQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1778579684),
('inR4ahdcNi7i0fYymuviJqYejGTap78kwscHftGw', NULL, '150.107.99.84', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNlI1T0I3c0xYTk0yT0gwRjZaMGtjQzR3alZXWE5WOUJGYVJDa2VMbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0ODoiaHR0cHM6Ly9naWZ0YW5kZ2lnZ2xlcy5hY3R0Y29ubmVjdC5jb20vZGFzaGJvYXJkIjt9fQ==', 1778145159),
('KHNz5IOjqByylaDHQyfxmALewMgS2lT58AjVoUXu', NULL, '143.198.228.249', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieEpVQWRaNUhQRDdDSHozdzVKWXRHQVBJeFRnYlV5V3NWcWpHaFRBRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1778296315),
('SwMjutnsk7qGUtsPJ8UfzX61cPtYeLfcczvR3jXO', NULL, '2a02:4780:1::3', 'Go-http-client/2.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWlQ3ZmJRUm9Fa0FWNEs4UnVDSEV1WjRHdDFEaE1LSjRBZHRVUkQ5bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1778238971),
('WLcmYOg4jAGxpyJ63gEsx87RQSr9aaqTFD4mDnEG', NULL, '2a02:4780:1::3', 'Go-http-client/2.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYWM1YXZTUlN4V3lZQWJXaXZqclBhZWdTZlJxbTFZcTBEMEVvWVRIUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1778406218),
('xH5tnOAxM191K7p3Ygj8zB65zIKlPP4Ha3Za8DiJ', NULL, '2602:80d:1008::68', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWHlmYlY0V2E3UXRHOFZzcjg5aFE3eHc5aEZLMlR5ZUwyYjIwRUhkNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZ2lmdGFuZGdpZ2dsZXMuYWN0dGNvbm5lY3QuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1778535872);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `facebook_id` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `role` enum('admin','vendor','user') DEFAULT 'user',
  `status` enum('active','blocked') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `country`, `state`, `district`, `city`, `pincode`, `address`, `google_id`, `facebook_id`, `password`, `otp`, `otp_expires_at`, `remember_token`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Admin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$IzgyG7GsA9LYD2In72ITzO68iqcEl9NujdyIS3IXDEHv2PGY6GW6q', '111111', '2026-03-17 05:51:05', NULL, 'admin', 'active', '2026-01-28 07:04:33', '2026-03-17 05:41:05'),
(31, 'John', 'john@gmail.com', '6235698745', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$05AwuXuJM/lTPMYOLTba8OrkwRrZAYOoZseDt66vySn4d3H/X03s2', NULL, NULL, NULL, 'user', 'active', '2026-04-08 12:05:30', '2026-04-20 01:26:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `full_name`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 31, 'Jonn', '6256589658', 'Bhopal', '2026-04-20 01:11:35', '2026-04-20 01:11:35');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `role` varchar(50) DEFAULT 'vendor',
  `phone` varchar(255) NOT NULL,
  `country` varchar(255) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `category` varchar(150) DEFAULT NULL,
  `business_type` varchar(50) DEFAULT NULL,
  `gst_number` varchar(255) DEFAULT NULL,
  `gst_percentage` decimal(5,2) DEFAULT NULL,
  `shipping_days` int(11) DEFAULT NULL,
  `delivery_days` int(11) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `blocked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `password`, `otp`, `otp_expires_at`, `role`, `phone`, `country`, `business_name`, `city`, `state`, `district`, `pincode`, `address`, `category`, `business_type`, `gst_number`, `gst_percentage`, `shipping_days`, `delivery_days`, `banner`, `status`, `blocked_at`, `created_at`, `updated_at`) VALUES
(25, 'Vrushali G', 'Vrushali@gmail.com', '$2y$12$9y8jj1064p2oO95qq/GSPOxz2HB1xXiRUsGloLEQUH6pF8EQz/Qqq', NULL, NULL, 'vendor', '9234856932', 'India', 'Fashion Hub', 'Anjar', 'Gujarat', 'Berasia', '423654', 'New jail road,bhopal', 'Fashion', 'Partnership', '27ABCDE1234F1Z9', NULL, NULL, NULL, NULL, 'approved', NULL, '2026-03-28 01:24:29', '2026-03-28 03:17:35'),
(26, 'Testvendor', 'testvendor@gmail.com', '$2y$12$PZVOWDw9GCGVAfICMPT1ROAeNxfdZs.SkLe3FesLHxVjQa.zQf8Sm', NULL, NULL, 'vendor', '6256478958', 'India', 'Test bussiness', 'Narela', 'Delhi', 'Bhopal', '256324', 'bhopal', 'Beauty & Personal Care', 'Partnership', '27ABCDE1234F1Z6', NULL, NULL, NULL, NULL, 'pending', NULL, '2026-04-08 23:04:47', '2026-04-08 23:04:47'),
(27, 'test', 'testvendor11@gmail.com', '$2y$12$j8EgrYNle7stHjfNoxmByulSohNZUz2brXFGj6aUvQcrjERydPrFm', NULL, NULL, 'vendor', '1234567898', 'India', 'Test bussiness', 'Virar', 'Maharashtra', 'Bhopal', '123652', 'bhopal', 'books', 'Proprietor', '27ABCDE1234F1Z3', NULL, NULL, NULL, NULL, 'approved', NULL, '2026-05-04 09:26:55', '2026-05-04 10:01:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_cart` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_product` (`cart_id`,`product_id`),
  ADD KEY `fk_cart_item_product` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_vendor_id_foreign` (`vendor_id`),
  ADD KEY `categories_user_id_foreign` (`user_id`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `checkouts`
--
ALTER TABLE `checkouts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_users`
--
ALTER TABLE `notification_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notification_users_notification_id_foreign` (`notification_id`),
  ADD KEY `notification_users_user_id_foreign` (`user_id`),
  ADD KEY `notification_users_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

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
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_vendor_id` (`vendor_id`),
  ADD KEY `idx_provider_payment_id` (`provider_payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variants_product_id_foreign` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `review_images`
--
ALTER TABLE `review_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `review_images_review_id_foreign` (`review_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `user_addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `checkouts`
--
ALTER TABLE `checkouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notification_users`
--
ALTER TABLE `notification_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=679;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `review_images`
--
ALTER TABLE `review_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `categories_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_users`
--
ALTER TABLE `notification_users`
  ADD CONSTRAINT `notification_users_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notification_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notification_users_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payment_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_payment_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `review_images`
--
ALTER TABLE `review_images`
  ADD CONSTRAINT `review_images_review_id_foreign` FOREIGN KEY (`review_id`) REFERENCES `reviews` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
