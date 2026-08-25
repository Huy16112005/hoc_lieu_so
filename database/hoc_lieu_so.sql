-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 24, 2026 at 10:11 AM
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
-- Database: `hoc_lieu_so`
--

-- --------------------------------------------------------

--
-- Table structure for table `binh_luan`
--

CREATE TABLE `binh_luan` (
  `ma_binh_luan` int(11) NOT NULL,
  `ma_tai_lieu` int(11) NOT NULL,
  `ma_binh_luan_cha` int(11) DEFAULT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `noi_dung` text NOT NULL,
  `ngay_binh_luan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `binh_luan`
--

INSERT INTO `binh_luan` (`ma_binh_luan`, `ma_tai_lieu`, `ma_binh_luan_cha`, `ma_nguoi_dung`, `noi_dung`, `ngay_binh_luan`) VALUES
(1, 1, NULL, 2, 'Tài liệu dễ hiểu, phù hợp để ôn lại kiến thức cơ bản.', '2026-07-03 16:54:47'),
(2, 1, NULL, 3, 'Cảm ơn bạn đã chia sẻ tài liệu.', '2026-07-03 16:54:47'),
(9, 22, NULL, 1, 'ê bà ơi', '2026-07-27 19:23:28'),
(19, 22, 9, 2, 'tui nè', '2026-07-27 20:13:53'),
(26, 22, 19, 1, 'à hong có gì', '2026-08-14 16:03:39'),
(27, 22, NULL, 1, 'Alo', '2026-08-14 16:15:45'),
(28, 22, 27, 1, 'alooooo', '2026-08-14 16:15:50'),
(30, 10, NULL, 1, 'môn này nên học ai', '2026-08-16 07:39:24'),
(31, 10, 30, 1, 'hong bít', '2026-08-16 07:39:40'),
(32, 9, NULL, 1, 'bạn ơi', '2026-08-23 10:58:35');

-- --------------------------------------------------------

--
-- Table structure for table `danh_gia`
--

CREATE TABLE `danh_gia` (
  `ma_danh_gia` int(11) NOT NULL,
  `ma_tai_lieu` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `so_sao` tinyint(4) NOT NULL CHECK (`so_sao` between 1 and 5),
  `noi_dung_nhan_xet` text DEFAULT NULL,
  `ngay_danh_gia` timestamp NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danh_gia`
--

INSERT INTO `danh_gia` (`ma_danh_gia`, `ma_tai_lieu`, `ma_nguoi_dung`, `so_sao`, `noi_dung_nhan_xet`, `ngay_danh_gia`, `ngay_cap_nhat`) VALUES
(1, 1, 2, 5, NULL, '2026-07-03 16:54:47', NULL),
(2, 1, 3, 4, NULL, '2026-07-03 16:54:47', NULL),
(10, 24, 1, 5, '', '2026-07-27 18:46:30', NULL),
(13, 22, 2, 4, 'Nội dung khá đầy đủ, cần thêm một số ví dụ.p', '2026-07-27 19:52:00', NULL),
(14, 22, 3, 3, 'Tài liệu dùng được nhưng một số phần còn ngắn.', '2026-07-25 19:01:29', NULL),
(15, 22, 4, 5, 'Tài liệu rất hữu ích cho việc ôn tập.', '2026-07-24 19:01:29', NULL),
(16, 22, 5, 4, 'Nội dung tốt, bố cục hợp lý.', '2026-07-23 19:01:29', NULL),
(18, 26, 1, 2, '', '2026-08-03 19:05:54', NULL),
(20, 9, 1, 5, '', '2026-08-10 09:58:30', NULL),
(22, 10, 1, 5, 'cũng ok', '2026-08-14 15:31:36', NULL),
(25, 17, 1, 5, '', '2026-08-14 15:40:07', NULL),
(28, 36, 1, 5, 'ok', '2026-08-14 19:12:57', NULL),
(29, 22, 1, 4, '', '2026-08-16 09:16:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hoc_phan`
--

CREATE TABLE `hoc_phan` (
  `ma_hoc_phan` int(11) NOT NULL,
  `ma_hoc_phan_truong` varchar(30) DEFAULT NULL,
  `ten_hoc_phan` varchar(200) NOT NULL,
  `mo_ta` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hoc_phan`
--

INSERT INTO `hoc_phan` (`ma_hoc_phan`, `ma_hoc_phan_truong`, `ten_hoc_phan`, `mo_ta`) VALUES
(1, 'CT180', 'Cơ sở dữ liệu', 'Tài liệu liên quan đến học phần Cơ sở dữ liệu'),
(2, 'CT188', 'Nhập môn lập trình web', 'Tài liệu liên quan đến học phần Nhập môn lập trình web'),
(3, 'CT099', 'Blockchain và ứng dụng', 'Tài liệu liên quan đến học phần Blockchain và ứng dụng'),
(4, 'CT281', 'Cơ sở dữ liệu phân tán', 'Tài liệu liên quan đến học phần Cơ sở dữ liệu phân tán'),
(5, 'CT296', 'Phân tích & thiết kế hệ thống', 'Tài liệu liên quan đến học phần Phân tích & thiết kế hệ thống'),
(6, 'CT205', 'Quản trị cơ sở dữ liệu', 'Tài liệu liên quan đến học phần Quản trị cơ sở dữ liệu'),
(7, 'CT182', 'Ngôn ngữ mô hình hóa', 'Tài liệu liên quan đến học phần Ngôn ngữ mô hình hóa'),
(8, 'CT274', 'Lập trình cho thiết bị di động', 'Tài liệu liên quan đến học phần Lập trình cho thiết bị di động'),
(9, 'QP010', 'Giáo dục quốc phòng và An ninh 1', 'Tài liệu liên quan đến học phần Giáo dục quốc phòng và An ninh 1'),
(10, 'QP011', 'Giáo dục quốc phòng và An ninh 2', 'Tài liệu liên quan đến học phần Giáo dục quốc phòng và An ninh 2'),
(11, 'QP012', 'Giáo dục quốc phòng và An ninh 3', 'Tài liệu liên quan đến học phần Giáo dục quốc phòng và An ninh 3'),
(12, 'QP013', 'Giáo dục quốc phòng và An ninh 4', 'Tài liệu liên quan đến học phần Giáo dục quốc phòng và An ninh 4'),
(13, 'KL001', 'Pháp luật đại cương', 'Tài liệu liên quan đến học phần Pháp luật đại cương'),
(14, 'TN010', 'Xác suất thống kê', 'Tài liệu liên quan đến học phần Xác suất thống kê'),
(15, 'ML014', 'Triết học Mác - Lênin', 'Tài liệu liên quan đến học phần Triết học Mác - Lênin'),
(16, 'CT101', 'Lập trình căn bản A', 'Tài liệu liên quan đến học phần Lập trình căn bản A'),
(17, 'CT200', 'Nền tảng công nghệ thông tin', 'Tài liệu liên quan đến học phần Nền tảng công nghệ thông tin'),
(18, 'CT100', 'Kỹ năng học đại học', 'Tài liệu liên quan đến học phần Kỹ năng học đại học'),
(19, 'TN001', 'Vi – Tích phân A1', 'Tài liệu liên quan đến học phần Vi – Tích phân A1'),
(20, 'XH023', 'Anh văn căn bản 1', 'Tài liệu liên quan đến học phần Anh văn căn bản 1'),
(21, 'FL001', 'Pháp văn căn bản 1', 'Tài liệu liên quan đến học phần Pháp văn căn bản 1'),
(22, 'ML016', 'Kinh tế chính trị Mác - Lênin', 'Tài liệu liên quan đến học phần Kinh tế chính trị Mác - Lênin'),
(23, 'TN002', 'Vi – Tích phân A2', 'Tài liệu liên quan đến học phần Vi – Tích phân A2'),
(24, 'CT177', 'Cấu trúc dữ liệu', 'Tài liệu liên quan đến học phần Cấu trúc dữ liệu'),
(25, 'CT176', 'Lập trình hướng đối tượng', 'Tài liệu liên quan đến học phần Lập trình hướng đối tượng'),
(26, 'CT190', 'Nhập môn trí tuệ nhân tạo', 'Tài liệu liên quan đến học phần Nhập môn trí tuệ nhân tạo'),
(27, 'ML007', 'Logic học đại cương', 'Tài liệu liên quan đến học phần Logic học đại cương'),
(28, 'XH028', 'Xã hội học đại cương', 'Tài liệu liên quan đến học phần Xã hội học đại cương'),
(29, 'XH011', 'Cơ sở văn hóa Việt Nam', 'Tài liệu liên quan đến học phần Cơ sở văn hóa Việt Nam'),
(30, 'XH012', 'Tiếng Việt thực hành', 'Tài liệu liên quan đến học phần Tiếng Việt thực hành'),
(31, 'XH014', 'Văn bản và lưu trữ đại cương', 'Tài liệu liên quan đến học phần Văn bản và lưu trữ đại cương'),
(32, 'KN001', 'Kỹ năng mềm', 'Tài liệu liên quan đến học phần Kỹ năng mềm'),
(33, 'KN002', 'Đổi mới sáng tạo và khởi nghiệp', 'Tài liệu liên quan đến học phần Đổi mới sáng tạo và khởi nghiệp'),
(34, 'XH024', 'Anh văn căn bản 2', 'Tài liệu liên quan đến học phần Anh văn căn bản 2'),
(35, 'FL002', 'Pháp văn căn bản 2', 'Tài liệu liên quan đến học phần Pháp văn căn bản 2'),
(36, 'CT173', 'Kiến trúc máy tính', 'Tài liệu liên quan đến học phần Kiến trúc máy tính'),
(37, 'XH025', 'Anh văn căn bản 3', 'Tài liệu liên quan đến học phần Anh văn căn bản 3'),
(38, 'FL003', 'Pháp văn căn bản 3', 'Tài liệu liên quan đến học phần Pháp văn căn bản 3'),
(39, 'CT174', 'Phân tích & thiết kế thuật toán', 'Tài liệu liên quan đến học phần Phân tích & thiết kế thuật toán'),
(40, 'ML018', 'Chủ nghĩa xã hội khoa học', 'Tài liệu liên quan đến học phần Chủ nghĩa xã hội khoa học'),
(41, 'TC100', 'Giáo dục thể chất 1', 'Tài liệu liên quan đến học phần Giáo dục thể chất 1'),
(42, 'CT178', 'Nguyên lý hệ điều hành', 'Tài liệu liên quan đến học phần Nguyên lý hệ điều hành'),
(43, 'TC100', 'Giáo dục thể chất 2', 'Tài liệu liên quan đến học phần Giáo dục thể chất 2'),
(44, 'ML019', 'Lịch sử Đảng Cộng sản Việt Nam', 'Tài liệu liên quan đến học phần Lịch sử Đảng Cộng sản Việt Nam'),
(45, 'CT175', 'Lý Thuyết đồ thị', 'Tài liệu liên quan đến học phần Lý Thuyết đồ thị'),
(46, 'TC100', 'Giáo dục thể chất 3', 'Tài liệu liên quan đến học phần Giáo dục thể chất 3'),
(47, 'TN012', 'Đại số tuyến tính & Hình học', 'Tài liệu liên quan đến học phần Đại số tuyến tính & Hình học'),
(48, 'CT112', 'Mạng máy tính', 'Tài liệu liên quan đến học phần Mạng máy tính'),
(49, 'CT179', 'Quản trị hệ thống', 'Tài liệu liên quan đến học phần Quản trị hệ thống'),
(50, 'CT299', 'Phát triển hệ thống web', 'Tài liệu liên quan đến học phần Phát triển hệ thống web'),
(51, 'CT291', 'Lập trình ứng dụng', 'Tài liệu liên quan đến học phần Lập trình ứng dụng'),
(52, 'CT172', 'Toán rời rạc', 'Tài liệu liên quan đến học phần Toán rời rạc'),
(53, 'CT430', 'Phân tích hệ thống hướng đối tượng', 'Tài liệu liên quan đến học phần Phân tích hệ thống hướng đối tượng'),
(54, 'CT273', 'Giao diện người - máy', 'Tài liệu liên quan đến học phần Giao diện người - máy'),
(55, 'CT252', 'Niên luận cơ sở ngành HTTT', 'Tài liệu liên quan đến học phần Niên luận cơ sở ngành HTTT'),
(56, 'ML021', 'Tư tưởng Hồ Chí Minh', 'Tài liệu liên quan đến học phần Tư tưởng Hồ Chí Minh'),
(57, 'CT263', 'Niên luận ngành HTTT', 'Tài liệu liên quan đến học phần Niên luận ngành HTTT'),
(58, 'CT262', 'Phát triển hệ thống thông tin quản lý', 'Tài liệu liên quan đến học phần Phát triển hệ thống thông tin quản lý'),
(59, 'CT258', 'Phát triển hệ thống thương mại điện tử', 'Tài liệu liên quan đến học phần Phát triển hệ thống thương mại điện tử'),
(60, 'CT298', 'Phát triển hệ thống thông tin địa lý', 'Tài liệu liên quan đến học phần Phát triển hệ thống thông tin địa lý'),
(61, 'CT286', 'Kho dữ liệu và OLAP', 'Tài liệu liên quan đến học phần Kho dữ liệu và OLAP'),
(62, 'CT285', 'Hệ thống quản lý sản xuất', 'Tài liệu liên quan đến học phần Hệ thống quản lý sản xuất'),
(63, 'CT255', 'Nghiệp vụ thông minh (Business Intelligence)', 'Tài liệu liên quan đến học phần Nghiệp vụ thông minh (Business Intelligence)'),
(64, 'CT551', 'Luận văn tốt nghiệp – HTTT', 'Tài liệu liên quan đến học phần Luận văn tốt nghiệp – HTTT'),
(65, 'CT503', 'Tiểu luận tốt nghiệp - HTTT', 'Tài liệu liên quan đến học phần Tiểu luận tốt nghiệp - HTTT'),
(66, 'CT254', 'Bảo mật, an toàn HTTT', 'Tài liệu liên quan đến học phần Bảo mật, an toàn HTTT'),
(67, 'CT265', 'Hệ CSDL đa phương tiện', 'Tài liệu liên quan đến học phần Hệ CSDL đa phương tiện'),
(68, 'CT207', 'Phát triển phần mềm mã nguồn mở', 'Tài liệu liên quan đến học phần Phát triển phần mềm mã nguồn mở'),
(69, 'CT280', 'CSDL NoSQL', 'Tài liệu liên quan đến học phần CSDL NoSQL'),
(70, 'CT512', 'Điện toán đám mây và IoT', 'Tài liệu liên quan đến học phần Điện toán đám mây và IoT'),
(71, 'CT513', 'Web ngữ nghĩa và ứng dụng', 'Tài liệu liên quan đến học phần Web ngữ nghĩa và ứng dụng'),
(72, 'CT514', 'Dữ liệu lớn và Chuyển đổi số', 'Tài liệu liên quan đến học phần Dữ liệu lớn và Chuyển đổi số'),
(73, 'CT515', 'Quản trị tri thức', 'Tài liệu liên quan đến học phần Quản trị tri thức'),
(74, 'CT511', 'Thực tập doanh nghiệp - HTTT', 'Tài liệu liên quan đến học phần Thực tập doanh nghiệp - HTTT');

-- --------------------------------------------------------

--
-- Table structure for table `lich_su_tai`
--

CREATE TABLE `lich_su_tai` (
  `ma_lich_su_tai` int(11) NOT NULL,
  `ma_tai_lieu` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) DEFAULT NULL,
  `ngay_tai` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lich_su_tai`
--

INSERT INTO `lich_su_tai` (`ma_lich_su_tai`, `ma_tai_lieu`, `ma_nguoi_dung`, `ngay_tai`) VALUES
(1, 1, 2, '2026-07-03 16:54:47'),
(2, 1, 3, '2026-07-03 16:54:47'),
(3, 1, 4, '2026-07-03 16:54:47'),
(13, 22, 1, '2026-07-06 16:46:13'),
(14, 22, 1, '2026-07-06 16:46:27'),
(15, 10, 1, '2026-07-13 19:05:31'),
(16, 29, 1, '2026-07-28 20:01:14'),
(17, 33, 1, '2026-08-08 16:41:53'),
(18, 26, 1, '2026-08-10 09:37:36'),
(19, 9, 1, '2026-08-23 11:10:06'),
(20, 11, 1, '2026-08-23 11:10:32'),
(21, 12, 1, '2026-08-23 11:10:45'),
(22, 13, 1, '2026-08-23 11:13:20'),
(23, 18, 1, '2026-08-23 11:15:23');

-- --------------------------------------------------------

--
-- Table structure for table `lich_su_xem`
--

CREATE TABLE `lich_su_xem` (
  `ma_lich_su_xem` int(11) NOT NULL,
  `ma_tai_lieu` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `thoi_gian_xem` datetime DEFAULT current_timestamp(),
  `thoi_gian_tinh_luot_xem` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lich_su_xem`
--

INSERT INTO `lich_su_xem` (`ma_lich_su_xem`, `ma_tai_lieu`, `ma_nguoi_dung`, `thoi_gian_xem`, `thoi_gian_tinh_luot_xem`) VALUES
(25, 9, 1, '2026-08-23 18:10:04', '2026-08-23 17:51:15'),
(28, 22, 2, '2026-07-28 02:51:42', NULL),
(30, 26, 1, '2026-08-16 15:55:19', '2026-08-16 15:55:19'),
(34, 29, 1, '2026-08-16 16:06:56', '2026-08-16 15:45:24'),
(35, 24, 1, '2026-07-29 02:48:07', '2026-07-29 02:15:42'),
(36, 11, 1, '2026-08-23 18:13:14', '2026-08-23 18:10:29'),
(37, 21, 1, '2026-07-29 01:15:06', NULL),
(38, 10, 1, '2026-08-23 18:30:21', '2026-08-23 17:50:45'),
(40, 22, 1, '2026-08-16 16:16:07', '2026-08-16 14:37:18'),
(48, 19, 1, '2026-07-29 02:26:31', '2026-07-29 02:26:31'),
(60, 16, 1, '2026-08-14 22:39:50', '2026-08-14 22:32:13'),
(63, 1, 1, '2026-08-08 23:31:38', '2026-08-08 23:31:38'),
(69, 31, 1, '2026-08-02 23:52:20', '2026-08-02 23:46:34'),
(127, 33, 1, '2026-08-23 18:32:58', '2026-08-23 18:32:58'),
(141, 36, 1, '2026-08-23 18:32:46', '2026-08-23 18:32:46'),
(189, 17, 1, '2026-08-23 18:30:14', '2026-08-23 18:30:14'),
(198, 32, 1, '2026-08-16 16:15:55', '2026-08-16 14:42:02'),
(217, 15, 1, '2026-08-15 02:15:30', '2026-08-15 02:15:30'),
(292, 18, 1, '2026-08-23 18:38:06', '2026-08-23 18:15:22'),
(327, 23, 1, '2026-08-16 16:07:00', '2026-08-16 16:07:00'),
(351, 12, 1, '2026-08-23 18:10:41', '2026-08-23 18:10:41'),
(354, 13, 1, '2026-08-23 18:13:19', '2026-08-23 18:13:19');

-- --------------------------------------------------------

--
-- Table structure for table `loai_tai_lieu`
--

CREATE TABLE `loai_tai_lieu` (
  `ma_loai_tai_lieu` int(11) NOT NULL,
  `ten_loai_tai_lieu` varchar(150) NOT NULL,
  `mo_ta` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loai_tai_lieu`
--

INSERT INTO `loai_tai_lieu` (`ma_loai_tai_lieu`, `ten_loai_tai_lieu`, `mo_ta`) VALUES
(1, 'Giáo trình', 'Tài liệu giáo trình chính hoặc giáo trình tham khảo'),
(2, 'Bài giảng', 'Slide hoặc tài liệu bài giảng'),
(3, 'Báo cáo thực hành', 'Báo cáo thực hành, bài tập lớn hoặc đồ án mẫu'),
(4, 'Đề cương ôn tập', 'Tài liệu ôn tập kiểm tra hoặc thi cuối kỳ'),
(5, 'Đề thi', 'Đề thi tham khảo'),
(6, 'Tài liệu tham khảo học thuật', 'Tài liệu tham khảo phục vụ học tập và nghiên cứu');

-- --------------------------------------------------------

--
-- Table structure for table `nganh`
--

CREATE TABLE `nganh` (
  `ma_nganh` int(11) NOT NULL,
  `ten_nganh` varchar(150) NOT NULL,
  `khoa` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nganh`
--

INSERT INTO `nganh` (`ma_nganh`, `ten_nganh`, `khoa`) VALUES
(1, 'Hệ thống thông tin', 'Trường Công nghệ Thông tin và Truyền thông'),
(2, 'Công nghệ thông tin', 'Trường Công nghệ Thông tin và Truyền thông'),
(3, 'Kỹ thuật phần mềm', 'Trường Công nghệ Thông tin và Truyền thông'),
(4, 'Mạng máy tính và truyền thông dữ liệu', 'Trường Công nghệ Thông tin và Truyền thông');

-- --------------------------------------------------------

--
-- Table structure for table `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `ho_ten` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `ma_so_sinh_vien` varchar(30) DEFAULT NULL,
  `ma_nganh` int(11) DEFAULT NULL,
  `khoa_hoc` varchar(20) DEFAULT NULL,
  `vai_tro` enum('sinh_vien','quan_tri_vien') NOT NULL DEFAULT 'sinh_vien',
  `trang_thai` enum('hoat_dong','bi_khoa') NOT NULL DEFAULT 'hoat_dong',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `ma_so_sinh_vien`, `ma_nganh`, `khoa_hoc`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES
(1, 'Trương Quốc Huy', 'huy@student.ctu.edu.vn', '$2y$10$NzyDB1MJq2CSFHxpnZjigOd0Te77NsTi.7dMFCfhFvUoP.EN4fDJq', 'B2303750', 1, 'K49', 'sinh_vien', 'hoat_dong', '2026-07-03 16:54:47'),
(2, 'Nguyễn Văn A', 'a@student.ctu.edu.vn', '$2y$10$0iVF7E8SXScJ9ZGTUAZ7o.GzFxi8EUH3x159ve8LFbPBXLjeONIJS', 'B2300001', 1, 'K49', 'sinh_vien', 'hoat_dong', '2026-07-03 16:54:47'),
(3, 'Trần Thị B', 'b@student.ctu.edu.vn', '$2y$10$0iVF7E8SXScJ9ZGTUAZ7o.GzFxi8EUH3x159ve8LFbPBXLjeONIJS', 'B2300002', 2, 'K49', 'sinh_vien', 'hoat_dong', '2026-07-03 16:54:47'),
(4, 'Lê Văn C', 'c@student.ctu.edu.vn', '$2y$10$0iVF7E8SXScJ9ZGTUAZ7o.GzFxi8EUH3x159ve8LFbPBXLjeONIJS', 'B2200003', 3, 'K48', 'sinh_vien', 'hoat_dong', '2026-07-03 16:54:47'),
(5, 'Quản trị viên', 'admin@ctu.edu.vn', '$2y$10$P1V82QC2fpfLbK80vyGRWeWecmVmXJbgDQaxKzpiQySRD9PrpmcVe', 'ADMINCTU', 1, NULL, 'quan_tri_vien', 'hoat_dong', '2026-07-03 16:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `tai_lieu`
--

CREATE TABLE `tai_lieu` (
  `ma_tai_lieu` int(11) NOT NULL,
  `ten_tai_lieu` varchar(255) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `ten_file_goc` varchar(255) NOT NULL,
  `ten_file_luu` varchar(255) NOT NULL,
  `ten_file_preview` varchar(500) DEFAULT NULL,
  `trang_thai_preview` enum('khong_can','cho_xu_ly','dang_xu_ly','san_sang','that_bai') NOT NULL DEFAULT 'cho_xu_ly',
  `loi_preview` text DEFAULT NULL,
  `kich_thuoc_file` bigint(20) DEFAULT 0,
  `dinh_dang_file` varchar(50) DEFAULT NULL,
  `che_do_chia_se` enum('rieng_tu','cong_khai') NOT NULL DEFAULT 'rieng_tu',
  `trang_thai_duyet` enum('cho_duyet','da_duyet','tu_choi') NOT NULL DEFAULT 'cho_duyet',
  `ly_do_tu_choi` text DEFAULT NULL,
  `luot_xem` int(11) NOT NULL DEFAULT 0,
  `luot_tai` int(11) NOT NULL DEFAULT 0,
  `ngay_tai_len` timestamp NOT NULL DEFAULT current_timestamp(),
  `ma_hoc_phan` int(11) DEFAULT NULL,
  `ma_loai_tai_lieu` int(11) DEFAULT NULL,
  `ma_nguoi_dung` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tai_lieu`
--

INSERT INTO `tai_lieu` (`ma_tai_lieu`, `ten_tai_lieu`, `mo_ta`, `ten_file_goc`, `ten_file_luu`, `ten_file_preview`, `trang_thai_preview`, `loi_preview`, `kich_thuoc_file`, `dinh_dang_file`, `che_do_chia_se`, `trang_thai_duyet`, `ly_do_tu_choi`, `luot_xem`, `luot_tai`, `ngay_tai_len`, `ma_hoc_phan`, `ma_loai_tai_lieu`, `ma_nguoi_dung`) VALUES
(1, 'Tài liệu UML', 'Tài liệu tham khảo về UML phục vụ học phần Phân tích và thiết kế hệ thống.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_5ed2feb99b87_preview.pdf', 'san_sang', NULL, 1000000, 'pdf', 'cong_khai', 'da_duyet', NULL, 28, 10, '2026-07-03 16:54:47', 5, 6, 1),
(9, 'Tài liệu UML', 'Tài liệu UML dùng tham khảo cho phân tích thiết kế hệ thống.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_d3ac9dcae287_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 59, 21, '2026-07-04 09:08:35', 1, 6, 1),
(10, 'Slide CSDL chương 2', 'Slide về mô hình quan hệ trong cơ sở dữ liệu.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_1b6b78f77c92_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 46, 15, '2026-07-04 09:08:35', 1, 2, 2),
(11, 'Bài tập SQL cơ bản', 'Tổng hợp bài tập SQL SELECT, WHERE, JOIN.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_9601388631a9_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 35, 12, '2026-07-04 09:08:35', 1, 6, 3),
(12, 'Đề cương ôn tập CSDL', 'Đề cương ôn tập cuối kỳ môn Cơ sở dữ liệu.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_f872591ccf7c_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 60, 30, '2026-07-04 09:08:35', 1, 4, 1),
(13, 'Đề thi tham khảo CSDL', 'Một số câu hỏi ôn tập và đề thi tham khảo.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_0c97f0a7bf57_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 71, 36, '2026-07-04 09:08:35', 1, 5, 2),
(14, 'Báo cáo thực hành SQL', 'Mẫu báo cáo thực hành SQL Server.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_dde48ae1a79f_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 22, 9, '2026-07-04 09:08:35', 1, 3, 3),
(15, 'Tài liệu chuẩn hóa dữ liệu', 'Tài liệu về chuẩn hóa 1NF, 2NF, 3NF.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_ba873beee3eb_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 21, 8, '2026-07-04 09:08:35', 1, 6, 4),
(16, 'Khóa chính và khóa ngoại', 'Tài liệu giải thích khóa chính, khóa ngoại trong CSDL.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_e00c19ee05fe_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 42, 18, '2026-07-04 09:08:35', 1, 6, 1),
(17, 'Truy vấn JOIN trong SQL', 'Tài liệu minh họa INNER JOIN, LEFT JOIN, RIGHT JOIN.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_c53a3b5cdc59_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 40, 16, '2026-07-04 09:08:35', 1, 6, 2),
(18, 'Tổng hợp câu hỏi CSDL', 'Câu hỏi lý thuyết thường gặp trong môn Cơ sở dữ liệu.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_7bcc54256d86_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 48, 22, '2026-07-04 09:08:35', 1, 4, 3),
(19, 'Tài liệu riêng tư test', 'Tài liệu này không hiển thị ngoài cộng đồng.', 'UML.pdf', 'uploads/UML.pdf', 'uploads/previews/1785702454_2f8eef7fcf42_preview.pdf', 'san_sang', NULL, 1200000, 'pdf', 'rieng_tu', 'da_duyet', NULL, 1, 0, '2026-07-04 09:08:35', 1, 6, 1),
(21, 'Thực hành Blockchain buổi 6', 'bài thực hành', 'CT099-buoi6.pdf', 'uploads/1783354011_CT099-buoi6.pdf', 'uploads/previews/1785702454_10cfed1f2dd0_preview.pdf', 'san_sang', NULL, 2433435, 'pdf', 'rieng_tu', 'da_duyet', NULL, 5, 0, '2026-07-06 16:06:51', 3, 3, 1),
(22, 'blockchain', 'âsaaa', 'CT099-buoi6.pdf', 'uploads/1783354119_CT099-buoi6.pdf', 'uploads/previews/1785702455_09c6de9e88e7_preview.pdf', 'san_sang', NULL, 2433435, 'pdf', 'cong_khai', 'da_duyet', NULL, 19, 2, '2026-07-06 16:08:39', 3, 2, 1),
(23, 'sss', '', 'CT099-buoi5-hopdong-thongminh.pdf', 'uploads/1784569239_CT099-buoi5-hopdong-thongminh.pdf', 'uploads/previews/1785702455_001223ec612c_preview.pdf', 'san_sang', NULL, 2008897, 'pdf', 'rieng_tu', 'da_duyet', NULL, 1, 0, '2026-07-20 17:40:40', 3, 2, 1),
(24, 'mncjidic', '', 'B2303750-TruongQuocHuy-bai6.pdf', 'uploads/1784570127_B2303750-TruongQuocHuy-bai6.pdf', 'uploads/previews/1785702455_c5286477d994_preview.pdf', 'san_sang', NULL, 10920817, 'pdf', 'rieng_tu', 'da_duyet', NULL, 3, 0, '2026-07-20 17:55:27', 3, 2, 1),
(26, 'www', '', 'B2303750-TruongQuocHuy-bai6.pdf', 'uploads/1784570565_B2303750-TruongQuocHuy-bai6.pdf', 'uploads/previews/1785702455_62f9efa700b7_preview.pdf', 'san_sang', NULL, 10920817, 'pdf', 'cong_khai', 'da_duyet', NULL, 11, 1, '2026-07-20 18:02:45', 3, 3, 1),
(29, 'aaaaaa', '', 'CT099-buoi6.pdf', 'uploads/1785260553_CT099-buoi6.pdf', 'uploads/previews/1785702455_8a5ca8a84340_preview.pdf', 'san_sang', NULL, 2433435, 'pdf', 'rieng_tu', 'da_duyet', NULL, 6, 1, '2026-07-28 17:42:33', 3, 3, 1),
(31, 'đồ án nft', 'môn blockchain', 'moi nhat tren doi.docx', 'uploads/1785667034_moi_nhat_tren_doi.docx', 'uploads/previews/1785702455_3ba44823fa09_preview.pdf', 'san_sang', NULL, 17378797, 'docx', 'cong_khai', 'tu_choi', 'nội dung không phù hợp', 2, 0, '2026-08-02 10:37:14', 3, 3, 1),
(32, 'đồ án Ứng dụng danh bạ đơn giản', '', 'bao_cao_nhom_10.docx', 'uploads/1785693402_bao_cao_nhom_10.docx', 'uploads/previews/1785702465_e7236aee7a1b_preview.pdf', 'san_sang', NULL, 613931, 'docx', 'cong_khai', 'da_duyet', NULL, 3, 0, '2026-08-02 17:56:42', 8, 3, 1),
(33, 'ứng dụng danh bạ', '', 'ĐẠI HỌC CẦN THƠ.docx', 'uploads/1785694561_0a0c29ab______I_H___C_C___N_TH__.docx', 'uploads/previews/1785702468_cd0ea71ca70c_preview.pdf', 'san_sang', NULL, 47640, 'docx', 'rieng_tu', 'da_duyet', NULL, 5, 1, '2026-08-02 18:16:01', 4, 4, 1),
(36, 'lập trình thiết bị di động', 'báo cáo', 'bao_cao_nhom_10.docx', 'uploads/1785703541_d5f489fc_bao_cao_nhom_10.docx', 'uploads/previews/1785703544_c21538da4641_preview.pdf', 'san_sang', NULL, 613931, 'docx', 'cong_khai', 'da_duyet', NULL, 6, 0, '2026-08-02 20:45:41', 8, 3, 1),
(38, 'Tài liệu Ngôn ngữ mô hình hoá', '', 'CSDL_PT2.docx', 'uploads/1786725593_eecf67db_CSDL_PT2.docx', 'uploads/previews/1786725597_df8965337869_preview.pdf', 'san_sang', NULL, 9595150, 'docx', 'cong_khai', 'cho_duyet', NULL, 0, 0, '2026-08-14 16:39:53', 7, 2, 1),
(41, 'Blockchain', 'blockchain và ứng dụngg', 'nhom08_v2.docx', 'uploads/1787479807_9bc40e68_nhom08_v2.docx', 'uploads/previews/1787479810_d90a58ae8a0b_preview.pdf', 'san_sang', NULL, 15313832, 'docx', 'cong_khai', 'cho_duyet', NULL, 0, 0, '2026-08-23 10:10:07', 3, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tai_lieu_yeu_thich`
--

CREATE TABLE `tai_lieu_yeu_thich` (
  `ma_yeu_thich` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_tai_lieu` int(11) NOT NULL,
  `ngay_yeu_thich` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tai_lieu_yeu_thich`
--

INSERT INTO `tai_lieu_yeu_thich` (`ma_yeu_thich`, `ma_nguoi_dung`, `ma_tai_lieu`, `ngay_yeu_thich`) VALUES
(28, 1, 11, '2026-07-29 01:14:54'),
(31, 1, 10, '2026-08-14 22:31:46'),
(32, 1, 17, '2026-08-14 22:40:04'),
(33, 1, 18, '2026-08-23 18:38:08');

-- --------------------------------------------------------

--
-- Table structure for table `thong_bao`
--

CREATE TABLE `thong_bao` (
  `ma_thong_bao` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_tai_lieu` int(11) DEFAULT NULL,
  `loai_thong_bao` enum('tai_lieu_duoc_duyet','tai_lieu_bi_tu_choi') NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `da_doc` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thong_bao`
--

INSERT INTO `thong_bao` (`ma_thong_bao`, `ma_nguoi_dung`, `ma_tai_lieu`, `loai_thong_bao`, `tieu_de`, `noi_dung`, `da_doc`, `ngay_tao`) VALUES
(2, 1, 31, 'tai_lieu_bi_tu_choi', 'Tài liệu bị từ chối', 'Tài liệu “đồ án nft” chưa được phê duyệt. Lý do: nội dung không phù hợp', 1, '2026-08-02 10:38:42'),
(3, 1, 36, 'tai_lieu_duoc_duyet', 'Tài liệu đã được duyệt', 'Tài liệu “lập trình thiết bị di động” đã được quản trị viên phê duyệt.', 1, '2026-08-08 16:34:59'),
(4, 1, 32, 'tai_lieu_duoc_duyet', 'Tài liệu đã được duyệt', 'Tài liệu “đồ án Ứng dụng danh bạ đơn giản” đã được quản trị viên phê duyệt.', 1, '2026-08-08 16:35:21'),
(5, 1, 33, 'tai_lieu_duoc_duyet', 'Tài liệu đã được duyệt', 'Tài liệu “ứng dụng danh bạ” đã được quản trị viên phê duyệt.', 1, '2026-08-08 16:35:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `binh_luan`
--
ALTER TABLE `binh_luan`
  ADD PRIMARY KEY (`ma_binh_luan`),
  ADD KEY `ma_tai_lieu` (`ma_tai_lieu`),
  ADD KEY `ma_nguoi_dung` (`ma_nguoi_dung`),
  ADD KEY `idx_binh_luan_cha` (`ma_binh_luan_cha`);

--
-- Indexes for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`ma_danh_gia`),
  ADD UNIQUE KEY `unique_danh_gia` (`ma_tai_lieu`,`ma_nguoi_dung`),
  ADD KEY `ma_nguoi_dung` (`ma_nguoi_dung`);

--
-- Indexes for table `hoc_phan`
--
ALTER TABLE `hoc_phan`
  ADD PRIMARY KEY (`ma_hoc_phan`);

--
-- Indexes for table `lich_su_tai`
--
ALTER TABLE `lich_su_tai`
  ADD PRIMARY KEY (`ma_lich_su_tai`),
  ADD KEY `ma_tai_lieu` (`ma_tai_lieu`),
  ADD KEY `ma_nguoi_dung` (`ma_nguoi_dung`);

--
-- Indexes for table `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  ADD PRIMARY KEY (`ma_lich_su_xem`),
  ADD UNIQUE KEY `uq_lich_su_xem` (`ma_nguoi_dung`,`ma_tai_lieu`),
  ADD KEY `lich_su_xem_ibfk_1` (`ma_tai_lieu`);

--
-- Indexes for table `loai_tai_lieu`
--
ALTER TABLE `loai_tai_lieu`
  ADD PRIMARY KEY (`ma_loai_tai_lieu`);

--
-- Indexes for table `nganh`
--
ALTER TABLE `nganh`
  ADD PRIMARY KEY (`ma_nganh`);

--
-- Indexes for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`ma_nguoi_dung`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `uq_nguoi_dung_mssv` (`ma_so_sinh_vien`),
  ADD KEY `fk_nguoi_dung_nganh` (`ma_nganh`);

--
-- Indexes for table `tai_lieu`
--
ALTER TABLE `tai_lieu`
  ADD PRIMARY KEY (`ma_tai_lieu`),
  ADD KEY `ma_hoc_phan` (`ma_hoc_phan`),
  ADD KEY `ma_loai_tai_lieu` (`ma_loai_tai_lieu`),
  ADD KEY `ma_nguoi_dung` (`ma_nguoi_dung`);

--
-- Indexes for table `tai_lieu_yeu_thich`
--
ALTER TABLE `tai_lieu_yeu_thich`
  ADD PRIMARY KEY (`ma_yeu_thich`),
  ADD UNIQUE KEY `uq_nguoidung_tailieu` (`ma_nguoi_dung`,`ma_tai_lieu`),
  ADD KEY `fk_yeuthich_tailieu` (`ma_tai_lieu`);

--
-- Indexes for table `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`ma_thong_bao`),
  ADD KEY `fk_thong_bao_nguoi_dung` (`ma_nguoi_dung`),
  ADD KEY `fk_thong_bao_tai_lieu` (`ma_tai_lieu`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `binh_luan`
--
ALTER TABLE `binh_luan`
  MODIFY `ma_binh_luan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `ma_danh_gia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `hoc_phan`
--
ALTER TABLE `hoc_phan`
  MODIFY `ma_hoc_phan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `lich_su_tai`
--
ALTER TABLE `lich_su_tai`
  MODIFY `ma_lich_su_tai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  MODIFY `ma_lich_su_xem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=361;

--
-- AUTO_INCREMENT for table `loai_tai_lieu`
--
ALTER TABLE `loai_tai_lieu`
  MODIFY `ma_loai_tai_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `nganh`
--
ALTER TABLE `nganh`
  MODIFY `ma_nganh` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `ma_nguoi_dung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tai_lieu`
--
ALTER TABLE `tai_lieu`
  MODIFY `ma_tai_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tai_lieu_yeu_thich`
--
ALTER TABLE `tai_lieu_yeu_thich`
  MODIFY `ma_yeu_thich` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `ma_thong_bao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `binh_luan`
--
ALTER TABLE `binh_luan`
  ADD CONSTRAINT `binh_luan_ibfk_1` FOREIGN KEY (`ma_tai_lieu`) REFERENCES `tai_lieu` (`ma_tai_lieu`) ON DELETE CASCADE,
  ADD CONSTRAINT `binh_luan_ibfk_2` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_binh_luan_cha` FOREIGN KEY (`ma_binh_luan_cha`) REFERENCES `binh_luan` (`ma_binh_luan`) ON DELETE CASCADE;

--
-- Constraints for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD CONSTRAINT `danh_gia_ibfk_1` FOREIGN KEY (`ma_tai_lieu`) REFERENCES `tai_lieu` (`ma_tai_lieu`) ON DELETE CASCADE,
  ADD CONSTRAINT `danh_gia_ibfk_2` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE;

--
-- Constraints for table `lich_su_tai`
--
ALTER TABLE `lich_su_tai`
  ADD CONSTRAINT `lich_su_tai_ibfk_1` FOREIGN KEY (`ma_tai_lieu`) REFERENCES `tai_lieu` (`ma_tai_lieu`) ON DELETE CASCADE,
  ADD CONSTRAINT `lich_su_tai_ibfk_2` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE SET NULL;

--
-- Constraints for table `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  ADD CONSTRAINT `lich_su_xem_ibfk_1` FOREIGN KEY (`ma_tai_lieu`) REFERENCES `tai_lieu` (`ma_tai_lieu`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `lich_su_xem_ibfk_2` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`);

--
-- Constraints for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD CONSTRAINT `fk_nguoi_dung_nganh` FOREIGN KEY (`ma_nganh`) REFERENCES `nganh` (`ma_nganh`);

--
-- Constraints for table `tai_lieu`
--
ALTER TABLE `tai_lieu`
  ADD CONSTRAINT `tai_lieu_ibfk_1` FOREIGN KEY (`ma_hoc_phan`) REFERENCES `hoc_phan` (`ma_hoc_phan`) ON DELETE SET NULL,
  ADD CONSTRAINT `tai_lieu_ibfk_2` FOREIGN KEY (`ma_loai_tai_lieu`) REFERENCES `loai_tai_lieu` (`ma_loai_tai_lieu`) ON DELETE SET NULL,
  ADD CONSTRAINT `tai_lieu_ibfk_3` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE;

--
-- Constraints for table `tai_lieu_yeu_thich`
--
ALTER TABLE `tai_lieu_yeu_thich`
  ADD CONSTRAINT `fk_yeuthich_nguoidung` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_yeuthich_tailieu` FOREIGN KEY (`ma_tai_lieu`) REFERENCES `tai_lieu` (`ma_tai_lieu`) ON DELETE CASCADE;

--
-- Constraints for table `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `fk_thong_bao_nguoi_dung` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_thong_bao_tai_lieu` FOREIGN KEY (`ma_tai_lieu`) REFERENCES `tai_lieu` (`ma_tai_lieu`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
