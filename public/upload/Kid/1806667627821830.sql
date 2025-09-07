-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2024 at 02:27 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nurseries`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_transports`
--

CREATE TABLE `add_transports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `relation` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `kid_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `join_date` date DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `adderss` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `image` varchar(255) DEFAULT 'upload/admin/admin.png',
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `phone_number`, `email`, `password`, `join_date`, `gender`, `adderss`, `birth_date`, `status`, `image`, `nursery_id`, `created_at`, `updated_at`) VALUES
(1, 'AlAmel', '0100025229889', 'Admin@Admin.com', '$2y$12$dUKy9kmIjialPWjwVs4MyOjbcuFNC8V1tx5F1dXD6ken4769rQ94m', NULL, NULL, NULL, NULL, 'inactive', 'upload/admin/admin.png', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18');

-- --------------------------------------------------------

--
-- Table structure for table `ad_parent_chats`
--

CREATE TABLE `ad_parent_chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `last_message` text DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ad_parent_messages`
--

CREATE TABLE `ad_parent_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `user_sent` int(10) UNSIGNED DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `ad_parent_chat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ad_teacher_chats`
--

CREATE TABLE `ad_teacher_chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `last_message` text DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ad_teacher_messages`
--

CREATE TABLE `ad_teacher_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `user_sent` int(10) UNSIGNED DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `ad_teacher_chat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `last_message` text DEFAULT NULL,
  `ad_teacher_chat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ad_parent_chat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tr_parent_chat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classrooms`
--

CREATE TABLE `classrooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `image` varchar(255) DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classrooms`
--

INSERT INTO `classrooms` (`id`, `name`, `status`, `image`, `nursery_id`, `created_at`, `updated_at`) VALUES
(1, 'kg1', 'active', 'upload/ClassRoom/1722335967_1721833381.png', 1, '2024-07-30 07:39:28', '2024-07-30 07:39:28'),
(2, 'Kg2', 'active', 'upload/ClassRoom/1722335997_1721833345.png', 1, '2024-07-30 07:39:57', '2024-07-30 07:39:57'),
(3, 'kg3', 'active', 'upload/ClassRoom/1722336063_1721551523.png', 1, '2024-07-30 07:41:03', '2024-07-30 07:41:03');

-- --------------------------------------------------------

--
-- Table structure for table `classroom_subject`
--

CREATE TABLE `classroom_subject` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `classroom_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classroom_subject`
--

INSERT INTO `classroom_subject` (`id`, `classroom_id`, `subject_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 2, 1, NULL, NULL),
(5, 2, 2, NULL, NULL),
(6, 3, 2, NULL, NULL),
(7, 3, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `classroom_teacher`
--

CREATE TABLE `classroom_teacher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `classroom_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `all_day` tinyint(1) NOT NULL DEFAULT 0,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `expense_date` date DEFAULT NULL,
  `amount` decimal(8,2) UNSIGNED DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `folder_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kid_id` bigint(20) UNSIGNED DEFAULT NULL,
  `filesize` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `folders`
--

CREATE TABLE `folders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_menus`
--

CREATE TABLE `food_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `Repeat` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`Repeat`)),
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `classroom_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery_media`
--

CREATE TABLE `gallery_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `gallery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `name`, `status`, `nursery_id`, `created_at`, `updated_at`) VALUES
(1, 'group 1', 'active', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18'),
(2, 'group 2', 'active', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18'),
(3, 'group 3', 'active', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18');

-- --------------------------------------------------------

--
-- Table structure for table `group_kid`
--

CREATE TABLE `group_kid` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `group_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `group_teacher`
--

CREATE TABLE `group_teacher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `group_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_types`
--

CREATE TABLE `invoice_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_types`
--

INSERT INTO `invoice_types` (`id`, `name`, `nursery_id`, `created_at`, `updated_at`) VALUES
(1, 'InvoiceType 1', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18'),
(2, 'InvoiceType 2', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18'),
(3, 'InvoiceType 3', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18');

-- --------------------------------------------------------

--
-- Table structure for table `kids`
--

CREATE TABLE `kids` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `image` varchar(255) NOT NULL DEFAULT 'upload/kid/kid.png',
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `blood_type` varchar(255) DEFAULT NULL,
  `allergies` varchar(255) DEFAULT NULL,
  `medication` varchar(255) DEFAULT NULL,
  `name_of_emergency` varchar(255) DEFAULT NULL,
  `number_of_emergency` varchar(255) DEFAULT NULL,
  `classroom_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kids`
--

INSERT INTO `kids` (`id`, `name`, `gender`, `religion`, `address`, `birth_date`, `image`, `status`, `blood_type`, `allergies`, `medication`, `name_of_emergency`, `number_of_emergency`, `classroom_id`, `parent_id`, `nursery_id`, `created_at`, `updated_at`) VALUES
(1, 'Kid 1', 'male', NULL, NULL, '2022-02-05', 'upload/kid/kid.png', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18');

-- --------------------------------------------------------

--
-- Table structure for table `kids_invoices`
--

CREATE TABLE `kids_invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(8,2) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `invoice_date` date DEFAULT NULL,
  `invoice_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kid_attendances`
--

CREATE TABLE `kid_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('Present','Absent','Holiday') NOT NULL DEFAULT 'Absent',
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kid_medications`
--

CREATE TABLE `kid_medications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `dosage` varchar(255) NOT NULL,
  `comment` text DEFAULT NULL,
  `Repeat` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`Repeat`)),
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kid_notes`
--

CREATE TABLE `kid_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text NOT NULL,
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('Free','NotFree') NOT NULL DEFAULT 'Free',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `food_menu_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '0000_00_00_000000_create_websockets_statistics_entries_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_04_21_091320_create_super_admins_table', 1),
(6, '2024_04_21_172226_create_nurseries_table', 1),
(7, '2024_04_22_091200_create_admins_table', 1),
(8, '2024_04_22_091332_create_teachers_table', 1),
(9, '2024_04_27_000000_create_parents_table', 1),
(10, '2024_04_28_134238_create_subjects_table', 1),
(11, '2024_05_01_080703_create_classrooms_table', 1),
(12, '2024_05_01_173621_create_groups_table', 1),
(13, '2024_05_02_160038_create_kids_table', 1),
(14, '2024_05_03_160027_create_classes_table', 1),
(15, '2024_05_19_121748_create_teacher_attendances_table', 1),
(16, '2024_05_23_103322_create_holidays_table', 1),
(17, '2024_05_23_131321_create_events_table', 1),
(18, '2024_05_27_065157_create_add_transports_table', 1),
(19, '2024_05_27_074322_create_permission_tables', 1),
(20, '2024_05_29_105018_create_folders_table', 1),
(21, '2024_05_29_105122_create_files_table', 1),
(22, '2024_05_29_110303_create_notes_table', 1),
(23, '2024_06_05_175007_create_kid_attendances_table', 1),
(24, '2024_06_08_153706_create_invoice_types_table', 1),
(25, '2024_06_08_153807_create_kids_invoices_table', 1),
(26, '2024_06_08_154117_create_kid_notes_table', 1),
(27, '2024_06_10_003417_create_classroom_teacher_table', 1),
(28, '2024_06_10_003906_create_group_teacher_table', 1),
(29, '2024_06_10_003951_create_subject_teacher_table', 1),
(30, '2024_06_11_093147_create_classroom_subject_table', 1),
(31, '2024_06_11_174229_create_teacher_notes_table', 1),
(32, '2024_06_11_181121_create_teacher_folders_table', 1),
(33, '2024_06_11_181131_create_teacher_files_table', 1),
(34, '2024_06_23_124326_create_leaves_table', 1),
(35, '2024_06_23_124407_create_teacher_leaves_table', 1),
(36, '2024_06_25_081504_create_group_kid_table', 1),
(37, '2024_06_30_093405_create_galleries_table', 1),
(38, '2024_06_30_093443_create_gallery_media_table', 1),
(39, '2024_07_03_065951_create_reports_table', 1),
(40, '2024_07_04_094609_create_food_menus_table', 1),
(41, '2024_07_04_094657_create_meals_table', 1),
(42, '2024_07_07_120646_create_kid_medications_table', 1),
(43, '2024_07_08_111414_create_expenses_table', 1),
(44, '2024_07_16_080435_create_notifications_table', 1),
(45, '2024_07_17_170955_create_tr_parent_chats_table', 1),
(46, '2024_07_17_180742_create_ad_teacher_chats_table', 1),
(47, '2024_07_17_180847_create_ad_parent_chats_table', 1),
(48, '2024_07_18_004750_create_ad_parent_messages_table', 1),
(49, '2024_07_18_004808_create_ad_teacher_messages_table', 1),
(50, '2024_07_18_171015_create_tr_parent_messages_table', 1),
(51, '2024_07_18_180858_create_chats_table', 1),
(52, '2024_07_22_124147_create_teacher_schedual_table', 1),
(53, '2024_07_25_094749_add_nursery_id_to_leaves_table', 1),
(54, '2024_07_28_130736_add_info_to_nurseries_table', 1),
(55, '2024_07_28_131208_create_policies_table', 1),
(56, '2024_07_28_131233_create_contact_us_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_permissions`
--

INSERT INTO `model_has_permissions` (`permission_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\Admin', 1),
(2, 'App\\Models\\Admin', 1),
(3, 'App\\Models\\Admin', 1),
(4, 'App\\Models\\Admin', 1),
(5, 'App\\Models\\Admin', 1),
(6, 'App\\Models\\Admin', 1),
(7, 'App\\Models\\Admin', 1),
(8, 'App\\Models\\Admin', 1),
(9, 'App\\Models\\Admin', 1),
(10, 'App\\Models\\Admin', 1),
(11, 'App\\Models\\Admin', 1),
(12, 'App\\Models\\Admin', 1),
(13, 'App\\Models\\Admin', 1),
(14, 'App\\Models\\Admin', 1),
(15, 'App\\Models\\Admin', 1),
(16, 'App\\Models\\Admin', 1),
(17, 'App\\Models\\Admin', 1),
(18, 'App\\Models\\Admin', 1),
(19, 'App\\Models\\Admin', 1),
(20, 'App\\Models\\Admin', 1),
(21, 'App\\Models\\Admin', 1),
(22, 'App\\Models\\Admin', 1),
(23, 'App\\Models\\Admin', 1),
(24, 'App\\Models\\Admin', 1),
(25, 'App\\Models\\Admin', 1),
(26, 'App\\Models\\Admin', 1);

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
(2, 'App\\Models\\Admin', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text NOT NULL,
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `folder_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message` text DEFAULT NULL,
  `type` enum('teacher','parent') NOT NULL,
  `S_Date` date DEFAULT NULL,
  `E_Date` date DEFAULT NULL,
  `Stime` time DEFAULT NULL,
  `Etime` time DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nurseries`
--

CREATE TABLE `nurseries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `packages` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `payment_status` enum('paid','unpaid') NOT NULL DEFAULT 'paid',
  `image` varchar(255) DEFAULT 'upload/nursery/nursery.png',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `land_line` varchar(255) DEFAULT NULL,
  `adderss` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nurseries`
--

INSERT INTO `nurseries` (`id`, `name`, `phone_number`, `password`, `email`, `packages`, `status`, `payment_status`, `image`, `created_at`, `updated_at`, `land_line`, `adderss`, `facebook_link`) VALUES
(1, 'AlAmel', '0100025229889', '123456', 'Admin@Admin.com', 'duigy', 'inactive', 'paid', 'upload/nursery/nursery.png', '2024-07-30 07:33:17', '2024-07-30 07:33:17', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `mother_name` varchar(255) DEFAULT NULL,
  `father_phone_number` varchar(255) NOT NULL,
  `mother_phone_number` varchar(255) DEFAULT NULL,
  `father_email` varchar(255) DEFAULT NULL,
  `mother_email` varchar(255) DEFAULT NULL,
  `pickup_phone_number` varchar(255) DEFAULT NULL,
  `pickup_name` varchar(255) DEFAULT NULL,
  `pickup_relation` varchar(255) DEFAULT NULL,
  `pickup_email` varchar(255) DEFAULT NULL,
  `adderss` varchar(255) DEFAULT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `is_verified` int(10) UNSIGNED DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','unactive') NOT NULL DEFAULT 'active',
  `image` varchar(255) DEFAULT 'upload/parent/parent.png',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 'access teacher', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19'),
(2, 'add teacher', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19'),
(3, 'edit teacher', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19'),
(4, 'delete teacher', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19'),
(5, 'access role', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(6, 'add role', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(7, 'edit role', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(8, 'delete role', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(9, 'access kid', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(10, 'add kid', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(11, 'edit kid', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(12, 'delete kid', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(13, 'access parent', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(14, 'add parent', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(15, 'edit parent', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(16, 'delete parent', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(17, 'add Gallery', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(18, 'delete Gallery', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(19, 'access Gallery', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(20, 'edit Gallery', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(21, 'access report', 'admin', '2024-07-30 07:33:20', '2024-07-30 07:33:20'),
(22, 'add menu', 'admin', '2024-07-30 07:33:21', '2024-07-30 07:33:21'),
(23, 'delete menu', 'admin', '2024-07-30 07:33:21', '2024-07-30 07:33:21'),
(24, 'access menu', 'admin', '2024-07-30 07:33:21', '2024-07-30 07:33:21'),
(25, 'edit menu', 'admin', '2024-07-30 07:33:21', '2024-07-30 07:33:21'),
(26, 'access chat', 'admin', '2024-07-30 07:33:21', '2024-07-30 07:33:21');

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

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Teacher', 1, 'teacher-token', '4fb91f91fc7b76ea72f6645905d26b346becbeb98bd7fc628dcb3ca9164c891d', '[\"role:teacher\"]', '2024-07-30 08:49:17', NULL, '2024-07-30 08:42:46', '2024-07-30 08:49:17');

-- --------------------------------------------------------

--
-- Table structure for table `policies`
--

CREATE TABLE `policies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT 'text',
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kid_id` bigint(20) UNSIGNED NOT NULL,
  `activity` enum('Extremely Active','Lightly Active','Moderately Active') DEFAULT NULL,
  `food_management` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`food_management`)),
  `nap_from` time DEFAULT NULL,
  `nap_to` time DEFAULT NULL,
  `toilet_type` enum('Stool','Urine') DEFAULT NULL,
  `toilet_from` time DEFAULT NULL,
  `toilet_to` time DEFAULT NULL,
  `Comments` text DEFAULT NULL,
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
(1, 'Assistant', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19'),
(2, 'SuperAdmin', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19'),
(3, 'Admin', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19'),
(4, 'Accountant', 'admin', '2024-07-30 07:33:19', '2024-07-30 07:33:19');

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
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `status`, `nursery_id`, `created_at`, `updated_at`) VALUES
(1, 'subject 1', 'active', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18'),
(2, 'subject 2', 'active', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18'),
(3, 'subject 3', 'active', 1, '2024-07-30 07:33:18', '2024-07-30 07:33:18');

-- --------------------------------------------------------

--
-- Table structure for table `subject_teacher`
--

CREATE TABLE `subject_teacher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `super_admins`
--

CREATE TABLE `super_admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `super_admins`
--

INSERT INTO `super_admins` (`id`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'SuperAdmin@SuperAdmin.com', '$2y$12$9UYY3iEPLxhwxtgLHc6IjutTE4NU4ICvHaXznRTTYtLVlIcS8D33e', '2024-07-30 07:33:17', '2024-07-30 07:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `gender` varchar(255) NOT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT 'upload/teacher/teacher.png',
  `adderss` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `is_verified` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `phone_number`, `email`, `join_date`, `gender`, `nursery_id`, `image`, `adderss`, `birth_date`, `verification_code`, `is_verified`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Teacher1', '01022458488547', 'Teacher1@Teacher.com', NULL, 'male', 1, 'upload/teacher/teacher.png', NULL, '2026-06-07', NULL, 1, 'active', '2024-07-30 07:37:41', '2024-07-30 08:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_attendances`
--

CREATE TABLE `teacher_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `late` enum('yes','no') NOT NULL DEFAULT 'no',
  `half_day` enum('yes','no') NOT NULL DEFAULT 'no',
  `type` enum('Present','Absent','Holiday','OnLeave') NOT NULL DEFAULT 'Absent',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_files`
--

CREATE TABLE `teacher_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `folder_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `filesize` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_folders`
--

CREATE TABLE `teacher_folders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_leaves`
--

CREATE TABLE `teacher_leaves` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `leave_id` bigint(20) UNSIGNED NOT NULL,
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `action` enum('Approved','Rejected') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_notes`
--

CREATE TABLE `teacher_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_schedual`
--

CREATE TABLE `teacher_schedual` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `classroom_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `set_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_schedual`
--

INSERT INTO `teacher_schedual` (`id`, `teacher_id`, `classroom_id`, `subject_id`, `set_date`, `start_time`, `end_time`, `nursery_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2024-07-30', '08:00:00', '09:00:00', 1, NULL, NULL),
(2, 1, 2, 1, '2024-07-30', '10:00:00', '11:00:00', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tr_parent_chats`
--

CREATE TABLE `tr_parent_chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `last_message` text DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED NOT NULL,
  `nursery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tr_parent_messages`
--

CREATE TABLE `tr_parent_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `user_sent` int(10) UNSIGNED DEFAULT NULL,
  `is_teacher` tinyint(1) DEFAULT 0,
  `tr_parent_chat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `websockets_statistics_entries`
--

CREATE TABLE `websockets_statistics_entries` (
  `id` int(10) UNSIGNED NOT NULL,
  `app_id` varchar(255) NOT NULL,
  `peak_connection_count` int(11) NOT NULL,
  `websocket_message_count` int(11) NOT NULL,
  `api_message_count` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_transports`
--
ALTER TABLE `add_transports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `add_transports_kid_id_foreign` (`kid_id`),
  ADD KEY `add_transports_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `ad_parent_chats`
--
ALTER TABLE `ad_parent_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ad_parent_chats_parent_id_foreign` (`parent_id`),
  ADD KEY `ad_parent_chats_admin_id_foreign` (`admin_id`),
  ADD KEY `ad_parent_chats_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `ad_parent_messages`
--
ALTER TABLE `ad_parent_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ad_parent_messages_ad_parent_chat_id_foreign` (`ad_parent_chat_id`);

--
-- Indexes for table `ad_teacher_chats`
--
ALTER TABLE `ad_teacher_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ad_teacher_chats_teacher_id_foreign` (`teacher_id`),
  ADD KEY `ad_teacher_chats_admin_id_foreign` (`admin_id`),
  ADD KEY `ad_teacher_chats_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `ad_teacher_messages`
--
ALTER TABLE `ad_teacher_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ad_teacher_messages_ad_teacher_chat_id_foreign` (`ad_teacher_chat_id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chats_ad_teacher_chat_id_foreign` (`ad_teacher_chat_id`),
  ADD KEY `chats_ad_parent_chat_id_foreign` (`ad_parent_chat_id`),
  ADD KEY `chats_tr_parent_chat_id_foreign` (`tr_parent_chat_id`),
  ADD KEY `chats_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classes_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classrooms_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `classroom_subject`
--
ALTER TABLE `classroom_subject`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classroom_subject_classroom_id_foreign` (`classroom_id`),
  ADD KEY `classroom_subject_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `classroom_teacher`
--
ALTER TABLE `classroom_teacher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classroom_teacher_teacher_id_foreign` (`teacher_id`),
  ADD KEY `classroom_teacher_classroom_id_foreign` (`classroom_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_us_parent_id_foreign` (`parent_id`),
  ADD KEY `contact_us_teacher_id_foreign` (`teacher_id`),
  ADD KEY `contact_us_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expenses_employee_id_foreign` (`employee_id`),
  ADD KEY `expenses_teacher_id_foreign` (`teacher_id`),
  ADD KEY `expenses_nursery_id_foreign` (`nursery_id`),
  ADD KEY `expenses_invoice_type_id_foreign` (`invoice_type_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `files_folder_id_foreign` (`folder_id`),
  ADD KEY `files_kid_id_foreign` (`kid_id`);

--
-- Indexes for table `folders`
--
ALTER TABLE `folders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `folders_kid_id_foreign` (`kid_id`);

--
-- Indexes for table `food_menus`
--
ALTER TABLE `food_menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_menus_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `galleries_classroom_id_foreign` (`classroom_id`),
  ADD KEY `galleries_teacher_id_foreign` (`teacher_id`),
  ADD KEY `galleries_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `gallery_media`
--
ALTER TABLE `gallery_media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_media_gallery_id_foreign` (`gallery_id`),
  ADD KEY `gallery_media_teacher_id_foreign` (`teacher_id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `groups_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `group_kid`
--
ALTER TABLE `group_kid`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_kid_kid_id_foreign` (`kid_id`),
  ADD KEY `group_kid_group_id_foreign` (`group_id`);

--
-- Indexes for table `group_teacher`
--
ALTER TABLE `group_teacher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_teacher_teacher_id_foreign` (`teacher_id`),
  ADD KEY `group_teacher_group_id_foreign` (`group_id`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`),
  ADD KEY `holidays_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `invoice_types`
--
ALTER TABLE `invoice_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_types_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `kids`
--
ALTER TABLE `kids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kids_classroom_id_foreign` (`classroom_id`),
  ADD KEY `kids_parent_id_foreign` (`parent_id`),
  ADD KEY `kids_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `kids_invoices`
--
ALTER TABLE `kids_invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kids_invoices_invoice_type_id_foreign` (`invoice_type_id`),
  ADD KEY `kids_invoices_kid_id_foreign` (`kid_id`),
  ADD KEY `kids_invoices_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `kid_attendances`
--
ALTER TABLE `kid_attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kid_attendances_kid_id_foreign` (`kid_id`);

--
-- Indexes for table `kid_medications`
--
ALTER TABLE `kid_medications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kid_medications_kid_id_foreign` (`kid_id`),
  ADD KEY `kid_medications_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `kid_notes`
--
ALTER TABLE `kid_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kid_notes_kid_id_foreign` (`kid_id`),
  ADD KEY `kid_notes_teacher_id_foreign` (`teacher_id`),
  ADD KEY `kid_notes_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leaves_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meals_food_menu_id_foreign` (`food_menu_id`);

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
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notes_kid_id_foreign` (`kid_id`),
  ADD KEY `notes_teacher_id_foreign` (`teacher_id`),
  ADD KEY `notes_admin_id_foreign` (`admin_id`),
  ADD KEY `notes_folder_id_foreign` (`folder_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `nurseries`
--
ALTER TABLE `nurseries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nurseries_email_unique` (`email`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parents_nursery_id_foreign` (`nursery_id`);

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
-- Indexes for table `policies`
--
ALTER TABLE `policies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `policies_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_kid_id_foreign` (`kid_id`);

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
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subjects_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject_teacher_teacher_id_foreign` (`teacher_id`),
  ADD KEY `subject_teacher_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `super_admins_email_unique` (`email`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teachers_phone_number_unique` (`phone_number`),
  ADD UNIQUE KEY `teachers_email_unique` (`email`),
  ADD KEY `teachers_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `teacher_attendances`
--
ALTER TABLE `teacher_attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_attendances_teacher_id_foreign` (`teacher_id`);

--
-- Indexes for table `teacher_files`
--
ALTER TABLE `teacher_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_files_folder_id_foreign` (`folder_id`),
  ADD KEY `teacher_files_teacher_id_foreign` (`teacher_id`);

--
-- Indexes for table `teacher_folders`
--
ALTER TABLE `teacher_folders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_folders_teacher_id_foreign` (`teacher_id`);

--
-- Indexes for table `teacher_leaves`
--
ALTER TABLE `teacher_leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_leaves_teacher_id_foreign` (`teacher_id`),
  ADD KEY `teacher_leaves_leave_id_foreign` (`leave_id`);

--
-- Indexes for table `teacher_notes`
--
ALTER TABLE `teacher_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_notes_teacher_id_foreign` (`teacher_id`),
  ADD KEY `teacher_notes_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `teacher_schedual`
--
ALTER TABLE `teacher_schedual`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_schedual_teacher_id_foreign` (`teacher_id`),
  ADD KEY `teacher_schedual_classroom_id_foreign` (`classroom_id`),
  ADD KEY `teacher_schedual_subject_id_foreign` (`subject_id`),
  ADD KEY `teacher_schedual_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `tr_parent_chats`
--
ALTER TABLE `tr_parent_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tr_parent_chats_teacher_id_foreign` (`teacher_id`),
  ADD KEY `tr_parent_chats_parent_id_foreign` (`parent_id`),
  ADD KEY `tr_parent_chats_nursery_id_foreign` (`nursery_id`);

--
-- Indexes for table `tr_parent_messages`
--
ALTER TABLE `tr_parent_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tr_parent_messages_tr_parent_chat_id_foreign` (`tr_parent_chat_id`);

--
-- Indexes for table `websockets_statistics_entries`
--
ALTER TABLE `websockets_statistics_entries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_transports`
--
ALTER TABLE `add_transports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ad_parent_chats`
--
ALTER TABLE `ad_parent_chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ad_parent_messages`
--
ALTER TABLE `ad_parent_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ad_teacher_chats`
--
ALTER TABLE `ad_teacher_chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ad_teacher_messages`
--
ALTER TABLE `ad_teacher_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `classroom_subject`
--
ALTER TABLE `classroom_subject`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `classroom_teacher`
--
ALTER TABLE `classroom_teacher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `folders`
--
ALTER TABLE `folders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_menus`
--
ALTER TABLE `food_menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery_media`
--
ALTER TABLE `gallery_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `group_kid`
--
ALTER TABLE `group_kid`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `group_teacher`
--
ALTER TABLE `group_teacher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_types`
--
ALTER TABLE `invoice_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kids`
--
ALTER TABLE `kids`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kids_invoices`
--
ALTER TABLE `kids_invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kid_attendances`
--
ALTER TABLE `kid_attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kid_medications`
--
ALTER TABLE `kid_medications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kid_notes`
--
ALTER TABLE `kid_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nurseries`
--
ALTER TABLE `nurseries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `policies`
--
ALTER TABLE `policies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `super_admins`
--
ALTER TABLE `super_admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teacher_attendances`
--
ALTER TABLE `teacher_attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_files`
--
ALTER TABLE `teacher_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_folders`
--
ALTER TABLE `teacher_folders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_leaves`
--
ALTER TABLE `teacher_leaves`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_notes`
--
ALTER TABLE `teacher_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_schedual`
--
ALTER TABLE `teacher_schedual`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tr_parent_chats`
--
ALTER TABLE `tr_parent_chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tr_parent_messages`
--
ALTER TABLE `tr_parent_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `websockets_statistics_entries`
--
ALTER TABLE `websockets_statistics_entries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `add_transports`
--
ALTER TABLE `add_transports`
  ADD CONSTRAINT `add_transports_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `add_transports_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ad_parent_chats`
--
ALTER TABLE `ad_parent_chats`
  ADD CONSTRAINT `ad_parent_chats_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ad_parent_chats_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ad_parent_chats_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ad_parent_messages`
--
ALTER TABLE `ad_parent_messages`
  ADD CONSTRAINT `ad_parent_messages_ad_parent_chat_id_foreign` FOREIGN KEY (`ad_parent_chat_id`) REFERENCES `ad_parent_chats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ad_teacher_chats`
--
ALTER TABLE `ad_teacher_chats`
  ADD CONSTRAINT `ad_teacher_chats_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ad_teacher_chats_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ad_teacher_chats_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ad_teacher_messages`
--
ALTER TABLE `ad_teacher_messages`
  ADD CONSTRAINT `ad_teacher_messages_ad_teacher_chat_id_foreign` FOREIGN KEY (`ad_teacher_chat_id`) REFERENCES `ad_teacher_chats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chats`
--
ALTER TABLE `chats`
  ADD CONSTRAINT `chats_ad_parent_chat_id_foreign` FOREIGN KEY (`ad_parent_chat_id`) REFERENCES `ad_parent_chats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chats_ad_teacher_chat_id_foreign` FOREIGN KEY (`ad_teacher_chat_id`) REFERENCES `ad_teacher_chats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chats_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chats_tr_parent_chat_id_foreign` FOREIGN KEY (`tr_parent_chat_id`) REFERENCES `tr_parent_chats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD CONSTRAINT `classrooms_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classroom_subject`
--
ALTER TABLE `classroom_subject`
  ADD CONSTRAINT `classroom_subject_classroom_id_foreign` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `classroom_subject_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classroom_teacher`
--
ALTER TABLE `classroom_teacher`
  ADD CONSTRAINT `classroom_teacher_classroom_id_foreign` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `classroom_teacher_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD CONSTRAINT `contact_us_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contact_us_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contact_us_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expenses_invoice_type_id_foreign` FOREIGN KEY (`invoice_type_id`) REFERENCES `invoice_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expenses_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expenses_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `files`
--
ALTER TABLE `files`
  ADD CONSTRAINT `files_folder_id_foreign` FOREIGN KEY (`folder_id`) REFERENCES `folders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `files_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `folders`
--
ALTER TABLE `folders`
  ADD CONSTRAINT `folders_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_menus`
--
ALTER TABLE `food_menus`
  ADD CONSTRAINT `food_menus_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `galleries`
--
ALTER TABLE `galleries`
  ADD CONSTRAINT `galleries_classroom_id_foreign` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `galleries_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `galleries_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `gallery_media`
--
ALTER TABLE `gallery_media`
  ADD CONSTRAINT `gallery_media_gallery_id_foreign` FOREIGN KEY (`gallery_id`) REFERENCES `galleries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gallery_media_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `groups_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `group_kid`
--
ALTER TABLE `group_kid`
  ADD CONSTRAINT `group_kid_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `group_kid_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `group_teacher`
--
ALTER TABLE `group_teacher`
  ADD CONSTRAINT `group_teacher_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `group_teacher_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `holidays`
--
ALTER TABLE `holidays`
  ADD CONSTRAINT `holidays_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoice_types`
--
ALTER TABLE `invoice_types`
  ADD CONSTRAINT `invoice_types_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kids`
--
ALTER TABLE `kids`
  ADD CONSTRAINT `kids_classroom_id_foreign` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kids_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kids_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kids_invoices`
--
ALTER TABLE `kids_invoices`
  ADD CONSTRAINT `kids_invoices_invoice_type_id_foreign` FOREIGN KEY (`invoice_type_id`) REFERENCES `invoice_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kids_invoices_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kids_invoices_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kid_attendances`
--
ALTER TABLE `kid_attendances`
  ADD CONSTRAINT `kid_attendances_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kid_medications`
--
ALTER TABLE `kid_medications`
  ADD CONSTRAINT `kid_medications_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kid_medications_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kid_notes`
--
ALTER TABLE `kid_notes`
  ADD CONSTRAINT `kid_notes_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kid_notes_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kid_notes_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `leaves_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meals`
--
ALTER TABLE `meals`
  ADD CONSTRAINT `meals_food_menu_id_foreign` FOREIGN KEY (`food_menu_id`) REFERENCES `food_menus` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notes_folder_id_foreign` FOREIGN KEY (`folder_id`) REFERENCES `folders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notes_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notes_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `parents_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `policies`
--
ALTER TABLE `policies`
  ADD CONSTRAINT `policies_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_kid_id_foreign` FOREIGN KEY (`kid_id`) REFERENCES `kids` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  ADD CONSTRAINT `subject_teacher_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subject_teacher_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_attendances`
--
ALTER TABLE `teacher_attendances`
  ADD CONSTRAINT `teacher_attendances_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_files`
--
ALTER TABLE `teacher_files`
  ADD CONSTRAINT `teacher_files_folder_id_foreign` FOREIGN KEY (`folder_id`) REFERENCES `teacher_folders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_files_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_folders`
--
ALTER TABLE `teacher_folders`
  ADD CONSTRAINT `teacher_folders_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_leaves`
--
ALTER TABLE `teacher_leaves`
  ADD CONSTRAINT `teacher_leaves_leave_id_foreign` FOREIGN KEY (`leave_id`) REFERENCES `leaves` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_leaves_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_notes`
--
ALTER TABLE `teacher_notes`
  ADD CONSTRAINT `teacher_notes_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_notes_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_schedual`
--
ALTER TABLE `teacher_schedual`
  ADD CONSTRAINT `teacher_schedual_classroom_id_foreign` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_schedual_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_schedual_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_schedual_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tr_parent_chats`
--
ALTER TABLE `tr_parent_chats`
  ADD CONSTRAINT `tr_parent_chats_nursery_id_foreign` FOREIGN KEY (`nursery_id`) REFERENCES `nurseries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tr_parent_chats_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tr_parent_chats_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tr_parent_messages`
--
ALTER TABLE `tr_parent_messages`
  ADD CONSTRAINT `tr_parent_messages_tr_parent_chat_id_foreign` FOREIGN KEY (`tr_parent_chat_id`) REFERENCES `tr_parent_chats` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
