-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 25, 2025 at 10:17 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `template`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_contacts`
--

CREATE TABLE `admin_contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` blob,
  `reply` blob,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/uploads/placeholder/default_image.png',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint UNSIGNED NOT NULL,
  `country_id` bigint UNSIGNED NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `continents`
--

CREATE TABLE `continents` (
  `id` bigint UNSIGNED NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `continents`
--

INSERT INTO `continents` (`id`, `en_name`, `ar_name`, `status`, `updated_at`, `created_at`) VALUES
(1, 'Asia', 'آسيا', 'active', '2024-07-31 19:04:40', '2024-07-31 19:04:40'),
(2, 'Africa', 'إفريقيا', 'active', '2024-07-31 19:04:40', '2024-07-31 19:04:40'),
(3, 'Europe', 'أوروبا', 'active', '2024-07-31 19:04:40', '2024-07-31 19:04:40'),
(4, 'North America', 'أمريكا الشمالية', 'active', '2024-07-31 19:04:40', '2024-07-31 19:04:40'),
(5, 'South America', 'أمريكا الجنوبية', 'active', '2024-07-31 19:04:40', '2024-07-31 19:04:40'),
(6, 'Australia', 'أستراليا', 'active', '2024-07-31 19:04:40', '2024-07-31 19:04:40'),
(7, 'Antarctica', 'أنتاركتيكا', 'inactive', '2024-07-31 19:04:40', '2024-07-31 19:04:40');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint UNSIGNED NOT NULL,
  `continent_id` bigint UNSIGNED NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `flag_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/uploads/placeholder/flag_avatar.png',
  `native_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `iso_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `continent_id`, `en_name`, `ar_name`, `flag_image`, `native_name`, `iso_code`, `status`, `updated_at`, `created_at`) VALUES
(9, 2, 'Algeria', 'الجزائر', '/uploads/photos/countries/flags/2020-04-09/0Y8MWnh8Rvu9R71B.png', 'الجزائر', 'DZ', 'inactive', '2024-08-10 13:28:07', '2024-07-31 19:07:01'),
(10, 2, 'Angola', 'أنغولا', '/uploads/photos/countries/flags/2020-04-09/cbKYWAWjylbcmiYN.png', 'Angola', 'AO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(11, 2, 'Benin', 'بنين', '/uploads/photos/countries/flags/2020-04-09/MIYunYZfAgyIRp8Q.png', 'Benin', 'BJ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(12, 2, 'Botswana', 'بوتسوانا', '/uploads/photos/countries/flags/2020-04-09/urI9NtO8pCfjMJuX.png', 'بوتسوانا', 'BW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(13, 2, 'Burkina Faso', 'بوركينا فاسو', '/uploads/photos/countries/flags/2020-04-09/CSL66Brd1gkU7dRw.png', 'بوركينا فاسو', 'BF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(14, 2, 'Burundi', 'بوروندي', '/uploads/photos/countries/flags/2020-04-09/2oeVmO8NAM3GkcjF.png', 'بوروندي', 'BI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(15, 2, 'Cameroon', 'الكاميرون', '/uploads/photos/countries/flags/2020-04-09/yqgwVuwxZiUa1tkX.png', 'الكاميرون', 'CM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(16, 2, 'Cape Verde', 'الرأس الأخضر', '/uploads/photos/countries/flags/2020-04-09/y2Llj1gEmlYSCVQf.png', 'الرأس الأخضر', 'CV', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(17, 2, 'Central African Republic', 'جمهورية افريقيا الوسطى', '/uploads/photos/countries/flags/2020-04-09/sTOKOyKsABDADTHx.png', 'جمهورية افريقيا الوسطى', 'CF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(18, 2, 'Chad', 'تشاد', '/uploads/photos/countries/flags/2020-04-09/3asSIC1gm25y5Xri.png', 'تشاد', 'TD', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(19, 2, 'Comoros', 'جزر القمر', '/uploads/photos/countries/flags/2020-04-09/qajUO5nm4GbGZyQf.png', 'جزر القمر', 'KM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(20, 2, 'Congo', 'الكونغو', '/uploads/photos/countries/flags/2020-04-09/tO4x3qJB6h44RzPE.png', 'الكونغو', 'CG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(21, 2, 'Congo (Rep. Dem.)', 'جمهورية الكونغو الديمقراطية', '/uploads/photos/countries/flags/2020-04-09/kpXgDCYYDyVXrRRo.png', 'جمهورية الكونغو الديمقراطية', 'CD', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(22, 2, 'Djibouti', 'جيبوتي', '/uploads/photos/countries/flags/2020-04-09/64eklPSpbJ6nFTPF.png', 'جيبوتي', 'DJ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(23, 2, 'Egypt', 'مصر', '/uploads/photos/countries/flags/2020-04-09/YVwrM8KWwSyPUHQx.png', 'مصر', 'EG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(24, 2, 'Equatorial Guinea', 'غينيا الإستوائية', '/uploads/photos/countries/flags/2020-04-09/avDWEN4rL9CQ2ho3.png', 'غينيا الإستوائية', 'GQ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(25, 2, 'Eritrea', 'إريتريا', '/uploads/photos/countries/flags/2020-04-09/U6wO1l9kjfViqBrj.png', 'إريتريا', 'ER', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(26, 2, 'Ethiopia', 'أثيوبيا', '/uploads/photos/countries/flags/2020-04-09/sFDzygAlDo7h8X2b.png', 'أثيوبيا', 'ET', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(27, 2, 'Gabon', 'الغابون', '/uploads/photos/countries/flags/2020-04-09/Hpj6dkKv1E5D7SAB.png', 'الغابون', 'GA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(28, 2, 'Gambia', 'غامبيا', '/uploads/photos/countries/flags/2020-04-09/tRyfIoQqJQFJPWZq.png', 'غامبيا', 'GM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(29, 2, 'Ghana', 'غانا', '/uploads/photos/countries/flags/2020-04-09/ZalWDrlrllCQgS96.png', 'غانا', 'GH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(30, 2, 'Guinea', 'غينيا', '/uploads/photos/countries/flags/2020-04-09/5TK47JnQXI4aDQtb.png', 'غينيا', 'GN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(31, 2, 'Guinea-Bissau', 'غينيا - بيساو', '/uploads/photos/countries/flags/2020-04-09/iJCi9CusO9IIzlf5.png', 'غينيا - بيساو', 'GW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(32, 2, 'Ivory Coast', 'ساحل العاج', '/uploads/photos/countries/flags/2020-04-09/OPC0WXJD3NLlXF2z.png', 'Côte d\'Ivoire', 'CI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(33, 2, 'Kenya', 'كينيا', '/uploads/photos/countries/flags/2020-04-09/MoerJGaltsRMOIuZ.png', 'كينيا', 'KE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(34, 2, 'Lesotho', 'ليسوتو', '/uploads/photos/countries/flags/2020-04-09/Eb6v2fYU6KeMc4NP.png', 'ليسوتو', 'LS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(35, 2, 'Liberia', 'ليبيريا', '/uploads/photos/countries/flags/2020-04-09/gafQ97S1I2p0jRsc.png', 'ليبيريا', 'LR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(36, 2, 'Libya (Libyan Arab Jamahiriya)', 'ليبيا', '/uploads/photos/countries/flags/2020-04-09/ljcMfDAepZ5xZJLM.png', 'ليبيا', 'LY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(37, 2, 'Madagascar', 'مدغشقر', '/uploads/photos/countries/flags/2020-04-09/cCkEpPp9hZUeQ1Jd.png', 'مدغشقر', 'MG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(38, 2, 'Malawi', 'ملاوي', '/uploads/photos/countries/flags/2020-04-09/GUsPQ9BuF1vnai3f.png', 'ملاوي', 'MW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(39, 2, 'Mali', 'مالي', '/uploads/photos/countries/flags/2020-04-09/ShdxwWvo2lvFsew5.png', 'مالي', 'ML', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(40, 2, 'Mauritania', 'موريتانيا', '/uploads/photos/countries/flags/2020-04-09/LbFRUSrbKhehGZUS.png', 'موريتانيا', 'MR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(41, 2, 'Mauritius', 'موريشيوس', '/uploads/photos/countries/flags/2020-04-09/dHiCEqtQqRHLluiq.png', 'موريشيوس', 'MU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(42, 2, 'Mayotte', 'مايوت', '/uploads/photos/countries/flags/2020-04-09/SKNcC9O8MloAERf9.png', 'مايوت', 'YT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(43, 2, 'Morocco', 'المغرب', '/uploads/photos/countries/flags/2020-04-09/bTxvDhQTjxvC4wza.png', 'المغرب', 'MA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(44, 2, 'Mozambique', 'موزمبيق', '/uploads/photos/countries/flags/2020-04-09/JuBpAuETKqasK31r.png', 'موزمبيق', 'MZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(45, 2, 'Namibia', 'ناميبيا', '/uploads/photos/countries/flags/2020-04-09/7Y9kn2SgwfRByrdN.png', 'ناميبيا', 'NA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(46, 2, 'Niger', 'النيجر', '/uploads/photos/countries/flags/2020-04-09/rV24RELCqwnNOiMU.png', 'النيجر', 'NE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(47, 2, 'Nigeria', 'نيجيريا', '/uploads/photos/countries/flags/2020-04-09/EoqqwWf8iY4fZqt0.png', 'نيجيريا', 'NG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(48, 2, 'Reunion', 'ريونيون', '/uploads/photos/countries/flags/2020-04-09/pyfF6ikpFNhmHXSe.png', 'ريونيون', 'RE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(49, 2, 'Rwanda', 'رواندا', '/uploads/photos/countries/flags/2020-04-09/cekiaoCjNx6lG037.png', 'رواندا', 'RW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(50, 2, 'St. Helena', 'سانت هيلينا', '/uploads/photos/countries/flags/2020-04-09/Ww0b3STFfQk2Oh4A.png', 'سانت هيلينا', 'SH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(51, 2, 'Sao Tome & Principe', 'جمهورية ساو تومي', '/uploads/photos/countries/flags/2020-04-09/XTNAhCO9ahdQP5gM.png', 'Sao Tome And Principe', 'ST', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(52, 2, 'Senegal', 'السنغال', '/uploads/photos/countries/flags/2020-04-09/mABeIMGFO78nFGYQ.png', 'السنغال', 'SN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(53, 2, 'Seychelles', 'سيشل', '/uploads/photos/countries/flags/2020-04-09/ilcwycNE9K3UJcL6.png', 'سيشيل', 'SC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(54, 2, 'Sierra Leone', 'سيرا ليون', '/uploads/photos/countries/flags/2020-04-09/HYkkUeacNcon5yJE.png', 'سيرا ليون', 'SL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(55, 2, 'Somalia', 'الصومال', '/uploads/photos/countries/flags/2020-04-09/F117PlJXSoaIgBZI.png', 'الصومال', 'SO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(56, 2, 'South Africa', 'جنوب أفريقيا', '/uploads/photos/countries/flags/2020-04-09/Ix4DnWROCSmXKQcM.png', 'جنوب أفريقيا', 'ZA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(57, 2, 'Sudan', 'السودان', '/uploads/photos/countries/flags/2020-04-09/KnViRG8r2YTvARpH.png', 'السودان', 'SD', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(58, 2, 'Swaziland', 'سوازيلاند', '/uploads/photos/countries/flags/2020-04-09/czWPOzKLstgeD2ka.png', 'سوازيلاند', 'SZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(59, 2, 'Tanzania', 'تنزانيا', '/uploads/photos/countries/flags/2020-04-09/W03y4obsv92MxTHn.png', 'تنزانيا', 'TZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(60, 2, 'Togo', 'توجو', '/uploads/photos/countries/flags/2020-04-11/3O7wlRrEu8l8UNCx.png', 'توجو', 'TG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(61, 2, 'Tunisia', 'تونس', '/uploads/photos/countries/flags/2020-04-11/u65Bspu4Du3aD9h8.png', 'تونس', 'TN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(62, 2, 'Uganda', 'أوغندا', '/uploads/photos/countries/flags/2020-04-11/851N1kQuKYIB3NlF.png', 'أوغندا', 'UG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(63, 2, 'Zambia', 'زامبيا', '/uploads/photos/countries/flags/2020-04-11/lYgYEE56cUHcCXzf.png', 'زامبيا', 'ZM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(64, 2, 'Zimbabwe', 'زيمبابوي', '/uploads/photos/countries/flags/2020-04-11/1fSFjoOiNfjWjRvO.png', 'زيمبابوي', 'ZW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(65, 1, 'Afghanistan', 'أفغانستان', '/uploads/photos/countries/flags/2020-04-11/srNkgkXtCLotC1V2.png', 'أفغانستان', 'AF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(66, 1, 'Armenia', 'أرمينيا', '/uploads/photos/countries/flags/2020-04-11/bJ6h2AnF3xD1F2bx.png', 'أرمينيا', 'AM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(67, 1, 'Azerbaijan', 'أذربيجان', '/uploads/photos/countries/flags/2020-04-11/cshU4LpSIaUqun2I.png', 'أذربيجان', 'AZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(68, 1, 'Bahrain', 'البحرين', '/uploads/photos/countries/flags/2020-04-11/RMTazcKZvGMCj4rh.png', 'البحرين', 'BH', 'active', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(69, 1, 'Bangladesh', 'بنغلاديش', '/uploads/photos/countries/flags/2020-04-11/09ffedYzjVyE8RwS.png', 'بنغلاديش', 'BD', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(70, 1, 'Bhutan', 'بوتان', '/uploads/photos/countries/flags/2020-04-11/8s73zYBeBOq8XIjJ.png', 'بوتان', 'BT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(71, 1, 'Brunei Darussalam', 'بروناي', '/uploads/photos/countries/flags/2020-04-11/4CH37v0P6BeJANCh.png', 'بروناي', 'BN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(72, 1, 'Cambodia', 'كمبوديا', '/uploads/photos/countries/flags/2020-04-11/07oVBfnhZaLdvS1H.png', 'كمبوديا', 'KH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(73, 1, 'China', 'الصين', '/uploads/photos/countries/flags/2020-04-11/xy087GCozdBoBBOB.png', 'الصين', 'CN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(74, 1, 'East Timor', 'تيمور الشرقية', '/uploads/photos/countries/flags/2020-04-11/e6TQfdJbrdmhWFy4.png', 'تيمور الشرقية', 'TL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(75, 3, 'Georgia', 'جورجيا', '/uploads/photos/countries/flags/2020-04-11/3LJxqRoF4eSIGjTP.png', 'جورجيا', 'GE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(76, 1, 'Hongkong', 'هونغ كونغ', '/uploads/photos/countries/flags/2020-04-11/SF2w0OgarD1onNBN.png', 'هونغ كونغ', 'HK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(77, 1, 'India', 'الهند', '/uploads/photos/countries/flags/2020-04-11/BzEbLLuYUF2kUZHo.png', 'الهند', 'IN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(78, 1, 'Indonesia', 'إندونيسيا', '/uploads/photos/countries/flags/2020-04-11/gzfsfxkxmVfMbDYw.png', 'إندونيسيا', 'ID', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(79, 1, 'Iran', 'إيران', '/uploads/photos/countries/flags/2020-04-11/ca89oGWzdQi6187N.png', 'إيران', 'IR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(80, 1, 'Iraq', 'العراق', '/uploads/photos/countries/flags/2020-04-11/u1elLKYmygQmFW1m.png', 'العراق', 'IQ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(81, 1, 'Israel', 'إسرائيل', '/uploads/photos/countries/flags/2020-04-11/7u08q4yahRjogGVT.png', 'إسرائيل', 'IL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(82, 1, 'Japan', 'اليابان', '/uploads/photos/countries/flags/2020-04-11/g00A2cuWCrDhy7o7.png', 'اليابان', 'JP', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(83, 1, 'Jordan', 'الأردن', '/uploads/photos/countries/flags/2020-04-11/ov9Pl3fosWXH2vxA.png', 'الأردن', 'JO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(84, 1, 'Kazakhstan', 'كازاخستان', '/uploads/photos/countries/flags/2020-04-11/P25lzWSUXZEuYi0S.png', 'كازاخستان', 'KZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(85, 1, 'Kuwait', 'الكويت', '/uploads/photos/countries/flags/2020-04-11/ZVuZLnGO4xt5HXK3.png', 'الكويت', 'KW', 'active', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(86, 1, 'Kyrgyzstan', 'قيرغيزستان', '/uploads/photos/countries/flags/2020-04-11/uaEyYf0kZCGIFDfQ.png', 'قيرغيزستان', 'KG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(87, 1, 'Lao People\'s Democratic Republic', 'لاوس', '/uploads/photos/countries/flags/2020-04-11/BD6UBbqNYtuCWZZ2.png', 'لاوس', 'LA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(88, 1, 'Lebanon', 'لبنان', '/uploads/photos/countries/flags/2020-04-11/IDi96kSRSWA5QfPx.png', 'لبنان', 'LB', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(89, 1, 'Macau', 'ماكاو', '/uploads/photos/countries/flags/2020-04-11/0G2dMXDyRzp5wvmR.png', 'ماكاو', 'MO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(90, 1, 'Malaysia', 'ماليزيا', '/uploads/photos/countries/flags/2020-04-11/ezbHD5py5Nii0fCm.png', 'ماليزيا', 'MY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(91, 1, 'Maldives', 'المالديف', '/uploads/photos/countries/flags/2020-04-11/hYRg0gsYwtJXSWCf.png', 'المالديف', 'MV', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(92, 1, 'Mongolia', 'منغوليا', '/uploads/photos/countries/flags/2020-04-11/wDP31bIr4oxgcYzR.png', 'منغوليا', 'MN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(93, 1, 'Myanmar', 'ميانمار', '/uploads/photos/countries/flags/2020-04-11/2qvAD2V26WINinIQ.png', 'ميانمار', 'MM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(94, 1, 'Nepal', 'نيبال', '/uploads/photos/countries/flags/2020-04-11/TvtsItAMn0Bmqo5D.png', 'نيبال', 'NP', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(95, 1, 'North Korea', 'كوريا الشمالية', '/uploads/photos/countries/flags/2020-04-11/3kIVPPhNXlJ65nBT.png', 'كوريا الشمالية', 'KP', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(96, 1, 'Oman', 'سلطنة عمان', '/uploads/photos/countries/flags/2020-04-11/xIHM3UcCvXuExMal.png', 'سلطنة عمان', 'OM', 'active', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(97, 1, 'Pakistan', 'باكستان', '/uploads/photos/countries/flags/2020-04-11/9KZFeZquAsrnDkam.png', 'باكستان', 'PK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(98, 1, 'Palestinian Occ. Territories', 'فلسطين', '/uploads/photos/countries/flags/2020-04-11/PySa7JdrJm4orqmh.png', 'فلسطين', 'PS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(99, 1, 'Philippines', 'الفلبين', '/uploads/photos/countries/flags/2020-04-11/bgfgcnt47rxpM7Fr.png', 'الفلبين', 'PH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(100, 1, 'Qatar', 'قطر', '/uploads/photos/countries/flags/2020-04-11/c9G4rLODzqy60iAs.png', 'قطر', 'QA', 'active', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(101, 1, 'Saudi Arabia', 'السعودية', '/uploads/photos/countries/flags/2020-04-11/Jgg6wa5iIzoxkXU4.png', 'السعودية', 'SA', 'active', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(102, 1, 'Singapore', 'سنغافورة', '/uploads/photos/countries/flags/2020-04-11/yjyoiTc7LapWY0B5.png', 'سنغافورة', 'SG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(103, 1, 'South Korea', 'كوريا الجنوبية', '/uploads/photos/countries/flags/2020-04-11/Sb9qOAxCcQz9GbKr.png', 'كوريا الجنوبية', 'KR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(104, 1, 'Sri Lanka', 'سيريلانكا', '/uploads/photos/countries/flags/2020-04-11/2Ynr1rF6DfwxVjOC.png', 'سيريلانكا', 'LK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(105, 1, 'Syria', 'سوريا', '/uploads/photos/countries/flags/2020-04-11/7lytovBJXIig2832.png', 'سوريا', 'SY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(106, 1, 'Taiwan', 'تايوان', '/uploads/photos/countries/flags/2020-04-11/nQ93Cbq1NoiZO2il.png', 'تايوان', 'TW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(107, 1, 'Tajikistan', 'طاجيكستان', '/uploads/photos/countries/flags/2020-04-11/P0WXJb3nyeUiS2gr.png', 'طاجيكستان', 'TJ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(108, 1, 'Thailand', 'تايلاند', '/uploads/photos/countries/flags/2020-04-11/pUTGRSDTS4hQfxKf.png', 'تايلاند', 'TH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(109, 3, 'Turkey', 'تركيا', '/uploads/photos/countries/flags/2020-04-11/iVkO5sFtz9ES9w68.png', 'تركيا', 'TR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(110, 1, 'Turkmenistan', 'تركمانستان', '/uploads/photos/countries/flags/2020-04-11/1R4tK1qRtZeIBeCX.png', 'تركمانستان', 'TM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(111, 1, 'United Arab Emirates', 'الإمارات', '/uploads/photos/countries/flags/2020-04-11/QhT2rxmto4jTUfzE.png', 'الإمارات', 'AE', 'active', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(112, 1, 'Uzbekistan', 'أوزبكستان', '/uploads/photos/countries/flags/2020-04-11/81zE9DK7OW3Fmkv4.png', 'أوزبكستان', 'UZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(113, 1, 'Vietnam', 'فيتنام', '/uploads/photos/countries/flags/2020-04-11/FV4t8N20DHXsaNzl.png', 'فيتنام', 'VN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(114, 1, 'Yemen', 'اليمن', '/uploads/photos/countries/flags/2020-04-11/r4ulQWASb2zbjzyf.png', 'اليمن', 'YE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(115, 4, 'Anguilla', 'أنغويلا', '/uploads/photos/countries/flags/2020-04-11/ouhr2065CjL7Ah5U.png', 'أنغويلا', 'AI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(116, 4, 'Antigua & Barbuda', 'أنتيغوا وبربودا', '/uploads/photos/countries/flags/2020-04-11/4D2ChelXZT0eOOBN.png', 'أنتيغوا وبربودا', 'AG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(117, 4, 'Aruba', 'أروبا', '/uploads/photos/countries/flags/2020-04-11/p3CIaJET2mMtSC57.png', 'أروبا', 'AW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(118, 4, 'Bahamas', 'جزر البهاما', '/uploads/photos/countries/flags/2020-04-11/yPxA7p6rVtUdmpqD.png', 'جزر البهاما', 'BS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(119, 4, 'Barbados', 'بربادوس', '/uploads/photos/countries/flags/2020-04-11/JRVjmqFm1OQ0398T.png', 'بربادوس', 'BB', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(120, 4, 'Belize', 'بليز', '/uploads/photos/countries/flags/2020-04-11/MDbQZyrl0G4ujLnl.png', 'بليز', 'BZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(121, 4, 'Bermuda', 'برمودا', '/uploads/photos/countries/flags/2020-04-11/6BZXPW2rQVP33bEd.png', 'برمودا', 'BM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(122, 4, 'Canada', 'كندا', '/uploads/photos/countries/flags/2020-04-11/KTvauRxd7XcNniTg.png', 'كندا', 'CA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(123, 4, 'Cayman Islands', 'جزر كايمان', '/uploads/photos/countries/flags/2020-04-11/lcsd19IpLr7d5ZgA.png', 'جزر كايمان', 'KY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(124, 4, 'Costa Rica', 'كوستاريكا', '/uploads/photos/countries/flags/2020-04-11/7Vhe3WqejeFDBdrD.png', 'كوستاريكا', 'CR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(125, 4, 'Cuba', 'كوبا', '/uploads/photos/countries/flags/2020-04-11/filRwLCrMCcCzsiS.png', 'كوبا', 'CU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(126, 4, 'Dominicana', 'دومينيكا', '/uploads/photos/countries/flags/2020-04-11/7Z1qmFPLa37YvxJL.png', 'دومينيكا', 'DM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(127, 4, 'Dominican Republic', 'جمهورية الدومنيكان', '/uploads/photos/countries/flags/2020-04-11/sE3mu8n9D7GzZLQR.png', 'جمهورية الدومنيكان', 'DO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(128, 4, 'El Salvador', 'السلفادور', '/uploads/photos/countries/flags/2020-04-11/mjHycWaVo8Iko2u5.png', 'السلفادور', 'SV', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(129, 4, 'Greenland', 'جرينلاند', '/uploads/photos/countries/flags/2020-04-11/O3PwanEoxVsyeXSY.png', 'جرينلاند', 'GL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(130, 4, 'Grenada', 'غرينادا', '/uploads/photos/countries/flags/2020-04-11/1rzZmwbaufHqRSZD.png', 'غرينادا', 'GD', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(131, 4, 'Guadeloupe', 'غوادلوب', '/uploads/photos/countries/flags/2020-04-11/XMVjxBPsPEWK2U7w.jpg', 'غوادلوب', 'GP', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(132, 4, 'Guatemala', 'غواتيمالا', '/uploads/photos/countries/flags/2020-04-11/K9EyrK5NRJ1pPBi6.png', 'غواتيمالا', 'GT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(133, 4, 'Haiti', 'هايتي', '/uploads/photos/countries/flags/2020-04-11/W4Ii91ZE9NOmHZ0r.png', 'هايتي', 'HT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(134, 4, 'Honduras', 'هندوراس', '/uploads/photos/countries/flags/2020-04-11/q3DrUHGowaZiVQXG.png', 'هندوراس', 'HN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(135, 4, 'Jamaica', 'جامايكا', '/uploads/photos/countries/flags/2020-04-11/Y3mOHrpm6dPAQPLf.png', 'جامايكا', 'JM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(136, 4, 'Martinique', 'مارتينيك', '/uploads/photos/countries/flags/2020-04-11/1GAUXnH4dwp7GCbt.png', 'مارتينيك', 'MQ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(137, 4, 'Mexico', 'المكسيك', '/uploads/photos/countries/flags/2020-04-11/ajMoLI21Ha38lOgt.png', 'المكسيك', 'MX', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(138, 4, 'Montserrat', 'مونتسرات', '/uploads/photos/countries/flags/2020-04-11/VXm54zb8jEpqb30Q.png', 'مونتسرات', 'MS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(139, 4, 'Netherlands Antilles', 'جزر الأنتيل الهولندية', '/uploads/photos/countries/flags/2020-04-11/Y1WrL9VM8ndnXtjg.png', 'جزر الأنتيل الهولندية', 'SX', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(140, 4, 'Nicaragua', 'نيكاراجوا', '/uploads/photos/countries/flags/2020-04-11/wrdW7qSDyby5zzPa.png', 'نيكاراجوا', 'NI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(141, 4, 'Panama', 'بنما', '/uploads/photos/countries/flags/2020-04-11/nr9Hd9ceTzZegM9F.png', 'بنما', 'PA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(142, 4, 'St. Kitts and Nevis', 'سانت كيتس ونيفيس', '/uploads/photos/countries/flags/2020-04-11/X9z2mx5AMcYAeR8V.png', 'سانت كيتس ونيفيس', 'KN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(143, 4, 'Saint Lucia', 'سانت لوسيا', '/uploads/photos/countries/flags/2020-04-11/YaPX3CqUyDnkPWjH.png', 'سانت لوسيا', 'LC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(144, 4, 'St. Pierre & Miquelon', 'سان بيار وميكلون', '/uploads/photos/countries/flags/2020-04-11/GsG71EaMAUpDQ3dH.png', 'سان بيار وميكلون', 'PM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(145, 4, 'St. Vincent & the Grenadines', 'سانت فنسنت والجرينادينز', '/uploads/photos/countries/flags/2020-04-11/3ObEtEOlyUUVra9R.png', 'سانت فنسنت والجرينادينز', 'VC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(146, 4, 'Trinidad and Tobago', 'ترينيداد وتوباغو', '/uploads/photos/countries/flags/2020-04-11/Vrc3RHbyNYqq3BpI.png', 'ترينيداد وتوباغو', 'TT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(147, 4, 'Turcs & Caicos Islands', 'جزر تركس وكايكوس', '/uploads/photos/countries/flags/2020-04-11/eBv37i97po7jXQTG.png', 'جزر تركس وكايكوس', 'TC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(148, 4, 'USA', 'الولايات المتحدة الأمريكية', '/uploads/photos/countries/flags/2020-04-11/oxQpr90olLzx0gkY.png', 'الولايات المتحدة الأمريكية', 'US', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(149, 4, 'British Virgin Islands', 'جزر فيرجن البريطانية', '/uploads/photos/countries/flags/2020-04-11/Vw88JDPu2iXstjr3.png', 'جزر فيرجن البريطانية', 'VG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(150, 4, 'Virgin Islands (US)', 'جزر العذراء الامريكية', '/uploads/photos/countries/flags/2020-04-11/NywwmH8L30UCFp1y.png', 'جزر العذراء الامريكية', 'VI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(151, 3, 'Albania', 'ألبانيا', '/uploads/photos/countries/flags/2020-04-11/utPbGJYZ1we0jdYt.png', 'ألبانيا', 'AL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(152, 3, 'Andorra', 'اندورا', '/uploads/photos/countries/flags/2020-04-11/2jtDN5F0aMBgqMjO.png', 'اندورا', 'AD', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(153, 3, 'Austria', 'النمسا', '/uploads/photos/countries/flags/2020-04-11/RgkSY3BReg0eRZbF.png', 'النمسا', 'AT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(154, 3, 'Belarus (Belorussia)', 'روسيا البيضاء', '/uploads/photos/countries/flags/2020-04-11/eYh0bjtEut7wznu3.png', 'روسيا البيضاء', 'BY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(155, 3, 'Belgium', 'بلجيكا', '/uploads/photos/countries/flags/2020-04-11/xgfFvS1DPxXofT2r.png', 'بلجيكا', 'BE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(156, 3, 'Bosnia and Herzegovina', 'البوسنة والهرسك', '/uploads/photos/countries/flags/2020-04-11/FLwGAguVdX5NOSlg.png', 'البوسنة والهرسك', 'BA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(157, 3, 'Bulgaria', 'بلغاريا', '/uploads/photos/countries/flags/2020-04-11/I3kSJRMynsUteP78.png', 'بلغاريا', 'BG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(158, 3, 'Croatia', 'كرواتيا', '/uploads/photos/countries/flags/2020-04-11/EoIurfeN6XT8rAfh.png', 'كرواتيا', 'HR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(159, 3, 'Cyprus', 'قبرص', '/uploads/photos/countries/flags/2020-04-11/1XDg9cHZRLkY9T7h.png', 'قبرص', 'CY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(160, 3, 'Czech Republic', 'جمهورية التشيك', '/uploads/photos/countries/flags/2020-04-11/ncb4hleFbGc0a7Fi.png', 'جمهورية التشيك', 'CZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(161, 3, 'Denmark', 'الدنمارك', '/uploads/photos/countries/flags/2020-04-11/KsOkJAr0YScpy8BS.png', 'الدنمارك', 'DK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(162, 3, 'Estonia', 'أستونيا', '/uploads/photos/countries/flags/2020-04-11/Fb0gdPmZSmVlewKg.png', 'أستونيا', 'EE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(163, 3, 'Finland', 'فنلندا', '/uploads/photos/countries/flags/2020-04-11/hiKXEgaS4MhoHxYE.png', 'فنلندا', 'FI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(164, 3, 'France', 'فرنسا', '/uploads/photos/countries/flags/2020-04-11/OMkByq1MDvCXNoJm.png', 'فرنسا', 'FR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(165, 3, 'Germany', 'المانيا', '/uploads/photos/countries/flags/2020-04-11/weTlbWXi0fhDBgRc.png', 'المانيا', 'DE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(166, 3, 'Gibralter', 'جبل طارق', '/uploads/photos/countries/flags/2020-04-11/xCagSScpk6AUsWeZ.png', 'جبل طارق', 'GI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(167, 3, 'Greece', 'اليونان', '/uploads/photos/countries/flags/2020-04-11/sUAX4wgP9nVVbkF6.png', 'اليونان', 'GR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(168, 3, 'Hungary', 'المجر', '/uploads/photos/countries/flags/2020-04-11/aHEh0hDqTfluoEhr.png', 'المجر', 'HU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(169, 3, 'Iceland', 'أيسلندا', '/uploads/photos/countries/flags/2020-04-11/KLQzMkRrjMwP7euh.png', 'أيسلندا', 'IS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(170, 3, 'Ireland', 'أيرلندا', '/uploads/photos/countries/flags/2020-04-11/eD0JsXoVayfy6KfR.png', 'أيرلندا', 'IE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(171, 3, 'Italy', 'ايطاليا', '/uploads/photos/countries/flags/2020-04-11/TjbozdBs1DXZPABH.png', 'ايطاليا', 'IT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(172, 3, 'Latvia', 'لاتفيا', '/uploads/photos/countries/flags/2020-04-11/XPyYNeFceNG3q4wZ.png', 'لاتفيا', 'LV', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(173, 3, 'Liechtenstein', 'ليختنشتاين', '/uploads/photos/countries/flags/2020-04-11/2gOXfgQNcDAoStfJ.png', 'ليختنشتاين', 'LI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(174, 3, 'Lithuania', 'ليتوانيا', '/uploads/photos/countries/flags/2020-04-11/DsM8lRErKiVz6gKM.png', 'ليتوانيا', 'LT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(175, 3, 'Luxembourg', 'لوكسمبورج', '/uploads/photos/countries/flags/2020-04-11/MgMgXMrEkETvKMLh.png', 'لوكسمبورج', 'LU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(176, 3, 'Macedonia', 'مقدونيا', '/uploads/photos/countries/flags/2020-04-11/T63BUP02lOVHNnzH.png', 'مقدونيا', 'MK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(177, 1, 'Moldova', 'مولدوفا', '/uploads/photos/countries/flags/2020-04-11/zhTTopBhWE8wAbtx.png', 'مولدوفا', 'MD', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(178, 3, 'Monaco', 'موناكو', '/uploads/photos/countries/flags/2020-04-11/BLfPBzq5v5M9pP87.png', 'موناكو', 'MC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(179, 3, 'Montenegro', 'الجبل الأسود', '/uploads/photos/countries/flags/2020-04-11/nikivBd89hdwcTWD.png', 'الجبل الأسود', 'ME', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(180, 3, 'Netherlands', 'هولندا', '/uploads/photos/countries/flags/2020-04-11/9BAVfqcJoKsY1z15.png', 'هولندا', 'NL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(181, 3, 'Norway', 'النرويج', '/uploads/photos/countries/flags/2020-04-11/krAmqCCWOF9uDY9T.png', 'النرويج', 'NO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(182, 3, 'Poland', 'بولندا', '/uploads/photos/countries/flags/2020-04-11/gogipfEGXkpsPdTk.png', 'بولندا', 'PL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(183, 3, 'Portugal', 'البرتغال', '/uploads/photos/countries/flags/2020-04-11/xJMTscQr3D4Kjafr.png', 'البرتغال', 'PT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(184, 3, 'Malta', 'مالطا', '/uploads/photos/countries/flags/2020-04-11/jNHRWZ7vAUXUpLwQ.png', 'مالطا', 'MT', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(185, 3, 'Romania', 'رومانيا', '/uploads/photos/countries/flags/2020-04-11/SpL9yFDhDZvC4NOJ.png', 'رومانيا', 'RO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(186, 3, 'Russian Federation', 'روسيا', '/uploads/photos/countries/flags/2020-04-11/6GNyttz87R8Kc07Z.png', 'روسيا', 'RU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(187, 3, 'San Marino', 'سان مارينو', '/uploads/photos/countries/flags/2020-04-11/le18R3gyycRy65N8.png', 'سان مارينو', 'SM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(188, 3, 'Serbia', 'صربيا', '/uploads/photos/countries/flags/2020-04-11/oyxaaeQGSkrFSgBw.png', 'صربيا', 'RS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(189, 3, 'Slovakia', 'سلوفاكيا', '/uploads/photos/countries/flags/2020-04-11/8XDqOFANDYwpUe1w.png', 'سلوفاكيا', 'SK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(190, 3, 'Slovenia', 'سلوفينيا', '/uploads/photos/countries/flags/2020-04-11/aRJPxI4StGZQgw8K.png', 'سلوفينيا', 'SI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(191, 3, 'Spain', 'اسبانيا', '/uploads/photos/countries/flags/2020-04-11/EJVL83hFYb2gB2lB.png', 'أسبانيا', 'ES', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(192, 3, 'Sweden', 'السويد', '/uploads/photos/countries/flags/2020-04-11/pJYABk8pCVtk8ARN.png', 'السويد', 'SE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(193, 3, 'Switzerland', 'سويسرا', '/uploads/photos/countries/flags/2020-04-11/atZ0p6bgoviijwHj.png', 'سويسرا', 'CH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(194, 3, 'Ukraine', 'اوكرانيا', '/uploads/photos/countries/flags/2020-04-11/DZQh93K993wKoqVS.png', 'اوكرانيا', 'UA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(195, 3, 'United Kingdom', 'المملكة المتحدة', '/uploads/photos/countries/flags/2020-04-11/b6l8C79U4usUuuyk.png', 'المملكة المتحدة', 'GB', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(196, 3, 'Vatican City State', 'الفاتيكان', '/uploads/photos/countries/flags/2020-04-11/1yjK8ovAR8K7xI8M.png', 'الفاتيكان', 'VA', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(197, 6, 'American Samoa', 'ساموا الأمريكية', '/uploads/photos/countries/flags/2020-04-11/1Jmz36XI8a2UwSQr.png', 'ساموا الأمريكية', 'AS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(198, 6, 'Australia', 'أستراليا', '/uploads/photos/countries/flags/2020-04-11/Oznwurk3hcYl8T0J.png', 'أستراليا', 'AU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(199, 6, 'Christmas Islands', 'جزيرة كريسماس', '/uploads/photos/countries/flags/2020-04-11/ZnjkiiAAJmKMexRH.png', 'جزيرة كريسماس', 'CX', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(200, 6, 'Cocos (Keeling) Island', 'جزر كوكس (كيلينغ)', '/uploads/photos/countries/flags/2020-04-11/DhOpp5lopeNyg1wq.png', 'جزر كوكس (كيلينغ)', 'CC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(201, 6, 'Cook Islands', 'جزر كوك', '/uploads/photos/countries/flags/2020-04-11/DXIoPoIspWfiknie.png', 'جزر كوك', 'CK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(202, 6, 'Fiji Islands', 'فيجي', '/uploads/photos/countries/flags/2020-04-11/MHIIAnJj20uPykqt.png', 'فيجي', 'FJ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(203, 6, 'French Polynesia', 'بولينيزيا الفرنسية', '/uploads/photos/countries/flags/2020-04-11/HEVqwsEmBC4AfzjJ.png', 'بولينيزيا الفرنسية', 'PF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(204, 6, 'Guam', 'غوام', '/uploads/photos/countries/flags/2020-04-11/vTWjylFQUuP31VYB.png', 'غوام', 'GU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(205, 6, 'Heard & Mcdonald Islands', 'جزيرة هيرد وجزر ماكدونالد', '/uploads/photos/countries/flags/2020-04-11/3IdKdBfzDZZT0wIP.png', 'جزيرة هيرد وجزر ماكدونالد', 'HM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(206, 6, 'Kiribati', 'كيريباس', '/uploads/photos/countries/flags/2020-04-11/0Wxdh2i4864moYtk.png', 'كيريباس', 'KI', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(207, 6, 'Marshall Islands', 'جزر مارشال', '/uploads/photos/countries/flags/2020-04-11/XY0Sa95af5DUCiJE.png', 'جزر مارشال', 'MH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(208, 6, 'Micronesia', 'ولايات ميكرونيزيا الموحدة', '/uploads/photos/countries/flags/2020-04-11/pvjvHr1aGUB3dJZu.png', 'ولايات ميكرونيزيا الموحدة', 'FM', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(209, 6, 'Nauru', 'ناورو', '/uploads/photos/countries/flags/2020-04-11/HcgKLyQJyZl8Crk9.png', 'ناورو', 'NR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(210, 6, 'New Caledonia', 'كاليدونيا الجديدة', '/uploads/photos/countries/flags/2020-04-11/tIcQF7VnO99iKJjJ.png', 'كاليدونيا الجديدة', 'NC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(211, 6, 'New Zealand', 'نيوزيلندا', '/uploads/photos/countries/flags/2020-04-11/7hZ9PDoDSc4jjfMB.png', 'نيوزيلندا', 'NZ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(212, 6, 'Niue', 'نييوي', '/uploads/photos/countries/flags/2020-04-11/GXHCiaaT9yFlnN54.png', 'نييوي', 'NU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(213, 6, 'Norfolk Islands', 'جزيرة نورفولك', '/uploads/photos/countries/flags/2020-04-11/Qxo5grdU36lqg78z.png', 'جزيرة نورفولك', 'NF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(214, 6, 'Northern Mariana Islands', 'جزر ماريانا الشمالية', '/uploads/photos/countries/flags/2020-04-11/6DssHYgM5pEhv1Du.png', 'جزر ماريانا الشمالية', 'MP', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(215, 6, 'Palau', 'بالاو', '/uploads/photos/countries/flags/2020-04-11/LqXwGp85CSVsbc17.png', 'بالاو', 'PW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(216, 6, 'Papua New Guinea', 'بابوا غينيا الجديدة', '/uploads/photos/countries/flags/2020-04-11/G5lgj8oKXZ9Ke365.png', 'بابوا غينيا الجديدة', 'PG', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(217, 6, 'Pitcairn', 'جزر بيتكيرن', '/uploads/photos/countries/flags/2020-04-11/14OeXtvi2Upud66V.png', 'جزر بيتكيرن', 'PN', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(218, 6, 'Samoa', 'ساموا', '/uploads/photos/countries/flags/2020-04-11/e1ZxVGSyatJnt0nz.png', 'ساموا', 'WS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(219, 6, 'Solomon Islands', 'جزر سليمان', '/uploads/photos/countries/flags/2020-04-11/oGLGgDMLsqeFzbtN.png', 'جزر سليمان', 'SB', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(220, 6, 'Tokelau', 'توكلو', '/uploads/photos/countries/flags/2020-04-11/xUbZt6OUNyvJGJ2X.png', 'توكلو', 'TK', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(221, 6, 'Tonga', 'تونغا', '/uploads/photos/countries/flags/2020-04-11/jbBEAKrLdZOCqQNm.png', 'تونغا', 'TO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(222, 6, 'Tuvalu', 'توفالو', '/uploads/photos/countries/flags/2020-04-11/lptUwmiSltqmfrPm.png', 'توفالو', 'TV', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(223, 6, 'Vanuatu', 'فانواتو', '/uploads/photos/countries/flags/2020-04-11/iMbNVfWOrslqO3sa.png', 'فانواتو', 'VU', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(224, 6, 'Wallis & Futuna Islands', 'واليس وفوتونا', '/uploads/photos/countries/flags/2020-04-11/e0DPvHpKFsHCor9i.png', 'واليس وفوتونا', 'WF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(225, 5, 'Argentina', 'الأرجنتين', '/uploads/photos/countries/flags/2020-04-11/a5pV1CrCWXa2cC3f.png', 'الأرجنتين', 'AR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(226, 5, 'Bolivia', 'بوليفيا', '/uploads/photos/countries/flags/2020-04-11/m9TU8OuAboRahk7B.png', 'بوليفيا', 'BO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(227, 5, 'Brazil', 'البرازيل', '/uploads/photos/countries/flags/2020-04-11/uOM15msjD1jNJsuz.png', 'البرازيل', 'BR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(228, 5, 'Chile', 'تشيلي', '/uploads/photos/countries/flags/2020-04-11/cMe0nyb1fHuVzQIE.png', 'تشيلي', 'CL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(229, 5, 'Colombia', 'كولومبيا', '/uploads/photos/countries/flags/2020-04-11/B53TKKXq6X4wTOyi.png', 'كولومبيا', 'CO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(230, 5, 'Ecuador', 'الاكوادور', '/uploads/photos/countries/flags/2020-04-11/2hDuUHl0UcaKttd0.png', 'الاكوادور', 'EC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(231, 5, 'French Guiana', 'غينيا الفرنسية', '/uploads/photos/countries/flags/2020-04-11/ddpw8cIQzC9KXE9E.png', 'غينيا الفرنسية', 'GF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(232, 5, 'Guyana', 'غويانا', '/uploads/photos/countries/flags/2020-04-11/gD6O6OobWPsPz0nP.png', 'غويانا', 'GY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(233, 5, 'Paraguay', 'باراغواي', '/uploads/photos/countries/flags/2020-04-11/JBtgK3WYm7kblZuf.png', 'باراغواي', 'PY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(234, 5, 'Peru', 'بيرو', '/uploads/photos/countries/flags/2020-04-11/OOmn7e7sS7za08YG.png', 'بيرو', 'PE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(235, 5, 'Suriname', 'سورينام', '/uploads/photos/countries/flags/2020-04-11/zQkbp7yLpoEPwy85.png', 'سورينام', 'SR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(236, 5, 'Uruguay', 'أوروغواي', '/uploads/photos/countries/flags/2020-04-11/7tqn9tr9EaMWxw1B.png', 'أوروغواي', 'UY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(237, 5, 'Venezuela', 'فنزويلا', '/uploads/photos/countries/flags/2020-04-11/YSTCJciRdLR2oHpH.png', 'فنزويلا', 'VE', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(305, 5, 'Puerto Rico', 'بورتوريكو', '/uploads/photos/countries/flags/2020-04-11/2OD9YUyei2W1h15o.png', 'بورتوريكو', 'PR', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1416515, 7, 'French Southern Territories', 'أراض فرنسية جنوبية وأنتارتيكية', '/uploads/photos/countries/flags/2020-04-11/n30U655WxYxqrC8q.png', 'أراض فرنسية جنوبية وأنتارتيكية', 'TF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1416516, 5, 'South Georgia & South Sandwich', 'جورجيا الجنوبية وجزر ساندويتش الجنوبية', '/uploads/photos/countries/flags/2020-04-11/kSnKeCEJel9CIiFz.png', 'جورجيا الجنوبية وجزر ساندويتش الجنوبية', 'GS', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1416517, 2, 'Western Sahara', 'الصحراء الغربية', '/uploads/photos/countries/flags/2020-04-11/iPTg0DYno0ewhFyJ.png', 'الصحراء الغربية', 'EH', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1467199, 3, 'Autonomous Republic of Crimea', 'جمهورية القرم', '/uploads/photos/countries/flags/2020-04-11/DXfKj8BAeUqAWijj.png', 'جمهورية القرم', 'XC', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1473228, 3, 'Abkhazia', 'أبخازيا', '/uploads/photos/countries/flags/2020-04-11/TpUv8yf4QTKV93S4.png', 'أبخازيا', 'AB', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1495187, 3, 'Kosovo', 'كوسوفو', '/uploads/photos/countries/flags/2020-04-11/vwxHNhlDfDkiuAg0.png', 'كوسوفو', 'KV', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1505439, 3, 'Northern Cyprus', 'شمال قبرص', '/uploads/photos/countries/flags/2020-04-11/lgDVMnBnmFjrLRnV.png', 'شمال قبرص', 'NY', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1505440, 4, 'Sint Maarten', 'سانت مارتن', '/uploads/photos/countries/flags/2020-09-19/q65ZFzXhWrRxozb2.png', 'Sint Maarten', 'MF', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1505441, 3, 'Faroe Islands', 'جزر فارو', '/uploads/photos/countries/flags/2020-09-19/PfHwOmlK6yr5QTE6.png', 'Faroe Islands', 'FO', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1505442, 5, 'Curacao', 'كوراساو', '/uploads/photos/countries/flags/2020-09-19/iknlAAThkW8W1Ciq.png', 'Curaçao', 'CW', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1505443, 4, 'Saint Barthelemy', 'سانت بارتيليمي', '/uploads/photos/countries/flags/2020-09-19/grL7Q7b9jUXF1ZhR.png', 'St. Barthélemy', 'BL', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01'),
(1505444, 5, 'Caribbean Netherlands', 'هولندا الكاريبية', '/uploads/photos/countries/flags/2020-09-19/IFtsD93uVSBXSGb2.png', 'Caribbean Netherlands', 'BQ', 'inactive', '2024-07-31 19:07:01', '2024-07-31 19:07:01');

-- --------------------------------------------------------

--
-- Table structure for table `country_phone_codes`
--

CREATE TABLE `country_phone_codes` (
  `id` bigint UNSIGNED NOT NULL,
  `country_id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `country_phone_codes`
--

INSERT INTO `country_phone_codes` (`id`, `country_id`, `code`, `status`, `updated_at`, `created_at`) VALUES
(1, 9, '213', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(2, 10, '244', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(3, 11, '229', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(4, 12, '267', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(5, 13, '226', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(6, 14, '257', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(7, 15, '237', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(8, 16, '238', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(9, 17, '236', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(10, 18, '235', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(11, 19, '269', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(12, 21, '243', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(13, 22, '253', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(14, 20, '242', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(15, 23, '20', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(16, 24, '240', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(17, 25, '291', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(18, 26, '251', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(19, 27, '241', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(20, 28, '220', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(21, 29, '233', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(22, 30, '244', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(23, 31, '245', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(24, 32, '225', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(25, 33, '254', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(26, 34, '266', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(27, 35, '231', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(28, 36, '218', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(29, 37, '261', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(30, 38, '265', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(31, 39, '223', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(32, 40, '222', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(33, 41, '230', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(34, 42, '262', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(35, 43, '212', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(36, 44, '258', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(37, 45, '264', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(38, 46, '227', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(39, 47, '234', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(40, 48, '262', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(41, 49, '250', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(42, 50, '290', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(43, 51, '239', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(44, 52, '221', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(45, 53, '248', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(46, 54, '232', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(47, 55, '252', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(48, 56, '27', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(49, 57, '211', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(50, 58, '268', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(51, 59, '255', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(52, 60, '228', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(53, 61, '216', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(54, 62, '256', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(55, 63, '260', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(56, 64, '263', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(57, 65, '93', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(58, 66, '374', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(59, 67, '994', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(60, 68, '973', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(61, 69, '880', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(62, 70, '975', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(63, 71, '673', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(64, 72, '855', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(65, 73, '86', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(66, 74, '670', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(67, 75, '995', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(68, 76, '852', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(69, 77, '91', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(70, 78, '62', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(71, 79, '98', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(72, 80, '964', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(73, 81, '972', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(74, 82, '81', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(75, 83, '962', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(76, 84, '77', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(77, 85, '965', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(78, 86, '996', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(79, 87, '856', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(80, 88, '961', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(81, 89, '853', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(82, 90, '60', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(83, 91, '960', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(84, 92, '976', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(85, 93, '95', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(86, 94, '977', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(87, 95, '850', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(88, 96, '968', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(89, 97, '92', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(90, 98, '970', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(91, 99, '63', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(92, 100, '974', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(93, 101, '966', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(94, 102, '65', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(95, 103, '82', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(96, 104, '94', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(97, 105, '963', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(98, 106, '886', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(99, 107, '992', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(100, 108, '66', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(101, 109, '90', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(102, 110, '993', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(103, 111, '971', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(104, 112, '998', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(105, 113, '84', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(106, 114, '967', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(107, 115, '1264', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(108, 116, '1268', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(109, 117, '297', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(110, 118, '1242', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(111, 119, '1246', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(112, 120, '501', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(113, 121, '1441', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(114, 122, '1', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(115, 123, '1345', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(116, 124, '506', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(117, 125, '53', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(118, 126, '767', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(119, 127, '809', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(120, 128, '503', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(121, 129, '299', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(122, 130, '1473', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(123, 131, '590', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(124, 132, '502', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(125, 133, '509', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(126, 134, '504', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(127, 135, '876', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(128, 136, '596', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(129, 137, '52', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(130, 138, '1', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(131, 139, '599', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(132, 140, '505', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(133, 141, '507', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(134, 142, '1869', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(135, 143, '1758', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(136, 144, '508', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(137, 145, '1784', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(138, 146, '868', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(139, 147, '1', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(140, 148, '1', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(141, 149, '1284', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(142, 150, '1', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(143, 151, '355', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(144, 152, '376', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(145, 153, '43', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(146, 154, '375', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(147, 155, '32', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(148, 156, '387', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(149, 157, '359', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(150, 158, '385', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(151, 159, '357', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(152, 160, '420', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(153, 161, '45', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(154, 162, '372', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(155, 163, '358', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(156, 164, '33', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(157, 165, '49', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(158, 166, '350', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(159, 167, '30', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(160, 168, '36', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(161, 169, '354', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(162, 170, '353', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(163, 171, '39', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(164, 172, '371', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(165, 173, '423', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(166, 174, '370', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(167, 175, '352', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(168, 176, '389', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(169, 177, '373', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(170, 178, '377', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(171, 179, '382', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(172, 180, '31', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(173, 181, '47', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(174, 182, '48', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(175, 183, '351', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(176, 184, '356', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(177, 185, '40', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(178, 186, '7', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(179, 187, '378', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(180, 188, '381', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(181, 189, '421', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(182, 190, '386', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(183, 191, '34', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(184, 192, '46', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(185, 193, '41', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(186, 194, '380', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(187, 195, '44', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(188, 196, '379', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(189, 197, '684', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(190, 198, '61', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(191, 199, '61', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(192, 200, '61.', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(193, 201, '682', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(194, 202, '679', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(195, 203, '689', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(196, 204, '1671', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(197, 205, '672', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(198, 206, '686', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(199, 207, '692', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(200, 208, '691', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(201, 209, '674', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(202, 210, '687', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(203, 211, '64', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(204, 212, '683', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(205, 213, '672', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(206, 214, '.1670', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(207, 215, '680', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(208, 216, '675', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(209, 217, '64', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(210, 218, '685', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(211, 219, '677', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(212, 220, '690', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(213, 221, '676', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(214, 222, '688', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(215, 223, '678', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(216, 224, '681', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(217, 225, '54', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(218, 226, '591', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(219, 227, '55', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(220, 228, '56', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(221, 229, '57', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(222, 230, '593', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(223, 231, '594', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(224, 232, '592', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(225, 233, '595', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(226, 234, '51', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(227, 235, '597', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(228, 236, '598', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(229, 237, '58', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(230, 305, '1', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(231, 1416515, '262', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(232, 1416516, '500', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(233, 1416517, '212', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(234, 1467199, '365', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(235, 1473228, '995', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(236, 1495187, '383', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(237, 1505439, '90392', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(238, 1505440, '599', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(239, 1505441, '298', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(240, 1505442, '599', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(241, 1505443, '590', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12'),
(242, 1505444, '599', 'active', '2024-07-31 19:09:12', '2024-07-31 19:09:12');

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` bigint UNSIGNED NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `iso` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `en_name`, `ar_name`, `iso`, `status`, `updated_at`, `created_at`) VALUES
(1, 'US Dollar', 'دولار أمريكي', 'USD', 'active', '2024-08-09 19:04:02', '2024-07-31 19:50:30');

-- --------------------------------------------------------

--
-- Table structure for table `currency_rates`
--

CREATE TABLE `currency_rates` (
  `id` bigint UNSIGNED NOT NULL,
  `currency_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `change_factor` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currency_rates`
--

INSERT INTO `currency_rates` (`id`, `currency_id`, `change_factor`, `status`, `updated_at`, `created_at`) VALUES
(1, 1, '1', 'active', '2024-07-31 19:50:44', '2024-07-31 19:50:44');

-- --------------------------------------------------------

--
-- Table structure for table `extra_sub_categories`
--

CREATE TABLE `extra_sub_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `sub_category_id` bigint UNSIGNED NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/uploads/placeholder/default_image.png',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_value` blob NOT NULL,
  `en_value` blob NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_description` blob,
  `en_description` blob,
  `ar_company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `en_company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ar_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `en_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fax` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `viber` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snapchat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `application_commission` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `app_logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/uploads/placeholder/default_image.png',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `ar_name`, `en_name`, `ar_description`, `en_description`, `ar_company_name`, `en_company_name`, `ar_address`, `en_address`, `mobile`, `email`, `fax`, `telephone`, `whatsapp`, `viber`, `snapchat`, `facebook`, `twitter`, `instagram`, `google`, `linkedin`, `application_commission`, `app_logo`, `status`, `updated_at`, `created_at`) VALUES
(1, 'تيمبليت', 'template', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '/uploads/photos/setting/app/2024-08-08/lMOIbnuvw2j30xhW.png', 'active', '2024-08-08 10:12:39', '2024-07-31 19:21:11');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `data_before` blob,
  `data_current` blob,
  `type` enum('add','edit','delete','activate','disable','try_login','login','accept','reject','reply') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'add',
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  `ip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` bigint UNSIGNED DEFAULT NULL,
  `country_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000002_create_jobs_table', 1),
(2, '2024_07_21_120329_create_personal_access_tokens_table', 1),
(3, '2024_07_31_172655_create_continents_table', 1),
(4, '2024_07_31_182723_create_countries_table', 1),
(5, '2024_07_31_184426_create_country_phone_codes_table', 1),
(6, '2024_07_31_184437_create_cities_table', 1),
(7, '2024_07_31_191427_create_general_settings_table', 2),
(8, '2024_07_31_193312_create_faqs_table', 3),
(9, '2024_07_31_193928_create_pages_table', 4),
(10, '2024_07_31_194223_create_currencies_table', 5),
(11, '2024_07_31_194230_create_currency_rates_table', 5),
(12, '2024_07_31_195348_create_walkthroughs_table', 6),
(13, '2024_07_31_200324_create_roles_table', 7),
(14, '2024_07_31_201754_create_permissions_table', 8),
(15, '2024_07_31_202357_create_role_permissions_table', 9),
(16, '2024_07_31_202381_create_users_table', 10),
(17, '2024_08_01_084536_create_oauth_auth_codes_table', 11),
(18, '2024_08_01_084537_create_oauth_access_tokens_table', 11),
(19, '2024_08_01_084538_create_oauth_refresh_tokens_table', 11),
(20, '2024_08_01_084539_create_oauth_clients_table', 11),
(21, '2024_08_01_084540_create_oauth_personal_access_clients_table', 11),
(22, '2024_08_03_155202_create_user_email_verifications_table', 12),
(23, '2024_08_03_155219_create_user_mobile_verifications_table', 12),
(24, '2024_08_03_155324_create_password_reset_tokens_table', 12),
(25, '2024_08_10_193758_create_categories_table', 13),
(26, '2024_08_10_193805_create_sub_categories_table', 13),
(27, '2024_08_10_193816_create_extra_sub_categories_table', 13),
(29, '2024_08_11_103336_create_admin_contacts_table', 14),
(30, '2024_08_12_114328_create_logs_table', 15);

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `scopes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Laravel Personal Access Client', '3WZb4ePtnz7CfXWzs2eMQrK8n6NrLqX4brZv3whb', NULL, 'http://localhost', 1, 0, 0, '2024-08-01 05:45:45', '2024-08-01 05:45:45'),
(2, NULL, 'Laravel Password Grant Client', 'NN3A6tbUnDcSGMB2v2JjSApvzFQLKoffkRjJZiG9', 'users', 'http://localhost', 0, 1, 0, '2024-08-01 05:45:45', '2024-08-01 05:45:45');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2024-08-01 05:45:45', '2024-08-01 05:45:45');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_value` longblob NOT NULL,
  `en_value` longblob NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `key`, `ar_name`, `en_name`, `ar_value`, `en_value`, `status`, `updated_at`, `created_at`) VALUES
(1, 'privacy_policy', 'سياسة الخصوصية', 'Privacy Policy', 0x3c7020636c6173733d224d736f4e6f726d616c22206469723d2252544c22207374796c653d226d617267696e3a2030636d3b206261636b67726f756e642d696d6167653a20696e697469616c3b206261636b67726f756e642d706f736974696f6e3a20696e697469616c3b206261636b67726f756e642d73697a653a20696e697469616c3b206261636b67726f756e642d7265706561743a20696e697469616c3b206261636b67726f756e642d6174746163686d656e743a20696e697469616c3b206261636b67726f756e642d6f726967696e3a20696e697469616c3b206261636b67726f756e642d636c69703a20696e697469616c3b20666f6e742d73697a653a20313270743b20666f6e742d66616d696c793a2043616c696272692c2073616e732d73657269663b20636f6c6f723a20233030303030303b20646972656374696f6e3a2072746c3b20756e69636f64652d626964693a20656d6265643b20746578742d616c69676e3a2063656e7465723b223e3c7374726f6e673ed8b3d98ad8a7d8b3d8a920d8a7d984d8aed8b5d988d8b5d98ad8a93c2f7374726f6e673e3c2f703e, 0x3c70207374796c653d22746578742d616c69676e3a2063656e7465723b223e5072697661637920506f6c6963793c2f703e, 'active', '2024-08-09 13:38:24', '2024-08-09 11:07:33'),
(2, 'term_conditions ', 'الشروط و الأحكام', 'Terms And Conditions', 0x3c70207374796c653d22746578742d616c69676e3a2063656e7465723b223e3c7374726f6e673ed8a7d984d8b4d8b1d988d8b720d98820d8a7d984d8a3d8add983d8a7d9853c2f7374726f6e673e3c2f703e, 0x3c70207374796c653d22746578742d616c69676e3a2063656e7465723b223e3c656d3e5465726d7320416e6420436f6e646974696f6e733c2f656d3e3c2f703e, 'active', '2024-08-09 13:38:58', '2024-08-09 11:07:37'),
(3, 'about_us', 'من نحن', 'About Us', 0x3c70207374796c653d22746578742d616c69676e3a2063656e7465723b223e3c7374726f6e673ed985d98620d986d8add9863c2f7374726f6e673e3c2f703e, 0x3c70207374796c653d22746578742d616c69676e3a2063656e7465723b223e3c656d3e41626f75742055733c2f656d3e3c2f703e, 'active', '2024-08-09 13:39:25', '2024-08-09 11:07:53');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_request_at` timestamp NULL DEFAULT NULL,
  `token_request_count` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `tag` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `tag`, `key`, `ar_name`, `en_name`, `status`, `updated_at`, `created_at`) VALUES
(1, 'countries', 'show_countries', 'مشاهدة الدول', 'show countries', 'active', '2024-08-14 09:54:34', '2024-08-14 09:54:34'),
(2, 'countries', 'filter_countries', 'فلترة الدول', 'filter countries', 'active', '2024-08-14 14:40:10', '2024-08-14 14:40:10'),
(3, 'countries', 'export_countries', 'تصدير الدول', 'export countries', 'active', '2024-08-14 14:40:50', '2024-08-14 14:40:50'),
(4, 'countries', 'add_countries', 'إضافة الدول', 'add countries', 'active', '2024-08-14 14:44:38', '2024-08-14 14:41:26'),
(5, 'countries', 'edit_countries', 'تعديل الدول', 'edit countries', 'active', '2024-08-14 14:42:10', '2024-08-14 14:41:54'),
(6, 'countries', 'delete_countries', 'حذف الدول', 'delete countries', 'active', '2024-08-14 14:42:41', '2024-08-14 14:42:41'),
(7, 'countries', 'activate_countries', 'تفعيل الدول', 'activate countries', 'active', '2024-08-14 14:43:28', '2024-08-14 14:43:28'),
(8, 'countries', 'disable_countries', 'تعطيل الدول', 'disable countries', 'active', '2024-08-14 14:44:08', '2024-08-14 14:44:08'),
(9, 'cities', 'show_cities', 'مشاهدة المدن', 'show cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(10, 'cities', 'filter_cities', 'فلترة المدن', 'filter cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(11, 'cities', 'export_cities', 'تصدير المدن', 'export cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(12, 'cities', 'add_cities', 'إضافة المدن', 'add cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(13, 'cities', 'edit_cities', 'تعديل المدن', 'edit cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(14, 'cities', 'delete_cities', 'حذف المدن', 'delete cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(15, 'cities', 'activate_cities', 'تفعيل المدن', 'activate cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(16, 'cities', 'disable_cities', 'تعطيل المدن', 'disable cities', 'active', '2024-08-14 17:47:06', '2024-08-14 17:47:06'),
(17, 'categories', 'show_categories', 'مشاهدة التصنيفات', 'show categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(18, 'categories', 'filter_categories', 'فلترة التصنيفات', 'filter categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(19, 'categories', 'export_categories', 'تصدير التصنيفات', 'export categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(20, 'categories', 'add_categories', 'إضافة التصنيفات', 'add categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(21, 'categories', 'edit_categories', 'تعديل التصنيفات', 'edit categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(22, 'categories', 'delete_categories', 'حذف التصنيفات', 'delete categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(23, 'categories', 'activate_categories', 'تفعيل التصنيفات', 'activate categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(24, 'categories', 'disable_categories', 'تعطيل التصنيفات', 'disable categories', 'active', '2024-08-14 17:48:03', '2024-08-14 17:48:03'),
(25, 'sub_categories', 'show_sub_categories', 'مشاهدة التصنيفات الفرعية', 'show sub categories', 'active', '2024-08-14 17:51:41', '2024-08-14 17:48:43'),
(26, 'sub_categories', 'filter_sub_categories', 'فلترة التصنيفات الفرعية', 'filter sub categories', 'active', '2024-08-14 17:51:48', '2024-08-14 17:48:43'),
(27, 'sub_categories', 'export_sub_categories', 'تصدير التصنيفات الفرعية', 'export sub categories', 'active', '2024-08-14 17:51:53', '2024-08-14 17:48:43'),
(28, 'sub_categories', 'add_sub_categories', 'إضافة التصنيفات الفرعية', 'add sub categories', 'active', '2024-08-14 17:51:57', '2024-08-14 17:48:43'),
(29, 'sub_categories', 'edit_sub_categories', 'تعديل التصنيفات الفرعية', 'edit sub categories', 'active', '2024-08-14 17:52:00', '2024-08-14 17:48:43'),
(30, 'sub_categories', 'delete_sub_categories', 'حذف التصنيفات الفرعية', 'delete sub categories', 'active', '2024-08-14 17:52:05', '2024-08-14 17:48:43'),
(31, 'sub_categories', 'activate_sub_categories', 'تفعيل التصنيفات الفرعية', 'activate sub categories', 'active', '2024-08-14 17:52:09', '2024-08-14 17:48:43'),
(32, 'sub_categories', 'disable_sub_categories', 'تعطيل التصنيفات الفرعية', 'disable sub categories', 'active', '2024-08-14 17:52:13', '2024-08-14 17:48:43'),
(33, 'extra_sub_categories', 'show_extra_sub_categories', 'مشاهدة التصنيفات الفرعية الإضافية', 'show extra sub categories', 'active', '2024-08-14 17:52:23', '2024-08-14 17:50:04'),
(34, 'extra_sub_categories', 'filter_extra_sub_categories', 'فلترة التصنيفات الفرعية الإضافية', 'filter extra sub categories', 'active', '2024-08-14 17:52:31', '2024-08-14 17:50:04'),
(35, 'extra_sub_categories', 'export_extra_sub_categories', 'تصدير التصنيفات الفرعية الإضافية', 'export extra sub categories', 'active', '2024-08-14 17:52:44', '2024-08-14 17:50:04'),
(36, 'extra_sub_categories', 'add_extra_sub_categories', 'إضافة التصنيفات الفرعية الإضافية', 'add extra sub categories', 'active', '2024-08-14 17:52:52', '2024-08-14 17:50:04'),
(37, 'extra_sub_categories', 'edit_extra_sub_categories', 'تعديل التصنيفات الفرعية الإضافية', 'edit extra sub categories', 'active', '2024-08-14 17:53:01', '2024-08-14 17:50:04'),
(38, 'extra_sub_categories', 'delete_extra_sub_categories', 'حذف التصنيفات الفرعية الإضافية', 'delete extra sub categories', 'active', '2024-08-14 17:53:11', '2024-08-14 17:50:04'),
(39, 'extra_sub_categories', 'activate_extra_sub_categories', 'تفعيل التصنيفات الفرعية الإضافية', 'activate extra sub categories', 'active', '2024-08-14 17:53:21', '2024-08-14 17:50:04'),
(40, 'extra_sub_categories', 'disable_extra_sub_categories', 'تعطيل التصنيفات الفرعية الإضافية', 'disable extra sub categories', 'active', '2024-08-14 17:53:30', '2024-08-14 17:50:04'),
(41, 'admin_contacts', 'show_admin_contacts', 'مشاهدة تواصلات الأعضاء', 'show admin contacts', 'active', '2024-08-14 17:56:05', '2024-08-14 17:56:05'),
(42, 'admin_contacts', 'filter_admin_contacts', 'فلترة تواصلات الأعضاء', 'filter admin contacts', 'active', '2024-08-14 17:56:05', '2024-08-14 17:56:05'),
(43, 'admin_contacts', 'export_admin_contacts', 'تصدير تواصلات الأعضاء', 'export admin contacts', 'active', '2024-08-14 17:56:05', '2024-08-14 17:56:05'),
(44, 'admin_contacts', 'reply_admin_contacts', 'الرد على تواصلات الأعضاء', 'reply admin_contacts', 'active', '2024-08-14 17:56:05', '2024-08-14 17:56:05'),
(45, 'admin_contacts', 'delete_admin_contacts', 'حذف تواصلات الأعضاء', 'delete admin contacts', 'active', '2024-08-14 17:56:05', '2024-08-14 17:56:05'),
(46, 'admin_contacts', 'activate_admin_contacts', 'تفعيل تواصلات الأعضاء', 'activate admin contacts', 'active', '2024-08-14 17:56:05', '2024-08-14 17:56:05'),
(47, 'admin_contacts', 'disable_admin_contacts', 'تعطيل تواصلات الأعضاء', 'disable admin contacts', 'active', '2024-08-14 17:56:05', '2024-08-14 17:56:05'),
(48, 'pages', 'show_pages', 'مشاهدة الصفحات الثابتة', 'show pages', 'active', '2024-08-14 18:01:23', '2024-08-14 18:01:23'),
(49, 'pages', 'edit_pages', 'تعديل الصفحات الثابتة', 'edit pages', 'active', '2024-08-14 18:01:23', '2024-08-14 18:01:23'),
(50, 'profile', 'show_profile', 'مشاهدة البروفايل', 'show profile', 'active', '2024-08-14 18:02:14', '2024-08-14 18:02:14'),
(51, 'profile', 'edit_profile', 'تعديل البروفايل', 'edit profile', 'active', '2024-08-14 18:02:14', '2024-08-14 18:02:14'),
(52, 'general_settings', 'show_general_settings', 'مشاهدة الإعدادات العامة', 'show general settings', 'active', '2024-08-14 18:03:40', '2024-08-14 18:03:40'),
(53, 'general_settings', 'edit_general_settings', 'تعديل الإعدادات العامة', 'edit general settings', 'active', '2024-08-14 18:03:40', '2024-08-14 18:03:40'),
(54, 'currencies', 'show_currencies', 'مشاهدة العملات', 'show currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(55, 'currencies', 'filter_currencies', 'فلترة العملات', 'filter currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(56, 'currencies', 'export_currencies', 'تصدير العملات', 'export currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(57, 'currencies', 'add_currencies', 'إضافة العملات', 'add currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(58, 'currencies', 'edit_currencies', 'تعديل العملات', 'edit currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(59, 'currencies', 'delete_currencies', 'حذف العملات', 'delete currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(60, 'currencies', 'activate_currencies', 'تفعيل العملات', 'activate currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(61, 'currencies', 'disable_currencies', 'تعطيل العملات', 'disable currencies', 'active', '2024-08-14 18:04:36', '2024-08-14 18:04:36'),
(62, 'faqs', 'show_faqs', 'مشاهدة الأسئلة الشائعة', 'show faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(63, 'faqs', 'filter_faqs', 'فلترة الأسئلة الشائعة', 'filter faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(64, 'faqs', 'export_faqs', 'تصدير الأسئلة الشائعة', 'export faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(65, 'faqs', 'add_faqs', 'إضافة الأسئلة الشائعة', 'add faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(66, 'faqs', 'edit_faqs', 'تعديل الأسئلة الشائعة', 'edit faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(67, 'faqs', 'delete_faqs', 'حذف الأسئلة الشائعة', 'delete faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(68, 'faqs', 'activate_faqs', 'تفعيل الأسئلة الشائعة', 'activate faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(69, 'faqs', 'disable_faqs', 'تعطيل الأسئلة الشائعة', 'disable faqs', 'active', '2024-08-14 18:05:25', '2024-08-14 18:05:25'),
(70, 'walkthroughs', 'show_walkthroughs', 'مشاهدة الشاشات التعريفية', 'show walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(71, 'walkthroughs', 'filter_walkthroughs', 'فلترة الشاشات التعريفية', 'filter walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(72, 'walkthroughs', 'export_walkthroughs', 'تصدير الشاشات التعريفية', 'export walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(73, 'walkthroughs', 'add_walkthroughs', 'إضافة الشاشات التعريفية', 'add walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(74, 'walkthroughs', 'edit_walkthroughs', 'تعديل الشاشات التعريفية', 'edit walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(75, 'walkthroughs', 'delete_walkthroughs', 'حذف الشاشات التعريفية', 'delete walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(76, 'walkthroughs', 'activate_walkthroughs', 'تفعيل الشاشات التعريفية', 'activate walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(77, 'walkthroughs', 'disable_walkthroughs', 'تعطيل الشاشات التعريفية', 'disable walkthroughs', 'active', '2024-08-14 18:06:44', '2024-08-14 18:06:44'),
(78, 'permissions', 'show_permissions', 'مشاهدة الصلاحيات', 'show permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(79, 'permissions', 'filter_permissions', 'فلترة الصلاحيات', 'filter permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(80, 'permissions', 'export_permissions', 'تصدير الصلاحيات', 'export permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(81, 'permissions', 'add_permissions', 'إضافة الصلاحيات', 'add permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(82, 'permissions', 'edit_permissions', 'تعديل الصلاحيات', 'edit permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(83, 'permissions', 'delete_permissions', 'حذف الصلاحيات', 'delete permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(84, 'permissions', 'activate_permissions', 'تفعيل الصلاحيات', 'activate permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(85, 'permissions', 'disable_permissions', 'تعطيل الصلاحيات', 'disable permissions', 'active', '2024-08-14 19:26:57', '2024-08-14 19:26:57'),
(86, 'roles', 'show_roles', 'مشاهدة الأدوار', 'show roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(87, 'roles', 'filter_roles', 'فلترة الأدوار', 'filter roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(88, 'roles', 'export_roles', 'تصدير الأدوار', 'export roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(89, 'roles', 'add_roles', 'إضافة الأدوار', 'add roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(90, 'roles', 'edit_roles', 'تعديل الأدوار', 'edit roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(91, 'roles', 'delete_roles', 'حذف الأدوار', 'delete roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(92, 'roles', 'activate_roles', 'تفعيل الأدوار', 'activate roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(93, 'roles', 'disable_roles', 'تعطيل الأدوار', 'disable roles', 'active', '2024-08-14 19:28:44', '2024-08-14 19:28:44'),
(94, 'admin_users', 'show_admin_users', 'مشاهدة مستخدمي لوحة التحكم', 'show admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(95, 'admin_users', 'filter_admin_users', 'فلترة مستخدمي لوحة التحكم', 'filter admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(96, 'admin_users', 'export_admin_users', 'تصدير مستخدمي لوحة التحكم', 'export admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(97, 'admin_users', 'add_admin_users', 'إضافة مستخدمي لوحة التحكم', 'add admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(98, 'admin_users', 'edit_admin_users', 'تعديل مستخدمي لوحة التحكم', 'edit admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(99, 'admin_users', 'delete_admin_users', 'حذف مستخدمي لوحة التحكم', 'delete admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(100, 'admin_users', 'activate_admin_users', 'تفعيل مستخدمي لوحة التحكم', 'activate admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(101, 'admin_users', 'disable_admin_users', 'تعطيل مستخدمي لوحة التحكم', 'disable admin users', 'active', '2024-08-14 19:30:51', '2024-08-14 19:30:51'),
(102, 'members', 'show_members', 'مشاهدة مستخدمي التطبيق', 'show members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(103, 'members', 'filter_members', 'فلترة مستخدمي التطبيق', 'filter members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(104, 'members', 'export_members', 'تصدير مستخدمي التطبيق', 'export members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(105, 'members', 'add_members', 'إضافة مستخدمي التطبيق', 'add members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(106, 'members', 'edit_members', 'تعديل مستخدمي التطبيق', 'edit members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(107, 'members', 'delete_members', 'حذف مستخدمي التطبيق', 'delete members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(108, 'members', 'activate_members', 'تفعيل مستخدمي التطبيق', 'activate members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(109, 'members', 'disable_members', 'تعطيل مستخدمي التطبيق', 'disable members', 'active', '2024-08-14 19:31:41', '2024-08-14 19:31:41'),
(110, 'logs', 'show_logs', 'مشاهدة السجلات', 'show logs', 'active', '2025-06-25 10:09:25', '2025-06-25 10:09:25'),
(111, 'logs', 'show_login_logs', 'مشاهدة سجلات الدخول', 'show logs', 'active', '2025-06-25 10:09:25', '2025-06-25 10:09:25'),
(112, 'logs', 'filter_logs', 'فلترة السجلات', 'filter logs', 'active', '2025-06-25 10:09:25', '2025-06-25 10:09:25'),
(113, 'logs', 'export_logs', 'تصدير السجلات', 'export logs', 'active', '2025-06-25 10:09:25', '2025-06-25 10:09:25'),
(114, 'logs', 'delete_logs', 'حذف السجلات', 'delete logs', 'active', '2025-06-25 10:09:25', '2025-06-25 10:09:25');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `ar_name`, `en_name`, `status`, `updated_at`, `created_at`) VALUES
(1, 'سوبر آدمن', 'super_admin', 'active', '2024-08-14 12:05:50', '2024-07-31 20:10:33'),
(2, 'مستخدم التطبيق', 'member', 'active', '2024-07-31 20:10:33', '2024-07-31 20:10:33'),
(3, 'مستخدم التطبيق 2', 'member 2', 'active', '2024-07-31 20:10:33', '2024-07-31 20:10:33'),
(4, 'آدمن', 'admin', 'active', '2024-08-14 12:06:08', '2024-07-31 20:10:33'),
(5, 'محرر', 'editor', 'active', '2024-08-14 16:22:15', '2024-08-14 16:22:15');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `permission_id` bigint UNSIGNED NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `en_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/uploads/placeholder/default_image.png',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `currency_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `country_id` bigint UNSIGNED NOT NULL,
  `phone_code_id` bigint UNSIGNED NOT NULL,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT '0',
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/uploads/placeholder/user_avatar.png',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `mobile` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_verified` tinyint(1) NOT NULL DEFAULT '0',
  `main_language` enum('ar','en') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ar',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `time_zone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `currency_id`, `country_id`, `phone_code_id`, `first_name`, `last_name`, `email`, `email_verified`, `profile_image`, `password`, `is_admin`, `mobile`, `mobile_verified`, `main_language`, `status`, `time_zone`, `remember_token`, `updated_at`, `created_at`) VALUES
(1, 1, 1, 85, 77, 'super', 'admin', 'admin@gmail.com', 0, '/uploads/photos/users/admin/2024-08-06/ON7j6aIgY27ncwh1.png', '$2y$12$Qfzp2Vy8CQw/9JCeG2YDHuGYby41ytuXE6yDdMH/UcuIrn7R1Rlkq', 1, '595583239', 0, 'en', 'active', NULL, NULL, '2024-08-15 07:00:54', '2024-08-01 05:59:53');

-- --------------------------------------------------------

--
-- Table structure for table `user_email_verifications`
--

CREATE TABLE `user_email_verifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_request_at` timestamp NULL DEFAULT NULL,
  `token_request_count` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_mobile_verifications`
--

CREATE TABLE `user_mobile_verifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_request_at` timestamp NULL DEFAULT NULL,
  `token_request_count` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `walkthroughs`
--

CREATE TABLE `walkthroughs` (
  `id` bigint UNSIGNED NOT NULL,
  `en_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ar_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `en_description` blob NOT NULL,
  `ar_description` blob NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/uploads/placeholder/default_image.png',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_contacts`
--
ALTER TABLE `admin_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cities_country_id_foreign` (`country_id`);

--
-- Indexes for table `continents`
--
ALTER TABLE `continents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `countries_continent_id_foreign` (`continent_id`);

--
-- Indexes for table `country_phone_codes`
--
ALTER TABLE `country_phone_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `country_phone_codes_country_id_foreign` (`country_id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currency_rates`
--
ALTER TABLE `currency_rates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `currency_rates_currency_id_foreign` (`currency_id`);

--
-- Indexes for table `extra_sub_categories`
--
ALTER TABLE `extra_sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_sub_categories_sub_category_id_foreign` (`sub_category_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `logs_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `logs_user_id_foreign` (`user_id`),
  ADD KEY `logs_country_id_foreign` (`country_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_reset_tokens_user_id_foreign` (`user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_permissions_role_id_foreign` (`role_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_country_id_foreign` (`country_id`),
  ADD KEY `users_currency_id_foreign` (`currency_id`),
  ADD KEY `users_phone_code_id_foreign` (`phone_code_id`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- Indexes for table `user_email_verifications`
--
ALTER TABLE `user_email_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_email_verifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `user_mobile_verifications`
--
ALTER TABLE `user_mobile_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_mobile_verifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `walkthroughs`
--
ALTER TABLE `walkthroughs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_contacts`
--
ALTER TABLE `admin_contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `continents`
--
ALTER TABLE `continents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1505445;

--
-- AUTO_INCREMENT for table `country_phone_codes`
--
ALTER TABLE `country_phone_codes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=243;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `currency_rates`
--
ALTER TABLE `currency_rates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `extra_sub_categories`
--
ALTER TABLE `extra_sub_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_email_verifications`
--
ALTER TABLE `user_email_verifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_mobile_verifications`
--
ALTER TABLE `user_mobile_verifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `walkthroughs`
--
ALTER TABLE `walkthroughs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `countries`
--
ALTER TABLE `countries`
  ADD CONSTRAINT `countries_continent_id_foreign` FOREIGN KEY (`continent_id`) REFERENCES `continents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `country_phone_codes`
--
ALTER TABLE `country_phone_codes`
  ADD CONSTRAINT `country_phone_codes_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `currency_rates`
--
ALTER TABLE `currency_rates`
  ADD CONSTRAINT `currency_rates_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `extra_sub_categories`
--
ALTER TABLE `extra_sub_categories`
  ADD CONSTRAINT `sub_sub_categories_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `password_reset_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_phone_code_id_foreign` FOREIGN KEY (`phone_code_id`) REFERENCES `country_phone_codes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_email_verifications`
--
ALTER TABLE `user_email_verifications`
  ADD CONSTRAINT `user_email_verifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_mobile_verifications`
--
ALTER TABLE `user_mobile_verifications`
  ADD CONSTRAINT `user_mobile_verifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
