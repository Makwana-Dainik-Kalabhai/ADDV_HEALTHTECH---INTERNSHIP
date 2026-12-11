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
-- Database: `TaskHarbor`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int NOT NULL,
  `manager_id` int NOT NULL,
  `project_name` varchar(200) NOT NULL,
  `project_code` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `start_date` date NOT NULL,
  `deadline` date NOT NULL,
  `status` enum('planning','active','on hold','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `manager_id`, `project_name`, `project_code`, `description`, `start_date`, `deadline`, `status`, `created_at`) VALUES
(3, 3, 'Real Estate Management', 'PRJ003', 'A real estate platform for managing properties, agents, customers and property bookings.', '2026-10-10', '2027-02-28', 'active', '2026-11-05 13:34:31'),
(4, 4, 'Task Management Application', 'PRJ004', 'Development of a project and task management application with Kanban boards, employee assignments and reporting.', '2026-08-01', '2026-11-30', 'active', '2026-11-05 13:34:31'),
(5, 3, 'Company Portfolio Website', 'PRJ005', 'Design and development of a modern company portfolio website with responsive layouts and content management.', '2026-07-01', '2026-10-30', 'completed', '2026-11-05 13:34:31'),
(6, 2, 'Project Name', 'PRJ!1233', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate, quis, velit officia eum cupiditate, atque dignissimos tenetur nemo sunt voluptas unde vel esse molestias ad! Laboriosam et sed quasi minima?', '2026-11-12', '2026-11-12', 'planning', '2026-11-12 17:08:13'),
(7, 2, 'Project Name', 'PRJ!1233', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate, quis, velit officia eum cupiditate, atque dignissimos tenetur nemo sunt voluptas unde vel esse molestias ad! Laboriosam et sed quasi minima?', '2026-11-12', '2026-11-12', 'planning', '2026-11-12 17:32:11'),
(9, 2, 'Project Namegftdfg', 'PRJ!1233', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate, quis, velit officia eum cupiditate, atque dignissimos tenetur nemo sunt voluptas unde vel esse molestias ad! Laboriosam et sed quasi minima?', '2026-11-20', '2026-11-20', 'planning', '2026-11-20 14:54:22');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int NOT NULL,
  `project_id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('low','medium','high','urgent') NOT NULL,
  `status` enum('todo','in_progress','review','completed') NOT NULL,
  `created_by` int NOT NULL,
  `start_date` date NOT NULL,
  `due_date` date NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `project_id`, `title`, `description`, `priority`, `status`, `created_by`, `start_date`, `due_date`, `completed_at`, `created_at`, `updated_at`) VALUES
(8, 3, 'Create Property Details UI', 'Design the property details page with images, amenities and pricing.', 'high', 'completed', 3, '2026-10-12', '2026-10-20', '2026-10-19 12:00:00', '2026-11-05 13:39:10', '2026-11-06 10:47:31'),
(9, 3, 'Develop Property Search', 'Implement property search with location, price and bedroom filters.', 'urgent', 'in_progress', 3, '2026-10-20', '2026-11-25', NULL, '2026-11-05 13:39:10', '2026-11-06 10:47:39'),
(10, 3, 'Create Agent Dashboard', 'Develop an agent dashboard for managing property listings and customers.', 'low', 'todo', 3, '2026-11-10', '2026-12-05', NULL, '2026-11-05 13:39:10', '2026-11-06 10:47:49'),
(11, 4, 'Develop Task CRUD', 'Implement task creation, editing, viewing and deletion functionality.', 'urgent', 'in_progress', 4, '2026-08-05', '2026-10-15', NULL, '2026-11-05 13:39:10', '2026-11-06 10:47:58'),
(12, 4, 'Implement Kanban Board', 'Create drag and drop task management with multiple task statuses.', 'high', 'review', 4, '2026-09-01', '2026-11-10', NULL, '2026-11-05 13:39:10', '2026-11-06 10:48:07'),
(13, 4, 'Generate Project Reports', 'Create project-wise reports showing task completion and employee productivity.', 'medium', 'todo', 4, '2026-10-20', '2026-11-25', NULL, '2026-11-05 13:39:10', '2026-11-06 10:48:20'),
(14, 5, 'Develop Responsive Homepage', 'Develop a responsive company homepage for desktop, tablet and mobile.', 'high', 'completed', 3, '2026-07-05', '2026-07-20', '2026-07-19 17:00:00', '2026-11-05 13:39:10', '2026-11-06 10:48:31'),
(15, 5, 'Write Website Content', 'Prepare content for About Us, Services, Projects and Contact pages.', 'medium', 'completed', 3, '2026-07-10', '2026-07-25', '2026-07-23 15:00:00', '2026-11-05 13:39:10', '2026-11-06 10:48:45');

-- --------------------------------------------------------

--
-- Table structure for table `task_assignees`
--

CREATE TABLE `task_assignees` (
  `id` int NOT NULL,
  `task_id` int NOT NULL,
  `employee_id` int NOT NULL,
  `assigned_by` int NOT NULL,
  `project_id` int NOT NULL,
  `assigned_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `task_assignees`
--

INSERT INTO `task_assignees` (`id`, `task_id`, `employee_id`, `assigned_by`, `project_id`, `assigned_at`) VALUES
(31, 8, 3, 3, 3, '2026-11-05 13:40:46'),
(32, 8, 7, 3, 3, '2026-11-05 13:40:46'),
(33, 9, 8, 3, 3, '2026-11-05 13:40:46'),
(34, 10, 7, 3, 3, '2026-11-05 13:40:46'),
(35, 11, 4, 4, 4, '2026-11-05 13:40:46'),
(36, 12, 4, 4, 4, '2026-11-05 13:40:46'),
(37, 12, 9, 4, 4, '2026-11-05 13:40:46'),
(38, 13, 9, 4, 4, '2026-11-05 13:40:46'),
(39, 14, 1, 3, 5, '2026-11-05 13:40:46'),
(40, 15, 10, 3, 5, '2026-11-05 13:40:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL,
  `role` enum('admin','manager','employee') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'employee',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'active',
  `phone` bigint NOT NULL,
  `department` varchar(20) NOT NULL,
  `designation` varchar(20) NOT NULL,
  `joining_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `phone`, `department`, `designation`, `joining_date`, `created_at`, `updated_at`) VALUES
(1, 'System Admin', 'admin@example.com', 'Password@123', 'admin', 'active', 0, '', '', '2026-11-05 17:48:34', '2026-11-05 13:32:10', '2026-11-05 13:32:10'),
(2, 'John Smith', 'john@example.com', 'Password@123', 'manager', 'active', 0, '', '', '2026-11-05 17:48:34', '2026-11-05 13:32:10', '2026-11-05 13:32:10'),
(3, 'Sarah Wilson', 'sarah@example.com', 'Password@123', 'manager', 'active', 0, '', '', '2026-11-05 17:48:34', '2026-11-05 13:32:10', '2026-11-05 13:32:10'),
(4, 'Michael Brown', 'michael@example.com', 'Password@123', 'manager', 'active', 0, '', '', '2026-11-05 17:48:34', '2026-11-05 13:32:10', '2026-11-05 13:32:10'),
(5, 'David Miller', 'david@example.com', 'Password@123', 'employee', 'active', 0, '', '', '2026-11-05 17:48:34', '2026-11-05 13:32:10', '2026-11-05 13:32:10'),
(6, 'Emily Davis', 'emily@example.com', 'Password@123', 'employee', 'active', 1234567890, '', '', '2026-11-05 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:18'),
(7, 'Robert Taylor', 'robert@example.com', 'Password@123', 'employee', 'active', 9876543210, 'Development', 'Frontend Developer', '2025-01-15 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:18'),
(8, 'Jessica Anderson', 'jessica@example.com', 'Password@123', 'employee', 'active', 9876543211, 'Development', 'Backend Developer', '2025-02-10 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:18'),
(9, 'Daniel Thomas', 'daniel@example.com', 'Password@123', 'employee', 'active', 9876543212, 'Design', 'UI/UX Designer', '2025-03-05 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:18'),
(10, 'Olivia Martin', 'olivia@example.com', 'Password@123', 'employee', 'active', 9876543213, 'Development', 'Full Stack Developer', '2025-04-12 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:18'),
(11, 'James White', 'james@example.com', 'Password@123', 'employee', 'active', 9876543214, 'Testing', 'QA Engineer', '2025-05-20 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:19'),
(12, 'Sophia Harris', 'sophia@example.com', 'Password@123', 'employee', 'active', 9876543215, 'Development', 'Backend Developer', '2025-06-18 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:19'),
(13, 'William Clark', 'william@example.com', 'Password@123', 'employee', 'active', 9876543216, 'Design', 'Graphic Designer', '2025-07-01 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:19'),
(14, 'Isabella Lewis', 'isabella@example.com', 'Password@123', 'employee', 'active', 9876543217, 'Development', 'Frontend Developer', '2025-08-15 00:00:00', '2026-11-05 13:32:10', '2026-11-05 17:57:19'),
(16, 'ABCD', 'abcd123@gmail.com', 'jihugvhijokojb ', 'employee', 'active', 9876543219, 'Marketing', 'Content Writer', '2025-10-05 00:00:00', '2026-11-05 12:11:18', '2026-11-05 17:57:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project` (`project_id`),
  ADD KEY `fk_manager` (`created_by`);

--
-- Indexes for table `task_assignees`
--
ALTER TABLE `task_assignees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_task` (`task_id`),
  ADD KEY `fk_task_manager` (`assigned_by`),
  ADD KEY `fk_member` (`employee_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `task_assignees`
--
ALTER TABLE `task_assignees`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `fk_manager` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `task_assignees`
--
ALTER TABLE `task_assignees`
  ADD CONSTRAINT `fk_member` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_task_manager` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
