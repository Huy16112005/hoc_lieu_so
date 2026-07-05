-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 03, 2026 at 06:40 PM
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
  `ma_nguoi_dung` int(11) NOT NULL,
  `noi_dung` text NOT NULL,
  `ngay_binh_luan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `binh_luan`
--

INSERT INTO `binh_luan` (`ma_binh_luan`, `ma_tai_lieu`, `ma_nguoi_dung`, `noi_dung`, `ngay_binh_luan`) VALUES
(1, 1, 2, 'Tài liệu dễ hiểu, phù hợp để ôn lại kiến thức cơ bản.', '2026-07-02 07:01:58'),
(2, 2, 1, 'Có thể tham khảo cách trình bày báo cáo thực hành.', '2026-07-02 07:01:58');

-- --------------------------------------------------------

--
-- Table structure for table `danh_gia`
--

CREATE TABLE `danh_gia` (
  `ma_danh_gia` int(11) NOT NULL,
  `ma_tai_lieu` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `so_sao` tinyint(4) NOT NULL CHECK (`so_sao` between 1 and 5),
  `ngay_danh_gia` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danh_gia`
--

INSERT INTO `danh_gia` (`ma_danh_gia`, `ma_tai_lieu`, `ma_nguoi_dung`, `so_sao`, `ngay_danh_gia`) VALUES
(1, 1, 2, 5, '2026-07-02 07:01:58'),
(2, 2, 1, 4, '2026-07-02 07:01:58');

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
(1, NULL, 'Cơ sở dữ liệu', 'Tài liệu liên quan đến môn Cơ sở dữ liệu'),
(2, NULL, 'Lập trình Web', 'Tài liệu liên quan đến môn Lập trình Web'),
(3, NULL, 'Hệ thống thông tin quản lý', 'Tài liệu liên quan đến môn Hệ thống thông tin quản lý'),
(4, NULL, 'Phân tích thiết kế hệ thống', 'Tài liệu liên quan đến môn Phân tích thiết kế hệ thống');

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
(1, 1, 2, '2026-07-02 07:01:58'),
(2, 2, 1, '2026-07-02 07:01:58');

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
(1, 'Giáo trình', 'Tài liệu giáo trình chính hoặc tham khảo'),
(2, 'Bài giảng', 'Slide hoặc tài liệu bài giảng'),
(3, 'Báo cáo thực hành', 'Báo cáo thực hành, bài tập lớn, đồ án mẫu'),
(4, 'Đề cương ôn tập', 'Tài liệu ôn tập kiểm tra, thi cuối kỳ'),
(5, 'Tài liệu tham khảo học thuật', 'Tài liệu tham khảo phục vụ học tập và nghiên cứu');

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
(1, 'Nguyễn Văn A', 'a@student.ctu.edu.vn', '123456', 'B2300001', 1, NULL, 'sinh_vien', 'hoat_dong', '2026-07-02 07:01:58'),
(2, 'Trần Thị B', 'b@student.ctu.edu.vn', '123456', 'B2300002', 1, NULL, 'sinh_vien', 'hoat_dong', '2026-07-02 07:01:58'),
(3, 'Quản trị viên', 'admin@ctu.edu.vn', 'admin123', NULL, 1, NULL, 'quan_tri_vien', 'hoat_dong', '2026-07-02 07:01:58');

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
(1, 'Slide Cơ sở dữ liệu chương 1', 'Tài liệu nhập môn cơ sở dữ liệu', 'csdl_chuong1.pdf', 'uploads/csdl_chuong1.pdf', 1024000, 'pdf', 'cong_khai', 'da_duyet', NULL, 12, 5, '2026-07-02 07:01:58', 1, 2, 1),
(2, 'Báo cáo thực hành Lập trình Web', 'Mẫu báo cáo thực hành môn Lập trình Web', 'baocao_web.pdf', 'uploads/baocao_web.pdf', 2048000, 'pdf', 'cong_khai', 'da_duyet', NULL, 20, 8, '2026-07-02 07:01:58', 2, 3, 2),
(3, 'Ghi chú cá nhân Cơ sở dữ liệu', 'Tài liệu riêng tư của sinh viên', 'ghichu_csdl.pdf', 'uploads/ghichu_csdl.pdf', 512000, 'pdf', 'rieng_tu', 'cho_duyet', NULL, 0, 0, '2026-07-02 07:01:58', 1, 5, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `binh_luan`
--
ALTER TABLE `binh_luan`
  ADD PRIMARY KEY (`ma_binh_luan`),
  ADD KEY `ma_tai_lieu` (`ma_tai_lieu`),
  ADD KEY `ma_nguoi_dung` (`ma_nguoi_dung`);

--
-- Indexes for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`ma_danh_gia`),
  ADD UNIQUE KEY `unique_danh_gia` (`ma_tai_lieu`,`ma_nguoi_dung`),
  ADD UNIQUE KEY `uk_danh_gia` (`ma_tai_lieu`,`ma_nguoi_dung`),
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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `binh_luan`
--
ALTER TABLE `binh_luan`
  MODIFY `ma_binh_luan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `ma_danh_gia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hoc_phan`
--
ALTER TABLE `hoc_phan`
  MODIFY `ma_hoc_phan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lich_su_tai`
--
ALTER TABLE `lich_su_tai`
  MODIFY `ma_lich_su_tai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `loai_tai_lieu`
--
ALTER TABLE `loai_tai_lieu`
  MODIFY `ma_loai_tai_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nganh`
--
ALTER TABLE `nganh`
  MODIFY `ma_nganh` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `ma_nguoi_dung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tai_lieu`
--
ALTER TABLE `tai_lieu`
  MODIFY `ma_tai_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `binh_luan`
--
ALTER TABLE `binh_luan`
  ADD CONSTRAINT `binh_luan_ibfk_1` FOREIGN KEY (`ma_tai_lieu`) REFERENCES `tai_lieu` (`ma_tai_lieu`) ON DELETE CASCADE,
  ADD CONSTRAINT `binh_luan_ibfk_2` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
