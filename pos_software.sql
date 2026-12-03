-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2026 at 05:30 PM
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
-- Database: `pos_software`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Opened Register', 'Opened register with balance: $10000', '2026-08-31 12:06:07', '2026-08-31 12:06:07'),
(2, 1, 'Logout', 'User logged out', '2026-08-31 12:50:34', '2026-08-31 12:50:34'),
(3, 3, 'Login', 'User logged in successfully', '2026-08-31 12:52:19', '2026-08-31 12:52:19'),
(4, 3, 'Logout', 'User logged out', '2026-08-31 13:00:15', '2026-08-31 13:00:15'),
(5, 1, 'Login', 'User logged in successfully', '2026-08-31 13:03:34', '2026-08-31 13:03:34'),
(6, 1, 'Login', 'User logged in successfully', '2026-09-05 04:19:00', '2026-09-05 04:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`, `address`, `phone`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Dhaka Main Branch', 'Gulshan 1, Dhaka', '01711111111', 'dhaka@pos.com', 1, '2026-08-31 12:48:17', '2026-08-31 12:48:17'),
(2, 'Chattogram Branch', 'GEC Circle, Chattogram', '01822222222', 'ctg@pos.com', 1, '2026-08-31 12:48:17', '2026-08-31 12:48:17'),
(3, 'Sylhet Branch', 'Zindabazar, Sylhet', '01933333333', 'sylhet@pos.com', 1, '2026-08-31 12:48:17', '2026-08-31 12:48:17');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'Apple Inc. Electronics', '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(2, 'Samsung', 'Samsung Electronics', '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(3, 'Nike', 'Nike Sports and Apparel', '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(4, 'Coca-Cola', 'Beverages', '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(5, 'Sony', 'Sony Corporation', '2026-08-30 11:09:13', '2026-08-30 11:09:13');

-- --------------------------------------------------------

--
-- Table structure for table `cash_registers`
--

CREATE TABLE `cash_registers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `opened_at` datetime NOT NULL,
  `closed_at` datetime DEFAULT NULL,
  `opening_balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `closing_balance` decimal(10,2) DEFAULT NULL,
  `actual_closing_balance` decimal(10,2) DEFAULT NULL,
  `short_excess` decimal(10,2) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cash_registers`
--

INSERT INTO `cash_registers` (`id`, `branch_id`, `user_id`, `opened_at`, `closed_at`, `opening_balance`, `closing_balance`, `actual_closing_balance`, `short_excess`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, '2026-08-31 18:06:07', NULL, 10000.00, NULL, NULL, NULL, 'open', NULL, '2026-08-31 12:06:07', '2026-08-31 12:06:07');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 'Fruits & Vegetables', '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(2, 'Dairy & Eggs', '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(3, 'Bakery', '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(4, 'Meat & Seafood', '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(5, 'Beverages', '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(6, 'Snacks', '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(7, 'Pantry Staples', '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(8, 'General Electronics', '2026-08-30 11:09:13', '2026-08-30 11:09:13');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` enum('percentage','fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `usage_limit` int(11) NOT NULL DEFAULT 100,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `discount_value`, `usage_limit`, `used_count`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'SAVE20', 'percentage', 20.00, 100, 0, '2026-08-30', '2026-09-30', 1, '2026-08-31 11:53:57', '2026-08-31 11:53:57'),
(2, 'MINUS50', 'fixed', 50.00, 50, 0, '2026-08-30', '2026-09-30', 1, '2026-08-31 11:53:57', '2026-08-31 11:53:57');

-- --------------------------------------------------------

--
-- Table structure for table `customer_groups`
--

CREATE TABLE `customer_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_groups`
--

INSERT INTO `customer_groups` (`id`, `name`, `discount_percent`, `created_at`, `updated_at`) VALUES
(1, 'Regular', 5.00, '2026-08-31 10:41:59', '2026-08-31 10:53:44'),
(2, 'VIP', 10.00, '2026-08-31 10:41:59', '2026-08-31 10:41:59'),
(3, 'Wholesale', 15.00, '2026-08-31 10:41:59', '2026-08-31 10:41:59'),
(4, 'Corporate', 20.00, '2026-08-31 10:41:59', '2026-08-31 10:41:59');

-- --------------------------------------------------------

--
-- Table structure for table `customer_payments`
--

CREATE TABLE `customer_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_payments`
--

INSERT INTO `customer_payments` (`id`, `member_id`, `sale_id`, `amount`, `payment_method`, `payment_date`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 33, 7, 1000.00, 'Bank Transfer', '2026-08-31', 'Upfront payment for sale #7', 1, '2026-08-31 10:41:59', '2026-08-31 10:41:59');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `branch_id`, `description`, `amount`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Office Rent', 500.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(2, NULL, 'Electricity Bill', 150.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(3, NULL, 'Internet Bill', 50.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(4, NULL, 'Staff Snacks', 30.50, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(5, NULL, 'Stationery', 20.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(6, NULL, 'Marketing', 200.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(7, NULL, 'Software Subscription', 100.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(8, NULL, 'Cleaning Service', 80.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(9, NULL, 'Transportation', 45.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55'),
(10, NULL, 'Maintenance', 120.00, '2026-08-28 07:20:55', '2026-08-28 07:20:55');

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
-- Table structure for table `loyalty_point_transactions`
--

CREATE TABLE `loyalty_point_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `points` int(11) NOT NULL,
  `type` enum('earn','redeem','expire') NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loyalty_point_transactions`
--

INSERT INTO `loyalty_point_transactions` (`id`, `member_id`, `points`, `type`, `reference_type`, `reference_id`, `expiry_date`, `created_at`, `updated_at`) VALUES
(1, 1, 531, 'earn', 'App\\Models\\Sale', 20, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(2, 1, 14, 'redeem', 'App\\Models\\Sale', 18, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(3, 2, 138, 'earn', 'App\\Models\\Sale', 5, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(4, 2, 46, 'redeem', 'App\\Models\\Sale', 15, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(5, 3, 936, 'earn', 'App\\Models\\Sale', 14, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(6, 3, 41, 'redeem', 'App\\Models\\Sale', 13, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(7, 4, 935, 'earn', 'App\\Models\\Sale', 5, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(8, 4, 39, 'redeem', 'App\\Models\\Sale', 5, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(9, 5, 551, 'earn', 'App\\Models\\Sale', 17, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(10, 5, 19, 'redeem', 'App\\Models\\Sale', 14, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(11, 6, 862, 'earn', 'App\\Models\\Sale', 2, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(12, 6, 12, 'redeem', 'App\\Models\\Sale', 8, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(13, 7, 628, 'earn', 'App\\Models\\Sale', 13, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(14, 7, 45, 'redeem', 'App\\Models\\Sale', 14, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(15, 8, 741, 'earn', 'App\\Models\\Sale', 4, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(16, 9, 213, 'earn', 'App\\Models\\Sale', 6, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(17, 9, 14, 'redeem', 'App\\Models\\Sale', 4, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(18, 10, 206, 'earn', 'App\\Models\\Sale', 17, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(19, 11, 505, 'earn', 'App\\Models\\Sale', 14, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(20, 12, 710, 'earn', 'App\\Models\\Sale', 14, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(21, 12, 37, 'redeem', 'App\\Models\\Sale', 11, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(22, 13, 462, 'earn', 'App\\Models\\Sale', 4, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(23, 13, 17, 'redeem', 'App\\Models\\Sale', 11, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(24, 14, 298, 'earn', 'App\\Models\\Sale', 3, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(25, 15, 652, 'earn', 'App\\Models\\Sale', 6, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(26, 15, 37, 'redeem', 'App\\Models\\Sale', 3, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(27, 16, 428, 'earn', 'App\\Models\\Sale', 15, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(28, 17, 525, 'earn', 'App\\Models\\Sale', 20, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(29, 17, 29, 'redeem', 'App\\Models\\Sale', 13, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(30, 18, 263, 'earn', 'App\\Models\\Sale', 19, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(31, 19, 514, 'earn', 'App\\Models\\Sale', 12, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(32, 20, 737, 'earn', 'App\\Models\\Sale', 2, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(33, 20, 41, 'redeem', 'App\\Models\\Sale', 12, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(34, 21, 959, 'earn', 'App\\Models\\Sale', 5, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(35, 21, 28, 'redeem', 'App\\Models\\Sale', 17, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(36, 22, 764, 'earn', 'App\\Models\\Sale', 12, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(37, 23, 292, 'earn', 'App\\Models\\Sale', 9, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(38, 23, 35, 'redeem', 'App\\Models\\Sale', 5, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(39, 24, 328, 'earn', 'App\\Models\\Sale', 1, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(40, 25, 772, 'earn', 'App\\Models\\Sale', 3, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(41, 25, 33, 'redeem', 'App\\Models\\Sale', 19, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(42, 26, 467, 'earn', 'App\\Models\\Sale', 3, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(43, 27, 551, 'earn', 'App\\Models\\Sale', 20, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(44, 27, 50, 'redeem', 'App\\Models\\Sale', 7, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(45, 28, 403, 'earn', 'App\\Models\\Sale', 6, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(46, 29, 272, 'earn', 'App\\Models\\Sale', 7, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(47, 29, 13, 'redeem', 'App\\Models\\Sale', 4, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(48, 30, 159, 'earn', 'App\\Models\\Sale', 17, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(49, 31, 707, 'earn', 'App\\Models\\Sale', 20, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(50, 32, 797, 'earn', 'App\\Models\\Sale', 3, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(51, 32, 10, 'redeem', 'App\\Models\\Sale', 17, NULL, '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(52, 33, 184, 'earn', 'App\\Models\\Sale', 13, '2027-08-31', '2026-08-31 11:37:23', '2026-08-31 11:37:23'),
(53, 33, 36, 'redeem', 'App\\Models\\Sale', 6, NULL, '2026-08-31 11:37:24', '2026-08-31 11:37:24'),
(54, 21, 9, 'earn', 'Manual Adjustment', NULL, '2027-08-31', '2026-08-31 11:42:47', '2026-08-31 11:42:47');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `code_member` varchar(255) NOT NULL,
  `name_member` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `telefone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `wallet_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `customer_group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `credit_limit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `due_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `loyalty_points` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `branch_id`, `code_member`, `name_member`, `address`, `telefone`, `created_at`, `updated_at`, `wallet_balance`, `customer_group_id`, `email`, `credit_limit`, `due_balance`, `loyalty_points`) VALUES
(1, NULL, 'MEM10818', 'Demo Member 1', '123 Demo Street, Suite 1', '01700000001', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 517),
(2, NULL, 'MEM20841', 'Demo Member 2', '123 Demo Street, Suite 2', '01700000002', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 92),
(3, NULL, 'MEM71191', 'Demo Member 3', '123 Demo Street, Suite 3', '01700000003', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 895),
(4, NULL, 'MEM78479', 'Demo Member 4', '123 Demo Street, Suite 4', '01700000004', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 896),
(5, NULL, 'MEM64113', 'Demo Member 5', '123 Demo Street, Suite 5', '01700000005', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 532),
(6, NULL, 'MEM54514', 'Demo Member 6', '123 Demo Street, Suite 6', '01700000006', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 850),
(7, NULL, 'MEM23022', 'Demo Member 7', '123 Demo Street, Suite 7', '01700000007', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 583),
(8, NULL, 'MEM71826', 'Demo Member 8', '123 Demo Street, Suite 8', '01700000008', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 741),
(9, NULL, 'MEM31225', 'Demo Member 9', '123 Demo Street, Suite 9', '01700000009', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 199),
(10, NULL, 'MEM75458', 'Demo Member 10', '123 Demo Street, Suite 10', '01700000010', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 206),
(11, NULL, 'MEM16561', 'Demo Member 11', '123 Demo Street, Suite 11', '01700000011', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 505),
(12, NULL, 'MEM78892', 'Demo Member 12', '123 Demo Street, Suite 12', '01700000012', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 673),
(13, NULL, 'MEM92056', 'Demo Member 13', '123 Demo Street, Suite 13', '01700000013', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 445),
(14, NULL, 'MEM55674', 'Demo Member 14', '123 Demo Street, Suite 14', '01700000014', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 298),
(15, NULL, 'MEM76453', 'Demo Member 15', '123 Demo Street, Suite 15', '01700000015', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 615),
(16, NULL, 'MEM71963', 'Demo Member 16', '123 Demo Street, Suite 16', '01700000016', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 428),
(17, NULL, 'MEM76702', 'Demo Member 17', '123 Demo Street, Suite 17', '01700000017', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 496),
(18, NULL, 'MEM80150', 'Demo Member 18', '123 Demo Street, Suite 18', '01700000018', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 263),
(19, NULL, 'MEM11481', 'Demo Member 19', '123 Demo Street, Suite 19', '01700000019', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 514),
(20, NULL, 'MEM22413', 'Demo Member 20', '123 Demo Street, Suite 20', '01700000020', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 696),
(21, NULL, 'MEM70841', 'Demo Member 21', '123 Demo Street, Suite 21', '01700000021', '2026-08-28 00:05:57', '2026-08-31 11:42:47', 0.00, NULL, NULL, 0.00, 0.00, 940),
(22, NULL, 'MEM43758', 'Demo Member 22', '123 Demo Street, Suite 22', '01700000022', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 764),
(23, NULL, 'MEM83310', 'Demo Member 23', '123 Demo Street, Suite 23', '01700000023', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 257),
(24, NULL, 'MEM54810', 'Demo Member 24', '123 Demo Street, Suite 24', '01700000024', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 328),
(25, NULL, 'MEM34630', 'Demo Member 25', '123 Demo Street, Suite 25', '01700000025', '2026-08-28 00:05:57', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 739),
(26, NULL, 'M2637', 'Demo Customer 1', '123 Demo St, City 1', '1234567891', '2026-08-31 09:17:02', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 467),
(27, NULL, 'M3060', 'Demo Customer 2', '123 Demo St, City 2', '1234567892', '2026-08-31 09:17:02', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 501),
(28, NULL, 'M7066', 'Demo Customer 3', '123 Demo St, City 3', '1234567893', '2026-08-31 09:17:02', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 403),
(29, NULL, 'M6641', 'Demo Customer 1', '123 Demo St, City 1', '1234567891', '2026-08-31 09:17:32', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 259),
(30, NULL, 'M5400', 'Demo Customer 2', '123 Demo St, City 2', '1234567892', '2026-08-31 09:17:32', '2026-08-31 11:37:23', 266.00, NULL, NULL, 0.00, 0.00, 159),
(31, NULL, 'M1446', 'Demo Customer 3', '123 Demo St, City 3', '1234567893', '2026-08-31 09:17:32', '2026-08-31 11:37:23', 0.00, NULL, NULL, 0.00, 0.00, 707),
(32, NULL, 'CUST-001', 'John Doe', NULL, '01517870166', '2026-08-31 10:41:59', '2026-08-31 11:37:23', 0.00, 3, 'john@example.com', 5000.00, 0.00, 787),
(33, NULL, 'CUST-002', 'Acme Wholesale', NULL, '01517870166', '2026-08-31 10:41:59', '2026-08-31 11:37:23', 0.00, 1, 'contact@acmewholesale.com', 20000.00, 4250.00, 148);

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_08_28_060258_create_members_table', 2),
(6, '2026_08_28_063700_create_products_table', 3),
(7, '2026_08_28_064246_create_categories_table', 4),
(8, '2026_08_28_121833_create_suppliers_table', 5),
(9, '2026_08_28_124955_create_purchases_table', 6),
(10, '2026_08_28_125013_create_purchase_details_table', 6),
(11, '2026_08_28_131720_create_expenses_table', 7),
(12, '2026_08_29_035147_create_sales_table', 8),
(14, '2026_08_29_043350_create_sale_details_table', 9),
(15, '2026_08_29_051738_create_permission_tables', 10),
(16, '2026_08_29_172341_add_wallets_to_users_table', 11),
(17, '2026_08_30_155510_create_transactions_table', 12),
(18, '2026_08_30_160501_create_smtp_settings_table', 13),
(19, '2026_08_30_162804_create_settings_table', 14),
(20, '2026_08_30_165256_add_pos_fields_to_sales_table', 15),
(21, '2026_08_30_170106_create_brands_table', 16),
(22, '2026_08_30_170106_create_units_table', 16),
(23, '2026_08_30_170107_create_product_variations_table', 16),
(24, '2026_08_30_170108_add_advanced_fields_to_products_table', 16),
(25, '2026_08_31_150103_add_return_columns_to_sales_and_details_table', 17),
(26, '2026_08_31_150103_create_sales_return_details_table', 17),
(27, '2026_08_31_150103_create_sales_returns_table', 17),
(28, '2026_08_31_150105_add_wallet_balance_to_members_table', 17),
(29, '2026_08_31_152114_create_stock_movements_table', 18),
(30, '2026_08_31_152117_add_inventory_fields_to_products_table', 18),
(31, '2026_08_31_160010_add_supplier_due_balance_to_suppliers_table', 19),
(32, '2026_08_31_160013_add_purchase_order_fields_to_purchases_table', 19),
(33, '2026_08_31_160016_create_supplier_payments_table', 19),
(34, '2026_08_31_160020_create_purchase_returns_table', 19),
(35, '2026_08_31_160023_create_purchase_return_details_table', 19),
(36, '2026_08_31_164011_create_customer_groups_table', 20),
(37, '2026_08_31_164012_add_crm_fields_to_members_table', 20),
(38, '2026_08_31_164013_add_due_amount_to_sales_table', 20),
(39, '2026_08_31_164013_create_customer_payments_table', 20),
(40, '2026_08_31_172340_create_loyalty_point_transactions_table', 21),
(41, '2026_08_31_172641_add_loyalty_columns_to_members_and_settings', 21),
(42, '2026_08_31_174445_create_promotions_table', 22),
(43, '2026_08_31_174446_create_coupons_table', 22),
(44, '2026_08_31_175955_create_cash_registers_table', 23),
(45, '2026_08_31_175956_create_activity_logs_table', 23),
(46, '2026_08_31_175957_add_cash_register_id_to_sales', 23),
(47, '2026_08_31_181205_create_branches_table', 24),
(48, '2026_08_31_181206_add_branch_id_to_all_tables', 24),
(49, '2026_09_01_021216_add_modules_to_settings_table', 25),
(50, '2026_09_01_023555_create_product_batches_table', 26),
(51, '2026_09_01_023558_add_batch_fields_to_tables', 26),
(52, '2026_09_05_092516_add_module_specific_settings_to_settings_table', 27);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 5),
(3, 'App\\Models\\User', 4),
(3, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 1);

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'manage_users', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(2, 'manage_roles', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(3, 'manage_products', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(4, 'manage_sales', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(5, 'manage_purchases', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(6, 'manage_expenses', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(7, 'view_dashboard', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_code` varchar(255) DEFAULT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `name_product` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `purchase_price` varchar(255) NOT NULL DEFAULT '0',
  `selling_price` varchar(255) NOT NULL DEFAULT '0',
  `discount` varchar(255) NOT NULL DEFAULT '0',
  `stock` varchar(255) NOT NULL DEFAULT '0',
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `branch_id`, `category_id`, `unit_id`, `brand_id`, `product_code`, `sku`, `name_product`, `brand`, `purchase_price`, `selling_price`, `discount`, `stock`, `min_stock`, `image`, `created_at`, `updated_at`) VALUES
(1, NULL, '1', NULL, NULL, 'GROC-0001', NULL, 'Walter Barnes', 'Local Brand D', '143', '185', '1', '102', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 22:47:54'),
(2, NULL, '1', NULL, NULL, 'GROC-0002', NULL, 'Zachery Bates', 'Local Brand A', '289', '366', '7', '82', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 22:47:54'),
(3, NULL, '1', NULL, NULL, 'GROC-0003', NULL, 'Organic Carrots (500g)', 'Local Brand B', '276', '347', '6', '103', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(4, NULL, '1', NULL, NULL, 'GROC-0004', NULL, 'Red Onions (1 kg)', 'Local Brand A', '270', '359', '7', '23', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(5, NULL, '1', NULL, NULL, 'GROC-0005', NULL, 'Fresh Spinach (1 Bunch)', 'Local Brand K', '161', '246', '6', '20', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(6, NULL, '2', NULL, NULL, 'GROC-0006', NULL, 'Whole Milk (1 L)', 'Local Brand F', '185', '239', '8', '43', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(7, NULL, '2', NULL, NULL, 'GROC-0007', NULL, 'Farm Fresh Eggs (12 pcs)', 'Local Brand D', '275', '325', '3', '101', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(8, NULL, '2', NULL, NULL, 'GROC-0008', NULL, 'Cheddar Cheese (200g)', 'Local Brand C', '74', '120', '2', '76', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(9, NULL, '2', NULL, NULL, 'GROC-0009', NULL, 'Salted Butter (250g)', 'Local Brand F', '120', '144', '1', '120', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(10, NULL, '2', NULL, NULL, 'GROC-0010', NULL, 'Plain Yogurt (500g)', 'Local Brand H', '221', '286', '0', '99', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(11, NULL, '3', NULL, NULL, 'GROC-0011', NULL, 'Whole Wheat Bread', 'Local Brand B', '197', '267', '9', '73', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(12, NULL, '3', NULL, NULL, 'GROC-0012', NULL, 'White Sandwich Bread', 'Local Brand H', '255', '280', '7', '60', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(13, NULL, '3', NULL, NULL, 'GROC-0013', NULL, 'Chocolate Chip Cookies (Pack)', 'Local Brand C', '139', '205', '8', '88', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(14, NULL, '3', NULL, NULL, 'GROC-0014', NULL, 'Croissants (4 pcs)', 'Local Brand B', '95', '164', '1', '38', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(15, NULL, '4', NULL, NULL, 'GROC-0015', NULL, 'Chicken Breast (1 kg)', 'Local Brand F', '160', '257', '5', '27', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(16, NULL, '4', NULL, NULL, 'GROC-0016', NULL, 'Beef Minced (500g)', 'Local Brand A', '179', '255', '8', '33', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(17, NULL, '4', NULL, NULL, 'GROC-0017', NULL, 'Fresh Salmon Fillet (300g)', 'Local Brand D', '283', '306', '5', '31', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(18, NULL, '4', NULL, NULL, 'GROC-0018', NULL, 'Mutton Bone-in (1 kg)', 'Local Brand B', '54', '84', '4', '90', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(19, NULL, '5', NULL, NULL, 'GROC-0019', NULL, 'Orange Juice (1 L)', 'Local Brand I', '253', '326', '8', '142', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(20, NULL, '5', NULL, NULL, 'GROC-0020', NULL, 'Coca Cola (1.5 L)', 'Local Brand G', '151', '179', '8', '102', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(21, NULL, '5', NULL, NULL, 'GROC-0021', NULL, 'Green Tea Bags (50 pcs)', 'Local Brand D', '77', '150', '6', '111', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(22, NULL, '5', NULL, NULL, 'GROC-0022', NULL, 'Mineral Water (6x 1.5 L)', 'Local Brand I', '211', '287', '8', '81', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(23, NULL, '5', NULL, NULL, 'GROC-0023', NULL, 'Instant Coffee (100g)', 'Local Brand C', '273', '311', '4', '47', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(24, NULL, '6', NULL, NULL, 'GROC-0024', NULL, 'Potato Chips (Classic)', 'Local Brand G', '228', '277', '0', '86', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(25, NULL, '6', NULL, NULL, 'GROC-0025', NULL, 'Salted Peanuts (200g)', 'Local Brand E', '224', '279', '1', '54', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(26, NULL, '6', NULL, NULL, 'GROC-0026', NULL, 'Dark Chocolate Bar', 'Local Brand H', '285', '315', '2', '23', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(27, NULL, '6', NULL, NULL, 'GROC-0027', NULL, 'Mixed Nuts (150g)', 'Local Brand J', '259', '292', '6', '104', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(28, NULL, '7', NULL, NULL, 'GROC-0028', NULL, 'Basmati Rice (5 kg)', 'Local Brand K', '149', '207', '7', '30', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(29, NULL, '7', NULL, NULL, 'GROC-0029', NULL, 'Sunflower Oil (2 L)', 'Local Brand H', '65', '100', '5', '46', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(30, NULL, '7', NULL, NULL, 'GROC-0030', NULL, 'All Purpose Flour (1 kg)', 'Local Brand A', '267', '323', '4', '24', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(31, NULL, '7', NULL, NULL, 'GROC-0031', NULL, 'Refined Sugar (1 kg)', 'Local Brand K', '92', '150', '7', '107', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(32, NULL, '7', NULL, NULL, 'GROC-0032', NULL, 'Pink Himalayan Salt (500g)', 'Local Brand J', '132', '217', '1', '110', 0, NULL, '2026-08-28 06:14:21', '2026-08-28 06:14:21'),
(33, NULL, '8', 1, 1, 'APL-12345', '8809123456789', 'Apple iPhone 15 Pro Max', NULL, '1050', '1199', '5', '25', 0, NULL, '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(34, NULL, '8', 1, 5, 'SNY-99887', '8809123459999', 'Sony PlayStation 5', NULL, '450', '499', '0', '10', 0, NULL, '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(35, NULL, '8', 1, 2, 'SAM-44556', '8809123454444', 'Samsung Galaxy S24 Ultra', NULL, '1100', '1299', '10', '30', 0, NULL, '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(36, NULL, NULL, NULL, NULL, 'P7737', NULL, 'Demo Product 1', NULL, '33', '96', '0', '58', 0, NULL, '2026-08-31 09:17:32', '2026-08-31 09:17:32'),
(37, NULL, NULL, NULL, NULL, 'P4910', NULL, 'Demo Product 2', NULL, '21', '131', '0', '99', 0, NULL, '2026-08-31 09:17:32', '2026-08-31 09:17:32'),
(38, NULL, NULL, NULL, NULL, 'P3865', NULL, 'Demo Product 3', NULL, '25', '133', '0', '70', 0, NULL, '2026-08-31 09:17:32', '2026-08-31 09:17:32'),
(39, NULL, NULL, NULL, NULL, 'P7765', NULL, 'Demo Product 4', NULL, '10', '96', '0', '65', 0, NULL, '2026-08-31 09:17:32', '2026-08-31 09:17:32'),
(40, NULL, NULL, NULL, NULL, 'P5652', NULL, 'Demo Product 5', NULL, '27', '120', '0', '59', 0, NULL, '2026-08-31 09:17:32', '2026-08-31 09:17:32'),
(41, NULL, NULL, NULL, NULL, 'INV-001', NULL, 'Inventory Demo Product 1', NULL, '87', '165', '0', '67', 16, NULL, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(42, NULL, NULL, NULL, NULL, 'INV-002', NULL, 'Inventory Demo Product 2', NULL, '77', '172', '0', '109', 16, NULL, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(43, NULL, NULL, NULL, NULL, 'INV-003', NULL, 'Inventory Demo Product 3', NULL, '81', '141', '0', '80', 20, NULL, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(44, NULL, NULL, NULL, NULL, 'INV-OOS', NULL, 'Inventory Demo Out of Stock', NULL, '50', '100', '0', '0', 5, NULL, '2026-08-31 09:49:12', '2026-08-31 09:49:12');

-- --------------------------------------------------------

--
-- Table structure for table `product_batches`
--

CREATE TABLE `product_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `batch_number` varchar(255) DEFAULT NULL,
  `mfg_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variations`
--

CREATE TABLE `product_variations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variation_name` varchar(255) NOT NULL,
  `variation_value` varchar(255) DEFAULT NULL,
  `additional_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('percentage','fixed','buy_x_get_y') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `buy_x` int(11) DEFAULT NULL,
  `get_y` int(11) DEFAULT NULL,
  `target_type` enum('all_products','product','category') NOT NULL,
  `target_id` int(11) DEFAULT NULL,
  `customer_group_id` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `name`, `type`, `discount_value`, `buy_x`, `get_y`, `target_type`, `target_id`, `customer_group_id`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Buy 2 Get 1 Free on All Products', 'buy_x_get_y', 0.00, 2, 1, 'all_products', NULL, NULL, '2026-08-30', '2026-09-30', 1, '2026-08-31 11:53:57', '2026-08-31 11:53:57'),
(2, '10% Off Summer Mega Sale', 'percentage', 10.00, NULL, NULL, 'all_products', NULL, NULL, '2026-08-29', '2026-09-15', 1, '2026-08-31 11:53:57', '2026-08-31 11:53:57'),
(3, '$5 Discount for VIPs', 'fixed', 5.00, NULL, NULL, 'all_products', NULL, 1, '2026-08-30', '2026-10-30', 1, '2026-08-31 11:53:57', '2026-08-31 11:53:57');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'purchase',
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `total_item` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `net_discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `branch_id`, `type`, `status`, `supplier_id`, `total_item`, `price`, `discount`, `net_discount`, `total_price`, `paid_amount`, `due_amount`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Purchase', 'Completed', 6, 10, 1000.00, 0.00, 0.00, 1000.00, 1000.00, 0.00, '2026-08-31 10:33:26', '2026-08-31 10:33:26'),
(2, NULL, 'Purchase', 'Pending', 7, 5, 500.00, 50.00, 50.00, 450.00, 200.00, 250.00, '2026-08-31 10:33:26', '2026-08-31 10:33:26'),
(3, NULL, 'purchase', 'completed', 8, 10, 1000.00, 0.00, 0.00, 1000.00, 500.00, 500.00, '2026-08-31 10:35:42', '2026-08-31 10:35:42'),
(4, NULL, 'purchase', 'completed', 8, 20, 2000.00, 0.00, 0.00, 2000.00, 0.00, 2000.00, '2026-08-31 10:35:42', '2026-09-05 04:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_details`
--

CREATE TABLE `purchase_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount` int(11) NOT NULL DEFAULT 0,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `batch_number` varchar(255) DEFAULT NULL,
  `mfg_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_details`
--

INSERT INTO `purchase_details` (`id`, `purchase_id`, `product_id`, `purchase_price`, `amount`, `subtotal`, `created_at`, `updated_at`, `batch_number`, `mfg_date`, `expiry_date`) VALUES
(1, 1, 1, 100.00, 10, 1000.00, '2026-08-31 10:33:26', '2026-08-31 10:33:26', NULL, NULL, NULL),
(2, 2, 1, 100.00, 5, 500.00, '2026-08-31 10:33:26', '2026-08-31 10:33:26', NULL, NULL, NULL),
(3, 3, 1, 100.00, 10, 1000.00, '2026-08-31 10:35:42', '2026-08-31 10:35:42', NULL, NULL, NULL),
(4, 4, 1, 100.00, 20, 2000.00, '2026-08-31 10:35:42', '2026-08-31 10:35:42', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_returns`
--

CREATE TABLE `purchase_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `return_date` date NOT NULL,
  `total_return_amount` decimal(15,2) NOT NULL,
  `refund_type` varchar(255) NOT NULL DEFAULT 'due_adjustment',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_return_details`
--

CREATE TABLE `purchase_return_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_return_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `return_quantity` int(11) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(2, 'Manager', 'web', '2026-08-28 23:18:52', '2026-08-28 23:18:52'),
(3, 'Cashier', 'web', '2026-08-28 23:18:53', '2026-08-28 23:18:53'),
(4, 'Admin', 'web', '2026-08-31 13:02:54', '2026-08-31 13:02:54');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(3, 2),
(4, 2),
(4, 3),
(5, 2),
(6, 2),
(7, 2),
(7, 3);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `total_item` int(11) NOT NULL DEFAULT 0,
  `total_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(255) DEFAULT NULL,
  `tendered_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `change_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `accepted` varchar(255) NOT NULL DEFAULT 'No',
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cash_register_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `return_status` varchar(255) DEFAULT 'none'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `branch_id`, `member_id`, `total_item`, `total_price`, `due_amount`, `discount`, `tax_amount`, `payment_method`, `tendered_amount`, `change_amount`, `accepted`, `user_id`, `cash_register_id`, `status`, `created_at`, `updated_at`, `return_status`) VALUES
(1, 2, 1, 66, 308.00, 0.00, 55.00, 0.00, NULL, 0.00, 0.00, 'Yes', 1, NULL, 'completed', '2026-08-28 22:27:09', '2026-08-28 22:27:09', 'none'),
(2, 2, 1, 32, 78.00, 0.00, 27.00, 0.00, NULL, 0.00, 0.00, 'Yes', 1, NULL, 'completed', '2026-08-28 22:27:09', '2026-08-28 22:27:09', 'none'),
(3, 2, 1, 3, 40.00, 0.00, 30.00, 0.00, NULL, 0.00, 0.00, 'No', 1, NULL, 'completed', '2026-08-28 22:27:09', '2026-08-28 22:27:09', 'none'),
(4, 2, 29, 3, 323.00, 0.00, 0.00, 0.00, 'cash', 500.00, 0.00, '1', 1, NULL, 'completed', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 'partial'),
(5, 2, 30, 2, 266.00, 0.00, 0.00, 0.00, 'cash', 500.00, 0.00, '1', 1, NULL, 'completed', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 'full'),
(6, NULL, 31, 5, 528.00, 0.00, 0.00, 0.00, 'cash', 1000.00, 0.00, '1', 1, NULL, 'completed', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 'none'),
(7, NULL, 33, 50, 5000.00, 3250.00, 750.00, 0.00, 'Credit', 1000.00, 0.00, '1', 1, NULL, 'Completed', '2026-08-31 10:41:59', '2026-08-31 10:41:59', 'None');

-- --------------------------------------------------------

--
-- Table structure for table `sales_returns`
--

CREATE TABLE `sales_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` int(11) NOT NULL,
  `return_date` date NOT NULL,
  `total_return_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `refund_method` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_returns`
--

INSERT INTO `sales_returns` (`id`, `sale_id`, `return_date`, `total_return_amount`, `refund_method`, `note`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 4, '2026-08-29', 96.00, 'cash', 'Customer changed mind (partial return)', 1, '2026-08-31 09:17:32', '2026-08-31 09:17:32'),
(2, 5, '2026-08-30', 266.00, 'credit', 'Defective item (full return)', 1, '2026-08-31 09:17:32', '2026-08-31 09:17:32');

-- --------------------------------------------------------

--
-- Table structure for table `sales_return_details`
--

CREATE TABLE `sales_return_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_return_id` int(11) NOT NULL,
  `sale_detail_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `return_quantity` int(11) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `return_subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_return_details`
--

INSERT INTO `sales_return_details` (`id`, `sales_return_id`, `sale_detail_id`, `product_id`, `return_quantity`, `unit_price`, `return_subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 36, 1, 96.00, 96.00, '2026-08-31 09:17:32', '2026-08-31 09:17:32'),
(2, 2, 5, 38, 2, 133.00, 266.00, '2026-08-31 09:17:32', '2026-08-31 09:17:32');

-- --------------------------------------------------------

--
-- Table structure for table `sale_details`
--

CREATE TABLE `sale_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_batch_id` int(11) DEFAULT NULL,
  `selling_price` varchar(255) NOT NULL DEFAULT '0',
  `amount` varchar(255) NOT NULL DEFAULT '0',
  `discount` varchar(255) NOT NULL DEFAULT '0',
  `subtotal` varchar(255) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `returned_quantity` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_details`
--

INSERT INTO `sale_details` (`id`, `sales_id`, `product_id`, `product_batch_id`, `selling_price`, `amount`, `discount`, `subtotal`, `created_at`, `updated_at`, `returned_quantity`) VALUES
(1, 1, 1, NULL, '90', '100', '5', '150', '2026-08-28 22:46:58', '2026-08-28 22:46:58', 0),
(2, 1, 2, NULL, '80', '60', '4', '100', '2026-08-28 22:46:58', '2026-08-28 22:46:58', 0),
(3, 4, 36, NULL, '96', '2', '0', '192', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 1),
(4, 4, 37, NULL, '131', '1', '0', '131', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 0),
(5, 5, 38, NULL, '133', '2', '0', '266', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 2),
(6, 6, 39, NULL, '96', '3', '0', '288', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 0),
(7, 6, 40, NULL, '120', '2', '0', '240', '2026-08-31 09:17:32', '2026-08-31 09:17:32', 0);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `website_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `point_value` decimal(10,4) NOT NULL DEFAULT 0.1000 COMMENT 'Value of 1 point in currency',
  `points_per_dollar` decimal(10,4) NOT NULL DEFAULT 0.1000 COMMENT 'Points earned per dollar spent',
  `point_expiry_days` int(11) NOT NULL DEFAULT 365,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `module_pharmacy` tinyint(1) NOT NULL DEFAULT 0,
  `module_restaurant` tinyint(1) NOT NULL DEFAULT 0,
  `module_retail` tinyint(1) NOT NULL DEFAULT 1,
  `module_grocery` tinyint(1) NOT NULL DEFAULT 0,
  `module_fashion` tinyint(1) NOT NULL DEFAULT 0,
  `module_electronics` tinyint(1) NOT NULL DEFAULT 0,
  `module_hardware` tinyint(1) NOT NULL DEFAULT 0,
  `module_wholesale` tinyint(1) NOT NULL DEFAULT 0,
  `module_distributor` tinyint(1) NOT NULL DEFAULT 0,
  `module_warehouse` tinyint(1) NOT NULL DEFAULT 0,
  `module_service` tinyint(1) NOT NULL DEFAULT 0,
  `module_repair` tinyint(1) NOT NULL DEFAULT 0,
  `restaurant_table_count` int(11) DEFAULT 10,
  `restaurant_kot_printer_ip` varchar(255) DEFAULT NULL,
  `pharmacy_expiry_alert_days` int(11) DEFAULT 30,
  `fashion_default_sizes` varchar(255) DEFAULT 'S,M,L,XL',
  `retail_default_tax_rate` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `website_name`, `logo`, `favicon`, `point_value`, `points_per_dollar`, `point_expiry_days`, `created_at`, `updated_at`, `module_pharmacy`, `module_restaurant`, `module_retail`, `module_grocery`, `module_fashion`, `module_electronics`, `module_hardware`, `module_wholesale`, `module_distributor`, `module_warehouse`, `module_service`, `module_repair`, `restaurant_table_count`, `restaurant_kot_printer_ip`, `pharmacy_expiry_alert_days`, `fashion_default_sizes`, `retail_default_tax_rate`) VALUES
(1, '', NULL, NULL, 0.1000, 0.1000, 365, '2026-08-31 11:35:30', '2026-09-05 04:04:07', 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 10, NULL, 30, 'S,M,L,XL', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `smtp_settings`
--

CREATE TABLE `smtp_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `app_name` varchar(255) DEFAULT NULL,
  `mail_mailer` varchar(255) DEFAULT NULL,
  `mail_host` varchar(255) DEFAULT NULL,
  `mail_port` varchar(255) DEFAULT NULL,
  `mail_username` varchar(255) DEFAULT NULL,
  `mail_password` varchar(255) DEFAULT NULL,
  `mail_encryption` varchar(255) DEFAULT NULL,
  `mail_from_address` varchar(255) DEFAULT NULL,
  `mail_from_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_batch_id` int(11) DEFAULT NULL,
  `movement_type` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `product_batch_id`, `movement_type`, `quantity`, `reference_type`, `reference_id`, `reason`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 41, NULL, 'opening', 56, 'Manual', NULL, 'Initial Setup', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(2, 41, NULL, 'in', 23, 'Purchase', 5627, 'Supplier Delivery', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(3, 41, NULL, 'out', -11, 'Sale', 2088, 'Customer Order', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(4, 41, NULL, 'adjustment', -1, 'Manual', NULL, 'Inventory Audit', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(5, 42, NULL, 'opening', 75, 'Manual', NULL, 'Initial Setup', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(6, 42, NULL, 'in', 50, 'Purchase', 4583, 'Supplier Delivery', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(7, 42, NULL, 'out', -15, 'Sale', 9918, 'Customer Order', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(8, 42, NULL, 'adjustment', -1, 'Manual', NULL, 'Inventory Audit', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(9, 43, NULL, 'opening', 55, 'Manual', NULL, 'Initial Setup', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(10, 43, NULL, 'in', 42, 'Purchase', 4683, 'Supplier Delivery', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(11, 43, NULL, 'out', -14, 'Sale', 6101, 'Customer Order', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12'),
(12, 43, NULL, 'adjustment', -3, 'Manual', NULL, 'Inventory Audit', 1, '2026-08-31 09:49:12', '2026-08-31 09:49:12');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_telephone` varchar(255) DEFAULT NULL,
  `supplier_address` text DEFAULT NULL,
  `due_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `branch_id`, `supplier_name`, `supplier_telephone`, `supplier_address`, `due_balance`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Mohan Pande', '987440000', '230,UK London', 0.00, '2026-08-28 06:20:27', '2026-08-28 06:20:27'),
(2, NULL, 'John Doe', '123456789', 'New York, USA', 0.00, '2026-08-28 06:20:27', '2026-08-28 06:20:27'),
(3, NULL, 'Jane Smith', '987654321', 'Sydney, Australia 1', 0.00, '2026-08-28 06:20:27', '2026-08-28 06:22:52'),
(4, NULL, 'Acme Corp', '123-456-7890', '123 Acme St, NY', 0.00, '2026-08-31 10:32:56', '2026-08-31 10:32:56'),
(5, NULL, 'Global Tech', '987-654-3210', '456 Global Ave, CA', 0.00, '2026-08-31 10:32:56', '2026-08-31 10:32:56'),
(6, NULL, 'Acme Corp', '123-456-7890', '123 Acme St, NY', 0.00, '2026-08-31 10:33:26', '2026-08-31 10:33:26'),
(7, NULL, 'Global Tech', '987-654-3210', '456 Global Ave, CA', 0.00, '2026-08-31 10:33:26', '2026-08-31 10:33:26'),
(8, NULL, 'Dues Tech', '111-222-3333', '789 Dues St', 2450.00, '2026-08-31 10:35:42', '2026-09-05 04:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_payments`
--

CREATE TABLE `supplier_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cash',
  `payment_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_payments`
--

INSERT INTO `supplier_payments` (`id`, `supplier_id`, `purchase_id`, `amount`, `payment_method`, `payment_date`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 8, 3, 500.00, 'Cash', '2026-08-29', 'Partial payment for purchase', 1, '2026-08-31 10:35:42', '2026-08-31 10:35:42'),
(2, 8, NULL, 50.00, 'bank_transfer', '2026-08-31', NULL, 1, '2026-08-31 10:36:39', '2026-08-31 10:36:39');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `payment_type` enum('Pending','Completed') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `amount`, `description`, `payment_type`, `created_at`, `updated_at`) VALUES
(1, 1, 100.00, 'good', 'Completed', '2026-08-30 09:59:50', '2026-08-30 09:59:50');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `short_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `name`, `short_name`, `created_at`, `updated_at`) VALUES
(1, 'Piece', 'pcs', '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(2, 'Kilogram', 'kg', '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(3, 'Box', 'box', '2026-08-30 11:09:13', '2026-08-30 11:09:13'),
(4, 'Liter', 'L', '2026-08-30 11:09:13', '2026-08-30 11:09:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `is_admin` tinyint(1) NOT NULL DEFAULT 1,
  `is_delete` tinyint(4) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `wallets` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `branch_id`, `name`, `email`, `email_verified_at`, `password`, `status`, `is_admin`, `is_delete`, `remember_token`, `created_at`, `updated_at`, `wallets`) VALUES
(1, NULL, 'Admin', 'admin@gmail.com', NULL, '$2y$12$J1p2aUCtuPnWHpCmSH.UtOqHV2v5fzmXvf3DmrjtayevnpPt7RBhm', 1, 1, 0, 'y7FmzqaojE4qBXvqGcXgCcelXWOXFb0e9lEuTvAm8fNC8HrcH7T8a6rVi9fU', '2026-08-27 23:46:27', '2026-08-31 13:02:54', -100),
(2, NULL, 'hasan', 'hasan@gmail.com', NULL, '$2y$12$JbEh1CQDWWGHmFs3zziGI.DlVReMmli0cgJA.BcsRmygVtZOd9v/m', 0, 1, 0, NULL, '2026-08-28 23:33:11', '2026-08-29 11:30:08', 100),
(3, 1, 'Dhaka Manager', 'dhaka.manager@pos.com', NULL, '$2y$12$ifAy2ADJ/HdjVzBkgjn7BeOaB/3YWgsHmGYBOl5b4UpgOjaziVwR.', 1, 1, 0, NULL, '2026-08-31 12:48:17', '2026-08-31 12:48:39', 0),
(4, 1, 'Dhaka Cashier', 'dhaka.cashier@pos.com', NULL, '$2y$12$jOCdSPcUky1vMPBsOdtBxOFMlbyVdLZy7p6JyCSSKklhR8jLTMgHO', 1, 1, 0, NULL, '2026-08-31 12:48:18', '2026-08-31 12:48:40', 0),
(5, 2, 'CTG Manager', 'ctg.manager@pos.com', NULL, '$2y$12$crfDi4AwYqyC1lQhFjFpouV30BjeswEmIm4maB6ZFyXfcj6DOnx7q', 1, 1, 0, NULL, '2026-08-31 12:48:18', '2026-08-31 12:48:40', 0),
(6, 2, 'CTG Cashier', 'ctg.cashier@pos.com', NULL, '$2y$12$7cPXZN7kYOncBYAEObNayOZ.OBAclznCAtTjGztuoz42351//UbRa', 1, 1, 0, NULL, '2026-08-31 12:48:19', '2026-08-31 12:48:41', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cash_registers`
--
ALTER TABLE `cash_registers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `customer_groups`
--
ALTER TABLE `customer_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_payments_member_id_foreign` (`member_id`),
  ADD KEY `customer_payments_sale_id_foreign` (`sale_id`),
  ADD KEY `customer_payments_created_by_foreign` (`created_by`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `loyalty_point_transactions`
--
ALTER TABLE `loyalty_point_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loyalty_point_transactions_member_id_foreign` (`member_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_code_member_unique` (`code_member`),
  ADD KEY `members_customer_group_id_foreign` (`customer_group_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_batches`
--
ALTER TABLE `product_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_returns`
--
ALTER TABLE `purchase_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_returns_purchase_id_foreign` (`purchase_id`),
  ADD KEY `purchase_returns_supplier_id_foreign` (`supplier_id`),
  ADD KEY `purchase_returns_created_by_foreign` (`created_by`);

--
-- Indexes for table `purchase_return_details`
--
ALTER TABLE `purchase_return_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_return_details_purchase_return_id_foreign` (`purchase_return_id`),
  ADD KEY `purchase_return_details_product_id_foreign` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_returns`
--
ALTER TABLE `sales_returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_return_details`
--
ALTER TABLE `sales_return_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_payments_supplier_id_foreign` (`supplier_id`),
  ADD KEY `supplier_payments_purchase_id_foreign` (`purchase_id`),
  ADD KEY `supplier_payments_created_by_foreign` (`created_by`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_user_id_foreign` (`user_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cash_registers`
--
ALTER TABLE `cash_registers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer_groups`
--
ALTER TABLE `customer_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customer_payments`
--
ALTER TABLE `customer_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loyalty_point_transactions`
--
ALTER TABLE `loyalty_point_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `product_batches`
--
ALTER TABLE `product_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_variations`
--
ALTER TABLE `product_variations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchase_details`
--
ALTER TABLE `purchase_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchase_returns`
--
ALTER TABLE `purchase_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchase_return_details`
--
ALTER TABLE `purchase_return_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sales_returns`
--
ALTER TABLE `sales_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sales_return_details`
--
ALTER TABLE `sales_return_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sale_details`
--
ALTER TABLE `sale_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD CONSTRAINT `customer_payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `customer_payments_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_payments_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `loyalty_point_transactions`
--
ALTER TABLE `loyalty_point_transactions`
  ADD CONSTRAINT `loyalty_point_transactions_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_customer_group_id_foreign` FOREIGN KEY (`customer_group_id`) REFERENCES `customer_groups` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_returns`
--
ALTER TABLE `purchase_returns`
  ADD CONSTRAINT `purchase_returns_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchase_returns_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_returns_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_return_details`
--
ALTER TABLE `purchase_return_details`
  ADD CONSTRAINT `purchase_return_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_return_details_purchase_return_id_foreign` FOREIGN KEY (`purchase_return_id`) REFERENCES `purchase_returns` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  ADD CONSTRAINT `supplier_payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `supplier_payments_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `supplier_payments_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
