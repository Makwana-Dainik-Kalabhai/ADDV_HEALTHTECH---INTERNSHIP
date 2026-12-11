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
-- Database: `CRM-Practice-Project`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `user_id`, `company_name`, `email`, `phone`, `website`, `address`, `created_at`, `updated_at`) VALUES
(11, 31, 'TechNova Solutions', 'contact@technova.com', '+91 9876543210', 'https://www.technova.com', 'Ahmedabad, Gujarat, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(12, 31, 'Infosys Limited', 'contact@infosys.com', '+91 9876543211', 'https://www.infosys.com', 'Bengaluru, Karnataka, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(13, 31, 'Tata Consultancy Services', 'contact@tcs.com', '+91 9876543212', 'https://www.tcs.com', 'Mumbai, Maharashtra, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(14, 22, 'Wipro Limited', 'contact@wipro.com', '+91 9876543213', 'https://www.wipro.com', 'Bengaluru, Karnataka, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(15, 30, 'Zoho Corporation', 'contact@zohocorp.com', '+91 9876543214', 'https://www.zoho.com', 'Chennai, Tamil Nadu, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(16, 25, 'Freshworks', 'contact@freshworks.com', '+91 9876543215', 'https://www.freshworks.com', 'Chennai, Tamil Nadu, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(17, 31, 'Razorpay', 'contact@razorpay.com', '+91 9876543216', 'https://razorpay.com', 'Bengaluru, Karnataka, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(18, 29, 'Paytm', 'contact@paytm.com', '+91 9876543217', 'https://paytm.com', 'Noida, Uttar Pradesh, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(19, 26, 'CRED', 'contact@cred.club', '+91 9876543218', 'support@cred.club', 'Bengaluru, Karnataka, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46'),
(20, 27, 'Zomato', 'contact@zomato.com', '+91 9876543219', 'https://www.zomato.com', 'Gurugram, Haryana, India', '2026-12-11 08:00:46', '2026-12-11 08:00:46');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `client_id`, `name`, `email`, `phone`, `designation`, `created_at`, `updated_at`) VALUES
(1, 11, 'Arjun Mehta', 'arjun@technova.com', '+91 9876500001', 'CEO', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(2, 11, 'Kavita Shah', 'kavita@technova.com', '+91 9876500002', 'Project Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(3, 12, 'Rahul Verma', 'rahul@infosys.com', '+91 9876500003', 'IT Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(4, 12, 'Sneha Rao', 'sneha@infosys.com', '+91 9876500004', 'HR Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(5, 13, 'Amit Desai', 'amit@tcs.com', '+91 9876500005', 'Business Analyst', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(6, 13, 'Priya Nair', 'priya@tcs.com', '+91 9876500006', 'Technical Lead', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(7, 14, 'Vikram Patel', 'vikram@wipro.com', '+91 9876500007', 'Operations Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(8, 14, 'Neha Joshi', 'neha@wipro.com', '+91 9876500008', 'HR Executive', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(9, 15, 'Rohan Kulkarni', 'rohan@zohocorp.com', '+91 9876500009', 'Product Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(10, 15, 'Pooja Iyer', 'pooja@zohocorp.com', '+91 9876500010', 'Marketing Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(11, 16, 'Karan Malhotra', 'karan@freshworks.com', '+91 9876500011', 'Sales Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(12, 16, 'Ananya Gupta', 'ananya@freshworks.com', '+91 9876500012', 'Customer Success Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(13, 17, 'Jay Shah', 'jay@razorpay.com', '+91 9876500013', 'Finance Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(14, 17, 'Riya Kapoor', 'riya@razorpay.com', '+91 9876500014', 'Product Lead', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(15, 18, 'Mohit Agarwal', 'mohit@paytm.com', '+91 9876500015', 'Business Development Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(16, 18, 'Simran Kaur', 'simran@paytm.com', '+91 9876500016', 'Account Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(17, 19, 'Dev Patel', 'dev@cred.club', '+91 9876500017', 'Technology Head', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(18, 19, 'Isha Sharma', 'isha@cred.club', '+91 9876500018', 'Marketing Executive', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(19, 20, 'Nikhil Jain', 'nikhil@zomato.com', '+91 9876500019', 'Regional Manager', '2026-12-11 08:27:51', '2026-12-11 08:27:51'),
(20, 20, 'Meera Reddy', 'meera@zomato.com', '+91 9876500020', 'Operations Executive', '2026-12-11 08:27:51', '2026-12-11 08:27:51');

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
(18, '0001_01_01_000000_create_users_table', 1),
(19, '0001_01_01_000001_create_cache_table', 1),
(20, '0001_01_01_000002_create_jobs_table', 1),
(21, '2026_12_09_055732_create_personal_access_tokens_table', 1),
(22, '2026_12_09_055820_create_client_table', 1),
(23, '2026_12_09_060424_create_contacts_table', 1),
(24, '2026_12_09_060715_create_notes_table', 1),
(25, '2026_12_09_084220_add_cloumn_role_to_users_table', 1),
(26, '2026_12_09_100943_add_column_type_to_notes', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` enum('Call','Meeting','Email','Task','General') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `client_id`, `user_id`, `title`, `description`, `created_at`, `updated_at`, `type`) VALUES
(1, 11, 21, 'Initial Sales Call', 'Discussed company requirements and introduced our CRM services.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Call'),
(2, 11, 22, 'Product Demo Meeting', 'Conducted a product demonstration and discussed possible integrations.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Meeting'),
(3, 11, 23, 'Pricing Proposal Email', 'Sent the pricing proposal and service details to the client.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Email'),
(4, 12, 24, 'Requirement Discussion', 'Discussed technical requirements and project expectations.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Call'),
(5, 12, 25, 'Schedule Follow-up', 'Follow up with the client regarding the proposed project timeline.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Task'),
(6, 12, 26, 'Contract Discussion', 'Discussed contract terms, payment conditions, and delivery milestones.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Meeting'),
(7, 13, 27, 'Client Introduction', 'Introduced our services and collected initial business requirements.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Call'),
(8, 13, 28, 'Proposal Follow-up', 'Sent a follow-up email regarding the submitted project proposal.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Email'),
(9, 13, 29, 'Prepare Project Plan', 'Prepare a detailed project plan based on the clients requirements.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Task'),
(10, 14, 30, 'Quarterly Review', 'Discussed current project progress and upcoming business opportunities.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Meeting'),
(12, 14, 21, 'Support Follow-up', 'Contact the technical team and provide an update to the client.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Task'),
(13, 15, 22, 'Product Requirements', 'Discussed new product features and customization requirements.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Meeting'),
(14, 15, 23, 'Feature Confirmation', 'Sent an email confirming the requested product features.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Email'),
(15, 15, 24, 'Technical Follow-up', 'Call the client to confirm the technical specifications.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Call'),
(16, 16, 25, 'Sales Inquiry', 'Client expressed interest in our enterprise service package.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Call'),
(17, 16, 26, 'Sales Proposal', 'Shared the enterprise package proposal and pricing details.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Email'),
(18, 16, 27, 'Arrange Demo', 'Schedule an online product demo with the sales team.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Task'),
(19, 17, 28, 'Payment Integration Meeting', 'Discussed payment gateway integration and transaction requirements.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Meeting'),
(20, 17, 29, 'Integration Documentation', 'Shared API documentation and integration guidelines.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Email'),
(21, 17, 30, 'Integration Follow-up', 'Check integration progress with the technical team.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Task'),
(22, 18, 31, 'Business Partnership Call', 'Discussed potential business partnership opportunities.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Call'),
(23, 18, 21, 'Partnership Proposal', 'Sent partnership details and commercial terms for review.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Email'),
(24, 18, 22, 'Partnership Review', 'Review the proposed partnership terms with the management team.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Meeting'),
(25, 19, 23, 'Customer Feedback', 'Client shared feedback about the current services and requested improvements.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'General'),
(26, 19, 24, 'Improvement Discussion', 'Discussed possible improvements based on customer feedback.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Meeting'),
(27, 19, 25, 'Feedback Follow-up', 'Prepare an action plan for implementing the requested improvements.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Task'),
(28, 20, 26, 'New Business Inquiry', 'Client requested information about our enterprise solutions.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Call'),
(29, 20, 27, 'Service Information', 'Sent detailed service information and company profile.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Email'),
(30, 20, 28, 'Schedule Next Meeting', 'Arrange a follow-up meeting to discuss the business requirements.', '2026-12-11 08:28:09', '2026-12-11 08:28:09', 'Task'),
(31, 11, 31, 'jgyfcvb', 'ou98yt7drsrdtfyguii', '2026-12-11 03:01:04', '2026-12-11 03:01:04', 'Call');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(3, 'App\\Models\\User', 31, 'abcd123@gmail.com', '960841dcda762ba3012d0ed2c7bce7fd2ed99836184217038185b8b8261c81cb', '[\"*\"]', '2026-12-11 03:49:55', NULL, '2026-12-11 03:06:56', '2026-12-11 03:49:55');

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

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','employee','client') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'employee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(21, 'Rahul Sharma', 'rahul@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword1', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'admin'),
(22, 'Amit Patel', 'amit@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword2', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(23, 'Priya Shah', 'priya@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword3', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(24, 'Karan Mehta', 'karan@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword4', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(25, 'Neha Desai', 'neha@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword5', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(26, 'Rohit Joshi', 'rohit@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword6', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(27, 'Sneha Patel', 'sneha@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword7', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(28, 'Vikas Shah', 'vikas@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword8', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'admin'),
(29, 'Pooja Mehta', 'pooja@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword9', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(30, 'Jay Desai', 'jay@gmail.com', '2026-12-11 06:45:49', '$2y$12$examplehashedpassword10', NULL, '2026-12-11 06:45:49', '2026-12-11 06:45:49', 'employee'),
(31, 'AB CD', 'abcd123@gmail.com', NULL, '$2y$12$0CRrQKwiavraj6pvGz2smesgoEs6/GXeyTQYwCiHSPeI7YOQR7pv6', NULL, '2026-12-11 01:17:37', '2026-12-11 01:17:37', 'employee');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clients_user_id_foreign` (`user_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_client_id_foreign` (`client_id`);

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
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notes_client_id_foreign` (`client_id`),
  ADD KEY `notes_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
