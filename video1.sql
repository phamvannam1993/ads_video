-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2024 at 08:10 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `video`
--

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `right_answer` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_id` int(11) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_id` int(11) DEFAULT 0,
  `question_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `orderby` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`id`, `name`, `right_answer`, `video_id`, `status`, `type`, `course_id`, `question_id`, `user_id`, `orderby`, `updated_at`, `created_at`) VALUES
(1, 'Tp.Hồ Chí Minh', 'false', 17, 'on', 'choice', 4, 1, 4, 0, '2023-12-24 11:18:35', '2023-12-24 11:18:35'),
(2, 'Hà Nội', 'true', 17, 'on', 'choice', 4, 1, 4, 0, '2023-12-24 11:18:35', '2023-12-24 11:18:35'),
(3, 'Đà Nẵng', 'false', 17, 'on', 'choice', 4, 1, 4, 0, '2023-12-24 11:18:35', '2023-12-24 11:18:35'),
(4, 'Quảng Ninh', 'false', 17, 'on', 'choice', 4, 1, 4, 0, '2023-12-24 11:18:35', '2023-12-24 11:18:35'),
(9, 'Châu Âu', 'false', 18, 'on', 'choice', 4, 4, 4, 0, '2023-12-24 11:33:56', '2023-12-24 11:33:56'),
(10, 'Châu Á', 'true', 18, 'on', 'choice', 4, 4, 4, 0, '2023-12-24 11:33:56', '2023-12-24 11:33:56'),
(11, 'Châu Mỹ', 'false', 18, 'on', 'choice', 4, 4, 4, 0, '2023-12-24 11:33:56', '2023-12-24 11:33:56'),
(12, 'Châu Úc', 'false', 18, 'on', 'choice', 4, 4, 4, 0, '2023-12-24 11:33:56', '2023-12-24 11:33:56'),
(26, '63', 'true', 17, 'on', 'essay', 4, 2, 4, 0, '2024-01-05 08:42:39', '2024-01-05 08:42:39'),
(27, 'Hạnh phúc', 'true', 17, 'on', 'button', 4, 3, 1, 0, '2024-01-05 09:52:30', '2024-01-05 09:52:30'),
(28, 'Quan điểm sai', 'true', 17, 'on', 'button', 4, 10, 1, 0, '2024-01-05 10:07:43', '2024-01-05 10:07:43'),
(29, 'Vợ phải chu toàn cơm nước', 'true', 17, 'on', 'button', 4, 11, 4, 0, '2024-01-06 02:55:15', '2024-01-06 02:55:15');

-- --------------------------------------------------------

--
-- Table structure for table `app`
--

CREATE TABLE `app` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app`
--

INSERT INTO `app` (`id`, `name`, `status`, `type`, `created_at`, `updated_at`) VALUES
(1, 'CST', 'on', NULL, '2024-03-15 07:02:04', NULL),
(2, 'CTM', 'on', NULL, '2024-03-15 07:02:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT 0,
  `learning_roadmap_id` int(11) DEFAULT 0,
  `lesson_id` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_ca` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `course_id`, `learning_roadmap_id`, `lesson_id`, `user_id`, `time`, `time_ca`, `status`, `created_at`, `updated_at`) VALUES
(4, 4, 7, 8, 5, NULL, NULL, 'on', '2024-01-04 07:04:02', '2024-01-04 07:04:02');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_answer`
--

CREATE TABLE `attendance_answer` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT 0,
  `course_id` int(11) DEFAULT 0,
  `learning_roadmap_id` int(11) DEFAULT 0,
  `attendance_question_id` int(11) DEFAULT 0,
  `answer_of_user` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lesson_id` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_answer`
--

INSERT INTO `attendance_answer` (`id`, `user_id`, `course_id`, `learning_roadmap_id`, `attendance_question_id`, `answer_of_user`, `lesson_id`, `created_at`, `updated_at`, `status`, `type`) VALUES
(5, 0, 4, 7, 1, 'Đôi lúc - Chú Tâm và Quan Sát Mình - Đôi lúc mất tập trung', 8, '2024-01-04 07:04:02', '2024-01-04 07:04:02', NULL, NULL),
(6, 0, 4, 7, 5, 'ewq', 8, '2024-01-04 07:04:02', '2024-01-04 07:04:02', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `attendance_question`
--

CREATE TABLE `attendance_question` (
  `id` int(11) NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_question`
--

INSERT INTO `attendance_question` (`id`, `name`, `status`, `type`, `created_at`, `updated_at`, `answer`, `parent_id`) VALUES
(1, 'Hôm nay bạn học thế nào ?', NULL, 'choice', '2024-01-04 06:17:27', NULL, NULL, 0),
(2, 'Trọn vẹn - Chú Tâm và Quan Sát Được Thân Tâm Của Minh', NULL, 'answer', '2024-01-04 06:17:27', NULL, NULL, 1),
(3, 'Đôi lúc - Chú Tâm và Quan Sát Mình - Đôi lúc mất tập trung', NULL, 'answer', '2024-01-04 06:17:27', NULL, NULL, 1),
(4, 'Hầu hết là mất tập trung - Ít quan sát được mình. Hôm sau sẽ cố gắng tiến bộ hơn', NULL, 'answer', '2024-01-04 06:17:27', NULL, NULL, 1),
(5, 'Bạn có Hỏi - Trăn Trở - Feeedback gì gửi cho BTC và giảng viên không?', NULL, 'essay', '2024-01-04 06:17:27', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bo_sach` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quyen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lop` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id`, `title`, `user_id`, `name`, `bo_sach`, `status`, `quyen`, `lop`, `img`, `created_at`, `updated_at`) VALUES
(1, 'Giáo dục địa phương', 1, 'giaoducdiaphuong', 'canhdieu', 'on', 'quyen1', 'lop2', NULL, '2024-04-21 01:22:58', '2024-04-21 01:22:58'),
(2, 'Kho sách Ninh Bình', 1, 'khosachnb', 'canhdieu', 'on', 'quyen1', 'lop2', 'Gói 1-1.jpg', '2024-04-21 01:23:35', '2024-04-21 06:45:32');

-- --------------------------------------------------------

--
-- Table structure for table `cat`
--

CREATE TABLE `cat` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `title_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `key_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cat`
--

INSERT INTO `cat` (`id`, `name`, `url`, `des`, `parent_id`, `title_seo`, `des_seo`, `key_seo`, `status`, `type`, `created_at`, `updated_at`) VALUES
(2, 'Trái tim thông tuệ', 'trai-tim-thong-tue', NULL, 7, NULL, NULL, NULL, 'on', 'video', '2023-12-14 09:18:25', '2023-12-30 06:20:52'),
(3, 'Tình yêu và hôn nhân', 'tinh-yeu-va-hon-nhan', NULL, 7, NULL, NULL, NULL, 'on', 'video', '2023-12-14 09:18:38', '2023-12-30 06:21:11'),
(5, 'Giáo dục dạy con', 'giao-duc-day-con', NULL, 7, NULL, NULL, NULL, 'on', 'video', '2023-12-14 09:18:52', '2023-12-30 06:21:26'),
(6, 'Tin tức', 'tin-tuc', NULL, 0, NULL, NULL, NULL, 'on', 'post', '2023-12-15 23:05:07', '2023-12-15 23:05:07'),
(7, 'Video', 'video', NULL, 0, NULL, NULL, NULL, 'on', 'post', '2023-12-15 23:05:11', '2023-12-15 23:05:11'),
(11, 'Phát triển bản thân', 'phat-trien-ban-than', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:21:35', '2023-12-30 06:21:54'),
(12, 'Đạo đức - đạo lý', 'dao-duc-dao-ly', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:21:49', '2023-12-30 06:21:49'),
(13, 'Quản trị - lãnh đạo', 'quan-tri-lanh-dao', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:22:14', '2023-12-30 06:22:14'),
(14, 'Sức khỏe tự nhiên', 'suc-khoe-tu-nhien', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:31:01', '2023-12-30 06:31:01'),
(15, 'Tâm lí và huyền môn học', 'tam-li-va-huyen-mon-hoc', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:31:18', '2023-12-30 06:31:18'),
(16, 'Kỹ năng + 3 Gốc (3G)', 'ky-nang-3-goc-3g', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:31:36', '2023-12-30 06:31:49'),
(17, 'Phát triển nhân lực', 'phat-trien-nhan-luc', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:32:03', '2023-12-30 06:32:03'),
(18, 'Kinh doanh - marketing tử tế', 'kinh-doanh-marketing-tu-te', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:32:22', '2023-12-30 06:32:22'),
(19, 'Xã hội học', 'xa-hoi-hoc', NULL, 7, NULL, NULL, NULL, 'on', NULL, '2023-12-30 06:32:34', '2023-12-30 06:32:34'),
(20, 'Ứng dụng', 'ung-dung', NULL, 7, NULL, NULL, NULL, 'on', 'video', '2024-03-15 00:12:32', '2024-03-15 00:13:12');

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_id` int(11) DEFAULT 0,
  `teacher_id` int(11) DEFAULT 0,
  `comment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0,
  `review` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `course_id` int(11) DEFAULT 0,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`id`, `content`, `img`, `name`, `tel`, `email`, `video_id`, `teacher_id`, `comment_type`, `parent_id`, `review`, `user_id`, `course_id`, `status`, `updated_at`, `created_at`) VALUES
(1, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 4, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(2, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 18, 4, NULL, 0, '4', 4, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(3, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 19, 4, NULL, 0, '5', 4, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(4, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 20, 4, NULL, 0, '4', 4, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(5, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 21, 4, NULL, 0, '3', 4, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(6, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 22, 4, NULL, 0, '2', 4, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(7, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 23, 4, NULL, 0, '1', 4, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(8, 'Video này hay, các bạn nên chăm chỉ học', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '4', 1, 4, 'on', '2023-12-27 05:35:42', '2023-12-27 05:35:42'),
(9, NULL, NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '4', 5, 4, 'on', '2023-12-29 02:09:44', '2023-12-29 02:09:44'),
(10, NULL, NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '4', 5, 4, 'on', '2023-12-29 02:09:48', '2023-12-29 02:09:48'),
(11, NULL, NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '5', 5, 4, 'on', '2023-12-29 02:09:52', '2023-12-29 02:09:52'),
(12, 'hi', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 5, 4, 'on', '2023-12-29 02:10:35', '2023-12-29 02:10:35'),
(13, 'hi 2', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 5, 4, 'on', '2023-12-29 02:12:01', '2023-12-29 02:12:01'),
(14, '?', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 5, 4, 'on', '2023-12-29 02:26:01', '2023-12-29 02:26:01'),
(15, 'hi', NULL, NULL, NULL, NULL, 17, NULL, NULL, 8, '0', 5, 4, 'on', '2023-12-29 02:33:52', '2023-12-29 02:33:52'),
(16, NULL, NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 5, 4, 'on', '2023-12-29 02:37:50', '2023-12-29 02:37:50'),
(17, 'Video hay', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 5, 4, 'on', '2023-12-29 04:12:34', '2023-12-29 04:12:34'),
(18, 'HBBCV', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 5, 4, 'on', '2023-12-30 05:12:29', '2023-12-30 05:12:29'),
(19, 'VKHBJSVN', NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '3', 5, 4, 'on', '2023-12-30 05:12:50', '2023-12-30 05:12:50'),
(20, NULL, NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '5', 5, 4, 'on', '2024-01-05 08:44:45', '2024-01-05 08:44:45'),
(21, NULL, NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '5', 5, 4, 'on', '2024-01-05 11:05:55', '2024-01-05 11:05:55');

-- --------------------------------------------------------

--
-- Table structure for table `config`
--

CREATE TABLE `config` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `value` longtext DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `des` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `config`
--

INSERT INTO `config` (`id`, `name`, `value`, `type`, `des`, `created_at`, `updated_at`) VALUES
(1, 'banner', '1', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(2, 'partner', '4', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(3, 'img_footer', 'logo-footer (1).png', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(4, 'menu_footer_1', '3', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(5, 'menu_footer_2', '4', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(6, 'menu_footer_3', '5', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(7, 'menu_footer_4', '6', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(8, 'menu_footer_5', '7', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(9, 'address', 'Tại HCM: Số 24 đường 32, An Khánh, Tp Thủ Đức, thành phố Hồ Chí Minh (Khu River Mark)\r\nTại Hà Nội: Lô B1.1, NT01 Khu đô thị Thanh Hà, Cự Khê, Thanh Oai, Hà Nội', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(10, 'phone', '0906.777.111 phím 1', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(11, 'email', 'support@gnh.edu.vn', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(12, 'company', 'CÔNG TY CỔ PHẦN TƯ VẤN GIÁO DỤC BÁCH KHOA', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(13, 'mst', 'MST: 0313624888 do sở KH&DT TPHCM cấp ngày 12/09/2019', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(15, 'slogan', 'Nơi lan tỏa những khóa học & ấn phẩm giúp bạn <span class=\"title-main\">Sống Sâu Sắc & Có Ý Nghĩa</span> Đào tạo nguồn nhân lực theo 4 vòng tròn đào tạo...', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `cat_id` int(11) NOT NULL,
  `learning_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gift` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `learning_local` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `count_buy` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `price_old` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_zoom` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`id`, `name`, `img`, `user_id`, `cat_id`, `learning_method`, `gift`, `date`, `learning_local`, `hot`, `count_buy`, `price`, `price_old`, `des`, `link_zoom`, `type`, `status`, `updated_at`, `created_at`) VALUES
(4, 'Quản trị cảm xúc - làm chủ thân tâm', 'traitimthongtue.png', 4, 2, 'offline', 'Tặng bộ video Kit chuyên sâu', '20/01/2024', 'Hà Nội - Hồ Chí Minh', 'true', '0', '90000', '555550', 'Khóa học giúp học viên làm quen việc giao tiếp với tiềm thức con người giúp đạt đến thành công nhanh hơn.\r\nNgoài ra, khóa học còn hướng dẫn thiết lập mục tiêu cụ thể chi tiết và cách thức vận hành của tiềm thức vào việc đặt mục tiêu, quy trình buổi sáng để có nguồn năng lượng dồi dào để làm việc suốt 1 ngày.\r\nLộ trình học tập:\r\n13 bài học giúp người học phát triển được bản thân, đặt ra mục tiêu và hoàn thành nó', 'https://zoom.us/vi', NULL, 'on', '2024-01-05 14:08:56', '2023-12-24 10:48:36'),
(11, 'Phát triển bản thân - xây dựng hạnh phúc bền vững', 'image (1).webp', 4, 3, 'zoom', 'Tặng bộ video Kit chuyên sâu', '22/01/2024', NULL, 'true', '0', '300000', '400000', 'Chúng ta rất hay được nghe về cụm từ \"Phát triển bản thân\", nhưng dường như vẫn rất mơ hồ. Phát triển bản thân là phát triển cái gì? Không phải hàng ngày chúng ta vẫn phát triển đó ư? Như nào là phát triển đúng hướng?\r\n\r\n\r\nRất khó để định nghĩa rõ ràng. Khoá học \"Phát triển bản thân - Quản trị cuộc đời\" ra đời nhằm trả lời những câu hỏi như vậy. Một người phát triển toàn diện thì sẽ cần lập cho mình một kế hoạch, kế hoạch càng dài hạn càng tốt. Kế hoạch sẽ giúp chúng ta chủ động được trong cuộc sống của mình, kiểm soát được các nguồn lực xung quanh mình, biết phải tập trung vào cái gì, vào thời điểm nào, từ đó mỗi người sẽ tối ưu được cuộc sống của bản thân.', NULL, NULL, 'on', '2023-12-30 06:28:53', '2023-12-27 08:59:59'),
(12, 'Quản trị bản thân và phát triển năng lực', 'image (2).webp', 4, 5, 'zoom', 'Tặng bộ video Kit chuyên sâu', '10/01/2024', NULL, 'true', '0', '350000', '390000', 'Giải đáp các khó khăn của phụ huynh trong quá trình can thiệp và định hướng phát triển cho con.', NULL, NULL, 'on', '2023-12-30 06:29:34', '2023-12-27 09:00:30'),
(13, 'Định vị bản thân - phát triển tài năng', 'image (3).webp', 4, 11, 'offline', 'Tặng bộ video Kit chuyên sâu', '26/01/2024', 'Hà Nội - Hồ Chí Minh', 'true', '0', '350000', '450000', 'Khóa học giúp học viên hiểu được các đặc điểm tâm lý, thế mạnh của bản thân trong mối liên hệ với các nghề nghiệp phù hợp. Trên cơ sở đó, người học có thể chủ động lập kế hoạch phát triển nghề nghiệp tương ứng với từng giai đoạn lứa tuổi của cuộc đời mình', NULL, NULL, 'on', '2023-12-30 06:29:48', '2023-12-27 09:01:18'),
(14, 'Phát huy thế mạnh bản thân', 'image (4).webp', 4, 12, 'zoom', 'Tặng bộ video Kit chuyên sâu', '15/01/2024', NULL, 'true', '0', '450000', '490000', 'Những năm trở lại đây, cùng với sự tăng trưởng nhanh của ngành kinh tế và các doanh nghiệp Việt Nam, cụm từ \"lãnh đạo\" được nhắc đến khá nhiều. Cũng có rất nhiều doanh nghiệp tổ chức các lớp đào tạo nâng cao năng lực lãnh đạo cho đội ngũ quản lý của mình. Đó là một tín hiệu rất tích cực cho nền kinh tế', NULL, NULL, 'on', '2023-12-30 06:30:00', '2023-12-27 09:01:51'),
(15, 'Quản trị cuộc đời', 'image (5).webp', 4, 13, 'offline', 'Tặng bộ video Kit chuyên sâu', '20/01/2024', 'Hà Nội', 'true', '0', '350000', '380000', '- Trong khóa học \"Thanh Nhạc - Những kỹ thuật bài bản giúp giọng hát tốt hơn\", các bạn sẽ được hướng dẫn các kỹ thuật cơ bản trong thanh nhạc, tập luyện với giảng viên cùng các bài luyện thanh, được chia sẻ các \"Bí Quyết\" giúp bạn nhanh chóng trở thành một \"Nghệ Sĩ Tiềm Năng\" trong mắt mọi người.\r\n\r\n- Khoá học chỉ ra nhược điểm, nguyên nhân và các phương pháp tập luyện để cải thiện giọng hát như: Cách lấy hơi sâu để nhiều hơi, biết nén hơi cho hơi mạnh khoẻ, biết giữ hơi để hơi dài cho câu hát không bị hụt. Biết điều tiết hơi thở để âm thanh khi hát được mềm mại, cảm xúc. Cách đặt vị trí hơi thở cho ổn định.\r\n\r\n- Phương pháp luyện tập ngân và rung, luyến láy âm thanh. Cách mở khẩu hình, nhả và đóng chữ cho tròn, ấm và đẹp. Cách đặt vị trí âm thanh cho sáng, vang và không gây gồng cứng, đau khàn cổ họng. Cách hát giọng chuyển, giọng pha khi hát nốt nhạc cao và cực cao.....', NULL, NULL, 'on', '2023-12-30 06:30:11', '2023-12-27 09:02:10'),
(16, 'Tâm - Thân - Tri', 'photo-1-1508032409171.webp', 4, 14, 'zoom', 'Tặng bộ video Kit chuyên sâu', '20/01/2024', NULL, NULL, '0', NULL, NULL, '11 cách nâng niu sức khỏe tinh thần nếu bạn không muốn mất ngủ, stress thường xuyên', NULL, NULL, 'on', '2023-12-30 06:39:53', '2023-12-30 06:39:04'),
(17, 'Tâm trí là gì - khóa học tâm linh', 'download.jpeg', 4, 15, 'zoom', 'Tặng bộ video Kit chuyên sâu', '23/01/2024', NULL, NULL, '0', NULL, NULL, 'Bạn có bao giờ để ý đến suy nghĩ của mình chưa? Những suy nghĩ không bao giờ dừng lại, những lời huyên náo trong đầu bạn từ lúc thức giấc cho đến khi bạn đi ngủ, ngay cả trong lúc mơ của bạn.', NULL, NULL, 'on', '2023-12-30 06:42:19', '2023-12-30 06:41:36'),
(18, '3 Gốc là gì?', '3-goc-re-gioi-dinh-tue-500x330.jpeg', 4, 16, 'offline', 'Tặng bộ video Kit chuyên sâu', '10/01/2024', 'Hồ Chí Minh', NULL, '0', NULL, NULL, '3 Gốc là chìa khoá giải quyết mọi vấn đề trong đời sống', NULL, NULL, 'on', '2023-12-30 06:43:28', '2023-12-30 06:43:28'),
(19, 'Chiến lược phát triển nguồn nhân lực bền vững cho doanh nghiệp', 'phat-trien-nguon-nhan-luc-la-gi-1.jpeg', 4, 17, 'zoom', 'Tặng bộ video Kit chuyên sâu', '27/01/2024', NULL, NULL, '0', NULL, NULL, 'Tài sản lớn nhất của một doanh nghiệp không phải là tiền cũng không phải bất động sản mà chính là con người.', NULL, NULL, 'on', '2023-12-30 06:52:29', '2023-12-30 06:44:38'),
(20, 'Các mô hình marketing', 'download (1).jpeg', 4, 18, 'zoom', 'Tặng bộ video Kit chuyên sâu', '10/01/2024', NULL, NULL, '0', NULL, NULL, 'Trong thời đại kinh doanh cạnh tranh khốc liệt. Mỗi ngành hàng đều có cả chục cả trăm nhà cung cấp. Chính vì thế doanh nghiệp cần có đội ngũ Marketing nhằm đưa hình ảnh sản phẩm, dịch vụ xuất hiện thường xuyên tới khách hàng.', NULL, NULL, 'on', '2023-12-30 06:47:23', '2023-12-30 06:47:23'),
(21, 'Chuyên sâu về xã hội học', 'chuc-nang-ve-mat-nhan-thuc_2805173257.webp', 4, 19, 'offline', 'Tặng bộ video Kit chuyên sâu', '20/01/2024', 'Hà Nội - Hồ Chí Minh', NULL, '0', '450000', '500000', 'Xã hội học là một ngành học giúp cho sinh viên trang bị những kiến thức chuyên sâu về các vấn đề xảy ra trong xã hội và thực hiện các phân tích nghiên cứu về các vấn đề đó', NULL, NULL, 'on', '2023-12-30 06:48:48', '2023-12-30 06:48:31'),
(22, 'lịch sử gia viễn', '', 1, 20, 'offline', NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL, NULL, NULL, 'on', '2024-03-15 00:13:21', '2024-03-15 00:12:56'),
(23, 'Sách 3 gốc', '', 1, 20, 'offline', NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL, NULL, NULL, 'on', '2024-03-15 00:20:31', '2024-03-15 00:20:31');

-- --------------------------------------------------------

--
-- Table structure for table `dislike`
--

CREATE TABLE `dislike` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `video_id` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercise`
--

CREATE TABLE `exercise` (
  `id` int(11) NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deadline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `img` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise`
--

INSERT INTO `exercise` (`id`, `name`, `status`, `deadline`, `des`, `type`, `course_id`, `user_id`, `img`, `created_at`, `updated_at`) VALUES
(3, 'Bài tập về nhà ngày 23/12/2023', 'on', '23/12/2023', NULL, 'exercise', 4, 4, 'logo-bke-xanh-dam.png', '2023-12-26 06:41:46', '2024-01-05 06:49:47'),
(4, 'Bài tập về nhà ngày 24/12/2023', 'on', '24/12/2023', NULL, 'exercise', 4, 4, 'logo-bke-xanh-dam-5.png', '2023-12-26 09:17:44', '2024-01-05 07:01:00'),
(5, 'Thử thách tuần 1', 'on', '07/01/2024', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-1.png', '2023-12-26 09:19:02', '2024-01-05 06:39:10'),
(6, 'Hỗ trợ khóa học', 'on', NULL, NULL, 'support', 4, 4, '', '2023-12-26 09:19:08', '2023-12-27 08:29:12'),
(7, 'Bài tập về nhà ngày 25/12/2023', 'on', '25/12/2023', NULL, 'exercise', 4, 4, '', '2023-12-27 08:29:28', '2024-01-05 06:49:53'),
(8, 'Bài tập về nhà ngày 26/12/2023', 'on', '26/12/2023', NULL, 'exercise', 4, 4, '', '2023-12-27 08:30:08', '2024-01-05 06:50:01'),
(11, 'Thử thách  tuần 2', 'on', '14/01/2024', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-2.png', '2023-12-27 09:23:30', '2024-01-05 06:39:24'),
(12, 'Thử thách tuần 3', 'on', '21/01/2024', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-3.png', '2023-12-27 09:24:19', '2024-01-05 06:39:29'),
(13, 'Thử thách tuần 4', 'on', '28/01/2024', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-4.png', '2023-12-27 09:25:29', '2024-01-05 06:39:33'),
(16, 'Hỗ trợ tư vấn', 'on', NULL, NULL, 'support', 4, 4, '', '2023-12-27 20:09:24', '2023-12-27 20:09:24'),
(17, 'Hỗ trợ thông tin', 'on', NULL, NULL, 'support', 4, 4, '', '2023-12-27 20:09:31', '2023-12-27 20:09:31'),
(18, 'Hỗ trợ kỹ thuật', 'on', NULL, NULL, 'support', 4, 4, '', '2023-12-27 20:09:47', '2023-12-27 20:09:47');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_answer`
--

CREATE TABLE `exercise_answer` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `page_id` int(11) DEFAULT 0,
  `question_id` int(11) DEFAULT 0,
  `orderby` int(11) DEFAULT 0,
  `name` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `right_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exercise_id` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_answer`
--

INSERT INTO `exercise_answer` (`id`, `course_id`, `user_id`, `page_id`, `question_id`, `orderby`, `name`, `right_answer`, `exercise_id`, `type`, `status`, `created_at`, `updated_at`) VALUES
(37, 4, 4, 5, 17, 0, 'Yes. ĐÃ ĐỌC', 'false', 0, 'choice', 'on', '2024-01-04 16:35:27', '2024-01-04 16:35:27'),
(38, 4, 4, 5, 17, 0, 'No. Không muốn đọc', 'false', 0, 'choice', 'on', '2024-01-04 16:35:27', '2024-01-04 16:35:27'),
(39, 4, 4, 9, 21, 0, 'Yes. ĐÃ ĐỌC', 'false', 0, 'choice', 'on', '2024-01-04 18:02:48', '2024-01-04 18:02:48'),
(40, 4, 4, 9, 21, 0, 'No. Không muốn đọc', 'false', 0, 'choice', 'on', '2024-01-04 18:02:48', '2024-01-04 18:02:48'),
(41, 4, 4, 11, 25, 0, 'Yes. ĐÃ ĐỌC', 'false', 0, 'choice', 'on', '2024-01-04 18:19:36', '2024-01-04 18:19:36'),
(42, 4, 4, 11, 25, 0, 'No. Không muốn đọc', 'false', 0, 'choice', 'on', '2024-01-04 18:19:36', '2024-01-04 18:19:36'),
(43, 4, 4, 13, 29, 0, 'Yes. ĐÃ ĐỌC', 'false', 0, 'choice', 'on', '2024-01-04 18:25:10', '2024-01-04 18:25:10'),
(44, 4, 4, 13, 29, 0, 'No. Không muốn đọc', 'false', 0, 'choice', 'on', '2024-01-04 18:25:10', '2024-01-04 18:25:10'),
(45, 4, 4, 1, 33, 0, 'Yes. ĐÃ ĐỌC', 'false', 0, 'choice', 'on', '2024-01-05 02:04:14', '2024-01-05 02:04:14'),
(46, 4, 4, 1, 33, 0, 'No. Không muốn đọc', 'false', 0, 'choice', 'on', '2024-01-05 02:04:14', '2024-01-05 02:04:14'),
(47, 4, 4, 2, 34, 0, 'A. Dành 1 thời thiền + tác ý', 'false', 0, 'choice', 'on', '2024-01-05 03:00:22', '2024-01-05 03:00:22'),
(48, 4, 4, 2, 34, 0, 'B. Dành 1 thời thiền (quên tác ý)', 'false', 0, 'choice', 'on', '2024-01-05 03:00:22', '2024-01-05 03:00:22'),
(49, 4, 4, 2, 34, 0, 'C. Hôm nay tôi chưa thiền', 'false', 0, 'choice', 'on', '2024-01-05 03:00:22', '2024-01-05 03:00:22'),
(50, 4, 4, 2, 35, 0, 'A. Có thực hành rất đều', 'false', 0, 'choice', 'on', '2024-01-05 03:00:45', '2024-01-05 03:00:45'),
(51, 4, 4, 2, 35, 0, 'B. Lúc nhớ lúc quên', 'false', 0, 'choice', 'on', '2024-01-05 03:00:45', '2024-01-05 03:00:45'),
(52, 4, 4, 2, 35, 0, 'C. Không thực hành', 'false', 0, 'choice', 'on', '2024-01-05 03:00:45', '2024-01-05 03:00:45'),
(53, 4, 4, 4, 39, 0, 'RỒI. Tôi đã xác nhận.', 'false', 0, 'choice', 'on', '2024-01-05 03:03:03', '2024-01-05 03:03:03'),
(54, 4, 4, 4, 39, 0, 'CHƯA. Tôi sẽ gọi điện nhắc ngay.', 'false', 0, 'choice', 'on', '2024-01-05 03:03:03', '2024-01-05 03:03:03'),
(55, 4, 4, 15, 40, 0, 'Yes. ĐÃ ĐỌC', 'false', 0, 'choice', 'on', '2024-01-05 07:02:29', '2024-01-05 07:02:29'),
(56, 4, 4, 15, 40, 0, 'No. Không muốn đọc', 'false', 0, 'choice', 'on', '2024-01-05 07:02:29', '2024-01-05 07:02:29'),
(57, 4, 4, 16, 41, 0, 'A. Dành 1 thời thiền + tác ý', 'false', 0, 'choice', 'on', '2024-01-05 07:03:39', '2024-01-05 07:03:39'),
(58, 4, 4, 16, 41, 0, 'B. Dành 1 thời thiền (quên tác ý)', 'false', 0, 'choice', 'on', '2024-01-05 07:03:39', '2024-01-05 07:03:39'),
(59, 4, 4, 16, 41, 0, 'C. Hôm nay tôi chưa thiền', 'false', 0, 'choice', 'on', '2024-01-05 07:03:39', '2024-01-05 07:03:39'),
(60, 4, 4, 16, 42, 0, 'A. Có thực hành rất đều', 'false', 0, 'choice', 'on', '2024-01-05 07:04:02', '2024-01-05 07:04:02'),
(61, 4, 4, 16, 42, 0, 'B. Lúc nhớ lúc quên', 'false', 0, 'choice', 'on', '2024-01-05 07:04:02', '2024-01-05 07:04:02'),
(62, 4, 4, 16, 42, 0, 'C. Không thực hành', 'false', 0, 'choice', 'on', '2024-01-05 07:04:02', '2024-01-05 07:04:02'),
(63, 4, 4, 17, 47, 0, 'RỒI. Tôi đã xác nhận.', 'false', 0, 'choice', 'on', '2024-01-05 07:12:30', '2024-01-05 07:12:30'),
(64, 4, 4, 17, 47, 0, 'CHƯA. Tôi sẽ gọi điện nhắc ngay.', 'false', 0, 'choice', 'on', '2024-01-05 07:12:30', '2024-01-05 07:12:30');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_page`
--

CREATE TABLE `exercise_page` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT 0,
  `img` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exercise_id` int(11) DEFAULT 0,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_page`
--

INSERT INTO `exercise_page` (`id`, `course_id`, `img`, `exercise_id`, `name`, `des`, `user_id`, `status`, `type`, `orderby`, `updated_at`, `created_at`) VALUES
(1, 4, 'lhtt.png', 3, 'Phần 1: Mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-05 02:03:44', '2023-12-26 08:07:45'),
(2, 4, '1.png', 3, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-05 02:59:50', '2023-12-26 08:08:30'),
(4, 4, NULL, 3, 'Phần 3: Góp ý', NULL, 4, 'on', NULL, 3, '2024-01-05 03:01:53', '2023-12-27 08:51:56'),
(5, 4, 'lhh.jpg', 5, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 16:57:37', '2023-12-27 09:35:34'),
(6, 4, NULL, 6, 'Trang 1', NULL, 4, 'on', NULL, 1, '2023-12-27 10:27:59', '2023-12-27 10:27:59'),
(8, 4, NULL, 5, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 16:50:48', '2024-01-04 16:50:48'),
(9, 4, 'lhh-1.jpg', 11, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 18:02:22', '2024-01-04 18:02:22'),
(10, 4, 'dff.jpg', 11, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 18:03:46', '2024-01-04 18:03:46'),
(11, 4, 'lhh-2.jpg', 12, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 18:19:19', '2024-01-04 18:19:19'),
(12, 4, 't3.jpg', 12, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 18:22:53', '2024-01-04 18:22:53'),
(13, 4, 'lhh-3.jpg', 13, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 18:24:49', '2024-01-04 18:24:49'),
(14, 4, 't4.jpg', 13, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 18:25:21', '2024-01-04 18:25:21'),
(15, 4, 'lhtt-1.png', 4, 'Phần 1: Mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-05 07:01:17', '2024-01-05 07:01:17'),
(16, 4, '2.png', 4, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-05 07:03:13', '2024-01-05 07:03:13'),
(17, 4, NULL, 4, 'Phần 3: Góp ý', NULL, 4, 'on', NULL, 3, '2024-01-05 07:05:02', '2024-01-05 07:05:02');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_question`
--

CREATE TABLE `exercise_question` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT 0,
  `page_id` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `exercise_id` int(11) NOT NULL DEFAULT 0,
  `orderby` int(11) DEFAULT 0,
  `point_true` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `question_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question_des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_question`
--

INSERT INTO `exercise_question` (`id`, `course_id`, `page_id`, `user_id`, `exercise_id`, `orderby`, `point_true`, `question_type`, `name`, `des`, `question_des`, `status`, `type`, `created_at`, `updated_at`) VALUES
(10, 4, 6, 4, 6, 0, NULL, 'essay', 'Bạn gặp khó khăn gì trong qua trình học', NULL, NULL, 'on', 'Tự luận', '2023-12-27 10:28:24', '2023-12-27 10:28:24'),
(11, 4, 6, 4, 6, 0, NULL, 'essay', 'Đề xuất của bạn khi tham gia khóa học', NULL, NULL, 'on', 'Tự luận', '2023-12-27 10:28:51', '2023-12-27 10:28:51'),
(12, 4, 6, 4, 6, 0, NULL, 'img', 'Hình ảnh lỗi của bạn', NULL, NULL, 'on', 'Hình ảnh', '2023-12-27 11:00:25', '2023-12-27 11:00:25'),
(13, 4, 6, 4, 6, 0, NULL, 'video', 'Video lỗi của bạn', NULL, NULL, 'on', 'Video', '2023-12-27 11:00:34', '2023-12-27 11:00:34'),
(17, 4, 5, 4, 5, 0, '10', 'choice', 'ĐỌC THẦM 4 LỜI HỨA TỪ TÂM', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-04 16:35:11', '2024-01-04 16:35:11'),
(18, 4, 8, 4, 5, 0, '10', 'file', 'Gửi file pdf hoặc word bài cảm nhận của bạn', NULL, NULL, 'on', 'Tài liệu', '2024-01-04 16:37:40', '2024-01-04 16:42:25'),
(19, 4, 8, 4, 5, 0, '10', 'img', 'Gửi ảnh chụp bài cảm nhận trên zalo lớp/facebook cá nhân', NULL, NULL, 'on', 'Hình ảnh', '2024-01-04 16:39:51', '2024-01-04 16:39:51'),
(20, 4, 8, 4, 5, 0, '10', 'essay', 'Nhập link bài facebook nếu có', NULL, NULL, 'on', 'Tự luận', '2024-01-04 16:42:52', '2024-01-04 16:42:52'),
(21, 4, 9, 4, 11, 0, '10', 'choice', 'ĐỌC THẦM 4 LỜI HỨA TỪ TÂM', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-04 18:02:37', '2024-01-04 18:02:37'),
(22, 4, 10, 4, 11, 0, '10', 'file', 'Gửi file pdf hoặc word bài cảm nhận của bạn', NULL, NULL, 'on', 'Tài liệu', '2024-01-04 18:04:04', '2024-01-04 18:04:04'),
(23, 4, 10, 4, 11, 0, '10', 'img', 'Gửi ảnh chụp bài cảm nhận trên zalo lớp/facebook cá nhân', NULL, NULL, 'on', 'Hình ảnh', '2024-01-04 18:04:19', '2024-01-04 18:04:19'),
(24, 4, 10, 4, 11, 0, NULL, 'essay', 'Link bài facebook nếu có', NULL, NULL, 'on', 'Tự luận', '2024-01-04 18:04:40', '2024-01-04 18:04:40'),
(25, 4, 11, 4, 12, 0, '10', 'choice', 'ĐỌC THẦM 4 LỜI HỨA TỪ TÂM', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-04 18:19:27', '2024-01-04 18:19:27'),
(26, 4, 12, 4, 12, 0, '10', 'file', 'Gửi file pdf hoặc word bài cảm nhận của bạn', NULL, NULL, 'on', 'Tài liệu', '2024-01-04 18:23:22', '2024-01-04 18:23:22'),
(27, 4, 12, 4, 12, 0, NULL, 'img', 'Gửi ảnh chụp bài cảm nhận trên zalo lớp/facebook cá nhân', NULL, NULL, 'on', 'Hình ảnh', '2024-01-04 18:23:31', '2024-01-04 18:23:31'),
(28, 4, 12, 4, 12, 0, NULL, 'essay', 'Link bài facebook nếu có', NULL, NULL, 'on', 'Tự luận', '2024-01-04 18:23:38', '2024-01-04 18:23:38'),
(29, 4, 13, 4, 13, 0, '10', 'choice', 'ĐỌC THẦM 4 LỜI HỨA TỪ TÂM', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-04 18:25:02', '2024-01-04 18:25:02'),
(30, 4, 14, 4, 13, 0, '10', 'file', 'Gửi file pdf hoặc word bài cảm nhận của bạn', NULL, NULL, 'on', 'Tài liệu', '2024-01-04 18:25:31', '2024-01-04 18:25:31'),
(31, 4, 14, 4, 13, 0, '10', 'img', 'Gửi ảnh chụp bài cảm nhận trên zalo lớp/facebook cá nhân', NULL, NULL, 'on', 'Hình ảnh', '2024-01-04 18:25:40', '2024-01-04 18:25:40'),
(32, 4, 14, 4, 13, 0, NULL, 'essay', 'Link bài facebook nếu có', NULL, NULL, 'on', 'Tự luận', '2024-01-04 18:25:46', '2024-01-04 18:25:46'),
(33, 4, 1, 4, 3, 0, '10', 'choice', 'ĐỌC THẦM 4 LỜI HỨA TỪ TÂM', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-05 02:04:04', '2024-01-05 02:04:04'),
(34, 4, 2, 4, 3, 0, '10', 'choice', 'Hôm nay bạn đã dành thời gian ngồi thiền chưa?', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-05 03:00:09', '2024-01-05 03:00:09'),
(35, 4, 2, 4, 3, 0, '10', 'choice', 'Bạn có đặt tiếng chuông tỉnh thức -> thực hành niệm mỗi 30-60ph không?', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-05 03:00:34', '2024-01-05 03:00:34'),
(36, 4, 2, 4, 3, 0, '10', 'img', 'ẢNH NHẬT KÝ TÂM HÔM NAY 05/01/2024', NULL, NULL, 'on', 'Hình ảnh', '2024-01-05 03:01:03', '2024-01-05 03:01:03'),
(37, 4, 4, 4, 3, 0, NULL, 'essay', 'BẠN CÓ CÂU HỎI GÌ CHO THẦY - ĐỘI NGŨ GIẢNG VIÊN?', NULL, NULL, 'on', 'Tự luận', '2024-01-05 03:02:04', '2024-01-05 03:02:04'),
(38, 4, 4, 4, 3, 0, '10', 'essay', 'BẠN CÓ GÓP Ý GÌ (Khen - Chê) LỚP HỌC?', NULL, NULL, 'on', 'Tự luận', '2024-01-05 03:02:40', '2024-01-05 03:02:40'),
(39, 4, 4, 4, 3, 0, NULL, 'choice', 'ĐỆ NHỊ THÂN ĐÃ LÀM BÀI TẬP NGÀY CHƯA?', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-05 03:02:48', '2024-01-05 03:02:48'),
(40, 4, 15, 4, 4, 0, '10', 'choice', 'ĐỌC THẦM 4 LỜI HỨA TỪ TÂM', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-05 07:02:17', '2024-01-05 07:02:17'),
(41, 4, 16, 4, 4, 0, '10', 'choice', 'Hôm nay bạn đã dành thời gian ngồi thiền chưa?', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-05 07:03:22', '2024-01-05 07:03:22'),
(42, 4, 16, 4, 4, 0, NULL, 'choice', 'Bạn có đặt tiếng chuông tỉnh thức -> thực hành niệm mỗi 30-60ph không?', NULL, NULL, 'on', 'Trắc nghiệm', '2024-01-05 07:03:51', '2024-01-05 07:03:51'),
(43, 4, 16, 4, 4, 0, '10', 'img', 'ẢNH NHẬT KÝ TÂM HÔM NAY 05/01/2024', NULL, NULL, 'on', 'Hình ảnh', '2024-01-05 07:04:11', '2024-01-05 07:04:11'),
(44, 4, 16, 4, 4, 0, '10', 'essay', 'NHÓM ĐÃ CHỐT LỊCH THẢO LUẬN VỀ THỬ THÁCH TUẦN CHƯA? RIÊNG BẠN CÓ KẾ HOẠCH GÌ? CẦN CHUẨN BỊ GÌ?', NULL, NULL, 'on', 'Tự luận', '2024-01-05 07:04:34', '2024-01-05 07:04:34'),
(45, 4, 17, 4, 4, 0, NULL, 'essay', 'BẠN CÓ CÂU HỎI GÌ CHO THẦY - ĐỘI NGŨ GIẢNG VIÊN?', NULL, 'Về nội dung học - lý thuyết - thắc mắc lúc thực hành - cách vận hành lớp - ... Nếu gấp có thể gọi điện trực tiếp tại sđt: 0976.411.792 (Trainer Minh Nguyên)', 'on', 'Tự luận', '2024-01-05 07:11:40', '2024-01-05 07:11:40'),
(46, 4, 17, 4, 4, 0, NULL, 'essay', 'BẠN CÓ GÓP Ý GÌ (Khen - Chê) LỚP HỌC?', NULL, 'Về nội dung học - lý thuyết - thắc mắc lúc thực hành - cách vận hành lớp - ... Nếu gấp có thể gọi điện trực tiếp tại sđt: 0976.411.792 (Trainer Minh Nguyên)', 'on', 'Tự luận', '2024-01-05 07:11:58', '2024-01-05 07:11:58'),
(47, 4, 17, 4, 4, 0, NULL, 'choice', 'ĐỆ NHỊ THÂN ĐÃ LÀM BÀI TẬP NGÀY CHƯA?', NULL, 'Sẵn sàng nâng đỡ đồng đội đến tận cùng chính là Trí Tuệ Cảm Xúc', 'on', 'Trắc nghiệm', '2024-01-05 07:12:23', '2024-01-05 07:12:23');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_result`
--

CREATE TABLE `exercise_result` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `page_id` int(11) DEFAULT 0,
  `question_id` int(11) DEFAULT 0,
  `file_size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `result` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `right_answer` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `right_answer_id` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exercise_id` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_result`
--

INSERT INTO `exercise_result` (`id`, `course_id`, `user_id`, `page_id`, `question_id`, `file_size`, `result`, `right_answer`, `right_answer_id`, `question_type`, `exercise_id`, `type`, `status`, `created_at`, `updated_at`) VALUES
(16, 4, 4, 1, 1, NULL, '8', 'true', '[8]', 'choice', 3, 'exercise', 'on', '2023-12-26 11:08:57', '2023-12-26 11:44:47'),
(17, 4, 4, 1, 2, NULL, 'yu', 'false', '[16,17]', 'essay', 3, 'exercise', 'on', '2023-12-26 11:27:10', '2023-12-26 11:27:10'),
(18, 4, 4, 2, 6, NULL, '25', 'true', '[25]', 'choice', 3, 'exercise', 'on', '2023-12-27 09:13:12', '2023-12-27 09:13:12'),
(19, 4, 4, 4, 7, NULL, 'Kim', 'false', '[28,29,30,31]', 'essay', 3, 'exercise', 'on', '2023-12-27 09:13:20', '2023-12-27 09:13:20'),
(20, 4, 4, 6, 10, NULL, NULL, 'false', '', 'essay', 6, 'exercise', 'on', '2023-12-27 10:28:58', '2023-12-27 10:29:02'),
(22, 4, 4, 6, 13, '11939078', 'quoc-ca-viet-nam.mp4', '', NULL, 'video', 6, 'exercise', 'on', '2023-12-27 11:00:50', '2023-12-27 11:00:50'),
(28, 4, 4, 6, 12, '160676', 'Trai-tim-thong-tue-1-scaled.jpg', '', NULL, 'img', 6, 'exercise', 'on', '2023-12-27 11:19:45', '2023-12-27 11:20:19'),
(29, 4, 4, 5, 8, '', '', '', NULL, 'img', 5, 'exercise', 'on', '2023-12-28 10:47:30', '2023-12-28 10:47:30'),
(30, 4, 4, 1, 14, NULL, 'đu', 'false', '[32]', 'essay', 3, 'exercise', 'on', '2024-01-03 03:06:53', '2024-01-03 03:06:53'),
(31, 4, 4, 1, 16, NULL, '36', 'false', '', 'choice', 3, 'exercise', 'on', '2024-01-03 03:24:37', '2024-01-03 03:24:40'),
(32, 4, 5, 1, 3, '818545', 'traitimthongtue.png', '', NULL, 'img', 3, 'exercise', 'on', '2024-01-03 18:34:53', '2024-01-03 18:34:53'),
(33, 4, 5, 8, 18, '3441109', 'sldie-bai-hoc-4 (1).pptx', '', NULL, 'file', 5, 'challenge', 'on', '2024-01-04 17:01:08', '2024-01-04 17:01:08'),
(34, 4, 4, 8, 19, '139582', 'lhtt.png', '', NULL, 'img', 5, 'challenge', 'on', '2024-01-04 17:03:18', '2024-01-05 08:49:33'),
(35, 4, 5, 8, 20, NULL, 'https://www.facebook.com/', 'false', '', 'essay', 5, 'exercise', 'on', '2024-01-04 17:03:42', '2024-01-04 17:03:42'),
(36, 4, 5, 5, 17, NULL, '37', 'false', '', 'choice', 5, 'exercise', 'on', '2024-01-04 17:04:00', '2024-01-04 17:04:00'),
(37, 4, 5, 9, 21, NULL, '39', 'false', '', 'choice', 11, 'exercise', 'on', '2024-01-04 18:19:29', '2024-01-04 18:19:29'),
(38, 4, 4, 17, 45, NULL, 'dsa', 'false', '', 'essay', 4, 'exercise', 'on', '2024-01-05 07:14:39', '2024-01-05 07:14:39'),
(39, 4, 5, 1, 33, NULL, '45', 'false', '', 'choice', 3, 'exercise', 'on', '2024-01-05 08:47:05', '2024-01-05 08:47:05'),
(40, 4, 5, 2, 34, NULL, '47', 'false', '', 'choice', 3, 'exercise', 'on', '2024-01-05 08:47:21', '2024-01-05 08:47:21'),
(41, 4, 5, 2, 35, NULL, '50', 'false', '', 'choice', 3, 'exercise', 'on', '2024-01-05 08:47:24', '2024-01-05 08:47:24'),
(42, 4, 5, 2, 36, '', '', '', NULL, 'img', 3, 'exercise', 'on', '2024-01-05 08:47:33', '2024-01-05 08:47:33'),
(43, 4, 5, 4, 39, NULL, '53', 'false', '', 'choice', 3, 'exercise', 'on', '2024-01-05 08:49:48', '2024-01-05 08:49:48'),
(44, 4, 5, 15, 40, NULL, '55', 'false', '', 'choice', 4, 'exercise', 'on', '2024-01-05 08:50:19', '2024-01-05 08:50:19'),
(45, 4, 5, 11, 25, NULL, '41', 'false', '', 'choice', 12, 'exercise', 'on', '2024-01-16 10:19:00', '2024-01-16 10:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `heart_comment`
--

CREATE TABLE `heart_comment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT 0,
  `comment_id` int(11) DEFAULT 0,
  `video_id` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `heart_comment`
--

INSERT INTO `heart_comment` (`id`, `user_id`, `comment_id`, `video_id`, `created_at`, `updated_at`) VALUES
(1, 5, 12, 17, '2023-12-29 04:16:45', '2023-12-29 04:16:45');

-- --------------------------------------------------------

--
-- Table structure for table `learning_roadmap`
--

CREATE TABLE `learning_roadmap` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `des` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_id` int(11) DEFAULT 0,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `learning_roadmap`
--

INSERT INTO `learning_roadmap` (`id`, `name`, `orderby`, `user_id`, `des`, `status`, `course_id`, `type`, `created_at`, `updated_at`) VALUES
(7, 'Tuần 1', 1, 4, NULL, 'on', 4, 'learning_roadmap', '2023-12-27 12:12:12', '2024-01-04 05:54:05'),
(8, 'Tuần 2', 2, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:13:25', '2024-01-04 05:54:05'),
(9, 'Tuần 3', 3, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:16:54', '2024-01-04 05:54:05'),
(10, 'Tuần 4', 4, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:19:18', '2024-01-04 05:54:05'),
(11, 'Tuần 5', 5, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:19:26', '2024-01-04 05:54:05'),
(12, 'Tuần 6', 6, 4, NULL, 'off', 4, 'learning_roadmap', '2024-01-04 11:11:01', '2024-01-04 11:11:01');

-- --------------------------------------------------------

--
-- Table structure for table `learning_roadmap_lesson`
--

CREATE TABLE `learning_roadmap_lesson` (
  `id` int(11) NOT NULL,
  `learning_roadmap_id` int(11) DEFAULT 0,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `name` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `des` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `learning_roadmap_lesson`
--

INSERT INTO `learning_roadmap_lesson` (`id`, `learning_roadmap_id`, `course_id`, `name`, `orderby`, `user_id`, `des`, `date`, `type`, `time`, `status`, `created_at`, `updated_at`) VALUES
(6, 7, 4, 'BÀI 3: CHÁNH KIẾN VỀ HẠNH PHÚC', 3, 4, 'Chánh kiến về hạnh phúc (Cơn sóng cảm xúc). 5 cấp độ rèn tâm (5 level tu tập).', '11-12-2023', 'learning_roadmap', '05:45', 'on', '2023-12-27 12:23:14', '2024-01-04 07:58:44'),
(7, 7, 4, 'BÀI 2: CÂY CẢM XÚC - 3 GỐC, 3 ĐỘC', 2, 4, 'Nhận diện hạt giống tốt - xấu trong mình.', '12-12-2023', 'learning_roadmap', '05:45', 'on', '2023-12-27 12:23:38', '2024-01-04 07:58:41'),
(8, 7, 4, 'BÀI 1: TIẾN TRÌNH XÚC THỌ ÁI', 1, 4, 'Hiểu tiến trình cám xúc - Ngăn ngừa các xúc quá đà.', '11-12-2023', 'learning_roadmap', '05:45', 'on', '2023-12-27 12:23:55', '2024-01-04 07:58:38'),
(9, 8, 4, 'NHẬN DIỆN TÂM SÂN', 4, 4, 'Nhận diện Tâm sân từ thô đến vi tế', '11-12-2023', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:08:07', '2024-01-04 11:08:07'),
(10, 8, 4, 'XỬ LÝ TÂM SÂN (1)', 5, 4, 'Phương pháp đối trị Tâm sân', '11-12-2023', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:08:20', '2024-01-04 11:08:20'),
(11, 8, 4, 'XỬ LÝ TÂM SÂN (2)', 6, 4, 'Thực hành đối trị Tâm sân', '11-12-2023', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:08:30', '2024-01-04 11:08:30'),
(12, 9, 4, 'TÂM THAM', 7, 4, 'Nhận diện Tâm tham từ thô đến vi tế', '2023-12-25', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:08:56', '2024-01-04 11:08:56'),
(13, 9, 4, 'XỬ LÝ TÂM THAM (1)', 8, 4, 'Phương pháp đối trị Tâm tham', '2023-12-27', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:09:10', '2024-01-04 11:09:10'),
(14, 9, 4, 'XỬ LÝ TÂM THAM (2)', 9, 4, 'Thực hành đối trị Tâm tham', '2023-12-29', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:09:28', '2024-01-04 11:09:28'),
(15, 10, 4, 'BẢN NGÃ - CÁI TÔI', 10, 4, 'Nhận diện Bản ngã (cái tôi - của tôi)', '2024-01-01', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:09:51', '2024-01-04 11:09:51'),
(16, 10, 4, 'THUẦN HÓA CÁI TÔI', 11, 4, 'Thực hành thuần hóa cái tôi', '2023-12-29', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:10:03', '2024-01-04 11:10:03'),
(17, 10, 4, 'Q&A VỚI', 12, 4, 'Hỏi đáp liên quan việc thực hành, nội dung trong khóa', '2023-12-29', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:10:13', '2024-01-04 11:10:13'),
(18, 11, 4, 'VÔ THƯỜNG', 13, 4, 'Chánh kiến về vô thường. Ứng dụng vào đời sống', '2023-12-27', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:10:28', '2024-01-04 11:10:28'),
(19, 11, 4, 'CÁI CHẾT', 14, 4, 'Chánh kiến về cái chết - nỗi sợ', '2023-12-29', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:10:42', '2024-01-04 11:10:42'),
(20, 11, 4, 'GÓC NHÌN RÈN TRÍ SÁNG SUỐT', 15, 4, 'Lan tỏa - thuyết phục người trên nền tảng Nhân Quả. Hành trình NSKT', '11-12-2023', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:10:55', '2024-01-04 11:10:55'),
(21, 12, 4, 'ÔN TẬP - ĐIỂM TALKSHOW', 16, 4, 'Ôn tập - Hỏi đáp - Chấm bài talkshow', '2024-01-14', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:11:25', '2024-01-04 11:11:25'),
(22, 12, 4, 'KIỂM TRA CUỐI KHÓA', 17, 4, 'Kiểm tra lý thuyết cuối khóa', '2024-01-16', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:11:43', '2024-01-04 11:11:43'),
(23, 12, 4, 'BẾ GIẢNG', 18, 4, 'Tổng kết khóa học - Trao giấy chứng nhận', '2024', 'learning_roadmap', '05:45', 'off', '2024-01-04 11:12:04', '2024-01-04 11:12:04');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `video_id` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `video_id`, `type`, `status`, `created_at`, `updated_at`) VALUES
(6, 5, 17, NULL, NULL, '2024-01-05 08:44:30', '2024-01-05 08:44:30');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_type_id` int(11) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `name`, `url`, `icon`, `menu_type_id`, `parent_id`, `status`, `orderby`, `created_at`, `updated_at`) VALUES
(1, 'Phát triển bản thân', 'phat-trien-ban-than', NULL, 1, 0, 'on', 1, '2023-12-14 09:19:38', '2023-12-14 09:19:38'),
(2, 'Audio book', 'audio-book', NULL, 1, 0, 'on', 2, '2023-12-14 09:19:57', '2023-12-14 09:19:57'),
(3, 'Kỹ năng cho trẻ em', 'ky-nang-cho-tre-em', NULL, 1, 0, 'on', 3, '2023-12-14 09:20:08', '2023-12-14 09:20:08'),
(4, 'Kỹ năng sống', 'ky-nang-song', NULL, 1, 0, 'on', 4, '2023-12-14 09:20:18', '2023-12-14 09:20:18'),
(5, 'Hướng dẫn sử dụng', 'huong-dan-su-dung', NULL, 1, 0, 'on', 5, '2023-12-14 09:20:33', '2023-12-14 09:20:33'),
(6, 'Sắp khai giảng', '#', NULL, 3, 0, 'on', 1, '2024-01-03 10:07:34', '2024-01-03 10:07:34'),
(7, 'Chánh kiến', NULL, NULL, 3, 0, 'on', 2, '2024-01-03 10:07:40', '2024-01-03 10:07:40'),
(8, 'Dạy con', NULL, NULL, 3, 0, 'on', 3, '2024-01-03 10:07:44', '2024-01-03 10:07:44'),
(9, 'Nhân sự kế thừa', NULL, NULL, 3, 0, 'on', 4, '2024-01-03 10:07:58', '2024-01-03 10:07:58'),
(10, 'XD văn hóa đọc', NULL, NULL, 3, 0, 'on', 5, '2024-01-03 10:08:03', '2024-01-03 10:08:03'),
(11, 'Lãnh đạo - DN', NULL, NULL, 3, 0, 'on', 6, '2024-01-03 10:08:10', '2024-01-03 10:08:10'),
(12, 'Thấu hiểu bản thân', NULL, NULL, 3, 0, 'on', 7, '2024-01-03 10:08:15', '2024-01-03 10:08:15'),
(13, 'Hành trình X', NULL, NULL, 3, 0, 'on', 8, '2024-01-03 10:08:25', '2024-01-03 10:08:25'),
(14, 'Chữa lành', NULL, NULL, 3, 0, 'on', 9, '2024-01-03 10:08:30', '2024-01-03 10:08:30'),
(15, 'Sức khỏe thuận tự nhiên', NULL, NULL, 3, 0, 'on', 10, '2024-01-03 10:08:37', '2024-01-03 10:08:37'),
(16, 'Học bổng', NULL, NULL, 3, 0, 'on', 11, '2024-01-03 10:08:42', '2024-01-03 10:08:42'),
(17, 'Các KH miễn phí', NULL, NULL, 3, 0, 'on', 12, '2024-01-03 10:08:50', '2024-01-03 10:08:50'),
(18, 'Sách gieo hạt', NULL, NULL, 4, 0, 'on', 1, '2024-01-03 10:09:05', '2024-01-03 10:09:05'),
(19, 'Loa pháp thoại', NULL, NULL, 4, 0, 'on', 2, '2024-01-03 10:09:11', '2024-01-03 10:09:11'),
(20, 'Thẻ game', NULL, NULL, 4, 0, 'on', 3, '2024-01-03 10:09:16', '2024-01-03 10:09:16'),
(21, 'Combo sách', NULL, NULL, 4, 0, 'on', 4, '2024-01-03 10:09:20', '2024-01-03 10:09:20'),
(22, 'Các ấn phẩm khác', NULL, NULL, 4, 0, 'on', 5, '2024-01-03 10:09:26', '2024-01-03 10:09:26'),
(23, 'Hệ giá trị', NULL, NULL, 5, 0, 'on', 1, '2024-01-03 10:09:41', '2024-01-03 10:09:41'),
(24, 'Tầm nhìn, sứ mệnh', NULL, NULL, 5, 0, 'on', 2, '2024-01-03 10:09:47', '2024-01-03 10:09:47'),
(25, 'Đội ngũ', NULL, NULL, 5, 0, 'on', 3, '2024-01-03 10:09:52', '2024-01-03 10:09:52'),
(26, 'Tuyển dụng', NULL, NULL, 5, 0, 'on', 4, '2024-01-03 10:09:59', '2024-01-03 10:09:59'),
(27, 'Hỏi & đáp', NULL, NULL, 6, 0, 'on', 1, '2024-01-03 10:10:13', '2024-01-03 10:10:13'),
(28, 'Hướng dẫn thanh toán', NULL, NULL, 6, 0, 'on', 2, '2024-01-03 10:10:18', '2024-01-03 10:10:18'),
(29, 'Chính sách bảo lưu & hoàn trả', NULL, NULL, 6, 0, 'on', 3, '2024-01-03 10:10:23', '2024-01-03 10:10:23'),
(30, 'Chính sách bảo mật', NULL, NULL, 6, 0, 'on', 4, '2024-01-03 10:10:31', '2024-01-03 10:10:31'),
(31, 'Video bài giảng', NULL, NULL, 7, 0, 'on', 1, '2024-01-03 10:10:54', '2024-01-03 10:10:54'),
(32, 'Slide bài giảng', NULL, NULL, 7, 0, 'on', 2, '2024-01-03 10:11:00', '2024-01-03 10:11:00'),
(33, 'Quà tặng', NULL, NULL, 7, 0, 'on', 3, '2024-01-03 10:11:04', '2024-01-03 10:11:04');

-- --------------------------------------------------------

--
-- Table structure for table `menu_type`
--

CREATE TABLE `menu_type` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_type`
--

INSERT INTO `menu_type` (`id`, `name`, `url`, `status`, `type`, `orderby`, `created_at`, `updated_at`) VALUES
(1, 'Menu mặc định', 'Menu_mac_dinh', 'on', NULL, 1, NULL, '2023-01-08 09:56:48'),
(3, 'Menu Khóa học', 'menu_3', 'on', NULL, 2, '2024-01-03 09:56:41', '2024-01-03 09:56:41'),
(4, 'Menu ấn phẩm', 'menu_4', 'on', NULL, 3, '2024-01-03 10:09:00', '2024-01-03 10:09:00'),
(5, 'Menu giới thiệu', 'menu_5', 'on', NULL, 4, '2024-01-03 10:09:35', '2024-01-03 10:09:35'),
(6, 'Menu Hỗ trợ', 'menu_6', 'on', NULL, 5, '2024-01-03 10:10:07', '2024-01-03 10:10:07'),
(7, 'Menu thư viện', 'menu_7', 'on', NULL, 6, '2024-01-03 10:10:45', '2024-01-03 10:10:45');

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE `permission` (
  `id` int(10) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `name`, `title`, `created_at`, `updated_at`) VALUES
(2, 'cat_view', 'Xem danh mục', NULL, '2020-07-13 16:46:39'),
(3, 'cat_edit', 'Sửa danh mục', NULL, NULL),
(4, 'post_view', 'Xem bài viết', NULL, NULL),
(5, 'post_edit', 'Sửa bài viết', NULL, NULL),
(6, 'menu_view', 'Xem menu', NULL, NULL),
(7, 'menu_edit', 'Sửa menu', NULL, NULL),
(10, 'slide_view', 'Xem slide', NULL, NULL),
(11, 'slide_edit', 'Sửa slide', NULL, NULL),
(16, 'config_view', 'Xem cấu hình', NULL, NULL),
(17, 'config_edit', 'Sửa cấu hình', NULL, NULL),
(50, 'post_type_view', 'Xem loại bài viết', '2020-07-28 11:42:04', '2020-07-28 11:42:04'),
(51, 'post_type_edit', 'Sửa loại bài viết', '2020-07-28 11:42:15', '2020-07-28 11:42:15'),
(65, 'tag_view', 'Xem tag', '2022-08-25 02:35:45', '2022-08-25 02:35:45'),
(66, 'tag_edit', 'Sửa tag', '2022-08-25 02:36:05', '2022-08-25 02:36:05'),
(71, 'user_view', 'Xem tài khoản', '2023-01-08 04:02:45', '2023-01-08 04:02:45'),
(72, 'user_edit', 'Sửa tài khoản', '2023-01-08 04:02:57', '2023-01-08 04:02:57'),
(73, 'permission_view', 'Xem quyền', '2023-01-10 08:15:57', '2023-01-10 08:15:57'),
(74, 'permission_edit', 'Sửa quyền', '2023-01-10 08:16:10', '2023-01-10 08:16:10'),
(75, 'group_view', 'Xem nhóm', '2023-01-10 08:16:53', '2023-01-10 08:16:53'),
(76, 'group_edit', 'Sửa nhóm', '2023-01-10 08:17:01', '2023-01-10 08:17:01'),
(77, 'question_view', 'Xem câu hỏi', '2023-12-16 01:27:44', '2023-12-16 01:27:44'),
(78, 'question_edit', 'Sửa câu hỏi', '2023-12-16 01:27:51', '2023-12-16 01:27:51'),
(79, 'course_view', 'Xem khóa học', '2023-12-20 20:11:46', '2023-12-20 20:11:46'),
(80, 'course_edit', 'Sửa khóa học', '2023-12-20 20:11:55', '2023-12-20 20:11:55'),
(81, 'comment_view', 'Xem bình luận', '2023-12-21 20:04:11', '2023-12-21 20:04:11'),
(82, 'comment_edit', 'Sửa bình luận', '2023-12-21 20:04:20', '2023-12-21 20:04:20'),
(83, 'student_view', 'Xem học viên', '2023-12-21 20:56:33', '2023-12-21 20:56:33'),
(84, 'student_edit', 'Sửa học viên', '2023-12-21 20:56:40', '2023-12-21 20:56:40'),
(85, 'teacher_view', 'Xem giảng viên', '2023-12-24 10:07:06', '2023-12-24 10:07:06'),
(86, 'teacher_edit', 'Sửa học viên', '2023-12-24 10:07:13', '2023-12-24 10:07:13'),
(87, 'setting', 'Cài đặt', '2023-12-24 10:08:32', '2023-12-24 10:08:32'),
(88, 'video_live_view', 'Xem video live', '2023-12-25 07:42:04', '2023-12-25 07:42:04'),
(89, 'video_live_edit', 'Sửa video live', '2023-12-25 07:42:12', '2023-12-25 07:42:12'),
(90, 'slide_course_view', 'Xem slide khóa học', '2023-12-25 07:42:34', '2023-12-25 07:42:34'),
(91, 'slide_course_edit', 'Sửa slide khóa học', '2023-12-25 07:42:46', '2023-12-25 07:42:46'),
(92, 'exercise_view', 'Xem bài tập', '2023-12-26 02:34:24', '2023-12-26 02:34:24'),
(93, 'exercise_edit', 'Sửa bài tập', '2023-12-26 02:34:34', '2023-12-26 02:34:34'),
(94, 'editor', 'Editor', '2024-04-15 21:37:20', '2024-04-15 21:37:20');

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_short` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formula_des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formula_display` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vari` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resu` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formula` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formula_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `result_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `index_meta` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `key_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pin` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `view` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `post_type_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_cat`
--

CREATE TABLE `post_cat` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_tag`
--

CREATE TABLE `post_tag` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_type`
--

CREATE TABLE `post_type` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `feild` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `practice`
--

CREATE TABLE `practice` (
  `id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `week_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `lesson_video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lesson_noi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lesson_doc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lesson_doc2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lesson_vr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taptrung` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `practice_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numberPractice` int(11) DEFAULT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `practice`
--

INSERT INTO `practice` (`id`, `book_id`, `week_id`, `user_id`, `lesson_video`, `lesson_noi`, `lesson_doc`, `lesson_doc2`, `lesson_vr`, `taptrung`, `name`, `status`, `practice_id`, `numberPractice`, `img`, `updated_at`, `created_at`) VALUES
(1, 2, 1, 1, 'noi_em_song.mp4', 'noi_em_song-1.mp4', '12.png', '12-1.png', NULL, NULL, 'Luyện tập 1', 'on', 'luyentap1', 1, NULL, '16:14:48', '2024-04-21 01:24:45'),
(2, 2, 3, 1, NULL, NULL, NULL, NULL, NULL, 'true', 'Luyện tập 1', 'on', 'luyentap1', 1, NULL, '16:12:40', '2024-04-21 09:10:28');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `id` int(11) NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_for_app` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_display` int(11) DEFAULT 0,
  `video_id` int(11) DEFAULT NULL,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `point_false` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `point_true` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `question_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_incorrect` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `watch_form_second` int(11) DEFAULT 0,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `orderby` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id`, `name`, `title_for_app`, `time_display`, `video_id`, `course_id`, `point_false`, `point_true`, `question_type`, `answer_des`, `answer_incorrect`, `watch_form_second`, `type`, `user_id`, `status`, `group_id`, `orderby`, `created_at`, `updated_at`) VALUES
(1, 'Thủ đô của Việt Nam tên gì ?', NULL, 60, 17, 4, '5', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 4, 'on', NULL, 0, '2023-12-24 11:17:52', '2024-01-06 02:58:54'),
(2, 'Việt Nam có bao nhiêu tỉnh thành', NULL, 120, 17, 4, '5', '10', 'essay', 'Việt Nam có 63 tỉnh thành', 'watch_continue', 0, 'Tự luận', 4, 'on', NULL, 0, '2023-12-24 11:19:42', '2023-12-28 16:40:21'),
(3, 'Bấm vào nút 3 gốc khi nghe thấy từ \"Hạnh phúc\"', NULL, 5, 17, 4, '5', '10', 'button', 'từ  \"Hạnh phúc\" xuất hiện ở giấy thứ 10', 'watch_continue', 0, 'Nút bấm', 4, 'on', NULL, 0, '2023-12-24 11:22:07', '2024-01-05 09:50:01'),
(4, 'Việt Nam ở châu lục nào ?', NULL, 5, 18, 4, '4', '10', 'choice', 'Việt nam ở châu á', 'watch_continue', 0, 'Trắc nghiệm', 4, 'on', NULL, 0, '2023-12-24 11:33:33', '2023-12-24 11:33:33'),
(5, 'fds', NULL, NULL, NULL, 1, NULL, '2', 'choice', '2332', NULL, NULL, 'Trắc nghiệm', 1, 'on', NULL, 0, '2023-12-26 05:33:52', '2023-12-26 05:33:52'),
(6, 'rewr', NULL, NULL, NULL, 1, NULL, '2', 'choice', 'rewr', NULL, NULL, 'Trắc nghiệm', 1, 'on', NULL, 0, '2023-12-26 05:36:06', '2023-12-26 05:36:06'),
(7, 'fsdf', NULL, NULL, NULL, 1, NULL, NULL, 'choice', NULL, NULL, NULL, 'Trắc nghiệm', 1, 'on', NULL, 0, '2023-12-26 05:36:29', '2023-12-26 05:36:29'),
(9, 'dsad', NULL, NULL, NULL, 1, NULL, NULL, 'choice', NULL, NULL, NULL, 'Trắc nghiệm', 1, 'on', NULL, 0, '2023-12-26 05:40:09', '2023-12-26 05:40:09'),
(10, 'Quan điểm sai', NULL, 15, 17, 4, '5', '10', 'button', 'Đáp án đúng: Từ khóa Quan điểm sai ở 15 giây', 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-01-05 10:07:31', '2024-01-05 10:07:31'),
(11, 'Vợ phải chu toàn cơn nước?', NULL, 37, 17, 4, '5', '10', 'button', 'Vợ phải chu toàn cơm nước', 'watch_continue', 0, 'Nút bấm', 4, 'on', NULL, 0, '2024-01-06 02:54:57', '2024-01-06 02:54:57'),
(14, '232', 'canhdieu.lop2.khosachnb.quyen1.tuan1.luyentap1.cau1', NULL, 24, 22, NULL, NULL, 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-03-15 01:15:53', '2024-03-15 01:15:53'),
(15, '213', NULL, 5, 18, 4, NULL, NULL, 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-03-19 00:27:56', '2024-03-19 00:27:56'),
(16, 'ffsd', NULL, 34, 18, 4, NULL, NULL, 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-03-19 00:28:00', '2024-03-19 00:28:00');

-- --------------------------------------------------------

--
-- Table structure for table `question_editor`
--

CREATE TABLE `question_editor` (
  `id` int(11) NOT NULL,
  `tem_playable_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `questionEditor_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `book_id` int(11) DEFAULT 0,
  `right_answer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '[]',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `week_id` int(11) DEFAULT 0,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `practice_id` int(11) DEFAULT 0,
  `playable` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `template_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `template` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `background` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_1_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_1_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_2_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_2_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_3_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_3_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_4_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_4_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_5_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_5_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_6_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_6_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_7_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_7_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_8_type` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_8_val` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_9_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_9_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_10_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_10_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_1_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_2_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_3_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_4_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_5_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_6_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_7_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_8_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_9_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_10_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_1_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_2_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_3_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_4_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_5_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_6_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_7_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_8_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_9_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_connect_10_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reading_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `audio_val` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numberQuestionEditor` int(11) DEFAULT 0,
  `pcnl` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ndgd` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `yccd` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_editor`
--

INSERT INTO `question_editor` (`id`, `tem_playable_id`, `questionEditor_id`, `book_id`, `right_answer`, `title`, `title_image`, `week_id`, `img`, `practice_id`, `playable`, `template_type`, `template`, `user_id`, `background`, `question_type`, `question_val`, `answer_1_type`, `answer_1_val`, `answer_2_type`, `answer_2_val`, `answer_3_type`, `answer_3_val`, `answer_4_type`, `answer_4_val`, `answer_5_type`, `answer_5_val`, `answer_6_type`, `answer_6_val`, `answer_7_type`, `answer_7_val`, `answer_8_type`, `answer_8_val`, `answer_9_type`, `answer_9_val`, `answer_10_type`, `answer_10_val`, `answer_connect_1_type`, `answer_connect_2_type`, `answer_connect_3_type`, `answer_connect_4_type`, `answer_connect_5_type`, `answer_connect_6_type`, `answer_connect_7_type`, `answer_connect_8_type`, `answer_connect_9_type`, `answer_connect_10_type`, `answer_connect_1_val`, `answer_connect_2_val`, `answer_connect_3_val`, `answer_connect_4_val`, `answer_connect_5_val`, `answer_connect_6_val`, `answer_connect_7_val`, `answer_connect_8_val`, `answer_connect_9_val`, `answer_connect_10_val`, `reading_val`, `video_val`, `audio_val`, `numberQuestionEditor`, `pcnl`, `ndgd`, `yccd`, `status`, `type`, `created_at`, `updated_at`) VALUES
(1, 'cau1', 'luyentap1', 2, '[\"0\"]', 'Chọn đáp án đúng', NULL, 1, NULL, 1, 'TPL5_03', 'select', NULL, 1, 'TPL5_03.jpg', 'text', 'Ai là người đã trao toàn bộ quyền bính cho Đinh Bộ Lĩnh', 'text', 'Cha Đinh Bộ Lĩnh', 'text', 'Trần Lãm', 'text', 'Sứ quân Trần Minh Công', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'on', NULL, '2024-04-21 01:25:29', '2024-04-21 01:43:38'),
(2, 'cau1', NULL, 2, '[\"0\",\"2\",\"3\"]', 'Sắp xếp theo đúng thứ tự', NULL, 1, NULL, 1, 'TPL4_01', 'sort', NULL, 1, 'TPL4_01.jpg', 'text', NULL, 'text', 'vì ông cho rằng Đinh Điền là bạn , là Đại Thần lại cùng họ với vua Đinh', 'text', 'Tuy là người đứng đầu các quan văn võ', 'text', 'vốn tính cẩn thận, khiêm nhường, khi thiết triều Nguyễn Bặc ý tứ ngồi sau Đinh Điền', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'on', NULL, '2024-04-21 01:38:40', '2024-04-21 02:03:00'),
(3, 'cau1', 'luyentap1', NULL, '[\"2\",\"2\",\"0\",\"3\"]', 'Nối tên nhân vật lịch sử và tước vị', NULL, 1, NULL, 1, 'TPL31_04', 'connect', NULL, 1, 'TPL31_04.jpg', 'text', NULL, 'text', 'Lưu Cơ', 'text', 'Nguyễn Bặc', 'text', 'Lê Hoàn', 'text', 'Đinh Điền', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'text', 'text', 'text', 'text', '', '', '', '', '', '', 'Thái sư Đô hộ phủ', 'Định quốc công', 'Thập đạo tướng quân', 'Ngoại giáp', '', '', '', '', '', '', NULL, NULL, NULL, 1, NULL, NULL, NULL, 'on', NULL, '2024-04-21 02:03:53', '2024-04-21 10:30:33'),
(5, 'cau3', NULL, 2, '[\"2\",\"1\",\"0\",\"3\"]', 'Nối câu', NULL, 1, NULL, 1, 'TPL31_04', 'connect', NULL, 1, 'TPL31_04-1.jpg', 'text', NULL, 'text', 'Lưu Cơ', 'text', 'Nguyễn Bặc', 'text', 'Lê Hoàn', 'text', 'Đình Điền', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'text', 'text', 'text', 'text', NULL, NULL, NULL, NULL, NULL, NULL, 'Thái sư Đô hộ phủ', 'Định quốc công', 'Thập đạo tướng quân', 'Ngoại giáp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL, NULL, 'on', NULL, '2024-04-21 11:02:51', '2024-04-21 11:04:55');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `user_type_id` int(11) NOT NULL,
  `permission` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `user_type_id`, `permission`, `created_at`, `updated_at`) VALUES
(1, 1, 'user_view', '2023-01-08 05:32:57', '2023-01-08 05:32:57'),
(4, 1, 'user_edit', '2023-01-08 06:51:10', '2023-01-08 06:51:10'),
(5, 1, 'cat_view', '2023-01-08 08:28:55', '2023-01-08 08:28:55'),
(6, 1, 'slide_view', '2023-01-08 08:28:55', '2023-01-08 08:28:55'),
(7, 1, 'tag_view', '2023-01-08 08:28:56', '2023-01-08 08:28:56'),
(8, 1, 'cat_edit', '2023-01-08 08:28:58', '2023-01-08 08:28:58'),
(9, 1, 'slide_edit', '2023-01-08 08:28:58', '2023-01-08 08:28:58'),
(10, 1, 'tag_edit', '2023-01-08 08:28:59', '2023-01-08 08:28:59'),
(11, 1, 'post_view', '2023-01-08 08:29:00', '2023-01-08 08:29:00'),
(12, 1, 'config_view', '2023-01-08 08:29:00', '2023-01-08 08:29:00'),
(13, 1, 'post_edit', '2023-01-08 08:29:01', '2023-01-08 08:29:01'),
(14, 1, 'config_edit', '2023-01-08 08:29:02', '2023-01-08 08:29:02'),
(15, 1, 'menu_view', '2023-01-08 08:29:03', '2023-01-08 08:29:03'),
(16, 1, 'post_type_view', '2023-01-08 08:29:04', '2023-01-08 08:29:04'),
(17, 1, 'menu_edit', '2023-01-08 08:29:05', '2023-01-08 08:29:05'),
(18, 1, 'post_type_edit', '2023-01-08 08:29:05', '2023-01-08 08:29:05'),
(19, 1, 'permission_view', '2023-01-10 08:16:27', '2023-01-10 08:16:27'),
(20, 1, 'permission_edit', '2023-01-10 08:16:28', '2023-01-10 08:16:28'),
(21, 1, 'group_edit', '2023-01-10 08:17:25', '2023-01-10 08:17:25'),
(22, 1, 'group_view', '2023-01-10 08:17:26', '2023-01-10 08:17:26'),
(23, 1, 'question_view', '2023-12-16 01:27:57', '2023-12-16 01:27:57'),
(24, 1, 'question_edit', '2023-12-16 01:27:58', '2023-12-16 01:27:58'),
(25, 1, 'course_view', '2023-12-20 20:12:01', '2023-12-20 20:12:01'),
(26, 1, 'course_edit', '2023-12-20 20:12:02', '2023-12-20 20:12:02'),
(27, 1, 'comment_view', '2023-12-21 20:04:25', '2023-12-21 20:04:25'),
(28, 1, 'comment_edit', '2023-12-21 20:04:26', '2023-12-21 20:04:26'),
(29, 1, 'student_view', '2023-12-21 20:56:47', '2023-12-21 20:56:47'),
(30, 1, 'student_edit', '2023-12-21 20:56:48', '2023-12-21 20:56:48'),
(31, 4, 'comment_view', '2023-12-24 10:02:15', '2023-12-24 10:02:15'),
(32, 4, 'comment_edit', '2023-12-24 10:02:16', '2023-12-24 10:02:16'),
(33, 4, 'course_edit', '2023-12-24 10:02:19', '2023-12-24 10:02:19'),
(34, 4, 'course_view', '2023-12-24 10:02:20', '2023-12-24 10:02:20'),
(35, 1, 'setting', '2023-12-24 10:08:40', '2023-12-24 10:08:40'),
(36, 1, 'teacher_view', '2023-12-24 10:09:27', '2023-12-24 10:09:27'),
(37, 1, 'teacher_edit', '2023-12-24 10:09:28', '2023-12-24 10:09:28'),
(38, 1, 'video_live_view', '2023-12-25 07:42:52', '2023-12-25 07:42:52'),
(39, 1, 'video_live_edit', '2023-12-25 07:42:54', '2023-12-25 07:42:54'),
(40, 1, 'slide_course_view', '2023-12-25 07:42:54', '2023-12-25 07:42:54'),
(41, 1, 'slide_course_edit', '2023-12-25 07:42:55', '2023-12-25 07:42:55'),
(43, 4, 'video_live_view', '2023-12-25 07:43:03', '2023-12-25 07:43:03'),
(44, 4, 'video_live_edit', '2023-12-25 07:43:04', '2023-12-25 07:43:04'),
(45, 4, 'slide_course_view', '2023-12-25 07:43:05', '2023-12-25 07:43:05'),
(46, 4, 'slide_course_edit', '2023-12-25 07:43:06', '2023-12-25 07:43:06'),
(47, 1, 'multi_choice_edit', '2023-12-26 02:34:39', '2023-12-26 02:34:39'),
(48, 1, 'multi_choice_view', '2023-12-26 02:34:40', '2023-12-26 02:34:40'),
(49, 4, 'multi_choice_edit', '2023-12-26 02:34:45', '2023-12-26 02:34:45'),
(50, 4, 'multi_choice_view', '2023-12-26 02:34:48', '2023-12-26 02:34:48'),
(51, 1, 'exercise_edit', '2023-12-26 03:20:46', '2023-12-26 03:20:46'),
(52, 1, 'exercise_view', '2023-12-26 03:20:48', '2023-12-26 03:20:48'),
(54, 4, 'exercise_edit', '2023-12-26 03:21:01', '2023-12-26 03:21:01'),
(55, 4, 'exercise_view', '2023-12-26 03:21:03', '2023-12-26 03:21:03'),
(56, 1, 'editor', '2024-04-15 21:37:25', '2024-04-15 21:37:25');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `t2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `t3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `t4` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `t5` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `t6` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `t7` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`id`, `course_id`, `t2`, `t3`, `t4`, `t5`, `t6`, `t7`, `cn`, `updated_at`, `created_at`) VALUES
(4, 10, '8h-13h, 14h-16h', '8h-10h, 14h-16h', '8h-10h, 14h-16h', '8h-10h, 14h-16h', '8h-10h, 14h-16h', '8h-10h, 14h-16h', '8h-10h, 14h-16h', '2023-12-24 22:33:41', '2023-12-24 22:27:52'),
(5, NULL, '8h-13h, 14h-16h, 20h-22h', '8h-10h', NULL, NULL, NULL, NULL, NULL, '2023-12-24 22:36:53', '2023-12-24 22:36:53'),
(6, 4, '08:00-13:30, 15:00-16:00, 20:12-22:30', NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-25 07:06:48', '2023-12-24 22:38:44'),
(7, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-27 08:59:59', '2023-12-27 08:59:59'),
(8, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-27 09:00:30', '2023-12-27 09:00:30'),
(9, 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-27 09:01:18', '2023-12-27 09:01:18'),
(10, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-27 09:01:51', '2023-12-27 09:01:51'),
(11, 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-27 09:02:10', '2023-12-27 09:02:10'),
(12, 16, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-30 06:39:04', '2023-12-30 06:39:04'),
(13, 17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-30 06:41:36', '2023-12-30 06:41:36'),
(14, 18, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-30 06:43:28', '2023-12-30 06:43:28'),
(15, 19, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-30 06:44:38', '2023-12-30 06:44:38'),
(16, 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-30 06:47:23', '2023-12-30 06:47:23'),
(17, 21, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-30 06:48:31', '2023-12-30 06:48:31');

-- --------------------------------------------------------

--
-- Table structure for table `slide`
--

CREATE TABLE `slide` (
  `name` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `css_id` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `css_class` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'on',
  `type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slide`
--

INSERT INTO `slide` (`name`, `css_id`, `css_class`, `status`, `type`, `des`, `updated_at`, `created_at`, `id`) VALUES
('Trang chủ - slide', NULL, NULL, 'on', 'home', NULL, '2023-12-17 01:49:13', '2023-12-17 07:01:03', 1),
('Đối tác', NULL, NULL, 'on', 'partner', NULL, '2024-01-03 10:34:54', '2023-12-28 07:45:38', 4);

-- --------------------------------------------------------

--
-- Table structure for table `slide_course`
--

CREATE TABLE `slide_course` (
  `id` int(11) NOT NULL,
  `title` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_id` int(11) DEFAULT 0,
  `des` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `img` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slide_course`
--

INSERT INTO `slide_course` (`id`, `title`, `course_id`, `des`, `user_id`, `name`, `orderby`, `img`, `status`, `created_at`, `updated_at`) VALUES
(8, 'Slide buổi 1', 4, NULL, 4, 'sldie-bai-hoc-1.pptx', NULL, NULL, 'on', '2023-12-27 09:46:34', '2023-12-27 09:58:33'),
(9, 'Slide buổi học 2', 4, NULL, 4, 'sldie-bai-hoc-2.pptx', NULL, NULL, 'on', '2023-12-27 09:47:18', '2023-12-27 09:58:29'),
(10, 'Slide buổi học 3', 4, NULL, 4, 'sldie-bai-hoc-3.pptx', NULL, NULL, 'on', '2023-12-27 09:47:27', '2023-12-27 09:58:24'),
(11, 'Slide buổi học 4', 4, NULL, 4, 'QUY TRINH-BPSX.pdf', NULL, NULL, 'on', '2023-12-27 09:47:42', '2024-01-05 11:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `slide_img`
--

CREATE TABLE `slide_img` (
  `id` int(11) NOT NULL,
  `img` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_m` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `css_id` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `css_class` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des_short` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_short` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_2` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_button` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_button_2` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slide_id` int(11) DEFAULT NULL,
  `post_id` int(11) DEFAULT NULL,
  `post_id_2` int(11) DEFAULT NULL,
  `orderby` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slide_img`
--

INSERT INTO `slide_img` (`id`, `img`, `img_m`, `css_id`, `css_class`, `title`, `des`, `des_short`, `title_short`, `button`, `button_2`, `link`, `status`, `link_button`, `link_button_2`, `slide_id`, `post_id`, `post_id_2`, `orderby`, `updated_at`, `created_at`) VALUES
(1, 'banner.jpg', '', NULL, NULL, 'Banner', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 1, NULL, NULL, 1, '2024-01-05 10:28:52', '2024-01-03 05:56:07'),
(2, 'p-ap.png', NULL, NULL, NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 1, '2024-01-03 05:59:25', '2024-01-03 05:59:25'),
(3, 'p-fb.png', NULL, NULL, NULL, '2', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 2, '2024-01-03 05:59:25', '2024-01-03 05:59:25'),
(4, 'p-gg.png', NULL, NULL, NULL, '3', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 3, '2024-01-03 05:59:25', '2024-01-03 05:59:25'),
(5, 'p-in.png', NULL, NULL, NULL, '4', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 4, '2024-01-03 05:59:25', '2024-01-03 05:59:25'),
(6, 'p-st.png', NULL, NULL, NULL, '5', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 5, '2024-01-03 05:59:25', '2024-01-03 05:59:25'),
(7, 'p-tt.png', NULL, NULL, NULL, '6', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 6, '2024-01-03 05:59:25', '2024-01-03 05:59:25'),
(8, 'p-yt.png', NULL, NULL, NULL, '7', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 7, '2024-01-03 05:59:25', '2024-01-03 05:59:25'),
(9, 'p-zl.png', NULL, NULL, NULL, '8', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 8, '2024-01-03 05:59:25', '2024-01-03 05:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `tag`
--

CREATE TABLE `tag` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `title_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `key_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tag`
--

INSERT INTO `tag` (`id`, `name`, `url`, `des`, `parent_id`, `title_seo`, `des_seo`, `key_seo`, `status`, `type`, `created_at`, `updated_at`) VALUES
(1, '212', '212', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-21 07:24:19', '2023-12-21 07:24:19'),
(2, '21', '21', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-21 07:24:50', '2023-12-21 07:24:50'),
(3, '3', '3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-21 07:24:50', '2023-12-21 07:24:50'),
(4, '12', '12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-21 08:12:11', '2023-12-21 08:12:11'),
(5, '11', '11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-21 08:27:18', '2023-12-21 08:27:18'),
(6, '2', '2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-12-21 08:34:24', '2023-12-21 08:34:24');

-- --------------------------------------------------------

--
-- Table structure for table `template`
--

CREATE TABLE `template` (
  `id` int(11) NOT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `question_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_1_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_2_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_3_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_4_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_5_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_6_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_7_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_8_style` text COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_9_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_10_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ' {"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_1_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_2_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_3_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_4_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_5_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_6_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_7_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_8_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_9_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `answer_connect_10_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}',
  `sub_question` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_count` int(11) DEFAULT NULL,
  `answer_connect_count` int(11) DEFAULT 0,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `audio` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `reading_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}	',
  `video_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}	',
  `audio_style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '{"top":"0","left":"0","width":"0","height":"0"}	',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `template`
--

INSERT INTO `template` (`id`, `img`, `user_id`, `title`, `title_style`, `question_style`, `answer_1_style`, `answer_2_style`, `answer_3_style`, `answer_4_style`, `answer_5_style`, `answer_6_style`, `answer_7_style`, `answer_8_style`, `answer_9_style`, `answer_10_style`, `answer_connect_1_style`, `answer_connect_2_style`, `answer_connect_3_style`, `answer_connect_4_style`, `answer_connect_5_style`, `answer_connect_6_style`, `answer_connect_7_style`, `answer_connect_8_style`, `answer_connect_9_style`, `answer_connect_10_style`, `sub_question`, `type`, `answer_count`, `answer_connect_count`, `code`, `reading`, `video`, `audio`, `reading_style`, `video_style`, `audio_style`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TPL4_01.jpg', 1, 'Sắp xếp - TPL4_01', '{\"top\":\"18\",\"left\":\"130\",\"width\":\"329\",\"height\":\"43\"}', 'null', '{\"top\":\"142\",\"left\":\"141\",\"width\":\"140\",\"height\":\"229\"}', '{\"top\":\"142\",\"left\":\"335\",\"width\":\"140\",\"height\":\"229\"}', '{\"top\":\"142\",\"left\":\"517\",\"width\":\"140\",\"height\":\"229\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'off', 'sort', 3, 1, 'TPL4_01', 'on', 'off', 'off', 'null', 'null', 'null', 'on', '2024-04-21 00:09:54', '2024-04-21 01:39:17'),
(3, 'TPL5_03.jpg', 1, 'Chọn đáp án đúng - TPL5_03', '{\"top\":\"16\",\"left\":\"127\",\"width\":\"297\",\"height\":\"42\"}', '{\"top\":\"137\",\"left\":\"58\",\"width\":\"383\",\"height\":\"199\"}', '{\"top\":\"98\",\"left\":\"499\",\"width\":\"248\",\"height\":\"67\"}', '{\"top\":\"203\",\"left\":\"499\",\"width\":\"248\",\"height\":\"67\"}', '{\"top\":\"312\",\"left\":\"499\",\"width\":\"248\",\"height\":\"67\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'on', 'select', 3, 0, 'TPL5_03', 'on', 'off', 'off', 'null', 'null', 'null', 'on', '2024-04-21 00:14:52', '2024-04-21 00:15:52'),
(4, 'TPL8_02.jpg', 1, 'Nối câu TPL8_02', '{\"top\":\"19\",\"left\":\"130\",\"width\":\"331\",\"height\":\"38\"}', 'null', '{\"top\":\"117\",\"left\":\"80\",\"width\":\"111\",\"height\":\"52\"}', '{\"top\":\"117\",\"left\":\"263\",\"width\":\"111\",\"height\":\"52\"}', '{\"top\":\"117\",\"left\":\"439\",\"width\":\"111\",\"height\":\"52\"}', '{\"top\":\"117\",\"left\":\"614\",\"width\":\"111\",\"height\":\"52\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', '{\"top\":\"314\",\"left\":\"71\",\"width\":\"126\",\"height\":\"93\"}', '{\"top\":\"314\",\"left\":\"245\",\"width\":\"126\",\"height\":\"93\"}', '{\"top\":\"314\",\"left\":\"425\",\"width\":\"126\",\"height\":\"93\"}', '{\"top\":\"314\",\"left\":\"606\",\"width\":\"126\",\"height\":\"93\"}', NULL, NULL, NULL, NULL, NULL, NULL, 'off', 'connect', 4, 4, 'TPL8_02', 'off', 'off', 'off', 'null', 'null', 'null', 'on', '2024-04-21 00:45:45', '2024-04-21 01:07:55'),
(5, 'TPL31_04.jpg', 1, 'Nối câu TPL31_04', '{\"top\":\"16\",\"left\":\"131\",\"width\":\"430\",\"height\":\"43\"}', 'null', '{\"top\":\"99\",\"left\":\"130\",\"width\":\"151\",\"height\":\"42\"}', '{\"top\":\"182\",\"left\":\"130\",\"width\":\"151\",\"height\":\"42\"}', '{\"top\":\"262\",\"left\":\"130\",\"width\":\"151\",\"height\":\"42\"}', '{\"top\":\"342\",\"left\":\"130\",\"width\":\"151\",\"height\":\"42\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', ' {\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', '{\"top\":\"99\",\"left\":\"470\",\"width\":\"245\",\"height\":\"42\"}', '{\"top\":\"182\",\"left\":\"470\",\"width\":\"245\",\"height\":\"42\"}', '{\"top\":\"262\",\"left\":\"470\",\"width\":\"245\",\"height\":\"42\"}', '{\"top\":\"342\",\"left\":\"470\",\"width\":\"245\",\"height\":\"42\"}', '{\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', '{\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', '{\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', '{\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', '{\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', '{\"top\":\"0\",\"left\":\"0\",\"width\":\"0\",\"height\":\"0\"}', 'off', 'connect', 4, 4, 'TPL31_04', 'on', 'off', 'off', 'null', 'null', 'null', 'on', '2024-04-21 01:09:23', '2024-04-21 02:04:14');

-- --------------------------------------------------------

--
-- Table structure for table `tool`
--

CREATE TABLE `tool` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `symbol` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acronym` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0,
  `orderby` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tool`
--

INSERT INTO `tool` (`id`, `title`, `des`, `content`, `name`, `symbol`, `acronym`, `type`, `parent_id`, `orderby`, `created_at`, `updated_at`) VALUES
(1, NULL, '', '', 'Thời gian', NULL, 't', 'number', 4, NULL, '2023-01-07 18:16:48', NULL),
(2, NULL, NULL, '', 'Quãng đường', NULL, 's', 'number', 4, NULL, '2023-01-07 18:16:48', NULL),
(3, NULL, NULL, '', 'Vận tốc', NULL, 'v', 'number', 4, NULL, '2023-01-07 18:16:48', NULL),
(4, 'Tính vận tốc', 'Vận tốc bằng quãng đường / thời gian', '', '', NULL, 'v', 'number', 0, NULL, '2023-01-07 18:16:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id_app` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scores` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `point_knowledge` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `point_deepview` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_type_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `learning_local` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthday` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zalo_group` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `zoom_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zalo_account` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sex` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `user_id_app`, `email`, `scores`, `point_knowledge`, `point_deepview`, `password`, `user_type_id`, `status`, `tel`, `learning_local`, `birthday`, `zalo_group`, `img`, `remember_token`, `updated_at`, `created_at`, `zoom_id`, `zalo_account`, `sex`) VALUES
(1, 'Vườn Tri Thức Việt', NULL, 'quantri', '0', '1020', '1024', '$2y$10$3iwH0yvY4vueEbF0p7SRXOd8bC4CpTV1BOcucEKCghilF1orXFLfC', '1', 'on', NULL, NULL, NULL, NULL, 'avatar-1.png', 'wwzy6kkJwEooyXtmqVyTPHvPPg1ROak6qABstOGSIFNKsWycGYQae4qmtlsO', '2024-04-14 23:15:10', '2019-11-29 06:30:40', NULL, NULL, 'nam'),
(4, 'Nguyễn Văn A', NULL, 'giangvien', '0', '1065', '1025', '$2y$10$3iwH0yvY4vueEbF0p7SRXOd8bC4CpTV1BOcucEKCghilF1orXFLfC', '4', 'on', '096 6130 168', NULL, NULL, NULL, 'avatar.png', 'xECj7AFHOZti5qgAsQ3L707RH8hocmj6UXTpfQEkNPcwIgEoHrtUiDfSnout', '2024-01-06 03:34:55', '2022-08-03 01:25:14', NULL, '0', '0'),
(5, 'Phạm Văn B', NULL, 'hocvien@gmail.com', '0', '1138', '906', '$2y$10$hl9MrT/st4QSuP4DXdWE2eMuixyhy2Vta1bMHHZVte/pPpBl9jnd6', '5', 'on', NULL, NULL, NULL, NULL, 'logo.png', NULL, '2024-01-17 03:37:25', '2023-12-23 03:31:43', NULL, '0', 'nam'),
(382, 'pham hoang thi', NULL, 'thipham', '0', '1000', '1000', '$2y$10$lGn1v5ofInQ0UaEUoyr.J.7fQdnlw7V.nOomc5H6VfuTgdxX7MDWm', '5', 'on', NULL, NULL, NULL, NULL, NULL, NULL, '2024-01-05 16:28:45', '2024-01-05 16:28:45', NULL, NULL, NULL),
(383, NULL, '12321', NULL, '0', '0', '0', '$2y$10$EW3cpvqPvemW1X1MmkjV/etz304Yscwcmrdk92yQj/YPzDnOxroIq', '6', 'on', NULL, NULL, NULL, NULL, NULL, NULL, '2024-03-26 19:38:53', '2024-03-26 19:38:53', NULL, NULL, NULL),
(384, NULL, '19d6c060-9028-11ee-9f4a-5549e1f76623', NULL, '0', '0', '0', '$2y$10$EpLg5haiGXwShxTFIOy78uW3u7G8t1VWoIXSTJ92wA9pW0yO58atW', '6', 'on', NULL, NULL, NULL, NULL, NULL, NULL, '2024-03-27 02:12:06', '2024-03-27 02:12:06', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_course`
--

CREATE TABLE `user_course` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `video_id` int(11) DEFAULT 0,
  `time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_percent` int(11) NOT NULL DEFAULT 0,
  `time_total` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_orderby` int(11) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_course`
--

INSERT INTO `user_course` (`id`, `user_id`, `course_id`, `video_id`, `time`, `time_percent`, `time_total`, `type`, `video_orderby`, `updated_at`, `created_at`) VALUES
(8, 5, 4, 17, '1265', 80, '1269', 'course', 1, '2023-12-26 09:46:33', '2023-12-24 19:41:08'),
(11, 5, 4, 18, '0', 0, '0', 'video', 2, '2023-12-24 20:25:25', '2023-12-24 20:25:25'),
(12, 1, 4, 0, NULL, 0, NULL, 'course', 0, '2023-12-24 22:44:16', '2023-12-24 22:44:16'),
(13, 1, 4, 17, '60', 0, '1269', 'video', 1, '2024-01-05 09:54:08', '2023-12-26 01:27:40'),
(18, 5, 4, 0, NULL, 0, NULL, 'course', 0, '2023-12-26 09:49:02', '2023-12-26 09:49:02'),
(19, 4, 4, 0, NULL, 0, NULL, 'course', 0, '2023-12-27 09:28:18', '2023-12-27 09:28:18'),
(20, 4, 4, 22, '0', 0, '0', 'video', 6, '2023-12-27 09:45:32', '2023-12-27 09:45:32'),
(21, 4, 4, 17, '80', 0, '1269', 'video', 1, '2024-01-05 08:46:45', '2023-12-27 09:45:38'),
(22, 4, 4, 18, '0', 0, '0', 'video', 2, '2023-12-27 09:47:14', '2023-12-27 09:47:14'),
(23, 4, 4, 19, '0', 0, '0', 'video', 3, '2023-12-27 09:47:17', '2023-12-27 09:47:17'),
(24, 4, 4, 21, '0', 0, '0', 'video', 5, '2023-12-27 09:47:34', '2023-12-27 09:47:34'),
(25, 5, 11, 0, NULL, 0, NULL, 'course', 0, '2023-12-27 05:10:24', '2023-12-27 05:10:24'),
(26, 4, 12, 0, NULL, 0, NULL, 'course', 0, '2023-12-27 06:39:32', '2023-12-27 06:39:32'),
(27, 4, 13, 0, NULL, 0, NULL, 'course', 0, '2023-12-27 07:09:26', '2023-12-27 07:09:26'),
(28, 4, 11, 0, NULL, 0, NULL, 'course', 0, '2023-12-27 07:09:32', '2023-12-27 07:09:32'),
(29, 5, 15, 0, NULL, 0, NULL, 'course', 0, '2023-12-28 01:41:10', '2023-12-28 01:41:10'),
(30, 5, 13, 0, NULL, 0, NULL, 'course', 0, '2023-12-28 03:07:01', '2023-12-28 03:07:01'),
(31, 5, 4, 19, '0', 0, '0', 'video', 3, '2023-12-28 06:50:25', '2023-12-28 06:50:25'),
(32, 5, 12, 0, NULL, 0, NULL, 'course', 0, '2023-12-28 15:02:46', '2023-12-28 15:02:46'),
(33, 5, 0, 17, '1265', 0, '1269', 'video', 1, '2024-01-05 22:11:35', '2023-12-29 04:57:13'),
(34, 5, 4, 23, '0', 0, '0', 'video', 7, '2024-01-04 15:28:05', '2024-01-04 15:28:05'),
(35, 5, 4, 20, '0', 0, '0', 'video', 4, '2024-01-04 15:28:16', '2024-01-04 15:28:16'),
(36, 5, 4, 17, '0', 0, '0', 'video', 1, '2024-01-04 15:53:51', '2024-01-04 15:53:51'),
(37, 382, 4, 17, '0', 0, '0', 'video', 1, '2024-01-05 16:31:03', '2024-01-05 16:31:03');

-- --------------------------------------------------------

--
-- Table structure for table `user_point`
--

CREATE TABLE `user_point` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `video_id` int(11) NOT NULL DEFAULT 0,
  `question_id` int(11) DEFAULT NULL,
  `answer_id` int(11) DEFAULT NULL,
  `answer` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `right_anwser` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `point_deepview` int(11) DEFAULT 0,
  `new` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'true',
  `point_knowledge` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_point`
--

INSERT INTO `user_point` (`id`, `user_id`, `video_id`, `question_id`, `answer_id`, `answer`, `right_anwser`, `point_deepview`, `new`, `point_knowledge`, `created_at`, `updated_at`) VALUES
(5, 1, 17, 1, 0, '21', 'false', 0, 'false', 5, '2024-04-14 23:14:31', '2024-04-14 23:15:56'),
(6, 1, 17, 1, 0, '21', 'false', 0, 'false', 5, '2024-04-14 23:14:48', '2024-04-14 23:15:56'),
(7, 1, 17, 1, 2, '2', 'true', 0, 'false', 10, '2024-04-14 23:15:10', '2024-04-14 23:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `user_type`
--

CREATE TABLE `user_type` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_type`
--

INSERT INTO `user_type` (`id`, `name`, `url`, `status`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Supper Admmin', 'root', 'on', 'root', NULL, NULL),
(2, 'Admin', 'admin', 'on', 'admin', NULL, NULL),
(3, 'Biên tập', 'bien_tap', 'on', 'editor', '2020-09-18 02:45:43', '2020-09-18 02:45:43'),
(4, 'Giảng viên', 'teacher', 'on', 'teacher', NULL, NULL),
(5, 'Học sinh', 'student', 'on', 'student', '2020-09-18 02:45:43', '2020-09-18 02:45:43');

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_short` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url_video` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `name_video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id_app` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `point_knowledge` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `point_deepview` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `content` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `index_meta` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `des_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `key_seo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pin` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `view` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video`
--

INSERT INTO `video` (`id`, `title`, `title_short`, `des`, `url_video`, `id_youtube`, `source`, `orderby`, `name_video`, `user_id_app`, `img`, `url`, `point_knowledge`, `point_deepview`, `content`, `user_id`, `course_id`, `index_meta`, `title_seo`, `des_seo`, `key_seo`, `status`, `pin`, `view`, `created_at`, `updated_at`) VALUES
(17, 'Bài 1: Phát triển bản thân', NULL, NULL, NULL, NULL, NULL, 1, 'con-song-cam-xuc.mp4', NULL, 'image.webp', NULL, '0', '0', NULL, 4, 4, NULL, NULL, NULL, NULL, 'on', NULL, '369', '2023-12-24 10:51:14', '2024-04-14 22:46:57'),
(18, 'Bài 2: Phát huy thế mạnh của bản thân - Phá triển bản thân', NULL, NULL, NULL, NULL, NULL, 2, 'huong-dan-thien.mp4', NULL, 'image (1).webp', NULL, '0', '0', NULL, 4, 4, NULL, NULL, NULL, NULL, 'on', NULL, '4', '2023-12-24 10:57:26', '2023-12-27 06:30:51'),
(19, 'Bài 3: Phát triển bản thân', NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL, 'image (2).webp', NULL, '0', '0', NULL, 4, 4, NULL, NULL, NULL, NULL, 'on', NULL, '1', '2023-12-27 09:42:52', '2023-12-27 06:31:41'),
(20, 'Bài 4: Phát triển bản thân - qua cái nhìn mới', NULL, NULL, NULL, NULL, NULL, 4, NULL, NULL, 'image (3).webp', NULL, '0', '0', NULL, 4, 4, NULL, NULL, NULL, NULL, 'on', NULL, '4', '2023-12-27 09:42:59', '2023-12-27 06:31:57'),
(21, 'Bài 5: Phát triển bản thân và nâng cao năng lực cá nhân', NULL, NULL, NULL, NULL, NULL, 5, NULL, NULL, 'image (4).webp', NULL, '0', '0', NULL, 4, 4, NULL, NULL, NULL, NULL, 'on', NULL, '4', '2023-12-27 09:43:09', '2023-12-27 06:32:04'),
(22, 'Bài 6: Phát triển bản thân', NULL, NULL, NULL, NULL, NULL, 6, NULL, NULL, 'image (5).webp', NULL, '0', '0', NULL, 4, 4, NULL, NULL, NULL, NULL, 'on', NULL, '4', '2023-12-27 09:43:17', '2023-12-27 06:32:09'),
(23, 'Bài 7: Thế mạnh của bạn là gì -  Phát triển bản thân', NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, 'image (1)-1.webp', NULL, '0', '0', NULL, 4, 4, NULL, NULL, NULL, NULL, 'on', NULL, '5', '2023-12-27 05:33:43', '2023-12-27 06:31:07'),
(24, 'Video 1', NULL, NULL, NULL, NULL, 'upload', 1, NULL, NULL, NULL, NULL, '0', '0', NULL, 1, 22, NULL, NULL, NULL, NULL, 'on', NULL, '0', '2024-03-15 00:27:52', '2024-03-15 00:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `video_cat`
--

CREATE TABLE `video_cat` (
  `id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `video_live`
--

CREATE TABLE `video_live` (
  `id` int(11) NOT NULL,
  `title` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_id` int(11) DEFAULT 0,
  `des` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `name_video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `img` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_live`
--

INSERT INTO `video_live` (`id`, `title`, `course_id`, `des`, `user_id`, `name_video`, `orderby`, `img`, `status`, `created_at`, `updated_at`) VALUES
(7, 'Video buổi học 1', 4, NULL, 4, 'quoc-ca-viet-nam.mp4', NULL, NULL, 'on', '2023-12-27 09:49:25', '2023-12-27 09:50:47'),
(8, 'Video buổi học 2', 4, NULL, 4, 'quoc-ca-viet-nam-1.mp4', NULL, NULL, 'on', '2023-12-27 09:55:15', '2023-12-27 09:55:21'),
(9, 'Video buổi học 3', 4, NULL, 4, 'quoc-ca-viet-nam-2.mp4', NULL, NULL, 'on', '2023-12-27 09:55:28', '2023-12-27 09:55:48'),
(10, 'Video buổi học 4', 4, NULL, 4, 'quoc-ca-viet-nam-3.mp4', NULL, NULL, 'on', '2023-12-27 09:55:43', '2023-12-27 09:55:54'),
(11, 'Video buổi học 5', 4, NULL, 4, 'quoc-ca-viet-nam-4.mp4', NULL, NULL, 'on', '2023-12-27 10:25:55', '2023-12-27 10:26:17'),
(12, 'Video buổi học 6', 4, NULL, 4, 'quoc-ca-viet-nam-5.mp4', NULL, NULL, 'on', '2023-12-27 10:26:04', '2023-12-27 10:26:12');

-- --------------------------------------------------------

--
-- Table structure for table `video_tag`
--

CREATE TABLE `video_tag` (
  `id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_tag`
--

INSERT INTO `video_tag` (`id`, `video_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 7, 1, '2023-12-21 07:24:50', '2023-12-21 07:24:50'),
(2, 7, 2, '2023-12-21 07:24:50', '2023-12-21 07:24:50'),
(3, 7, 3, '2023-12-21 07:24:50', '2023-12-21 07:24:50'),
(4, 8, 4, '2023-12-21 08:12:11', '2023-12-21 08:12:11'),
(5, 9, 5, '2023-12-21 08:27:18', '2023-12-21 08:27:18'),
(6, 10, 6, '2023-12-21 08:34:24', '2023-12-21 08:34:24'),
(7, 11, 6, '2023-12-21 08:34:35', '2023-12-21 08:34:35'),
(8, 15, 6, '2023-12-21 08:41:07', '2023-12-21 08:41:07');

-- --------------------------------------------------------

--
-- Table structure for table `week`
--

CREATE TABLE `week` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `week_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numberWeek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `week`
--

INSERT INTO `week` (`id`, `name`, `user_id`, `book_id`, `status`, `week_id`, `numberWeek`, `img`, `updated_at`, `created_at`) VALUES
(1, 'Tuần 1', 1, 2, 'on', 'tuan1', '1', NULL, '2024-04-21 01:23:53', '2024-04-21 01:23:53'),
(2, 'Tuần 1', 1, 1, 'on', 'tuan1', '1', NULL, '2024-04-21 01:24:00', '2024-04-21 01:24:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `app`
--
ALTER TABLE `app`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance_answer`
--
ALTER TABLE `attendance_answer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance_question`
--
ALTER TABLE `attendance_question`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cat`
--
ALTER TABLE `cat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dislike`
--
ALTER TABLE `dislike`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercise`
--
ALTER TABLE `exercise`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercise_answer`
--
ALTER TABLE `exercise_answer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercise_page`
--
ALTER TABLE `exercise_page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercise_question`
--
ALTER TABLE `exercise_question`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercise_result`
--
ALTER TABLE `exercise_result`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `heart_comment`
--
ALTER TABLE `heart_comment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `learning_roadmap`
--
ALTER TABLE `learning_roadmap`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `learning_roadmap_lesson`
--
ALTER TABLE `learning_roadmap_lesson`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_type`
--
ALTER TABLE `menu_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_cat`
--
ALTER TABLE `post_cat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_tag`
--
ALTER TABLE `post_tag`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_type`
--
ALTER TABLE `post_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `practice`
--
ALTER TABLE `practice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question_editor`
--
ALTER TABLE `question_editor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slide`
--
ALTER TABLE `slide`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slide_course`
--
ALTER TABLE `slide_course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slide_img`
--
ALTER TABLE `slide_img`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tag`
--
ALTER TABLE `tag`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `template`
--
ALTER TABLE `template`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tool`
--
ALTER TABLE `tool`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_course`
--
ALTER TABLE `user_course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_point`
--
ALTER TABLE `user_point`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_type`
--
ALTER TABLE `user_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_cat`
--
ALTER TABLE `video_cat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_live`
--
ALTER TABLE `video_live`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_tag`
--
ALTER TABLE `video_tag`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `week`
--
ALTER TABLE `week`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `app`
--
ALTER TABLE `app`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `attendance_answer`
--
ALTER TABLE `attendance_answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `attendance_question`
--
ALTER TABLE `attendance_question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cat`
--
ALTER TABLE `cat`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `config`
--
ALTER TABLE `config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `dislike`
--
ALTER TABLE `dislike`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exercise`
--
ALTER TABLE `exercise`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `exercise_answer`
--
ALTER TABLE `exercise_answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `exercise_page`
--
ALTER TABLE `exercise_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `exercise_question`
--
ALTER TABLE `exercise_question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `exercise_result`
--
ALTER TABLE `exercise_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `heart_comment`
--
ALTER TABLE `heart_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `learning_roadmap`
--
ALTER TABLE `learning_roadmap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `learning_roadmap_lesson`
--
ALTER TABLE `learning_roadmap_lesson`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `menu_type`
--
ALTER TABLE `menu_type`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `permission`
--
ALTER TABLE `permission`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_cat`
--
ALTER TABLE `post_cat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_tag`
--
ALTER TABLE `post_tag`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_type`
--
ALTER TABLE `post_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `practice`
--
ALTER TABLE `practice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `question_editor`
--
ALTER TABLE `question_editor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `slide`
--
ALTER TABLE `slide`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `slide_course`
--
ALTER TABLE `slide_course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `slide_img`
--
ALTER TABLE `slide_img`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tag`
--
ALTER TABLE `tag`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `template`
--
ALTER TABLE `template`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tool`
--
ALTER TABLE `tool`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=385;

--
-- AUTO_INCREMENT for table `user_course`
--
ALTER TABLE `user_course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `user_point`
--
ALTER TABLE `user_point`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_type`
--
ALTER TABLE `user_type`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `video`
--
ALTER TABLE `video`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `video_cat`
--
ALTER TABLE `video_cat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `video_live`
--
ALTER TABLE `video_live`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `video_tag`
--
ALTER TABLE `video_tag`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `week`
--
ALTER TABLE `week`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
