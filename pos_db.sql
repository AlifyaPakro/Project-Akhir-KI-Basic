-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20250909.be01432c56
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 14, 2025 at 01:56 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Alifya', 'alifya@gmail.com', '25d55ad283aa400af464c76d713c07ad', '2025-09-13 06:03:38'),
(3, 'admin', 'admin01@gmail.com', '25d55ad283aa400af464c76d713c07ad', '2025-09-14 12:46:48'),
(4, 'Ferdy', 'ferdy@gmail.com', '25d55ad283aa400af464c76d713c07ad', '2025-09-14 13:11:32');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Novel', '2025-09-13 06:03:38'),
(2, 'Buku Pelajaran', '2025-09-13 06:03:38'),
(3, 'Buku Agama', '2025-09-13 06:03:38'),
(4, 'Buku Komik', '2025-09-13 06:03:38'),
(5, 'Buku Anak', '2025-09-13 06:03:38'),
(6, 'Buku Teknologi', '2025-09-13 06:03:38'),
(7, 'Buku Bisnis', '2025-09-13 06:03:38'),
(8, 'Buku Motivasi', '2025-09-13 06:03:38'),
(9, 'Buku Sejarah', '2025-09-13 06:03:38'),
(10, 'Buku Sains', '2025-09-13 06:03:38'),
(11, 'komik', '2025-09-14 13:24:30');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `address`, `created_at`) VALUES
(1, 'Ahmad Rizki', '081234567890', 'Jl. Merdeka No. 123, Jakarta', '2025-09-13 06:03:38'),
(2, 'Siti Nurhaliza', '081234567891', 'Jl. Sudirman No. 456, Bandung', '2025-09-13 06:03:38'),
(3, 'Budi Santoso', '081234567892', 'Jl. Gatot Subroto No. 789, Surabaya', '2025-09-13 06:03:38'),
(4, 'Dewi Kartika', '081234567893', 'Jl. Thamrin No. 321, Medan', '2025-09-13 06:03:38'),
(5, 'Eko Prasetyo', '081234567894', 'Jl. Diponegoro No. 654, Yogyakarta', '2025-09-13 06:03:38'),
(6, 'Rina Sari', '081234567895', 'Jl. Pahlawan No. 111, Semarang', '2025-09-13 06:03:38'),
(7, 'Joko Widodo', '081234567896', 'Jl. Veteran No. 222, Solo', '2025-09-13 06:03:38'),
(8, 'Maya Sari', '081234567897', 'Jl. Dipatiukur No. 333, Bandung', '2025-09-13 06:03:38'),
(9, 'Rudi Hartono', '081234567898', 'Jl. Asia Afrika No. 444, Bandung', '2025-09-13 06:03:38'),
(10, 'Sari Dewi', '081234567899', 'Jl. Malioboro No. 555, Yogyakarta', '2025-09-13 06:03:38'),
(11, 'Bambang Sutrisno', '081234567900', 'Jl. Gatot Subroto No. 666, Jakarta', '2025-09-13 06:03:38'),
(12, 'Indah Permata', '081234567901', 'Jl. Sudirman No. 777, Medan', '2025-09-13 06:03:38'),
(13, 'Agus Salim', '081234567902', 'Jl. Thamrin No. 888, Surabaya', '2025-09-13 06:03:38'),
(14, 'Lina Marlina', '081234567903', 'Jl. Diponegoro No. 999, Bandung', '2025-09-13 06:03:38'),
(15, 'Dedi Kurniawan', '081234567904', 'Jl. Merdeka No. 100, Yogyakarta', '2025-09-13 06:03:38'),
(16, 'Ferdy', '081234567891', 'Anaraja, NTT, Nggorea, Nangapanda, Ende Regency, East Nusa Tenggara', '2025-09-14 12:46:14'),
(17, 'saya', '081234567891', 'Anaraja, NTT, Nggorea, Nangapanda, Ende Regency, East Nusa Tenggara', '2025-09-14 13:31:04');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  `customer_id` int DEFAULT NULL,
  `total_product` int NOT NULL,
  `total_payment` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `admin_id`, `customer_id`, `total_product`, `total_payment`, `created_at`) VALUES
(1, 1, 1, 2, 200000.00, '2025-09-13 06:03:38'),
(2, 1, 2, 3, 350000.00, '2025-09-13 06:03:38'),
(3, 1, 3, 2, 150000.00, '2025-09-13 06:03:38'),
(4, 1, 4, 3, 275000.00, '2025-09-13 06:03:38'),
(5, 1, 5, 2, 180000.00, '2025-09-13 06:03:38'),
(6, 1, 6, 4, 320000.00, '2025-09-13 06:03:38'),
(7, 1, 7, 3, 250000.00, '2025-09-13 06:03:38'),
(8, 1, 8, 2, 140000.00, '2025-09-13 06:03:38'),
(9, 1, 9, 5, 400000.00, '2025-09-13 06:03:38'),
(10, 1, 10, 3, 220000.00, '2025-09-13 06:03:38'),
(11, 1, 11, 2, 160000.00, '2025-09-13 06:03:38'),
(12, 1, 12, 3, 280000.00, '2025-09-13 06:03:38'),
(13, 1, 13, 4, 350000.00, '2025-09-13 06:03:38'),
(14, 1, 14, 2, 120000.00, '2025-09-13 06:03:38'),
(15, 1, 15, 3, 240000.00, '2025-09-13 06:03:38'),
(16, 1, 15, 6, 630000.00, '2025-09-13 06:37:59'),
(17, 1, 16, 4, 380000.00, '2025-09-14 13:24:06');

-- --------------------------------------------------------

--
-- Table structure for table `order_products`
--

CREATE TABLE `order_products` (
  `id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_products`
--

INSERT INTO `order_products` (`id`, `order_id`, `product_id`, `quantity`, `total_price`) VALUES
(1, 1, 1, 2, 150000.00),
(2, 1, 5, 1, 85000.00),
(3, 2, 2, 1, 120000.00),
(4, 2, 8, 1, 150000.00),
(5, 2, 16, 1, 95000.00),
(6, 3, 10, 3, 75000.00),
(7, 3, 12, 2, 70000.00),
(8, 4, 19, 1, 110000.00),
(9, 4, 20, 1, 80000.00),
(10, 4, 25, 1, 90000.00),
(11, 5, 26, 1, 100000.00),
(12, 5, 1, 1, 75000.00),
(13, 6, 3, 1, 65000.00),
(14, 6, 4, 1, 70000.00),
(15, 6, 6, 1, 90000.00),
(16, 6, 7, 1, 85000.00),
(17, 7, 9, 2, 90000.00),
(18, 7, 11, 1, 30000.00),
(19, 7, 13, 1, 20000.00),
(20, 8, 14, 2, 50000.00),
(21, 8, 15, 1, 30000.00),
(22, 9, 17, 1, 80000.00),
(23, 9, 18, 1, 95000.00),
(24, 9, 21, 1, 120000.00),
(25, 9, 22, 1, 100000.00),
(26, 9, 23, 1, 85000.00),
(27, 10, 24, 1, 90000.00),
(28, 10, 27, 1, 110000.00),
(29, 10, 28, 1, 95000.00),
(30, 11, 29, 1, 100000.00),
(31, 11, 2, 1, 120000.00),
(32, 12, 5, 1, 85000.00),
(33, 12, 8, 1, 150000.00),
(34, 12, 19, 1, 110000.00),
(35, 13, 1, 1, 75000.00),
(36, 13, 2, 1, 120000.00),
(37, 13, 3, 1, 65000.00),
(38, 13, 4, 1, 70000.00),
(39, 14, 10, 2, 50000.00),
(40, 14, 11, 1, 30000.00),
(41, 15, 16, 1, 95000.00),
(42, 15, 17, 1, 80000.00),
(43, 15, 18, 1, 95000.00),
(44, 16, 29, 6, 630000.00),
(45, 17, 30, 4, 380000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `stock`, `image`, `created_at`, `is_active`) VALUES
(1, 1, 'Laskar Pelangi', 75000.00, 20, 'uploads/images.jpg', '2025-09-13 06:03:38', 1),
(2, 1, 'Harry Potter dan Batu Bertuah', 120000.00, 15, 'uploads/1757856232_images (24).jpg', '2025-09-13 06:03:38', 1),
(3, 1, 'Bumi Manusia', 65000.00, 25, 'uploads/1757856221_images (23).jpg', '2025-09-13 06:03:38', 1),
(4, 1, 'Pulang', 70000.00, 20, 'uploads/1757856203_images (22).jpg', '2025-09-13 06:03:38', 1),
(5, 2, 'Matematika SMA Kelas 10', 85000.00, 30, 'uploads/1757856192_images (21).jpg', '2025-09-13 06:03:38', 1),
(6, 2, 'Fisika SMA Kelas 11', 90000.00, 35, 'uploads/1757856181_images (29).jpg', '2025-09-13 06:03:38', 1),
(7, 2, 'Kimia SMA Kelas 12', 85000.00, 30, 'uploads/1757856077_images (20).jpg', '2025-09-13 06:03:38', 1),
(8, 3, 'Al-Quran Terjemahan', 150000.00, 25, 'uploads/1757856065_images (19).jpg', '2025-09-13 06:03:38', 1),
(9, 3, 'Hadis Arbain', 45000.00, 40, 'uploads/1757856042_images (18).jpg', '2025-09-13 06:03:38', 1),
(10, 4, 'One Piece Volume 1', 25000.00, 50, 'uploads/1757856015_images (17).jpg', '2025-09-13 06:03:38', 1),
(11, 4, 'Naruto Volume 1', 30000.00, 60, 'uploads/1757856001_images (16).jpg', '2025-09-13 06:03:38', 1),
(12, 4, 'Doraemon Volume 1', 20000.00, 80, 'uploads/1757855988_images (15).jpg', '2025-09-13 06:03:38', 1),
(13, 5, 'Cerita Rakyat Indonesia', 35000.00, 40, 'uploads/1757855977_images (28).jpg', '2025-09-13 06:03:38', 1),
(14, 5, 'Cerita Binatang', 25000.00, 50, 'uploads/1757855941_images (14).jpg', '2025-09-13 06:03:38', 1),
(15, 5, 'Belajar Membaca', 30000.00, 45, 'uploads/1757855927_images (13).jpg', '2025-09-13 06:03:38', 1),
(16, 6, 'Pemrograman Web dengan PHP', 95000.00, 12, 'uploads/1757855911_images (12).jpg', '2025-09-13 06:03:38', 1),
(17, 6, 'JavaScript untuk Pemula', 80000.00, 15, 'uploads/1757855894_images (11).jpg', '2025-09-13 06:03:38', 1),
(18, 6, 'Python Programming', 95000.00, 10, 'uploads/1757855885_images (10).jpg', '2025-09-13 06:03:38', 1),
(19, 7, 'Rich Dad Poor Dad', 110000.00, 18, 'uploads/1757855871_images (9).jpg', '2025-09-13 06:03:38', 1),
(20, 7, 'The Lean Startup', 120000.00, 12, 'uploads/1757855861_images (7).jpg', '2025-09-13 06:03:38', 1),
(21, 7, 'Good to Great', 100000.00, 8, 'uploads/1757855841_images (8).jpg', '2025-09-13 06:03:38', 1),
(22, 8, 'Think and Grow Rich', 80000.00, 22, 'uploads/1757855811_images (6).jpg', '2025-09-13 06:03:38', 1),
(23, 8, 'Atomic Habits', 85000.00, 20, 'uploads/1757855794_images (27).jpg', '2025-09-13 06:03:38', 1),
(24, 8, 'The Power of Now', 90000.00, 15, 'uploads/1757855751_images (5).jpg', '2025-09-13 06:03:38', 1),
(25, 9, 'Sejarah Indonesia Modern', 90000.00, 8, 'uploads/1757855734_images (26).jpg', '2025-09-13 06:03:38', 1),
(26, 9, 'Sejarah Dunia', 110000.00, 10, 'uploads/1757855696_images (4).jpg', '2025-09-13 06:03:38', 1),
(27, 9, 'Sejarah Nusantara', 95000.00, 12, 'uploads/1757855676_images (3).jpg', '2025-09-13 06:03:38', 1),
(28, 10, 'Fisika Dasar', 100000.00, 15, 'uploads/1757855556_images (2).jpg', '2025-09-13 06:03:38', 1),
(29, 10, 'Biologi Dasar', 105000.00, 12, 'uploads/1757855544_images (1).jpg', '2025-09-13 06:03:38', 1),
(30, 10, 'Kimia Dasar', 95000.00, 12, 'uploads/1757856116_images.jpg', '2025-09-13 06:03:38', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categories_name` (`name`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_customers_phone` (`phone`),
  ADD KEY `idx_customers_name` (`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_customer` (`customer_id`),
  ADD KEY `idx_orders_admin` (`admin_id`),
  ADD KEY `idx_orders_date` (`created_at`);

--
-- Indexes for table `order_products`
--
ALTER TABLE `order_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_products_order` (`order_id`),
  ADD KEY `idx_order_products_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_active` (`is_active`),
  ADD KEY `idx_products_name` (`name`),
  ADD KEY `idx_products_price` (`price`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `order_products`
--
ALTER TABLE `order_products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `order_products`
--
ALTER TABLE `order_products`
  ADD CONSTRAINT `order_products_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_products_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
