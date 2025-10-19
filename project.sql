-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 01:34 PM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` enum('Present','Absent','Leave') NOT NULL,
  `method` enum('Manual','Biometric','RFID') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `student_id`, `date`, `status`, `method`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-09-12', 'Present', 'Manual', '2025-09-12 23:45:36', '2025-09-12 23:45:36'),
(3, 2, '2025-09-12', 'Absent', 'Biometric', '2025-09-12 23:46:24', '2025-09-12 23:46:24'),
(4, 4, '2025-09-12', 'Leave', 'RFID', '2025-09-12 23:46:39', '2025-09-12 23:46:39');

-- --------------------------------------------------------

--
-- Table structure for table `class_batches`
--

CREATE TABLE `class_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `semester` varchar(255) NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_batches`
--

INSERT INTO `class_batches` (`id`, `name`, `year`, `semester`, `course_id`, `created_at`, `updated_at`) VALUES
(1, 'BS', '2023', '1ST', 1, '2025-09-12 23:15:37', '2025-09-12 23:15:37'),
(2, 'BCS', '2024', '2ND', 2, '2025-09-12 23:16:13', '2025-09-12 23:16:13'),
(4, 'ICOM', '2025', '3RD', 3, '2025-09-12 23:20:08', '2025-09-12 23:20:08');

-- --------------------------------------------------------

--
-- Table structure for table `class_batch_teacher`
--

CREATE TABLE `class_batch_teacher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `class_batch_id` bigint(20) UNSIGNED NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_batch_teacher`
--

INSERT INTO `class_batch_teacher` (`id`, `teacher_id`, `class_batch_id`, `subject`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, '2025-09-13 13:40:11', '2025-09-13 13:40:11'),
(2, 2, 2, NULL, '2025-09-13 13:41:20', '2025-09-13 13:41:20'),
(4, 4, 4, NULL, '2025-09-13 13:43:43', '2025-09-13 13:43:43');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `code`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'WEB DEVELOPMENT', '001', 'GOOD COURSES', NULL, '2025-09-12 23:10:15', '2025-09-12 23:10:15'),
(2, 'SOCIAL MEDIA MARKETING', '002', 'GOOD COURSES', NULL, '2025-09-12 23:11:19', '2025-09-12 23:11:19'),
(3, 'GRAPHICS DESIGIN', '003', 'GOOD COURSES', NULL, '2025-09-12 23:12:35', '2025-09-12 23:12:35');

-- --------------------------------------------------------

--
-- Table structure for table `discipline_records`
--

CREATE TABLE `discipline_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `violation_type` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `discipline_records`
--

INSERT INTO `discipline_records` (`id`, `student_id`, `date`, `violation_type`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, '2013-06-09', 'Warning', 'GOOD', '2025-09-12 23:49:55', '2025-09-12 23:49:55'),
(3, 2, '2017-11-26', 'Suspension', 'Excellent', '2025-09-12 23:51:16', '2025-09-12 23:51:16'),
(4, 4, '2015-06-21', 'Detention', 'VERY GOOD', '2025-09-12 23:51:54', '2025-09-12 23:51:54');

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `fee_category_id` bigint(20) UNSIGNED NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `class_batch_id` bigint(20) UNSIGNED NOT NULL,
  `exam_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `status` enum('scheduled','completed','canceled') NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `title`, `class_batch_id`, `exam_date`, `start_time`, `end_time`, `room`, `subject`, `status`, `created_at`, `updated_at`) VALUES
(1, 'COLLEGE EXAMS', 1, '2025-09-15', '13:30:00', '16:30:00', 'HALL', 'MATH', 'canceled', '2025-09-13 14:05:57', '2025-09-13 14:11:25'),
(2, 'UNIVERSITY EXAMS', 2, '2025-08-26', '14:15:00', '16:15:00', 'ROOM 1', 'ENGLISH', 'scheduled', '2025-09-13 14:08:27', '2025-09-13 14:08:27'),
(3, 'COLLEGE EXAMS', 4, '2025-09-26', '15:15:00', '17:15:00', 'ROOM 2', 'GRAPH', 'completed', '2025-09-13 14:10:18', '2025-09-13 14:10:39');

-- --------------------------------------------------------

--
-- Table structure for table `fee_categories`
--

CREATE TABLE `fee_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fee_categories`
--

INSERT INTO `fee_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'BS', 'PAYMENT', '2025-09-13 14:48:37', '2025-09-13 14:49:00'),
(2, 'BCS', 'PAYMENT', '2025-09-13 14:49:20', '2025-09-13 14:49:20'),
(4, 'ICOM', 'PAYMENT', '2025-09-13 14:51:18', '2025-09-13 14:51:18');

-- --------------------------------------------------------

--
-- Table structure for table `fee_payments`
--

CREATE TABLE `fee_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `fee_category_id` bigint(20) UNSIGNED NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'paid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fee_payments`
--

INSERT INTO `fee_payments` (`id`, `student_id`, `fee_category_id`, `amount_paid`, `payment_date`, `payment_method`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 40000.00, '2025-09-21', 'Cash', 'paid', '2025-09-13 14:51:53', '2025-09-13 14:51:53'),
(2, 1, 2, 60000.00, '2025-10-18', 'Bank', 'paid', '2025-09-13 14:52:24', '2025-09-13 14:52:24'),
(4, 1, 1, 70000.00, '2025-09-08', 'Online', 'paid', '2025-09-13 14:53:04', '2025-09-13 14:53:04');

-- --------------------------------------------------------

--
-- Table structure for table `grading_scales`
--

CREATE TABLE `grading_scales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grade` varchar(255) NOT NULL,
  `min_percentage` int(11) NOT NULL,
  `max_percentage` int(11) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grading_scales`
--

INSERT INTO `grading_scales` (`id`, `grade`, `min_percentage`, `max_percentage`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'A+', 80, 90, 'Excellent', '2025-09-13 14:45:45', '2025-09-13 14:46:57'),
(2, 'B', 50, 60, 'GOOD', '2025-09-13 14:46:46', '2025-09-13 14:46:46'),
(4, 'C+', 40, 50, 'GOOD', '2025-09-13 14:47:46', '2025-09-13 14:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `lesson_plans`
--

CREATE TABLE `lesson_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `syllabus_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lesson_plans`
--

INSERT INTO `lesson_plans` (`id`, `subject_id`, `syllabus_id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'WORKING', 'PRACTIES', '2025-09-12 23:32:13', '2025-09-12 23:34:18'),
(3, 2, 1, 'WORKING', 'PRACTIES', '2025-09-12 23:35:43', '2025-09-12 23:35:43'),
(4, 3, 3, 'WORKING', 'PRACTIES', '2025-09-12 23:36:37', '2025-09-12 23:36:37');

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
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2025_08_20_114043_create_courses_table', 1),
(3, '2025_08_20_114653_create_subjects_table', 1),
(4, '2025_08_20_114823_create_class_batches_table', 1),
(5, '2025_08_20_115000_create_timetables_table', 1),
(6, '2025_08_20_115104_create_syllabuses_table', 1),
(7, '2025_08_20_115200_create_lesson_plans_table', 1),
(8, '2025_08_20_115826_create_students_table', 1),
(9, '2025_08_20_120609_create_attendances_table', 1),
(10, '2025_08_20_125026_create_discipline_records_table', 1),
(11, '2025_08_21_090948_create_student_promotion_table', 1),
(12, '2025_08_21_200619_create_teachers_table', 1),
(13, '2025_08_22_191440_create_class_batch_teacher', 1),
(14, '2025_08_24_174345_create_teacher_attendances_table', 1),
(15, '2025_08_25_130036_create_teacher_leaves_table', 1),
(16, '2025_08_25_134101_create_teacher_salaries_table', 1),
(17, '2025_08_25_155644_create_exams_table', 1),
(18, '2025_08_25_181018_create_question_papers_table', 1),
(19, '2025_08_26_133218_create_grading_scales_table', 1),
(20, '2025_08_27_065547_create_scholarships_table', 1),
(21, '2025_09_02_081429_create_fee_categories_table', 2),
(22, '2025_09_08_080217_create_fee_payments_table', 2);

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
-- Table structure for table `question_papers`
--

CREATE TABLE `question_papers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `instructions` text DEFAULT NULL,
  `status` enum('draft','final') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `scholarships`
--

CREATE TABLE `scholarships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `award_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `class_batch_id` bigint(20) UNSIGNED NOT NULL,
  `admission_date` date DEFAULT NULL,
  `registration_number` varchar(255) NOT NULL,
  `roll_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `phone`, `dob`, `gender`, `class_batch_id`, `admission_date`, `registration_number`, `roll_number`, `created_at`, `updated_at`) VALUES
(1, 'Bilal', 'Mehar', 'studywork@gmail.com', '03464708401', '2025-09-27', 'Male', 1, '2025-09-20', '001', 'BATCH1-0001', '2025-09-12 23:40:01', '2025-09-13 13:29:57'),
(2, 'faze', 'Mehar', 'Devell899@gamil.com', '03418906799', '2025-08-31', 'Female', 4, '2025-09-16', '002', 'BATCH2-0002', '2025-09-12 23:41:40', '2025-09-13 13:28:28'),
(4, 'Qasim', 'Mehar', 'qasimwaqas@gmail', '03378051123', '2022-12-29', 'Male', 1, '2017-05-22', '003', 'BATCH4-0004', '2025-09-12 23:44:20', '2025-09-13 13:29:25');

-- --------------------------------------------------------

--
-- Table structure for table `student_promotions`
--

CREATE TABLE `student_promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `from_class_batch_id` bigint(20) UNSIGNED NOT NULL,
  `to_class_batch_id` bigint(20) UNSIGNED NOT NULL,
  `promotion_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_promotions`
--

INSERT INTO `student_promotions` (`id`, `student_id`, `from_class_batch_id`, `to_class_batch_id`, `promotion_date`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, '2024-11-28', 'CARONA', '2025-09-12 23:53:00', '2025-09-12 23:53:00'),
(2, 2, 2, 4, '2022-11-19', 'GOOD WORK', '2025-09-13 13:28:28', '2025-09-13 13:28:28'),
(4, 1, 4, 1, '2010-05-26', 'GOOD WORK', '2025-09-13 13:29:56', '2025-09-13 13:29:56');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `course_id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 1, 'MATH', '001', '2025-09-12 23:14:11', '2025-09-12 23:14:11'),
(2, 2, 'ENGLISH', '002', '2025-09-12 23:14:33', '2025-09-12 23:14:33'),
(3, 3, 'GRAPH', '003', '2025-09-12 23:14:48', '2025-09-12 23:14:48');

-- --------------------------------------------------------

--
-- Table structure for table `syllabuses`
--

CREATE TABLE `syllabuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `syllabuses`
--

INSERT INTO `syllabuses` (`id`, `subject_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'CHAP 1 LEARN', '2025-09-12 23:26:16', '2025-09-12 23:26:16'),
(3, 2, 'CHAP 4 LEARN', '2025-09-12 23:27:06', '2025-09-12 23:27:06'),
(4, 3, 'CHAP 6 LEARN', '2025-09-12 23:27:32', '2025-09-12 23:27:32');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `email`, `phone`, `qualification`, `designation`, `specialization`, `created_at`, `updated_at`) VALUES
(1, 'SIR AQIB', 'Devell899@gamil.com', '03464708401', 'Mphil', 'GUJRANWALA', 'ENGLISH', '2025-09-13 13:40:11', '2025-09-13 13:40:11'),
(2, 'SIR MAZAR', 'qasimwaqas@gmail', '03418906799', 'MSC', 'Lahore', 'URDU', '2025-09-13 13:41:20', '2025-09-13 13:41:20'),
(4, 'SIR ALI', 'qasimwaqas@gmail.com', '03378051123', 'MA', 'GUJRANWALA', 'CHEMISTRY', '2025-09-13 13:43:29', '2025-09-13 13:48:15');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_attendances`
--

CREATE TABLE `teacher_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','leave') NOT NULL DEFAULT 'present',
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_attendances`
--

INSERT INTO `teacher_attendances` (`id`, `teacher_id`, `date`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(4, 1, '2025-09-13', 'present', 'GOOD', '2025-09-13 13:48:37', '2025-09-13 13:48:53'),
(5, 2, '2025-09-13', 'absent', 'GOOD', '2025-09-13 13:48:37', '2025-09-13 13:48:37'),
(6, 4, '2025-09-13', 'leave', 'GOOD', '2025-09-13 13:48:37', '2025-09-13 13:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_leaves`
--

CREATE TABLE `teacher_leaves` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_leaves`
--

INSERT INTO `teacher_leaves` (`id`, `teacher_id`, `start_date`, `end_date`, `reason`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2016-07-08', '2016-10-20', 'illness', 'approved', '2025-09-13 13:54:38', '2025-09-13 13:54:42'),
(2, 2, '2021-07-20', '2022-10-28', 'JOB', 'rejected', '2025-09-13 13:55:28', '2025-09-13 13:55:32'),
(3, 4, '2023-09-23', '2025-12-25', 'illness', 'approved', '2025-09-13 13:56:36', '2025-09-13 13:56:38');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_salaries`
--

CREATE TABLE `teacher_salaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `basic_salary` decimal(10,2) NOT NULL,
  `allowances` decimal(10,2) NOT NULL DEFAULT 0.00,
  `deductions` decimal(10,2) NOT NULL DEFAULT 0.00,
  `net_salary` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_salaries`
--

INSERT INTO `teacher_salaries` (`id`, `teacher_id`, `basic_salary`, `allowances`, `deductions`, `net_salary`, `payment_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 50000.00, 26000.00, 10000.00, 66000.00, '2025-09-19', 'paid', '2025-09-13 13:57:45', '2025-09-13 13:58:36'),
(2, 2, 25000.00, 10000.00, 15000.00, 20000.00, '2025-10-21', 'paid', '2025-09-13 13:59:08', '2025-09-13 13:59:20'),
(4, 4, 35000.00, 20000.00, 10000.00, 45000.00, '2025-11-11', 'paid', '2025-09-13 14:00:32', '2025-09-13 14:00:35');

-- --------------------------------------------------------

--
-- Table structure for table `timetables`
--

CREATE TABLE `timetables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_batch_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `day` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timetables`
--

INSERT INTO `timetables` (`id`, `class_batch_id`, `subject_id`, `day`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Monday', '09:20:00', '10:20:00', '2025-09-12 23:20:51', '2025-09-12 23:20:51'),
(2, 2, 2, 'Wednesday', '10:20:00', '23:20:00', '2025-09-12 23:21:55', '2025-09-12 23:21:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_student_id_foreign` (`student_id`);

--
-- Indexes for table `class_batches`
--
ALTER TABLE `class_batches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_batches_course_id_foreign` (`course_id`);

--
-- Indexes for table `class_batch_teacher`
--
ALTER TABLE `class_batch_teacher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_batch_teacher_teacher_id_foreign` (`teacher_id`),
  ADD KEY `class_batch_teacher_class_batch_id_foreign` (`class_batch_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_code_unique` (`code`);

--
-- Indexes for table `discipline_records`
--
ALTER TABLE `discipline_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `discipline_records_student_id_foreign` (`student_id`);

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `discounts_student_id_foreign` (`student_id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exams_class_batch_id_foreign` (`class_batch_id`);

--
-- Indexes for table `fee_categories`
--
ALTER TABLE `fee_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fee_payments_student_id_foreign` (`student_id`),
  ADD KEY `fee_payments_fee_category_id_foreign` (`fee_category_id`);

--
-- Indexes for table `grading_scales`
--
ALTER TABLE `grading_scales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lesson_plans`
--
ALTER TABLE `lesson_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_plans_subject_id_foreign` (`subject_id`),
  ADD KEY `lesson_plans_syllabus_id_foreign` (`syllabus_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `question_papers`
--
ALTER TABLE `question_papers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_papers_exam_id_foreign` (`exam_id`);

--
-- Indexes for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarships_student_id_foreign` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_email_unique` (`email`),
  ADD UNIQUE KEY `students_registration_number_unique` (`registration_number`),
  ADD UNIQUE KEY `students_roll_number_unique` (`roll_number`),
  ADD KEY `students_class_batch_id_foreign` (`class_batch_id`);

--
-- Indexes for table `student_promotions`
--
ALTER TABLE `student_promotions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_promotions_student_id_foreign` (`student_id`),
  ADD KEY `student_promotions_from_class_batch_id_foreign` (`from_class_batch_id`),
  ADD KEY `student_promotions_to_class_batch_id_foreign` (`to_class_batch_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subjects_code_unique` (`code`),
  ADD KEY `subjects_course_id_foreign` (`course_id`);

--
-- Indexes for table `syllabuses`
--
ALTER TABLE `syllabuses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `syllabuses_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teachers_email_unique` (`email`);

--
-- Indexes for table `teacher_attendances`
--
ALTER TABLE `teacher_attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_attendances_teacher_id_date_unique` (`teacher_id`,`date`);

--
-- Indexes for table `teacher_leaves`
--
ALTER TABLE `teacher_leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_leaves_teacher_id_foreign` (`teacher_id`);

--
-- Indexes for table `teacher_salaries`
--
ALTER TABLE `teacher_salaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_salaries_teacher_id_foreign` (`teacher_id`);

--
-- Indexes for table `timetables`
--
ALTER TABLE `timetables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `timetables_class_batch_id_foreign` (`class_batch_id`),
  ADD KEY `timetables_subject_id_foreign` (`subject_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `class_batches`
--
ALTER TABLE `class_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `class_batch_teacher`
--
ALTER TABLE `class_batch_teacher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `discipline_records`
--
ALTER TABLE `discipline_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fee_categories`
--
ALTER TABLE `fee_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `fee_payments`
--
ALTER TABLE `fee_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `grading_scales`
--
ALTER TABLE `grading_scales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lesson_plans`
--
ALTER TABLE `lesson_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `question_papers`
--
ALTER TABLE `question_papers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `scholarships`
--
ALTER TABLE `scholarships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `student_promotions`
--
ALTER TABLE `student_promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `syllabuses`
--
ALTER TABLE `syllabuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teacher_attendances`
--
ALTER TABLE `teacher_attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `teacher_leaves`
--
ALTER TABLE `teacher_leaves`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teacher_salaries`
--
ALTER TABLE `teacher_salaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `timetables`
--
ALTER TABLE `timetables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_batches`
--
ALTER TABLE `class_batches`
  ADD CONSTRAINT `class_batches_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_batch_teacher`
--
ALTER TABLE `class_batch_teacher`
  ADD CONSTRAINT `class_batch_teacher_class_batch_id_foreign` FOREIGN KEY (`class_batch_id`) REFERENCES `class_batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_batch_teacher_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `discipline_records`
--
ALTER TABLE `discipline_records`
  ADD CONSTRAINT `discipline_records_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `discounts`
--
ALTER TABLE `discounts`
  ADD CONSTRAINT `discounts_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_class_batch_id_foreign` FOREIGN KEY (`class_batch_id`) REFERENCES `class_batches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD CONSTRAINT `fee_payments_fee_category_id_foreign` FOREIGN KEY (`fee_category_id`) REFERENCES `fee_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fee_payments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lesson_plans`
--
ALTER TABLE `lesson_plans`
  ADD CONSTRAINT `lesson_plans_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lesson_plans_syllabus_id_foreign` FOREIGN KEY (`syllabus_id`) REFERENCES `syllabuses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `question_papers`
--
ALTER TABLE `question_papers`
  ADD CONSTRAINT `question_papers_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD CONSTRAINT `scholarships_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_class_batch_id_foreign` FOREIGN KEY (`class_batch_id`) REFERENCES `class_batches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_promotions`
--
ALTER TABLE `student_promotions`
  ADD CONSTRAINT `student_promotions_from_class_batch_id_foreign` FOREIGN KEY (`from_class_batch_id`) REFERENCES `class_batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_promotions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_promotions_to_class_batch_id_foreign` FOREIGN KEY (`to_class_batch_id`) REFERENCES `class_batches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `syllabuses`
--
ALTER TABLE `syllabuses`
  ADD CONSTRAINT `syllabuses_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_attendances`
--
ALTER TABLE `teacher_attendances`
  ADD CONSTRAINT `teacher_attendances_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_leaves`
--
ALTER TABLE `teacher_leaves`
  ADD CONSTRAINT `teacher_leaves_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_salaries`
--
ALTER TABLE `teacher_salaries`
  ADD CONSTRAINT `teacher_salaries_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `timetables`
--
ALTER TABLE `timetables`
  ADD CONSTRAINT `timetables_class_batch_id_foreign` FOREIGN KEY (`class_batch_id`) REFERENCES `class_batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `timetables_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
