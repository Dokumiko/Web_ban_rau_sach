-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 14, 2026 lúc 09:58 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `banthucpham`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `binhluan`
--

CREATE TABLE `binhluan` (
  `ID_BinhLuan` int(11) NOT NULL,
  `ID_ThanhVien` int(11) NOT NULL,
  `ID_SanPham` int(11) NOT NULL,
  `NoiDung` varchar(100) NOT NULL,
  `ThoiGianBinhLuan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `binhluan`
--

INSERT INTO `binhluan` (`ID_BinhLuan`, `ID_ThanhVien`, `ID_SanPham`, `NoiDung`, `ThoiGianBinhLuan`) VALUES
(1, 1, 1002, 'Rau rất tươi, giao hàng nhanh', '2025-12-06 07:56:56'),
(13, 1, 2003, 'Bầu nấu canh rất ngọt', '2025-12-08 06:38:42'),
(14, 1, 2003, '123', '2025-12-08 06:39:11'),
(15, 1, 2003, '123', '2025-12-08 06:39:55'),
(16, 1, 2003, '123', '2025-12-08 06:40:21'),
(17, 2, 1003, 'Cải bẹ muối dưa tuyệt vời', '2025-12-08 07:10:22'),
(18, 1, 1001, 'Bắp cải giòn ngon', '2025-12-08 07:10:52'),
(19, 2, 2002, 'Cà chua chín mọng, rất thích', '2025-12-08 07:11:04'),
(20, 1, 2001, 'Mướp đắng ít đắng, dễ ăn', '2025-12-08 07:11:13'),
(21, 2, 3002, 'Khoai tây bở, ngon', '2025-12-08 07:11:25'),
(22, 1, 3001, 'Su hào rất non', '2025-12-08 07:11:39'),
(23, 1, 1001, '123', '2025-12-08 07:12:15'),
(24, 4, 1002, '123', '2025-12-08 07:13:18'),
(25, 4, 1002, '123112312312', '2025-12-12 08:35:05'),
(26, 4, 2002, 'asd', '2025-12-21 18:48:38'),
(27, 4, 1001, 'cái này pro vip quá', '2025-12-24 08:20:17'),
(28, 8, 1002, 'ngon quá', '2025-12-25 08:27:39'),
(29, 8, 1002, 'ngonnnnnnnnnnnnnn\r\n', '2025-12-27 13:43:57'),
(30, 8, 1002, 'sản phẩm này tuyệt vời', '2025-12-28 08:23:13'),
(31, 10, 1002, 'ngon vai nha\r\n', '2025-12-28 16:16:54'),
(32, 11, 3001, 'rát ngon', '2025-12-28 14:56:57'),
(33, 11, 2002, '', '2025-12-28 14:59:10'),
(34, 11, 1001, '', '2026-01-08 12:06:20'),
(35, 11, 1001, '', '2026-01-09 16:46:22'),
(36, 11, 1001, 'ứd', '2026-01-09 16:46:27'),
(37, 11, 1001, 'd', '2026-01-11 13:53:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitiethoadon`
--

CREATE TABLE `chitiethoadon` (
  `ID_HoaDon` int(11) NOT NULL,
  `ID_ThanhVien` int(11) NOT NULL,
  `ID_SanPham` int(11) NOT NULL,
  `TenSanPham` varchar(30) NOT NULL,
  `GiaBan` float NOT NULL,
  `SoLuong` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitiethoadon`
--

INSERT INTO `chitiethoadon` (`ID_HoaDon`, `ID_ThanhVien`, `ID_SanPham`, `TenSanPham`, `GiaBan`, `SoLuong`) VALUES
(83, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(83, 11, 3014, 'Rau Ngót Nhật', 15000, 1),
(85, 11, 2001, 'Mướp Đắng Hưng Yên', 18000, 1),
(86, 11, 3013, 'Cà Rốt Hải Dương', 25000, 1),
(87, 11, 3013, 'Cà Rốt Hải Dương', 25000, 1),
(88, 11, 3013, 'Cà Rốt Hải Dương', 25000, 1),
(89, 11, 3013, 'Cà Rốt Hải Dương', 25000, 1),
(90, 11, 3002, 'Khoai Tây Bắc', 25000, 1),
(91, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(94, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(94, 11, 1003, 'Cải Bẹ Đông Dư', 35500, 2),
(95, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(96, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(97, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(98, 11, 1003, 'Cải Bẹ Đông Dư', 35500, 1),
(99, 11, 1003, 'Cải Bẹ Đông Dư', 35500, 1),
(100, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(101, 11, 2001, 'Mướp Đắng', 18000, 1),
(102, 11, 3001, 'Su Hào Hà Nội', 15000, 1),
(103, 11, 2002, 'Cà Chua Bắc Giang', 18000, 1),
(104, 11, 2002, 'Cà Chua Bắc Giang', 18000, 1),
(105, 11, 3013, 'Cà Rốt Hải Dương', 25000, 5),
(106, 11, 4002, 'Nấm Hương Tươi', 45000, 1),
(107, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(108, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(109, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(110, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(111, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(112, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(113, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(114, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(115, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(116, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(117, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(118, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(119, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(120, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(121, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(122, 11, 4002, 'Nấm Hương Tươi', 45000, 1),
(123, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(124, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(125, 11, 2002, 'Cà Chua Bắc Giang', 18000, 1),
(126, 11, 3013, 'Cà Rốt Hải Dương', 25000, 1),
(127, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(128, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(129, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(130, 11, 3014, 'Rau Ngót Nhật', 15000, 1),
(131, 11, 3014, 'Rau Ngót Nhật', 15000, 1),
(132, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(133, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(134, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(135, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 2),
(136, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 3),
(137, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 4),
(138, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(139, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(140, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 2),
(141, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(142, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(143, 11, 1003, 'Cải Bẹ Đông Dư', 35500, 1),
(144, 11, 2001, 'Mướp Đắng', 18000, 1),
(145, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(146, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(147, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(148, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(149, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(150, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(151, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(152, 11, 4002, 'Nấm Hương Tươi', 45000, 1),
(153, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(154, 11, 1002, 'Đậu Que Hòa Bình', 35000, 3),
(154, 11, 2001, 'Mướp Đắng', 18000, 1),
(154, 11, 2003, 'Bầu Sao Hà Nội', 20000, 3),
(155, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(156, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(157, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(157, 11, 3013, 'Cà Rốt Hải Dương', 25000, 1),
(157, 11, 4002, 'Nấm Hương Tươi', 45000, 1),
(158, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(159, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(160, 11, 1003, 'Cải Bẹ Đông Dư', 35500, 1),
(161, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(162, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(163, 11, 1002, 'Đậu Que Hòa Bình', 35000, 1),
(164, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(165, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(166, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(167, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(168, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 2),
(169, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 2),
(170, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(171, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(172, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1),
(173, 11, 1001, 'Bắp Cải Tím Sapa', 50000, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieunhap`
--

CREATE TABLE `chitietphieunhap` (
  `ID_PhieuNhap` int(11) NOT NULL,
  `ID_SanPham` int(11) NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `DonGiaNhap` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhmuc`
--

CREATE TABLE `danhmuc` (
  `ID_DanhMuc` int(11) NOT NULL,
  `TenDanhMuc` varchar(50) NOT NULL,
  `Mota` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
--

INSERT INTO `danhmuc` (`ID_DanhMuc`, `TenDanhMuc`, `Mota`) VALUES
(1, 'Rau Lá Xanh', 'Các loại rau ăn lá giàu vitamin, chất xơ, tốt cho hệ tiêu hóa và tim mạch.'),
(2, 'Củ, Quả', 'Nguồn cung cấp tinh bột, vitamin A, C và khoáng chất thiết yếu.'),
(3, 'Rau Gia Vị & Nấm', 'Các loại rau gia vị đặc trưng miền Bắc và các loại nấm tươi ngon.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoadon`
--

CREATE TABLE `hoadon` (
  `ID_HoaDon` int(11) NOT NULL,
  `ID_ThanhVien` int(11) NOT NULL,
  `ThoiGianLap` datetime NOT NULL,
  `DiaChi` varchar(100) NOT NULL,
  `GhiChu` varchar(255) NOT NULL,
  `GiaTien` float NOT NULL,
  `SoDienThoai` varchar(15) NOT NULL,
  `XuLy` tinyint(1) NOT NULL,
  `HinhThucThanhToan` varchar(50) DEFAULT 'Tiền mặt' COMMENT 'Tiền mặt hoặc Chuyển khoản',
  `TrangThaiThanhToan` tinyint(4) DEFAULT 0 COMMENT '0: Chưa TT, 1: Đã TT',
  `TrangThaiDonHang` int(11) DEFAULT 0 COMMENT '0: Mới, 1: Đã duyệt/Đóng gói, 2: Đang giao, 3: Hoàn thành, 4: Hủy, 5: Hoàn trả',
  `TenShipper` varchar(50) DEFAULT NULL COMMENT 'Tên tài xế hoặc Hãng vận chuyển',
  `SDTShipper` varchar(20) DEFAULT NULL COMMENT 'Số điện thoại liên hệ shipper'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hoadon`
--

INSERT INTO `hoadon` (`ID_HoaDon`, `ID_ThanhVien`, `ThoiGianLap`, `DiaChi`, `GhiChu`, `GiaTien`, `SoDienThoai`, `XuLy`, `HinhThucThanhToan`, `TrangThaiThanhToan`, `TrangThaiDonHang`, `TenShipper`, `SDTShipper`) VALUES
(1, 1, '2025-12-06 12:55:18', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 0, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(2, 1, '2025-12-06 12:56:40', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 0, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(5, 1, '2025-12-06 15:52:03', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 0, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(6, 1, '2025-12-06 15:56:12', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 96000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(7, 1, '2025-12-06 15:58:38', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 96000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(8, 1, '2025-12-06 16:29:49', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 96000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(9, 1, '2025-12-06 16:49:09', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 238000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(10, 1, '2025-12-06 17:24:16', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 238000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(11, 1, '2025-12-06 17:28:58', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 128000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(12, 1, '2025-12-06 17:29:42', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 128000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(13, 1, '2025-12-06 17:33:29', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 128000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(14, 1, '2025-12-06 17:34:49', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 42000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(15, 1, '2025-12-06 17:37:32', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(16, 1, '2025-12-06 17:40:15', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(17, 1, '2025-12-06 17:41:18', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(18, 1, '2025-12-06 17:47:26', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 290000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(29, 1, '2025-12-08 04:02:57', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 540000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(30, 1, '2025-12-08 04:03:04', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 540000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(31, 1, '2025-12-08 04:45:04', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 64000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(32, 1, '2025-12-08 04:45:08', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 64000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(33, 1, '2025-12-08 05:09:47', 'Ngô Quyền, Hải Phòng', 'asdasdasd123123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(34, 1, '2025-12-08 05:45:04', 'Ngô Quyền, Hải Phòng', '123123', 64000, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(35, 4, '2025-12-08 08:20:30', 'Đống Đa, Hà Nội', '', 35500, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(36, 1, '2025-12-08 08:31:03', 'Ngô Quyền, Hải Phòng', '', 10500, '0382460421', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(37, 4, '2025-12-08 08:36:57', 'Đống Đa, Hà Nội', '', 10500, '0767772112', 1, 'Tiền mặt', 0, 5, 'dsa', '321'),
(38, 4, '2025-12-12 08:35:34', 'Đống Đa, Hà Nội', '', 90000, '0767772112', 1, 'Tiền mặt', 1, 3, 'a', '312'),
(39, 4, '2025-12-21 18:52:37', 'Đống Đa, Hà Nội', '', 184875, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(40, 4, '2025-12-21 18:57:16', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(41, 4, '2025-12-21 18:57:23', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(42, 4, '2025-12-21 18:57:29', 'Đống Đa, Hà Nội', '123', 111250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(43, 4, '2025-12-21 18:58:49', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(44, 4, '2025-12-21 19:17:25', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(45, 4, '2025-12-21 19:17:52', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(46, 4, '2025-12-21 19:19:51', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(47, 4, '2025-12-21 19:22:01', 'Đống Đa, Hà Nội', '', 64000, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(48, 5, '2025-12-21 19:49:58', 'Đống Đa, Hà Nội', '', 118000, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(49, 5, '2025-12-21 19:56:14', 'Đống Đa, Hà Nội', '', 32000, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(50, 5, '2025-12-21 20:08:31', 'Đống Đa, Hà Nội', '', 87625, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(51, 5, '2025-12-21 20:17:32', 'Đống Đa, Hà Nội', '', 143250, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(52, 5, '2025-12-21 20:23:35', 'Đống Đa, Hà Nội', '', 32000, '0767772112', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(53, 4, '2025-12-21 20:29:19', 'Đống Đa, Hà Nội', '', 64000, '0767772112', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(54, 4, '2025-12-24 04:16:03', 'Đống Đa, Hà Nội', '', 180500, '0767772112', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(55, 4, '2025-12-24 04:16:43', 'Đống Đa, Hà Nội', '', 192000, '0767772112', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(57, 4, '2025-12-24 05:23:23', 'Đống Đa, Hà Nội', '', 35500, '0767772112', 2, 'Tiền mặt', 0, 1, NULL, NULL),
(59, 4, '2025-12-24 08:15:04', 'Đống Đa, Hà Nội', '', 71000, '0767772112', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(60, 4, '2025-12-24 08:18:33', 'Đống Đa, Hà Nội', '', 35000, '0767772112', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(61, 4, '2025-12-24 08:19:26', 'Đống Đa, Hà Nội', '', 70000, '0767772112', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(62, 4, '2025-12-24 08:23:43', 'Đống Đa, Hà Nội', '', 120000, '0767772112', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(63, 1, '2025-12-24 14:01:35', 'Ngô Quyền, Hải Phòng', '', 35500, '0375522116', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(64, 1, '2025-12-24 14:15:14', 'Ngô Quyền, Hải Phòng', '', 70500, '0375522116', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(65, 1, '2025-12-24 14:15:56', 'Ngô Quyền, Hải Phòng', '', 120500, '0375522116', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(66, 1, '2025-12-24 14:17:46', 'Ngô Quyền, Hải Phòng', '', 35000, '0375522116', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(67, 1, '2025-12-24 14:20:42', 'Ngô Quyền, Hải Phòng', '', 35000, '0375522116', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(68, 1, '2025-12-24 14:23:42', 'Ngô Quyền, Hải Phòng', '', 70000, '0375522116', 2, 'Tiền mặt', 0, 1, NULL, NULL),
(69, 4, '2025-12-24 14:38:07', 'Đống Đa, Hà Nội', '', 35000, '0767772112', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(70, 4, '2025-12-24 14:43:11', 'Đống Đa, Hà Nội', '', 400000, '0767772112', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(71, 4, '2025-12-24 14:49:13', 'Đống Đa, Hà Nội', '', 105000, '0767772112', 1, 'Tiền mặt', 1, 4, NULL, NULL),
(72, 7, '2025-12-25 08:08:20', 'Đống Đa, Hà Nội', '', 430000, '0767772112', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(73, 7, '2025-12-25 08:09:37', 'Đống Đa, Hà Nội', '', 440500, '0767772112', 1, 'Tiền mặt', 1, 1, NULL, NULL),
(74, 8, '2025-12-25 08:10:17', 'Đống Đa, Hà Nội', '', 105000, '0767772112', 2, 'Tiền mặt', 0, 4, NULL, NULL),
(75, 8, '2025-12-25 08:11:12', 'Đống Đa, Hà Nội', '', 21000, '0767772112', 1, 'Tiền mặt', 1, 3, 'a', '31'),
(76, 8, '2025-12-25 08:28:30', 'Đống Đa, Hà Nội', 'ádasd', 370000, '0767772112', 1, 'Tiền mặt', 0, 5, 'dá', '21'),
(77, 8, '2025-12-25 08:30:18', 'Đống Đa, Hà Nội', '', 70000, '0767772112', 2, 'Tiền mặt', 1, 2, 'a', '012'),
(78, 8, '2025-12-27 13:44:08', 'Đống Đa, Hà Nội', '', 140000, '0767772112', 2, 'Tiền mặt', 1, 1, NULL, NULL),
(79, 8, '2025-12-27 13:49:35', 'Đống Đa, Hà Nội', '', 10500, '0767772112', 1, 'Tiền mặt', 1, 2, 'ád', '0123'),
(80, 8, '2025-12-28 03:23:27', 'Đống Đa, Hà Nội', '', 105000, '0767772112', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(81, 8, '2025-12-28 03:24:33', 'Đống Đa, Hà Nội', '', 106500, '0767772112', 2, 'Tiền mặt', 0, 4, NULL, NULL),
(82, 10, '2025-12-28 16:19:19', 'Đống Đa, Hà Nội', '', 175000, '0767772112', 2, 'Tiền mặt', 0, 1, NULL, NULL),
(83, 11, '2025-12-28 16:08:50', 'dsadsadsd', '', 435000, '0123', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(84, 11, '2025-12-28 16:08:58', 'dsadsadsd', '', 0, '0123', 1, 'Tiền mặt', 1, 2, 'a', '0123'),
(85, 11, '2025-12-28 16:09:19', 'dsadsadsd', '', 18000, '0123', 1, 'Tiền mặt', 1, 3, NULL, NULL),
(86, 11, '2025-12-28 16:14:42', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 1, 3, 'a', '012'),
(87, 11, '2025-12-28 16:20:58', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 1, 5, 'a', '3123'),
(88, 11, '2025-12-28 16:25:03', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 1, 3, NULL, NULL),
(89, 11, '2025-12-28 16:58:53', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 1, 5, NULL, NULL),
(90, 11, '2025-12-28 13:40:27', 'dsadsadsd', '', 25000, '0123', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(91, 11, '2025-12-28 13:40:53', 'dsadsadsd', '', 35000, '0123', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(92, 11, '2025-12-28 13:43:04', 'dsadsadsd', '', 0, '0123', 1, 'Chưa chọn', 0, 4, NULL, NULL),
(93, 11, '2025-12-28 13:43:11', 'dsadsadsd', '', 0, '0123', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(94, 11, '2025-12-28 13:46:54', 'dsadsadsd', '', 121000, '0123', 1, 'Chuyển khoản', 0, 4, NULL, NULL),
(95, 11, '2025-12-28 13:54:37', 'dsadsadsd', '', 50000, '0123', 1, 'Chưa chọn', 0, 4, NULL, NULL),
(96, 11, '2025-12-28 13:56:39', 'dsadsadsd', '', 50000, '0123', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(97, 11, '2025-12-28 13:57:08', 'dsadsadsd', '', 50000, '0123', 1, 'Chuyển khoản', 0, 1, NULL, NULL),
(98, 11, '2025-12-28 13:57:29', 'dsadsadsd', '', 35500, '0123', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(99, 11, '2025-12-28 13:57:34', 'dsadsadsd', '', 35500, '0123', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(100, 11, '2025-12-28 14:56:27', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 1, 1, NULL, NULL),
(101, 11, '2025-12-28 14:56:41', 'dsadsadsd', '', 18000, '234', 1, 'Chuyển khoản', 0, 5, 'dsa', 'dsa'),
(102, 11, '2025-12-28 14:57:02', 'dsadsadsd', '', 15000, '234', 1, 'Chuyển khoản', 1, 3, 'dsa', 'dsa'),
(103, 11, '2025-12-28 14:59:14', 'dsadsadsd', '', 18000, '234', 1, 'Chưa chọn', 0, 2, 'dá', 'dsasd'),
(104, 11, '2025-12-28 14:59:19', 'dsadsadsd', '', 18000, '234', 1, 'Tiền mặt', 1, 3, 'fds', '12'),
(105, 11, '2025-12-30 11:12:30', 'dsadsadsd', '', 125000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(106, 11, '2026-01-05 16:20:24', 'dsadsadsd', '', 45000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(107, 11, '2026-01-05 16:21:19', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(108, 11, '2026-01-05 16:21:58', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(109, 11, '2026-01-05 16:22:48', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(110, 11, '2026-01-05 16:29:30', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(111, 11, '2026-01-05 16:29:57', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(112, 11, '2026-01-05 16:31:00', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(113, 11, '2026-01-05 16:31:25', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(114, 11, '2026-01-05 16:33:27', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 1, NULL, NULL),
(115, 11, '2026-01-05 16:38:07', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 1, NULL, NULL),
(116, 11, '2026-01-05 16:39:43', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(117, 11, '2026-01-05 16:52:46', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(118, 11, '2026-01-08 12:01:22', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(119, 11, '2026-01-08 12:01:46', 'dsadsadsd', '', 35000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(120, 11, '2026-01-08 12:02:54', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(121, 11, '2026-01-08 12:06:24', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(122, 11, '2026-01-08 12:06:47', 'dsadsadsd', '', 45000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(123, 11, '2026-01-08 12:11:12', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(124, 11, '2026-01-08 12:12:15', 'dsadsadsd', '', 35000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(125, 11, '2026-01-09 16:41:49', 'dsadsadsd', '', 18000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(126, 11, '2026-01-09 16:47:38', 'dsadsadsd', '', 25000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(127, 11, '2026-01-09 16:56:44', 'dsadsadsd', '', 50000, '234', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(128, 11, '2026-01-09 16:57:03', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 1, NULL, NULL),
(129, 11, '2026-01-09 17:00:55', 'dsadsadsd', '', 35000, '234', 1, 'Tiền mặt', 1, 3, 'd', '123'),
(130, 11, '2026-01-09 17:05:01', 'dsadsadsd', '', 15000, '234', 1, 'Chưa chọn', 1, 3, 'a', '021'),
(131, 11, '2026-01-09 17:07:34', 'dsadsadsd', '', 15000, '234', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(132, 11, '2026-01-10 11:08:09', 'dsadsadsd', '', 50000, '234', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(133, 11, '2026-01-10 11:08:22', 'dsadsadsd', '', 50000, '234', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(134, 11, '2026-01-10 11:11:33', 'dsadsadsd', '', 50000, '234', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(135, 11, '2026-01-10 11:17:14', 'dsadsadsd', '', 100000, '234', 1, 'Chưa chọn', 0, 4, NULL, NULL),
(136, 11, '2026-01-10 11:25:31', 'dsadsadsd', '', 150000, '234', 1, 'Chưa chọn', 0, 4, NULL, NULL),
(137, 11, '2026-01-10 11:26:35', 'dsadsadsd', '', 200000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(138, 11, '2026-01-10 11:27:08', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(139, 11, '2026-01-10 11:29:22', 'dsadsadsd', '', 50000, '234', 1, 'Chưa chọn', 0, 1, NULL, NULL),
(140, 11, '2026-01-10 11:32:00', 'dsadsadsd', '', 100000, '234', 1, 'Tiền mặt', 0, 1, NULL, NULL),
(141, 11, '2026-01-10 11:32:44', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(142, 11, '2026-01-10 11:33:06', 'dsadsadsd', '', 35000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(143, 11, '2026-01-10 11:33:36', 'dsadsadsd', '', 35500, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(144, 11, '2026-01-10 11:34:46', 'dsadsadsd', '', 18000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(145, 11, '2026-01-10 14:50:46', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(146, 11, '2026-01-10 14:52:19', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(147, 11, '2026-01-10 15:42:55', 'dsadsadsd', '', 35000, '234', 1, 'Tiền mặt', 0, 2, 'ád', '123'),
(148, 11, '2026-01-10 15:43:28', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 5, 'ád', '123'),
(149, 11, '2026-01-10 15:45:18', 'dsadsadsd', '', 35000, '234', 1, 'Chuyển khoản', 1, 3, 'sda', '12'),
(150, 11, '2026-01-10 15:45:42', 'dsadsadsd', '', 50000, '234', 1, 'Tiền mặt', 0, 4, NULL, NULL),
(151, 11, '2026-01-10 15:47:25', 'dsadsadsd', '', 50000, '234', 1, 'Chuyển khoản', 1, 1, NULL, NULL),
(152, 11, '2026-01-10 15:47:55', 'dsadsadsd', '', 45000, '234', 1, 'Tiền mặt', 1, 3, 'ad', '1'),
(153, 11, '2026-01-10 15:48:58', 'dsadsadsd', '', 35000, '234', 1, 'Chuyển khoản', 0, 4, NULL, NULL),
(154, 11, '2026-01-11 14:12:07', '120 an lieng', '', 183000, '234', 1, 'Chuyển khoản', 0, 5, 'ád', '123'),
(155, 11, '2026-01-11 14:25:32', '120 an lieng', '', 50000, '234', 1, 'Tiền mặt', 1, 3, 'ád', '123'),
(156, 11, '2026-01-11 14:25:52', '120 an lieng', '', 35000, '234', 1, 'Chuyển khoản', 0, 4, NULL, NULL),
(157, 11, '2026-01-11 14:42:04', '120 an lieng', '', 105000, '234', 1, 'Chuyển khoản', 1, 1, NULL, NULL),
(158, 11, '2026-01-11 14:54:09', '120 an lieng', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(159, 11, '2026-01-11 14:54:18', '120 an lieng', '', 35000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(160, 11, '2026-01-11 14:54:23', '120 an lieng', '', 35500, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(161, 11, '2026-01-11 14:54:37', '120 an lieng', '', 35000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(162, 11, '2026-01-11 14:54:48', '120 an lieng', '', 35000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(163, 11, '2026-01-11 14:55:07', '120 an lieng', '', 35000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(164, 11, '2026-01-11 15:34:48', '120 an lieng', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(165, 11, '2026-01-11 16:02:47', '120 an lieng', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(166, 11, '2026-01-11 22:07:22', '120 an lieng', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL),
(167, 11, '2026-01-11 22:07:33', '120 an lieng', '', 50000, '234', 1, 'Chuyển khoản', 0, 0, NULL, NULL),
(168, 11, '2026-01-14 15:10:27', '120 an lieng', '', 100000, '234', 1, 'Chưa chọn', 0, 0, NULL, NULL),
(169, 11, '2026-01-14 15:11:52', '120 an lieng', '', 100000, '234', 1, 'Chưa chọn', 0, 0, NULL, NULL),
(170, 11, '2026-01-14 15:37:09', '120 an lieng', '', 50000, '234', 1, 'Chưa chọn', 0, 0, NULL, NULL),
(171, 11, '2026-01-14 15:37:19', '120 an lieng', '', 50000, '234', 1, 'Chưa chọn', 0, 0, NULL, NULL),
(172, 11, '2026-01-14 15:37:29', '120 an lieng', '', 50000, '234', 1, 'Chưa chọn', 0, 0, NULL, NULL),
(173, 11, '2026-01-14 15:38:11', '120 an lieng', '', 50000, '234', 1, 'Tiền mặt', 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `ID_NCC` int(11) NOT NULL,
  `TenNCC` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `SoDienThoai` varchar(15) NOT NULL,
  `DiaChi` varchar(50) NOT NULL,
  `Img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhacungcap`
--

INSERT INTO `nhacungcap` (`ID_NCC`, `TenNCC`, `Email`, `SoDienThoai`, `DiaChi`, `Img`) VALUES
(1, 'HTX Rau Sạch Sóc Sơn', 'socsonfarm@gmail.com', '0321221221', 'Sóc Sơn, Hà Nội', 'socson.png'),
(2, 'Nông Trại Mộc Châu', 'mocchaufresh@gmail.com', '0382213321', 'Mộc Châu, Sơn La', 'mocchau.png'),
(3, 'Rau An Toàn Vân Nội', 'vannoi@gmail.com', '0123123112', 'Đông Anh, Hà Nội', 'vannoi.png');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieunhap`
--

CREATE TABLE `phieunhap` (
  `ID_PhieuNhap` int(11) NOT NULL,
  `ID_NCC` int(11) NOT NULL,
  `NgayNhap` datetime NOT NULL,
  `TongTien` float NOT NULL,
  `GhiChu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieutra`
--

CREATE TABLE `phieutra` (
  `ID_PhieuTra` int(11) NOT NULL,
  `ID_HoaDon` int(11) NOT NULL,
  `NgayTra` datetime NOT NULL,
  `LyDo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quanly`
--

CREATE TABLE `quanly` (
  `ID_QuanLy` int(11) NOT NULL,
  `TenDangNhap` varchar(20) NOT NULL,
  `MatKhau` varchar(20) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `HoVaTen` varchar(50) NOT NULL,
  `DiaChi` varchar(50) NOT NULL,
  `SoDienThoai` varchar(15) NOT NULL,
  `NgayDiLam` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `quanly`
--

INSERT INTO `quanly` (`ID_QuanLy`, `TenDangNhap`, `MatKhau`, `Email`, `HoVaTen`, `DiaChi`, `SoDienThoai`, `NgayDiLam`) VALUES
(1, 'admin', '123', 'admin@rausach.com', 'Admin Cầu Giấy', 'Cầu Giấy, Hà Nội', '0987776123', '2025-12-09');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `ID_SanPham` int(11) NOT NULL,
  `ID_DanhMuc` int(11) NOT NULL,
  `ID_NhaCungCap` int(11) NOT NULL,
  `TenSanPham` varchar(50) NOT NULL,
  `MoTa` text NOT NULL,
  `GiaBan` float NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `Img` varchar(50) NOT NULL,
  `BanChay` varchar(10) NOT NULL,
  `GiamGia` int(11) DEFAULT 0 COMMENT 'Phần trăm giảm giá'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`ID_SanPham`, `ID_DanhMuc`, `ID_NhaCungCap`, `TenSanPham`, `MoTa`, `GiaBan`, `SoLuong`, `Img`, `BanChay`, `GiamGia`) VALUES
(1001, 1, 1, 'Bắp Cải Tím Sapa', '- Giàu Vitamin C và K.</br>- Thích hợp làm salad hoặc xào.</br>- Xuất xứ: Sapa, Lào Cai.', 50000, 10, 'bapcaitim.png', 'co', 0),
(1002, 2, 1, 'Đậu Que Hòa Bình', '- Đậu que tươi, giòn, ngọt.</br>- Trồng theo tiêu chuẩn VietGAP.</br>- Thích hợp xào, luộc.', 35000, 15, 'daudua.png', 'co', 5),
(1003, 1, 2, 'Cải Bẹ Đông Dư', '- Đặc sản vùng Gia Lâm.</br>- Vị cay nồng đặc trưng, dùng muối dưa rất ngon.</br>- Canh tác hữu cơ.', 35500, 20, 'caibe.png', 'co', 0),
(2001, 2, 1, 'Mướp Đắng', '- Tác dụng thanh nhiệt, giải độc.</br>- Trái to, xanh, ít đắng gắt.</br>- Thích hợp nhồi thịt, xào trứng.', 18000, 12, 'khoqua.png', 'co', 0),
(2002, 2, 2, 'Cà Chua Bắc Giang', '- Cà chua chín cây tự nhiên.</br>- Nhiều bột, mọng nước.</br>- Dùng làm sốt hoặc ăn sống.', 18000, 30, 'cachua.png', 'co', 10),
(2003, 2, 1, 'Bầu Sao Hà Nội', '- Bầu sao trái dài, non mềm.</br>- Vị ngọt thanh mát.</br>- Canh tác an toàn, không thuốc kích thích.', 20000, 10, 'bau.png', 'ko', 0),
(3001, 2, 1, 'Su Hào Hà Nội', '- Củ to, chắc, ngọt nước.</br>- Không xơ.</br>- Thích hợp làm nộm, xào mực hoặc nấu canh sườn.', 15000, 50, 'suhao.png', 'co', 0),
(3002, 2, 1, 'Khoai Tây Bắc', '- Khoai tây vàng, bở tung.</br>- Thích hợp nấu canh, chiên, làm bánh.</br>- Nguồn gốc: Sơn La.', 25000, 40, 'khoaitay.png', 'co', 0),
(3013, 2, 1, 'Cà Rốt Hải Dương', '- Củ to, đều, màu cam đậm.</br>- Ngọt tự nhiên, giàu Vitamin A.</br>- Dùng ép nước hoặc chế biến món ăn.', 25000, 45, 'carot.png', 'ko', 5),
(3014, 1, 1, 'Rau Ngót Nhật', '- Lá mềm, vị ngọt bùi.</br>- Rất tốt cho trẻ em và người già.</br>- Dễ trồng, ít sâu bệnh.', 15000, 20, 'raungot.png', 'ko', 0),
(4001, 3, 1, 'Hành Lá Hưng Yên', '- Hành tươi, dọc xanh.', 15000, 50, 'hanhla.png', 'co', 0),
(4002, 3, 2, 'Nấm Hương Tươi', '- Nấm hương Sapa, cánh dày, thơm.', 45000, 20, 'namhuong.png', 'co', 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanhvien`
--

CREATE TABLE `thanhvien` (
  `ID_ThanhVien` int(11) NOT NULL,
  `TenDangNhap` varchar(20) NOT NULL, 
  `MatKhau` varchar(20) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `HoVaTen` varchar(50) NOT NULL,
  `DiaChi` varchar(100) NOT NULL,
  `SoDienThoai` varchar(15) NOT NULL,
  `NgayDangKi` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `thanhvien`
--

INSERT INTO `thanhvien` (`ID_ThanhVien`, `TenDangNhap`, `MatKhau`, `Email`, `HoVaTen`, `DiaChi`, `SoDienThoai`, `NgayDangKi`) VALUES
(1, 'b1231121', 'asdasd', 'proaass2@gmail.com', 'giang hồ', 'Ngô Quyền, Hải Phòng', '0375522116', '2025-12-05'),
(2, 'proaass2', '1231121', 'vinh123@gmail.com', 'Charlie Kirk', 'Ecopark, Hưng Yên', '0123421214', '2025-12-05'),
(3, 'ccccc', '123', 'retard@gmail.com', 'black', 'gatq', '01234', '2025-12-05'),
(4, 'bibaoprovip', '1231121', 'vinh123@gmail.com', 'Độ Năm Trung', 'Đống Đa, Hà Nội', '0767772112', '2025-12-08'),
(5, 'buonviem113', '1231121', 'epstein@gmail.com', 'Maliszewski', 'Ngô Quyền, Hải Phòng', '0375522116', '2025-12-21'),
(6, 'qewr', 'league', 'gay@gmail.com', 'yasuo', 'ionia', '0', '2025-12-21'),
(7, 'user1', '1231121', 'epstein@gmail.com', 'Mrekk', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(8, 'user2', 'asd', 'epstein6@gmail.com', 'gae', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(9, 'user3', '1231121', 'epstein@gmail.com', 'n', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(10, 'cac123', '1231121', 'epstein@gmail.com', 'epstein', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(11, 'vinh', '123', 'godofwardang@gmail.com', 'vinh', '120 an lieng', '234', '2025-12-25'),
(12, 'vinh1', '123', 'godofwardang@gmail.com', 'adsđá', 'dsadad', '0123', '2025-12-25');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `binhluan`
--
ALTER TABLE `binhluan`
  ADD PRIMARY KEY (`ID_BinhLuan`),
  ADD KEY `ID_ThanhVien` (`ID_ThanhVien`),
  ADD KEY `ID_SanPham` (`ID_SanPham`);

--
-- Chỉ mục cho bảng `chitiethoadon`
--
ALTER TABLE `chitiethoadon`
  ADD PRIMARY KEY (`ID_HoaDon`,`ID_ThanhVien`,`ID_SanPham`),
  ADD KEY `ID_HoaDon` (`ID_HoaDon`),
  ADD KEY `ID_ThanhVien` (`ID_ThanhVien`),
  ADD KEY `ID_SanPham` (`ID_SanPham`);

--
-- Chỉ mục cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD PRIMARY KEY (`ID_PhieuNhap`,`ID_SanPham`),
  ADD KEY `ID_SanPham` (`ID_SanPham`);

--
-- Chỉ mục cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`ID_DanhMuc`);

--
-- Chỉ mục cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD PRIMARY KEY (`ID_HoaDon`),
  ADD KEY `ID_ThanhVien` (`ID_ThanhVien`);

--
-- Chỉ mục cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`ID_NCC`);

--
-- Chỉ mục cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`ID_PhieuNhap`),
  ADD KEY `ID_NCC` (`ID_NCC`);

--
-- Chỉ mục cho bảng `phieutra`
--
ALTER TABLE `phieutra`
  ADD PRIMARY KEY (`ID_PhieuTra`),
  ADD KEY `ID_HoaDon` (`ID_HoaDon`);

--
-- Chỉ mục cho bảng `quanly`
--
ALTER TABLE `quanly`
  ADD PRIMARY KEY (`ID_QuanLy`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`ID_SanPham`),
  ADD KEY `ID_NhaCungCap` (`ID_NhaCungCap`),
  ADD KEY `ID_DanhMuc` (`ID_DanhMuc`);

--
-- Chỉ mục cho bảng `thanhvien`
--
ALTER TABLE `thanhvien`
  ADD PRIMARY KEY (`ID_ThanhVien`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `binhluan`
--
ALTER TABLE `binhluan`
  MODIFY `ID_BinhLuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `ID_DanhMuc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  MODIFY `ID_HoaDon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `ID_NCC` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `ID_PhieuNhap` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `phieutra`
--
ALTER TABLE `phieutra`
  MODIFY `ID_PhieuTra` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `quanly`
--
ALTER TABLE `quanly`
  MODIFY `ID_QuanLy` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `ID_SanPham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4005;

--
-- AUTO_INCREMENT cho bảng `thanhvien`
--
ALTER TABLE `thanhvien`
  MODIFY `ID_ThanhVien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
ALTER TABLE thanhvien
ADD CONSTRAINT uq_thanhvien_tendangnhap UNIQUE (TenDangNhap);


--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `binhluan`
--
ALTER TABLE `binhluan`
  ADD CONSTRAINT `binhluan_ibfk_1` FOREIGN KEY (`ID_ThanhVien`) REFERENCES `thanhvien` (`ID_ThanhVien`),
  ADD CONSTRAINT `binhluan_ibfk_2` FOREIGN KEY (`ID_SanPham`) REFERENCES `sanpham` (`ID_SanPham`);

--
-- Các ràng buộc cho bảng `chitiethoadon`
--
ALTER TABLE `chitiethoadon`
  ADD CONSTRAINT `chitiethoadon_ibfk_1` FOREIGN KEY (`ID_ThanhVien`) REFERENCES `thanhvien` (`ID_ThanhVien`),
  ADD CONSTRAINT `chitiethoadon_ibfk_2` FOREIGN KEY (`ID_SanPham`) REFERENCES `sanpham` (`ID_SanPham`),
  ADD CONSTRAINT `chitiethoadon_ibfk_3` FOREIGN KEY (`ID_HoaDon`) REFERENCES `hoadon` (`ID_HoaDon`);

--
-- Các ràng buộc cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD CONSTRAINT `chitietphieunhap_ibfk_1` FOREIGN KEY (`ID_PhieuNhap`) REFERENCES `phieunhap` (`ID_PhieuNhap`),
  ADD CONSTRAINT `chitietphieunhap_ibfk_2` FOREIGN KEY (`ID_SanPham`) REFERENCES `sanpham` (`ID_SanPham`);

--
-- Các ràng buộc cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `hoadon_ibfk_1` FOREIGN KEY (`ID_ThanhVien`) REFERENCES `thanhvien` (`ID_ThanhVien`);

--
-- Các ràng buộc cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD CONSTRAINT `phieunhap_ibfk_1` FOREIGN KEY (`ID_NCC`) REFERENCES `nhacungcap` (`ID_NCC`);

--
-- Các ràng buộc cho bảng `phieutra`
--
ALTER TABLE `phieutra`
  ADD CONSTRAINT `phieutra_ibfk_1` FOREIGN KEY (`ID_HoaDon`) REFERENCES `hoadon` (`ID_HoaDon`);

--
-- Các ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`ID_NhaCungCap`) REFERENCES `nhacungcap` (`ID_NCC`),
  ADD CONSTRAINT `sanpham_ibfk_2` FOREIGN KEY (`ID_DanhMuc`) REFERENCES `danhmuc` (`ID_DanhMuc`);
COMMIT;


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
ALTER TABLE chitiethoadon
DROP PRIMARY KEY,
ADD PRIMARY KEY (ID_HoaDon, ID_SanPham);

ALTER TABLE chitiethoadon
ADD CONSTRAINT fk_cthd_hoadon
FOREIGN KEY (ID_HoaDon) REFERENCES hoadon(ID_HoaDon),
ADD CONSTRAINT fk_cthd_sanpham
FOREIGN KEY (ID_SanPham) REFERENCES sanpham(ID_SanPham),
ADD CONSTRAINT fk_cthd_thanhvien
FOREIGN KEY (ID_ThanhVien) REFERENCES thanhvien(ID_ThanhVien);
ALTER TABLE `chitiethoadon`
DROP FOREIGN KEY `chitiethoadon_ibfk_1`,
DROP FOREIGN KEY `chitiethoadon_ibfk_2`,
DROP FOREIGN KEY `chitiethoadon_ibfk_3`;