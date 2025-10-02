-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 02 فبراير 2025 الساعة 01:06
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotelms`
--

-- --------------------------------------------------------

--
-- بنية الجدول `about_us`
--

CREATE TABLE `about_us` (
  `about_id` int(255) NOT NULL,
  `about_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `about_us`
--

INSERT INTO `about_us` (`about_id`, `about_text`) VALUES
(1, '<h4>ddddd</h4><ul><li><i><strong>sssss</strong></i></li><li><i><strong>fffffff</strong></i></li></ul>'),
(2, '<h3>fgfgg</h3><p><i><strong>ssssss</strong></i></p><ol><li>cddddfd</li></ol>'),
(3, '<h4>dddd</h4><ul><li><i><strong>ssdfg</strong></i></li><li><i><strong>fxfghj</strong></i></li><li><i><strong>vbnm</strong></i></li></ul>'),
(4, '<p>asdfghj</p><p><i><strong>sdfghkj</strong></i></p><ol><li><i><strong>cggdfgdg</strong></i></li><li><i><strong>dfdgdgdf</strong></i></li><li><i><strong>dfsgf</strong></i></li><li><i><strong>ssfgfgdf</strong></i></li></ol>'),
(5, '<figure class=\"table\"><table><tbody><tr><td>ssssss</td><td>sssss</td></tr><tr><td>ss</td><td>ss</td></tr><tr><td>ss</td><td>ss</td></tr></tbody></table></figure>'),
(6, '<h4>safdgfhgg</h4><p>sdaafdssfd</p><p><i><strong>asfdsff</strong></i></p><ul><li><i><strong>ali</strong></i></li><li><i><strong>dsfdg</strong></i></li></ul><p><a href=\"https://www.google.com\"><i><strong>https://www.google.com</strong></i></a></p>'),
(7, ''),
(8, ''),
(9, ''),
(10, '<p>السلام عليكم</p>'),
(11, '<p>السلام عليكم</p>'),
(12, '<p>السلام عليكم</p>'),
(13, '<p>السلام عليكم</p>'),
(14, '<p>السلام عليكم</p>');

-- --------------------------------------------------------

--
-- بنية الجدول `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(10) NOT NULL,
  `customer_id` int(10) NOT NULL,
  `room_id` int(10) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `check_in` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `check_out` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `total_price` int(10) NOT NULL,
  `remaining_price` int(10) NOT NULL,
  `payment_status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `booking`
--

INSERT INTO `booking` (`booking_id`, `customer_id`, `room_id`, `booking_date`, `check_in`, `check_out`, `total_price`, `remaining_price`, `payment_status`) VALUES
(17, 17, 29, '2022-01-08 10:03:46', '08-01-2022', '11-01-2022', 80, 0, 1),
(18, 18, 30, '2022-01-08 10:05:17', '08-01-2022', '10-01-2022', 240, 0, 1),
(19, 19, 29, '2025-01-08 18:59:25', '08-01-2025', '30-01-2025', 460, 0, 1),
(20, 20, 34, '2025-01-16 16:14:09', '22-01-2025', '28-01-2025', 560, 560, 0),
(21, 21, 34, '2025-01-16 16:14:18', '22-01-2025', '28-01-2025', 560, 560, 0),
(22, 22, 31, '2025-01-31 11:47:09', '01/12/2025', '01/25/2025', 0, 0, 0),
(23, 23, 35, '2025-01-31 14:24:47', '01/02/2025', '01/25/2025', 0, 0, 0),
(24, 24, 39, '2025-01-31 18:44:14', '01/02/2025', '01/17/2025', 0, 0, 1);

-- --------------------------------------------------------

--
-- بنية الجدول `contact_us`
--

CREATE TABLE `contact_us` (
  `cont_id` int(255) NOT NULL,
  `cont_user_name` varchar(255) NOT NULL,
  `cont_user_email` varchar(255) NOT NULL,
  `cont_user_text` text NOT NULL,
  `phone` int(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `contact_us`
--

INSERT INTO `contact_us` (`cont_id`, `cont_user_name`, `cont_user_email`, `cont_user_text`, `phone`) VALUES
(2, 'ee', 'ee', 'i\'m', NULL),
(3, 'ali', 'd@d', 'i\'m ali', NULL),
(7, 'a', 'm@yahoo.com', 'aaaa', NULL),
(8, 'aa', 'd@gmail.com', 'sdsd', NULL),
(9, 'Mohammed', 'a@hotmail.com', 'eee', NULL),
(10, 'ahmed', 'a@hotmail.com', 'ff', NULL),
(11, 'Mohammed', 'a@hotmail.com', 'qwerty', NULL),
(12, 'saleh', 's@gmail.com', 'asd', NULL),
(13, 'dd', 'a@hotmail.com', 'qwertyuio;85236', NULL),
(14, 'Mohammed', 'a@hotmail.com', 'dd', NULL),
(15, 'ahmed ali', 'a@hotmail.com', 'fdghj', NULL),
(16, 'dd', 'a@hotmail.com', 'zdfsgdf', NULL),
(17, 'ali mkln', 'altyry@gmail.com', 'الوصف: غرفة مريحة تحتوي على شرفة خاصة مع إطلالة على الحديقة أو المسبح. مثالية للاسترخاء والتمتع بالهواء الطلق.\r\n\r\nالمساحة: 30-40 متر مربع.\r\n\r\nالتجهيزات: تلفزيون، ميني بار، قهوة/شاي، منطقة جلوس على الشرفة.', NULL),
(18, '', '', '', NULL),
(19, 'ali mkln', 'oracledb53@gmail.com', '<script> alert(\'Hello\')</script>', NULL),
(20, 'ali mkln', 'oracledb53@gmail.com', '<script> alert(\'Hello\')</script>', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(10) NOT NULL,
  `customer_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `contact_no` bigint(20) NOT NULL,
  `email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `id_card_type_id` int(10) NOT NULL,
  `id_card_no` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `address` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `customer`
--

INSERT INTO `customer` (`customer_id`, `customer_name`, `contact_no`, `email`, `id_card_type_id`, `id_card_no`, `address`) VALUES
(17, 'يصشي Hüseyin', 8182828282, 'admin@gmail.com', 2, '82828282828', 'USA'),
(18, 'يصشي العراقي', 8182828282828728, 'admin@gmail.com', 1, '8282828282882', 'العراق/ بغداد'),
(19, 'P8_CARDTYPEID mkln', 77026355354, 'oracledb53@gmail.ccom', 3, 'fgjkbkjyuiujih', 'sanaa'),
(20, 'متوكل mkln', 4458232739, 'oracledb111@gmail.cc123', 3, 'tyjythdrkujkyukkiy', 'sanaa'),
(21, 'متوكل mkln', 4458232739, 'oracledb111@gmail.cc123', 3, 'tyjythdrkujkyukkiy', 'sanaa'),
(22, 'P8_CARDTYPEID mklnعههه', 65255352, 'oracledb53@gmail.ccom', 2, 'dfhjih7gtkryyhg', 'sanaa'),
(23, 'P8_CARDTYPEID mklnعههه', 65255352, 'oracledb53@gmail.ccom', 2, 'dfhjih7gtkryyhg', 'sanaa'),
(24, 'أحمد علي صالح صالح', 65255352, 'oracledb53@gmail.ccom', 1, '6767576578758', 'sanaa');

-- --------------------------------------------------------

--
-- بنية الجدول `emp_history`
--

CREATE TABLE `emp_history` (
  `id` int(11) NOT NULL,
  `emp_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `from_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `to_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `emp_history`
--

INSERT INTO `emp_history` (`id`, `emp_id`, `shift_id`, `from_date`, `to_date`, `created_at`) VALUES
(30, 14, 1, '2022-01-08 10:39:00', '2022-01-08 08:40:28', '2022-01-08 10:39:00'),
(31, 14, 2, '2022-01-08 10:40:28', '2025-01-15 14:41:53', '2022-01-08 10:40:28'),
(32, 15, 2, '2025-01-08 19:07:17', NULL, '2025-01-08 19:07:17'),
(33, 16, 1, '2025-01-08 19:07:43', NULL, '2025-01-08 19:07:43'),
(34, 14, 1, '2025-01-15 16:41:53', '2025-01-31 12:40:08', '2025-01-15 16:41:53'),
(36, 25, 1, '2025-01-31 10:33:18', NULL, '2025-01-31 10:33:18'),
(37, 26, 4, '2025-01-31 11:15:20', NULL, '2025-01-31 11:15:20'),
(38, 27, 1, '2025-01-31 11:16:16', NULL, '2025-01-31 11:16:16'),
(39, 28, 1, '2025-01-31 13:35:24', NULL, '2025-01-31 13:35:24'),
(40, 14, 2, '2025-01-31 14:40:08', NULL, '2025-01-31 14:40:08');

-- --------------------------------------------------------

--
-- بنية الجدول `id_card_type`
--

CREATE TABLE `id_card_type` (
  `id_card_type_id` int(10) NOT NULL,
  `id_card_type` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `id_card_type`
--

INSERT INTO `id_card_type` (`id_card_type_id`, `id_card_type`) VALUES
(1, 'الهوية الوطنية'),
(2, 'بطاقة الناخب'),
(3, 'جواز السفر'),
(4, 'اقامة الاجنبي'),
(5, 'رخصة القيادة');

-- --------------------------------------------------------

--
-- بنية الجدول `room`
--

CREATE TABLE `room` (
  `room_id` int(10) NOT NULL,
  `room_type_id` int(10) NOT NULL,
  `room_no` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `check_in_status` tinyint(1) NOT NULL,
  `check_out_status` tinyint(1) NOT NULL,
  `deleteStatus` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `room`
--

INSERT INTO `room` (`room_id`, `room_type_id`, `room_no`, `status`, `check_in_status`, `check_out_status`, `deleteStatus`) VALUES
(29, 1, '40', NULL, 0, 1, 0),
(30, 4, '85', NULL, 0, 1, 0),
(31, 8, '7745', 1, 1, 0, 0),
(32, 4, '77', NULL, 0, 0, 0),
(33, 4, '7', NULL, 0, 0, 1),
(34, 4, '1', 1, 0, 0, 0),
(35, 4, '5', 1, 0, 0, 0),
(36, 4, '12', NULL, 0, 0, 1),
(37, 9, '100', NULL, 0, 0, 0),
(39, 7, '13', NULL, 0, 1, 0);

-- --------------------------------------------------------

--
-- بنية الجدول `room_type`
--

CREATE TABLE `room_type` (
  `room_type_id` int(10) NOT NULL,
  `room_type` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `price` int(10) NOT NULL,
  `max_person` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `room_type`
--

INSERT INTO `room_type` (`room_type_id`, `room_type`, `price`, `max_person`) VALUES
(1, 'غرفة شخص واحد', 20, 1),
(2, 'غرفة شخصين', 35, 2),
(3, 'غرفة خمس اشخاص', 60, 5),
(4, 'غرفة عائلة', 80, 9),
(5, 'سويت', 40, 3),
(6, 'جناح ملكي', 150, 10),
(7, 'غرفة مشتركة', 10, 6),
(8, 'غرف VP', 100, 8),
(9, 'غرفة سكن طلاب', 3, 6),
(10, 'سكن خاص', 8, 12);

-- --------------------------------------------------------

--
-- بنية الجدول `shift`
--

CREATE TABLE `shift` (
  `shift_id` int(10) NOT NULL,
  `shift` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `shift_timing` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `shift`
--

INSERT INTO `shift` (`shift_id`, `shift`, `shift_timing`) VALUES
(1, 'الصباح', '5:00 AM - 10:00 AM'),
(2, 'الظهر', '10:00 AM - 4:00PM'),
(3, 'المغرب', '4:00 PM - 10:00 PM'),
(4, 'ليلي', '10:00PM - 5:00AM');

-- --------------------------------------------------------

--
-- بنية الجدول `staff`
--

CREATE TABLE `staff` (
  `emp_id` int(11) NOT NULL,
  `emp_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `staff_type_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `id_card_type` int(11) NOT NULL,
  `id_card_no` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `address` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `contact_no` bigint(20) NOT NULL,
  `salary` bigint(20) NOT NULL,
  `joining_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `staff`
--

INSERT INTO `staff` (`emp_id`, `emp_name`, `staff_type_id`, `shift_id`, `id_card_type`, `id_card_no`, `address`, `contact_no`, `salary`, `joining_date`, `updated_at`) VALUES
(14, 'سعيد العتابي', 1, 2, 1, '828282828284', 'العراق/ بغداد', 8928181818824, 1000, '2022-01-08 10:39:00', '2025-01-31 14:40:08'),
(15, 'متوكل mkln', 2, 2, 2, 'dfhjih7gtkryyhg', 'sanaa', 743654356, 0, '2025-01-08 19:07:17', '2025-01-08 19:07:17'),
(16, 'متوكل mkln', 2, 1, 2, 'fgjkbkjyuiujih', 'sanaa', 4152464835345, 500, '2025-01-08 19:07:43', '2025-01-08 19:07:43'),
(17, 'علي صالح', 2, 2, 1, '202310', 'صنعاء', 770560827, 35000, '2025-01-08 22:20:45', '2025-01-22 22:22:21'),
(18, 'أحكلا', 8, 3, 4, '202310', 'غغغغ', 454, 74857, '2025-01-22 22:23:10', '2025-01-22 22:23:10'),
(19, 'خعهخخغ', 7, 1, 4, '45645', 'للعغن', 6545, 35000, '2025-01-22 22:23:45', '2025-01-22 22:23:45'),
(20, 'بلغغغغغغغغغ', 6, 3, 4, '45645', 'بلغا', 54678, 74865, '2025-01-22 22:25:08', '2025-01-22 22:25:08'),
(21, 'لبلا', 6, 2, 3, '435', 'نتاما', 45654, 546354, '2025-01-22 22:25:34', '2025-01-22 22:25:34'),
(22, 'لعا', 6, 3, 2, '456354', 'اتتىلااع', 4567453, 74345, '2025-01-22 22:26:16', '2025-01-22 22:26:16'),
(23, 'اهتناىم', 7, 1, 5, '4545333', 'ى زكت', 45654, 443245, '2025-01-22 22:26:41', '2025-01-22 22:26:41'),
(24, 'لاننل', 2, 4, 3, '4534588', 'نت رلازرن', 64634, 463744, '2025-01-22 22:27:17', '2025-01-22 22:27:17'),
(25, 'eewdd mkln', 1, 1, 1, '7452782857', 'sanaa', 770560249, 3500, '2025-01-31 10:33:18', '2025-01-31 10:33:18'),
(26, 'صعتر حمود', 4, 4, 1, '7452782857', 'sanaa', 77784546, 3500, '2025-01-31 11:15:20', '2025-01-31 11:15:20'),
(27, 'صعتر حمود', 4, 1, 2, '7452782857', 'sanaa', 77784546, 3500, '2025-01-31 11:16:16', '2025-01-31 11:16:16'),
(28, 'علاء جحاف', 1, 1, 1, '01011027440', 'صنعاء', 770560287, 150000, '2025-01-31 13:35:24', '2025-01-31 13:35:24');

-- --------------------------------------------------------

--
-- بنية الجدول `staff_type`
--

CREATE TABLE `staff_type` (
  `staff_type_id` int(10) NOT NULL,
  `staff_type` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `staff_type`
--

INSERT INTO `staff_type` (`staff_type_id`, `staff_type`) VALUES
(1, 'مدير'),
(2, 'موظف حجوزات'),
(3, 'موظف استقبال '),
(4, 'طباخ'),
(5, 'كرصون'),
(6, 'مضيف الغرف'),
(7, 'موظف ارشاد'),
(8, 'مهندس صيانة'),
(9, 'محاسب');

-- --------------------------------------------------------

--
-- بنية الجدول `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `username` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `user`
--

INSERT INTO `user` (`id`, `name`, `username`, `email`, `password`, `created_at`) VALUES
(4, 'علي أحمد', 'ahmed', 'admin1@gmail.com', '123456', '2022-01-08 10:16:09'),
(5, 'علاء', 'alaa', 'alaa@gmail.com', '123', '2025-01-08 18:57:24');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `user_id` int(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `user_gender` varchar(6) NOT NULL,
  `user_country` varchar(10) NOT NULL,
  `user_img` varchar(255) NOT NULL DEFAULT 'test.png',
  `user_type` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_password`, `user_email`, `phone`, `user_gender`, `user_country`, `user_img`, `user_type`) VALUES
(4, 'gh gh gh', '202cb962ac59075b964b07152d234b70', '102@yahoo.com', '987456321', 'Female', 'China', 'test.png', 'Admin'),
(16, 'ALAA', 'd41d8cd98f00b204e9800998ecf8427e', 'ala@gmail.com', '967770560287', 'Male', 'Yemen', 'cit1.png', 'Admin'),
(24, 'علي محمد صالح ', '202cb962ac59075b964b07152d234b70', 'ali@gmail.com', '967770560287', 'Male', 'Yemen', 'test.png', 'User'),
(26, 'علاء جحاف', '202cb962ac59075b964b07152d234b70', 'alo@gmail.com', '770560287', 'male', 'yemen', 'test.png', 'Admin'),
(31, 'ali ahmed', '7f4f501828e1edec2f345270c97e717e', 'q@gmail.ccom', '999999999999999', 'Male', 'China', '679e393e0e1b6_1738422590.jpg', 'Admin'),
(32, 'علي أحمد ', '7f4f501828e1edec2f345270c97e717e', 'all@gmail.com', '7744112255', 'Male', 'Yemen', '679e3cd5b7aaf_1738423509.png', 'Admin'),
(33, 'محمد المطحني', '7cd6cb805674662e22f59a43e2e544a2', 'mohammed@gmail.com', '730704150', 'Male', 'Yemen', 'test.png', 'Admin'),
(34, 'عبد الملك الطيري', '7cd6cb805674662e22f59a43e2e544a2', 'altyry@gmail.com', '776680022', 'Male', 'China', 'test.png', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`about_id`),
  ADD KEY `about_id` (`about_id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`cont_id`),
  ADD KEY `cont_id` (`cont_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD KEY `customer_id_type` (`id_card_type_id`);

--
-- Indexes for table `emp_history`
--
ALTER TABLE `emp_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `emp_id` (`emp_id`),
  ADD KEY `shift_id` (`shift_id`);

--
-- Indexes for table `id_card_type`
--
ALTER TABLE `id_card_type`
  ADD PRIMARY KEY (`id_card_type_id`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`room_id`),
  ADD KEY `room_type_id` (`room_type_id`);

--
-- Indexes for table `room_type`
--
ALTER TABLE `room_type`
  ADD PRIMARY KEY (`room_type_id`);

--
-- Indexes for table `shift`
--
ALTER TABLE `shift`
  ADD PRIMARY KEY (`shift_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`emp_id`),
  ADD KEY `id_card_type` (`id_card_type`),
  ADD KEY `shift_id` (`shift_id`),
  ADD KEY `staff_type_id` (`staff_type_id`);

--
-- Indexes for table `staff_type`
--
ALTER TABLE `staff_type`
  ADD PRIMARY KEY (`staff_type_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `about_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `cont_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `emp_history`
--
ALTER TABLE `emp_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `id_card_type`
--
ALTER TABLE `id_card_type`
  MODIFY `id_card_type_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `room_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `room_type`
--
ALTER TABLE `room_type`
  MODIFY `room_type_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `shift`
--
ALTER TABLE `shift`
  MODIFY `shift_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `staff_type`
--
ALTER TABLE `staff_type`
  MODIFY `staff_type_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `room` (`room_id`);

--
-- قيود الجداول `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `customer_ibfk_1` FOREIGN KEY (`id_card_type_id`) REFERENCES `id_card_type` (`id_card_type_id`);

--
-- قيود الجداول `emp_history`
--
ALTER TABLE `emp_history`
  ADD CONSTRAINT `emp_history_ibfk_1` FOREIGN KEY (`emp_id`) REFERENCES `staff` (`emp_id`),
  ADD CONSTRAINT `emp_history_ibfk_2` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`shift_id`);

--
-- قيود الجداول `room`
--
ALTER TABLE `room`
  ADD CONSTRAINT `room_ibfk_1` FOREIGN KEY (`room_type_id`) REFERENCES `room_type` (`room_type_id`);

--
-- قيود الجداول `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`id_card_type`) REFERENCES `id_card_type` (`id_card_type_id`),
  ADD CONSTRAINT `staff_ibfk_2` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`shift_id`),
  ADD CONSTRAINT `staff_ibfk_3` FOREIGN KEY (`staff_type_id`) REFERENCES `staff_type` (`staff_type_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
