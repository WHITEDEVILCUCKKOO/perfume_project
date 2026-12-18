-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 09:09 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `universal_ecommerce_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(254) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password_hash`) VALUES
(1, 'rootadmin', 'admin1234@gmail.com', '$2y$12$cOAPifeOoGpa.RUSiCh0surYVrwNkYNSvX6.xwqL5WrXrVv0MHmNS');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `field_type` enum('text','number','dropdown','textarea','date','boolean') DEFAULT 'text',
  `options` text DEFAULT NULL,
  `required_flag` tinyint(1) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1,
  `root_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_ip_limits`
--

CREATE TABLE `auth_ip_limits` (
  `ip` varchar(45) NOT NULL,
  `failed_attempts` int(11) DEFAULT 0,
  `first_failed_at` datetime DEFAULT NULL,
  `blocked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auth_ip_limits`
--

INSERT INTO `auth_ip_limits` (`ip`, `failed_attempts`, `first_failed_at`, `blocked_until`) VALUES
('::1', 1, '2026-12-11 18:01:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `status`) VALUES
(1, 'Abhi', 'abhi', 'Active'),
(2, 'Bella Vita', 'bella-vita', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `email` varchar(254) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total` decimal(12,2) DEFAULT NULL,
  `status` enum('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `root_id` int(11) DEFAULT NULL,
  `sub_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `other_info` text DEFAULT NULL,
  `original_price` decimal(12,2) DEFAULT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `stock` int(10) UNSIGNED DEFAULT NULL,
  `discount_visibility` enum('Show','Hide') DEFAULT 'Show',
  `status` enum('Draft','Active','Inactive','Archived') DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `sku`, `root_id`, `sub_id`, `brand_id`, `description`, `other_info`, `original_price`, `sale_price`, `stock`, `discount_visibility`, `status`, `created_at`) VALUES
(1, 'Beardo Whisky Smoke Eau De Parfum Men Spicy, Woody - Oudh Perfume For Men Long Lasting, Date Night Fragrance Body Spray For Men, 100ml', 'beardo-whisky-smoke-eau-de-parfum-men-spicy-woody-oudh-perfume-for-men-long-last', '0001', 1, 1, 1, '● SUCCESS SMELLS LIKE WHISKY SMOKE: This utterly masculine fragrance from Beardo is strong, long-lasting that lets you be outlandish with ultimate sophistication. Its unique and intense aroma is sure to raise     your bar (pun intended!).\r\n● FRAGRANCE FAMILY – SPICY, WOODY - OUDH: This artisanal perfume features a unique blend of fragrance from Whiskey along with exotic Oud wood, Tobacco, Cinnamon and Vanilla – truly a bold whiff of indulgence.\r\n● LONG LASTING EDP (EAU DE PARFUM): Beardo Whisky Smoke is a highly concentrated perfume which lasts longer than an EDT (lower concentration). What’s more - its intense base notes, from Oudh, Sandalwood, Patchouli and leather, elevate it further.\r\n● PERFUME BRAND OF THE YEAR, as awarded to Beardo during Channelier FMCG Awards 2021, Beardo’s fragrances are unique and praise-worthy making them perfect for personal use as well as gifting. BEST GIFT FOR MEN | LUXURY PERFUME\r\n● DAY AND NIGHT FRAGRANCE: Beardo Whisky Smoke perfume is EDP helps you slay, whether you are in an all- night party mood or a sophisticated event. ', '● Brand Insights\r\n\r\n● 84% positive ratings from 100K+ customers\r\n\r\n● 100K+ recent orders from this brand\r\n\r\n● 11+ years on Amazon', 7890.00, 2999.00, 99, 'Hide', 'Active', '2026-12-15 10:18:47'),
(2, 'BEARDO Godfather Perfume For Man, 100ml | Aromatic, Spicy Perfume For Men | EAU DE PARFUM | Perfume For Men| Long Lasting Fragrance | Date Night Perfume | Premium Fragrance | Gift for Men | Husband | Boyfriend', 'beardo-godfather-perfume-for-man-100ml-aromatic-spicy-perfume-for-men-eau-de-par', NULL, NULL, NULL, NULL, '● PLAY GOD: Be prepared to captivate the senses of one and all with the powerful enigma of Beardo Godfather EDP. This perfume has an alluring and authoritative appeal that instantly overshadows ordinary perfumes.\r\n\r\n● FRAGRANCE FAMILY – AROMATIC, SPICY: A fine concoction of mint and lemon along with intense Geranium flowers and irresistible base notes of Vetiver and Musk.\r\n\r\n● LONG LASTING EDP (EAU DE PARFUM): Beardo Godfather EDP is a highly concentrated perfume which lasts longer than an EDT (lower concentration).\r\n\r\n● PERFUME BRAND OF THE YEAR, as awarded to Beardo during Channelier FMCG Awards 2021, Beardo’s fragrances are unique and praise-worthy making them perfect for personal use as well as gifting. BEST GIFT FOR MEN | LUXURY PERFUME\r\n\r\n● DAY & NIGHT FRAGRANCE: Refreshing citrus and floral notes and bold and intense notes of Spice and musk make it versatile to be worn during the day as well as at night.', '⁜ Brand Insights\r\n\r\n● 84% positive ratings from 100K+ customers\r\n\r\n● 100K+ recent orders from this brand\r\n\r\n● 11+ years on Amazon\r\n\r\n⁜ Customers say\r\n\r\nCustomers have neutral sentiments on scent, scent longevity, value for money, and scent intensity, while appreciating product quality. The brand offers personal fragrances, personal care appliances including hair trimmers, hair dryers, and electric shavers, along with hair styling products, skin care products, and body deodorants. Their bestselling Eau De Parfum fragrances feature scent profiles like Whisky Smoke with spicy and woody notes, Godfather with aromatic and spicy notes, and Mariner with marine and fresh notes.\r\n\r\n● Mixed sentimentValue for money\r\n\r\n● Mixed sentimentScent longevity\r\n', 8920.00, 3999.00, 10, 'Show', 'Active', '2026-12-15 10:21:54'),
(3, 'Beardo Mariner Perfume For Man, 100ml | Marine, Fresh, Musky Perfume For Men | Eau De Parfum | Perfume For Man | Long Lasting Fragrance | Gift For Men | Husband | Boyfriend', 'beardo-mariner-perfume-for-man-100ml-marine-fresh-musky-perfume-for-men-eau-de-p', '0003', 1, NULL, 1, '● RULE THE SEAS: Dark & Powerful - Feel the power of the ocean in each spray of this highly concentrated long-lasting perfume that helps you feel light and breezy all day.\r\n\r\n● FRAGRANCE FAMILY – AROMATIC, AQUATIC: Let the intriguing notes of Sea Water and Lavender give you the power to SEAS each moment- Boldly! The breezy fragrance gives you the confidence to walk into any space and make it your own.\r\n\r\n● LONG LASTING EDP (EAU DE PARFUM): Beardo Mariner is a highly concentrated perfume that lasts longer than an EDT (EAU DE TOILETTE – lower concentration).\r\n\r\n● WHEN TO WEAR - Whether its Sunday brunch, gym or beach outing, this perfume for man is designed to compliment every moment.\r\n\r\n● GIFT FOR MEN - Gift him the power of SEAS. Mariner makes for a perfect luxurious perfume for him.', '⁜ Brand	               =        BEARDO\r\n⁜ Item Form	       =        Liquid\r\n⁜ Item Volume	       =        100 Millilitres\r\n⁜ Scent                =	Mariner\r\n⁜ Special Feature      = 	Long Lasting\r\n\r\n⁜ Brand Insights\r\n\r\n● 84% positive ratings from 100K+ customers\r\n\r\n● 100K+ recent orders from this brand\r\n\r\n● 11+ years on Amazon\r\n\r\n⁜ Customers say\r\n\r\nCustomers have neutral sentiments on scent, scent longevity, value for money, and scent intensity, while appreciating product quality. The brand offers personal fragrances, personal care appliances including hair trimmers, hair dryers, and electric shavers, along with hair styling products, skin care products, and body deodorants. Their bestselling Eau De Parfum fragrances feature scent profiles like Whisky Smoke with spicy and woody notes, Godfather with aromatic and spicy notes, and Mariner with marine and fresh notes.\r\n\r\n● Mixed sentimentValue for money\r\n\r\n● Mixed sentimentScent longevity\r\n\r\n● Mixed sentiment', 5999.00, 2999.00, 20, 'Show', 'Active', '2026-12-15 10:26:04'),
(4, 'BEARDO Perfume LSD Eau De Parfum, Amber Spicy Scent, Strong EDP Long Lasting Fragrance Concentrated Sprays, Gift For Men, Husband, Boyfriend, 100 ml, Pack of 1', 'beardo-perfume-lsd-eau-de-parfum-amber-spicy-scent-strong-edp-long-lasting-fragr', '0004', 1, 1, 1, '● Step into the surreal with Beardo’s LSD EDP, a scent crafted for men who turn their wildest imaginations into reality.\r\n\r\n● Long-Lasting Impact: This strong perfume for men offers lasting freshness and powerful projection—perfect for late nights, parties, and confident everyday wear.\r\n\r\n● Spicy, Warm Notes: A unique blend of warm spices, woody accords, and musky undertones creates a daring scent profile that turns heads and leaves a bold impression.\r\n\r\n● For the Alpha in You: Ideal for men who live bold, think sharp, and never follow the crowd. A must-have in every modern man’s fragrance collection.\r\n\r\n● PERFUME BRAND OF THE YEAR, as awarded to Beardo during Channelier FMCG Awards 2021, Beardo’s fragrances are unique and praise-worthy making them perfect for personal use as well as gifting. BEST GIFT FOR MEN | LUXURY PERFUME\r\n', '⁜ Brand Insights\r\n\r\n● 84% positive ratings from 100K+ customers\r\n\r\n● 100K+ recent orders from this brand\r\n\r\n● 11+ years on Amazon\r\n\r\n⁜ Customers say\r\n\r\nCustomers have neutral sentiments on scent, scent longevity, value for money, and scent intensity, while appreciating product quality. The brand offers personal fragrances, personal care appliances including hair trimmers, hair dryers, and electric shavers, along with hair styling products, skin care products, and body deodorants. Their bestselling Eau De Parfum fragrances feature scent profiles like Whisky Smoke with spicy and woody notes, Godfather with aromatic and spicy notes, and Mariner with marine and fresh notes.\r\n\r\n● Mixed sentimentValue for money\r\n\r\n● Mixed sentimentScent longevity\r\n\r\n● Mixed sentimentScent\r\n', 8774.00, 5999.00, 50, 'Show', 'Active', '2026-12-15 10:28:47'),
(5, 'Bella Vita Luxury CEO Man | Long Lasting EDP 100ml | Perfume for Man | with Lemon, Lavender, Tonka, Mandarin & Vetiver | Premium Fragrance, Ideal for Every Moment | Diwali Gift', 'bella-vita-luxury-ceo-man-long-lasting-edp-100ml-perfume-for-man-with-lemon-lave', '0005', 1, 1, 2, 'About this item\r\n\r\n● CLASSIC AND SOPHISTICATED FRAGRANCE: BELLAVITA CEO MAN is a premium Eau de Parfum crafted for men who appreciate elegance, confidence and timeless style. A refined fragrance that complements your personality.\r\n\r\n● REFRESHING CITRUS AND AROMATIC NOTES: Experience a refreshing blend of lemon and mandarin complemented by aromatic lavender, warm tonka and earthy vetiver. A balanced fragrance with a distinctive citrus, aromatic and woody character.\r\n\r\n● LONG-LASTING EAU DE PARFUM: Enjoy a rich and captivating fragrance experience with this premium EDP. Designed to complement your personal style and leave a memorable impression throughout your day.\r\n\r\n● PERFECT FOR EVERY OCCASION: Whether it is an office meeting, business event, casual outing or evening celebration, this versatile men\'s perfume adds a sophisticated touch to your everyday grooming and personal style.\r\n\r\n● PREMIUM GIFT FOR MEN: An elegant perfume gift for birthdays, anniversaries, festivals and special occasions. A thoughtful gift for men, gift for brother, husband, father or anyone who appreciates luxury perfumes and premium fragrances.', 'Brand Insights\r\n\r\n● 87% positive ratings from 100K+ customers\r\n\r\n● 100K+ recent orders from this brand\r\n\r\n● 6+ years on Amazon\r\n\r\nCustomers say\r\n\r\nCustomers praise the scent and versatility, appreciate the gift-giving appeal, while having neutral views on longevity and value for money. The brand offers personal fragrances, body deodorants, and skin care products including cleansers and moisturizers. Their bestsellers feature long-lasting Eau De Parfums in gift sets and individual bottles, available for men, women, and unisex use.\r\n\r\n● Positive sentimentScent\r\n● Mixed sentimentValue for money\r\n● Mixed sentiment', 8920.00, 3999.00, 123, 'Show', 'Active', '2026-12-15 11:37:01'),
(6, 'Bella Vita Luxury Date Woman EDP 100ml | Long Lasting | Perfume for Woman | Pink Pepper, Jasmine & Vanilla | Floral & Fruity Premium Perfume for Women | Premium Fragrance | Diwali Gift', 'bella-vita-luxury-date-woman-edp-100ml-long-lasting-perfume-for-woman-pink-peppe', '0006', 1, 1, 2, 'A FRAGRANCE MADE FOR ROMANCE: Discover BELLAVITA DATE WOMAN, a captivating Eau de Parfum inspired by love, romance and feminine elegance. This perfume for woman has a beautiful floral and fruity fragrance profile, making it a perfect companion for romantic dates and special moments.\r\nBEAUTIFUL FLORAL AND FRUITY NOTES: Opens with an exciting blend of pink pepper and red fruits, followed by a romantic floral heart of jasmine, orange blossom and violet. Vanilla, musk and moss create a soft, comforting base for an elegant fragrance experience, making it a perfume for woman who loves a graceful scent.\r\nLONG-LASTING EAU DE PARFUM: Enjoy a rich and captivating fragrance experience with this premium EDP. Designed to complement your feminine personality and keep you feeling confident throughout everyday activities and special occasions.\r\nPERFECT FOR EVERY MOOD AND OCCASION: Whether it is a romantic date, office meeting, party or casual outing, DATE WOMAN adds a beautiful touch to your personal style. An ideal perfume for women who love floral, fruity and softly sweet fragrances, and a lovely pick among birthday gifts for women.\r\nA THOUGHTFUL GIFT FOR WOMEN: Make birthdays and anniversaries more special with this elegant perfume. One of the most thoughtful birthday gifts for women who love beautiful fragrances.', 'Brand Insights\r\n\r\n87% positive ratings from 100K+ customers\r\n\r\n100K+ recent orders from this brand\r\n\r\n6+ years on Amazon\r\n\r\nCustomers say\r\n\r\nCustomers praise the scent and versatility, appreciate the gift-giving appeal, while having neutral views on longevity and value for money. The brand offers personal fragrances, body deodorants, and skin care products including cleansers and moisturizers. Their bestsellers feature long-lasting Eau De Parfums in gift sets and individual bottles, available for men, women, and unisex use.\r\n\r\nPositive sentimentScent\r\nMixed sentimentValue for money\r\nMixed sentiment', 5999.00, 2999.00, 31, 'Show', 'Active', '2026-12-15 11:37:50');

-- --------------------------------------------------------

--
-- Table structure for table `products_documents`
--

CREATE TABLE `products_documents` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `path` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products_images`
--

CREATE TABLE `products_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `path` varchar(500) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `slot` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products_images`
--

INSERT INTO `products_images` (`id`, `product_id`, `path`, `alt`, `slot`) VALUES
(1, 1, 'assets/products/product_1/image/3c7ba422a05767a7a32e279a6046a156.png', '', 0),
(2, 2, 'assets/products/product_2/image/616af64053c886ae1ae45e05a5e9780b.png', '', 0),
(3, 3, 'assets/products/product_3/image/a33b308998b3cc96c5c5a1d8311ff152.png', '', 0),
(4, 4, 'assets/products/product_4/image/9a0fea31c64b9bba09a0625f99295722.png', '', 0),
(9, 5, 'assets/products/product_5/image/fcf85891e06808c332392e672651e155.png', '', 0),
(10, 6, 'assets/products/product_6/image/6027a3914693279a8fbc646efb867331.png', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `products_seo`
--

CREATE TABLE `products_seo` (
  `product_id` int(11) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products_seo`
--

INSERT INTO `products_seo` (`product_id`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`) VALUES
(1, '', '', '', '', '', '', ''),
(2, '', '', '', '', '', '', ''),
(3, '', '', '', '', '', '', ''),
(4, '', '', '', '', '', '', ''),
(5, '', '', '', '', '', '', ''),
(6, '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `products_videos`
--

CREATE TABLE `products_videos` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `path` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_attribute_values`
--

CREATE TABLE `product_attribute_values` (
  `product_id` int(11) NOT NULL,
  `attribute_id` int(11) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_sub_cate`
--

CREATE TABLE `product_sub_cate` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `root_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sub_cate`
--

INSERT INTO `product_sub_cate` (`id`, `name`, `slug`, `status`, `root_id`) VALUES
(1, 'Cool Buster', 'cool-buster', 'Active', 1);

-- --------------------------------------------------------

--
-- Table structure for table `recovery_limits`
--

CREATE TABLE `recovery_limits` (
  `rate_key` char(64) NOT NULL,
  `last_at` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `root_categories`
--

CREATE TABLE `root_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `root_categories`
--

INSERT INTO `root_categories` (`id`, `name`, `slug`, `status`) VALUES
(1, 'BASALTE', 'basalte', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `name` varchar(100) NOT NULL,
  `value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `terminal_log`
--

CREATE TABLE `terminal_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event` varchar(30) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `detail` varchar(255) NOT NULL DEFAULT '',
  `ip_hash` char(64) NOT NULL,
  `ip` varchar(45) NOT NULL DEFAULT '',
  `user_agent` varchar(255) NOT NULL DEFAULT '',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terminal_log`
--

INSERT INTO `terminal_log` (`id`, `event`, `admin_id`, `detail`, `ip_hash`, `ip`, `user_agent`, `created_at`) VALUES
(1, 'login_fail', NULL, 'admin login username=rootadmin', '5d20a462ea211c84c88c2e22cb863631f5b020d4f0d58fcf2fc39983310de328', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-11 18:01:17'),
(2, 'login_ok', 1, 'admin login email=admin1234@gmail.com', 'cfa3d318e13da6b2c1d4c86d881958c80fd64b695573d06a4a8f576882e635e5', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-15 10:14:16'),
(3, 'catalog_action', 1, 'root_categories:save', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:14:49'),
(4, 'catalog_action', 1, 'product_sub_cate:save', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:15:09'),
(5, 'catalog_action', 1, 'brands:save', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:15:20'),
(6, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:18:47'),
(7, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:21:54'),
(8, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:26:04'),
(9, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:28:47'),
(10, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:29:06'),
(11, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:47:19'),
(12, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:47:29'),
(13, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:47:38'),
(14, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 10:47:49'),
(15, 'account_failed', 1, 'Email is unchanged.', 'cfa3d318e13da6b2c1d4c86d881958c80fd64b695573d06a4a8f576882e635e5', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-15 11:25:39'),
(16, 'catalog_action', 1, 'brands:save', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:31:47'),
(17, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:37:01'),
(18, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:37:50'),
(19, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:44:30'),
(20, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:45:59'),
(21, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:47:26'),
(22, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:48:22'),
(23, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:50:26'),
(24, 'catalog_action', 1, 'edit:save_product', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '127.0.0.1', '', '2026-12-15 11:51:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `root_id` (`root_id`);

--
-- Indexes for table `auth_ip_limits`
--
ALTER TABLE `auth_ip_limits`
  ADD PRIMARY KEY (`ip`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `root_id` (`root_id`),
  ADD KEY `sub_id` (`sub_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `products_documents`
--
ALTER TABLE `products_documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`);

--
-- Indexes for table `products_images`
--
ALTER TABLE `products_images`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`,`slot`);

--
-- Indexes for table `products_seo`
--
ALTER TABLE `products_seo`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `products_videos`
--
ALTER TABLE `products_videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`);

--
-- Indexes for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD PRIMARY KEY (`product_id`,`attribute_id`),
  ADD KEY `attribute_id` (`attribute_id`);

--
-- Indexes for table `product_sub_cate`
--
ALTER TABLE `product_sub_cate`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `root_id` (`root_id`);

--
-- Indexes for table `recovery_limits`
--
ALTER TABLE `recovery_limits`
  ADD PRIMARY KEY (`rate_key`);

--
-- Indexes for table `root_categories`
--
ALTER TABLE `root_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`name`);

--
-- Indexes for table `terminal_log`
--
ALTER TABLE `terminal_log`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products_documents`
--
ALTER TABLE `products_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products_images`
--
ALTER TABLE `products_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products_videos`
--
ALTER TABLE `products_videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_sub_cate`
--
ALTER TABLE `product_sub_cate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `root_categories`
--
ALTER TABLE `root_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `terminal_log`
--
ALTER TABLE `terminal_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attributes`
--
ALTER TABLE `attributes`
  ADD CONSTRAINT `attributes_ibfk_1` FOREIGN KEY (`root_id`) REFERENCES `root_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`root_id`) REFERENCES `root_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`sub_id`) REFERENCES `product_sub_cate` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_3` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products_documents`
--
ALTER TABLE `products_documents`
  ADD CONSTRAINT `products_documents_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products_images`
--
ALTER TABLE `products_images`
  ADD CONSTRAINT `products_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products_seo`
--
ALTER TABLE `products_seo`
  ADD CONSTRAINT `products_seo_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products_videos`
--
ALTER TABLE `products_videos`
  ADD CONSTRAINT `products_videos_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD CONSTRAINT `product_attribute_values_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attribute_values_ibfk_2` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_sub_cate`
--
ALTER TABLE `product_sub_cate`
  ADD CONSTRAINT `product_sub_cate_ibfk_1` FOREIGN KEY (`root_id`) REFERENCES `root_categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
