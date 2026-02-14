-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 14, 2026 at 09:10 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ipm`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'admin', '2026-02-13 11:15:49');

-- --------------------------------------------------------

--
-- Table structure for table `contact_inquiries`
--

CREATE TABLE `contact_inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_inquiries`
--

INSERT INTO `contact_inquiries` (`id`, `name`, `email`, `phone`, `subject`, `message`, `submitted_at`) VALUES
(1, 'rahul singh', 'rathoredipanshu21@gmail.com', '06201403690', 'test', 'test', '2026-02-14 08:01:13');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_path`, `created_at`) VALUES
(1, '1771054782_7-box-packing-office-shifting-service.png', '2026-02-14 07:39:42'),
(2, '1771054794_robinson-greig-HrnAxAUwle8-unsplash.jpg', '2026-02-14 07:39:54'),
(3, '1771054805_cargo-packers-and-movers-service.jpg', '2026-02-14 07:40:05');

-- --------------------------------------------------------

--
-- Table structure for table `hero_banners`
--

CREATE TABLE `hero_banners` (
  `id` int(11) NOT NULL,
  `heading` varchar(100) DEFAULT NULL,
  `description` varchar(250) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_banners`
--

INSERT INTO `hero_banners` (`id`, `heading`, `description`, `image_path`, `created_at`) VALUES
(1, 'Fast & Secure Shifting Services', 'Moving Every Corner of India with 100% safety and professional care for your valued belongings', 'hero_1770981770.jpg', '2026-02-13 11:22:50'),
(2, 'India’s Most Trusted Relocation Partner', 'Experience a stress-free relocation with our expert team, ensuring timely delivery across Bharat.', 'hero_1770981930.jpg', '2026-02-13 11:25:30');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `order_id` varchar(100) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `message` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `order_id`, `customer_name`, `rating`, `message`, `status`, `submitted_at`) VALUES
(1, 'IPM-2026-001', 'Dipanshu Singh', 4, 'test', 'approved', '2026-02-14 08:01:44');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `short_desc` text DEFAULT NULL,
  `long_desc` text DEFAULT NULL,
  `speciality` text DEFAULT NULL,
  `rate` varchar(100) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `images` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `short_desc`, `long_desc`, `speciality`, `rate`, `duration`, `images`, `created_at`) VALUES
(1, 'Premium Corporate Office Relocation', 'Expert business and office shifting with zero downtime and secure IT infrastructure handling.', 'We specialize in seamless corporate transitions across India and Jharkhand. Our professional team handles everything from the meticulous picking of workstations at your current door to the organized setup at your new office door. We prioritize \"Business Continuity,\" ensuring your IT assets, servers, and sensitive documents are transported with the highest level of precision and care.', 'IT Asset Management, Weekend Shifting, Zero Downtime, Heavy Machinery Handling, Specialized Document Packing.', '₹60 per km (Estimated)', '24 - 48 Hours', '[\"1770984866_7-box-packing-office-shifting-service.png\",\"1770984866_8-box-packing-office-shifting-service.png\",\"1770984866_10-box-packing-office-shifting-service.png\"]', '2026-02-13 12:14:26'),
(2, 'Door-to-Door Household Shifting', 'Reliable and stress-free home relocation services in Dhanbad and across all of India.', 'Experience a truly personalized home moving journey. As the leading packers and movers in Dhanbad, we understand that we aren\'t just moving boxes—we are moving your life\'s memories. Our hallmark service includes premium multi-layer packing, where we pick every item from your current door and safely settle them into your new home’s door, ready for you to start your next chapter.', 'Multi-layer Bubble Wrap, Furniture Dismantling & Assembly, Crockery Specialists, Insurance Coverage, Door-to-Door Service.', '₹45 per km (Estimated)', '1 - 3 Days (Depending on distance)', '[\"1770984997_360-f-212510934-f1swghuzwgihm5zfuqjveyglnda1trxo-packers-and-movers-for-himachal-pradesh-1-0plen.jpg\",\"1770984997_cargo-packers-and-movers-service.jpg\",\"1770984997_home-shifting.jpg\"]', '2026-02-13 12:16:37'),
(3, 'Secure Car & Bike Carrier Service', 'Scratch-free vehicle transport using specialized carriers across Jharkhand and Pan-India routes.', 'Protect your valuable vehicles from the wear and tear of long-distance driving. We provide specialized car and bike transportation services using enclosed carriers to ensure your vehicle remains dust and scratch-free. From the initial inspection at your doorstep to the final delivery at your new location\'s door, your vehicle remains under constant GPS tracking for your peace of mind.', 'Enclosed Car Carriers, GPS Tracking, Scratch-proof Lashing, Transit Insurance, Door Pickup and Delivery.', '₹30 per km (Estimated)', '3 - 5 Days', '[\"1770986766_bike-transport-service-500x500 (1).webp\",\"1770986766_car-bike-transport-services-1762507705-8422461.jpg\",\"1770986766_bike-transport-service-500x500.webp\"]', '2026-02-13 12:46:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_banners`
--
ALTER TABLE `hero_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hero_banners`
--
ALTER TABLE `hero_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
