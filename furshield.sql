-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 01:50 AM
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
-- Database: `furshield`
--

-- --------------------------------------------------------

--
-- Table structure for table `adoption_requests`
--

CREATE TABLE `adoption_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pet_id` bigint(20) UNSIGNED NOT NULL,
  `pet_owner_id` bigint(20) UNSIGNED NOT NULL,
  `pet_name` varchar(255) NOT NULL,
  `shelter_id` bigint(20) UNSIGNED NOT NULL,
  `shelter_email` varchar(255) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `adoption_requests`
--

INSERT INTO `adoption_requests` (`id`, `pet_id`, `pet_owner_id`, `pet_name`, `shelter_id`, `shelter_email`, `reason`, `status`, `created_at`, `updated_at`) VALUES
(1, 9, 12, 'Beanie', 11, 'shelter@gmail.com', NULL, 'pending', '2025-09-15 18:04:05', '2025-09-15 18:04:05'),
(2, 10, 15, 'Murphy', 11, 'shelter@gmail.com', NULL, 'approved', '2025-09-15 18:19:26', '2025-09-15 18:19:57');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pet_id` bigint(20) UNSIGNED NOT NULL,
  `vet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `appointment_date_time` datetime NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `pet_id`, `vet_id`, `appointment_date_time`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(7, 15, 11, 2, '2025-09-26 16:00:00', 'chiku is sick', 'pending', '2025-09-15 16:30:58', '2025-09-15 16:30:58');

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
(2, 'Food', '2025-09-13 02:28:55', '2025-09-13 02:28:55'),
(3, 'Grooming', '2025-09-13 02:29:37', '2025-09-13 02:29:37'),
(4, 'Toys', '2025-09-13 02:29:48', '2025-09-13 02:29:48'),
(7, 'Beds', '2025-09-15 18:24:26', '2025-09-15 18:24:26');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `first_name`, `last_name`, `email`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Yumna', 'Hussain', 'yumna@gmail.com', '0321-3880737', 'I love furshield. they made the adoption process for my pets so much easier and stress-free.', '2025-09-15 09:08:09', '2025-09-15 09:08:09'),
(2, 'Yumna', 'Hussain', 'user@gmail.com', '0321-3880737', 'I love furshield, they made the adoption process for my pets really easy and stress-free!', '2025-09-15 17:04:39', '2025-09-15 17:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `health_records`
--

CREATE TABLE `health_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pet_id` bigint(20) UNSIGNED NOT NULL,
  `vaccination_name` varchar(255) DEFAULT NULL,
  `vaccination_date` date DEFAULT NULL,
  `allergies` varchar(255) DEFAULT NULL,
  `illnesses` varchar(255) DEFAULT NULL,
  `treatment_history` text DEFAULT NULL,
  `milestones` varchar(255) DEFAULT NULL,
  `insurance_policy` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `health_records`
--

INSERT INTO `health_records` (`id`, `user_id`, `pet_id`, `vaccination_name`, `vaccination_date`, `allergies`, `illnesses`, `treatment_history`, `milestones`, `insurance_policy`, `created_at`, `updated_at`) VALUES
(6, 15, 10, 'Rabies, DHPP (Distemper, Hepatitis, Parvovirus, Parainfluenza), Bordetella, Leptospirosis', '2018-04-04', 'Chicken-based treats, certain grass pollens', 'Eye Infection (2021) ,Mild ear infection (Jan 2024), seasonal skin allergies', 'Ear drops (Otomax) for 2 weeks, antihistamines during allergy season', 'Adopted (Apr 2018), First grooming (May 2018), Learned “Sit” (Jun 2018), Completed basic training (Dec 2018), Learned certain tricks and to fetch ball (June 2020)', 1, '2025-09-15 16:09:00', '2025-09-15 16:09:00'),
(7, 15, 11, 'Polyomavirus vaccine (common for parrots), Psittacosis screening', '2021-05-06', 'None known', 'Minor feather plucking (Sep 2023), Vitamin A deficiency (treated)', 'Vitamin A supplements, improved diet, beak trim (Nov 2023)', 'Hatched (Mar 2023), Hand-tamed (Jun 2023), First flight (Jul 2023), First molt (Feb 2024)', 1, '2025-09-15 16:20:49', '2025-09-15 16:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `health_record_images`
--

CREATE TABLE `health_record_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `health_record_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `health_record_images`
--

INSERT INTO `health_record_images` (`id`, `health_record_id`, `image_path`, `created_at`, `updated_at`) VALUES
(8, 6, 'health_records_images/FA7ZCdlmkTe3kp9iXfCkt7NypLMR7VlCNJJfpARO.png', '2025-09-15 16:09:00', '2025-09-15 16:09:00'),
(9, 6, 'health_records_images/NeVnA8ykzP6QRSe0aETC4dL3xyUMWs0WMwfNr7B5.png', '2025-09-15 16:09:00', '2025-09-15 16:09:00'),
(10, 7, 'health_records_images/QMADeUzfGfukiHwfUozeDHz4YBoVrrWBbCn8LRDE.jpg', '2025-09-15 16:20:49', '2025-09-15 16:20:49');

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
(4, '2025_09_10_061227_create_shelterpets_table', 1),
(7, '2025_09_10_180552_create_shelter_pets_table', 1),
(15, '2025_09_09_153245_create_products_table', 2),
(16, '2025_09_09_161441_create_categories_table', 2),
(17, '2025_09_09_171933_create_vets_table', 2),
(18, '2025_09_10_090811_create_contacts_table', 2),
(19, '2025_09_10_110302_create__owners_table', 2),
(20, '2025_09_11_082716_create_users_table', 2),
(21, '2025_09_12_114738_add_profile_picture_and_address_to_users_table', 2),
(22, '2025_09_12_185236_create_orders_table', 2),
(23, '2025_09_12_204808_create_pets_table', 2),
(24, '2025_09_13_093622_add_status_to_orders_table', 3),
(25, '2025_09_13_101631_add_columns_to_pets_table', 4),
(26, '2025_09_13_105950_create_appointments_table', 5),
(27, '2025_09_15_170737_health_records', 6),
(28, '2025_09_15_171304_create_health_record_images_table', 7),
(29, '2025_09_15_165709_create_adoption_requests_table', 8),
(30, '2025_09_15_202602_add_status_to_appointments_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `zip_code` varchar(255) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`items`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `city`, `zip_code`, `payment_method`, `total_price`, `status`, `items`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Yumna', 'yumna@gmail.com', '0321-3880737', 'House no 123, Street No. 12', 'Karachi', '75100', 'COD', 2500.00, 'pending', '[{\"id\":1,\"name\":\"Pedigree\",\"price\":2500,\"image\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1757754720_pedigree.jpg\",\"quantity\":1}]', '2025-09-15 08:51:04', '2025-09-15 08:51:04'),
(2, NULL, 'Yumna', 'yumna@gmail.com', '0321-3880737', 'House no 123, Street No. 12', 'Karachi', '75100', 'COD', 15200.00, 'pending', '[{\"id\":5,\"name\":\"Green Pet Cave Bed\",\"price\":3800,\"image\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1757766890_cat2.jpg\",\"quantity\":4}]', '2025-09-15 08:55:31', '2025-09-15 08:55:31'),
(3, NULL, 'Yumna', 'yumna@gmail.com', '0321-3880737', 'House no 123, Street No. 12', 'Karachi', '75100', 'COD', 2355.00, 'pending', '[{\"id\":2,\"name\":\"Jinx\",\"price\":2355,\"image\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1757754778_jinx.jpg\",\"quantity\":1}]', '2025-09-15 08:56:16', '2025-09-15 08:56:16'),
(4, 13, 'Saba', 'saba@gmail.com', '0332-78654321', 'North Nazimabad block 7', 'Karachi', '76500', 'COD', 25000.00, 'pending', '[{\"id\":15,\"name\":\"Whiskas Purrfectly Chicken\",\"price\":5000,\"image\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1757768256_food3.jpg\",\"quantity\":5}]', '2025-09-15 09:22:30', '2025-09-15 09:22:30'),
(5, 15, 'Yumna', 'user@gmail.com', '0321-3880737', 'House no 45, Pechs Block 2', 'Karachi', '75100', 'COD', 5000.00, 'pending', '[{\"id\":1,\"name\":\"Pedigree\",\"price\":2500,\"image\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1757754720_pedigree.jpg\",\"quantity\":2}]', '2025-09-15 17:03:06', '2025-09-15 17:03:06'),
(6, 15, 'Yumna', 'user@gmail.com', '0321-3880737', 'House no 45, Pechs Block 2', 'Karachi', '75100', 'COD', 3800.00, 'pending', '[{\"id\":5,\"name\":\"Green Pet Cave Bed\",\"price\":3800,\"image\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1757766890_cat2.jpg\",\"quantity\":1}]', '2025-09-15 17:03:33', '2025-09-15 17:03:33'),
(7, 15, 'Yumna', 'user@gmail.com', '0321-3880737', 'House no 45, Pechs Block 2', 'Karachi', '75100', 'COD', 20000.00, 'pending', '[{\"id\":15,\"name\":\"Whiskas Purrfectly Chicken\",\"price\":5000,\"image\":\"http:\\/\\/127.0.0.1:8000\\/uploads\\/1757768256_food3.jpg\",\"quantity\":4}]', '2025-09-15 17:04:05', '2025-09-15 17:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `owners`
--

CREATE TABLE `owners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `address` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `species` varchar(255) NOT NULL,
  `health_status` varchar(255) NOT NULL DEFAULT 'healthy',
  `adoption_status` varchar(255) NOT NULL DEFAULT 'available',
  `description` text DEFAULT NULL,
  `breed` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `name`, `species`, `health_status`, `adoption_status`, `description`, `breed`, `age`, `image`, `user_id`, `created_at`, `updated_at`) VALUES
(9, 'Beanie', 'Felis catus', 'healthy', 'available', NULL, 'Munchkin', 2, 'uploads/0sJDgoWhjhmZUTu1rdT5RKtD75L4tYMp4yGXW0U7.jpg', 12, '2025-09-15 09:26:50', '2025-09-15 09:26:50'),
(10, 'Murphy', 'Canis lupus familiaris', 'healthy', 'available', 'Murphy is a tiny ball of fluff and charm, with big round eyes and silky ears framing his sweet little face. Always looking freshly groomed, he loves lounging like royalty on patterned floors and has a playful side that shows whenever he flicks his tongue out in that signature cheeky way.\r\nMurphy is a very social dog and can adapt to any environment easily.', 'Shih Tzu', 7, 'uploads/6jFzQbqlybXGta56uFwtV70Txo0XEYpl6681vPrb.jpg', 15, '2025-09-15 15:58:48', '2025-09-15 15:58:48'),
(11, 'Chiku', 'Agapornis', 'healthy', 'available', 'Chiku is a burst of sunshine with his fiery orange face and bright golden feathers that catch every ray of light. His curious black eyes sparkle with mischief, and his little pink beak is always busy exploring or chattering softly. Perched proudly, Chiku brings warmth and energy to every corner of the room, like a tiny flame come to life.', 'Fischer’s Lovebird (Orange)', 6, 'uploads/smXi4US8PlSrArZjnStf78rbdRIOasusNBFHrv0r.jpg', 15, '2025-09-15 16:00:27', '2025-09-15 16:00:27');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `stockqty` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `description`, `image`, `stockqty`, `created_at`, `updated_at`) VALUES
(1, 'Pedigree', 'Food', 2500, 'Pedigree is a trusted brand of puppy food that provides essential nutrients to support your puppy\'s healthy growth and development.', '1757754720_pedigree.jpg', 7, '2025-09-13 04:12:00', '2025-09-13 04:12:00'),
(2, 'Jinx', 'Food', 2355, 'Jinx is a premium puppy food brand focused on providing healthy, human-grade nutrition to support a cat\'s overall well-being.', '1757754778_jinx.jpg', 3, '2025-09-13 04:12:58', '2025-09-13 04:12:58'),
(3, 'Plush Pet Cave Beds', 'Beds', 3500, 'This is a cozy, cave-style cat bed made from soft, plush material. It features a hood with cute cat ears and a hanging toy for play. The enclosed design provides a sense of security and warmth, making it a perfect spot for your cat to rest and relax.', '1757766618_catbed1.jpg', 5, '2025-09-13 07:30:18', '2025-09-13 07:30:18'),
(4, 'Striped Pet House Bed', 'Beds', 4500, 'This is a cute, multicolored pet house with a rabbit ear entrance. The soft, plush material provides a warm and secure shelter for your cat, while the playful design with stars and bunnies adds a fun touch to any room.', '1757766857_cat4.jpg', 3, '2025-09-13 07:34:17', '2025-09-13 07:34:17'),
(5, 'Green Pet Cave Bed', 'Beds', 3800, 'A stylish, forest-green pet bed shaped like a cozy cave. It features subtle white accents and cat ears on top, with a dangling toy inside. The enclosed design and soft lining make it a comfortable and private hideaway for your pet.', '1757766890_cat2.jpg', 9, '2025-09-13 07:34:50', '2025-09-13 07:34:50'),
(6, 'Cat Face Round Bed', 'Beds', 3200, 'This is a plush, round bed with a charming cat face design, complete with whiskers, a heart-shaped nose, and ears. The deep, cushioned interior and soft pink blanket create a warm and inviting spot for your cat to curl up and nap.', '1757766933_cat23.jpg', 7, '2025-09-13 07:35:33', '2025-09-13 07:35:33'),
(7, 'Plush Starry Dog House', 'Beds', 5500, 'This is a soft, house-shaped pet bed with a removable cushion. It\'s made from warm, plush material and features a gray exterior with a starry pattern. It provides a secure and private retreat for small dogs, giving them a cozy place to relax.', '1757767026_dog1.jpg', 8, '2025-09-13 07:37:06', '2025-09-13 07:37:06'),
(8, 'Pink Round Pet Bed', 'Beds', 7000, 'This is a large, open, and plush pink pet bed. It has high, cushioned sides for support and a soft sleeping surface', '1757767117_dog2.jpg', 8, '2025-09-13 07:38:37', '2025-09-13 07:38:37'),
(9, 'Plush & Wood Cat Activity Center', 'Toys', 5000, 'This is a multifunctional toy shaped like a mushroom. It features a scratching post wrapped in sisal rope, a hanging plush ball', '1757767522_toy.jpg', 4, '2025-09-13 07:45:22', '2025-09-13 07:45:22'),
(10, 'Rainbow Braided Pet Leash & Collar Set', 'Toys', 3200, 'This is a handmade leash and collar set crafted from soft, braided cotton rope in pastel rainbow colors. The set features delicate floral accents, making it a stylish and gentle accessory for your small pet.', '1757767551_toys2.jpg', 6, '2025-09-13 07:45:51', '2025-09-13 07:45:51'),
(11, 'Pet Chew Toys Set', 'Toys', 5000, 'This is a durable set of dog toys made from a mix of rubber and braided rope. The collection includes various shapes like balls, bones, and rings', '1757767591_toy3.jpg', 4, '2025-09-13 07:46:31', '2025-09-13 07:46:31'),
(12, 'Pet Paw-Shaped Bath Brush', 'Grooming', 5500, 'This is a cute, paw-shaped pet bath brush designed for easy grooming. It has soft silicone bristles that are gentle on your pet\'s skin and can be filled with shampoo.', '1757768039_groom1.jpg', 3, '2025-09-13 07:53:59', '2025-09-13 07:53:59'),
(13, 'Royal Canin Mother & Babycat', 'Food', 1200, 'This is a specially formulated cat food designed for nursing mothers and their kittens during the first age of development', '1757768174_food1.jpg', 4, '2025-09-13 07:56:14', '2025-09-13 07:56:14'),
(15, 'Whiskas Purrfectly Chicken', 'Food', 5000, 'This is a wet cat food that comes in individual pouches containing tender chicken pieces in natural juices or a rich gravy.', '1757768256_food3.jpg', 6, '2025-09-13 07:57:36', '2025-09-13 07:57:36');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5Av5j5WB9HmImeTUBrd0CCXhUFLnKlAw14XXY9Yy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiZmpXemJOSzRRSTdXREJHY0oyYUNxeVBqWmFrdzU4S3JEUkY2VFVVdyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1757978467),
('GVcYtJiA4FSix4SH8F8LxsxLXVtyJFNAIAGJm5tP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieFVGWkVpNVdtTFIyS25WZjd2eVJFZUV6SVhHVzhISGxWZkdFQTBvSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1757973135),
('TVJo5MXDBOmPRqOiglP0vQH25PAUeVBk7ULTLVqe', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMGgzaHdnenZjZmx2bFhsU0Iwb1A4ZzZVYXBTWHlmTUhKMVpVdFVIbyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWN0cz9jYXRlZ29yeT1CZWRzIjt9czoxNToiYWRtaW5fbG9nZ2VkX2luIjtiOjE7fQ==', 1757978673);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `profile_picture` varchar(255) NOT NULL DEFAULT 'default.jpg',
  `address` varchar(255) DEFAULT NULL,
  `role` enum('user','veterinarian','animal_shelter') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `profile_picture`, `address`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(10, 'Vet', 'vet@gmail.com', NULL, '$2y$12$txMFPmWn9QWSq1dMGpzmKOyPXw3BlBN4Rj2vuhH/hgFBXiPZHEhUi', 'profile_pics/1757945385_68c81e2975290.jpg', 'Abc house, Karachi', 'veterinarian', NULL, '2025-09-15 09:09:45', '2025-09-15 09:09:45'),
(11, 'Animal Shelter', 'shelter@gmail.com', NULL, '$2y$12$FuZxtp2YKhhrvLrZATtrk.kZRNWztD4BfzYmD3.TILflf9DwdpWay', 'profile_pics/1757945789_68c81fbde27dc.jpg', 'Pechs block 2, Karachi', 'animal_shelter', NULL, '2025-09-15 09:16:30', '2025-09-15 09:16:30'),
(12, 'Ghazal', 'ghazal@gmail.com', NULL, '$2y$12$3/KVIR7EtrRN4neZ91amnuaXfNByGpHZiC8F7W1oH2zFe8fE2wDPO', 'profile_pics/1757945900_68c8202caca7f.jpg', 'Pechs block 6, Karachi', 'user', NULL, '2025-09-15 09:18:21', '2025-09-15 09:18:21'),
(13, 'Saba', 'saba@gmail.com', NULL, '$2y$12$/kDminayER8Aw.8Jijrw7eZPGdfdAb9AcXe7IAWh801yIYKm/8JEq', 'profile_pics/1757945987_68c820832f2d3.jpg', 'North Nazimabad, Karachi', 'user', NULL, '2025-09-15 09:19:47', '2025-09-15 09:19:47'),
(15, 'Yumna', 'user@gmail.com', NULL, '$2y$12$rkWCSwmFXDE7yRAZ03uAbOxanvNHH93wSB0hYOn6cRwIwIWg60bra', 'profile_pics/1757969822_68c87d9e12791.jpg', 'House no 45, Pechs Block 2, Karachi', 'user', NULL, '2025-09-15 15:57:02', '2025-09-15 15:57:02');

-- --------------------------------------------------------

--
-- Table structure for table `vets`
--

CREATE TABLE `vets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `experience` int(11) DEFAULT NULL,
  `time_slots` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vets`
--

INSERT INTO `vets` (`id`, `name`, `email`, `contact_no`, `age`, `gender`, `specialization`, `experience`, `time_slots`, `created_at`, `updated_at`) VALUES
(2, 'Hala', 'hala@gmail.com', '1234-7645637', 21, 'Female', 'Veterinary Internal Medicine', 2, '12pm-9pm', '2025-09-15 09:10:35', '2025-09-15 09:14:15'),
(3, 'Alisha', 'alisha@gmail.com', '0212-9874532', 23, 'Female', 'Veterinary Surgery', 3, '9am-3pm', '2025-09-15 09:12:46', '2025-09-15 09:12:46'),
(4, 'Ahmed', 'ahmed@gmail.com', '0334-8907643', 20, 'Male', 'Veterinary Dermatology', 1, '9am-5pm', '2025-09-15 09:13:34', '2025-09-15 09:13:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `adoption_requests_pet_id_foreign` (`pet_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_user_id_foreign` (`user_id`),
  ADD KEY `appointments_pet_id_foreign` (`pet_id`),
  ADD KEY `appointments_vet_id_foreign` (`vet_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `health_records`
--
ALTER TABLE `health_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `health_records_user_id_foreign` (`user_id`),
  ADD KEY `health_records_pet_id_foreign` (`pet_id`);

--
-- Indexes for table `health_record_images`
--
ALTER TABLE `health_record_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `health_record_images_health_record_id_foreign` (`health_record_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `owners_email_unique` (`email`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pets_user_id_foreign` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `vets`
--
ALTER TABLE `vets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vets_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `health_records`
--
ALTER TABLE `health_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `health_record_images`
--
ALTER TABLE `health_record_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `vets`
--
ALTER TABLE `vets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  ADD CONSTRAINT `adoption_requests_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_vet_id_foreign` FOREIGN KEY (`vet_id`) REFERENCES `vets` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `health_records`
--
ALTER TABLE `health_records`
  ADD CONSTRAINT `health_records_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `health_records_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `health_record_images`
--
ALTER TABLE `health_record_images`
  ADD CONSTRAINT `health_record_images_health_record_id_foreign` FOREIGN KEY (`health_record_id`) REFERENCES `health_records` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pets`
--
ALTER TABLE `pets`
  ADD CONSTRAINT `pets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
