-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 17, 2026 at 03:06 AM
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
-- Database: `hr4_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `attendance_date` date NOT NULL,
  `clock_in_time` timestamp NULL DEFAULT NULL,
  `clock_out_time` timestamp NULL DEFAULT NULL,
  `break_start` timestamp NULL DEFAULT NULL,
  `break_end` timestamp NULL DEFAULT NULL,
  `total_break_minutes` int(11) DEFAULT 0,
  `total_work_hours` decimal(5,2) DEFAULT NULL,
  `overtime_hours` decimal(5,2) DEFAULT 0.00,
  `attendance_status_id` bigint(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_records`
--

INSERT INTO `attendance_records` (`id`, `employee_id`, `attendance_date`, `clock_in_time`, `clock_out_time`, `break_start`, `break_end`, `total_break_minutes`, `total_work_hours`, `overtime_hours`, `attendance_status_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-03-10', NULL, NULL, NULL, NULL, 0, NULL, 0.00, 1, NULL, '2026-03-10 10:47:31', '2026-03-10 10:47:31'),
(2, 2, '2026-03-10', NULL, NULL, NULL, NULL, 0, NULL, 0.00, 1, NULL, '2026-03-10 10:47:31', '2026-03-10 10:47:31'),
(3, 3, '2026-03-10', NULL, NULL, NULL, NULL, 0, NULL, 0.00, 2, NULL, '2026-03-10 10:47:31', '2026-03-10 10:47:31'),
(4, 4, '2026-03-10', NULL, NULL, NULL, NULL, 0, NULL, 0.00, 3, NULL, '2026-03-10 10:47:31', '2026-03-10 10:47:31'),
(5, 5, '2026-03-10', NULL, NULL, NULL, NULL, 0, NULL, 0.00, 4, NULL, '2026-03-10 10:47:31', '2026-03-10 10:47:31');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_status`
--

CREATE TABLE `attendance_status` (
  `id` bigint(20) NOT NULL,
  `status_code` varchar(20) NOT NULL,
  `description` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_status`
--

INSERT INTO `attendance_status` (`id`, `status_code`, `description`) VALUES
(1, 'present', 'Employee present for full day'),
(2, 'absent', 'Employee absent'),
(3, 'late', 'Employee arrived late'),
(4, 'half_day', 'Employee worked half day'),
(5, 'on_leave', 'Employee on approved leave'),
(6, 'holiday', 'Company holiday'),
(7, 'business_trip', 'Employee on business trip'),
(8, 'training', 'Employee attending training');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `employee_id` bigint(20) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `resource` varchar(50) NOT NULL,
  `resource_id` bigint(20) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `benefit_claims`
--

CREATE TABLE `benefit_claims` (
  `id` bigint(20) NOT NULL,
  `enrollment_id` bigint(20) NOT NULL,
  `claim_date` date NOT NULL,
  `claim_type` varchar(50) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `approved_amount` decimal(12,2) DEFAULT NULL,
  `provider_reference` varchar(100) DEFAULT NULL,
  `diagnosis` varchar(500) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'submitted',
  `submitted_by` bigint(20) DEFAULT NULL,
  `approved_by` bigint(20) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `benefit_claims`
--

INSERT INTO `benefit_claims` (`id`, `enrollment_id`, `claim_date`, `claim_type`, `amount`, `approved_amount`, `provider_reference`, `diagnosis`, `status`, `submitted_by`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(9, 1, '0000-00-00', NULL, 1000.00, 1000.00, '1773498897_free-printable-dental-invoice-6.jpg', NULL, 'Approved', NULL, NULL, '2026-03-14 23:34:45', '2026-01-15 02:00:00', '2026-03-16 17:09:59'),
(10, 3, '0000-00-00', NULL, 1000.00, 500.00, '1773499005_free-printable-dental-invoice-6.jpg', NULL, 'Approved', NULL, NULL, '2026-03-14 22:44:22', '2026-03-14 14:36:45', '2026-03-16 10:56:30'),
(11, 1, '0000-00-00', NULL, 1000.00, 0.00, '1773499536_free-printable-dental-invoice-6.jpg', NULL, 'Rejected', NULL, NULL, '2026-03-14 23:26:46', '2026-03-14 14:45:36', '2026-03-14 15:26:46'),
(12, 5, '0000-00-00', NULL, 1000.00, 700.00, '1773658489_free-printable-dental-invoice-6.jpg', NULL, 'Approved', NULL, NULL, '2026-03-16 18:54:59', '2026-03-16 10:54:49', '2026-03-16 10:54:59'),
(16, 1, '2026-01-15', 'Medical', 1500.00, 1500.00, NULL, NULL, 'Approved', NULL, NULL, NULL, '2026-01-15 02:00:00', '2026-03-16 15:15:32'),
(17, 2, '2026-01-20', 'Dental', 800.00, 800.00, NULL, NULL, 'Approved', NULL, NULL, NULL, '2026-01-20 06:30:00', '2026-03-16 15:15:32'),
(18, 3, '2026-01-25', 'Accidental and Injury', 5000.00, 4500.00, NULL, NULL, 'Approved', NULL, NULL, NULL, '2026-01-25 01:15:00', '2026-03-16 15:15:32'),
(19, 4, '2026-02-10', 'Medical', 1200.00, 1200.00, NULL, NULL, 'Approved', NULL, NULL, NULL, '2026-02-10 03:00:00', '2026-03-16 15:15:32'),
(20, 5, '2026-02-14', 'Retirement Plan', 2000.00, 2000.00, NULL, NULL, 'Approved', NULL, NULL, NULL, '2026-02-14 08:20:00', '2026-03-16 15:15:32'),
(21, 1, '2026-02-28', 'Dental', 1000.00, 0.00, NULL, NULL, 'Rejected', NULL, NULL, NULL, '2026-02-28 05:00:00', '2026-03-16 15:15:32'),
(22, 1, '0000-00-00', NULL, 1000.00, 500.00, '1773682303_free-printable-dental-invoice-6.jpg', NULL, 'Approved', NULL, NULL, '2026-03-17 01:31:49', '2026-03-16 17:31:43', '2026-03-16 17:31:49');

-- --------------------------------------------------------

--
-- Table structure for table `benefit_enrollments`
--

CREATE TABLE `benefit_enrollments` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `benefit_plan_id` bigint(20) NOT NULL,
  `provider_id` bigint(20) DEFAULT NULL,
  `enrollment_date` date NOT NULL,
  `coverage_start_date` date NOT NULL,
  `coverage_end_date` date DEFAULT NULL,
  `policy_number` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `beneficiary_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`beneficiary_details`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `benefit_plans`
--

CREATE TABLE `benefit_plans` (
  `id` bigint(20) NOT NULL,
  `plan_code` varchar(50) NOT NULL,
  `plan_name` varchar(200) NOT NULL,
  `plan_type` varchar(50) NOT NULL,
  `provider` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `coverage_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`coverage_details`)),
  `employee_contribution` decimal(5,2) DEFAULT NULL,
  `employer_contribution` decimal(5,2) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `benefit_providers`
--

CREATE TABLE `benefit_providers` (
  `id` bigint(20) NOT NULL,
  `provider_name` varchar(200) NOT NULL,
  `contact_person` varchar(200) DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `manager_id` bigint(20) DEFAULT NULL,
  `parent_department_id` bigint(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `code`, `manager_id`, `parent_department_id`, `created_at`, `updated_at`) VALUES
(1, 'Front Office', NULL, NULL, NULL, '2026-03-10 14:27:26', '2026-03-10 14:27:26'),
(2, 'Kitchen', NULL, NULL, NULL, '2026-03-10 14:27:26', '2026-03-10 14:27:26'),
(3, 'Housekeeping', NULL, NULL, NULL, '2026-03-10 14:27:26', '2026-03-10 14:27:26'),
(4, 'F&B Service', NULL, NULL, NULL, '2026-03-10 14:27:26', '2026-03-10 14:27:26'),
(5, 'Admin', NULL, NULL, NULL, '2026-03-10 14:27:26', '2026-03-10 14:27:26');

-- --------------------------------------------------------

--
-- Table structure for table `earnings`
--

CREATE TABLE `earnings` (
  `id` bigint(20) NOT NULL,
  `payroll_run_id` bigint(20) NOT NULL,
  `earnings_type` varchar(50) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `hours` decimal(5,2) DEFAULT NULL,
  `rate` decimal(10,2) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `employee_code` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `job_title` varchar(100) DEFAULT 'Staff',
  `middle_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `hire_date` date NOT NULL,
  `termination_date` date DEFAULT NULL,
  `employment_status` varchar(20) DEFAULT 'active',
  `department_id` bigint(20) DEFAULT NULL,
  `job_title_id` bigint(20) DEFAULT NULL,
  `manager_id` bigint(20) DEFAULT NULL,
  `daily_rate` decimal(10,2) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `hmo_plan` enum('Gold','Silver','Bronze') DEFAULT 'Bronze'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `first_name`, `last_name`, `job_title`, `middle_name`, `email`, `phone`, `birth_date`, `hire_date`, `termination_date`, `employment_status`, `department_id`, `job_title_id`, `manager_id`, `daily_rate`, `photo`, `status`, `created_at`, `updated_at`, `hmo_plan`) VALUES
(1, NULL, 'EMP001', 'John', 'Doe', 'Front Office Manager', NULL, 'john@example.com', NULL, NULL, '2026-03-10', NULL, 'active', 1, NULL, NULL, 1500.00, NULL, 'Active', '2026-03-10 10:47:31', '2026-03-15 05:48:26', 'Gold'),
(2, NULL, 'EMP002', 'Jane', 'Smith', 'Executive Chef', NULL, 'jane@example.com', NULL, NULL, '2026-03-10', NULL, 'active', 2, NULL, NULL, 2500.00, NULL, 'Active', '2026-03-10 10:47:31', '2026-03-12 06:46:59', 'Silver'),
(3, NULL, 'EMP003', 'Mike', 'Ross', 'Sous Chef', NULL, 'mike@example.com', NULL, NULL, '2026-03-10', NULL, 'active', 2, NULL, NULL, 1800.00, NULL, 'Active', '2026-03-10 10:47:31', '2026-03-12 06:46:59', 'Bronze'),
(4, NULL, 'EMP004', 'Rachel', 'Zane', 'Executive Housekeeper', NULL, 'rachel@example.com', NULL, NULL, '2026-03-10', NULL, 'active', 3, NULL, NULL, 2000.00, NULL, 'Active', '2026-03-10 10:47:31', '2026-03-13 10:13:29', 'Gold'),
(5, NULL, 'EMP005', 'Harvey', 'Specter', 'F&B Supervisor', NULL, 'harvey@example.com', NULL, NULL, '2026-03-10', NULL, 'active', 4, NULL, NULL, 1300.00, NULL, 'Active', '2026-03-10 10:47:31', '2026-03-12 06:46:59', 'Silver');

-- --------------------------------------------------------

--
-- Table structure for table `employee_benefits`
--

CREATE TABLE `employee_benefits` (
  `id` int(11) NOT NULL,
  `emp_id` varchar(50) DEFAULT NULL,
  `employee_name` varchar(100) DEFAULT NULL,
  `benefit_type` varchar(100) DEFAULT NULL,
  `plan_name` varchar(100) DEFAULT NULL,
  `status` enum('Active','Inactive','Pending') DEFAULT NULL,
  `last_updated` datetime DEFAULT current_timestamp(),
  `coverage_details` text DEFAULT NULL,
  `employer_cost` decimal(10,2) DEFAULT NULL,
  `leave_policy` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_benefits`
--

INSERT INTO `employee_benefits` (`id`, `emp_id`, `employee_name`, `benefit_type`, `plan_name`, `status`, `last_updated`, `coverage_details`, `employer_cost`, `leave_policy`) VALUES
(1, 'EMP-001', 'John Doe', 'Dental', 'Gold Plan', 'Active', '2026-03-15 11:17:56', NULL, NULL, NULL),
(2, 'EMP-002', 'Mike Ross', 'Accidental and Injury', 'Bronze Plan', 'Inactive', '2026-03-15 11:16:13', NULL, NULL, NULL),
(3, 'EMP-003', 'Jane Smith', 'Dental', 'Bronze Plan', 'Active', '2026-03-15 11:17:51', NULL, NULL, NULL),
(4, 'EMP-004', 'Harvey Specter', 'Medical', 'Silver Plan', 'Active', '2026-03-15 11:17:46', NULL, NULL, NULL),
(5, 'EMP-005', 'Rachel Zane', 'Retirement Plan', 'Silver Plan', 'Active', '2026-03-16 18:54:33', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employee_photos`
--

CREATE TABLE `employee_photos` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `photo_url` varchar(500) NOT NULL,
  `mime_type` varchar(50) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 1,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_titles`
--

CREATE TABLE `job_titles` (
  `id` bigint(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `min_salary` decimal(12,2) DEFAULT NULL,
  `max_salary` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_approvals`
--

CREATE TABLE `leave_approvals` (
  `id` bigint(20) NOT NULL,
  `leave_request_id` bigint(20) NOT NULL,
  `approver_id` bigint(20) NOT NULL,
  `approval_level` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `comments` text DEFAULT NULL,
  `approved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_balances`
--

CREATE TABLE `leave_balances` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `leave_type_id` bigint(20) NOT NULL,
  `year` int(11) NOT NULL,
  `total_days` decimal(5,2) NOT NULL,
  `used_days` decimal(5,2) DEFAULT 0.00,
  `pending_days` decimal(5,2) DEFAULT 0.00,
  `remaining_days` decimal(5,2) GENERATED ALWAYS AS (`total_days` - `used_days` - `pending_days`) STORED,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `leave_type_id` bigint(20) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_days` decimal(5,2) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `approved_by` bigint(20) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `rejected_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` bigint(20) NOT NULL,
  `type_code` varchar(20) NOT NULL,
  `type_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `days_per_year` int(11) DEFAULT NULL,
  `is_paid` tinyint(1) DEFAULT 1,
  `requires_approval` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `type_code`, `type_name`, `description`, `days_per_year`, `is_paid`, `requires_approval`, `created_at`, `updated_at`) VALUES
(1, 'VL', 'Vacation Leave', NULL, 15, 1, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38'),
(2, 'SL', 'Sick Leave', NULL, 15, 1, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38'),
(3, 'EL', 'Emergency Leave', NULL, 3, 1, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38'),
(4, 'ML', 'Maternity Leave', NULL, 60, 1, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38'),
(5, 'PL', 'Paternity Leave', NULL, 7, 1, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38'),
(6, 'UL', 'Unpaid Leave', NULL, 0, 0, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38'),
(7, 'BL', 'Bereavement Leave', NULL, 3, 1, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38'),
(8, 'STL', 'Study Leave', NULL, 10, 1, 1, '2026-03-09 15:37:38', '2026-03-09 15:37:38');

-- --------------------------------------------------------

--
-- Table structure for table `overtime_requests`
--

CREATE TABLE `overtime_requests` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `attendance_record_id` bigint(20) DEFAULT NULL,
  `request_date` date NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `total_hours` decimal(5,2) NOT NULL,
  `reason` text DEFAULT NULL,
  `approval_status` varchar(20) DEFAULT 'pending',
  `approved_by` bigint(20) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll`
--

CREATE TABLE `payroll` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `status` enum('Pending','Paid') DEFAULT 'Paid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll`
--

INSERT INTO `payroll` (`id`, `employee_id`, `total_amount`, `payment_date`, `status`) VALUES
(1, 1, 15000.00, '2025-11-15', 'Paid'),
(2, 2, 18500.00, '2025-12-15', 'Paid'),
(3, 3, 20000.00, '2026-01-15', 'Paid'),
(4, 4, 22000.00, '2026-02-15', 'Paid'),
(5, 5, 25000.00, '2026-03-05', 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_history`
--

CREATE TABLE `payroll_history` (
  `id` int(11) NOT NULL,
  `period` varchar(50) NOT NULL,
  `processed_date` date NOT NULL,
  `total_employees` int(11) NOT NULL,
  `total_payroll` decimal(15,2) NOT NULL,
  `status` varchar(20) DEFAULT 'Closed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_history`
--

INSERT INTO `payroll_history` (`id`, `period`, `processed_date`, `total_employees`, `total_payroll`, `status`) VALUES
(1, 'January 2026', '2026-01-31', 5, 165320.50, 'Closed'),
(2, 'February 2026', '2026-02-28', 5, 178545.83, 'Closed');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_periods`
--

CREATE TABLE `payroll_periods` (
  `id` bigint(20) NOT NULL,
  `period_code` varchar(20) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `cutoff_start` date NOT NULL,
  `cutoff_end` date NOT NULL,
  `payment_date` date NOT NULL,
  `status` varchar(20) DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_periods`
--

INSERT INTO `payroll_periods` (`id`, `period_code`, `start_date`, `end_date`, `cutoff_start`, `cutoff_end`, `payment_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'MAR-2024-A', '2024-03-01', '2024-03-31', '2024-03-01', '2024-03-25', '2024-03-31', 'published', '2026-03-12 07:41:39', '2026-03-12 07:41:39');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_runs`
--

CREATE TABLE `payroll_runs` (
  `id` bigint(20) NOT NULL,
  `payroll_period_id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `gross_pay` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_pay` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_deductions` decimal(12,2) NOT NULL DEFAULT 0.00,
  `overtime_pay` decimal(10,2) DEFAULT 0.00,
  `status` varchar(20) DEFAULT 'pending',
  `processed_by` bigint(20) DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `absents` int(11) DEFAULT 0,
  `late_minutes` int(11) DEFAULT 0,
  `overtime_hrs` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_runs`
--

INSERT INTO `payroll_runs` (`id`, `payroll_period_id`, `employee_id`, `gross_pay`, `net_pay`, `total_deductions`, `overtime_pay`, `status`, `processed_by`, `processed_at`, `notes`, `created_at`, `updated_at`, `absents`, `late_minutes`, `overtime_hrs`) VALUES
(6, 1, 1, 34171.88, 32609.38, 1500.00, 1171.88, 'processed', NULL, NULL, 'John Doe - Processed', '2026-03-12 07:41:50', '2026-03-15 07:04:26', 0, 0, 0),
(7, 1, 2, 38362.50, 36762.50, 1600.00, 0.00, 'processed', NULL, NULL, 'Mike Ross - Processed', '2026-03-12 07:41:50', '2026-03-14 02:46:33', 0, 60, 3),
(8, 1, 3, 56328.12, 53328.12, 3000.00, 0.00, 'processed', NULL, NULL, 'Jane Smith - Processed', '2026-03-12 07:41:50', '2026-03-15 05:35:18', 0, 20, 0),
(9, 1, 4, 31037.50, 29437.50, 1600.00, 0.00, 'processed', NULL, NULL, 'Harvey Specter - Processed', '2026-03-12 07:41:50', '2026-03-15 05:28:59', 2, 120, 2),
(10, 1, 5, 28208.33, 26408.33, 1800.00, 0.00, 'processed', NULL, NULL, 'Rachel Zane - Processed', '2026-03-12 07:41:50', '2026-03-15 14:59:11', 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `resource` varchar(50) NOT NULL,
  `action` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `resource`, `action`, `created_at`) VALUES
(1, 'employee_view', 'employee', 'view', '2026-03-09 15:37:54'),
(2, 'employee_create', 'employee', 'create', '2026-03-09 15:37:54'),
(3, 'employee_edit', 'employee', 'update', '2026-03-09 15:37:54'),
(4, 'employee_delete', 'employee', 'delete', '2026-03-09 15:37:54'),
(5, 'payroll_view', 'payroll', 'view', '2026-03-09 15:37:54'),
(6, 'payroll_process', 'payroll', 'process', '2026-03-09 15:37:54'),
(7, 'payroll_approve', 'payroll', 'approve', '2026-03-09 15:37:54'),
(8, 'leave_view', 'leave', 'view', '2026-03-09 15:37:54'),
(9, 'leave_approve', 'leave', 'approve', '2026-03-09 15:37:54'),
(10, 'attendance_view', 'attendance', 'view', '2026-03-09 15:37:54'),
(11, 'attendance_edit', 'attendance', 'update', '2026-03-09 15:37:54'),
(12, 'user_manage', 'user', 'manage', '2026-03-09 15:37:54'),
(13, 'report_view', 'report', 'view', '2026-03-09 15:37:54'),
(14, 'audit_view', 'audit', 'view', '2026-03-09 15:37:54');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salary_adjustments`
--

CREATE TABLE `salary_adjustments` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `current_salary` decimal(12,2) NOT NULL,
  `proposed_salary` decimal(12,2) NOT NULL,
  `adjustment_percentage` decimal(5,2) DEFAULT NULL,
  `reason` text NOT NULL,
  `market_comparison_note` text DEFAULT NULL,
  `effective_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'draft',
  `requested_by` bigint(20) DEFAULT NULL,
  `approved_by` bigint(20) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_adjustments`
--

INSERT INTO `salary_adjustments` (`id`, `employee_id`, `current_salary`, `proposed_salary`, `adjustment_percentage`, `reason`, `market_comparison_note`, `effective_date`, `status`, `requested_by`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 1, 0.00, 3000.00, NULL, 'dsadadsa', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 09:43:17', '2026-03-13 09:43:17'),
(2, 1, 0.00, 2000.00, NULL, 'Allowance - allowance', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 09:59:37', '2026-03-13 09:59:37'),
(3, 2, 0.00, 2000.00, NULL, 'Allowance - dwadasd', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:00:07', '2026-03-13 10:00:07'),
(4, 1, 0.00, 3000.00, NULL, 'Bonus - bonus', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:05:32', '2026-03-13 10:05:32'),
(5, 5, 0.00, 500.00, NULL, 'Bonus - bonus', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:05:57', '2026-03-13 10:05:57'),
(6, 1, 0.00, 2000.00, NULL, 'Daily Rate - magaling', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:06:24', '2026-03-13 10:06:24'),
(7, 1, 0.00, 200.00, NULL, 'Allowance - dadadsad', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:06:47', '2026-03-13 10:06:47'),
(8, 4, 0.00, 1500.00, NULL, 'Daily Rate - dsadawdas', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:10:24', '2026-03-13 10:10:24'),
(9, 4, 0.00, 1500.00, NULL, 'Daily Rate - dwadsadwa', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:13:07', '2026-03-13 10:13:07'),
(10, 4, 0.00, 2000.00, NULL, 'Daily Rate - dsadwadsa', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:13:29', '2026-03-13 10:13:29'),
(11, 5, 0.00, 500.00, NULL, 'Bonus - dwadawd', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:24:32', '2026-03-13 10:24:32'),
(12, 2, 0.00, 200.00, NULL, 'Bonus - test', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 10:38:53', '2026-03-13 10:38:53'),
(13, 4, 0.00, 200.00, NULL, 'Bonus - test', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 12:23:21', '2026-03-13 12:23:21'),
(14, 4, 0.00, 100.00, NULL, 'Allowance - test', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-13 12:23:32', '2026-03-13 12:23:32'),
(15, 1, 0.00, 2000.00, NULL, 'Daily Rate - promotion', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-14 01:38:20', '2026-03-14 01:38:20'),
(16, 1, 0.00, 500.00, NULL, 'Bonus - masipag', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-14 01:41:55', '2026-03-14 01:41:55'),
(17, 3, 0.00, 20.00, NULL, 'Bonus - test', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-14 02:40:52', '2026-03-14 02:40:52'),
(18, 1, 0.00, 1500.00, NULL, 'Daily Rate - test', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-15 05:48:26', '2026-03-15 05:48:26'),
(19, 3, 0.00, 80.00, NULL, 'Allowance - test', NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-03-15 07:05:03', '2026-03-15 07:05:03');

-- --------------------------------------------------------

--
-- Table structure for table `salary_history`
--

CREATE TABLE `salary_history` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) NOT NULL,
  `old_salary` decimal(12,2) DEFAULT NULL,
  `new_salary` decimal(12,2) NOT NULL,
  `effective_date` date NOT NULL,
  `reason` varchar(100) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `otp_code` varchar(10) DEFAULT NULL,
  `otp_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `is_active`, `last_login_at`, `created_at`, `updated_at`, `otp_code`, `otp_expires`) VALUES
(1, 'claude', 'mingthecat002@gmail.com', '$2y$10$93NHctq5T60o/UU25zp0F.j3WE5wUvUOWfZSbSGgKpu4cXODli1oS', 1, NULL, '2026-03-10 05:47:59', '2026-03-17 01:52:41', NULL, NULL),
(2, 'jean', 'querty@gmail.com', '$2y$10$xzhUOU6Sc1KEZxCFp.APqO0jAyziWhBdLkQsUHPr9Og41p0nUxusO', 1, NULL, '2026-03-12 06:32:17', '2026-03-14 16:54:08', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_backup_codes`
--

CREATE TABLE `user_backup_codes` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `code` varchar(10) NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` bigint(20) NOT NULL,
  `role_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_employee_date` (`employee_id`,`attendance_date`),
  ADD KEY `attendance_status_id` (`attendance_status_id`),
  ADD KEY `idx_attendance_employee_date` (`employee_id`,`attendance_date`),
  ADD KEY `idx_attendance_date` (`attendance_date`);

--
-- Indexes for table `attendance_status`
--
ALTER TABLE `attendance_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `status_code` (`status_code`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_logs_user_id` (`user_id`),
  ADD KEY `idx_audit_logs_employee_id` (`employee_id`),
  ADD KEY `idx_audit_logs_resource` (`resource`,`resource_id`),
  ADD KEY `idx_audit_logs_created_at` (`created_at`),
  ADD KEY `idx_audit_logs_action` (`action`);

--
-- Indexes for table `benefit_claims`
--
ALTER TABLE `benefit_claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `submitted_by` (`submitted_by`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_benefit_claims_status` (`status`);

--
-- Indexes for table `benefit_enrollments`
--
ALTER TABLE `benefit_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `benefit_plan_id` (`benefit_plan_id`),
  ADD KEY `provider_id` (`provider_id`),
  ADD KEY `idx_benefit_enrollments_employee_id` (`employee_id`),
  ADD KEY `idx_benefit_enrollments_status` (`status`);

--
-- Indexes for table `benefit_plans`
--
ALTER TABLE `benefit_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plan_code` (`plan_code`);

--
-- Indexes for table `benefit_providers`
--
ALTER TABLE `benefit_providers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `parent_department_id` (`parent_department_id`),
  ADD KEY `fk_departments_manager` (`manager_id`);

--
-- Indexes for table `earnings`
--
ALTER TABLE `earnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_earnings_payroll_run_id` (`payroll_run_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_code` (`employee_code`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `job_title_id` (`job_title_id`),
  ADD KEY `idx_employees_department_id` (`department_id`),
  ADD KEY `idx_employees_manager_id` (`manager_id`),
  ADD KEY `idx_employees_employment_status` (`employment_status`);

--
-- Indexes for table `employee_benefits`
--
ALTER TABLE `employee_benefits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_photos`
--
ALTER TABLE `employee_photos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`);

--
-- Indexes for table `job_titles`
--
ALTER TABLE `job_titles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Indexes for table `leave_approvals`
--
ALTER TABLE `leave_approvals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `approver_id` (`approver_id`),
  ADD KEY `idx_leave_approvals_request_id` (`leave_request_id`);

--
-- Indexes for table `leave_balances`
--
ALTER TABLE `leave_balances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_employee_leave_year` (`employee_id`,`leave_type_id`,`year`),
  ADD KEY `leave_type_id` (`leave_type_id`),
  ADD KEY `idx_leave_balances_employee_id` (`employee_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leave_type_id` (`leave_type_id`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_leave_requests_employee_id` (`employee_id`),
  ADD KEY `idx_leave_requests_status` (`status`),
  ADD KEY `idx_leave_requests_dates` (`start_date`,`end_date`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type_code` (`type_code`);

--
-- Indexes for table `overtime_requests`
--
ALTER TABLE `overtime_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_record_id` (`attendance_record_id`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_overtime_employee_id` (`employee_id`),
  ADD KEY `idx_overtime_status` (`approval_status`);

--
-- Indexes for table `payroll`
--
ALTER TABLE `payroll`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_history`
--
ALTER TABLE `payroll_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_periods`
--
ALTER TABLE `payroll_periods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `period_code` (`period_code`),
  ADD KEY `idx_payroll_periods_status` (`status`),
  ADD KEY `idx_payroll_periods_dates` (`start_date`,`end_date`);

--
-- Indexes for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_payroll_period_employee` (`payroll_period_id`,`employee_id`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `idx_payroll_runs_employee_id` (`employee_id`),
  ADD KEY `idx_payroll_runs_period_id` (`payroll_period_id`),
  ADD KEY `idx_payroll_runs_status` (`status`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `salary_adjustments`
--
ALTER TABLE `salary_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `requested_by` (`requested_by`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_salary_adjustments_employee_id` (`employee_id`),
  ADD KEY `idx_salary_adjustments_status` (`status`);

--
-- Indexes for table `salary_history`
--
ALTER TABLE `salary_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_salary_history_employee_id` (`employee_id`),
  ADD KEY `idx_salary_history_effective_date` (`effective_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- Indexes for table `user_backup_codes`
--
ALTER TABLE `user_backup_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_backup_codes_user_id` (`user_id`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `attendance_status`
--
ALTER TABLE `attendance_status`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `benefit_claims`
--
ALTER TABLE `benefit_claims`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `benefit_enrollments`
--
ALTER TABLE `benefit_enrollments`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `benefit_plans`
--
ALTER TABLE `benefit_plans`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `benefit_providers`
--
ALTER TABLE `benefit_providers`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `earnings`
--
ALTER TABLE `earnings`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employee_benefits`
--
ALTER TABLE `employee_benefits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employee_photos`
--
ALTER TABLE `employee_photos`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_titles`
--
ALTER TABLE `job_titles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_approvals`
--
ALTER TABLE `leave_approvals`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_balances`
--
ALTER TABLE `leave_balances`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `overtime_requests`
--
ALTER TABLE `overtime_requests`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll`
--
ALTER TABLE `payroll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payroll_history`
--
ALTER TABLE `payroll_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payroll_periods`
--
ALTER TABLE `payroll_periods`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salary_adjustments`
--
ALTER TABLE `salary_adjustments`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `salary_history`
--
ALTER TABLE `salary_history`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_backup_codes`
--
ALTER TABLE `user_backup_codes`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `attendance_records_ibfk_2` FOREIGN KEY (`attendance_status_id`) REFERENCES `attendance_status` (`id`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `audit_logs_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `benefit_claims`
--
ALTER TABLE `benefit_claims`
  ADD CONSTRAINT `benefit_claims_ibfk_2` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `benefit_claims_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `benefit_enrollments`
--
ALTER TABLE `benefit_enrollments`
  ADD CONSTRAINT `benefit_enrollments_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `benefit_enrollments_ibfk_2` FOREIGN KEY (`benefit_plan_id`) REFERENCES `benefit_plans` (`id`),
  ADD CONSTRAINT `benefit_enrollments_ibfk_3` FOREIGN KEY (`provider_id`) REFERENCES `benefit_providers` (`id`);

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`parent_department_id`) REFERENCES `departments` (`id`),
  ADD CONSTRAINT `fk_departments_manager` FOREIGN KEY (`manager_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `earnings`
--
ALTER TABLE `earnings`
  ADD CONSTRAINT `earnings_ibfk_1` FOREIGN KEY (`payroll_run_id`) REFERENCES `payroll_runs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employees_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  ADD CONSTRAINT `employees_ibfk_3` FOREIGN KEY (`job_title_id`) REFERENCES `job_titles` (`id`),
  ADD CONSTRAINT `employees_ibfk_4` FOREIGN KEY (`manager_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `employee_photos`
--
ALTER TABLE `employee_photos`
  ADD CONSTRAINT `employee_photos_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_approvals`
--
ALTER TABLE `leave_approvals`
  ADD CONSTRAINT `leave_approvals_ibfk_1` FOREIGN KEY (`leave_request_id`) REFERENCES `leave_requests` (`id`),
  ADD CONSTRAINT `leave_approvals_ibfk_2` FOREIGN KEY (`approver_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `leave_balances`
--
ALTER TABLE `leave_balances`
  ADD CONSTRAINT `leave_balances_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `leave_balances_ibfk_2` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`);

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `leave_requests_ibfk_2` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`),
  ADD CONSTRAINT `leave_requests_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `employees` (`id`);

--
-- Constraints for table `overtime_requests`
--
ALTER TABLE `overtime_requests`
  ADD CONSTRAINT `overtime_requests_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `overtime_requests_ibfk_2` FOREIGN KEY (`attendance_record_id`) REFERENCES `attendance_records` (`id`),
  ADD CONSTRAINT `overtime_requests_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `employees` (`id`);

--
-- Constraints for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD CONSTRAINT `payroll_runs_ibfk_1` FOREIGN KEY (`payroll_period_id`) REFERENCES `payroll_periods` (`id`),
  ADD CONSTRAINT `payroll_runs_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `payroll_runs_ibfk_3` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `salary_adjustments`
--
ALTER TABLE `salary_adjustments`
  ADD CONSTRAINT `salary_adjustments_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `salary_adjustments_ibfk_2` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `salary_adjustments_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `salary_history`
--
ALTER TABLE `salary_history`
  ADD CONSTRAINT `salary_history_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  ADD CONSTRAINT `salary_history_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_backup_codes`
--
ALTER TABLE `user_backup_codes`
  ADD CONSTRAINT `user_backup_codes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
