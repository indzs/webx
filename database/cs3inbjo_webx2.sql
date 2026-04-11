-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 11, 2026 at 01:33 PM
-- Server version: 5.7.23-23
-- PHP Version: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cs3inbjo_webx2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `username`, `email_verified_at`, `image`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admins', 'admin@site.com', 'admin', NULL, '669225b7c1fcb1720853943.png', '$2y$12$jd/HuCPKA4sk0cxRvmrMH.Ogs.sOa3tewMMnbEnUPC/QXL9jUYfJq', 'VTSVsk8uTTWtbT41tbl5HqqmaowJltsMKEgMZyj2epE5KBIfGezje23h57y8', NULL, '2026-02-05 05:56:45');

-- --------------------------------------------------------

--
-- Table structure for table `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `click_url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_resets`
--

CREATE TABLE `admin_password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ads_pop_ups`
--

CREATE TABLE `ads_pop_ups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ads_pop_ups`
--

INSERT INTO `ads_pop_ups` (`id`, `image`, `url`, `status`, `created_at`, `updated_at`) VALUES
(1, '64eb24bfa37b11693131967.jpg', 'https://www.remove.bg/', 1, '2023-08-22 16:58:05', '2024-07-13 00:49:09'),
(2, '64eb24cb986931693131979.jpg', 'https://www.remove.bg/', 1, '2023-08-22 18:31:09', '2023-08-27 18:56:19');

-- --------------------------------------------------------

--
-- Table structure for table `ad_mobs`
--

CREATE TABLE `ad_mobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `banner_ads_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interstitial_unit_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ad_mobs`
--

INSERT INTO `ad_mobs` (`id`, `banner_ads_id`, `interstitial_unit_id`, `created_at`, `updated_at`) VALUES
(1, '--------------------', '-------------------', '2023-08-22 16:59:06', '2024-07-13 00:49:21');

-- --------------------------------------------------------

--
-- Table structure for table `device_tokens`
--

CREATE TABLE `device_tokens` (
  `id` bigint(20) NOT NULL,
  `from_api` tinyint(1) NOT NULL DEFAULT '0',
  `is_app` tinyint(1) NOT NULL DEFAULT '0',
  `token` text,
  `imei` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `domains`
--

CREATE TABLE `domains` (
  `id` int(10) UNSIGNED NOT NULL,
  `domain` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `drawers`
--

CREATE TABLE `drawers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drawers`
--

INSERT INTO `drawers` (`id`, `name`, `icon`, `url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Dashboard', '64edb12c8dabd1693298988.png', 'https://www.w3schools.com/', 1, '2023-08-22 16:57:15', '2024-07-13 00:37:53'),
(2, 'Explore', '64eaef19e6add1693118233.png', 'https://m3.material.io/', 1, '2023-08-22 17:39:41', '2023-08-27 16:00:43'),
(3, 'Events', '64eaef50932101693118288.png', 'https://allevents.in/dhaka', 0, '2023-08-24 20:30:55', '2023-08-27 15:18:58'),
(4, 'Customer Service', '64edb23580b521693299253.png', 'https://www.grameenphone.com/personal/customer-service', 1, '2023-08-26 19:12:53', '2023-08-29 16:24:13'),
(5, 'Contact Us', '64edb3ec2c3e41693299692.png', 'https://www.realme.govt.nz/contact-us/', 1, '2023-08-27 15:11:43', '2023-08-29 16:31:32'),
(6, 'Ahmed Mason', '669220fa95b511720852730.jpg', 'https://www.jaliwerixenym.org.au', 1, '2024-07-13 00:38:50', '2024-07-13 00:38:50');

-- --------------------------------------------------------

--
-- Table structure for table `floating_buttons`
--

CREATE TABLE `floating_buttons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `floating_buttons`
--

INSERT INTO `floating_buttons` (`id`, `title`, `icon`, `url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Maps', '64eaea1f07e2c1693116959.png', 'https://www.google.com/maps', 1, '2023-08-22 16:57:00', '2023-08-27 14:51:41'),
(2, 'Message', '64eaeb02d764c1693117186.png', 'https://web.whatsapp.com/', 1, '2023-08-22 17:47:20', '2023-08-27 14:50:55'),
(3, 'Search', '64ed8d1b11c401693289755.png', 'https://www.google.com/webhp', 1, '2023-08-24 20:34:49', '2023-08-29 03:45:55');

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_from` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_from_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_template` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_color` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_color` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `global_shortcodes` text COLLATE utf8mb4_unicode_ci,
  `multi_language` tinyint(1) NOT NULL DEFAULT '1',
  `system_customized` tinyint(1) NOT NULL DEFAULT '0',
  `paginate_number` int(11) NOT NULL DEFAULT '0',
  `web_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pn` tinyint(1) NOT NULL DEFAULT '1',
  `push_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firebase_config` text COLLATE utf8mb4_unicode_ci,
  `push_config_server` text COLLATE utf8mb4_unicode_ci,
  `on_board_screen` tinyint(1) NOT NULL DEFAULT '1',
  `active_on_board_screen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active_loader` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_code` tinyint(1) NOT NULL DEFAULT '1',
  `ba_ads` tinyint(1) DEFAULT '1',
  `int_ads` tinyint(1) NOT NULL DEFAULT '1',
  `pop_ads` tinyint(1) NOT NULL DEFAULT '1',
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_share_status` tinyint(1) NOT NULL DEFAULT '1',
  `about_description` text COLLATE utf8mb4_unicode_ci,
  `nav_status` tinyint(1) NOT NULL DEFAULT '1',
  `dw_status` tinyint(1) NOT NULL DEFAULT '1',
  `in_app_message` tinyint(1) NOT NULL DEFAULT '1',
  `available_version` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `site_name`, `email_from`, `email_from_name`, `push_template`, `base_color`, `secondary_color`, `global_shortcodes`, `multi_language`, `system_customized`, `paginate_number`, `web_url`, `pn`, `push_title`, `firebase_config`, `push_config_server`, `on_board_screen`, `active_on_board_screen`, `active_loader`, `qr_code`, `ba_ads`, `int_ads`, `pop_ads`, `link`, `link_share_status`, `about_description`, `nav_status`, `dw_status`, `in_app_message`, `available_version`, `created_at`, `updated_at`) VALUES
(1, 'indzs', 'info@viserlab.com', NULL, NULL, '1C3A6F', 'c6c6eb', '{\n    \"site_name\":\"Name of your site\"\n}', 1, 0, 20, 'https://indzs.com/', 1, NULL, NULL, 'AAAAwDtGEPI:APA91bFlIgp75-kd_ynHUxQ0MZzgAPbf1b7cmclcFXTIbhj6D_FK5auQzZqCpGso8YbIVihiUpDV_EIF7DRMBP3Tfmm6EjlLEn-T7RZV_1gaZdd0qNcqId9Wr4H7T_shVRWEetuaJB5k', 1, 'thirdscreen', 'pianowave', 1, 1, 1, 1, 'https://indzs.com/', 1, 'As a leading provider of digital solutions, ViserLab specializes in a wide range of services to help businesses thrive in the ever-changing digital landscape.\r\n\r\nViserLab offers a comprehensive range of digital services to fuel your success. From web application development and mobile application development to UI/UX design, domain and hosting services, digital marketing, and tech consultancy, we cover all aspects of your digital journey.\r\n\r\nOur team of skilled professionals combines technical expertise and industry insights to deliver exceptional results in these areas. Whether you need a powerful web application, a user-friendly mobile app, captivating UI/UX design, reliable domain and hosting solutions, effective digital marketing strategies, or expert tech consultancy, ViserLab is your trusted partner.\r\n\r\n Our team of skilled professionals combines technical expertise and industry insights to deliver exceptional results in these areas. Whether you need a powerful web application, a user-friendly mobile app, captivating UI/UX design, reliable domain and hosting solutions, effective digital marketing strategies, or expert tech consultancy, ViserLab is your trusted partner.\r\n\r\nAs a leading provider of digital solutions, ViserLab specializes in a wide range of services to help businesses thrive in the ever-changing digital landscape.\r\n\r\n\r\nAs a leading provider of digital solutions, ViserLab specializes in a wide range of services to help businesses thrive in the ever-changing digital landscape.\r\n\r\nViserLab offers a comprehensive range of digital services to fuel your success. From web application development and mobile application development to UI/UX design, domain and hosting services, digital marketing, and tech consultancy, we cover all aspects of your digital journey.\r\n\r\nOur team of skilled professionals combines technical expertise and industry insights to deliver exceptional results in these areas. Whether you need a powerful web application, a user-friendly mobile app, captivating UI/UX design, reliable domain and hosting solutions, effective digital marketing strategies, or expert tech consultancy, ViserLab is your trusted partner.\r\n\r\n Our team of skilled professionals combines technical expertise and industry insights to deliver exceptional results in these areas. Whether you need a powerful web application, a user-friendly mobile app, captivating UI/UX design, reliable domain and hosting solutions, effective digital marketing strategies, or expert tech consultancy, ViserLab is your trusted partner.\r\n\r\nAs a leading provider of digital solutions, ViserLab specializes in a wide range of services to help businesses thrive in the ever-changing digital landscape.', 1, 1, 1, '2.0.1', NULL, '2026-02-06 04:50:40');

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: not default language, 1: default language',
  `image` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `name`, `code`, `is_default`, `image`, `created_at`, `updated_at`) VALUES
(1, 'English', 'en', 1, '669225a2b69031720853922.png', '2020-07-06 03:47:55', '2024-07-13 00:58:42');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_09_15_000010_create_tenants_table', 1),
(2, '2025_10_28_081634_create_tenant_domains_table', 1),
(3, '2025_11_07_064211_create_tenant_subscriptions_table', 1),
(4, '2019_09_15_000020_create_domains_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `navbars`
--

CREATE TABLE `navbars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `navbars`
--

INSERT INTO `navbars` (`id`, `title`, `icon`, `url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Home', '64e47754b328c1692694356.png', 'https://viserlab.com', 1, '2023-08-22 16:56:37', '2024-07-13 00:37:40'),
(2, 'Category', '64eae7a19231f1693116321.png', 'https://www.remove.bg', 1, '2023-08-22 17:23:23', '2023-08-29 16:10:28'),
(3, 'Favorite', '64e47793ae62e1692694419.png', 'https://www.pinterest.com/#top', 1, '2023-08-22 17:23:39', '2023-08-27 16:07:30'),
(4, 'Account', '64eae7bbf18381693116347.png', 'https://www.remove.bg', 1, '2023-08-27 14:35:47', '2023-08-29 16:10:45');

-- --------------------------------------------------------

--
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_from` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_token` text COLLATE utf8mb4_unicode_ci,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `notification_type` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_templates`
--

CREATE TABLE `notification_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `act` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_body` text COLLATE utf8mb4_unicode_ci,
  `shortcodes` text COLLATE utf8mb4_unicode_ci,
  `push_status` tinyint(1) NOT NULL DEFAULT '0',
  `email_status` tinyint(1) NOT NULL DEFAULT '1',
  `sms_status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_templates`
--

INSERT INTO `notification_templates` (`id`, `act`, `name`, `subject`, `push_title`, `push_body`, `shortcodes`, `push_status`, `email_status`, `sms_status`, `created_at`, `updated_at`) VALUES
(1, 'PUSH_NOTIFICATION', 'Push Notification Template', '{{title}}', '{{title}}', '{{message}}', '{\"title\":\"Item Title\",\"message\":\"Message\"}', 1, 0, 0, '2019-09-14 13:14:22', '2024-07-13 00:47:56');

-- --------------------------------------------------------

--
-- Table structure for table `on_board_screens`
--

CREATE TABLE `on_board_screens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `on_board_screens`
--

INSERT INTO `on_board_screens` (`id`, `image`, `heading`, `description`, `status`, `created_at`, `updated_at`) VALUES
(2, '66922b926abec1720855442.jpg', 'Welcome to app', 'This is high-level customized app', 1, '2023-08-22 17:26:12', '2024-07-13 01:27:40'),
(3, '66922b9a89adc1720855450.jpeg', 'Web Content Display', 'The main feature is the ability to display web content seamlessly within the app, providing users.', 1, '2023-08-26 21:56:06', '2024-07-13 01:24:10'),
(5, '66922ba41f0bb1720855460.jpg', 'Security Measure', 'Implement security measures to prevent malicious content or activities within the web view.', 1, '2023-08-26 21:57:12', '2024-07-13 01:24:20');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `socials`
--

CREATE TABLE `socials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `socials`
--

INSERT INTO `socials` (`id`, `name`, `icon`, `url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Facebook', '64eb2f8998ca91693134729.png', 'https://www.facebook.com/', 1, '2023-08-22 16:58:22', '2023-08-27 19:42:09'),
(2, 'Twitter', '64eb2fc191e831693134785.png', 'https://www.instagram.com/', 1, '2023-08-22 21:30:11', '2023-08-27 19:43:05'),
(3, 'Twitter', '64eb2fea280ae1693134826.png', 'https://twitter.com/', 1, '2023-08-27 19:43:46', '2023-08-27 19:43:46'),
(4, 'Linkedin', '64eb3019453171693134873.png', 'https://www.linkedin.com/uas/login-submit', 1, '2023-08-27 19:44:33', '2023-08-27 19:44:33');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `data` json DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `created_at`, `updated_at`, `data`) VALUES
('5f14f425-823d-4a34-bcab-12b7548417f9', '2026-02-04 02:29:49', '2026-02-04 02:29:49', '{\"name\": \"testtenant\", \"status\": \"active\", \"db_type\": \"external\", \"database_config\": {\"host\": \"localhost\", \"port\": 3306, \"driver\": \"mysql\", \"database\": \"cs3inbjo_testtenant\", \"password\": \"2Y2!WFl}GPMf\", \"username\": \"cs3inbjo_testtenant\"}}'),
('a71493ff-44dc-4ba1-9c04-729d1ac07b30', '2026-02-05 01:10:14', '2026-02-05 01:10:14', '{\"name\": \"testwebx\", \"status\": \"active\", \"db_type\": \"external\", \"database_config\": {\"host\": \"localhost\", \"port\": 3306, \"driver\": \"mysql\", \"database\": \"cs3inbjo_test_webx\", \"password\": \"cs3inbjo_webx2\", \"username\": \"cs3inbjo_webx2\"}}');

-- --------------------------------------------------------

--
-- Table structure for table `tenant_domains`
--

CREATE TABLE `tenant_domains` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `domain` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'subdomain',
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenant_domains`
--

INSERT INTO `tenant_domains` (`id`, `domain`, `tenant_id`, `type`, `is_primary`, `created_at`, `updated_at`) VALUES
(16, 'testtenant.webx2.inds.dev', '5f14f425-823d-4a34-bcab-12b7548417f9', 'subdomain', 1, '2026-02-04 02:29:49', '2026-02-04 02:29:49'),
(8, 'test2.webx2.inds.dev', '6adeb46b-4a83-4c1e-9d1d-180db6451b7f', 'subdomain', 1, '2026-02-04 00:21:15', '2026-02-04 00:21:15'),
(7, 'test.webx2.inds.dev', '68662610-0e73-4e46-93f3-6bacdd7797ed', 'subdomain', 1, '2026-02-03 22:42:44', '2026-02-03 22:42:44'),
(17, 'testwebx.webx2.inds.dev', 'a71493ff-44dc-4ba1-9c04-729d1ac07b30', 'subdomain', 1, '2026-02-05 01:10:14', '2026-02-05 01:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `tenant_subscriptions`
--

CREATE TABLE `tenant_subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subscription_plan_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','expired','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `started_at` date NOT NULL,
  `expires_at` date NOT NULL,
  `price_paid` decimal(10,2) DEFAULT NULL,
  `plan_features` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `update_logs`
--

CREATE TABLE `update_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `update_log` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`,`username`);

--
-- Indexes for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ads_pop_ups`
--
ALTER TABLE `ads_pop_ups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ad_mobs`
--
ALTER TABLE `ad_mobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `device_tokens`
--
ALTER TABLE `device_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `domains`
--
ALTER TABLE `domains`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `domains_domain_unique` (`domain`),
  ADD KEY `domains_tenant_id_foreign` (`tenant_id`(250));

--
-- Indexes for table `drawers`
--
ALTER TABLE `drawers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `floating_buttons`
--
ALTER TABLE `floating_buttons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `navbars`
--
ALTER TABLE `navbars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_templates`
--
ALTER TABLE `notification_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `on_board_screens`
--
ALTER TABLE `on_board_screens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `socials`
--
ALTER TABLE `socials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tenant_domains`
--
ALTER TABLE `tenant_domains`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenant_domains_domain_unique` (`domain`),
  ADD KEY `tenant_domains_domain_index` (`domain`),
  ADD KEY `tenant_domains_tenant_id_index` (`tenant_id`(250));

--
-- Indexes for table `tenant_subscriptions`
--
ALTER TABLE `tenant_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenant_subscriptions_subscription_plan_id_foreign` (`subscription_plan_id`),
  ADD KEY `tenant_subscriptions_tenant_id_status_index` (`tenant_id`,`status`);

--
-- Indexes for table `update_logs`
--
ALTER TABLE `update_logs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ads_pop_ups`
--
ALTER TABLE `ads_pop_ups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ad_mobs`
--
ALTER TABLE `ad_mobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `device_tokens`
--
ALTER TABLE `device_tokens`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `domains`
--
ALTER TABLE `domains`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `drawers`
--
ALTER TABLE `drawers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `floating_buttons`
--
ALTER TABLE `floating_buttons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `navbars`
--
ALTER TABLE `navbars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_templates`
--
ALTER TABLE `notification_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `on_board_screens`
--
ALTER TABLE `on_board_screens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `socials`
--
ALTER TABLE `socials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tenant_domains`
--
ALTER TABLE `tenant_domains`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tenant_subscriptions`
--
ALTER TABLE `tenant_subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `update_logs`
--
ALTER TABLE `update_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
