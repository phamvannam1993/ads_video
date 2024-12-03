-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2024 at 08:08 AM
-- Server version: 10.11.3-MariaDB-1:10.11.3+maria~ubu2204
-- PHP Version: 7.3.33-10+ubuntu22.04.1+deb.sury.org+1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `admin_ads`
--

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `right_answer` varchar(10) DEFAULT NULL,
  `video_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `course_id` int(11) DEFAULT 0,
  `question_id` int(11) NOT NULL,
  `practice_id` int(11) DEFAULT 0,
  `week_id` int(11) DEFAULT 0,
  `book_id` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `orderby` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`id`, `name`, `right_answer`, `video_id`, `status`, `type`, `course_id`, `question_id`, `practice_id`, `week_id`, `book_id`, `user_id`, `orderby`, `updated_at`, `created_at`) VALUES
(1, 'giảng đạo', 'true', NULL, 'on', 'button', 0, 1, NULL, NULL, NULL, 1, 0, '2024-12-03 14:28:31', '2024-12-03 14:28:31'),
(2, 'vị nào cũng nói ta là Chân Lý', 'true', NULL, 'on', 'button', 0, 2, NULL, NULL, NULL, 1, 0, '2024-12-03 14:43:13', '2024-12-03 14:43:13'),
(3, 'làm sao con biết phân biệt được vị nào nói đúng, vị nào nói sai?', 'true', NULL, 'on', 'button', 0, 3, NULL, NULL, NULL, 1, 0, '2024-12-03 14:43:35', '2024-12-03 14:43:35'),
(4, 'Họ cảm thấy hài lòng vì có nhiều lựa chọn', 'false', 105, 'on', 'choice', 38, 4, 0, 0, 0, 1, 0, '2024-12-03 14:44:17', '2024-12-03 14:44:17'),
(5, 'Họ trở nên hoang mang vì không biết đúng sai phải trái thế nào', 'true', 105, 'on', 'choice', 38, 4, 0, 0, 0, 1, 0, '2024-12-03 14:44:17', '2024-12-03 14:44:17'),
(6, 'Họ từ chối lắng nghe bất kỳ ai', 'false', 105, 'on', 'choice', 38, 4, 0, 0, 0, 1, 0, '2024-12-03 14:44:17', '2024-12-03 14:44:17'),
(7, 'Đừng tin vì nghe truyền khẩu', 'true', NULL, 'on', 'button', 0, 5, NULL, NULL, NULL, 1, 0, '2024-12-03 14:44:40', '2024-12-03 14:44:40'),
(8, 'đừng vội tin vì đó là suy nghĩ của chính mình', 'false', 105, 'on', 'choice', 38, 6, 0, 0, 0, 1, 0, '2024-12-03 14:45:21', '2024-12-03 14:45:21'),
(9, 'Gần 500 năm', 'false', 105, 'on', 'choice', 38, 7, 0, 0, 0, 1, 0, '2024-12-03 14:45:50', '2024-12-03 14:45:50'),
(10, 'Gần 1000 năm', 'false', 105, 'on', 'choice', 38, 7, 0, 0, 0, 1, 0, '2024-12-03 14:45:50', '2024-12-03 14:45:50'),
(11, 'Gần 1700 năm', 'true', 105, 'on', 'choice', 38, 7, 0, 0, 0, 1, 0, '2024-12-03 14:45:50', '2024-12-03 14:45:50'),
(17, 'Trái Đất không phải là trung tâm của vũ trụ', 'true', NULL, 'on', 'button', 0, 11, NULL, NULL, NULL, 1, 0, '2024-12-03 14:48:08', '2024-12-03 14:48:08'),
(18, 'đừng vội tin vì đó là truyền thống, đừng vội tin vì đó là sách vở, đừng vội tin vì đó là khoa học', 'true', NULL, 'on', 'button', 0, 12, NULL, NULL, NULL, 1, 0, '2024-12-03 14:48:23', '2024-12-03 14:48:23'),
(19, 'Copernicus và Galileo', 'true', 105, 'on', 'choice', 38, 13, 0, 0, 0, 1, 0, '2024-12-03 14:49:09', '2024-12-03 14:49:09'),
(20, 'Newton và Einstein', 'false', 105, 'on', 'choice', 38, 13, 0, 0, 0, 1, 0, '2024-12-03 14:49:09', '2024-12-03 14:49:09'),
(21, 'Pythagoras và Archimedes', 'false', 105, 'on', 'choice', 38, 13, 0, 0, 0, 1, 0, '2024-12-03 14:49:09', '2024-12-03 14:49:09'),
(22, 'không có sự kiểm chứng sâu sắc', 'true', NULL, 'on', 'button', 0, 8, NULL, NULL, NULL, 1, 0, '2024-12-03 14:50:30', '2024-12-03 14:50:30'),
(23, 'Trái Đất là trung tâm của vũ trụ', 'true', NULL, 'on', 'button', 0, 9, NULL, NULL, NULL, 1, 0, '2024-12-03 14:50:58', '2024-12-03 14:50:58'),
(24, 'Gần 500 năm', 'false', 105, 'on', 'choice', 38, 10, 0, 0, 0, 1, 0, '2024-12-03 14:51:28', '2024-12-03 14:51:28'),
(25, 'Gần 1000 năm', 'false', 105, 'on', 'choice', 38, 10, 0, 0, 0, 1, 0, '2024-12-03 14:51:28', '2024-12-03 14:51:28'),
(26, 'Gần 1700 năm', 'true', 105, 'on', 'choice', 38, 10, 0, 0, 0, 1, 0, '2024-12-03 14:51:28', '2024-12-03 14:51:28'),
(27, 'Đừng vội tin ngay cả suy nghĩ của chính mình', 'false', 105, 'on', 'choice', 38, 14, 0, 0, 0, 1, 0, '2024-12-03 14:53:55', '2024-12-03 14:53:55'),
(28, 'suy xét lại', 'false', 105, 'on', 'choice', 38, 15, 0, 0, 0, 1, 0, '2024-12-03 14:54:20', '2024-12-03 14:54:20'),
(29, 'Không tin vào những điều mới', 'false', 105, 'on', 'choice', 38, 16, 0, 0, 0, 1, 0, '2024-12-03 14:54:47', '2024-12-03 14:54:47'),
(30, 'Suy xét lại mọi vấn đề, không được quyền tin ngay', 'true', 105, 'on', 'choice', 38, 16, 0, 0, 0, 1, 0, '2024-12-03 14:54:47', '2024-12-03 14:54:47'),
(31, 'Tin tưởng vào những người có uy tín', 'false', 105, 'on', 'choice', 38, 16, 0, 0, 0, 1, 0, '2024-12-03 14:54:47', '2024-12-03 14:54:47'),
(32, 'Giáo dục phải khai phóng thì dân mới tiến bộ được', 'false', 105, 'on', 'choice', 38, 17, 0, 0, 0, 1, 0, '2024-12-03 14:55:15', '2024-12-03 14:55:15'),
(33, 'hãy kiểm chứng trong đời sống', 'false', 105, 'on', 'choice', 38, 18, 0, 0, 0, 1, 0, '2024-12-03 14:58:02', '2024-12-03 14:58:02'),
(34, 'tin ngay không chịu kiểm chứng cũng là thiếu trí tuệ', 'true', NULL, 'on', 'button', 0, 19, NULL, NULL, NULL, 1, 0, '2024-12-03 14:58:23', '2024-12-03 14:58:23'),
(35, 'thấy nó lợi mình, thấy nó lợi người, thấy nó bền vững với tự nhiên thì nên tin', 'false', 105, 'on', 'choice', 38, 20, 0, 0, 0, 1, 0, '2024-12-03 14:59:56', '2024-12-03 14:59:56');

-- --------------------------------------------------------

--
-- Table structure for table `cat`
--

CREATE TABLE `cat` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `des` longtext DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `title_seo` varchar(500) DEFAULT NULL,
  `des_seo` varchar(500) DEFAULT NULL,
  `key_seo` varchar(500) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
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
  `content` longtext DEFAULT NULL,
  `img` longtext DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `tel` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `video_id` int(11) DEFAULT 0,
  `teacher_id` int(11) DEFAULT 0,
  `comment_type` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0,
  `review` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `course_id` int(11) DEFAULT 0,
  `status` varchar(20) NOT NULL,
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
(21, NULL, NULL, NULL, NULL, NULL, 17, 4, NULL, 0, '5', 5, 4, 'on', '2024-01-05 11:05:55', '2024-01-05 11:05:55'),
(22, 'ahjshdk', NULL, NULL, NULL, NULL, 17, 1, NULL, 0, '3', 5, 4, 'on', '2024-05-12 07:47:29', '2024-05-12 07:47:29'),
(23, NULL, NULL, NULL, NULL, NULL, 17, 1, NULL, 0, '4', 456, 4, 'on', '2024-05-13 01:55:20', '2024-05-13 01:55:20'),
(24, 'tot', NULL, NULL, NULL, NULL, 17, 1, NULL, 0, '3', 5, 4, 'on', '2024-05-27 12:09:16', '2024-05-27 12:09:16');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `config`
--

INSERT INTO `config` (`id`, `name`, `value`, `type`, `des`, `created_at`, `updated_at`) VALUES
(1, 'banner', '1', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(2, 'partner', '4', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(3, 'img_footer', 'logo-footer.png', NULL, NULL, '2024-01-03 05:29:03', '2024-01-03 18:06:11'),
(4, 'menu_footer_1', '3', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(5, 'menu_footer_2', '4', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(6, 'menu_footer_3', '5', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(7, 'menu_footer_4', '6', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(8, 'menu_footer_5', '1', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(9, 'address', 'Tầng 2 - Tòa nhà Trung tâm Học liệu và Chuyển giao Công nghệ - Số 128 Xuân Thủy, Cầu Giấy, Hà Nội.', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(10, 'phone', '098 878 6699', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(11, 'email', 'vuontrithucviet@gmail.com', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(12, 'company', 'TRỢ LÝ AI - TƯƠNG LAI BỨC PHÁ', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(13, 'mst', NULL, NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(15, 'slogan', 'Giải pháp giúp bạn trở nên hạnh phúc và giàu có <br />\r\nLuôn cập nhật các công cụ AI mới nhất, bởi công cụ tổng hợp AI số 1.', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45'),
(16, 'web', 'vuontrithucviet.com.vn', NULL, NULL, '2024-01-03 05:29:03', '2024-05-27 02:34:45');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `cat_id` int(11) NOT NULL,
  `learning_method` varchar(255) DEFAULT NULL,
  `gift` text DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL,
  `learning_local` text DEFAULT NULL,
  `hot` varchar(255) DEFAULT NULL,
  `count_buy` varchar(255) DEFAULT '0',
  `price` varchar(255) DEFAULT '0',
  `price_old` varchar(255) DEFAULT '0',
  `des` longtext DEFAULT NULL,
  `link_zoom` text DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`id`, `name`, `img`, `user_id`, `cat_id`, `learning_method`, `gift`, `date`, `learning_local`, `hot`, `count_buy`, `price`, `price_old`, `des`, `link_zoom`, `type`, `status`, `updated_at`, `created_at`) VALUES
(38, 'Video quảng cáo 1', '', 1, 2, 'offline', NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL, NULL, NULL, 'on', '2024-12-02 08:42:07', '2024-11-29 07:10:18');

-- --------------------------------------------------------

--
-- Table structure for table `dislike`
--

CREATE TABLE `dislike` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `video_id` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercise`
--

CREATE TABLE `exercise` (
  `id` int(11) NOT NULL,
  `name` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `lesson_id` int(11) DEFAULT 0,
  `deadline` timestamp NULL DEFAULT NULL,
  `des` text DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `img` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise`
--

INSERT INTO `exercise` (`id`, `name`, `status`, `lesson_id`, `deadline`, `des`, `type`, `course_id`, `user_id`, `img`, `created_at`, `updated_at`) VALUES
(5, 'Thử thách tuần 1', 'on', 0, '0000-00-00 00:00:00', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-1.png', '2023-12-26 09:19:02', '2024-01-05 06:39:10'),
(6, 'Đề nghị hỗ trợ', 'on', 0, NULL, NULL, 'support', 4, 4, 'de-nghi.svg', '2023-12-26 09:19:08', '2024-10-24 01:07:30'),
(11, 'Thử thách  tuần 2', 'on', 0, '0000-00-00 00:00:00', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-2.png', '2023-12-27 09:23:30', '2024-01-05 06:39:24'),
(12, 'Thử thách tuần 3', 'on', 0, '0000-00-00 00:00:00', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-3.png', '2023-12-27 09:24:19', '2024-01-05 06:39:29'),
(13, 'Thử thách tuần 4', 'on', 0, '0000-00-00 00:00:00', NULL, 'challenge', 4, 4, 'logo-bke-xanh-dam-4.png', '2023-12-27 09:25:29', '2024-09-26 01:54:34'),
(16, 'Đăng ký bảo lưu', 'on', 0, NULL, NULL, 'support', 4, 4, 'dang-ky.svg', '2023-12-27 20:09:24', '2024-10-24 01:09:32'),
(17, 'Chat với chăm sóc học viên', 'on', 0, NULL, NULL, 'support', 4, 4, 'chat.svg', '2023-12-27 20:09:31', '2024-10-24 01:09:53'),
(21, '11h', 'on', 25, '2024-11-08 17:11:00', '123456', 'exercise', 34, 1, 'Slide1.PNG', '2024-11-05 03:04:21', '2024-11-29 08:10:59'),
(22, 'ban co di hoc ko', 'on', 0, NULL, NULL, 'exercise', 35, 1, '', '2024-11-07 21:24:03', '2024-11-07 21:24:03'),
(24, 'fdsfsewweewe', 'on', 0, NULL, NULL, 'challenge', 34, 1, '', '2024-11-07 22:25:27', '2024-11-07 22:27:08'),
(25, 'hom nay ban co di hoc', 'on', 0, NULL, NULL, 'attendance', 35, 1, '', '2024-11-07 22:30:39', '2024-11-07 22:30:39'),
(30, 'cau hoi diem danh', 'on', 0, NULL, NULL, 'attendance', 35, 1, '', '2024-11-07 23:39:23', '2024-11-07 23:39:23'),
(31, 'dasdsa', 'on', 0, NULL, NULL, 'attendance', 35, 1, '', '2024-11-07 23:39:55', '2024-11-07 23:39:55'),
(32, '121212', 'on', 0, '0000-00-00 00:00:00', NULL, 'attendance', 34, 1, '', '2024-11-07 23:43:59', '2024-11-07 23:47:17'),
(33, 'bai tap luc 10 gio', 'on', 0, '2024-11-09 03:00:00', NULL, 'exercise', 35, 1, '', '2024-11-08 20:57:14', '2024-11-08 20:57:14'),
(34, '10h', 'on', 26, '2024-11-09 03:11:00', NULL, 'exercise', 34, 1, '', '2024-11-08 21:13:42', '2024-11-29 08:19:54'),
(36, 'Baro luuw', 'on', NULL, '2024-11-07 03:15:00', NULL, 'bao_luu', 34, 1, '', '2024-11-29 03:11:51', '2024-11-29 03:21:12');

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
  `name` text DEFAULT NULL,
  `right_answer` text DEFAULT NULL,
  `exercise_id` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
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
(64, 4, 4, 17, 47, 0, 'CHƯA. Tôi sẽ gọi điện nhắc ngay.', 'false', 0, 'choice', 'on', '2024-01-05 07:12:30', '2024-01-05 07:12:30'),
(69, 33, 464, 18, 49, 0, '45', 'false', 0, 'choice', 'on', '2024-06-07 16:05:34', '2024-06-07 16:05:34'),
(70, 33, 464, 18, 49, 0, '32', 'false', 0, 'choice', 'on', '2024-06-07 16:05:34', '2024-06-07 16:05:34'),
(71, 33, 464, 18, 49, 0, '66', 'true', 0, 'choice', 'on', '2024-06-07 16:05:34', '2024-06-07 16:05:34'),
(72, 33, 464, 18, 49, 0, '54', 'false', 0, 'choice', 'on', '2024-06-07 16:05:34', '2024-06-07 16:05:34'),
(77, 33, 464, 18, 48, 0, '44', 'true', 0, 'choice', 'on', '2024-06-07 16:06:05', '2024-06-07 16:06:05'),
(78, 33, 464, 18, 48, 0, '54', 'false', 0, 'choice', 'on', '2024-06-07 16:06:05', '2024-06-07 16:06:05'),
(79, 33, 464, 18, 48, 0, '55', 'false', 0, 'choice', 'on', '2024-06-07 16:06:05', '2024-06-07 16:06:05'),
(80, 33, 464, 18, 48, 0, '24', 'false', 0, 'choice', 'on', '2024-06-07 16:06:05', '2024-06-07 16:06:05'),
(81, 34, 1, 19, 50, 0, 'abcd', 'true', 0, 'essay', 'on', '2024-11-05 03:12:28', '2024-11-05 03:12:28'),
(100, 34, 1, 19, 51, 0, '1', 'true', 0, 'choice', 'on', '2024-11-05 03:18:05', '2024-11-05 03:18:05'),
(101, 34, 1, 19, 51, 0, '2', 'false', 0, 'choice', 'on', '2024-11-05 03:18:05', '2024-11-05 03:18:05'),
(102, 34, 1, 19, 51, 0, '3', 'false', 0, 'choice', 'on', '2024-11-05 03:18:05', '2024-11-05 03:18:05'),
(107, 35, 1, 21, 60, 0, '1', 'true', 0, 'essay', 'on', '2024-11-07 23:22:24', '2024-11-07 23:22:24'),
(108, 35, 1, 21, 60, 0, '2', 'true', 0, 'essay', 'on', '2024-11-07 23:22:24', '2024-11-07 23:22:24'),
(109, 35, 1, 23, 61, 0, 'ew', 'false', 0, 'choice', 'on', '2024-11-07 23:26:04', '2024-11-07 23:26:04'),
(112, 34, 1, 26, 63, 0, '2', 'true', 0, 'essay', 'on', '2024-11-07 23:49:16', '2024-11-07 23:49:16'),
(113, 34, 1, 26, 62, 0, '1', 'false', 0, 'choice', 'on', '2024-11-08 00:08:26', '2024-11-08 00:08:26'),
(114, 34, 1, 26, 62, 0, '2', 'true', 0, 'choice', 'on', '2024-11-08 00:08:26', '2024-11-08 00:08:26'),
(117, 34, 1, 27, 66, 0, 'Tôi đã hiểu rõ và đồng ý với Quy định bảo lưu', 'true', 0, 'choice', 'on', '2024-11-29 03:35:22', '2024-11-29 03:35:22');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_page`
--

CREATE TABLE `exercise_page` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT 0,
  `img` text DEFAULT NULL,
  `exercise_id` int(11) DEFAULT 0,
  `name` varchar(255) DEFAULT NULL,
  `des` text DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `status` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_page`
--

INSERT INTO `exercise_page` (`id`, `course_id`, `img`, `exercise_id`, `name`, `des`, `user_id`, `status`, `type`, `orderby`, `updated_at`, `created_at`) VALUES
(5, 4, 'lhh.jpg', 5, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 16:57:37', '2023-12-27 09:35:34'),
(6, 4, NULL, 6, 'Trang 1', NULL, 4, 'on', NULL, 1, '2023-12-27 10:27:59', '2023-12-27 10:27:59'),
(8, 4, NULL, 5, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 16:50:48', '2024-01-04 16:50:48'),
(9, 4, 'lhh-1.jpg', 11, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 18:02:22', '2024-01-04 18:02:22'),
(10, 4, 'dff.jpg', 11, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 18:03:46', '2024-01-04 18:03:46'),
(11, 4, 'lhh-2.jpg', 12, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 18:19:19', '2024-01-04 18:19:19'),
(12, 4, 't3.jpg', 12, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 18:22:53', '2024-01-04 18:22:53'),
(13, 4, 'lhh-3.jpg', 13, 'Phần 1: mở đầu', NULL, 4, 'on', NULL, 1, '2024-01-04 18:24:49', '2024-01-04 18:24:49'),
(14, 4, 't4.jpg', 13, 'Phần 2: Câu hỏi', NULL, 4, 'on', NULL, 2, '2024-01-04 18:25:21', '2024-01-04 18:25:21'),
(19, 34, NULL, 21, 'Cam kết học tập', 'Đây là câu hỏi BT1', 1, 'on', NULL, 1, '2024-11-05 16:15:57', '2024-11-05 03:08:55'),
(20, 34, NULL, 21, 'Tư duy nhân quả', NULL, 1, 'on', NULL, 2, '2024-11-05 16:16:05', '2024-11-05 15:44:20'),
(21, 35, NULL, 25, '12', NULL, 1, 'on', NULL, 1, '2024-11-07 22:31:30', '2024-11-07 22:31:30'),
(22, 35, NULL, 25, 'wqe', NULL, 1, 'on', NULL, 2, '2024-11-07 23:23:47', '2024-11-07 23:23:47'),
(23, 35, NULL, 25, 'qwqw', NULL, 1, 'on', NULL, 3, '2024-11-07 23:25:20', '2024-11-07 23:25:20'),
(24, 35, NULL, 25, '222', NULL, 1, 'on', NULL, 4, '2024-11-07 23:38:23', '2024-11-07 23:38:23'),
(25, 35, NULL, 25, '22', NULL, 1, 'on', NULL, 5, '2024-11-07 23:38:34', '2024-11-07 23:38:34'),
(26, 34, NULL, 32, '23', NULL, 1, 'on', NULL, 1, '2024-11-07 23:48:53', '2024-11-07 23:48:53'),
(27, 34, NULL, 36, '1', NULL, 1, 'on', NULL, 1, '2024-11-29 03:12:01', '2024-11-29 03:12:01');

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
  `point_true` varchar(255) DEFAULT '0',
  `question_type` varchar(255) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `des` text DEFAULT NULL,
  `question_des` longtext DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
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
(50, 34, 19, 1, 21, 0, '10', 'essay', 'Hãy viết ra 5 cam kết học tập và đồng hành với đồng đội suốt hành trình để chuyển hóa chính mình.', NULL, NULL, 'on', 'Tự luận', '2024-11-05 03:09:57', '2024-11-05 15:40:39'),
(51, 34, 19, 1, 21, 0, '10', 'essay', 'ĐỊNH HƯỚNG PHÁT TRIỂN CÁ NHÂN CỦA BẠN NHƯ THẾ NÀO?', NULL, 'Đối với bản thân:  Tôi nhận biết và thấu hiểu bản thân như thế nào? …….. Định hướng sự nghiệp:  Tôi muốn thay đổi bản thân như thế nào? …. Tôi thích làm công việc gì? ….  Những nguồn lực có sẵn của tôi và tôi sử dụng để giúp đỡ người khác là gì?  Những người mà tôi mong muốn giúp đỡ là ai? … Tôi giúp họ giải quyết vấn đề gì? … Các vai trò đối với gia đình:  Là một người cha/mẹ như thế nào? Là một người chồng/vợ như thế nào? Là con thì ra sao? L', 'on', 'Tự luận', '2024-11-05 03:10:19', '2024-11-05 15:42:12'),
(56, 34, 20, 1, 21, 0, NULL, 'essay', 'Bạn ứng dụng tư duy Nhân Quả như thế nào với bản thân, gia đình mình?', NULL, NULL, 'on', 'Tự luận', '2024-11-05 15:44:43', '2024-11-05 15:44:43'),
(57, 34, 20, 1, 21, 0, NULL, 'essay', 'Bạn hãy chia sẻ thêm ý kiến về công thức thành công, vì sao Thái độ lại quan trọng như vậy? Kiến thức chiếm 10% Kỹ năng chiếm 20% Thái độ chiếm 70%', NULL, NULL, 'on', 'Tự luận', '2024-11-05 15:45:07', '2024-11-05 15:45:07'),
(58, 34, 20, 1, 21, 0, NULL, 'essay', 'Anh chị hãy đúc kết ngắn gọn về những biến thể của luật Nhân Quả?', NULL, NULL, 'on', 'Tự luận', '2024-11-05 15:45:28', '2024-11-05 15:45:28'),
(60, 35, 21, 1, 25, 0, '34', 'essay', 'ban di', NULL, NULL, 'on', 'Tự luận', '2024-11-07 22:32:48', '2024-11-07 22:32:48'),
(61, 35, 23, 1, 25, 0, NULL, 'choice', 'wqewq', NULL, 'ewq', 'on', 'Trắc nghiệm', '2024-11-07 23:25:57', '2024-11-07 23:25:57'),
(62, 34, 26, 1, 32, 0, NULL, 'choice', 'fdsaf dsafda f', NULL, NULL, 'on', 'Trắc nghiệm', '2024-11-07 23:49:00', '2024-11-07 23:49:00'),
(63, 34, 26, 1, 32, 0, NULL, 'essay', 'fsdfd', '12', NULL, 'on', 'Tự luận', '2024-11-07 23:49:13', '2024-11-07 23:49:13'),
(64, 34, 26, 1, 32, 0, NULL, 'file', '32132', '21321', NULL, 'on', 'Tài liệu', '2024-11-08 00:08:11', '2024-11-08 00:08:11'),
(65, 34, 27, 1, 36, 0, NULL, 'essay', 'Hãy chia sẻ với mình bạn đang gặp khó khăn gì nhé?', NULL, NULL, 'on', 'Tự luận', '2024-11-29 03:12:27', '2024-11-29 03:12:27'),
(66, 34, 27, 1, 36, 0, NULL, 'choice', 'Bạn đã hiểu rõ quy định bảo lưu của lớp chưa?', '1. Thời hạn nhận form đăng ký bảo lưu: 23h59\' ngày 22/10/2024, BTC không tiếp nhận form đăng ký bảo lưu sau thời điểm này\n2. Chỉ được bảo lưu 1 lần và phải nhập học khóa Đọc vị K16S. Nếu không tham gia khóa học tiếp theo thì BTC sẽ xóa tên khỏi danh sách.\n3. Ban tổ chức không tiếp nhận form đăng ký bảo lưu của những người đã từng bảo lưu lớp Đọc vị bất kỳ ai trước đây.\nLưu ý: Nhớ nhấp vào đường link nhóm zalo của Khóa Đọc vị K16S sau khi điền form thông tin này để cập nhật thông tin của lớp và nhập học kịp thời!', NULL, 'on', 'Trắc nghiệm', '2024-11-29 03:12:49', '2024-11-29 03:12:49'),
(67, 34, 27, 1, 36, 0, NULL, 'essay', 'ưewew', NULL, NULL, 'on', 'Tự luận', '2024-11-29 03:13:50', '2024-11-29 03:13:50'),
(68, 34, 27, 1, 36, 0, NULL, 'essay', '212', NULL, NULL, 'on', 'Tự luận', '2024-11-29 03:15:26', '2024-11-29 03:15:26');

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
  `file_size` varchar(255) DEFAULT NULL,
  `result` longtext DEFAULT NULL,
  `right_answer` longtext DEFAULT NULL,
  `right_answer_id` longtext DEFAULT NULL,
  `question_type` text DEFAULT NULL,
  `exercise_id` int(11) NOT NULL DEFAULT 0,
  `lesson_id` int(11) DEFAULT 0,
  `type` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_result`
--

INSERT INTO `exercise_result` (`id`, `course_id`, `user_id`, `page_id`, `question_id`, `file_size`, `result`, `right_answer`, `right_answer_id`, `question_type`, `exercise_id`, `lesson_id`, `type`, `status`, `created_at`, `updated_at`) VALUES
(51, 34, 1, 27, 66, NULL, '117', 'true', '[117]', 'choice', 36, NULL, 'choice', 'on', '2024-11-29 03:36:56', '2024-11-29 03:36:56'),
(52, 34, 1, 27, 67, NULL, '23432222wew21212', 'false', '', 'essay', 36, NULL, 'bao_luu', 'on', '2024-11-29 03:41:02', '2024-11-29 04:12:07'),
(53, 34, 1, 27, 65, NULL, 'dsad', 'false', '', 'essay', 36, NULL, 'bao_luu', 'on', '2024-11-29 03:42:33', '2024-11-29 03:42:33'),
(54, 34, 1, 27, 68, NULL, '3223wwww', 'false', '', 'essay', 36, NULL, 'bao_luu', 'on', '2024-11-29 04:09:08', '2024-11-29 04:11:26');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_type`
--

CREATE TABLE `exercise_type` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `theo_lo_trinh` varchar(10) DEFAULT 'on',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_type`
--

INSERT INTO `exercise_type` (`id`, `name`, `url`, `status`, `theo_lo_trinh`, `created_at`, `updated_at`) VALUES
(1, 'Bài tập', 'exercise', 'on', 'on', '2024-11-08 04:31:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gift`
--

CREATE TABLE `gift` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gift`
--

INSERT INTO `gift` (`id`, `name`, `user_id`, `img`, `status`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Bút chì', '1', 'Pencils_hb.jpg', 'on', NULL, '2024-05-04 03:56:23', '2024-09-27 09:43:20'),
(2, 'Cặp sách', '1', NULL, 'on', NULL, '2024-05-04 03:56:30', '2024-05-04 03:56:30');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `heart_comment`
--

INSERT INTO `heart_comment` (`id`, `user_id`, `comment_id`, `video_id`, `created_at`, `updated_at`) VALUES
(1, 5, 12, 17, '2023-12-29 04:16:45', '2023-12-29 04:16:45');

-- --------------------------------------------------------

--
-- Table structure for table `huyen`
--

CREATE TABLE `huyen` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `tinh_id` int(11) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'on',
  `type` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `tel` varchar(255) DEFAULT NULL,
  `tel_2` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `note` longtext DEFAULT NULL,
  `orderby` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `huyen`
--

INSERT INTO `huyen` (`id`, `name`, `url`, `tinh_id`, `code`, `status`, `type`, `address`, `tel`, `tel_2`, `website`, `email`, `note`, `orderby`, `updated_at`, `created_at`) VALUES
(1, 'A Lưới', 'a-luoi', 57, 'AL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(2, 'An Biên', 'an-bien', 33, 'AB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(3, 'An Dương', 'an-duong', 26, 'AD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(4, 'An Khê', 'an-khe', 21, 'AK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(5, 'An Lão', 'an-lao', 8, 'AL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(6, 'An Minh', 'an-minh', 33, 'AM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(7, 'An Nhơn', 'an-nhon', 8, 'AN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(8, 'An Phú', NULL, 1, 'AP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:39:05', '2023-05-13 18:19:47'),
(9, 'Anh Sơn', 'anh-son', 41, 'AS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(10, 'Ayun Pa', 'ayun-pa', 21, 'AP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(11, 'Ân Thi', 'an-thi', 31, 'ÂT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(12, 'Ba Bể', 'ba-be', 3, 'BB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(13, 'Ba Chẽ', 'ba-che', 49, 'BC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(14, 'Ba Đình', NULL, 27, 'BD', 'on', NULL, 'ew', 'ew', 'ewr', 'ưer', 'we@fsdf.sdf', NULL, 1, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(15, 'Ba Đồn', NULL, 46, 'BD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:14:40', '2023-05-13 18:19:47'),
(16, 'Ba Tơ', 'ba-to', 48, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(17, 'Ba Tri', 'ba-tri', 7, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(18, 'Ba Vì', 'ba-vi', 27, 'BV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(19, 'Bà Rịa', 'ba-ria', 6, 'BR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(20, 'Bá Thước', 'ba-thuoc', 56, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(21, 'Bác Ái', 'bac-ai', 43, 'BÁ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(22, 'TP Bạc Liêu', 'tp-bac-lieu', 4, 'TBL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(23, 'Bạch Long Vĩ', 'bach-long-vi', 26, 'BLV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(24, 'Bạch Thông', 'bach-thong', 3, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(25, 'Bảo Lạc', 'bao-lac', 14, 'BL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(26, 'Bảo Lâm', 'bao-lam', 36, 'BL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(27, 'Bảo Lộc', 'bao-loc', 36, 'BLO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(28, 'Bảo Thắng', 'bao-thang', 38, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(29, 'Bảo Yên', 'bao-yen', 38, 'BY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(30, 'Bát Xát', 'bat-xat', 38, 'BX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(31, 'Bàu Bàng', 'bau-bang', 9, 'BB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(32, 'Bắc Bình', 'bac-binh', 11, 'BB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(33, 'TP Bắc Giang', 'tp-bac-giang', 2, 'TBG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(34, 'Bắc Hà', 'bac-ha', 38, 'BH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(35, 'TP Bắc Kạn', 'tp-bac-kan', 3, 'TBK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(36, 'Bắc Mê', 'bac-me', 22, 'BM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(37, 'TP Bắc Ninh', 'tp-bac-ninh', 5, 'TBN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(38, 'Bắc Quang', 'bac-quang', 22, 'BQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(39, 'Bắc Sơn', 'bac-son', 37, 'BS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(40, 'Bắc Tân Uyên', 'bac-tan-uyen', 9, 'BTU', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(41, 'Bắc Trà My', 'bac-tra-my', 47, 'BTM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(42, 'Bắc Từ Liêm', 'bac-tu-liem', 27, 'BTL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(43, 'Bắc Yên', 'bac-yen', 52, 'BY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(44, 'Bến Cát', 'ben-cat', 9, 'BC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(45, 'Bến Cầu', 'ben-cau', 53, 'BC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(46, 'Bến Lức', 'ben-luc', 39, 'BL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(47, 'TP Bến Tre', 'tp-ben-tre', 7, 'TBT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(48, 'Biên Hòa', 'bien-hoa', 19, 'BH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(49, 'Bỉm Sơn', 'bim-son', 56, 'BS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(50, 'Bình Chánh', 'binh-chanh', 30, 'BC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(51, 'Bình Đại', NULL, 7, 'BD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:03:53', '2023-05-13 18:19:47'),
(52, 'Bình Gia', 'binh-gia', 37, 'BG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(53, 'Bình Giang', 'binh-giang', 25, 'BG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(54, 'Bình Liêu', 'binh-lieu', 49, 'BL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(55, 'Bình Long', 'binh-long', 10, 'BL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(56, 'Bình Lục', 'binh-luc', 23, 'BL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(57, 'Bình Minh', 'binh-minh', 61, 'BM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(58, 'Bình Sơn', 'binh-son', 48, 'BS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(59, 'Bình Tân', 'binh-tan', 61, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(60, 'Bình Thạnh', 'binh-thanh', 30, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(61, 'Bình Thủy', 'binh-thuy', 13, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(62, 'Bình Xuyên', 'binh-xuyen', 62, 'BX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:47'),
(63, 'Bố Trạch', 'bo-trach', 46, 'BT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(64, 'Bù Đăng', 'bu-dang', 10, 'BD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(65, 'Bù Đốp', 'bu-dop', 10, 'BDO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(66, 'Bù Gia Mập', 'bu-gia-map', 10, 'BGM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(67, 'Buôn Đôn', 'buon-don', 16, 'BD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(68, 'Buôn Hồ', 'buon-ho', 16, 'BH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(69, 'Buôn Ma Thuột', 'buon-ma-thuot', 16, 'BMT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(70, 'TP Cà Mau', 'tp-ca-mau', 12, 'TCM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(71, 'Cai Lậy', 'cai-lay', 58, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(72, 'Cái Bè', 'cai-be', 58, 'CB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(73, 'Cái Nước', 'cai-nuoc', 12, 'CN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(74, 'Cái Răng', 'cai-rang', 13, 'CR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(75, 'Cam Lâm', 'cam-lam', 32, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(76, 'Cam Lộ', 'cam-lo', 50, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(77, 'Cam Ranh', 'cam-ranh', 32, 'CR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(78, 'Can Lộc', 'can-loc', 24, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(79, 'Càng Long', 'cang-long', 59, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(80, 'TP Cao Bằng', 'tp-cao-bang', 14, 'TCB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(81, 'Cao Lãnh', 'cao-lanh', 20, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(82, 'Cao Lộc', 'cao-loc', 37, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(83, 'Cao Phong', 'cao-phong', 29, 'CP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(84, 'Cát Hải', 'cat-hai', 26, 'CH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(85, 'Cát Tiên', 'cat-tien', 36, 'CT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(86, 'Cẩm Giàng', 'cam-giang', 25, 'CG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(87, 'Cẩm Khê', 'cam-khe', 44, 'CK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(88, 'Cẩm Lệ', 'cam-le', 15, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(89, 'Cẩm Mỹ', 'cam-my', 19, 'CM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(90, 'Cẩm Phả', 'cam-pha', 49, 'CP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(91, 'Cẩm Thủy', 'cam-thuy', 56, 'CT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(92, 'Cẩm Xuyên', 'cam-xuyen', 24, 'CX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(93, 'Cần Đước', NULL, 39, 'CD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:12:37', '2023-05-13 18:19:47'),
(94, 'Cần Giờ', 'can-gio', 30, 'CG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(95, 'Cần Giuộc', 'can-giuoc', 39, 'CG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(96, 'Cầu Giấy', 'cau-giay', 27, 'CG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(97, 'Cầu Kè', 'cau-ke', 59, 'CK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(98, 'Cầu Ngang', 'cau-ngang', 59, 'CN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(99, 'Châu Đốc', NULL, 1, 'CD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:02:47', '2023-05-13 18:19:47'),
(100, 'Châu Đức', NULL, 6, 'CD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:46:45', '2023-05-13 18:19:47'),
(101, 'Châu Phú', 'chau-phu', 1, 'CP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(102, 'Châu Thành', 'chau-thanh', 59, 'CT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(103, 'Châu Thành A', 'chau-thanh-a', 28, 'CTA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(104, 'Chi Lăng', 'chi-lang', 37, 'CLA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(105, 'Chí Linh', 'chi-linh', 25, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(106, 'Chiêm Hóa', 'chiem-hoa', 60, 'CH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(107, 'Chợ Đồn', 'cho-don', 3, 'CD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(108, 'Chợ Gạo', 'cho-gao', 58, 'CG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(109, 'Chợ Lách', 'cho-lach', 7, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(110, 'Chợ Mới', 'cho-moi', 1, 'CM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(111, 'Chơn Thành', 'chon-thanh', 10, 'CT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(112, 'Chư Păh', 'chu-pah', 21, 'CP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(113, 'Chư Prông', 'chu-prong', 21, 'CPR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(114, 'Chư Pưh', 'chu-puh', 21, 'CPU', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(115, 'Chư Sê', 'chu-se', 21, 'CS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(116, 'Chương Mỹ', 'chuong-my', 27, 'CM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(117, 'Con Cuông', 'con-cuong', 41, 'CC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(118, 'Cô Tô', 'co-to', 49, 'CT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(119, 'Côn Đảo', 'con-dao', 6, 'CDA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(120, 'Cồn Cỏ', 'con-co', 50, 'CC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(121, 'Cờ Đỏ', NULL, 13, 'CD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:04:52', '2023-05-13 18:19:47'),
(122, 'Cù Lao Dung', 'cu-lao-dung', 51, 'CLD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(123, 'Củ Chi', 'cu-chi', 30, 'CC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(124, 'Cư Kuin', 'cu-kuin', 16, 'CK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(125, 'Cư Jút', 'cu-jut', 17, 'CJ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(126, 'Cư M\'gar', 'cu-mgar', 16, 'CM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(127, 'Cửa Lò', 'cua-lo', 41, 'CL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(128, 'Dầu Tiếng', 'dau-tieng', 9, 'DT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(129, 'Di Linh', 'di-linh', 36, 'DL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(130, 'Dĩ An', 'di-an', 9, 'DA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(131, 'Diên Khánh', 'dien-khanh', 32, 'DK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(132, 'Diễn Châu', 'dien-chau', 41, 'DC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(133, 'Duy Tiên', 'duy-tien', 23, 'DT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(134, 'Duy Xuyên', 'duy-xuyen', 47, 'DX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(135, 'Duyên Hải', 'duyen-hai', 59, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(136, 'Dương Kinh', 'duong-kinh', 26, 'DK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(137, 'Dương Minh Châu', 'duong-minh-chau', 53, 'DMC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(138, 'Đa Krông', NULL, 50, 'DK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:16:29', '2023-05-13 18:19:47'),
(139, 'Đà Bắc', NULL, 29, 'DB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:54:02', '2023-05-13 18:19:47'),
(140, 'Đà Lạt', NULL, 36, 'DLA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:11:20', '2023-05-13 18:19:47'),
(141, 'Đạ Huoai', NULL, 36, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:10:55', '2023-05-13 18:19:47'),
(142, 'Đạ Tẻh', NULL, 36, 'DT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:11:04', '2023-05-13 18:19:47'),
(143, 'Đại Lộc', NULL, 47, 'DL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:15:04', '2023-05-13 18:19:47'),
(144, 'Đại Từ', NULL, 55, 'DT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:17:47', '2023-05-13 18:19:47'),
(145, 'Đắk Đoa', NULL, 21, 'DD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:07:08', '2023-05-13 18:19:47'),
(146, 'Đak Pơ', NULL, 21, 'DP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:07:15', '2023-05-13 18:19:47'),
(147, 'Đan Phượng', NULL, 27, 'DP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(148, 'Đắk Glei', NULL, 34, 'DG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:10:06', '2023-05-13 18:19:47'),
(149, 'Đắk Glong', NULL, 17, 'DG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:05:48', '2023-05-13 18:19:47'),
(150, 'Đắk Hà', NULL, 34, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:10:13', '2023-05-13 18:19:47'),
(151, 'Đắk Mil', NULL, 17, 'DM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:05:53', '2023-05-13 18:19:47'),
(152, 'Đắk R\'lấp', NULL, 17, 'DR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:06:00', '2023-05-13 18:19:47'),
(153, 'Đắk Song', NULL, 17, 'DS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:06:05', '2023-05-13 18:19:47'),
(154, 'Đắk Tô', NULL, 34, 'DT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:10:23', '2023-05-13 18:19:47'),
(155, 'Đầm Dơi', NULL, 12, 'DD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:04:43', '2023-05-13 18:19:47'),
(156, 'Đầm Hà', NULL, 49, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:16:07', '2023-05-13 18:19:47'),
(157, 'Đam Rông', NULL, 36, 'DR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:11:31', '2023-05-13 18:19:47'),
(158, 'Đất Đỏ', NULL, 6, 'DD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:46:52', '2023-05-13 18:19:47'),
(159, 'Điện Bàn', NULL, 47, 'DB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:15:14', '2023-05-13 18:19:47'),
(160, 'TP Điện Biên', NULL, 18, 'TDB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:06:23', '2023-05-13 18:19:47'),
(161, 'Điện Biên Đông', NULL, 18, 'DBD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:06:30', '2023-05-13 18:19:47'),
(162, 'Điện Biên Phủ', NULL, 18, 'DBP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:06:36', '2023-05-13 18:19:47'),
(163, 'Đình Lập', NULL, 37, 'DL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:12:04', '2023-05-13 18:19:47'),
(164, 'Định Hóa', NULL, 55, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:47:43', '2023-05-13 18:19:47'),
(165, 'Định Quán', NULL, 19, 'DQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:06:49', '2023-05-13 18:19:47'),
(166, 'Đoan Hùng', NULL, 44, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:14:03', '2023-05-13 18:19:47'),
(167, 'Đô Lương', NULL, 41, 'DL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:13:27', '2023-05-13 18:19:47'),
(168, 'Đồ Sơn', NULL, 26, 'DS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:08:26', '2023-05-13 18:19:47'),
(169, 'Đông Anh', NULL, 27, 'DA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(170, 'Đông Giang', NULL, 47, 'DG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:15:21', '2023-05-13 18:19:47'),
(171, 'Đông Hà', NULL, 50, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:16:38', '2023-05-13 18:19:47'),
(172, 'Đông Hải', NULL, 4, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:03:22', '2023-05-13 18:19:47'),
(173, 'Đông Hòa', NULL, 45, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:14:19', '2023-05-13 18:19:47'),
(174, 'Đông Hưng', NULL, 54, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:17:33', '2023-05-13 18:19:47'),
(175, 'Đông Sơn', NULL, 56, 'DS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:55:17', '2023-05-13 18:19:47'),
(176, 'Đông Triều', NULL, 49, 'DT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:16:15', '2023-05-13 18:19:47'),
(177, 'Đồng Hới', NULL, 46, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:14:48', '2023-05-13 18:19:47'),
(178, 'Đồng Hỷ', NULL, 55, 'DHY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:47:36', '2023-05-13 18:19:47'),
(179, 'Đồng Phú', NULL, 10, 'DP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:04:18', '2023-05-13 18:19:47'),
(180, 'Đồng Văn', NULL, 22, 'DV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:07:49', '2023-05-13 18:19:47'),
(181, 'Đồng Xoài', NULL, 10, 'DX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:04:25', '2023-05-13 18:19:47'),
(182, 'Đồng Xuân', NULL, 45, 'DX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:14:26', '2023-05-13 18:19:47'),
(183, 'Đống Đa', NULL, 27, 'DD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(184, 'Đơn Dương', NULL, 36, 'DD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:48:28', '2023-05-13 18:19:47'),
(185, 'Đức Cơ', NULL, 21, 'DC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:07:21', '2023-05-13 18:19:47'),
(186, 'Đức Hòa', NULL, 39, 'DH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:59:43', '2023-05-13 18:19:47'),
(187, 'Đức Huệ', NULL, 39, 'DHU', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:59:38', '2023-05-13 18:19:47'),
(188, 'Đức Linh', NULL, 11, 'DL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:04:34', '2023-05-13 18:19:47'),
(189, 'Đức Phổ', NULL, 48, 'DP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:58:32', '2023-05-13 18:19:47'),
(190, 'Đức Thọ', NULL, 24, 'DT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:08:08', '2023-05-13 18:19:47'),
(191, 'Đức Trọng', NULL, 36, 'DTR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:48:13', '2023-05-13 18:19:47'),
(192, 'Ea H\'leo', 'ea-hleo', 16, 'EH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(193, 'Ea Kar', 'ea-kar', 16, 'EK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(194, 'Ea Súp', 'ea-sup', 16, 'ES', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(195, 'Gia Bình', 'gia-binh', 5, 'GB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(196, 'Gia Lâm', 'gia-lam', 27, 'GL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 22, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(197, 'Gia Lộc', 'gia-loc', 25, 'GL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(198, 'Gia Nghĩa', 'gia-nghia', 17, 'GN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(199, 'Gia Viễn', 'gia-vien', 42, 'GV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(200, 'Giá Rai', 'gia-rai', 4, 'GR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(201, 'Giang Thành', 'giang-thanh', 33, 'GT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(202, 'Giao Thủy', 'giao-thuy', 40, 'GT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(203, 'Gio Linh', 'gio-linh', 50, 'GL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(204, 'Giồng Riềng', 'giong-rieng', 33, 'GR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(205, 'Giồng Trôm', 'giong-trom', 7, 'GT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(206, 'Gò Công', 'go-cong', 58, 'GC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(207, 'Gò Công Đông', NULL, 58, 'GCD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:18:47', '2023-05-13 18:19:47'),
(208, 'Gò Công Tây', 'go-cong-tay', 58, 'GCT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(209, 'Gò Dầu', 'go-dau', 53, 'GD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(210, 'Gò Quao', 'go-quao', 33, 'GQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(211, 'Gò Vấp', 'go-vap', 30, 'GV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(212, 'Hà Đông', NULL, 27, 'HD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 23, '2023-05-10 09:28:37', '2023-05-13 18:19:47'),
(213, 'TP Hà Giang', 'tp-ha-giang', 22, 'THG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(214, 'Hà Quảng', 'ha-quang', 14, 'HQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(215, 'Hà Tiên', 'ha-tien', 33, 'HT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(216, 'TP Hà Tĩnh', 'tp-ha-tinh', 24, 'THT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(217, 'Hà Trung', 'ha-trung', 56, 'HT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(218, 'Hạ Hòa', 'ha-hoa', 44, 'HH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(219, 'Hạ Lang', 'ha-lang', 14, 'HL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(220, 'Hạ Long', 'ha-long', 49, 'HL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(221, 'Hai Bà Trưng', 'hai-ba-trung', 27, 'HBT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 25, '2023-05-10 09:28:37', '2023-05-13 18:19:47'),
(222, 'Hải An', 'hai-an', 26, 'HA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(223, 'Hải Châu', 'hai-chau', 15, 'HC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(224, 'TP Hải Dương', 'tp-hai-duong', 25, 'THD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(225, 'Hải Hà', 'hai-ha', 49, 'HH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(226, 'Hải Hậu', 'hai-hau', 40, 'HH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(227, 'Hải Lăng', 'hai-lang', 50, 'HL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(228, 'Hàm Tân', 'ham-tan', 11, 'HT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(229, 'Hàm Thuận Bắc', 'ham-thuan-bac', 11, 'HTB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(230, 'Hàm Thuận Nam', 'ham-thuan-nam', 11, 'HTN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(231, 'Hàm Yên', 'ham-yen', 60, 'HY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(232, 'Hậu Lộc', 'hau-loc', 56, 'HL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(233, 'Hiệp Đức', NULL, 47, 'HD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:15:31', '2023-05-13 18:19:47'),
(234, 'Hiệp Hòa', 'hiep-hoa', 2, 'HH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(235, 'Hoa Lư', 'hoa-lu', 42, 'HL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(236, 'Hòa An', 'hoa-an', 14, 'HA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(237, 'TP Hoà Bình', 'tp-hoa-binh', 29, 'THB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(238, 'Hòa Thành', 'hoa-thanh', 53, 'HT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(239, 'Hòa Vang', 'hoa-vang', 15, 'HV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(240, 'Hoài Ân', 'hoai-an', 8, 'HÂ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(241, 'Hoài Đức', NULL, 27, 'HDU', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, '2023-05-10 09:28:37', '2023-05-13 18:19:47'),
(242, 'Hoài Nhơn', 'hoai-nhon', 8, 'HN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(243, 'Hoàn Kiếm', 'hoan-kiem', 27, 'HK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 28, '2023-05-10 09:28:37', '2023-05-13 18:19:47'),
(244, 'Hoàng Mai', 'hoang-mai', 41, 'HM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(245, 'Hoàng Sa', 'hoang-sa', 15, 'HS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(246, 'Hoàng Su Phì', 'hoang-su-phi', 22, 'HSP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(247, 'Hoằng Hóa', 'hoang-hoa', 56, 'HH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(248, 'Hóc Môn', 'hoc-mon', 30, 'HM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(249, 'Hòn Đất', NULL, 33, 'HD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:09:52', '2023-05-13 18:19:47'),
(250, 'Hớn Quản', 'hon-quan', 10, 'HQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(251, 'Hội An', 'hoi-an', 47, 'HA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(252, 'Hồng Bàng', 'hong-bang', 26, 'HB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(253, 'Hồng Dân', 'hong-dan', 4, 'HD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(254, 'Hồng Lĩnh', 'hong-linh', 24, 'HL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(255, 'Hồng Ngự', 'hong-ngu', 20, 'HN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(256, 'Huế', 'hue', 57, 'H', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(257, 'Hưng Hà', 'hung-ha', 54, 'HH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(258, 'Hưng Nguyên', 'hung-nguyen', 41, 'HN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(259, 'TP Hưng Yên', 'tp-hung-yen', 31, 'THY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(260, 'Hương Khê', 'huong-khe', 24, 'HK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(261, 'Hương Sơn', 'huong-son', 24, 'HS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(262, 'Hương Thủy', 'huong-thuy', 57, 'HT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(263, 'Hương Trà', 'huong-tra', 57, 'HT1', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(264, 'Hướng Hóa', 'huong-hoa', 50, 'HH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(265, 'Hữu Lũng', 'huu-lung', 37, 'HL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(266, 'Ia Grai', 'ia-grai', 21, 'IG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(267, 'Ia H\'Drai', 'ia-hdrai', 34, 'IH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(268, 'Ia Pa', 'ia-pa', 21, 'IP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(269, 'K\'Bang', 'kbang', 21, 'K', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(270, 'Kế Sách', 'ke-sach', 51, 'KS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(271, 'Khánh Sơn', 'khanh-son', 32, 'KS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(272, 'Khánh Vĩnh', 'khanh-vinh', 32, 'KV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(273, 'Khoái Châu', 'khoai-chau', 31, 'KC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(274, 'Kiên Hải', 'kien-hai', 33, 'KH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(275, 'Kiên Lương', 'kien-luong', 33, 'KL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(276, 'Kiến An', 'kien-an', 26, 'KA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(277, 'Kiến Thụy', 'kien-thuy', 26, 'KT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(278, 'Kiến Xương', 'kien-xuong', 54, 'KX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(279, 'Kiến Tường', 'kien-tuong', 39, 'KT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(280, 'Kim Bảng', 'kim-bang', 23, 'KB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(281, 'Kim Bôi', 'kim-boi', 29, 'KB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(282, 'Kim Động', NULL, 31, 'KD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:09:16', '2023-05-13 18:19:47'),
(283, 'Kim Sơn', 'kim-son', 42, 'KS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(284, 'Kim Thành', 'kim-thanh', 25, 'KT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(285, 'Kinh Môn', 'kinh-mon', 25, 'KM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(286, 'Kon Plông', 'kon-plong', 34, 'KP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(287, 'Kon Rẫy', 'kon-ray', 34, 'KR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(288, 'TP Kon Tum', 'tp-kon-tum', 34, 'TKT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(289, 'Kông Chro', 'kong-chro', 21, 'KC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(290, 'Krông Ana', 'krong-ana', 16, 'KA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(291, 'Krông Bông', 'krong-bong', 16, 'KB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(292, 'Krông Búk', 'krong-buk', 16, 'KB1', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(293, 'Krông Năng', 'krong-nang', 16, 'KN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(294, 'Krông Nô', 'krong-no', 17, 'KN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(295, 'Krông Pa', 'krong-pa', 21, 'KP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(296, 'Krông Pắk', 'krong-pak', 16, 'KP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(297, 'Kỳ Anh', 'ky-anh', 24, 'KA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(298, 'Kỳ Sơn', 'ky-son', 41, 'KS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(299, 'La Gi', 'la-gi', 11, 'LG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(300, 'Lạc Dương', 'lac-duong', 36, 'LD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(301, 'Lạc Sơn', 'lac-son', 29, 'LS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(302, 'Lạc Thủy', 'lac-thuy', 29, 'LT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(303, 'TP Lai Châu', 'tp-lai-chau', 35, 'TLC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(304, 'Lai Vung', 'lai-vung', 20, 'LV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(305, 'Lang Chánh', 'lang-chanh', 56, 'LC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(306, 'Lạng Giang', 'lang-giang', 2, 'LG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(307, 'TP Lạng Sơn', 'tp-lang-son', 37, 'TLS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(308, 'TP Lào Cai', 'tp-lao-cai', 38, 'TLC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(309, 'Lắk', 'lak', 16, 'L', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(310, 'Lâm Bình', 'lam-binh', 60, 'LB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(311, 'Lâm Hà', 'lam-ha', 36, 'LH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(312, 'Lâm Thao', 'lam-thao', 44, 'LT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(313, 'Lấp Vò', NULL, 20, 'LVO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:52:11', '2023-05-13 18:19:47'),
(314, 'Lập Thạch', 'lap-thach', 62, 'LT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:47'),
(315, 'Lê Chân', 'le-chan', 26, 'LC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(316, 'Lệ Thủy', 'le-thuy', 46, 'LT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(317, 'Liên Chiểu', 'lien-chieu', 15, 'LC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(318, 'Long Biên', 'long-bien', 27, 'LB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(319, 'Long Điền', NULL, 6, 'LD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:46:37', '2023-05-13 18:19:47'),
(320, 'Long Hồ', 'long-ho', 61, 'LH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(321, 'Long Khánh', 'long-khanh', 19, 'LK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(322, 'Long Mỹ', 'long-my', 28, 'LM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(323, 'Long Phú', 'long-phu', 51, 'LP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(324, 'Long Thành', 'long-thanh', 19, 'LT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(325, 'Long Xuyên', 'long-xuyen', 1, 'LX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(326, 'Lộc Bình', 'loc-binh', 37, 'LB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(327, 'Lộc Hà', 'loc-ha', 24, 'LH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(328, 'Lộc Ninh', 'loc-ninh', 10, 'LN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(329, 'Lục Nam', 'luc-nam', 2, 'LN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(330, 'Lục Ngạn', NULL, 2, 'LNG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:52:43', '2023-05-13 18:19:47'),
(331, 'Lục Yên', 'luc-yen', 63, 'LY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:47'),
(332, 'Lương Sơn', NULL, 29, 'LSO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:53:53', '2023-05-13 18:19:47'),
(333, 'Lương Tài', 'luong-tai', 5, 'LT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(334, 'Lý Nhân', 'ly-nhan', 23, 'LN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(335, 'Lý Sơn', 'ly-son', 48, 'LS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(336, 'Mai Châu', 'mai-chau', 29, 'MC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(337, 'Mai Sơn', 'mai-son', 52, 'MS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(338, 'Mang Thít', 'mang-thit', 61, 'MT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(339, 'Mang Yang', 'mang-yang', 21, 'MY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(340, 'M\'Đrăk', NULL, 16, 'MD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:05:24', '2023-05-13 18:19:47'),
(341, 'Mèo Vạc', 'meo-vac', 22, 'MV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(342, 'Mê Linh', 'me-linh', 27, 'ML', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 11, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(343, 'Minh Hóa', 'minh-hoa', 46, 'MH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(344, 'Minh Long', 'minh-long', 48, 'ML', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(345, 'Mỏ Cày Bắc', 'mo-cay-bac', 7, 'MCB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(346, 'Mỏ Cày Nam', 'mo-cay-nam', 7, 'MCN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(347, 'Móng Cái', 'mong-cai', 49, 'MC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(348, 'Mộ Đức', NULL, 48, 'MD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:15:46', '2023-05-13 18:19:47'),
(349, 'Mộc Châu', 'moc-chau', 52, 'MC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(350, 'Mộc Hóa', 'moc-hoa', 39, 'MH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(351, 'Mù Cang Chải', 'mu-cang-chai', 63, 'MCC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:47'),
(352, 'Mường Ảng', 'muong-ang', 18, 'MẢ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(353, 'Mường Chà', 'muong-cha', 18, 'MC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(354, 'Mường Khương', 'muong-khuong', 38, 'MK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(355, 'Mường La', 'muong-la', 52, 'ML', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(356, 'Mường Lát', 'muong-lat', 56, 'ML', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(357, 'Mường Lay', 'muong-lay', 18, 'ML', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(358, 'Mường Nhé', 'muong-nhe', 18, 'MN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(359, 'Mường Tè', 'muong-te', 35, 'MT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(360, 'Mỹ Đức', NULL, 27, 'MD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 13, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(361, 'Mỹ Hào', 'my-hao', 31, 'MH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(362, 'Mỹ Lộc', 'my-loc', 40, 'ML', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47');
INSERT INTO `huyen` (`id`, `name`, `url`, `tinh_id`, `code`, `status`, `type`, `address`, `tel`, `tel_2`, `website`, `email`, `note`, `orderby`, `updated_at`, `created_at`) VALUES
(363, 'Mỹ Tho', 'my-tho', 58, 'MT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(364, 'Mỹ Tú', 'my-tu', 51, 'MT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(365, 'Mỹ Xuyên', 'my-xuyen', 51, 'MX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(366, 'Na Hang', 'na-hang', 60, 'NH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(367, 'Na Rì', 'na-ri', 3, 'NR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(368, 'Nam Đàn', NULL, 41, 'ND', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:56:01', '2023-05-13 18:19:47'),
(369, 'TP Nam Định', NULL, 40, 'TND', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:13:03', '2023-05-13 18:19:47'),
(370, 'Nam Đông', NULL, 57, 'ND', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:18:18', '2023-05-13 18:19:47'),
(371, 'Nam Giang', 'nam-giang', 47, 'NG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(372, 'Nam Sách', 'nam-sach', 25, 'NS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(373, 'Nam Trà My', 'nam-tra-my', 47, 'NTM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(374, 'Nam Trực', 'nam-truc', 40, 'NT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(375, 'Nam Từ Liêm', 'nam-tu-liem', 27, 'NTL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, '2023-05-10 09:28:36', '2023-05-13 18:19:47'),
(376, 'Năm Căn', 'nam-can', 12, 'NC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(377, 'Nậm Pồ', 'nam-po', 18, 'NP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(378, 'Nậm Nhùn', 'nam-nhun', 35, 'NN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(379, 'Nga Sơn', 'nga-son', 56, 'NS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(380, 'Ngã Bảy', 'nga-bay', 28, 'NB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(381, 'Ngã Năm', 'nga-nam', 51, 'NN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(382, 'Ngân Sơn', 'ngan-son', 3, 'NS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(383, 'Nghi Lộc', 'nghi-loc', 41, 'NL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(384, 'Nghi Sơn', NULL, 56, 'NSO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:55:04', '2023-05-13 18:19:47'),
(385, 'Nghi Xuân', 'nghi-xuan', 24, 'NX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(386, 'Nghĩa Đàn', NULL, 41, 'NDA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:55:51', '2023-05-13 18:19:47'),
(387, 'Nghĩa Hành', 'nghia-hanh', 48, 'NH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(388, 'Nghĩa Hưng', 'nghia-hung', 40, 'NH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(389, 'Nghĩa Lộ', 'nghia-lo', 63, 'NL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:47'),
(390, 'Ngọc Hiển', 'ngoc-hien', 12, 'NH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(391, 'Ngọc Hồi', 'ngoc-hoi', 34, 'NH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(392, 'Ngọc Lặc', 'ngoc-lac', 56, 'NL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(393, 'Ngô Quyền', 'ngo-quyen', 26, 'NQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(394, 'Ngũ Hành Sơn', 'ngu-hanh-son', 15, 'NHS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(395, 'Nguyên Bình', 'nguyen-binh', 14, 'NB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(396, 'Nha Trang', 'nha-trang', 32, 'NT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(397, 'Nhà Bè', 'nha-be', 30, 'NB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(398, 'Nho Quan', 'nho-quan', 42, 'NQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(399, 'Nhơn Trạch', 'nhon-trach', 19, 'NT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(400, 'Như Thanh', 'nhu-thanh', 56, 'NT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(401, 'Như Xuân', 'nhu-xuan', 56, 'NX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(402, 'TP Ninh Bình', 'tp-ninh-binh', 42, 'TNB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(403, 'Ninh Giang', 'ninh-giang', 25, 'NG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(404, 'Ninh Hải', 'ninh-hai', 43, 'NH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(405, 'Ninh Hòa', 'ninh-hoa', 32, 'NH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(406, 'Ninh Kiều', 'ninh-kieu', 13, 'NK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(407, 'Ninh Phước', 'ninh-phuoc', 43, 'NP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(408, 'Ninh Sơn', 'ninh-son', 43, 'NS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(409, 'Nông Cống', 'nong-cong', 56, 'NC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(410, 'Nông Sơn', 'nong-son', 47, 'NS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(411, 'Núi Thành', 'nui-thanh', 47, 'NT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(412, 'Ô Môn', 'o-mon', 13, 'ÔM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(413, 'Pác Nặm', 'pac-nam', 3, 'PN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(414, 'Phan Rang-Tháp Chàm', 'phan-rang-thap-cham', 43, 'PRC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(415, 'Phan Thiết', 'phan-thiet', 11, 'PT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(416, 'Phong Điền', NULL, 13, 'PD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:04:57', '2023-05-13 18:19:47'),
(417, 'Phong Thổ', 'phong-tho', 35, 'PT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(418, 'Phổ Yên', 'pho-yen', 55, 'PY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(419, 'Phú Bình', 'phu-binh', 55, 'PB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(420, 'Phú Giáo', 'phu-giao', 9, 'PG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(421, 'Phú Hòa', 'phu-hoa', 45, 'PH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(422, 'Phú Lộc', 'phu-loc', 57, 'PL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(423, 'Phú Lương', 'phu-luong', 55, 'PL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(424, 'Phú Mỹ', 'phu-my', 6, 'PM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(425, 'Phú Nhuận', 'phu-nhuan', 30, 'PN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(426, 'Phú Ninh', 'phu-ninh', 47, 'PN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(427, 'Phú Quý', 'phu-quy', 11, 'PQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(428, 'Phú Quốc', 'phu-quoc', 33, 'PQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(429, 'Phú Riềng', 'phu-rieng', 10, 'PR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(430, 'Phú Tân', 'phu-tan', 12, 'PT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:47'),
(431, 'Phú Thiện', 'phu-thien', 21, 'PT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:47'),
(432, 'TP Phú Thọ', 'tp-phu-tho', 44, 'TPT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:47'),
(433, 'Phú Vang', 'phu-vang', 57, 'PV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:47'),
(434, 'Phú Xuyên', 'phu-xuyen', 27, 'PX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 19, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(435, 'Phù Cát', 'phu-cat', 8, 'PC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(436, 'Phù Cừ', 'phu-cu', 31, 'PC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(437, 'Phù Mỹ', 'phu-my', 8, 'PM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(438, 'Phù Ninh', 'phu-ninh', 44, 'PN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(439, 'Phù Yên', 'phu-yen', 52, 'PY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(440, 'Phủ Lý', 'phu-ly', 23, 'PL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(441, 'Phúc Thọ', 'phuc-tho', 27, 'PT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 21, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(442, 'Phúc Yên', 'phuc-yen', 62, 'PY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(443, 'Phụng Hiệp', 'phung-hiep', 28, 'PH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(444, 'Phước Long', 'phuoc-long', 4, 'PL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(445, 'Phước Sơn', 'phuoc-son', 47, 'PS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(446, 'Pleiku', 'pleiku', 21, 'P', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(447, 'Quan Hóa', 'quan-hoa', 56, 'QH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(448, 'Quan Sơn', 'quan-son', 56, 'QS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(449, 'Quản Bạ', 'quan-ba', 22, 'QB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(450, 'Quang Bình', NULL, 22, 'QBI', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:56:46', '2023-05-13 18:19:48'),
(451, 'Quảng Điền', NULL, 57, 'QD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:18:25', '2023-05-13 18:19:48'),
(452, 'Quảng Hòa', 'quang-hoa', 14, 'QH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(453, 'TP Quảng Ngãi', 'tp-quang-ngai', 48, 'TQN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(454, 'Quảng Ninh', 'quang-ninh', 46, 'QN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(455, 'Quảng Trạch', 'quang-trach', 46, 'QT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(456, 'TP Quảng Trị', 'tp-quang-tri', 50, 'TQT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(457, 'Quảng Yên', 'quang-yen', 49, 'QY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(458, 'Quảng Xương', 'quang-xuong', 56, 'QX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(459, 'Quận 1', 'quan-1', 30, 'Q1', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(460, 'Quận 2', 'quan-2', 30, 'Q2', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(461, 'Quận 3', 'quan-3', 30, 'Q3', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(462, 'Quận 4', 'quan-4', 30, 'Q4', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(463, 'Quận 5', 'quan-5', 30, 'Q5', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(464, 'Quận 6', 'quan-6', 30, 'Q6', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(465, 'Quận 7', 'quan-7', 30, 'Q7', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(466, 'Quận 8', 'quan-8', 30, 'Q8', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(467, 'Quận 9', 'quan-9', 30, 'Q9', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(468, 'Quận 10', 'quan-10', 30, 'Q11', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(469, 'Quận 11', 'quan-11', 30, 'Q11', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(470, 'Quận 12', 'quan-12', 30, 'Q11', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(471, 'Quế Phong', 'que-phong', 41, 'QP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(472, 'Quế Sơn', 'que-son', 47, 'QS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(473, 'Quế Võ', 'que-vo', 5, 'QV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(474, 'Quy Nhơn', 'quy-nhon', 8, 'QN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(475, 'Quốc Oai', 'quoc-oai', 27, 'QO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 24, '2023-05-10 09:28:37', '2023-05-13 18:19:48'),
(476, 'Quỳ Châu', 'quy-chau', 41, 'QC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(477, 'Quỳ Hợp', 'quy-hop', 41, 'QH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(478, 'Quỳnh Lưu', 'quynh-luu', 41, 'QL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(479, 'Quỳnh Nhai', 'quynh-nhai', 52, 'QN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(480, 'Quỳnh Phụ', 'quynh-phu', 54, 'QP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(481, 'Rạch Giá', 'rach-gia', 33, 'RG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(482, 'Sa Đéc', NULL, 20, 'SD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:52:19', '2023-05-13 18:19:48'),
(483, 'Sa Pa', 'sa-pa', 38, 'SP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(484, 'Sa Thầy', 'sa-thay', 34, 'ST', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(485, 'Sầm Sơn', 'sam-son', 56, 'SS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(486, 'Si Ma Cai', 'si-ma-cai', 38, 'SMC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(487, 'Sìn Hồ', 'sin-ho', 35, 'SH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(488, 'Sóc Sơn', 'soc-son', 27, 'SS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 26, '2023-05-10 09:28:37', '2023-05-13 18:19:48'),
(489, 'TP Sóc Trăng', 'tp-soc-trang', 51, 'TST', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(490, 'Sông Cầu', 'song-cau', 45, 'SC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(491, 'Sông Công', 'song-cong', 55, 'SC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(492, 'Sông Hinh', 'song-hinh', 45, 'SH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(493, 'Sông Lô', 'song-lo', 62, 'SL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(494, 'Sông Mã', 'song-ma', 52, 'SM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(495, 'Sốp Cộp', 'sop-cop', 52, 'SC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(496, 'Sơn Động', NULL, 2, 'SD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:52:51', '2023-05-13 18:19:48'),
(497, 'Sơn Dương', 'son-duong', 60, 'SD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(498, 'Sơn Hà', 'son-ha', 48, 'SH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(499, 'Sơn Hòa', NULL, 45, 'SHO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:57:37', '2023-05-13 18:19:48'),
(500, 'TP Sơn La', 'tp-son-la', 52, 'TSL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(501, 'Sơn Tây', 'son-tay', 48, 'ST', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(502, 'Sơn Tịnh', NULL, 48, 'STI', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:58:26', '2023-05-13 18:19:48'),
(503, 'Sơn Trà', 'son-tra', 15, 'ST', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(504, 'Tam Bình', 'tam-binh', 61, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(505, 'Tam Dương', 'tam-duong', 62, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(506, 'Tam Đảo', NULL, 62, 'TDA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:19:37', '2023-05-13 18:19:48'),
(507, 'Tam Điệp', NULL, 42, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:13:43', '2023-05-13 18:19:48'),
(508, 'Tam Đường', NULL, 35, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:00:12', '2023-05-13 18:19:48'),
(509, 'Tam Kỳ', 'tam-ky', 47, 'TK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(510, 'Tam Nông', 'tam-nong', 44, 'TN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(511, 'Tánh Linh', 'tanh-linh', 11, 'TL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(512, 'Tân An', 'tan-an', 39, 'TA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(513, 'Tân Biên', 'tan-bien', 53, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(514, 'Tân Bình', 'tan-binh', 30, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(515, 'Tân Châu', 'tan-chau', 53, 'TC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(516, 'Tân Hiệp', 'tan-hiep', 33, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(517, 'Tân Hồng', 'tan-hong', 20, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(518, 'Tân Hưng', 'tan-hung', 39, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(519, 'Tân Kỳ', 'tan-ky', 41, 'TK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(520, 'Tân Lạc', 'tan-lac', 29, 'TL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(521, 'Tân Phú', 'tan-phu', 30, 'TP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(522, 'Tân Phú Đông', NULL, 58, 'TPD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:18:39', '2023-05-13 18:19:48'),
(523, 'Tân Phước', 'tan-phuoc', 58, 'TP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(524, 'Tân Sơn', 'tan-son', 44, 'TS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(525, 'Tân Thạnh', 'tan-thanh', 39, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(526, 'Tân Trụ', NULL, 39, 'TTR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:59:21', '2023-05-13 18:19:48'),
(527, 'Tân Uyên', 'tan-uyen', 35, 'TU', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(528, 'Tân Yên', 'tan-yen', 2, 'TY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(529, 'Tây Giang', 'tay-giang', 47, 'TG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(530, 'Tây Hòa', 'tay-hoa', 45, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(531, 'Tây Hồ', 'tay-ho', 27, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(532, 'TP Tây Ninh', 'tp-tay-ninh', 53, 'TTN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(533, 'Tây Sơn', 'tay-son', 8, 'TS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(534, 'Thạch An', 'thach-an', 14, 'TA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(535, 'Thạch Hà', 'thach-ha', 24, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(536, 'Thạch Thành', 'thach-thanh', 56, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(537, 'Thạch Thất', 'thach-that', 27, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(538, 'TP Thái Bình', 'tp-thai-binh', 54, 'TTB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(539, 'Thái Hòa', 'thai-hoa', 41, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(540, 'TP Thái Nguyên', 'tp-thai-nguyen', 55, 'TTN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(541, 'Thái Thụy', 'thai-thuy', 54, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(542, 'Than Uyên', NULL, 35, 'TUY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:00:02', '2023-05-13 18:19:48'),
(543, 'Thanh Ba', 'thanh-ba', 44, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(544, 'Thanh Bình', 'thanh-binh', 20, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(545, 'Thanh Chương', 'thanh-chuong', 41, 'TC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(546, 'Thanh Hà', 'thanh-ha', 25, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(547, 'TP Thanh Hóa', 'tp-thanh-hoa', 56, 'TTH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(548, 'Thanh Khê', 'thanh-khe', 15, 'TK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(549, 'Thanh Liêm', 'thanh-liem', 23, 'TL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(550, 'Thanh Miện', 'thanh-mien', 25, 'TM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(551, 'Thanh Oai', 'thanh-oai', 27, 'TO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(552, 'Thanh Sơn', NULL, 44, 'TSO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:00:33', '2023-05-13 18:19:48'),
(553, 'Thanh Thủy', 'thanh-thuy', 44, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(554, 'Thanh Trì', NULL, 27, 'TTR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(555, 'Thanh Xuân', 'thanh-xuan', 27, 'TX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(556, 'Thạnh Hóa', NULL, 39, 'THO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:59:01', '2023-05-13 18:19:48'),
(557, 'Thạnh Phú', 'thanh-phu', 7, 'TP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(558, 'Thạnh Trị', 'thanh-tri', 51, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(559, 'Tháp Mười', 'thap-muoi', 20, 'TM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(560, 'Thăng Bình', 'thang-binh', 47, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(561, 'Thiệu Hóa', 'thieu-hoa', 56, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(562, 'Thọ Xuân', 'tho-xuan', 56, 'TX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(563, 'Thoại Sơn', 'thoai-son', 1, 'TS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(564, 'Thống Nhất', 'thong-nhat', 19, 'TN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(565, 'Thốt Nốt', 'thot-not', 13, 'TN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(566, 'Thới Bình', 'thoi-binh', 12, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(567, 'Thới Lai', 'thoi-lai', 13, 'TL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(568, 'Thủ Dầu Một', 'thu-dau-mot', 9, 'TDM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(569, 'Thủ Đức', NULL, 30, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:09:06', '2023-05-13 18:19:48'),
(570, 'Thủ Thừa', NULL, 39, 'TTH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:59:08', '2023-05-13 18:19:48'),
(571, 'Thuận An', 'thuan-an', 9, 'TA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(572, 'Thuận Bắc', 'thuan-bac', 43, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(573, 'Thuận Châu', 'thuan-chau', 52, 'TC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(574, 'Thuận Nam', 'thuan-nam', 43, 'TN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(575, 'Thuận Thành', 'thuan-thanh', 5, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(576, 'Thủy Nguyên', 'thuy-nguyen', 26, 'TN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(577, 'Thường Tín', NULL, 27, 'TTI', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(578, 'Thường Xuân', NULL, 56, 'TXU', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:54:56', '2023-05-13 18:19:48'),
(579, 'Tiên Du', 'tien-du', 5, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(580, 'Tiền Hải', 'tien-hai', 54, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(581, 'Tiên Lãng', 'tien-lang', 26, 'TL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(582, 'Tiên Lữ', 'tien-lu', 31, 'TL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(583, 'Tiên Phước', 'tien-phuoc', 47, 'TP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(584, 'Tiên Yên', 'tien-yen', 49, 'TY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(585, 'Tiểu Cần', 'tieu-can', 59, 'TC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(586, 'Tịnh Biên', 'tinh-bien', 1, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(587, 'Trà Bồng', 'tra-bong', 48, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(588, 'Trà Cú', NULL, 59, 'TCU', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:01:14', '2023-05-13 18:19:48'),
(589, 'Trà Ôn', 'tra-on', 61, 'TÔ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(590, 'TP Trà Vinh', 'tp-tra-vinh', 59, 'TTV', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(591, 'Trạm Tấu', 'tram-tau', 63, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(592, 'Tràng Định', NULL, 37, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:11:57', '2023-05-13 18:19:48'),
(593, 'Trảng Bàng', NULL, 53, 'TBA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:01:30', '2023-05-13 18:19:48'),
(594, 'Trảng Bom', 'trang-bom', 19, 'TB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(595, 'Trấn Yên', 'tran-yen', 63, 'TY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(596, 'Trần Đề', NULL, 51, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:17:04', '2023-05-13 18:19:48'),
(597, 'Trần Văn Thời', 'tran-van-thoi', 12, 'TVT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(598, 'Tri Tôn', 'tri-ton', 1, 'TT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(599, 'Triệu Phong', 'trieu-phong', 50, 'TP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(600, 'Triệu Sơn', 'trieu-son', 56, 'TS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(601, 'Trùng Khánh', 'trung-khanh', 14, 'TK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(602, 'Trực Ninh', 'truc-ninh', 40, 'TN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(603, 'Trường Sa', 'truong-sa', 32, 'TS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(604, 'Tủa Chùa', 'tua-chua', 18, 'TC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(605, 'Tuần Giáo', 'tuan-giao', 18, 'TG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(606, 'Tu Mơ Rông', 'tu-mo-rong', 34, 'TMR', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(607, 'Tuy An', 'tuy-an', 45, 'TA', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(608, 'Tuy Đức', NULL, 17, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:05:40', '2023-05-13 18:19:48'),
(609, 'Tuy Hòa', NULL, 45, 'THO', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:57:44', '2023-05-13 18:19:48'),
(610, 'Tuy Phong', 'tuy-phong', 11, 'TP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(611, 'Tuy Phước', 'tuy-phuoc', 8, 'TP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(612, 'Tuyên Hóa', 'tuyen-hoa', 46, 'TH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(613, 'TP Tuyên Quang', 'tp-tuyen-quang', 60, 'TTQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(614, 'Tư Nghĩa', 'tu-nghia', 48, 'TN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(615, 'Tứ Kỳ', 'tu-ky', 25, 'TK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(616, 'Từ Sơn', 'tu-son', 5, 'TS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(617, 'Tương Dương', 'tuong-duong', 41, 'TD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(618, 'U Minh', 'u-minh', 12, 'UM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(619, 'U Minh Thượng', 'u-minh-thuong', 33, 'UMT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(620, 'Uông Bí', 'uong-bi', 49, 'UB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(621, 'Ứng Hòa', NULL, 27, 'UH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, '2023-05-10 09:28:36', '2023-05-13 18:19:48'),
(622, 'Vạn Ninh', 'van-ninh', 32, 'VN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(623, 'Văn Bàn', 'van-ban', 38, 'VB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(624, 'Văn Chấn', 'van-chan', 63, 'VC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(625, 'Văn Giang', 'van-giang', 31, 'VG', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(626, 'Văn Lãng', 'van-lang', 37, 'VL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(627, 'Văn Lâm', 'van-lam', 31, 'VL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(628, 'Văn Quan', 'van-quan', 37, 'VQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(629, 'Văn Yên', 'van-yen', 63, 'VY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(630, 'Vân Canh', 'van-canh', 8, 'VC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(631, 'Vân Đồn', NULL, 49, 'VD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:15:59', '2023-05-13 18:19:48'),
(632, 'Vân Hồ', 'van-ho', 52, 'VH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(633, 'Vị Thanh', 'vi-thanh', 28, 'VT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(634, 'Vị Thủy', NULL, 28, 'VTH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:02:16', '2023-05-13 18:19:48'),
(635, 'Vị Xuyên', 'vi-xuyen', 22, 'VX', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(636, 'Việt Trì', 'viet-tri', 44, 'VT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(637, 'Việt Yên', 'viet-yen', 2, 'VY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(638, 'Vinh', 'vinh', 41, 'V', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(639, 'Vĩnh Bảo', 'vinh-bao', 26, 'VB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(640, 'Vĩnh Châu', 'vinh-chau', 51, 'VC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(641, 'Vĩnh Cửu', 'vinh-cuu', 19, 'VC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(642, 'Vĩnh Hưng', 'vinh-hung', 39, 'VH', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(643, 'Vĩnh Linh', 'vinh-linh', 50, 'VL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(644, 'TP Vĩnh Long', 'tp-vinh-long', 61, 'TVL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(645, 'Vĩnh Lộc', 'vinh-loc', 56, 'VL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(646, 'Vĩnh Lợi', 'vinh-loi', 4, 'VL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(647, 'Vĩnh Thạnh', 'vinh-thanh', 13, 'VT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(648, 'Vĩnh Thuận', 'vinh-thuan', 33, 'VT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(649, 'Vĩnh Tường', 'vinh-tuong', 62, 'VT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(650, 'Vĩnh Yên', 'vinh-yen', 62, 'VY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(651, 'Võ Nhai', 'vo-nhai', 55, 'VN', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(652, 'Vũ Quang', 'vu-quang', 24, 'VQ', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(653, 'Vũ Thư', 'vu-thu', 54, 'VT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(654, 'Vụ Bản', 'vu-ban', 40, 'VB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(655, 'Vũng Liêm', 'vung-liem', 61, 'VL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(656, 'Vũng Tàu', 'vung-tau', 6, 'VT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(657, 'Xín Mần', 'xin-man', 22, 'XM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(658, 'Xuân Lộc', 'xuan-loc', 19, 'XL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(659, 'Xuân Trường', 'xuan-truong', 40, 'XT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(660, 'Xuyên Mộc', 'xuyen-moc', 6, 'XM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(661, 'Ý Yên', 'y-yen', 40, 'ÝY', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(662, 'TP Yên Bái', 'tp-yen-bai', 63, 'TYB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(663, 'Yên Bình', 'yen-binh', 63, 'YB', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(664, 'Yên Châu', 'yen-chau', 52, 'YC', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(665, 'Yên Dũng', 'yen-dung', 2, 'YD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(666, 'Yên Định', NULL, 56, 'YD', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 08:18:02', '2023-05-13 18:19:48'),
(667, 'Yên Khánh', 'yen-khanh', 42, 'YK', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(668, 'Yên Lạc', 'yen-lac', 62, 'YL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:23', '2023-05-13 18:19:48'),
(669, 'Yên Lập', 'yen-lap', 44, 'YL', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(670, 'Yên Minh', 'yen-minh', 22, 'YM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48'),
(671, 'Yên Mô', 'yen-mo', 42, 'YM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(672, 'Yên Mỹ', 'yen-my', 31, 'YM', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(673, 'Yên Phong', 'yen-phong', 5, 'YP', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(674, 'Yên Sơn', 'yen-son', 60, 'YS', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:22', '2023-05-13 18:19:48'),
(675, 'Yên Thành', 'yen-thanh', 41, 'YT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:21', '2023-05-13 18:19:48'),
(676, 'Yên Thế', 'yen-the', 2, 'YT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:19', '2023-05-13 18:19:48'),
(677, 'Yên Thủy', 'yen-thuy', 29, 'YT', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-12-16 07:33:20', '2023-05-13 18:19:48');

-- --------------------------------------------------------

--
-- Table structure for table `learning_roadmap`
--

CREATE TABLE `learning_roadmap` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT 0,
  `des` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `course_id` int(11) DEFAULT 0,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `learning_roadmap`
--

INSERT INTO `learning_roadmap` (`id`, `name`, `orderby`, `user_id`, `des`, `status`, `course_id`, `type`, `created_at`, `updated_at`) VALUES
(7, 'Tuần 1', 1, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:12:12', '2024-11-08 00:01:22'),
(8, 'Tuần 2', 2, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:13:25', '2024-11-08 00:01:22'),
(9, 'Tuần 3', 3, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:16:54', '2024-11-08 00:01:22'),
(10, 'Tuần 4', 4, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:19:18', '2024-11-08 00:01:22'),
(11, 'Tuần 5', 5, 4, NULL, 'off', 4, 'learning_roadmap', '2023-12-27 12:19:26', '2024-11-08 00:01:22'),
(12, 'Tuần 6', 6, 4, NULL, 'off', 4, 'learning_roadmap', '2024-01-04 11:11:01', '2024-11-08 00:01:22'),
(13, 'Tuan 1', 1, 1, 'Khai giảng', 'off', 34, 'learning_roadmap', '2024-11-02 17:51:28', '2024-11-08 00:01:22'),
(14, '1', 8, 1, NULL, 'off', 35, 'learning_roadmap', '2024-11-07 23:56:33', '2024-11-08 00:01:22'),
(15, '2', 9, 1, NULL, 'off', 35, 'learning_roadmap', '2024-11-07 23:56:36', '2024-11-08 00:01:22'),
(16, 'Tuan 2', 10, 1, NULL, 'on', 34, 'learning_roadmap', '2024-11-07 23:57:33', '2024-11-08 00:01:22');

-- --------------------------------------------------------

--
-- Table structure for table `learning_roadmap_lesson`
--

CREATE TABLE `learning_roadmap_lesson` (
  `id` int(11) NOT NULL,
  `learning_roadmap_id` int(11) DEFAULT 0,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `name` text DEFAULT NULL,
  `attendance_ds` timestamp NULL DEFAULT NULL,
  `attendance_de` timestamp NULL DEFAULT NULL,
  `exercise_ds` timestamp NULL DEFAULT NULL,
  `exercise_de` timestamp NULL DEFAULT NULL,
  `de_nhi_than_ds` timestamp NULL DEFAULT NULL,
  `de_nhi_than_de` timestamp NULL DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `des` text DEFAULT NULL,
  `date` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `learning_roadmap_lesson`
--

INSERT INTO `learning_roadmap_lesson` (`id`, `learning_roadmap_id`, `course_id`, `name`, `attendance_ds`, `attendance_de`, `exercise_ds`, `exercise_de`, `de_nhi_than_ds`, `de_nhi_than_de`, `orderby`, `user_id`, `des`, `date`, `type`, `time`, `status`, `created_at`, `updated_at`) VALUES
(24, 14, 34, 'Buổi 3 TSH- Con số Bạc thầy', '2024-11-18 20:15:00', '2024-11-19 09:15:00', '2024-11-18 08:15:00', '2024-11-12 08:15:00', '2024-11-12 08:15:00', '2024-11-13 08:15:00', 3, 1, NULL, NULL, 'learning_roadmap', NULL, 'on', '2024-11-06 14:33:45', '2024-11-19 08:13:51'),
(25, 13, 34, 'Buổi 1 Khai giảng', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, '14/12/2024', 'learning_roadmap', NULL, 'off', '2024-11-06 14:34:01', '2024-11-10 13:43:15'),
(26, 13, 34, 'Buổi 2 Thần số học', NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, NULL, '14/12/2024', 'learning_roadmap', NULL, 'on', '2024-11-06 14:34:10', '2024-11-10 13:43:15'),
(27, 14, 34, 'Buổi 4 Coach TSH', NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, NULL, '14/12/2024', 'learning_roadmap', NULL, 'on', '2024-11-06 14:34:33', '2024-11-10 13:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `video_id` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `video_id`, `type`, `status`, `created_at`, `updated_at`) VALUES
(6, 5, 17, NULL, NULL, '2024-01-05 08:44:30', '2024-01-05 08:44:30'),
(12, 840, 105, NULL, NULL, '2024-12-02 17:52:13', '2024-12-02 17:52:13'),
(13, 843, 105, NULL, NULL, '2024-12-03 14:02:36', '2024-12-03 14:02:36'),
(14, 1, 105, NULL, NULL, '2024-12-03 14:28:58', '2024-12-03 14:28:58'),
(15, 845, 105, NULL, NULL, '2024-12-03 15:06:34', '2024-12-03 15:06:34');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `menu_type_id` int(11) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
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
  `name` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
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
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT 'web',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `name`, `title`, `type`, `created_at`, `updated_at`) VALUES
(2, 'cat_view', 'Xem danh mục', 'web', NULL, '2020-07-13 16:46:39'),
(3, 'cat_edit', 'Sửa danh mục', 'web', NULL, NULL),
(4, 'post_view', 'Xem bài viết', 'web', NULL, NULL),
(5, 'post_edit', 'Sửa bài viết', 'web', NULL, NULL),
(6, 'menu_view', 'Xem menu', 'web', NULL, NULL),
(7, 'menu_edit', 'Sửa menu', 'web', NULL, NULL),
(10, 'slide_view', 'Xem slide', 'web', NULL, NULL),
(11, 'slide_edit', 'Sửa slide', 'web', NULL, NULL),
(16, 'config_view', 'Xem cấu hình', 'web', NULL, NULL),
(17, 'config_edit', 'Sửa cấu hình', 'web', NULL, NULL),
(50, 'post_type_view', 'Xem loại bài viết', 'web', '2020-07-28 11:42:04', '2020-07-28 11:42:04'),
(51, 'post_type_edit', 'Sửa loại bài viết', 'web', '2020-07-28 11:42:15', '2020-07-28 11:42:15'),
(65, 'tag_view', 'Xem tag', 'web', '2022-08-25 02:35:45', '2022-08-25 02:35:45'),
(66, 'tag_edit', 'Sửa tag', 'web', '2022-08-25 02:36:05', '2022-08-25 02:36:05'),
(71, 'user_view', 'Xem tài khoản', 'web', '2023-01-08 04:02:45', '2023-01-08 04:02:45'),
(72, 'user_edit', 'Sửa tài khoản', 'web', '2023-01-08 04:02:57', '2023-01-08 04:02:57'),
(73, 'permission_view', 'Xem quyền', 'web', '2023-01-10 08:15:57', '2023-01-10 08:15:57'),
(74, 'permission_edit', 'Sửa quyền', 'web', '2023-01-10 08:16:10', '2023-01-10 08:16:10'),
(75, 'group_view', 'Xem nhóm', 'web', '2023-01-10 08:16:53', '2023-01-10 08:16:53'),
(76, 'group_edit', 'Sửa nhóm', 'web', '2023-01-10 08:17:01', '2023-01-10 08:17:01'),
(77, 'question_view', 'Xem câu hỏi', 'web', '2023-12-16 01:27:44', '2023-12-16 01:27:44'),
(78, 'question_edit', 'Sửa câu hỏi', 'web', '2023-12-16 01:27:51', '2023-12-16 01:27:51'),
(79, 'course_view', 'Xem khóa học', 'web', '2023-12-20 20:11:46', '2023-12-20 20:11:46'),
(80, 'course_edit', 'Sửa khóa học', 'web', '2023-12-20 20:11:55', '2023-12-20 20:11:55'),
(81, 'comment_view', 'Xem bình luận', 'web', '2023-12-21 20:04:11', '2023-12-21 20:04:11'),
(82, 'comment_edit', 'Sửa bình luận', 'web', '2023-12-21 20:04:20', '2023-12-21 20:04:20'),
(83, 'student_view', 'Xem học viên', 'web', '2023-12-21 20:56:33', '2023-12-21 20:56:33'),
(84, 'student_edit', 'Sửa học viên', 'web', '2023-12-21 20:56:40', '2023-12-21 20:56:40'),
(85, 'teacher_view', 'Xem giảng viên', 'web', '2023-12-24 10:07:06', '2023-12-24 10:07:06'),
(86, 'teacher_edit', 'Sửa học viên', 'web', '2023-12-24 10:07:13', '2023-12-24 10:07:13'),
(87, 'setting', 'Cài đặt', 'web', '2023-12-24 10:08:32', '2023-12-24 10:08:32'),
(88, 'video_live_view', 'Xem video live', 'web', '2023-12-25 07:42:04', '2023-12-25 07:42:04'),
(89, 'video_live_edit', 'Sửa video live', 'web', '2023-12-25 07:42:12', '2023-12-25 07:42:12'),
(90, 'slide_course_view', 'Xem slide khóa học', 'web', '2023-12-25 07:42:34', '2023-12-25 07:42:34'),
(91, 'slide_course_edit', 'Sửa slide khóa học', 'web', '2023-12-25 07:42:46', '2023-12-25 07:42:46'),
(92, 'exercise_view', 'Xem bài tập', 'web', '2023-12-26 02:34:24', '2023-12-26 02:34:24'),
(93, 'exercise_edit', 'Sửa bài tập', 'web', '2023-12-26 02:34:34', '2023-12-26 02:34:34'),
(94, 'editor', 'Trình Editor', 'web', '2024-04-21 18:43:03', '2024-04-21 18:44:39'),
(95, 'p_2', 'App Kho sách Ninh Bình', 'app', NULL, '2020-07-13 16:46:39'),
(96, 'p_4', 'Kho_Thi Tài_Diligo', 'app', NULL, NULL),
(97, 'p_6', 'Sản phẩm diligo', 'app', NULL, NULL),
(98, 'p_7', 'Tri Thức Gốc', 'app', '2024-05-30 03:06:07', '2024-05-30 03:06:07'),
(99, 'p_8', 'CON SÁNG TẠO', 'app', '2024-06-03 10:17:05', '2024-06-03 10:17:05'),
(100, 'p_9', 'Văn Hoá Dân Tộc', 'app', '2024-06-11 09:59:06', '2024-06-11 09:59:06'),
(101, 'p_10', 'Đạo Đức Trí Tuệ', 'app', '2024-06-11 10:00:04', '2024-06-11 10:00:04'),
(102, 'p_11', 'Giáo Dục Địa Phương NB', 'app', '2024-06-12 09:43:51', '2024-06-12 09:43:51'),
(103, 'p_12', 'Aiva', 'app', '2024-06-19 03:16:02', '2024-06-19 03:16:02'),
(104, 'p_13', 'Đại Học 3 Gốc', 'app', '2024-06-27 02:10:00', '2024-06-27 02:10:00'),
(105, 'p_14', 'Ocop Kiên Giang', 'app', '2024-06-27 02:11:22', '2024-06-27 02:11:22'),
(106, 'p_15', 'Ocop_demo', 'app', '2024-08-12 10:35:07', '2024-08-12 10:35:07'),
(107, 'p_16', 'BKE', 'app', '2024-09-16 09:17:19', '2024-09-16 09:17:19'),
(108, 'p_17', 'Test', 'app', '2024-09-30 03:02:10', '2024-09-30 03:02:10');

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` longtext DEFAULT NULL,
  `title_short` varchar(255) DEFAULT NULL,
  `des` longtext DEFAULT NULL,
  `img` longtext DEFAULT NULL,
  `url` longtext DEFAULT NULL,
  `formula_des` longtext DEFAULT NULL,
  `formula_display` longtext DEFAULT NULL,
  `vari` longtext DEFAULT NULL,
  `resu` longtext DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `unit_val` varchar(255) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `formula` longtext DEFAULT NULL,
  `formula_type` varchar(255) DEFAULT NULL,
  `result_type` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `index_meta` varchar(100) DEFAULT NULL,
  `title_seo` varchar(500) DEFAULT NULL,
  `des_seo` varchar(500) DEFAULT NULL,
  `key_seo` varchar(500) DEFAULT NULL,
  `canon` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `pin` varchar(20) DEFAULT NULL,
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
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `feild` longtext DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `title_for_app` text DEFAULT NULL,
  `time_display` int(11) DEFAULT 0,
  `video_id` int(11) DEFAULT NULL,
  `practice_id` int(11) DEFAULT 0,
  `week_id` int(11) DEFAULT 0,
  `book_id` int(11) DEFAULT 0,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `point_false` varchar(255) DEFAULT '0',
  `point_true` varchar(255) DEFAULT '0',
  `question_type` varchar(255) DEFAULT NULL,
  `answer_des` longtext DEFAULT NULL,
  `answer_incorrect` varchar(255) DEFAULT NULL,
  `watch_form_second` int(11) DEFAULT 0,
  `type` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `orderby` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id`, `name`, `title_for_app`, `time_display`, `video_id`, `practice_id`, `week_id`, `book_id`, `course_id`, `point_false`, `point_true`, `question_type`, `answer_des`, `answer_incorrect`, `watch_form_second`, `type`, `user_id`, `status`, `group_id`, `orderby`, `created_at`, `updated_at`) VALUES
(1, 'Bấm chọn \"giảng đạo\"', NULL, 115, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:28:29', '2024-12-03 14:28:29'),
(2, 'Bấm chọn \"vị nào cũng nói ta là Chân Lý\"', NULL, 126, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:43:03', '2024-12-03 14:56:04'),
(3, 'Bấm chọn  \"làm sao con biết phân biệt được vị nào nói đúng, vị nào nói sai?\"', NULL, 146, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:43:33', '2024-12-03 14:56:09'),
(4, 'Dân chúng thị trấn Kalama gặp vấn đề gì khi nghe các bậc tu hành giảng đạo?', NULL, 221, 105, NULL, NULL, NULL, 38, '10', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-12-03 14:44:06', '2024-12-03 14:44:06'),
(5, 'Bấm chọn \"Đừng tin vì nghe truyền khẩu\"', NULL, 229, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:44:38', '2024-12-03 14:56:21'),
(6, 'Bấm chọn \"đừng vội tin vì đó là suy nghĩ của chính mình\"', NULL, 248, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:45:18', '2024-12-03 14:56:26'),
(7, 'Bấm chọn \"Đức Phật khuyên nên làm gì với suy nghĩ của chính mình?\"', NULL, 300, 105, NULL, NULL, NULL, 38, '10', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-12-03 14:45:37', '2024-12-03 14:56:31'),
(8, 'Bấm chọn \"không có sự kiểm chứng sâu sắc\"', NULL, 322, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:46:24', '2024-12-03 14:57:12'),
(9, 'Bấm chọn \"Trái Đất là trung tâm của vũ trụ\"', NULL, 348, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:46:43', '2024-12-03 14:56:37'),
(10, 'Học thuyết địa tâm của Aristoteles đã được phổ biến trong bao lâu?', NULL, 430, 105, NULL, NULL, NULL, 38, '10', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-12-03 14:47:00', '2024-12-03 14:51:12'),
(11, 'Trái Đất không phải là trung tâm của vũ trụ', NULL, 437, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:48:06', '2024-12-03 14:48:06'),
(12, 'đừng vội tin vì đó là truyền thống, đừng vội tin vì đó là sách vở, đừng vội tin vì đó là khoa học', NULL, 453, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:48:22', '2024-12-03 14:48:22'),
(13, 'Ai đã chứng minh học thuyết địa tâm của Aristoteles là sai lầm?', NULL, 459, 105, NULL, NULL, NULL, 38, '10', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-12-03 14:48:48', '2024-12-03 14:48:48'),
(14, 'Bấm chọn \"Đừng vội tin ngay cả suy nghĩ của chính mình\"', NULL, 504, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:53:50', '2024-12-03 14:56:44'),
(15, 'Bấm chọn \"suy xét lại\"', NULL, 532, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:54:17', '2024-12-03 14:56:50'),
(16, 'Điều đầu tiên cần ghi nhớ để bật ngọn đèn trong tâm là gì?', NULL, 600, 105, NULL, NULL, NULL, 38, '10', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-12-03 14:54:33', '2024-12-03 14:54:33'),
(17, 'Bấm chọn \"Giáo dục phải khai phóng thì dân mới tiến bộ được\"', NULL, 609, 105, NULL, NULL, NULL, 38, '10', '10', 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:55:10', '2024-12-03 14:57:40'),
(18, 'Bấm chọn \"hãy kiểm chứng trong đời sống\"', NULL, 652, 105, NULL, NULL, NULL, 38, '10', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-12-03 14:58:00', '2024-12-03 14:58:00'),
(19, 'Bấm chọn \"tin ngay không chịu kiểm chứng cũng là thiếu trí tuệ\"', NULL, 701, 105, NULL, NULL, NULL, 38, NULL, NULL, 'button', NULL, 'watch_continue', 0, 'Nút bấm', 1, 'on', NULL, 0, '2024-12-03 14:58:19', '2024-12-03 14:58:19'),
(20, 'Bấm chọn \"thấy nó lợi mình, thấy nó lợi người, thấy nó bền vững với tự nhiên thì nên tin\"', NULL, 712, 105, NULL, NULL, NULL, 38, '10', '10', 'choice', NULL, 'watch_continue', 0, 'Trắc nghiệm', 1, 'on', NULL, 0, '2024-12-03 14:59:50', '2024-12-03 14:59:50');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `user_type_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `permission` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `user_type_id`, `user_id`, `permission`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'user_view', '2023-01-08 05:32:57', '2023-01-08 05:32:57'),
(4, 1, NULL, 'user_edit', '2023-01-08 06:51:10', '2023-01-08 06:51:10'),
(5, 1, NULL, 'cat_view', '2023-01-08 08:28:55', '2023-01-08 08:28:55'),
(6, 1, NULL, 'slide_view', '2023-01-08 08:28:55', '2023-01-08 08:28:55'),
(7, 1, NULL, 'tag_view', '2023-01-08 08:28:56', '2023-01-08 08:28:56'),
(8, 1, NULL, 'cat_edit', '2023-01-08 08:28:58', '2023-01-08 08:28:58'),
(9, 1, NULL, 'slide_edit', '2023-01-08 08:28:58', '2023-01-08 08:28:58'),
(10, 1, NULL, 'tag_edit', '2023-01-08 08:28:59', '2023-01-08 08:28:59'),
(11, 1, NULL, 'post_view', '2023-01-08 08:29:00', '2023-01-08 08:29:00'),
(12, 1, NULL, 'config_view', '2023-01-08 08:29:00', '2023-01-08 08:29:00'),
(13, 1, NULL, 'post_edit', '2023-01-08 08:29:01', '2023-01-08 08:29:01'),
(14, 1, NULL, 'config_edit', '2023-01-08 08:29:02', '2023-01-08 08:29:02'),
(15, 1, NULL, 'menu_view', '2023-01-08 08:29:03', '2023-01-08 08:29:03'),
(16, 1, NULL, 'post_type_view', '2023-01-08 08:29:04', '2023-01-08 08:29:04'),
(17, 1, NULL, 'menu_edit', '2023-01-08 08:29:05', '2023-01-08 08:29:05'),
(18, 1, NULL, 'post_type_edit', '2023-01-08 08:29:05', '2023-01-08 08:29:05'),
(19, 1, NULL, 'permission_view', '2023-01-10 08:16:27', '2023-01-10 08:16:27'),
(20, 1, NULL, 'permission_edit', '2023-01-10 08:16:28', '2023-01-10 08:16:28'),
(21, 1, NULL, 'group_edit', '2023-01-10 08:17:25', '2023-01-10 08:17:25'),
(22, 1, NULL, 'group_view', '2023-01-10 08:17:26', '2023-01-10 08:17:26'),
(23, 1, NULL, 'question_view', '2023-12-16 01:27:57', '2023-12-16 01:27:57'),
(24, 1, NULL, 'question_edit', '2023-12-16 01:27:58', '2023-12-16 01:27:58'),
(25, 1, NULL, 'course_view', '2023-12-20 20:12:01', '2023-12-20 20:12:01'),
(26, 1, NULL, 'course_edit', '2023-12-20 20:12:02', '2023-12-20 20:12:02'),
(27, 1, NULL, 'comment_view', '2023-12-21 20:04:25', '2023-12-21 20:04:25'),
(28, 1, NULL, 'comment_edit', '2023-12-21 20:04:26', '2023-12-21 20:04:26'),
(29, 1, NULL, 'student_view', '2023-12-21 20:56:47', '2023-12-21 20:56:47'),
(30, 1, NULL, 'student_edit', '2023-12-21 20:56:48', '2023-12-21 20:56:48'),
(31, 4, NULL, 'comment_view', '2023-12-24 10:02:15', '2023-12-24 10:02:15'),
(32, 4, NULL, 'comment_edit', '2023-12-24 10:02:16', '2023-12-24 10:02:16'),
(33, 4, NULL, 'course_edit', '2023-12-24 10:02:19', '2023-12-24 10:02:19'),
(34, 4, NULL, 'course_view', '2023-12-24 10:02:20', '2023-12-24 10:02:20'),
(35, 1, NULL, 'setting', '2023-12-24 10:08:40', '2023-12-24 10:08:40'),
(36, 1, NULL, 'teacher_view', '2023-12-24 10:09:27', '2023-12-24 10:09:27'),
(37, 1, NULL, 'teacher_edit', '2023-12-24 10:09:28', '2023-12-24 10:09:28'),
(38, 1, NULL, 'video_live_view', '2023-12-25 07:42:52', '2023-12-25 07:42:52'),
(39, 1, NULL, 'video_live_edit', '2023-12-25 07:42:54', '2023-12-25 07:42:54'),
(40, 1, NULL, 'slide_course_view', '2023-12-25 07:42:54', '2023-12-25 07:42:54'),
(41, 1, NULL, 'slide_course_edit', '2023-12-25 07:42:55', '2023-12-25 07:42:55'),
(43, 4, NULL, 'video_live_view', '2023-12-25 07:43:03', '2023-12-25 07:43:03'),
(44, 4, NULL, 'video_live_edit', '2023-12-25 07:43:04', '2023-12-25 07:43:04'),
(45, 4, NULL, 'slide_course_view', '2023-12-25 07:43:05', '2023-12-25 07:43:05'),
(46, 4, NULL, 'slide_course_edit', '2023-12-25 07:43:06', '2023-12-25 07:43:06'),
(47, 1, NULL, 'multi_choice_edit', '2023-12-26 02:34:39', '2023-12-26 02:34:39'),
(48, 1, NULL, 'multi_choice_view', '2023-12-26 02:34:40', '2023-12-26 02:34:40'),
(49, 4, NULL, 'multi_choice_edit', '2023-12-26 02:34:45', '2023-12-26 02:34:45'),
(50, 4, NULL, 'multi_choice_view', '2023-12-26 02:34:48', '2023-12-26 02:34:48'),
(51, 1, NULL, 'exercise_edit', '2023-12-26 03:20:46', '2023-12-26 03:20:46'),
(52, 1, NULL, 'exercise_view', '2023-12-26 03:20:48', '2023-12-26 03:20:48'),
(54, 4, NULL, 'exercise_edit', '2023-12-26 03:21:01', '2023-12-26 03:21:01'),
(55, 4, NULL, 'exercise_view', '2023-12-26 03:21:03', '2023-12-26 03:21:03'),
(56, 1, NULL, 'editor', '2024-04-21 18:45:18', '2024-04-21 18:45:18'),
(57, NULL, 1, 'p_2', '2024-05-25 07:47:53', '2024-05-25 07:47:53'),
(58, NULL, 1, 'p_4', '2024-05-25 07:47:54', '2024-05-25 07:47:54'),
(59, NULL, 1, 'p_6', '2024-05-25 07:47:55', '2024-05-25 07:47:55'),
(60, NULL, 389, 'p_2', '2024-05-25 07:48:03', '2024-05-25 07:48:03'),
(61, NULL, 389, 'p_4', '2024-05-25 07:48:04', '2024-05-25 07:48:04'),
(62, NULL, 389, 'p_6', '2024-05-25 07:48:05', '2024-05-25 07:48:05'),
(63, NULL, 460, 'p_2', '2024-05-25 07:48:14', '2024-05-25 07:48:14'),
(64, 7, NULL, 'editor', '2024-05-25 07:48:22', '2024-05-25 07:48:22'),
(65, NULL, 1, 'p_7', '2024-05-30 03:06:07', '2024-05-30 03:06:07'),
(66, NULL, 462, 'p_7', '2024-05-30 03:06:39', '2024-05-30 03:06:39'),
(68, 3, NULL, 'p_6', '2024-05-30 03:17:49', '2024-05-30 03:17:49'),
(69, 3, NULL, 'exercise_edit', '2024-05-30 03:17:54', '2024-05-30 03:17:54'),
(70, NULL, 1, 'p_8', '2024-06-03 10:17:05', '2024-06-03 10:17:05'),
(72, NULL, 463, 'p_8', '2024-06-03 10:18:28', '2024-06-03 10:18:28'),
(73, NULL, 1, 'p_9', '2024-06-11 09:59:06', '2024-06-11 09:59:06'),
(74, NULL, 1, 'p_10', '2024-06-11 10:00:04', '2024-06-11 10:00:04'),
(75, NULL, 1, 'p_11', '2024-06-12 09:43:51', '2024-06-12 09:43:51'),
(76, NULL, 1, 'p_12', '2024-06-19 03:16:02', '2024-06-19 03:16:02'),
(77, NULL, 1, 'p_13', '2024-06-27 02:10:00', '2024-06-27 02:10:00'),
(78, NULL, 1, 'p_14', '2024-06-27 02:11:22', '2024-06-27 02:11:22'),
(79, NULL, 1, 'p_15', '2024-08-12 10:35:07', '2024-08-12 10:35:07'),
(80, NULL, 1, 'p_16', '2024-09-16 09:17:19', '2024-09-16 09:17:19'),
(81, NULL, 1, 'p_17', '2024-09-30 03:02:10', '2024-09-30 03:02:10');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `t2` varchar(255) DEFAULT NULL,
  `t3` varchar(255) DEFAULT NULL,
  `t4` varchar(255) DEFAULT NULL,
  `t5` varchar(255) DEFAULT NULL,
  `t6` varchar(255) DEFAULT NULL,
  `t7` varchar(255) DEFAULT NULL,
  `cn` varchar(255) DEFAULT NULL,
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
  `name` varchar(1000) NOT NULL,
  `css_id` varchar(1000) DEFAULT NULL,
  `css_class` varchar(1000) DEFAULT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'on',
  `type` varchar(100) DEFAULT NULL,
  `des` varchar(1000) DEFAULT NULL,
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
-- Table structure for table `slide_img`
--

CREATE TABLE `slide_img` (
  `id` int(11) NOT NULL,
  `img` longtext DEFAULT NULL,
  `img_m` longtext DEFAULT NULL,
  `css_id` varchar(1000) DEFAULT NULL,
  `css_class` varchar(1000) DEFAULT NULL,
  `title` varchar(1000) DEFAULT NULL,
  `des` longtext DEFAULT NULL,
  `des_short` longtext DEFAULT NULL,
  `title_short` varchar(1000) DEFAULT NULL,
  `button` varchar(100) DEFAULT NULL,
  `button_2` varchar(100) DEFAULT NULL,
  `link` varchar(1000) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `link_button` varchar(1000) DEFAULT NULL,
  `link_button_2` varchar(1000) DEFAULT NULL,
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
(1, 'banner.jpg', 'slide-m-1.jpg', NULL, NULL, 'Banner', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 1, NULL, NULL, 1, '2024-05-25 04:50:15', '2024-01-03 05:56:07'),
(18, 'p-zl.png', NULL, NULL, NULL, '8', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 8, '2024-05-15 09:27:36', '2024-05-15 09:27:36'),
(17, 'p-yt.png', NULL, NULL, NULL, '7', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 7, '2024-05-15 09:27:36', '2024-05-15 09:27:36'),
(16, 'p-tt.png', NULL, NULL, NULL, '6', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 6, '2024-05-15 09:27:36', '2024-05-15 09:27:36'),
(12, 'p-fb.png', NULL, NULL, NULL, '2', NULL, NULL, NULL, NULL, NULL, NULL, 'on', NULL, NULL, 4, NULL, NULL, 2, '2024-05-15 09:27:36', '2024-05-15 09:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `tag`
--

CREATE TABLE `tag` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `des` longtext DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `title_seo` varchar(500) DEFAULT NULL,
  `des_seo` varchar(500) DEFAULT NULL,
  `key_seo` varchar(500) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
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
-- Table structure for table `tinh`
--

CREATE TABLE `tinh` (
  `id` int(11) NOT NULL,
  `orderby` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'on',
  `url` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `tel` varchar(255) DEFAULT NULL,
  `tel_2` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `note` longtext DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tinh`
--

INSERT INTO `tinh` (`id`, `orderby`, `name`, `code`, `status`, `url`, `type`, `address`, `tel`, `tel_2`, `website`, `email`, `note`, `updated_at`, `created_at`) VALUES
(1, 4, 'An Giang', 'AG', 'on', 'an-giang1', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(2, 5, 'Bắc Giang', 'BG', 'on', 'bac-giang', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(3, 6, 'Bắc Kạn', 'BK', 'on', 'bac-kan', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(4, 7, 'Bạc Liêu', 'BL', 'on', 'bac-lieu', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(5, 8, 'Bắc Ninh', 'BN', 'on', 'bac-ninh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(6, 9, 'Bà Rịa-Vũng Tàu', 'BRT', 'on', 'ba-ria-vung-tau', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(7, 10, 'Bến Tre', 'BT', 'on', 'ben-tre', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(8, 11, 'Bình Định', 'BD', 'on', 'binh-dinh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(9, 12, 'Bình Dương', 'BDU', 'on', 'binh-duong', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(10, 13, 'Bình Phước', 'BP', 'on', 'binh-phuoc', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(11, 14, 'Bình Thuận', 'BTH', 'on', 'binh-thuan', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(12, 15, 'Cà Mau', 'CM', 'on', 'ca-mau', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(13, 16, 'Cần Thơ', 'CT', 'on', 'can-tho', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(14, 17, 'Cao Bằng', 'CB', 'on', 'cao-bang', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(15, 18, 'Đà Nẵng', 'DN', 'on', 'da-nang', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(16, 19, 'Đắk Lắk', 'ĐL', 'on', 'dak-lak', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(17, 20, 'Đắk Nông', 'DNO', 'on', 'dak-nong', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(18, 21, 'Điện Biên', 'ĐB', 'on', 'dien-bien', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(19, 22, 'Đồng Nai', 'DNA', 'on', 'dong-nai', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(20, 23, 'Đồng Tháp', 'ĐT', 'on', 'dong-thap', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(21, 24, 'Gia Lai', 'GL', 'on', 'gia-lai', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(22, 25, 'Hà Giang', 'HG', 'on', 'ha-giang', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(23, 26, 'Hà Nam', 'HNA', 'on', 'ha-nam', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(24, 27, 'Hà Tĩnh', 'HT', 'on', 'ha-tinh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(25, 28, 'Hải Dương', 'HD', 'on', 'hai-duong', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(26, 29, 'Hải Phòng', 'HP', 'on', 'hai-phong', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(27, 1, 'Hà Nội', 'HN', 'off', 'ha-noi', '', '', '', NULL, '', '', '', '2022-02-22 03:33:34', '2023-05-13 18:19:49'),
(28, 31, 'Hậu Giang', 'HGI', 'on', 'hau-giang', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(29, 32, 'Hòa Bình', 'HB', 'on', 'hoa-binh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(30, 2, 'TP. Hồ Chí Minh', 'THCM', 'on', 'tp-ho-chi-minh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(31, 34, 'Hưng Yên', 'HY', 'on', 'hung-yen', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(32, 35, 'Khánh Hòa', 'KH', 'on', 'khanh-hoa', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(33, 36, 'Kiên Giang', 'KG', 'on', 'kien-giang', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(34, 37, 'Kon Tum', 'KT', 'on', 'kon-tum', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(35, 38, 'Lai Châu', 'LC', 'on', 'lai-chau', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(36, 39, 'Lâm Đồng', 'LĐ', 'on', 'lam-dong', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(37, 40, 'Lạng Sơn', 'LS', 'on', 'lang-son', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(38, 41, 'Lào Cai', 'LCA', 'on', 'lao-cai', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(39, 42, 'Long An', 'LA', 'on', 'long-an', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(40, 43, 'Nam Định', 'NĐ', 'on', 'nam-dinh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(41, 44, 'Nghệ An', 'NA', 'on', 'nghe-an', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(42, 45, 'Ninh Bình', 'NB', 'on', 'ninh-binh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(43, 46, 'Ninh Thuận', 'NT', 'on', 'ninh-thuan', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(44, 47, 'Phú Thọ', 'PT', 'on', 'phu-tho', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(45, 48, 'Phú Yên', 'PY', 'on', 'phu-yen', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(46, 49, 'Quảng Bình', 'QB', 'on', 'quang-binh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(47, 50, 'Quảng Nam', 'QN', 'on', 'quang-nam', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(48, 51, 'Quảng Ngãi', 'QNG', 'on', 'quang-ngai', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(49, 52, 'Quảng Ninh', 'QNI', 'on', 'quang-ninh', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(50, 53, 'Quảng Trị', 'QT', 'on', 'quang-tri', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(51, 54, 'Sóc Trăng', 'ST', 'on', 'soc-trang', '', '', '', NULL, '', '', '', '2021-12-17 14:39:59', '2023-05-13 18:19:49'),
(52, 55, 'Sơn La', 'SL', 'on', 'son-la', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(53, 56, 'Tây Ninh', 'TN', 'on', 'tay-ninh', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(54, 57, 'Thái Bình', 'TB', 'on', 'thai-binh', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(55, 58, 'Thái Nguyên', 'TN1', 'on', 'thai-nguyen', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(56, 59, 'Thanh Hóa', 'TH', 'on', 'thanh-hoa', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(57, 60, 'Thừa Thiên Huế', 'TTH', 'on', 'thua-thien-hue', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(58, 61, 'Tiền Giang', 'TG', 'on', 'tien-giang', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(59, 62, 'Trà Vinh', 'TV', 'on', 'tra-vinh', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(60, 63, 'Tuyên Quang', 'TQ', 'on', 'tuyen-quang', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(61, 64, 'Vĩnh Long', 'VL', 'on', 'vinh-long', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(62, 65, 'Vĩnh Phúc', 'VP', 'on', 'vinh-phuc', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49'),
(63, 66, 'Yên Bái', 'YB', 'on', 'yen-bai63', '', '', '', NULL, '', '', '', '2021-12-17 14:40:00', '2023-05-13 18:19:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id_app` varchar(255) DEFAULT NULL,
  `api_token` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `code` varchar(10) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `scores` varchar(255) NOT NULL DEFAULT '0',
  `point_knowledge` varchar(15) DEFAULT '0',
  `point_deepview` varchar(15) DEFAULT '0',
  `password` varchar(255) NOT NULL,
  `user_type_id` varchar(255) NOT NULL,
  `tinh_name` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `tel_zalo` varchar(255) DEFAULT NULL,
  `name_zalo` varchar(255) DEFAULT NULL,
  `tinh_id` int(11) DEFAULT NULL,
  `huyen_id` int(11) DEFAULT NULL,
  `mien` varchar(255) DEFAULT NULL,
  `nation` varchar(255) DEFAULT NULL,
  `work` varchar(255) DEFAULT NULL,
  `skill` varchar(255) DEFAULT NULL,
  `wage` varchar(255) DEFAULT NULL,
  `old_ranger` varchar(255) DEFAULT NULL,
  `marital_status` varchar(255) DEFAULT NULL,
  `course_source` varchar(255) DEFAULT NULL,
  `course_list` text DEFAULT NULL,
  `tel` varchar(255) DEFAULT NULL,
  `learning_local` text DEFAULT NULL,
  `birthday` timestamp NULL DEFAULT NULL,
  `zalo_group` text DEFAULT NULL,
  `img` longtext DEFAULT NULL,
  `insight` varchar(10) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `study_type` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `zoom_id` varchar(255) DEFAULT NULL,
  `email_2` varchar(255) DEFAULT NULL,
  `zalo_account` varchar(255) DEFAULT NULL,
  `sex` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id_app`, `api_token`, `name`, `code`, `email`, `scores`, `point_knowledge`, `point_deepview`, `password`, `user_type_id`, `tinh_name`, `status`, `tel_zalo`, `name_zalo`, `tinh_id`, `huyen_id`, `mien`, `nation`, `work`, `skill`, `wage`, `old_ranger`, `marital_status`, `course_source`, `course_list`, `tel`, `learning_local`, `birthday`, `zalo_group`, `img`, `insight`, `remember_token`, `study_type`, `updated_at`, `created_at`, `zoom_id`, `email_2`, `zalo_account`, `sex`) VALUES
(1, NULL, NULL, 'Vườn Tri Thức Việt', NULL, 'quantri', '0', '898', '1019', '$2y$10$u6dbLc/HNtYrHNU7eSMSOusg/Yb16fZDYpz/53PWvzWQbkccb2v/K', '1', '', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, 'null', NULL, NULL, '2024-10-31 17:00:00', NULL, 'avatar-1.png', NULL, 'qxIBaQSEE7hAlmNWat6hboSSH0Y50defyoeSaal6', NULL, '2024-12-03 01:44:22', '2019-11-29 06:30:40', NULL, NULL, NULL, 'nam'),
(4, NULL, NULL, 'Nguyễn Văn A', NULL, 'giangvien', '0', '1065', '1025', '$2y$10$3iwH0yvY4vueEbF0p7SRXOd8bC4CpTV1BOcucEKCghilF1orXFLfC', '4', '', 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '096 6130 168', NULL, NULL, NULL, 'avatar.png', NULL, 'xECj7AFHOZti5qgAsQ3L707RH8hocmj6UXTpfQEkNPcwIgEoHrtUiDfSnout', NULL, '2024-01-06 03:34:55', '2022-08-03 01:25:14', NULL, NULL, '0', '0'),
(5, NULL, NULL, 'Phạm Văn B', NULL, 'hocvien@gmail.com', '0', '720', '768', '$2y$10$qxPwIAd/dP8Qy43V0QaHReJGFIlxwdMTXgQtMLSDcOW0SuHYQihsK', '5', '', 'on', '0987654321', 'test', 20, NULL, 'Trung', 'dsa', 'Đang đi học', 'Đang đi học', '15-20 triệu/tháng', 'Từ 26 - 30 tuổi', 'Đã ly hôn', 'Được BKE tặng', '[\"Nh\\u00e2n t\\u01b0\\u1edbng \\u1ee9ng d\\u1ee5ng\",\"Thay \\u0111\\u1ed5i cu\\u1ed9c \\u0111\\u1eddi b\\u1eb1ng Th\\u1ea7n s\\u1ed1 h\\u1ecdc\"]', NULL, NULL, '2024-11-18 17:00:00', NULL, 'logo.png', 'on', 'CpZnNT2uVGZd2EvVZGUqxKuO7d9Df3CHpP9GYuDZJYXchRZqEBzraV1TJ4pL', NULL, '2024-11-05 00:58:10', '2023-12-23 03:31:43', NULL, NULL, '0', 'khac'),
(843, NULL, NULL, 'thi', NULL, '0987654321', '0', '0', '0', '$2y$10$YBrApEb9XnEeRMR8Edz4L.WnwT3ndbXQQCNA4LBS0XvwnWSTpvpjS', '5', NULL, 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0987654321', NULL, NULL, NULL, NULL, NULL, 'JU8turQLDr1eJ6s7VEIicycV2xB276d5louvSNlfgUfy3EOzFssCugKLtseJ', NULL, '2024-12-03 14:01:09', '2024-12-03 14:01:09', NULL, NULL, NULL, NULL),
(844, NULL, NULL, 'tesst', NULL, '0987454321', '0', '0', '0', '$2y$10$hfHxtQvyn3V4psscszZA7.hIJQzb.Lab6.mebrZZ6mXhO8t9xjDHG', '5', NULL, 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0987454321', NULL, NULL, NULL, NULL, NULL, 'CbhdA0jqFIZ1lu210ptlLPkkErbf2Db2e2S3red6sRUD2A6cu828X6B7RaO9', NULL, '2024-12-03 14:32:11', '2024-12-03 14:32:11', NULL, NULL, NULL, NULL),
(845, NULL, NULL, 'thi', NULL, '0987654321', '0', '0', '0', '$2y$10$69pDVU7stSYWcGHMZMX0peeGw9dq./RomBex47P5kQ18dSbUHwMs6', '5', NULL, 'on', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0987654321', NULL, NULL, NULL, NULL, NULL, 'cXrvsMoAq3HQW5otHVQ96Vdt4G39rbAVtMFh5GCbT2B80iYxkHNKvrddyXnX', NULL, '2024-12-03 15:06:22', '2024-12-03 15:06:22', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_course`
--

CREATE TABLE `user_course` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL DEFAULT '0',
  `course_id` int(11) NOT NULL DEFAULT 0,
  `app_id` int(11) DEFAULT 0,
  `video_id` int(11) DEFAULT 0,
  `time` varchar(255) DEFAULT NULL,
  `time_percent` int(11) NOT NULL DEFAULT 0,
  `time_total` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `video_orderby` int(11) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_course`
--

INSERT INTO `user_course` (`id`, `user_id`, `course_id`, `app_id`, `video_id`, `time`, `time_percent`, `time_total`, `type`, `video_orderby`, `updated_at`, `created_at`) VALUES
(1, '843', 38, 0, 0, NULL, 0, NULL, 'auto_regis_course', 0, '2024-12-03 14:01:09', '2024-12-03 14:01:09'),
(2, '843', 38, 0, 105, '0', 0, '0', 'video', 1, '2024-12-03 14:01:09', '2024-12-03 14:01:09'),
(3, '1', 38, 0, 105, '0', 0, '0', 'video', 1, '2024-12-03 14:24:52', '2024-12-03 14:24:52'),
(4, '844', 38, 0, 0, NULL, 0, NULL, 'auto_regis_course', 0, '2024-12-03 14:32:11', '2024-12-03 14:32:11'),
(5, '844', 38, 0, 105, '0', 0, '0', 'video', 1, '2024-12-03 14:32:11', '2024-12-03 14:32:11'),
(6, '845', 38, 0, 0, NULL, 0, NULL, 'auto_regis_course', 0, '2024-12-03 15:06:22', '2024-12-03 15:06:22'),
(7, '845', 38, 0, 105, '0', 0, '0', 'video', 1, '2024-12-03 15:06:22', '2024-12-03 15:06:22');

-- --------------------------------------------------------

--
-- Table structure for table `user_point`
--

CREATE TABLE `user_point` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL DEFAULT '0',
  `video_id` int(11) NOT NULL DEFAULT 0,
  `question_id` int(11) DEFAULT NULL,
  `app_id` int(11) DEFAULT NULL,
  `answer_id` int(11) DEFAULT NULL,
  `answer` longtext DEFAULT NULL,
  `right_anwser` varchar(255) DEFAULT NULL,
  `point_deepview` int(11) DEFAULT 0,
  `new` varchar(10) DEFAULT 'true',
  `point_knowledge` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_point`
--

INSERT INTO `user_point` (`id`, `user_id`, `video_id`, `question_id`, `app_id`, `answer_id`, `answer`, `right_anwser`, `point_deepview`, `new`, `point_knowledge`, `created_at`, `updated_at`) VALUES
(1, '844', 105, 1, NULL, 0, NULL, 'false', 10, 'true', 0, '2024-12-03 14:39:10', '2024-12-03 14:39:10'),
(2, '845', 105, 1, NULL, 0, '0', 'false', 10, 'true', 0, '2024-12-03 15:06:27', '2024-12-03 15:06:27');

-- --------------------------------------------------------

--
-- Table structure for table `user_point_total`
--

CREATE TABLE `user_point_total` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL DEFAULT '0',
  `image` text DEFAULT NULL,
  `time` float DEFAULT 0,
  `time_practice` float DEFAULT 0,
  `time_deepview` float DEFAULT 0,
  `name` text DEFAULT NULL,
  `practice_id` varchar(255) DEFAULT NULL,
  `week_id` int(11) DEFAULT 0,
  `book_id` varchar(255) DEFAULT NULL,
  `app_id` int(11) NOT NULL DEFAULT 0,
  `new` varchar(255) DEFAULT 'on',
  `point` int(11) DEFAULT 0,
  `point_deepview` int(11) DEFAULT 0,
  `point_practice` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_type`
--

CREATE TABLE `user_type` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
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
(5, 'Học sinh', 'student', 'on', 'student', '2020-09-18 02:45:43', '2020-09-18 02:45:43'),
(6, 'Học sinh app', 'student_app', 'on', 'student_app', '2020-09-18 02:45:43', '2020-09-18 02:45:43'),
(7, 'Ứng dụng', 'app', 'on', 'app', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` longtext DEFAULT NULL,
  `title_short` varchar(255) DEFAULT NULL,
  `des` longtext DEFAULT NULL,
  `url_video` text DEFAULT NULL,
  `id_youtube` varchar(255) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `orderby` int(11) DEFAULT 0,
  `name_video` varchar(255) DEFAULT NULL,
  `img` longtext DEFAULT NULL,
  `lesson_id` int(11) DEFAULT NULL,
  `url` longtext DEFAULT NULL,
  `point_knowledge` varchar(15) DEFAULT '0',
  `point_deepview` varchar(15) DEFAULT '0',
  `content` longtext DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) NOT NULL DEFAULT 0,
  `index_meta` varchar(100) DEFAULT NULL,
  `title_seo` varchar(500) DEFAULT NULL,
  `des_seo` varchar(500) DEFAULT NULL,
  `key_seo` varchar(500) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `pin` varchar(20) DEFAULT NULL,
  `view` varchar(20) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video`
--

INSERT INTO `video` (`id`, `title`, `title_short`, `des`, `url_video`, `id_youtube`, `source`, `orderby`, `name_video`, `img`, `lesson_id`, `url`, `point_knowledge`, `point_deepview`, `content`, `user_id`, `course_id`, `index_meta`, `title_seo`, `des_seo`, `key_seo`, `status`, `pin`, `view`, `created_at`, `updated_at`) VALUES
(105, 'Đừng vội tin', NULL, NULL, NULL, NULL, NULL, 1, 'v1.mp4', NULL, NULL, NULL, '0', '0', NULL, 1, 38, NULL, NULL, NULL, NULL, 'on', NULL, '6442', '2024-12-02 08:41:57', '2024-12-03 15:06:22');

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
-- Table structure for table `zoom_history`
--

CREATE TABLE `zoom_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT 0,
  `lesson_id` int(11) DEFAULT NULL,
  `learning_roadmap_id` int(11) DEFAULT 0,
  `status` varchar(100) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zoom_history`
--

INSERT INTO `zoom_history` (`id`, `user_id`, `course_id`, `lesson_id`, `learning_roadmap_id`, `status`, `type`, `created_at`, `updated_at`) VALUES
(11, 1, 34, 24, 14, NULL, NULL, '2024-11-19 08:30:47', '2024-11-19 08:30:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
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
-- Indexes for table `exercise_type`
--
ALTER TABLE `exercise_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gift`
--
ALTER TABLE `gift`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `heart_comment`
--
ALTER TABLE `heart_comment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `huyen`
--
ALTER TABLE `huyen`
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
-- Indexes for table `question`
--
ALTER TABLE `question`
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
-- Indexes for table `tinh`
--
ALTER TABLE `tinh`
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
-- Indexes for table `user_point_total`
--
ALTER TABLE `user_point_total`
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
-- Indexes for table `video_tag`
--
ALTER TABLE `video_tag`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `zoom_history`
--
ALTER TABLE `zoom_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `cat`
--
ALTER TABLE `cat`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `config`
--
ALTER TABLE `config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `dislike`
--
ALTER TABLE `dislike`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exercise`
--
ALTER TABLE `exercise`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `exercise_answer`
--
ALTER TABLE `exercise_answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `exercise_page`
--
ALTER TABLE `exercise_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `exercise_question`
--
ALTER TABLE `exercise_question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `exercise_result`
--
ALTER TABLE `exercise_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `exercise_type`
--
ALTER TABLE `exercise_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `gift`
--
ALTER TABLE `gift`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `heart_comment`
--
ALTER TABLE `heart_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `huyen`
--
ALTER TABLE `huyen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=679;

--
-- AUTO_INCREMENT for table `learning_roadmap`
--
ALTER TABLE `learning_roadmap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `learning_roadmap_lesson`
--
ALTER TABLE `learning_roadmap_lesson`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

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
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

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
-- AUTO_INCREMENT for table `slide_img`
--
ALTER TABLE `slide_img`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tag`
--
ALTER TABLE `tag`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tinh`
--
ALTER TABLE `tinh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=846;

--
-- AUTO_INCREMENT for table `user_course`
--
ALTER TABLE `user_course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_point`
--
ALTER TABLE `user_point`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_point_total`
--
ALTER TABLE `user_point_total`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_type`
--
ALTER TABLE `user_type`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `video`
--
ALTER TABLE `video`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `video_cat`
--
ALTER TABLE `video_cat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `video_tag`
--
ALTER TABLE `video_tag`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `zoom_history`
--
ALTER TABLE `zoom_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
