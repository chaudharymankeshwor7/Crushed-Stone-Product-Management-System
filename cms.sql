-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2023 at 01:40 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `cms_admin`
--

CREATE TABLE `cms_admin` (
  `admin_id` varchar(200) NOT NULL,
  `admin_name` varchar(200) NOT NULL,
  `admin_email` varchar(200) NOT NULL,
  `admin_password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cms_admin`
--

INSERT INTO `cms_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
('10e0b6dc958adfb5b094d8935a13aeadbe783c25', 'System Admin', 'admin@gmail.com', '10470c3b4b1fed12c3baac014be15fac67c6e815');

-- --------------------------------------------------------

--
-- Table structure for table `cms_completes`
--

CREATE TABLE `cms_completes` (
  `complete_id` varchar(200) NOT NULL,
  `shift` varchar(100) NOT NULL,
  `customer_id` varchar(200) NOT NULL,
  `order_code` varchar(200) NOT NULL,
  `complete_code` varchar(200) NOT NULL,
  `customer_address` varchar(200) NOT NULL,
  `date_completed` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cms_completes`
--

INSERT INTO `cms_completes` (`complete_id`, `shift`, `customer_id`, `order_code`, `complete_code`, `customer_address`, `date_completed`) VALUES
('2fb17d', 'Night', 'd05bc9b173bc', 'UDPA-4109', 'CKZY-1802', 'ktm', '2023-09-20 03:29:13'),
('573f55', 'Day', 'd05bc9b173bc', 'UDPA-4109', 'HTAV-7694', 'ktm', '2023-09-27 10:27:17'),
('91a68a', 'Day', 'd05bc9b173bc', 'UGEN-1264', 'KGXU-9314', 'ktm', '2023-09-27 10:43:49'),
('9344a6', 'Day', 'd05bc9b173bc', 'VZTM-7082', 'FSND-1854', 'ktm', '2023-10-03 11:31:09'),
('b1fdaa', 'Day', 'd05bc9b173bc', 'UGEN-1264', 'HLMT-6937', 'ktm', '2023-09-27 10:35:52'),
('bc42ea', 'Day', 'd05bc9b173bc', 'UGEN-1264', 'PCWF-3178', 'ktm', '2023-09-27 10:44:04'),
('bfe967', 'Day', 'd05bc9b173bc', 'UDPA-4109', 'QAVX-1905', 'ktm', '2023-09-27 10:27:44'),
('dc1950c265', 'Day', 'd05bc9b173bc', 'UGEN-1264', 'GMBQJ126VY', 'ktm', '2023-09-19 14:56:08');

-- --------------------------------------------------------

--
-- Table structure for table `cms_customers`
--

CREATE TABLE `cms_customers` (
  `customer_id` varchar(200) NOT NULL,
  `customer_name` varchar(200) NOT NULL,
  `customer_phoneno` varchar(200) NOT NULL,
  `customer_email` varchar(200) NOT NULL,
  `customer_password` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `address` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cms_customers`
--

INSERT INTO `cms_customers` (`customer_id`, `customer_name`, `customer_phoneno`, `customer_email`, `customer_password`, `created_at`, `address`) VALUES
('d05bc9b173bc', 'Hari', '9824230820', 'hari@gmail.com', '10470c3b4b1fed12c3baac014be15fac67c6e815', '2023-09-13 15:12:48.532694', 'ktm');

-- --------------------------------------------------------

--
-- Table structure for table `cms_orders`
--

CREATE TABLE `cms_orders` (
  `order_id` varchar(200) NOT NULL,
  `order_code` varchar(200) NOT NULL,
  `customer_id` varchar(200) NOT NULL,
  `customer_name` varchar(200) NOT NULL,
  `prod_id` varchar(200) NOT NULL,
  `prod_name` varchar(200) NOT NULL,
  `prod_price` varchar(200) NOT NULL,
  `prod_qty` varchar(200) NOT NULL,
  `order_status` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `customer_address` varchar(200) NOT NULL,
  `order_complete` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cms_orders`
--

INSERT INTO `cms_orders` (`order_id`, `order_code`, `customer_id`, `customer_name`, `prod_id`, `prod_name`, `prod_price`, `prod_qty`, `order_status`, `created_at`, `customer_address`, `order_complete`) VALUES
('1c30b79164', 'HNJG-6582', 'baff0d83f781', 'Ram', '876012f48f', 'mediumstone', '500', '4', 'Paid', '2023-09-06 05:53:52.335611', '', NULL),
('2954cd5ef6', 'KSFO-6032', 'd05bc9b173bc', 'Hari', '876012f48f', 'mediumstone', '500', '2', 'Paid', '2023-09-13 15:18:23.864203', '', NULL),
('6397f15173', 'JNBZ-3104', 'baff0d83f781', 'Ram', '876012f48f', 'mediumstone', '500', '2', '', '2023-09-08 01:29:57.838419', '', NULL),
('760c5d54b9', 'JPTH-8156', 'baff0d83f781', 'Ram', '876012f48f', 'mediumstone', '500', '5', '', '2023-09-05 18:46:29.681682', '', NULL),
('eb6e3dfa3f', 'VZTM-7082', 'd05bc9b173bc', 'Hari', '876012f48f', 'mediumstone', '500', '2', '', '2023-10-03 10:56:02.564837', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cms_pass_resets`
--

CREATE TABLE `cms_pass_resets` (
  `reset_id` int(20) NOT NULL,
  `reset_code` varchar(200) NOT NULL,
  `reset_token` varchar(200) NOT NULL,
  `reset_email` varchar(200) NOT NULL,
  `reset_status` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cms_pass_resets`
--

INSERT INTO `cms_pass_resets` (`reset_id`, `reset_code`, `reset_token`, `reset_email`, `reset_status`, `created_at`) VALUES
(2, 'RJ2IYF1ZOV', '107f9b0c179dbd6a4720be208fe798caf38924ba', 'admin@gmail.com', 'Pending', '2023-05-04 12:52:34.894330');

-- --------------------------------------------------------

--
-- Table structure for table `cms_payments`
--

CREATE TABLE `cms_payments` (
  `pay_id` varchar(200) NOT NULL,
  `pay_code` varchar(200) NOT NULL,
  `order_code` varchar(200) NOT NULL,
  `customer_id` varchar(200) NOT NULL,
  `pay_amt` varchar(200) NOT NULL,
  `pay_method` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cms_products`
--

CREATE TABLE `cms_products` (
  `prod_id` varchar(200) NOT NULL,
  `prod_code` varchar(200) NOT NULL,
  `prod_name` varchar(200) NOT NULL,
  `prod_img` varchar(200) NOT NULL,
  `prod_desc` longtext NOT NULL,
  `prod_price` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cms_products`
--

INSERT INTO `cms_products` (`prod_id`, `prod_code`, `prod_name`, `prod_img`, `prod_desc`, `prod_price`, `created_at`) VALUES
('876012f48f', 'ZBYP-4501', 'mediumstone', 'crushedstonesmall.webp', 'hjkghfxb ', '500', '2023-05-07 01:57:55.665708');

-- --------------------------------------------------------

--
-- Table structure for table `cms_suppliers`
--

CREATE TABLE `cms_suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(200) NOT NULL,
  `supplier_address` varchar(200) NOT NULL,
  `supplier_phoneno` bigint(50) NOT NULL,
  `supplier_email` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cms_suppliers`
--

INSERT INTO `cms_suppliers` (`supplier_id`, `supplier_name`, `supplier_address`, `supplier_phoneno`, `supplier_email`, `created_at`) VALUES
(1, 'Shyam', 'ktm', 9824230818, 'shyam@gmail.com', '2023-09-06 02:30:13.507396');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cms_admin`
--
ALTER TABLE `cms_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `cms_completes`
--
ALTER TABLE `cms_completes`
  ADD PRIMARY KEY (`complete_id`),
  ADD KEY `order` (`order_code`);

--
-- Indexes for table `cms_customers`
--
ALTER TABLE `cms_customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `cms_orders`
--
ALTER TABLE `cms_orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `CustomerOrder` (`customer_id`),
  ADD KEY `ProductOrder` (`prod_id`);

--
-- Indexes for table `cms_pass_resets`
--
ALTER TABLE `cms_pass_resets`
  ADD PRIMARY KEY (`reset_id`);

--
-- Indexes for table `cms_payments`
--
ALTER TABLE `cms_payments`
  ADD PRIMARY KEY (`pay_id`),
  ADD KEY `order` (`order_code`);

--
-- Indexes for table `cms_products`
--
ALTER TABLE `cms_products`
  ADD PRIMARY KEY (`prod_id`);

--
-- Indexes for table `cms_suppliers`
--
ALTER TABLE `cms_suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cms_pass_resets`
--
ALTER TABLE `cms_pass_resets`
  MODIFY `reset_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cms_suppliers`
--
ALTER TABLE `cms_suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
