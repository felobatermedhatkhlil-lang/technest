-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 31 مارس 2026 الساعة 23:02
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `technest_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `icon`, `created_at`) VALUES
(1, 'هواتف', 'أحدث الهواتف الذكية من أفضل الماركات العالمية', 'fas fa-mobile-alt', '2026-03-30 05:24:35'),
(2, 'لابتوب', 'أجهزة لابتوب متطورة للعمل والألعاب', 'fas fa-laptop', '2026-03-30 05:24:35'),
(3, 'سماعات', 'سماعات عالية الجودة لعشاق الموسيقى', 'fas fa-headphones', '2026-03-30 05:24:35'),
(4, 'تابلت', 'أجهزة تابلت للمذاكرة والعمل', 'fas fa-tablet-alt', '2026-03-30 05:24:35'),
(5, 'ساعات ذكية', 'ساعات ذكية بتقنيات حديثة', 'fas fa-clock', '2026-03-30 05:24:35');

-- --------------------------------------------------------

--
-- بنية الجدول `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) DEFAULT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','read','replied','resolved') DEFAULT 'pending',
  `reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `complaints`
--

INSERT INTO `complaints` (`id`, `order_number`, `fullname`, `phone`, `email`, `subject`, `message`, `status`, `reply`, `created_at`) VALUES
(1, 'ORD-20260330-F496BB', 'felobater medhat', '01066773637', 'felobatermedhatkhlil@gmail.com', 'تأخر فى الشحن', 'لقد قلتم لى أن الطرد سيصل خلال أسبوع ولم يصل حتى الأن', 'resolved', 'طلبك لم يتم التعرف عليه', '2026-03-30 21:54:25');

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `items` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `fullname`, `phone`, `email`, `address`, `payment_method`, `notes`, `items`, `total`, `status`, `created_at`) VALUES
(8, 'ORD-20260330-F496BB', 'felobater medhat', '01066773637', 'felobatermedhatkhlil@gmail.com', 'نزالى طحا سمالوط غرب المنيا', 'cod', '', '[{\"id\":\"6\",\"name\":\"Apple Watch Series 9\",\"price\":16999,\"quantity\":2}]', 33998.00, 'pending', '2026-03-30 21:50:39');

-- --------------------------------------------------------

--
-- بنية الجدول `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `category_id`, `image`, `description`) VALUES
(1, 'iPhone 15 Pro Max', 49999.00, 'هواتف', NULL, 'iphone15.jpg', 'شريحة A17 Pro، كاميرا 48 ميجابكسل، تصميم تيتانيوم'),
(2, 'Samsung Galaxy S24 Ultra', 44999.00, 'هواتف', NULL, 's24ultra.jpg', 'شاشة 6.8 بوصة، قلم S Pen، كاميرا 200 ميجابكسل'),
(3, 'MacBook Air M3', 59999.00, 'لابتوب', NULL, 'macbook_m3.jpg', 'شريحة M3، عمر بطارية حتى 18 ساعة'),
(4, 'Sony WH-1000XM5', 7999.00, 'سماعات', NULL, 'sony_xm5.jpg', 'إلغاء ضوضاء رائد، صوت عالي الدقة'),
(5, 'iPad Pro 12.9', 38999.00, 'تابلت', NULL, 'ipad_pro.jpg', 'شاشة Liquid Retina XDR، شريحة M2'),
(6, 'Apple Watch Series 9', 16999.00, 'ساعات ذكية', NULL, 'apple_watch9.jpg', 'شاشة Retina دائمة الإضاءة، اكتشاف الحوادث');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
