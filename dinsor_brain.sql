-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Generation Time: Dec 25, 2025 at 03:17 AM
-- Server version: 8.0.44
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dinsor_brain`
--

-- --------------------------------------------------------

--
-- Table structure for table `archive_categories`
--

CREATE TABLE `archive_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Folder',
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text-gray-500',
  `bg` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bg-gray-50',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `archive_categories`
--

INSERT INTO `archive_categories` (`id`, `name`, `icon`, `color`, `bg`, `created_at`, `updated_at`) VALUES
(1, 'jasmine', 'Heart', 'text-gray-500', 'bg-gray-50', '2025-12-24 04:30:10', '2025-12-24 04:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('dinsorbrain-cache-speakers_list', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:5:{i:0;O:18:\"App\\Models\\Speaker\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"speakers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:7;s:4:\"name\";s:10:\"Kenji Sato\";s:4:\"role\";s:21:\"Innovation Strategist\";s:12:\"organization\";s:17:\"Tokyo Innovations\";s:8:\"location\";s:12:\"Tokyo, Japan\";s:5:\"email\";s:14:\"kenji@tokyo.jp\";s:5:\"phone\";s:16:\"+81 90 1234 5678\";s:3:\"bio\";s:117:\"Connecting businesses with emerging technologies to drive growth. Speaker at multiple international tech conferences.\";s:6:\"topics\";s:42:\"Innovation, Strategy, Startups, Blockchain\";s:6:\"avatar\";s:53:\"https://api.dicebear.com/7.x/avataaars/svg?seed=kenji\";s:5:\"cover\";s:59:\"https://placehold.co/1200x400/f3e8ff/5d5d5d?text=Innovation\";s:6:\"social\";s:67:\"{\"twitter\": \"@kenji_inno\", \"linkedin\": \"linkedin.com/in/kenjisato\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:7;s:4:\"name\";s:10:\"Kenji Sato\";s:4:\"role\";s:21:\"Innovation Strategist\";s:12:\"organization\";s:17:\"Tokyo Innovations\";s:8:\"location\";s:12:\"Tokyo, Japan\";s:5:\"email\";s:14:\"kenji@tokyo.jp\";s:5:\"phone\";s:16:\"+81 90 1234 5678\";s:3:\"bio\";s:117:\"Connecting businesses with emerging technologies to drive growth. Speaker at multiple international tech conferences.\";s:6:\"topics\";s:42:\"Innovation, Strategy, Startups, Blockchain\";s:6:\"avatar\";s:53:\"https://api.dicebear.com/7.x/avataaars/svg?seed=kenji\";s:5:\"cover\";s:59:\"https://placehold.co/1200x400/f3e8ff/5d5d5d?text=Innovation\";s:6:\"social\";s:67:\"{\"twitter\": \"@kenji_inno\", \"linkedin\": \"linkedin.com/in/kenjisato\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"social\";s:5:\"array\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:11:{i:0;s:4:\"name\";i:1;s:4:\"role\";i:2;s:12:\"organization\";i:3;s:8:\"location\";i:4;s:5:\"email\";i:5;s:5:\"phone\";i:6;s:3:\"bio\";i:7;s:6:\"topics\";i:8;s:6:\"avatar\";i:9;s:5:\"cover\";i:10;s:6:\"social\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:18:\"App\\Models\\Speaker\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"speakers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:6;s:4:\"name\";s:9:\"Natcha P.\";s:4:\"role\";s:20:\"Education Consultant\";s:12:\"organization\";s:16:\"Future Schooling\";s:8:\"location\";s:17:\"Bangkok, Thailand\";s:5:\"email\";s:17:\"natcha@school.org\";s:5:\"phone\";N;s:3:\"bio\";s:93:\"Advocating for modern education reform and digital literacy in schools across Southeast Asia.\";s:6:\"topics\";s:35:\"Education, Digital Literacy, Policy\";s:6:\"avatar\";s:54:\"https://api.dicebear.com/7.x/avataaars/svg?seed=natcha\";s:5:\"cover\";s:65:\"https://placehold.co/1200x400/d1fae5/5d5d5d?text=Education+Reform\";s:6:\"social\";s:39:\"{\"facebook\": \"facebook.com/natcha.edu\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:6;s:4:\"name\";s:9:\"Natcha P.\";s:4:\"role\";s:20:\"Education Consultant\";s:12:\"organization\";s:16:\"Future Schooling\";s:8:\"location\";s:17:\"Bangkok, Thailand\";s:5:\"email\";s:17:\"natcha@school.org\";s:5:\"phone\";N;s:3:\"bio\";s:93:\"Advocating for modern education reform and digital literacy in schools across Southeast Asia.\";s:6:\"topics\";s:35:\"Education, Digital Literacy, Policy\";s:6:\"avatar\";s:54:\"https://api.dicebear.com/7.x/avataaars/svg?seed=natcha\";s:5:\"cover\";s:65:\"https://placehold.co/1200x400/d1fae5/5d5d5d?text=Education+Reform\";s:6:\"social\";s:39:\"{\"facebook\": \"facebook.com/natcha.edu\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"social\";s:5:\"array\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:11:{i:0;s:4:\"name\";i:1;s:4:\"role\";i:2;s:12:\"organization\";i:3;s:8:\"location\";i:4;s:5:\"email\";i:5;s:5:\"phone\";i:6;s:3:\"bio\";i:7;s:6:\"topics\";i:8;s:6:\"avatar\";i:9;s:5:\"cover\";i:10;s:6:\"social\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:18:\"App\\Models\\Speaker\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"speakers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:5;s:4:\"name\";s:8:\"John Doe\";s:4:\"role\";s:20:\"Full Stack Developer\";s:12:\"organization\";s:21:\"Global Tech Solutions\";s:8:\"location\";s:9:\"Singapore\";s:5:\"email\";s:22:\"john.doe@globaltech.sg\";s:5:\"phone\";s:13:\"+65 9123 4567\";s:3:\"bio\";s:102:\"Building scalable web applications using Laravel and Vue.js. Open source contributor and coffee lover.\";s:6:\"topics\";s:40:\"Web Development, Laravel, Vue.js, Docker\";s:6:\"avatar\";s:52:\"https://api.dicebear.com/7.x/avataaars/svg?seed=john\";s:5:\"cover\";s:60:\"https://placehold.co/1200x400/fef3c7/5d5d5d?text=Coding+Life\";s:6:\"social\";s:58:\"{\"github\": \"github.com/johndoe\", \"website\": \"johndoe.dev\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:5;s:4:\"name\";s:8:\"John Doe\";s:4:\"role\";s:20:\"Full Stack Developer\";s:12:\"organization\";s:21:\"Global Tech Solutions\";s:8:\"location\";s:9:\"Singapore\";s:5:\"email\";s:22:\"john.doe@globaltech.sg\";s:5:\"phone\";s:13:\"+65 9123 4567\";s:3:\"bio\";s:102:\"Building scalable web applications using Laravel and Vue.js. Open source contributor and coffee lover.\";s:6:\"topics\";s:40:\"Web Development, Laravel, Vue.js, Docker\";s:6:\"avatar\";s:52:\"https://api.dicebear.com/7.x/avataaars/svg?seed=john\";s:5:\"cover\";s:60:\"https://placehold.co/1200x400/fef3c7/5d5d5d?text=Coding+Life\";s:6:\"social\";s:58:\"{\"github\": \"github.com/johndoe\", \"website\": \"johndoe.dev\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"social\";s:5:\"array\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:11:{i:0;s:4:\"name\";i:1;s:4:\"role\";i:2;s:12:\"organization\";i:3;s:8:\"location\";i:4;s:5:\"email\";i:5;s:5:\"phone\";i:6;s:3:\"bio\";i:7;s:6:\"topics\";i:8;s:6:\"avatar\";i:9;s:5:\"cover\";i:10;s:6:\"social\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:18:\"App\\Models\\Speaker\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"speakers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:4;s:4:\"name\";s:14:\"Ariya Suksabai\";s:4:\"role\";s:19:\"Lead UX/UI Designer\";s:12:\"organization\";s:19:\"Creative Pastel Co.\";s:8:\"location\";s:20:\"Chiang Mai, Thailand\";s:5:\"email\";s:15:\"ariya@pastel.co\";s:5:\"phone\";s:15:\"+66 89 555 6666\";s:3:\"bio\";s:115:\"Obsessed with user experience and pastel color palettes. Believes that software should be both functional and cute.\";s:6:\"topics\";s:39:\"UX Design, UI Patterns, Design Thinking\";s:6:\"avatar\";s:53:\"https://api.dicebear.com/7.x/avataaars/svg?seed=ariya\";s:5:\"cover\";s:64:\"https://placehold.co/1200x400/dbeafe/5d5d5d?text=Design+Thinking\";s:6:\"social\";s:65:\"{\"twitter\": \"@ariya_design\", \"linkedin\": \"linkedin.com/in/ariya\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:4;s:4:\"name\";s:14:\"Ariya Suksabai\";s:4:\"role\";s:19:\"Lead UX/UI Designer\";s:12:\"organization\";s:19:\"Creative Pastel Co.\";s:8:\"location\";s:20:\"Chiang Mai, Thailand\";s:5:\"email\";s:15:\"ariya@pastel.co\";s:5:\"phone\";s:15:\"+66 89 555 6666\";s:3:\"bio\";s:115:\"Obsessed with user experience and pastel color palettes. Believes that software should be both functional and cute.\";s:6:\"topics\";s:39:\"UX Design, UI Patterns, Design Thinking\";s:6:\"avatar\";s:53:\"https://api.dicebear.com/7.x/avataaars/svg?seed=ariya\";s:5:\"cover\";s:64:\"https://placehold.co/1200x400/dbeafe/5d5d5d?text=Design+Thinking\";s:6:\"social\";s:65:\"{\"twitter\": \"@ariya_design\", \"linkedin\": \"linkedin.com/in/ariya\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"social\";s:5:\"array\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:11:{i:0;s:4:\"name\";i:1;s:4:\"role\";i:2;s:12:\"organization\";i:3;s:8:\"location\";i:4;s:5:\"email\";i:5;s:5:\"phone\";i:6;s:3:\"bio\";i:7;s:6:\"topics\";i:8;s:6:\"avatar\";i:9;s:5:\"cover\";i:10;s:6:\"social\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:18:\"App\\Models\\Speaker\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"speakers\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:14:{s:2:\"id\";i:3;s:4:\"name\";s:18:\"Dr. Woramet Rattan\";s:4:\"role\";s:20:\"Senior AI Researcher\";s:12:\"organization\";s:15:\"Dinsor Tech Lab\";s:8:\"location\";s:17:\"Bangkok, Thailand\";s:5:\"email\";s:18:\"woramet@dinsor.com\";s:5:\"phone\";s:15:\"+66 81 111 2222\";s:3:\"bio\";s:125:\"Expert in AI and Machine Learning with a passion for integrating technology into education. Leading the Dinsor Brain project.\";s:6:\"topics\";s:28:\"AI, Machine Learning, EdTech\";s:6:\"avatar\";s:55:\"https://api.dicebear.com/7.x/avataaars/svg?seed=woramet\";s:5:\"cover\";s:60:\"https://placehold.co/1200x400/ffe4e6/5d5d5d?text=AI+Research\";s:6:\"social\";s:89:\"{\"twitter\": \"@worametAI\", \"website\": \"dinsor.com\", \"linkedin\": \"linkedin.com/in/woramet\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:11:\"\0*\0original\";a:14:{s:2:\"id\";i:3;s:4:\"name\";s:18:\"Dr. Woramet Rattan\";s:4:\"role\";s:20:\"Senior AI Researcher\";s:12:\"organization\";s:15:\"Dinsor Tech Lab\";s:8:\"location\";s:17:\"Bangkok, Thailand\";s:5:\"email\";s:18:\"woramet@dinsor.com\";s:5:\"phone\";s:15:\"+66 81 111 2222\";s:3:\"bio\";s:125:\"Expert in AI and Machine Learning with a passion for integrating technology into education. Leading the Dinsor Brain project.\";s:6:\"topics\";s:28:\"AI, Machine Learning, EdTech\";s:6:\"avatar\";s:55:\"https://api.dicebear.com/7.x/avataaars/svg?seed=woramet\";s:5:\"cover\";s:60:\"https://placehold.co/1200x400/ffe4e6/5d5d5d?text=AI+Research\";s:6:\"social\";s:89:\"{\"twitter\": \"@worametAI\", \"website\": \"dinsor.com\", \"linkedin\": \"linkedin.com/in/woramet\"}\";s:10:\"created_at\";s:19:\"2025-12-17 07:57:27\";s:10:\"updated_at\";s:19:\"2025-12-17 07:57:27\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:6:\"social\";s:5:\"array\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:11:{i:0;s:4:\"name\";i:1;s:4:\"role\";i:2;s:12:\"organization\";i:3;s:8:\"location\";i:4;s:5:\"email\";i:5;s:5:\"phone\";i:6;s:3:\"bio\";i:7;s:6:\"topics\";i:8;s:6:\"avatar\";i:9;s:5:\"cover\";i:10;s:6:\"social\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1766632367);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

CREATE TABLE `collections` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09F9381,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `share_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collections`
--

INSERT INTO `collections` (`id`, `name`, `icon`, `parent_id`, `is_archived`, `share_token`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Welcome', '👋', NULL, 0, NULL, NULL, NULL, '2025-12-21 13:31:42', '2025-12-21 13:31:42', NULL),
(9, 'Admin', 'A', NULL, 0, NULL, 5, 5, '2025-12-24 07:39:27', '2025-12-24 07:39:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `collection_user`
--

CREATE TABLE `collection_user` (
  `id` bigint UNSIGNED NOT NULL,
  `collection_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `role` enum('view','viewer','reader','editor','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'viewer',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collection_user`
--

INSERT INTO `collection_user` (`id`, `collection_id`, `user_id`, `role`, `created_at`, `updated_at`) VALUES
(3, 9, 7, 'view', '2025-12-24 08:33:41', '2025-12-24 09:28:01');

-- --------------------------------------------------------

--
-- Table structure for table `creative_assets`
--

CREATE TABLE `creative_assets` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `width` int DEFAULT NULL,
  `height` int DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `creative_assets`
--

INSERT INTO `creative_assets` (`id`, `category_id`, `name`, `description`, `file_path`, `thumbnail_path`, `file_type`, `width`, `height`, `metadata`, `created_at`, `updated_at`) VALUES
(18, 1, 'TV and Film Pitch Deck Presentation in Black and White Grey Minimalist  Style', NULL, '/storage/creative-assets/VEcLGKC0WYMnAKvOoPXdmKmDSZeVox7nKsOcsH30.pdf', '/storage/creative-thumbnails/sHpeZ0wgyKv2LUs6ZIfwUo5xVgVIk2KumlDNphz3.jpg', 'application/pdf', NULL, NULL, NULL, '2025-12-18 06:23:55', '2025-12-18 06:23:55'),
(19, 1, 'TV and Film Pitch Deck Presentation in Black and White Grey Minimalist  Style', NULL, '/storage/creative-assets/b0JsqaY1LIWebQcSBD6qj82brL1HKnc8ZJ9rEYmq.pdf', '/storage/creative-thumbnails/91oO1IzGjnOayktZGQGoV3J14CMKk6GwQWuLUm0r.jpg', 'application/pdf', NULL, NULL, NULL, '2025-12-18 06:26:04', '2025-12-18 06:26:04'),
(21, 1, '4161432', NULL, '/storage/creative-assets/l28XS1ollZZDPgcmmqqykeUG0ncP4ZAg4Yk160XS.jpg', NULL, 'image/jpeg', 1920, 1080, NULL, '2025-12-18 07:32:33', '2025-12-18 07:32:33'),
(22, 1, 'cloudflare', NULL, '/storage/creative-assets/IB1Cz5AfPzwaeeuoG87VPMWAUHePnFqR84wYOLsL.bin', NULL, 'application/octet-stream', NULL, NULL, NULL, '2025-12-18 07:43:05', '2025-12-18 07:43:05'),
(23, 1, 'nu-coop-04', NULL, '/storage/creative-assets/7PSm55dcIdfNJMmjIo0Ouxf8zuhcCLgWsSTwFJhV.docx', NULL, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, NULL, NULL, '2025-12-18 07:43:41', '2025-12-18 07:43:41'),
(24, 1, 'cloudflare', NULL, '/storage/creative-assets/kuhY7qwq2KBFrB7KfxRHzuy3G0wzxqZdrLe2uL8Q.bin', NULL, 'application/octet-stream', NULL, NULL, NULL, '2025-12-18 07:59:33', '2025-12-18 07:59:33'),
(26, 3, '7201765263_119132624608770_1764770790719', NULL, '/storage/creative-assets/lfAAdOQ2uJcNWxbAiNhxAl9GEhPz80YON7M5vM3B.png', NULL, 'image/png', 1920, 1080, NULL, '2025-12-18 08:55:37', '2025-12-18 08:55:37'),
(27, 3, '7201765263_119132624608770_1764768710116', NULL, '/storage/creative-assets/9qiRl3EMUKGRLyyIz4XaGha6bvPoL1j2FSZveAao.png', NULL, 'image/png', 1920, 1080, NULL, '2025-12-18 08:59:34', '2025-12-18 08:59:34'),
(28, 3, 'image2', NULL, '/storage/creative-assets/21xMfVZ4xH8qu3SQXBYvVG8vMgqzjaXiMlPVWde2.pdf', '/storage/creative-thumbnails/GUL7WiFhOMIMhNyAjOQyC0lOBMY4mstr4ONW1Ouy.jpg', 'application/pdf', NULL, NULL, NULL, '2025-12-18 09:05:07', '2025-12-18 09:05:07'),
(29, 4, 'Christmas Market', NULL, '/storage/creative-assets/4GRLTXBdCXCbsrvGTh1VaMnDmY2SY036baHON07D', NULL, 'application/vnd.ms-opentype', NULL, NULL, NULL, '2025-12-18 09:22:30', '2025-12-18 09:22:30'),
(30, 4, 'Christmas Market', NULL, '/storage/creative-assets/eJ5ZmK0KLLibWWHnDc31xVovsS26PzHe2pIENvjy', NULL, 'application/vnd.ms-opentype', NULL, NULL, NULL, '2025-12-18 09:26:24', '2025-12-18 09:26:24'),
(31, 4, 'Kids Avenue', NULL, '/storage/creative-assets/Bys2U06q0StvVf125MzMi8OZbNn6ZnUwpJxc0ywl', NULL, 'application/vnd.ms-opentype', NULL, NULL, NULL, '2025-12-18 09:30:32', '2025-12-18 09:30:32'),
(32, 5, 'nu-coop-04', NULL, '/storage/creative-assets/j0JhHgUX9MCep1kYTzb67tAVUFRkE7dVl3tpFUfg.docx', NULL, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, NULL, NULL, '2025-12-19 03:01:53', '2025-12-19 03:01:53'),
(33, 5, 'nu-coop-04', NULL, '/storage/creative-assets/aQ1oS6Cr8znYxGMlgvw0YdB5hQWZKwJuqY425d9U.pdf', '/storage/creative-thumbnails/1POLXeZ1kCQroveZwdN62sraTvwmKczp8JmwqW8j.jpg', 'application/pdf', NULL, NULL, NULL, '2025-12-19 03:02:36', '2025-12-19 03:02:36'),
(34, 6, 'nu-coop-04', NULL, '/storage/creative-assets/5o4ragtklKaduIEEtuKnXvNJwfMfVHbfFlY1NKAO.pdf', '/storage/creative-thumbnails/DwiEdC5vdTiVace4Y8ZwVMLTZZBqQSyF2JEUEnkV.jpg', 'application/pdf', NULL, NULL, NULL, '2025-12-19 03:04:55', '2025-12-19 03:04:55'),
(35, 6, '7201765263_119132624608770_1764770150941', NULL, '/storage/creative-assets/4fPV2bpbgNk2wbhpW5lODKGebFJU5KzzxVu8SU5B.png', NULL, 'image/png', 1920, 1080, NULL, '2025-12-19 03:06:01', '2025-12-19 03:06:01');

-- --------------------------------------------------------

--
-- Table structure for table `creative_categories`
--

CREATE TABLE `creative_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bg` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `creative_categories`
--

INSERT INTO `creative_categories` (`id`, `name`, `slug`, `icon`, `color`, `bg`, `created_at`, `updated_at`) VALUES
(1, 'Templates', 'templates', 'Layout', 'text-purple-500', 'bg-purple-50', '2025-12-17 09:26:51', '2025-12-17 09:26:51'),
(2, 'Social Canvas', 'social', 'Smartphone', 'text-pink-500', 'bg-pink-50', '2025-12-17 09:26:51', '2025-12-17 09:26:51'),
(3, 'Logos', 'logos', 'Hexagon', 'text-orange-500', 'bg-orange-50', '2025-12-17 09:26:51', '2025-12-17 09:26:51'),
(4, 'Fonts', 'fonts', 'Type', 'text-gray-600', 'bg-gray-50', '2025-12-17 09:26:51', '2025-12-17 09:26:51'),
(5, 'Documents', 'docs', 'FileText', 'text-blue-500', 'bg-blue-50', '2025-12-17 09:26:51', '2025-12-17 09:26:51'),
(6, 'Images', 'images', 'ImageIcon', 'text-green-500', 'bg-green-50', '2025-12-17 09:26:51', '2025-12-17 09:26:51'),
(13, 'Model', 'model', 'Award', 'text-gray-600', 'bg-gray-50', '2025-12-19 03:17:28', '2025-12-19 03:36:03'),
(14, 'mai roo', 'mai-roo', 'Star', 'text-teal-500', 'bg-teal-50', '2025-12-24 03:56:14', '2025-12-24 03:56:14');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint UNSIGNED NOT NULL,
  `collection_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Untitled',
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09F9384,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `public_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `archive_category_id` bigint UNSIGNED DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `collection_id`, `parent_id`, `title`, `icon`, `content`, `public_token`, `is_published`, `is_archived`, `archive_category_id`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(18, 9, NULL, 'Admine', '📄', '[{\"id\":1766566344066,\"type\":\"paragraph\",\"content\":\"สวัสดีจ้า สวัสดีจ้า\"}]', NULL, 0, 0, NULL, 5, 5, '2025-12-24 07:39:47', '2025-12-25 02:48:14', NULL),
(19, 9, NULL, 'Member', '📄', '', NULL, 0, 0, NULL, 5, 5, '2025-12-24 07:39:56', '2025-12-24 07:39:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `document_activities`
--

CREATE TABLE `document_activities` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changes` json DEFAULT NULL,
  `old_value` text COLLATE utf8mb4_unicode_ci,
  `new_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_activities`
--

INSERT INTO `document_activities` (`id`, `document_id`, `user_id`, `action`, `changes`, `old_value`, `new_value`, `created_at`, `updated_at`) VALUES
(24, 18, 5, 'created', '{\"title\": \"Admine\"}', NULL, NULL, '2025-12-24 07:39:47', '2025-12-24 07:39:47'),
(25, 19, 5, 'created', '{\"title\": \"Member\"}', NULL, NULL, '2025-12-24 07:39:56', '2025-12-24 07:39:56'),
(26, 18, 5, 'updated', '{\"content\": true}', NULL, NULL, '2025-12-24 08:52:57', '2025-12-24 08:52:57'),
(27, 18, 5, 'updated', '{\"content\": true}', NULL, NULL, '2025-12-25 02:48:14', '2025-12-25 02:48:14');

-- --------------------------------------------------------

--
-- Table structure for table `document_comments`
--

CREATE TABLE `document_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `document_user`
--

CREATE TABLE `document_user` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `role` enum('view','reader','editor','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reader',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_user`
--

INSERT INTO `document_user` (`id`, `document_id`, `user_id`, `role`, `created_at`, `updated_at`) VALUES
(1, 18, 7, 'view', '2025-12-25 02:35:14', '2025-12-25 02:35:14');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `favoritable_id` bigint UNSIGNED NOT NULL,
  `favoritable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `favoritable_id`, `favoritable_type`, `created_at`, `updated_at`) VALUES
(1, 7, 8, 'App\\Models\\Document', '2025-12-22 08:36:55', '2025-12-22 08:36:55'),
(2, 5, 10, 'App\\Models\\Document', '2025-12-23 02:16:39', '2025-12-23 02:16:39');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'document',
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_starred` tinyint(1) NOT NULL DEFAULT '0',
  `is_subscribed` tinyint(1) NOT NULL DEFAULT '0',
  `position` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(5, '2025_12_11_100459_create_personal_access_tokens_table', 2),
(6, '2024_12_17_000001_create_items_table', 3),
(8, '2025_12_17_055156_create_speakers_table', 4),
(9, '2025_12_17_090243_create_creative_categories_table', 5),
(10, '2025_12_17_090303_create_creative_assets_table', 5),
(11, '2025_12_19_044800_create_social_formats_table', 6),
(12, '2025_12_19_060000_create_social_platforms_table', 7),
(13, '2025_12_19_060100_add_platform_id_to_social_formats', 7),
(14, '2025_12_19_070000_create_collections_table', 8),
(15, '2025_12_19_070100_create_documents_table', 8),
(16, '2025_12_21_113400_add_user_tracking_to_documents_table', 9),
(17, '2025_12_21_230100_create_document_activities_table', 10),
(18, '2025_12_22_100000_create_document_comments_table', 11),
(19, '2025_12_22_153000_create_favorites_and_subscriptions_tables', 12),
(20, '2025_12_23_100000_add_profile_fields_to_users_table', 13),
(21, '2025_12_23_113000_create_tags_tables', 14),
(22, '2025_12_23_120000_add_public_token_to_documents_table', 15),
(23, '2025_12_23_121500_create_collection_user_table', 16),
(24, '2024_12_24_100000_create_archive_categories_table', 17),
(25, '2024_12_24_100001_add_archive_category_to_documents', 17),
(26, '2024_12_24_120000_create_notifications_table', 18),
(27, '2024_12_24_130000_add_deleted_at_to_documents_table', 19),
(28, '2024_12_24_140000_add_deleted_at_to_collections_table', 20),
(29, '2024_12_24_160000_add_view_role_to_collection_user', 21),
(30, '2024_12_24_163500_create_document_user_table', 22);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(3, 'App\\Models\\User', 4, 'auth_token', 'cb26b9982318ed7743a5143f64ec2343dacb3a82286a17d6d974b40311728357', '[\"*\"]', NULL, NULL, '2025-12-12 02:43:26', '2025-12-12 02:43:26'),
(4, 'App\\Models\\User', 4, 'auth_token', 'a5e5ab2ebe465118c2879b2880a3454546938d2d64464cdfc716a1114650cab2', '[\"*\"]', NULL, NULL, '2025-12-12 02:48:13', '2025-12-12 02:48:13'),
(5, 'App\\Models\\User', 4, 'auth_token', 'c8868894cd6db74485f5c084eefca6b7d8f9436304f6bdb855cd48f47f104994', '[\"*\"]', '2025-12-12 02:50:26', NULL, '2025-12-12 02:50:24', '2025-12-12 02:50:26'),
(6, 'App\\Models\\User', 4, 'auth_token', '0239e51d7bddca8b5abe29bca79bd2a8f9d931ddc90b3d8951e1b34c8ecf4cfc', '[\"*\"]', NULL, NULL, '2025-12-12 02:53:02', '2025-12-12 02:53:02'),
(7, 'App\\Models\\User', 5, 'auth_token', '16c7e50d595f3487c74572719bb2d94de3912e4de00b86b3898f3b1a5998f0ef', '[\"*\"]', NULL, NULL, '2025-12-12 03:16:46', '2025-12-12 03:16:46'),
(8, 'App\\Models\\User', 5, 'auth_token', 'f46e405e1d22609d74323cde97a55ca07811037823c2208ef3f8708c3aff1c3f', '[\"*\"]', NULL, NULL, '2025-12-12 03:17:10', '2025-12-12 03:17:10'),
(9, 'App\\Models\\User', 5, 'auth_token', '21b4e77ca7b9d8208b48dc04cf5aaec4a36dc4cef531d188e53b077743e38e79', '[\"*\"]', NULL, NULL, '2025-12-12 03:17:41', '2025-12-12 03:17:41'),
(10, 'App\\Models\\User', 5, 'auth_token', '2fd9d0fa7fb2db71bca484e0357681c33e1a862e90ac8951252537aa6833593d', '[\"*\"]', NULL, NULL, '2025-12-12 03:57:18', '2025-12-12 03:57:18'),
(11, 'App\\Models\\User', 5, 'auth_token', '91c585172da820a80f23da3eb180c8eb308739d6ee841a9c2b3225a206458f4b', '[\"*\"]', NULL, NULL, '2025-12-12 03:57:26', '2025-12-12 03:57:26'),
(12, 'App\\Models\\User', 5, 'auth_token', 'e3e9ba4e35bf62552a93fb5e2847489ed31d62d97fd3bfe416eba111c74df7f2', '[\"*\"]', NULL, NULL, '2025-12-12 04:00:11', '2025-12-12 04:00:11'),
(13, 'App\\Models\\User', 5, 'auth_token', '4ba1ce47e0199b924117e13f0f03e4281170d0013a0a016a67b2d12cb3bc2f55', '[\"*\"]', NULL, NULL, '2025-12-12 04:01:41', '2025-12-12 04:01:41'),
(14, 'App\\Models\\User', 5, 'auth_token', '3f26ee63883749cfb931d2077edaefa0ed3d7312677e3bc1790fed61e0fbdbce', '[\"*\"]', NULL, NULL, '2025-12-12 04:04:02', '2025-12-12 04:04:02'),
(15, 'App\\Models\\User', 5, 'auth_token', '9dbea0fe08c12a5de9ac0c1bd4270060a4c61980b5a7dcd0c3170c36cc13e9ef', '[\"*\"]', NULL, NULL, '2025-12-12 04:14:12', '2025-12-12 04:14:12'),
(16, 'App\\Models\\User', 5, 'auth_token', '030f4f5c108ca9b8b4d033699886f12635df21878857b686c33800e90dfa6bb7', '[\"*\"]', NULL, NULL, '2025-12-12 04:15:50', '2025-12-12 04:15:50'),
(17, 'App\\Models\\User', 5, 'auth_token', '7e87d884be2ba8d81f308c6ca0141f016e818148a82acb821b8bd4e113f66c10', '[\"*\"]', NULL, NULL, '2025-12-12 06:24:13', '2025-12-12 06:24:13'),
(18, 'App\\Models\\User', 6, 'auth_token', 'ae6ae0b4872271f8137677223abf532041200cf6acb767caf2418978eda39a72', '[\"*\"]', NULL, NULL, '2025-12-12 06:50:00', '2025-12-12 06:50:00'),
(19, 'App\\Models\\User', 5, 'auth_token', 'c109bf8a71b60809d63bff5697b841a46c4c28ded832422971cfc6093f594a2d', '[\"*\"]', NULL, NULL, '2025-12-12 08:22:14', '2025-12-12 08:22:14'),
(20, 'App\\Models\\User', 5, 'auth_token', '6452b10571fb54b8443b3f52c39bf333e0f362f7697e037456e00ecb4ff0c141', '[\"*\"]', NULL, NULL, '2025-12-12 08:22:26', '2025-12-12 08:22:26'),
(21, 'App\\Models\\User', 5, 'auth_token', '6b6bc326e27011b40f73a23aa0223cbb09eda6ae015190d9eccd50c17caeb221', '[\"*\"]', NULL, NULL, '2025-12-12 08:39:15', '2025-12-12 08:39:15'),
(22, 'App\\Models\\User', 5, 'auth_token', '03936d4423ff5d3ee53fd013db664001baeb9cd72689044f07d4750857a45f2f', '[\"*\"]', NULL, NULL, '2025-12-12 08:39:36', '2025-12-12 08:39:36'),
(23, 'App\\Models\\User', 5, 'auth_token', 'fd9ad07a3394095475e6642367ebd038c7c6192f5fe259b9191ac85c885713fe', '[\"*\"]', NULL, NULL, '2025-12-12 08:42:39', '2025-12-12 08:42:39'),
(24, 'App\\Models\\User', 5, 'auth_token', '25ea8f5c144cc7d208419d36880efe460265daa36413de65a281b51425ecd0ca', '[\"*\"]', NULL, NULL, '2025-12-12 09:39:50', '2025-12-12 09:39:50'),
(25, 'App\\Models\\User', 6, 'auth_token', '4c3c9fae5505d3aa0583b9fbf600a6e1f49b4142e8fd23abf8f96fad53cfbd2f', '[\"*\"]', NULL, NULL, '2025-12-12 09:40:29', '2025-12-12 09:40:29'),
(26, 'App\\Models\\User', 5, 'auth_token', '701a8a44eb217186186ccf5b8bf6587d1cb1fd6321392e2c9ccd2d656c6b4d21', '[\"*\"]', NULL, NULL, '2025-12-12 09:43:43', '2025-12-12 09:43:43'),
(27, 'App\\Models\\User', 5, 'auth_token', '717d95b45fc6d8e39619f4d6176e1e29855773fdab140d94906d30ebbbd11e64', '[\"*\"]', NULL, NULL, '2025-12-12 09:44:43', '2025-12-12 09:44:43'),
(28, 'App\\Models\\User', 5, 'auth_token', 'a12a6f1a7af92f8accd315ef12f58a3a297801d5b29d8c9c2246e416df83016c', '[\"*\"]', NULL, NULL, '2025-12-12 12:01:45', '2025-12-12 12:01:45'),
(29, 'App\\Models\\User', 5, 'auth_token', 'd722a958138069afe910eb660841556b4af6ac070164d6708156d4f73ad10699', '[\"*\"]', NULL, NULL, '2025-12-15 02:26:39', '2025-12-15 02:26:39'),
(30, 'App\\Models\\User', 5, 'auth_token', 'd9c2f8a370ee9d537ad406852f1a548710b1e03fd71ba4a608728f6ba72793e8', '[\"*\"]', NULL, NULL, '2025-12-15 03:23:29', '2025-12-15 03:23:29'),
(31, 'App\\Models\\User', 5, 'auth_token', 'cc1c05cb5e4fb40e7ab2056268dae403117832aec0fc304da0d48ac311de32b4', '[\"*\"]', NULL, NULL, '2025-12-15 03:27:22', '2025-12-15 03:27:22'),
(32, 'App\\Models\\User', 5, 'auth_token', '3e4f48c48e584effb30a9e93d7451d85da15cbf56362c18aafcd347c80c7af62', '[\"*\"]', NULL, NULL, '2025-12-15 06:13:45', '2025-12-15 06:13:45'),
(33, 'App\\Models\\User', 5, 'auth_token', '15c7940ad6c9c97d71e2711af58454b5c05c93a224f733557b961c5e50e54969', '[\"*\"]', NULL, NULL, '2025-12-15 06:20:32', '2025-12-15 06:20:32'),
(34, 'App\\Models\\User', 5, 'auth_token', '595abe2ff5273f79465a26c50eab3bf4a3873193e5a0280455811702b562622e', '[\"*\"]', NULL, NULL, '2025-12-15 07:50:49', '2025-12-15 07:50:49'),
(35, 'App\\Models\\User', 5, 'auth_token', '69b11e9adc782584f185a8f77e4dd13448ddf79c04c2f31eab4e9fbe7a1ece93', '[\"*\"]', NULL, NULL, '2025-12-16 02:19:42', '2025-12-16 02:19:42'),
(36, 'App\\Models\\User', 5, 'auth_token', 'dabdec5248498404f3b2d6e7a7fb7fc6241c00c5e681479a74d592b595e621a7', '[\"*\"]', NULL, NULL, '2025-12-16 09:28:31', '2025-12-16 09:28:31'),
(37, 'App\\Models\\User', 5, 'auth_token', '471c9c31a6c7af171b7b39e99f748a6f04f6f14197ba80bb29e6629bdf4ebd26', '[\"*\"]', NULL, NULL, '2025-12-17 02:26:42', '2025-12-17 02:26:42'),
(38, 'App\\Models\\User', 5, 'auth_token', '7bca9f441e2cc1e5e853d500ffaa13189f1287d04fb71d4bc93da574b27f36ad', '[\"*\"]', NULL, NULL, '2025-12-17 03:15:21', '2025-12-17 03:15:21'),
(39, 'App\\Models\\User', 5, 'auth_token', '86379db06260757226310d9e7278696bed7ecc4c9a7fd2b01fc737f891915842', '[\"*\"]', NULL, NULL, '2025-12-17 03:35:54', '2025-12-17 03:35:54'),
(40, 'App\\Models\\User', 5, 'auth_token', '51372abcc9df6c6a138c35ed5f160dda3117dda892f3dcc06ef30cd8fbc07a73', '[\"*\"]', NULL, NULL, '2025-12-17 03:36:04', '2025-12-17 03:36:04'),
(41, 'App\\Models\\User', 5, 'auth_token', '63368eb4e4d0e8866b3d23008b448ce3af2ffa8eb53966006279fd76344127df', '[\"*\"]', NULL, NULL, '2025-12-17 03:52:31', '2025-12-17 03:52:31'),
(42, 'App\\Models\\User', 5, 'auth_token', 'e6eb969154db187a3269fec735d4e951f40d97036c83c7a6b3e9c88f0722b793', '[\"*\"]', NULL, NULL, '2025-12-18 02:23:07', '2025-12-18 02:23:07'),
(43, 'App\\Models\\User', 5, 'auth_token', '56080d4790c0e193b5ca3738a80d7d724f95c75ab49dcc18ae4b6794dc8711d7', '[\"*\"]', NULL, NULL, '2025-12-18 02:31:53', '2025-12-18 02:31:53'),
(44, 'App\\Models\\User', 5, 'auth_token', 'd0db5b44affb6ff94ff7f8c8fbc2b3b95f83b060bf6884fcb672fc8c3a86e9ec', '[\"*\"]', NULL, NULL, '2025-12-18 02:50:02', '2025-12-18 02:50:02'),
(45, 'App\\Models\\User', 5, 'auth_token', '0a39cda6f4c9f4cacd533c9df15410b764b560630c8459d1a35659351b59ae21', '[\"*\"]', NULL, NULL, '2025-12-18 03:14:56', '2025-12-18 03:14:56'),
(46, 'App\\Models\\User', 5, 'auth_token', '2f664227dfc1eb89b48c1c065551fedb11d2b01f6fc442ad53442807f49445fb', '[\"*\"]', NULL, NULL, '2025-12-18 03:25:19', '2025-12-18 03:25:19'),
(47, 'App\\Models\\User', 5, 'auth_token', 'f1cfeea65c1880cf126affaf4443f397d31a1a075fb58969011d91c2147b506a', '[\"*\"]', NULL, NULL, '2025-12-18 14:08:46', '2025-12-18 14:08:46'),
(48, 'App\\Models\\User', 5, 'auth_token', 'bdc6d61825018119526e39bf8cbc0efcf3ca9dd8e8f03f8704d38b5219a15656', '[\"*\"]', NULL, NULL, '2025-12-19 02:23:42', '2025-12-19 02:23:42'),
(49, 'App\\Models\\User', 5, 'auth_token', '33b4c2462355a71f69b8df1a0ddf7d7400e33a982e16e308963029a80128d4fc', '[\"*\"]', NULL, NULL, '2025-12-19 04:34:08', '2025-12-19 04:34:08'),
(50, 'App\\Models\\User', 5, 'auth_token', 'dfc88934e6776618012baf6b5c8105430edf12f9f00dd78ab67aa77c2818bff9', '[\"*\"]', NULL, NULL, '2025-12-19 04:34:12', '2025-12-19 04:34:12'),
(51, 'App\\Models\\User', 5, 'auth_token', 'cbc51d7f12396603c63837646ef4a45b8f0580f0afd4e7accfe33ed8d46fce9f', '[\"*\"]', NULL, NULL, '2025-12-19 07:46:20', '2025-12-19 07:46:20'),
(52, 'App\\Models\\User', 5, 'auth_token', 'e0ec26244f70fdabf0047ff89a2c8a6254cf132ef1385ef7e1b5e0f4930261b4', '[\"*\"]', NULL, NULL, '2025-12-19 08:18:59', '2025-12-19 08:18:59'),
(53, 'App\\Models\\User', 5, 'auth_token', '27258cf523a4ca0db0c8677e2c0257cdf7ab7d35ade6338d12c7aa4a740e673f', '[\"*\"]', NULL, NULL, '2025-12-19 09:01:14', '2025-12-19 09:01:14'),
(54, 'App\\Models\\User', 5, 'auth_token', '423d27cf3221dc8162bab8da5dae73845e901d662bfbfa5a30e018f37db9a4d5', '[\"*\"]', NULL, NULL, '2025-12-21 11:26:26', '2025-12-21 11:26:26'),
(55, 'App\\Models\\User', 5, 'auth_token', '3821d0f43ffaeddb5a24ad8d0ecd28f36444b045f8cecdbfc7f144cc9a606edf', '[\"*\"]', NULL, NULL, '2025-12-21 11:28:29', '2025-12-21 11:28:29'),
(56, 'App\\Models\\User', 7, 'auth_token', '2778a0e8008fe3d6acda24855ea2889e5c066ac62a7c760a8a2638eaa67870a1', '[\"*\"]', NULL, NULL, '2025-12-21 14:21:14', '2025-12-21 14:21:14'),
(57, 'App\\Models\\User', 5, 'auth_token', '148ef83734c43706864cd328fcdd5a4a6ff6ced855e7c6097ba9991ee45589d0', '[\"*\"]', NULL, NULL, '2025-12-21 14:25:27', '2025-12-21 14:25:27'),
(58, 'App\\Models\\User', 7, 'auth_token', '6df9da628ca4814f2f8ea4afaf0f83670ba117f1469051b125b859b0a8cf53ed', '[\"*\"]', NULL, NULL, '2025-12-21 14:33:30', '2025-12-21 14:33:30'),
(59, 'App\\Models\\User', 5, 'auth_token', 'a53f94d81ad53652ec01aebbec904151838cb553eb048ca064cca4b836888004', '[\"*\"]', NULL, NULL, '2025-12-21 14:46:36', '2025-12-21 14:46:36'),
(60, 'App\\Models\\User', 5, 'auth_token', 'df682c7a545029703ca803604ab6fc34158f5dcfbe93f54abfb47b3d451f7fcb', '[\"*\"]', '2025-12-21 15:56:01', NULL, '2025-12-21 14:51:27', '2025-12-21 15:56:01'),
(61, 'App\\Models\\User', 7, 'auth_token', 'b18a8a80cc89cf8987793cbf1b3a1aa000fe57ae05ac05bdae59ea6a832f85b4', '[\"*\"]', '2025-12-21 16:20:01', NULL, '2025-12-21 15:56:34', '2025-12-21 16:20:01'),
(62, 'App\\Models\\User', 5, 'auth_token', '6d189b144248ba8591c8f01b2448f0897f75c60af2a0de131365a0c4c3169c72', '[\"*\"]', '2025-12-22 02:29:32', NULL, '2025-12-22 02:27:45', '2025-12-22 02:29:32'),
(63, 'App\\Models\\User', 7, 'auth_token', '1efe13d07780001cb21759b8259e2c7f434425aff47587e8ab7b2e8ae7e374a0', '[\"*\"]', '2025-12-22 02:40:06', NULL, '2025-12-22 02:30:58', '2025-12-22 02:40:06'),
(64, 'App\\Models\\User', 5, 'auth_token', '6e6b2ac9c42b5c27f75f0a00330bda229c5d0db4f100f309b95ebf90f8995c18', '[\"*\"]', '2025-12-22 03:33:42', NULL, '2025-12-22 02:40:16', '2025-12-22 03:33:42'),
(65, 'App\\Models\\User', 7, 'auth_token', '8f36b26e4aa00b2c6db647f56f8e38996035e09cc100cd7c841f7f15dc588904', '[\"*\"]', '2025-12-22 09:51:02', NULL, '2025-12-22 03:34:22', '2025-12-22 09:51:02'),
(66, 'App\\Models\\User', 5, 'auth_token', '7302f3ecfc52dd4280fd83238b7b35940f14b293b71ca34d759d08f5f2e1bd6c', '[\"*\"]', '2025-12-22 09:45:25', NULL, '2025-12-22 09:45:15', '2025-12-22 09:45:25'),
(67, 'App\\Models\\User', 5, 'auth_token', '206f0cf424323c5be211071eeba965bcdcbf013db0ea6602c7eef383f1941bd2', '[\"*\"]', '2025-12-23 02:16:48', NULL, '2025-12-23 02:15:05', '2025-12-23 02:16:48'),
(68, 'App\\Models\\User', 7, 'auth_token', '92f615fcd0a9d4f13f5338ddba73a65534b2ef98976ce129a66cfaf2c3cb293c', '[\"*\"]', '2025-12-23 02:18:17', NULL, '2025-12-23 02:17:10', '2025-12-23 02:18:17'),
(69, 'App\\Models\\User', 5, 'auth_token', '76a8c26b79e948e3d79bb6074c548065d2e1b1fd268e4e256fa32e4571036e7e', '[\"*\"]', '2025-12-23 03:26:35', NULL, '2025-12-23 02:18:24', '2025-12-23 03:26:35'),
(70, 'App\\Models\\User', 5, 'auth_token', 'f1f4e3a5995103780e6b3ec365ce31cd2c2bc0ae8e72afccdb7763fbc999dc2f', '[\"*\"]', '2025-12-23 03:47:12', NULL, '2025-12-23 03:27:39', '2025-12-23 03:47:12'),
(71, 'App\\Models\\User', 5, 'auth_token', '6a68eabc5c6ab715e64b90d6c968134f618d48514527448b6183a24ae0fb0634', '[\"*\"]', '2025-12-23 03:50:51', NULL, '2025-12-23 03:47:18', '2025-12-23 03:50:51'),
(72, 'App\\Models\\User', 5, 'auth_token', '64cc3e7e8885ed67dc57cc6070908cab540d645171c4f803cc674b9da28168dd', '[\"*\"]', '2025-12-23 04:34:15', NULL, '2025-12-23 04:20:58', '2025-12-23 04:34:15'),
(73, 'App\\Models\\User', 5, 'auth_token', '5af3f20f6fda8f729aea00ad5fa563d6624c56be5ce483d9fc270ca5856cadee', '[\"*\"]', '2025-12-23 06:16:04', NULL, '2025-12-23 04:34:16', '2025-12-23 06:16:04'),
(74, 'App\\Models\\User', 5, 'auth_token', 'cd8160592e9722051dba253f44389f1e638de7941855362e7b18e64187df222e', '[\"*\"]', '2025-12-23 06:26:43', NULL, '2025-12-23 06:18:39', '2025-12-23 06:26:43'),
(75, 'App\\Models\\User', 5, 'auth_token', '9555301552fb0ec64f935a33dfbfe7bdac8460c9e19b4a07feacbf2fe760cfc9', '[\"*\"]', '2025-12-23 07:30:20', NULL, '2025-12-23 06:27:26', '2025-12-23 07:30:20'),
(76, 'App\\Models\\User', 7, 'auth_token', 'd31c4f5ef28c9228a11f5700a4a568a3d08ff2ee98a48b09ad32bce40bf57a5d', '[\"*\"]', '2025-12-23 07:36:47', NULL, '2025-12-23 07:34:39', '2025-12-23 07:36:47'),
(77, 'App\\Models\\User', 5, 'auth_token', '0b24f2e389d50f7f6e148947af145331b5bf73a62397b0a87380eee3121c8f47', '[\"*\"]', '2025-12-23 08:24:17', NULL, '2025-12-23 07:36:52', '2025-12-23 08:24:17'),
(78, 'App\\Models\\User', 7, 'auth_token', '6289631a54ee44be623a46c15214f79e7cb542111a4294a3830ce757ff08931a', '[\"*\"]', '2025-12-23 08:30:19', NULL, '2025-12-23 08:24:49', '2025-12-23 08:30:19'),
(79, 'App\\Models\\User', 5, 'auth_token', 'fb2746256124ee9bdb675417f6b14ba1862f806698b9424f452a3c5b29164369', '[\"*\"]', '2025-12-23 08:34:32', NULL, '2025-12-23 08:30:21', '2025-12-23 08:34:32'),
(80, 'App\\Models\\User', 7, 'auth_token', '38dd92f859d1063853f7e72a022e22f0d150ecdc170071124b5e3bddef972064', '[\"*\"]', '2025-12-23 08:34:47', NULL, '2025-12-23 08:33:27', '2025-12-23 08:34:47'),
(81, 'App\\Models\\User', 5, 'auth_token', 'd076a804d8cc8454f98f4a70f180ed326c011191ad374b6e20a49f5fe16d98ce', '[\"*\"]', '2025-12-23 09:50:27', NULL, '2025-12-23 08:59:06', '2025-12-23 09:50:27'),
(82, 'App\\Models\\User', 5, 'auth_token', 'f328719a0eef5e251b5b84238b6c561813f6a4db14e0d0f90f7da0bfeeb24860', '[\"*\"]', '2025-12-24 06:47:17', NULL, '2025-12-24 02:49:49', '2025-12-24 06:47:17'),
(83, 'App\\Models\\User', 7, 'auth_token', '192ab347069c14d4bfc30073e7485f2670188345a88ab1069d80aa10bef5f410', '[\"*\"]', '2025-12-24 06:47:20', NULL, '2025-12-24 05:41:33', '2025-12-24 06:47:20'),
(84, 'App\\Models\\User', 5, 'auth_token', 'a60d65f0cf0dd1085cb05f116db6fef728092b8712e677453e1a69e1f56fe936', '[\"*\"]', '2025-12-24 08:04:46', NULL, '2025-12-24 06:47:36', '2025-12-24 08:04:46'),
(85, 'App\\Models\\User', 7, 'auth_token', 'a11bcb82e29737c603d402691a4510d4c8079b84c99fd20b4ebd8d6853829abf', '[\"*\"]', '2025-12-24 08:04:55', NULL, '2025-12-24 07:40:25', '2025-12-24 08:04:55'),
(86, 'App\\Models\\User', 5, 'auth_token', 'f35bf59353dbbc9fa641a9e4fe8da88c0558d246f473c605be373e5c1c71e2ab', '[\"*\"]', '2025-12-24 09:54:53', NULL, '2025-12-24 08:05:36', '2025-12-24 09:54:53'),
(87, 'App\\Models\\User', 7, 'auth_token', '479f1a91920cffc0d5e54b7d416b97ffc987b284620bd2ed75aee5cbbae45b4e', '[\"*\"]', '2025-12-24 08:07:31', NULL, '2025-12-24 08:05:50', '2025-12-24 08:07:31'),
(88, 'App\\Models\\User', 7, 'auth_token', 'f7ef4444d3599e711f3a44dae197e9951fb582810ef94caacb20d6799d4021f8', '[\"*\"]', '2025-12-24 09:13:13', NULL, '2025-12-24 08:07:48', '2025-12-24 09:13:13'),
(89, 'App\\Models\\User', 7, 'auth_token', '16ae5191870156045a4a85c93f45a818a04ba2652172561654f6bf3520296824', '[\"*\"]', '2025-12-24 09:16:33', NULL, '2025-12-24 09:13:31', '2025-12-24 09:16:33'),
(90, 'App\\Models\\User', 7, 'auth_token', '758c3fa477d968d4385331cb078e7b059b07e4041c6691927ea1b6e3a9d521b8', '[\"*\"]', '2025-12-24 09:22:01', NULL, '2025-12-24 09:16:47', '2025-12-24 09:22:01'),
(91, 'App\\Models\\User', 7, 'auth_token', '628f38a70e5ffb6bb6b78541f0b5217444ecba96ea373de19891caefa64377dd', '[\"*\"]', '2025-12-24 09:27:33', NULL, '2025-12-24 09:23:25', '2025-12-24 09:27:33'),
(92, 'App\\Models\\User', 7, 'auth_token', '50dc968fef117abc0392f3739898d3e20ca28077bf47104517e4333b87f1b335', '[\"*\"]', '2025-12-24 09:54:38', NULL, '2025-12-24 09:28:23', '2025-12-24 09:54:38'),
(93, 'App\\Models\\User', 5, 'auth_token', '5dfd34219ae976e2786821eb463657f79fb493f388fe8c844fde7a0c5857c851', '[\"*\"]', '2025-12-25 03:17:24', NULL, '2025-12-25 02:16:52', '2025-12-25 03:17:24'),
(94, 'App\\Models\\User', 7, 'auth_token', '85561f9fa725c5588f6cfe6952cb0eb70a08180db749b9bbf0b0a2aa2f31400f', '[\"*\"]', '2025-12-25 03:17:17', NULL, '2025-12-25 02:16:58', '2025-12-25 03:17:17');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('sM8tWvr5ajup6zUKLFVHAnT1qL0JPsq0t39SKzxQ', NULL, '172.18.0.1', 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibVBzY3A1Y054NTlUU2psVjF6NWM2aTRSaTZ1dDhLbTQweVR0YmJoWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766550854);

-- --------------------------------------------------------

--
-- Table structure for table `social_formats`
--

CREATE TABLE `social_formats` (
  `id` bigint UNSIGNED NOT NULL,
  `platform_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `width` int NOT NULL,
  `height` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_formats`
--

INSERT INTO `social_formats` (`id`, `platform_id`, `name`, `width`, `height`, `created_at`, `updated_at`) VALUES
(13, 1, 'Square Post', 1080, 1080, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(14, 1, 'Portrait Post', 1080, 1350, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(15, 1, 'Story / Reel', 1080, 1920, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(16, 2, 'Post (Landscape)', 1200, 630, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(17, 2, 'Post (Square)', 1200, 1200, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(18, 2, 'Cover Photo', 820, 312, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(19, 3, 'Thumbnail', 1280, 720, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(20, 4, 'Video', 1080, 1920, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(21, 5, 'Post', 1600, 900, '2025-12-19 06:33:45', '2025-12-19 06:33:45'),
(22, 6, 'Post', 1200, 1200, '2025-12-19 06:33:45', '2025-12-19 06:33:45');

-- --------------------------------------------------------

--
-- Table structure for table `social_platforms`
--

CREATE TABLE `social_platforms` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text-gray-500',
  `bg` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bg-gray-100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_platforms`
--

INSERT INTO `social_platforms` (`id`, `name`, `color`, `bg`, `created_at`, `updated_at`) VALUES
(1, 'Instagram', 'text-pink-500', 'bg-pink-100', '2025-12-19 06:29:02', '2025-12-19 06:29:02'),
(2, 'Facebook', 'text-blue-600', 'bg-blue-100', '2025-12-19 06:29:02', '2025-12-19 06:29:02'),
(3, 'YouTube', 'text-red-500', 'bg-red-100', '2025-12-19 06:29:02', '2025-12-19 06:29:02'),
(4, 'TikTok', 'text-gray-800', 'bg-gray-200', '2025-12-19 06:29:02', '2025-12-19 06:29:02'),
(5, 'Twitter', 'text-sky-500', 'bg-sky-100', '2025-12-19 06:29:02', '2025-12-19 06:29:02'),
(6, 'LinkedIn', 'text-blue-700', 'bg-blue-100', '2025-12-19 06:29:02', '2025-12-19 06:29:02'),
(15, 'jasmine', 'text-purple-500', 'bg-purple-100', '2025-12-24 03:54:18', '2025-12-24 03:54:18');

-- --------------------------------------------------------

--
-- Table structure for table `speakers`
--

CREATE TABLE `speakers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `topics` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `speakers`
--

INSERT INTO `speakers` (`id`, `name`, `role`, `organization`, `location`, `email`, `phone`, `bio`, `topics`, `avatar`, `cover`, `social`, `created_at`, `updated_at`) VALUES
(3, 'Dr. Woramet Rattan', 'Senior AI Researcher', 'Dinsor Tech Lab', 'Bangkok, Thailand', 'woramet@dinsor.com', '+66 81 111 2222', 'Expert in AI and Machine Learning with a passion for integrating technology into education. Leading the Dinsor Brain project.', 'AI, Machine Learning, EdTech', 'https://api.dicebear.com/7.x/avataaars/svg?seed=woramet', 'https://placehold.co/1200x400/ffe4e6/5d5d5d?text=AI+Research', '{\"twitter\": \"@worametAI\", \"website\": \"dinsor.com\", \"linkedin\": \"linkedin.com/in/woramet\"}', '2025-12-17 07:57:27', '2025-12-17 07:57:27'),
(4, 'Ariya Suksabai', 'Lead UX/UI Designer', 'Creative Pastel Co.', 'Chiang Mai, Thailand', 'ariya@pastel.co', '+66 89 555 6666', 'Obsessed with user experience and pastel color palettes. Believes that software should be both functional and cute.', 'UX Design, UI Patterns, Design Thinking', 'https://api.dicebear.com/7.x/avataaars/svg?seed=ariya', 'https://placehold.co/1200x400/dbeafe/5d5d5d?text=Design+Thinking', '{\"twitter\": \"@ariya_design\", \"linkedin\": \"linkedin.com/in/ariya\"}', '2025-12-17 07:57:27', '2025-12-17 07:57:27'),
(5, 'John Doe', 'Full Stack Developer', 'Global Tech Solutions', 'Singapore', 'john.doe@globaltech.sg', '+65 9123 4567', 'Building scalable web applications using Laravel and Vue.js. Open source contributor and coffee lover.', 'Web Development, Laravel, Vue.js, Docker', 'https://api.dicebear.com/7.x/avataaars/svg?seed=john', 'https://placehold.co/1200x400/fef3c7/5d5d5d?text=Coding+Life', '{\"github\": \"github.com/johndoe\", \"website\": \"johndoe.dev\"}', '2025-12-17 07:57:27', '2025-12-17 07:57:27'),
(6, 'Natcha P.', 'Education Consultant', 'Future Schooling', 'Bangkok, Thailand', 'natcha@school.org', NULL, 'Advocating for modern education reform and digital literacy in schools across Southeast Asia.', 'Education, Digital Literacy, Policy', 'https://api.dicebear.com/7.x/avataaars/svg?seed=natcha', 'https://placehold.co/1200x400/d1fae5/5d5d5d?text=Education+Reform', '{\"facebook\": \"facebook.com/natcha.edu\"}', '2025-12-17 07:57:27', '2025-12-17 07:57:27'),
(7, 'Kenji Sato', 'Innovation Strategist', 'Tokyo Innovations', 'Tokyo, Japan', 'kenji@tokyo.jp', '+81 90 1234 5678', 'Connecting businesses with emerging technologies to drive growth. Speaker at multiple international tech conferences.', 'Innovation, Strategy, Startups, Blockchain', 'https://api.dicebear.com/7.x/avataaars/svg?seed=kenji', 'https://placehold.co/1200x400/f3e8ff/5d5d5d?text=Innovation', '{\"twitter\": \"@kenji_inno\", \"linkedin\": \"linkedin.com/in/kenjisato\"}', '2025-12-17 07:57:27', '2025-12-17 07:57:27');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `subscribable_id` bigint UNSIGNED NOT NULL,
  `subscribable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `subscribable_id`, `subscribable_type`, `created_at`, `updated_at`) VALUES
(1, 7, 8, 'App\\Models\\Document', '2025-12-22 09:11:20', '2025-12-22 09:11:20'),
(2, 5, 8, 'App\\Models\\Document', '2025-12-23 02:15:49', '2025-12-23 02:15:49'),
(3, 7, 10, 'App\\Models\\Document', '2025-12-23 02:18:02', '2025-12-23 02:18:02');

-- --------------------------------------------------------

--
-- Table structure for table `taggables`
--

CREATE TABLE `taggables` (
  `tag_id` bigint UNSIGNED NOT NULL,
  `taggable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `taggable_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `color`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'ดดด', '#64748b', 5, '2025-12-23 04:30:13', '2025-12-23 04:30:13'),
(2, 'ดดด', '#64748b', 5, '2025-12-23 04:30:17', '2025-12-23 04:30:17'),
(3, 'สวัสดี', '#64748b', 5, '2025-12-23 04:55:06', '2025-12-23 04:55:06'),
(4, 'สวัสดี', '#64748b', 5, '2025-12-23 04:55:11', '2025-12-23 04:55:11'),
(5, 'สวัสดี', '#64748b', 5, '2025-12-23 04:55:19', '2025-12-23 04:55:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `email`, `role`, `phone`, `location`, `bio`, `avatar`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'jasmine', NULL, NULL, 'jasmine@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$zmFMz6dK21EMXuRFKSxuyOI1lt8hVV8P6mpnpWCTp7JA8ULKub7WC', NULL, '2025-12-12 02:42:59', '2025-12-12 02:42:59'),
(5, 'Admin Dinsor', 'Admin', 'Dinsor', 'admin@gmail.com', 'Programmer', '0225557896', 'asok', 'i have no idea', '/storage/avatars/LbG3IMZPfQk0SrdcmRcgHgvm2Jtm33YEAy0kchSS.png', NULL, '$2y$12$F5X4qjiRjbLeujkLszIsK.U49Yu/VNRBp0Zj8Vx3TgKBqtFD6cu9m', NULL, '2025-12-12 03:16:16', '2025-12-23 02:51:03'),
(6, 'kaikhem', NULL, NULL, 'kaikhem@dinsorbrain.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$YIuzrUn6rKJO.MqLfLMWPeRlU3eNsDlAnR39WEodSgfxjyJ9SrtSa', NULL, '2025-12-12 06:48:38', '2025-12-12 06:48:38'),
(7, 'dinsor', NULL, NULL, 'dinsor@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$VXaBt1MRhWh35iyf8dWmpORPw/4CNq/4ihQHa2EmAjnhSZDZewCtu', NULL, '2025-12-21 14:20:48', '2025-12-21 14:20:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `archive_categories`
--
ALTER TABLE `archive_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `collections_share_token_unique` (`share_token`),
  ADD KEY `collections_parent_id_foreign` (`parent_id`),
  ADD KEY `collections_created_by_foreign` (`created_by`),
  ADD KEY `collections_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `collection_user`
--
ALTER TABLE `collection_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `collection_user_collection_id_user_id_unique` (`collection_id`,`user_id`),
  ADD KEY `collection_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `creative_assets`
--
ALTER TABLE `creative_assets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `creative_assets_category_id_foreign` (`category_id`);

--
-- Indexes for table `creative_categories`
--
ALTER TABLE `creative_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `creative_categories_slug_unique` (`slug`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_collection_id_foreign` (`collection_id`),
  ADD KEY `documents_parent_id_foreign` (`parent_id`),
  ADD KEY `documents_created_by_foreign` (`created_by`),
  ADD KEY `documents_updated_by_foreign` (`updated_by`),
  ADD KEY `documents_archive_category_id_foreign` (`archive_category_id`);

--
-- Indexes for table `document_activities`
--
ALTER TABLE `document_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_activities_user_id_foreign` (`user_id`),
  ADD KEY `document_activities_document_id_created_at_index` (`document_id`,`created_at`);

--
-- Indexes for table `document_comments`
--
ALTER TABLE `document_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_comments_document_id_foreign` (`document_id`),
  ADD KEY `document_comments_user_id_foreign` (`user_id`),
  ADD KEY `document_comments_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `document_user`
--
ALTER TABLE `document_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `document_user_document_id_user_id_unique` (`document_id`,`user_id`),
  ADD KEY `document_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fav_user_item_unique` (`user_id`,`favoritable_id`,`favoritable_type`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `items_user_id_foreign` (`user_id`),
  ADD KEY `items_parent_id_foreign` (`parent_id`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_is_read_index` (`user_id`,`is_read`),
  ADD KEY `notifications_created_at_index` (`created_at`);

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
-- Indexes for table `social_formats`
--
ALTER TABLE `social_formats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `social_formats_platform_id_foreign` (`platform_id`);

--
-- Indexes for table `social_platforms`
--
ALTER TABLE `social_platforms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `speakers`
--
ALTER TABLE `speakers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_user_item_unique` (`user_id`,`subscribable_id`,`subscribable_type`);

--
-- Indexes for table `taggables`
--
ALTER TABLE `taggables`
  ADD KEY `taggables_tag_id_foreign` (`tag_id`),
  ADD KEY `taggables_taggable_type_taggable_id_index` (`taggable_type`,`taggable_id`),
  ADD KEY `taggables_user_id_foreign` (`user_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tags_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `archive_categories`
--
ALTER TABLE `archive_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `collection_user`
--
ALTER TABLE `collection_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `creative_assets`
--
ALTER TABLE `creative_assets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `creative_categories`
--
ALTER TABLE `creative_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `document_activities`
--
ALTER TABLE `document_activities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `document_comments`
--
ALTER TABLE `document_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `document_user`
--
ALTER TABLE `document_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `social_formats`
--
ALTER TABLE `social_formats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `social_platforms`
--
ALTER TABLE `social_platforms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `speakers`
--
ALTER TABLE `speakers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `collections`
--
ALTER TABLE `collections`
  ADD CONSTRAINT `collections_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `collections_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collections_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `collection_user`
--
ALTER TABLE `collection_user`
  ADD CONSTRAINT `collection_user_collection_id_foreign` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collection_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `creative_assets`
--
ALTER TABLE `creative_assets`
  ADD CONSTRAINT `creative_assets_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `creative_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_archive_category_id_foreign` FOREIGN KEY (`archive_category_id`) REFERENCES `archive_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_collection_id_foreign` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `document_activities`
--
ALTER TABLE `document_activities`
  ADD CONSTRAINT `document_activities_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `document_comments`
--
ALTER TABLE `document_comments`
  ADD CONSTRAINT `document_comments_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `document_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_user`
--
ALTER TABLE `document_user`
  ADD CONSTRAINT `document_user_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `social_formats`
--
ALTER TABLE `social_formats`
  ADD CONSTRAINT `social_formats_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `social_platforms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `taggables`
--
ALTER TABLE `taggables`
  ADD CONSTRAINT `taggables_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `taggables_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tags`
--
ALTER TABLE `tags`
  ADD CONSTRAINT `tags_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
