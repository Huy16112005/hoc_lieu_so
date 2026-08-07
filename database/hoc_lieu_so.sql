-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 02, 2026 at 11:22 AM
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
(3, 2, NULL, 1, 'Giáo trình này rất hữu ích cho môn Cơ sở dữ liệu.', '2026-07-03 16:54:47'),
(4, 3, NULL, 2, 'Có thể tham khảo cách trình bày báo cáo thực hành.', '2026-07-03 16:54:47'),
(5, 4, NULL, 3, 'Đề cương khá đầy đủ, dễ ôn tập.', '2026-07-03 16:54:47'),
(6, 5, NULL, 1, 'Slide trình bày rõ ràng, dễ theo dõi.', '2026-07-03 16:54:47'),
(7, 6, NULL, 2, 'Đề thi phù hợp để luyện tập trước kỳ thi.', '2026-07-03 16:54:47'),
(9, 22, NULL, 1, 'ê bà ơi', '2026-07-27 19:23:28'),
(19, 22, 9, 2, 'tui nè', '2026-07-27 20:13:53');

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
(3, 2, 1, 5, NULL, '2026-07-03 16:54:47', NULL),
(4, 3, 1, 4, NULL, '2026-07-03 16:54:47', NULL),
(5, 4, 2, 5, NULL, '2026-07-03 16:54:47', NULL),
(6, 5, 1, 5, NULL, '2026-07-03 16:54:47', NULL),
(7, 6, 3, 4, NULL, '2026-07-03 16:54:47', NULL),
(10, 24, 1, 5, '', '2026-07-27 18:46:30', NULL),
(13, 22, 2, 4, 'Nội dung khá đầy đủ, cần thêm một số ví dụ.p', '2026-07-27 19:52:00', NULL),
(14, 22, 3, 3, 'Tài liệu dùng được nhưng một số phần còn ngắn.', '2026-07-25 19:01:29', NULL),
(15, 22, 4, 5, 'Tài liệu rất hữu ích cho việc ôn tập.', '2026-07-24 19:01:29', NULL),
(16, 22, 5, 4, 'Nội dung tốt, bố cục hợp lý.', '2026-07-23 19:01:29', NULL),
(17, 22, 1, 1, 'ok á bà', '2026-07-27 19:30:35', NULL),
(18, 26, 1, 5, '', '2026-07-28 17:43:48', NULL);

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
(1, 'CT101', 'Cơ sở dữ liệu', 'Tài liệu liên quan đến học phần Cơ sở dữ liệu'),
(2, 'CT176', 'Lập trình Web', 'Tài liệu liên quan đến phát triển ứng dụng web'),
(3, 'CT449', 'Blockchain', 'Tài liệu liên quan đến công nghệ chuỗi khối'),
(4, 'CT466', 'Cơ sở dữ liệu phân tán', 'Tài liệu liên quan đến cơ sở dữ liệu phân tán'),
(5, 'CT428', 'Phân tích và thiết kế hệ thống', 'Tài liệu liên quan đến phân tích thiết kế hệ thống'),
(6, 'CT295', 'Hệ quản trị cơ sở dữ liệu', 'Tài liệu liên quan đến quản trị cơ sở dữ liệu'),
(7, 'CT467', 'Khai phá dữ liệu', 'Tài liệu liên quan đến khai phá dữ liệu'),
(8, 'CT475', 'Trí tuệ nhân tạo', 'Tài liệu liên quan đến trí tuệ nhân tạo');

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
(4, 2, 1, '2026-07-03 16:54:47'),
(5, 2, 3, '2026-07-03 16:54:47'),
(6, 3, 1, '2026-07-03 16:54:47'),
(7, 3, 2, '2026-07-03 16:54:47'),
(8, 4, 2, '2026-07-03 16:54:47'),
(9, 5, 1, '2026-07-03 16:54:47'),
(10, 5, 3, '2026-07-03 16:54:47'),
(11, 6, 2, '2026-07-03 16:54:47'),
(13, 22, 1, '2026-07-06 16:46:13'),
(14, 22, 1, '2026-07-06 16:46:27'),
(15, 10, 1, '2026-07-13 19:05:31'),
(16, 29, 1, '2026-07-28 20:01:14');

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
(2, 6, 1, '2026-07-06 23:53:12', NULL),
(20, 5, 1, '2026-07-16 00:13:19', NULL),
(23, 4, 1, '2026-07-21 01:53:19', NULL),
(25, 9, 1, '2026-07-29 03:01:43', '2026-07-29 03:01:43'),
(28, 22, 2, '2026-07-28 02:51:42', NULL),
(30, 26, 1, '2026-07-29 03:01:38', '2026-07-29 03:01:35'),
(33, 20, 1, '2026-07-31 22:07:26', '2026-07-31 22:07:26'),
(34, 29, 1, '2026-07-29 03:04:23', '2026-07-29 03:01:13'),
(35, 24, 1, '2026-07-29 02:48:07', '2026-07-29 02:15:42'),
(36, 11, 1, '2026-07-29 02:05:13', '2026-07-29 01:59:50'),
(37, 21, 1, '2026-07-29 01:15:06', NULL),
(38, 10, 1, '2026-07-29 02:05:16', '2026-07-29 01:59:54'),
(39, 2, 1, '2026-07-29 02:05:18', '2026-07-29 02:05:18'),
(40, 22, 1, '2026-07-29 01:16:54', NULL),
(48, 19, 1, '2026-07-29 02:26:31', '2026-07-29 02:26:31'),
(60, 16, 1, '2026-07-29 04:21:31', '2026-07-29 04:21:03'),
(63, 1, 1, '2026-07-31 22:07:39', '2026-07-31 22:07:39');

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
(1, 'Trương Quốc Huy', 'huy@student.ctu.edu.vn', '$2y$10$gaDwmLGRBkZLfmQomguUbeDsv8fbmZ7hEyXAHOGWmX9dAQV0e9Ni2', 'B2303750', 1, 'K49', 'sinh_vien', 'hoat_dong', '2026-07-03 16:54:47'),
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

INSERT INTO `tai_lieu` (`ma_tai_lieu`, `ten_tai_lieu`, `mo_ta`, `ten_file_goc`, `ten_file_luu`, `kich_thuoc_file`, `dinh_dang_file`, `che_do_chia_se`, `trang_thai_duyet`, `ly_do_tu_choi`, `luot_xem`, `luot_tai`, `ngay_tai_len`, `ma_hoc_phan`, `ma_loai_tai_lieu`, `ma_nguoi_dung`) VALUES
(1, 'Tài liệu UML', 'Tài liệu tham khảo về UML phục vụ học phần Phân tích và thiết kế hệ thống.', 'UML.pdf', 'uploads/UML.pdf', 1000000, 'pdf', 'cong_khai', 'da_duyet', NULL, 26, 10, '2026-07-03 16:54:47', 5, 6, 1),
(2, 'Giáo trình Cơ sở dữ liệu', 'Giáo trình tham khảo môn Cơ sở dữ liệu', 'giao_trinh_csdl.pdf', 'uploads/giao_trinh_csdl.pdf', 3500000, 'pdf', 'cong_khai', 'da_duyet', NULL, 50, 18, '2026-07-03 16:54:47', 1, 1, 2),
(3, 'Báo cáo thực hành Lập trình Web', 'Mẫu báo cáo thực hành môn Lập trình Web', 'bao_cao_web.docx', 'uploads/bao_cao_web.docx', 2048000, 'docx', 'cong_khai', 'da_duyet', NULL, 32, 12, '2026-07-03 16:54:47', 2, 3, 3),
(4, 'Đề cương ôn tập Lập trình Web', 'Tài liệu ôn tập cuối kỳ môn Lập trình Web', 'de_cuong_web.pdf', 'uploads/de_cuong_web.pdf', 1500000, 'pdf', 'cong_khai', 'da_duyet', NULL, 29, 9, '2026-07-03 16:54:47', 2, 4, 1),
(5, 'Slide Blockchain chương 1', 'Giới thiệu tổng quan về Blockchain', 'slide_blockchain_chuong1.pdf', 'uploads/slide_blockchain_chuong1.pdf', 2500000, 'pdf', 'cong_khai', 'da_duyet', NULL, 40, 14, '2026-07-03 16:54:47', 3, 2, 2),
(6, 'Đề thi tham khảo Blockchain', 'Đề thi tham khảo học phần Blockchain', 'de_thi_blockchain.pdf', 'uploads/de_thi_blockchain.pdf', 900000, 'pdf', 'cong_khai', 'da_duyet', NULL, 22, 7, '2026-07-03 16:54:47', 3, 5, 4),
(9, 'Tài liệu UML', 'Tài liệu UML dùng tham khảo cho phân tích thiết kế hệ thống.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 56, 20, '2026-07-04 09:08:35', 1, 6, 1),
(10, 'Slide CSDL chương 2', 'Slide về mô hình quan hệ trong cơ sở dữ liệu.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 38, 15, '2026-07-04 09:08:35', 1, 2, 2),
(11, 'Bài tập SQL cơ bản', 'Tổng hợp bài tập SQL SELECT, WHERE, JOIN.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 29, 11, '2026-07-04 09:08:35', 1, 6, 3),
(12, 'Đề cương ôn tập CSDL', 'Đề cương ôn tập cuối kỳ môn Cơ sở dữ liệu.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 59, 29, '2026-07-04 09:08:35', 1, 4, 1),
(13, 'Đề thi tham khảo CSDL', 'Một số câu hỏi ôn tập và đề thi tham khảo.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 70, 35, '2026-07-04 09:08:35', 1, 5, 2),
(14, 'Báo cáo thực hành SQL', 'Mẫu báo cáo thực hành SQL Server.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 22, 9, '2026-07-04 09:08:35', 1, 3, 3),
(15, 'Tài liệu chuẩn hóa dữ liệu', 'Tài liệu về chuẩn hóa 1NF, 2NF, 3NF.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 20, 8, '2026-07-04 09:08:35', 1, 6, 4),
(16, 'Khóa chính và khóa ngoại', 'Tài liệu giải thích khóa chính, khóa ngoại trong CSDL.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 41, 18, '2026-07-04 09:08:35', 1, 6, 1),
(17, 'Truy vấn JOIN trong SQL', 'Tài liệu minh họa INNER JOIN, LEFT JOIN, RIGHT JOIN.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 38, 16, '2026-07-04 09:08:35', 1, 6, 2),
(18, 'Tổng hợp câu hỏi CSDL', 'Câu hỏi lý thuyết thường gặp trong môn Cơ sở dữ liệu.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'da_duyet', NULL, 46, 21, '2026-07-04 09:08:35', 1, 4, 3),
(19, 'Tài liệu riêng tư test', 'Tài liệu này không hiển thị ngoài cộng đồng.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'rieng_tu', 'da_duyet', NULL, 1, 0, '2026-07-04 09:08:35', 1, 6, 1),
(20, 'Tài liệu chờ duyệt test', 'Tài liệu này đang chờ duyệt nên không hiển thị.', 'UML.pdf', 'uploads/UML.pdf', 1200000, 'pdf', 'cong_khai', 'tu_choi', 'không thích', 3, 0, '2026-07-04 09:08:35', 1, 6, 1),
(21, 'Thực hành Blockchain buổi 6', 'bài thực hành', 'CT099-buoi6.pdf', 'uploads/1783354011_CT099-buoi6.pdf', 2433435, 'pdf', 'rieng_tu', 'da_duyet', NULL, 5, 0, '2026-07-06 16:06:51', 3, 3, 1),
(22, 'blockchain', 'âsaaa', 'CT099-buoi6.pdf', 'uploads/1783354119_CT099-buoi6.pdf', 2433435, 'pdf', 'cong_khai', 'da_duyet', NULL, 14, 2, '2026-07-06 16:08:39', 3, 2, 1),
(23, 'sss', '', 'CT099-buoi5-hopdong-thongminh.pdf', 'uploads/1784569239_CT099-buoi5-hopdong-thongminh.pdf', 2008897, 'pdf', 'rieng_tu', 'da_duyet', NULL, 0, 0, '2026-07-20 17:40:40', 3, 2, 1),
(24, 'mncjidic', '', 'B2303750-TruongQuocHuy-bai6.pdf', 'uploads/1784570127_B2303750-TruongQuocHuy-bai6.pdf', 10920817, 'pdf', 'rieng_tu', 'da_duyet', NULL, 3, 0, '2026-07-20 17:55:27', 3, 2, 1),
(26, 'www', '', 'B2303750-TruongQuocHuy-bai6.pdf', 'uploads/1784570565_B2303750-TruongQuocHuy-bai6.pdf', 10920817, 'pdf', 'cong_khai', 'da_duyet', NULL, 4, 0, '2026-07-20 18:02:45', 3, 3, 1),
(29, 'aaaaaa', '', 'CT099-buoi6.pdf', 'uploads/1785260553_CT099-buoi6.pdf', 2433435, 'pdf', 'rieng_tu', 'da_duyet', NULL, 2, 1, '2026-07-28 17:42:33', 3, 3, 1);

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
(24, 1, 2, '2026-07-15 23:18:49'),
(25, 1, 10, '2026-07-15 23:42:46'),
(28, 1, 11, '2026-07-29 01:14:54');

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `binh_luan`
--
ALTER TABLE `binh_luan`
  MODIFY `ma_binh_luan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `ma_danh_gia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `hoc_phan`
--
ALTER TABLE `hoc_phan`
  MODIFY `ma_hoc_phan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `lich_su_tai`
--
ALTER TABLE `lich_su_tai`
  MODIFY `ma_lich_su_tai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  MODIFY `ma_lich_su_xem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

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
  MODIFY `ma_tai_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tai_lieu_yeu_thich`
--
ALTER TABLE `tai_lieu_yeu_thich`
  MODIFY `ma_yeu_thich` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
