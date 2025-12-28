-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 26, 2025 lúc 11:25 AM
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
(1, 1, 1002, 'afjhjsfksdfl;sdf', '2021-12-06 07:56:56'),
(13, 1, 2003, 'asdasdasdasdasd', '2021-12-08 06:38:42'),
(14, 1, 2003, '123', '2021-12-08 06:39:11'),
(15, 1, 2003, '123', '2021-12-08 06:39:55'),
(16, 1, 2003, '123', '2021-12-08 06:40:21'),
(17, 2, 1003, 'Ngon quá ta', '2021-12-08 07:10:22'),
(18, 1, 1001, 'Ngon zữ', '2021-12-08 07:10:52'),
(19, 2, 2002, 'Quá đã ', '2021-12-08 07:11:04'),
(20, 1, 2001, 'waooooo', '2021-12-08 07:11:13'),
(21, 2, 3002, 'chất lượng', '2021-12-08 07:11:25'),
(22, 1, 3001, 'abc bê quá đê', '2021-12-08 07:11:39'),
(23, 1, 1001, '123', '2021-12-08 07:12:15'),
(24, 4, 1002, '123', '2021-12-08 07:13:18'),
(25, 4, 1002, '123112312312', '2021-12-12 08:35:05'),
(26, 4, 2002, 'asd', '2021-12-21 18:48:38'),
(27, 4, 1001, 'cái này pro vip quá', '2021-12-24 08:20:17'),
(28, 8, 1002, 'ngon quá', '2021-12-25 08:27:39'),
(29, 8, 1002, 'ngonnnnnnnnnnnnnn\r\n', '2021-12-27 13:43:57'),
(30, 8, 1002, 'sản phẩm này tuyệt vời', '2021-12-28 03:23:13'),
(31, 10, 1002, 'ngon vai lozzz nha\r\n', '2022-04-01 16:16:54');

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
(83, 11, 3014, 'Thịt Bò', 400000, 1),
(85, 11, 2001, 'Mướp Đắng Hưng Yên', 18000, 1),
(86, 11, 3013, 'Thịt Bò', 450000, 1),
(87, 11, 3013, 'Thịt Bò', 450000, 1),
(88, 11, 3013, 'Thịt Bò', 450000, 1),
(89, 11, 3013, 'Thịt Bò', 450000, 1);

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
  `TenDanhMuc` varchar(20) NOT NULL,
  `Mota` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
--

INSERT INTO `danhmuc` (`ID_DanhMuc`, `TenDanhMuc`, `Mota`) VALUES
(1, 'Rau Sạch', 'Tăng cường thị lực.\nĐiều hòa huyết áp.\nTốt cho hệ tiêu hóa và đường ruột.\nNgăn ngừa bệnh tim mạch'),
(2, 'Củ, Quả', 'Chúng là nguồn cung cấp chất xơ tuyệt vời, có thể giúp duy trì đường ruột khỏe mạnh và ngăn ngừa táo'),
(3, 'Thịt tươi', '- Sự đa dạng về chủng loại thực phẩm. Những người ăn thịt có một loạt lựa chọn về thực phẩm. ...\r\n- Dễ dàng thích ứng với thực phẩm. ...\r\n- Đáp ứng đầy đủ nhu cầu protein. ...');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoadon`
--

CREATE TABLE `hoadon` (
  `ID_HoaDon` int(11) NOT NULL,
  `ID_ThanhVien` int(11) NOT NULL,
  `ThoiGianLap` datetime NOT NULL,
  `DiaChi` varchar(30) NOT NULL,
  `GhiChu` varchar(30) NOT NULL,
  `GiaTien` float NOT NULL,
  `SoDienThoai` varchar(10) NOT NULL,
  `XuLy` tinyint(1) NOT NULL,
  `HinhThucThanhToan` varchar(50) DEFAULT 'Tiền mặt' COMMENT 'Tiền mặt hoặc Chuyển khoản',
  `TrangThaiThanhToan` tinyint(4) DEFAULT 0 COMMENT '0: Chưa TT, 1: Đã TT',
  `TrangThaiDonHang` int(11) DEFAULT 0 COMMENT '0: Mới, 1: Đã duyệt/Đóng gói, 2: Đang giao, 3: Hoàn thành, 4: Hủy, 5: Hoàn trả'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hoadon`
--

INSERT INTO `hoadon` (`ID_HoaDon`, `ID_ThanhVien`, `ThoiGianLap`, `DiaChi`, `GhiChu`, `GiaTien`, `SoDienThoai`, `XuLy`, `HinhThucThanhToan`, `TrangThaiThanhToan`, `TrangThaiDonHang`) VALUES
(1, 1, '2025-12-06 12:55:18', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 0, '0382460421', 1, 'Tiền mặt', 0, 0),
(2, 1, '2025-12-06 12:56:40', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 0, '0382460421', 1, 'Tiền mặt', 0, 0),
(5, 1, '2025-12-06 15:52:03', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 0, '0382460421', 1, 'Tiền mặt', 0, 0),
(6, 1, '2025-12-06 15:56:12', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 96000, '0382460421', 1, 'Tiền mặt', 0, 0),
(7, 1, '2025-12-06 15:58:38', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 96000, '0382460421', 1, 'Tiền mặt', 0, 0),
(8, 1, '2025-12-06 16:29:49', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 96000, '0382460421', 1, 'Tiền mặt', 0, 0),
(9, 1, '2025-12-06 16:49:09', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 238000, '0382460421', 1, 'Tiền mặt', 0, 0),
(10, 1, '2025-12-06 17:24:16', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 238000, '0382460421', 1, 'Tiền mặt', 0, 0),
(11, 1, '2025-12-06 17:28:58', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 128000, '0382460421', 1, 'Tiền mặt', 0, 0),
(12, 1, '2025-12-06 17:29:42', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 128000, '0382460421', 1, 'Tiền mặt', 0, 0),
(13, 1, '2025-12-06 17:33:29', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 128000, '0382460421', 1, 'Tiền mặt', 0, 0),
(14, 1, '2025-12-06 17:34:49', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 42000, '0382460421', 1, 'Tiền mặt', 0, 0),
(15, 1, '2025-12-06 17:37:32', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0),
(16, 1, '2025-12-06 17:40:15', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0),
(17, 1, '2025-12-06 17:41:18', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0),
(18, 1, '2025-12-06 17:47:26', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 290000, '0382460421', 1, 'Tiền mặt', 0, 0),
(29, 1, '2025-12-08 04:02:57', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 540000, '0382460421', 1, 'Tiền mặt', 0, 0),
(30, 1, '2025-12-08 04:03:04', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 540000, '0382460421', 1, 'Tiền mặt', 0, 0),
(31, 1, '2025-12-08 04:45:04', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 64000, '0382460421', 1, 'Tiền mặt', 0, 0),
(32, 1, '2025-12-08 04:45:08', 'Ngô Quyền, Hải Phòng', 'asdasdasd123', 64000, '0382460421', 1, 'Tiền mặt', 0, 0),
(33, 1, '2025-12-08 05:09:47', 'Ngô Quyền, Hải Phòng', 'asdasdasd123123', 32000, '0382460421', 1, 'Tiền mặt', 0, 0),
(34, 1, '2025-12-08 05:45:04', 'Ngô Quyền, Hải Phòng', '123123', 64000, '0382460421', 1, 'Tiền mặt', 0, 0),
(35, 4, '2025-12-08 08:20:30', 'Đống Đa, Hà Nội', '', 35500, '0767772112', 1, 'Tiền mặt', 0, 0),
(36, 1, '2025-12-08 08:31:03', 'Ngô Quyền, Hải Phòng', '', 10500, '0382460421', 1, 'Tiền mặt', 0, 0),
(37, 4, '2025-12-08 08:36:57', 'Đống Đa, Hà Nội', '', 10500, '0767772112', 1, 'Tiền mặt', 0, 0),
(38, 4, '2025-12-12 08:35:34', 'Đống Đa, Hà Nội', '', 90000, '0767772112', 1, 'Tiền mặt', 0, 0),
(39, 4, '2025-12-21 18:52:37', 'Đống Đa, Hà Nội', '', 184875, '0767772112', 1, 'Tiền mặt', 0, 0),
(40, 4, '2025-12-21 18:57:16', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0),
(41, 4, '2025-12-21 18:57:23', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0),
(42, 4, '2025-12-21 18:57:29', 'Đống Đa, Hà Nội', '123', 111250, '0767772112', 1, 'Tiền mặt', 0, 0),
(43, 4, '2025-12-21 18:58:49', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0),
(44, 4, '2025-12-21 19:17:25', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0),
(45, 4, '2025-12-21 19:17:52', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0),
(46, 4, '2025-12-21 19:19:51', 'Đống Đa, Hà Nội', '', 111250, '0767772112', 1, 'Tiền mặt', 0, 0),
(47, 4, '2025-12-21 19:22:01', 'Đống Đa, Hà Nội', '', 64000, '0767772112', 1, 'Tiền mặt', 0, 0),
(48, 5, '2025-12-21 19:49:58', 'Đống Đa, Hà Nội', '', 118000, '0767772112', 1, 'Tiền mặt', 0, 0),
(49, 5, '2025-12-21 19:56:14', 'Đống Đa, Hà Nội', '', 32000, '0767772112', 1, 'Tiền mặt', 0, 0),
(50, 5, '2025-12-21 20:08:31', 'Đống Đa, Hà Nội', '', 87625, '0767772112', 1, 'Tiền mặt', 0, 0),
(51, 5, '2025-12-21 20:17:32', 'Đống Đa, Hà Nội', '', 143250, '0767772112', 1, 'Tiền mặt', 0, 0),
(52, 5, '2025-12-21 20:23:35', 'Đống Đa, Hà Nội', '', 32000, '0767772112', 1, 'Tiền mặt', 0, 0),
(53, 4, '2025-12-21 20:29:19', 'Đống Đa, Hà Nội', '', 64000, '0767772112', 1, 'Tiền mặt', 0, 0),
(54, 4, '2025-12-24 04:16:03', 'Đống Đa, Hà Nội', '', 180500, '0767772112', 1, 'Tiền mặt', 0, 0),
(55, 4, '2025-12-24 04:16:43', 'Đống Đa, Hà Nội', '', 192000, '0767772112', 1, 'Tiền mặt', 0, 0),
(57, 4, '2025-12-24 05:23:23', 'Đống Đa, Hà Nội', '', 35500, '0767772112', 2, 'Tiền mặt', 0, 0),
(59, 4, '2025-12-24 08:15:04', 'Đống Đa, Hà Nội', '', 71000, '0767772112', 1, 'Tiền mặt', 0, 0),
(60, 4, '2025-12-24 08:18:33', 'Đống Đa, Hà Nội', '', 35000, '0767772112', 1, 'Tiền mặt', 0, 0),
(61, 4, '2025-12-24 08:19:26', 'Đống Đa, Hà Nội', '', 70000, '0767772112', 1, 'Tiền mặt', 0, 0),
(62, 4, '2025-12-24 08:23:43', 'Đống Đa, Hà Nội', '', 120000, '0767772112', 1, 'Tiền mặt', 0, 0),
(63, 1, '2025-12-24 14:01:35', 'Ngô Quyền, Hải Phòng', '', 35500, '0375522116', 1, 'Tiền mặt', 0, 4),
(64, 1, '2025-12-24 14:15:14', 'Ngô Quyền, Hải Phòng', '', 70500, '0375522116', 1, 'Tiền mặt', 0, 0),
(65, 1, '2025-12-24 14:15:56', 'Ngô Quyền, Hải Phòng', '', 120500, '0375522116', 1, 'Tiền mặt', 0, 0),
(66, 1, '2025-12-24 14:17:46', 'Ngô Quyền, Hải Phòng', '', 35000, '0375522116', 1, 'Tiền mặt', 0, 0),
(67, 1, '2025-12-24 14:20:42', 'Ngô Quyền, Hải Phòng', '', 35000, '0375522116', 1, 'Tiền mặt', 0, 0),
(68, 1, '2025-12-24 14:23:42', 'Ngô Quyền, Hải Phòng', '', 70000, '0375522116', 2, 'Tiền mặt', 0, 0),
(69, 4, '2025-12-24 14:38:07', 'Đống Đa, Hà Nội', '', 35000, '0767772112', 1, 'Tiền mặt', 0, 0),
(70, 4, '2025-12-24 14:43:11', 'Đống Đa, Hà Nội', '', 400000, '0767772112', 1, 'Tiền mặt', 0, 0),
(71, 4, '2025-12-24 14:49:13', 'Đống Đa, Hà Nội', '', 105000, '0767772112', 1, 'Tiền mặt', 0, 0),
(72, 7, '2025-12-25 08:08:20', 'Đống Đa, Hà Nội', '', 430000, '0767772112', 1, 'Tiền mặt', 0, 0),
(73, 7, '2025-12-25 08:09:37', 'Đống Đa, Hà Nội', '', 440500, '0767772112', 1, 'Tiền mặt', 0, 0),
(74, 8, '2025-12-25 08:10:17', 'Đống Đa, Hà Nội', '', 105000, '0767772112', 2, 'Tiền mặt', 0, 0),
(75, 8, '2025-12-25 08:11:12', 'Đống Đa, Hà Nội', '', 21000, '0767772112', 1, 'Tiền mặt', 0, 0),
(76, 8, '2025-12-25 08:28:30', 'Đống Đa, Hà Nội', 'ádasd', 370000, '0767772112', 1, 'Tiền mặt', 0, 0),
(77, 8, '2025-12-25 08:30:18', 'Đống Đa, Hà Nội', '', 70000, '0767772112', 2, 'Tiền mặt', 0, 0),
(78, 8, '2025-12-25 13:44:08', 'Đống Đa, Hà Nội', '', 140000, '0767772112', 2, 'Tiền mặt', 0, 0),
(79, 8, '2025-12-25 13:49:35', 'Đống Đa, Hà Nội', '', 10500, '0767772112', 1, 'Tiền mặt', 0, 0),
(80, 8, '2025-12-26 03:23:27', 'Đống Đa, Hà Nội', '', 105000, '0767772112', 1, 'Tiền mặt', 0, 4),
(81, 8, '2025-12-26 03:24:33', 'Đống Đa, Hà Nội', '', 106500, '0767772112', 2, 'Tiền mặt', 0, 4),
(82, 10, '2025-12-26 16:19:19', 'Đống Đa, Hà Nội', '', 175000, '0767772112', 0, 'Tiền mặt', 0, 4),
(83, 11, '2025-12-27 16:08:50', 'dsadsadsd', '', 435000, '0123', 1, 'Tiền mặt', 0, 0),
(84, 11, '2025-12-27 16:08:58', 'dsadsadsd', '', 0, '0123', 1, 'Tiền mặt', 0, 0),
(85, 11, '2025-12-27 16:09:19', 'dsadsadsd', '', 18000, '0123', 1, 'Tiền mặt', 1, 3),
(86, 11, '2025-12-27 16:14:42', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 0, 0),
(87, 11, '2025-12-27 16:20:58', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 0, 0),
(88, 11, '2025-12-27 16:25:03', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 0, 0),
(89, 11, '2025-12-28 10:58:53', 'dsadsadsd', '', 450000, '0123', 1, 'Chuyển khoản', 1, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `ID_NCC` int(11) NOT NULL,
  `TenNCC` varchar(20) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `SoDienThoai` varchar(10) NOT NULL,
  `DiaChi` varchar(30) NOT NULL,
  `Img` varchar(20) NOT NULL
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
  `Email` varchar(20) NOT NULL,
  `HoVaTen` varchar(30) NOT NULL,
  `DiaChi` varchar(30) NOT NULL,
  `SoDienThoai` varchar(10) NOT NULL,
  `NgayDiLam` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `quanly`
--

INSERT INTO `quanly` (`ID_QuanLy`, `TenDangNhap`, `MatKhau`, `Email`, `HoVaTen`, `DiaChi`, `SoDienThoai`, `NgayDiLam`) VALUES
(1, 'admin', '123', '123@gmail.com', 'Admin Cầu Giấy', 'Cầu Giấy, Hà Nội', '0987776123', '2025-12-09');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `ID_SanPham` int(11) NOT NULL,
  `ID_DanhMuc` int(11) NOT NULL,
  `ID_NhaCungCap` int(11) NOT NULL,
  `TenSanPham` varchar(30) NOT NULL,
  `MoTa` text NOT NULL,
  `GiaBan` float NOT NULL,
  `SoLuong` float NOT NULL,
  `Img` varchar(20) NOT NULL,
  `BanChay` varchar(10) NOT NULL,
  `GiamGia` int(11) DEFAULT 0 COMMENT 'Phần trăm giảm giá'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`ID_SanPham`, `ID_DanhMuc`, `ID_NhaCungCap`, `TenSanPham`, `MoTa`, `GiaBan`, `SoLuong`, `Img`, `BanChay`, `GiamGia`) VALUES
(1001, 1, 1, 'Bắp Cải Tím Sapa', '- Thực phẩm tốt cho sức khỏe</br>- Có thể chế biến thành nhiều món ăn</br>- Hương vị thơm ngon, kích thích vị giác', 50000, 10, 'bapcaitim.png', 'co', 0),
(1002, 1, 1, 'Đậu Que Hòa Bình', '- Dùng chế biến món ăn- Chứa nhiều chất dinh dưỡng cần thiết- An toàn chất lượng', 35000, 10, 'daudua.png', 'co', 0),
(1003, 1, 2, 'Cải Bẹ Đông Dư', '- Được trồng trong môi trường sạch an toàn với người tiêu dùng- Dùng để nấu canh, xào hoặc có thể dùng ăn với lẩu- Bổ sung nhiều chất dinh dưỡng cần thiết cho cơ thể', 35500, 10, 'caibe.png', 'co', 0),
(2001, 1, 1, 'Mướp Đắng Hưng Yên', '- Thực phẩm tốt cho sức khỏe\r\n- Có thể chế biến được thành nhiều món ăn\r\n- Sản phẩm được người tiêu dùng ưa chuộng\r\n \r\n\r\n', 18000, 10, 'khoqua.png', 'co', 0),
(2002, 2, 2, 'Cà Chua Bắc Giang', '- Cung cấp đầy đủ vitamin và dưỡng chất cho cơ thể\r\n- Đạt tiêu chuẩn Vietgap\r\n- Liên hệ trực tiếp để được giá sỉ tốt nhất', 18000, 10, 'cachua.png', 'co', 0),
(2003, 2, 1, 'Bầu Phước An', '- Món ăn lý tưởng dành cho người muốn giảm cân- Chế biến được nhiều món ăn ngon miệng- Sản phẩm không sử dụng thuốc trừ sâu, an toàn cho sức khỏe', 20000, 10, 'bauphuocan.png', 'ko', 0),
(3001, 3, 1, 'Thịt đùi heo', '- Nguyên liệu tươi ngon, hợp vệ sinh\r\n- Cung cấp nhiều dinh dưỡng cho cơ thể\r\n- Chế biến được nhiều món ăn ngon', 180000, 10, 'Thitduiheo.png', 'co', 0),
(3002, 3, 1, 'Thịt heo say', '-Nguyên liệu tươi ngon, hợp vệ sinh</br>Cung cấp nhiều dinh dưỡng cho cơ thể</br>Chế biến được nhiều món ăn ngon', 150000, 10, 'thitheosay.png', 'co', 0),
(3013, 3, 1, 'Thịt Bò', 'ngon', 450000, 10, 'thitbo.png', 'ko', 0),
(3014, 3, 1, 'Thịt Bò', 'ád', 400000, 10, 'thitbo.png', 'ko', 12);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanhvien`
--

CREATE TABLE `thanhvien` (
  `ID_ThanhVien` int(11) NOT NULL,
  `TenDangNhap` varchar(20) NOT NULL,
  `MatKhau` varchar(20) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `HoVaTen` varchar(30) NOT NULL,
  `DiaChi` varchar(50) NOT NULL,
  `SoDienThoai` varchar(10) NOT NULL,
  `NgayDangKi` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `thanhvien`
--

INSERT INTO `thanhvien` (`ID_ThanhVien`, `TenDangNhap`, `MatKhau`, `Email`, `HoVaTen`, `DiaChi`, `SoDienThoai`, `NgayDangKi`) VALUES
(1, 'b1231121', 'asdasd', 'proaass2@gmail.com', 'giang hồ', 'Ngô Quyền, Hải Phòng', '0375522116', '2025-12-05'),
(2, 'proaass2', '1231121', 'vinh123@gmail.com', 'Charlie Kirk', 'Ecopark, Hưng Yên', '0123421214', '2025-12-05'),
(4, 'bibaoprovip', '1231121', 'vinh123@gmail.com', 'Độ Năm Trung', 'Đống Đa, Hà Nội', '0767772112', '2025-12-08'),
(5, 'buonviem113', '1231121', 'epstein@gmail.com', 'Maliszewski', 'Ngô Quyền, Hải Phòng', '0375522116', '2025-12-21'),
(7, 'user1', '1231121', 'epstein@gmail.com', 'Mrekk', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(8, 'user2', 'asd', 'epstein6@gmail.com', 'gae', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(9, 'user3', '1231121', 'epstein@gmail.com', 'n', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(10, 'cac123', '1231121', 'epstein@gmail.com', 'epstein', 'Đống Đa, Hà Nội', '0767772112', '2025-12-25'),
(11, 'vinh', '123', 'godofwardang@gmail.com', 'dsadsadasd', 'dsadsadsd', '0123', '2025-12-25'),
(12, 'vinh', '123', 'godofwardang@gmail.com', 'adsđá', 'dsadad', '0123', '2025-12-25');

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
  MODIFY `ID_BinhLuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `ID_DanhMuc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  MODIFY `ID_HoaDon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `ID_NCC` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `ID_SanPham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3015;

--
-- AUTO_INCREMENT cho bảng `thanhvien`
--
ALTER TABLE `thanhvien`
  MODIFY `ID_ThanhVien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
