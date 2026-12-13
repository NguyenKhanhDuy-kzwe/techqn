-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 01:55 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `techqn`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `accountId` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('ADMIN','NHANVIEN','KHACHHANG') NOT NULL,
  `status` bit(1) DEFAULT b'1',
  `createdAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`accountId`, `username`, `password`, `role`, `status`, `createdAt`) VALUES
(101, 'admin@techqn.test', '$2y$12$BKzpCMdCUuAvdKEnCsDK9eYQdftbMjCZ2BrXkON0/TbB3xrAzaUni', 'ADMIN', b'1', '2026-12-09 19:18:42'),
(102, 'sales@techqn.test', '$2y$12$/0rzlRHRzl4ml6aDsPD8ZuRPSlEwjcoF9uG0zRe0yNkVP8ncHEwR6', 'NHANVIEN', b'1', '2026-12-09 19:18:42'),
(103, 'catalog@techqn.test', '$2y$12$FzieUb8MqaZz8zilpwXepOS.XElr1GrggDiaGH5Kcu574I2PLinWy', 'NHANVIEN', b'1', '2026-12-09 19:18:42'),
(104, 'accounting@techqn.test', '$2y$12$FzieUb8MqaZz8zilpwXepOS.XElr1GrggDiaGH5Kcu574I2PLinWy', 'NHANVIEN', b'1', '2026-12-09 19:18:42'),
(105, 'customer@techqn.test', '$2y$12$FzieUb8MqaZz8zilpwXepOS.XElr1GrggDiaGH5Kcu574I2PLinWy', 'KHACHHANG', b'1', '2026-12-09 19:18:42');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `categoryId` int(11) NOT NULL,
  `categoryName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`categoryId`, `categoryName`) VALUES
(1, 'Laptop'),
(2, 'PC'),
(3, 'Bàn phím'),
(4, 'Tai nghe');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customerId` int(11) NOT NULL,
  `accountId` int(11) NOT NULL,
  `firstName` varchar(100) DEFAULT NULL,
  `lastName` varchar(100) DEFAULT NULL,
  `birthDate` datetime DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customerId`, `accountId`, `firstName`, `lastName`, `birthDate`, `email`, `phone`, `address`) VALUES
(6, 105, 'mẫu', 'Khách hàng', NULL, 'customer@techqn.test', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `employeeId` int(11) NOT NULL,
  `accountId` int(11) DEFAULT NULL,
  `firstName` varchar(100) DEFAULT NULL,
  `lastName` varchar(100) DEFAULT NULL,
  `birthDate` datetime DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `typeEmployee` enum('Bán hàng','Quản lý sản phẩm','Kế toán') NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `salary` decimal(18,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`employeeId`, `accountId`, `firstName`, `lastName`, `birthDate`, `email`, `position`, `typeEmployee`, `phone`, `salary`) VALUES
(3, 102, 'hàng', 'Bán', NULL, 'sales@techqn.test', 'Bán hàng', 'Bán hàng', NULL, NULL),
(4, 103, 'phẩm', 'Quản lý sản', NULL, 'catalog@techqn.test', 'Quản lý sản phẩm', 'Quản lý sản phẩm', NULL, NULL),
(5, 104, 'toán', 'Kế', NULL, 'accounting@techqn.test', 'Kế toán', 'Kế toán', NULL, NULL);

-- --------------------------------------------------------


-- --------------------------------------------------------


-- --------------------------------------------------------


-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `orderId` int(11) NOT NULL,
  `customerId` int(11) NOT NULL,
  `employeeId` int(11) DEFAULT NULL,
  `shippingFee` decimal(18,2) DEFAULT NULL,
  `totalPayment` decimal(18,2) DEFAULT NULL,
  `order_status` varchar(100) DEFAULT 'Chờ xác nhận',
  `createdAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orderitem`
--

CREATE TABLE `orderitem` (
  `orderId` int(11) NOT NULL,
  `productId` varchar(10) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unitPrice` decimal(18,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `paymentId` int(11) NOT NULL,
  `orderId` int(11) NOT NULL,
  `paymentMethod` varchar(50) NOT NULL,
  `paidAmount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `paymentStatus` varchar(30) NOT NULL DEFAULT 'Chưa thanh toán',
  `paymentDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------


-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `productId` varchar(10) NOT NULL,
  `productName` varchar(400) NOT NULL,
  `categoryId` int(11) NOT NULL,
  `brand` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(18,2) NOT NULL,
  `imagePath` varchar(255) DEFAULT NULL,
  `stockQuantity` int(11) NOT NULL DEFAULT 0,
  `status` varchar(50) DEFAULT 'Còn Hàng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`productId`, `productName`, `categoryId`, `brand`, `description`, `price`, `imagePath`, `stockQuantity`, `status`) VALUES
('BP01', 'Bàn phím Logitech K120', 3, 'Logitech', 'Bàn phím Logitech K120 — sản phẩm thương hiệu Logitech. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 200000.00, 'Public/assets/images/bp1.jpg', 100, 'Còn Hàng'),
('BP02', 'Bàn phím Razer BlackWidow', 3, 'Razer', 'Bàn phím Razer BlackWidow — sản phẩm thương hiệu Razer. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2500000.00, 'Public/assets/images/bp2.jpg', 100, 'Còn Hàng'),
('BP03', 'Bàn phím Corsair K70', 3, 'Corsair', 'Bàn phím Corsair K70 — sản phẩm thương hiệu Corsair. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 3000000.00, 'Public/assets/images/bp3.jpg', 100, 'Còn Hàng'),
('BP04', 'Bàn phím DareU EK87', 3, 'DareU', 'Bàn phím DareU EK87 — sản phẩm thương hiệu DareU. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 800000.00, 'Public/assets/images/bp4.jpg', 100, 'Còn Hàng'),
('BP05', 'Bàn phím Asus TUF K1', 3, 'Asus', 'Bàn phím Asus TUF K1 — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1500000.00, 'Public/assets/images/bp5.jpg', 100, 'Còn Hàng'),
('BP06', 'Bàn phím HP GK100', 3, 'HP', 'Bàn phím HP GK100 — sản phẩm thương hiệu HP. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 700000.00, 'Public/assets/images/bp6.jpg', 100, 'Còn Hàng'),
('BP07', 'Bàn phím MSI Vigor GK30', 3, 'MSI', 'Bàn phím MSI Vigor GK30 — sản phẩm thương hiệu MSI. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1800000.00, 'Public/assets/images/bp7.jpg', 100, 'Còn Hàng'),
('BP08', 'Bàn phím Fuhlen L411', 3, 'Fuhlen', 'Bàn phím Fuhlen L411 — sản phẩm thương hiệu Fuhlen. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 300000.00, 'Public/assets/images/bp8.jpg', 100, 'Còn Hàng'),
('BP09', 'Bàn phím Akko 3084', 3, 'Akko', 'Bàn phím Akko 3084 — sản phẩm thương hiệu Akko. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2200000.00, 'Public/assets/images/bp9.jpg', 100, 'Còn Hàng'),
('BP10', 'Akko 5075B Plus', 3, 'Akko', 'Akko 5075B Plus — sản phẩm thương hiệu Akko. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2390000.00, 'Public/assets/images/BP10.jpg', 80, 'Còn Hàng'),
('BP11', 'Logitech G Pro X', 3, 'Logitech', 'Logitech G Pro X — sản phẩm thương hiệu Logitech. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2990000.00, 'Public/assets/images/BP11.jpg', 70, 'Còn Hàng'),
('BP12', 'Razer Huntsman Mini', 3, 'Razer', 'Razer Huntsman Mini — sản phẩm thương hiệu Razer. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 3290000.00, 'Public/assets/images/BP12.jpg', 65, 'Còn Hàng'),
('BP13', 'Keychron K2 V2', 3, 'Keychron', 'Keychron K2 V2 — sản phẩm thương hiệu Keychron. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2190000.00, 'Public/assets/images/BP13.jpg', 90, 'Còn Hàng'),
('BP14', 'Corsair K100 RGB', 3, 'Corsair', 'Corsair K100 RGB — sản phẩm thương hiệu Corsair. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 4990000.00, 'Public/assets/images/BP14.jpg', 45, 'Còn Hàng'),
('BP15', 'DareU EK87 Pro', 3, 'DareU', 'DareU EK87 Pro — sản phẩm thương hiệu DareU. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1090000.00, 'Public/assets/images/BP15.jpg', 100, 'Còn Hàng'),
('BP16', 'MSI Vigor GK71 Sonic', 3, 'MSI', 'MSI Vigor GK71 Sonic — sản phẩm thương hiệu MSI. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2690000.00, 'Public/assets/images/BP16.jpg', 60, 'Còn Hàng'),
('BP17', 'SteelSeries Apex 9 TKL', 3, 'SteelSeries', 'SteelSeries Apex 9 TKL — sản phẩm thương hiệu SteelSeries. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 4290000.00, 'Public/assets/images/BP17.jpg', 40, 'Còn Hàng'),
('BP18', 'Asus ROG Strix Scope NX', 3, 'Asus', 'Asus ROG Strix Scope NX — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 3590000.00, 'Public/assets/images/BP18.jpg', 55, 'Còn Hàng'),
('BP19', 'Fuhlen G900S', 3, 'Fuhlen', 'Fuhlen G900S — sản phẩm thương hiệu Fuhlen. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 890000.00, 'Public/assets/images/BP19.jpg', 120, 'Còn Hàng'),
('L01', 'Laptop Asus Gaming Vivobook K3605VC-RP431W', 1, 'Asus', 'Laptop Asus Gaming Vivobook K3605VC-RP431W — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 22090000.00, 'Public/assets/images/L01.jpg', 297, 'Còn Hàng'),
('L010', 'Laptop Dell 15 DC15255 R7-7730U/16GB/512GB/15.6\" FHD Touch/Win 11_NK (884116430117)', 1, 'Dell', 'Laptop Dell 15 DC15255 R7-7730U/16GB/512GB/15.6\" FHD Touch/Win 11_NK (884116430117) — sản phẩm thương hiệu Dell. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 20990000.00, 'Public/assets/images/L010.webp', 100, 'Còn Hàng'),
('L011', 'Laptop Dell 15 DC15250 i7-1355U/16GB/1TB/15.6\"FHD/Win11/Office Home 2024', 1, 'Dell', 'Laptop Dell 15 DC15250 i7-1355U/16GB/1TB/15.6\"FHD/Win11/Office Home 2024 — sản phẩm thương hiệu Dell. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 24990000.00, 'Public/assets/images/L011.webp', 400, 'Còn Hàng'),
('L012', 'Laptop Lenovo Gaming LOQ E 15IAX9E i5 12450HX/16GB/512GB/15.6\"FHD/RTX 3050 6GB/Win 11', 1, 'Lenovo', 'Laptop Lenovo Gaming LOQ E 15IAX9E i5 12450HX/16GB/512GB/15.6\"FHD/RTX 3050 6GB/Win 11 — sản phẩm thương hiệu Lenovo. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 23990000.00, 'Public/assets/images/L012.webp', 500, 'Còn Hàng'),
('L013', 'Laptop Asus TUF Gaming FA506NCG-HN184W R7-7445HS/16GB/512GB/15.6\"/Nvidia GeForce RTX3050 4GB/Win11', 1, 'Asus', 'Laptop Asus TUF Gaming FA506NCG-HN184W R7-7445HS/16GB/512GB/15.6\"/Nvidia GeForce RTX3050 4GB/Win11 — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 23690000.00, 'Public/assets/images/L013.webp', 500, 'Còn Hàng'),
('L014', 'Laptop Acer Aspire 7 Gaming A715-59G-57TU i5 12450H/16GB/512GB/15.6\"FHD/Nvidia Geforce RTX3050 6GB', 1, 'Acer', 'Laptop Acer Aspire 7 Gaming A715-59G-57TU i5 12450H/16GB/512GB/15.6\"FHD/Nvidia Geforce RTX3050 6GB — sản phẩm thương hiệu Acer. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 23990000.00, 'Public/assets/images/L014.webp', 400, 'Còn Hàng'),
('L015', 'Laptop Asus TUF Gaming F16 FX607VU-RL045W Core 5-210H/ 16GB/512GB/16\"FHD+/Nvidia GeForce RTX4050 6GB/Win11', 1, 'Asus', 'Laptop Asus TUF Gaming F16 FX607VU-RL045W Core 5-210H/ 16GB/512GB/16\"FHD+/Nvidia GeForce RTX4050 6GB/Win11 — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 28990000.00, 'Public/assets/images/L015.webp', 299, 'Còn Hàng'),
('L016', 'Laptop Lenovo Ideapad Slim 3 16ARP10 AMD Ryzen 5 7533HS/24GB/512GB/16\"/Win 11 (83K80017VN)', 1, 'Lenovo', 'Laptop Lenovo Ideapad Slim 3 16ARP10 AMD Ryzen 5 7533HS/24GB/512GB/16\"/Win 11 (83K80017VN) — sản phẩm thương hiệu Lenovo. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 26990000.00, 'Public/assets/images/L016.webp', 400, 'Còn Hàng'),
('L017', 'MSI Thin 15 B13UCX i5-13420H RTX2050', 1, 'MSI', 'MSI Thin 15 B13UCX i5-13420H RTX2050 — sản phẩm thương hiệu MSI. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 21990000.00, 'Public/assets/images/L017.jpg', 120, 'Còn Hàng'),
('L018', 'Acer Aspire Lite 15 Ryzen 5 7530U', 1, 'Acer', 'Acer Aspire Lite 15 Ryzen 5 7530U — sản phẩm thương hiệu Acer. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 15990000.00, 'Public/assets/images/pending.svg', 180, 'Còn Hàng'),
('L019', 'HP Victus 15 FA1093TX i5 RTX4050', 1, 'HP', 'HP Victus 15 FA1093TX i5 RTX4050 — sản phẩm thương hiệu HP. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 28990000.00, 'Public/assets/images/L019.jpg', 150, 'Còn Hàng'),
('L02', 'Laptop Dell 15 DC15255 R5 7530U/16GB/15.6\"FHD/Win11/Office Home 2024/Microsoft 365', 1, 'Dell', 'Laptop Dell 15 DC15255 R5 7530U/16GB/15.6\"FHD/Win11/Office Home 2024/Microsoft 365 — sản phẩm thương hiệu Dell. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 18990000.00, 'Public/assets/images/L02.webp', 200, 'Còn Hàng'),
('L020', 'Lenovo LOQ 15IRX9 Core i7 RTX4060', 1, 'Lenovo', 'Lenovo LOQ 15IRX9 Core i7 RTX4060 — sản phẩm thương hiệu Lenovo. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 34990000.00, 'Public/assets/images/L020.jpg', 90, 'Còn Hàng'),
('L021', 'Dell Inspiron 15 3530 Core i5', 1, 'Dell', 'Dell Inspiron 15 3530 Core i5 — sản phẩm thương hiệu Dell. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 18990000.00, 'Public/assets/images/L021.jpg', 170, 'Còn Hàng'),
('L022', 'Asus ROG Zephyrus G14 Ryzen 9 RTX4060', 1, 'Asus', 'Asus ROG Zephyrus G14 Ryzen 9 RTX4060 — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 46990000.00, 'Public/assets/images/L022.jpg', 70, 'Còn Hàng'),
('L023', 'Gigabyte G5 KF5 i7 RTX4060', 1, 'Gigabyte', 'Gigabyte G5 KF5 i7 RTX4060 — sản phẩm thương hiệu Gigabyte. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 31990000.00, 'Public/assets/images/L023.jpg', 85, 'Còn Hàng'),
('L024', 'Huawei MateBook D16 Core i7', 1, 'Huawei', 'Huawei MateBook D16 Core i7 — sản phẩm thương hiệu Huawei. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 22990000.00, 'Public/assets/images/L024.jpg', 110, 'Còn Hàng'),
('L025', 'MSI Modern 15 Ryzen 7', 1, 'MSI', 'MSI Modern 15 Ryzen 7 — sản phẩm thương hiệu MSI. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 17990000.00, 'Public/assets/images/L025.jpg', 140, 'Còn Hàng'),
('L026', 'LG Gram 16 Ultra7', 1, 'LG', 'LG Gram 16 Ultra7 — sản phẩm thương hiệu LG. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 38990000.00, 'Public/assets/images/L026.jpg', 60, 'Còn Hàng'),
('L03', 'Leovo Legion R7000 2025 | Ryzen 7 H 255 RAM 16GB SSD 512GB RTX 5060 8GB 15.3 2K+ 180Hz', 1, 'Lenovo', 'Leovo Legion R7000 2025 | Ryzen 7 H 255 RAM 16GB SSD 512GB RTX 5060 8GB 15.3 2K+ 180Hz — sản phẩm thương hiệu Lenovo. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 33190000.00, 'Public/assets/images/L03.jpg', 400, 'Còn Hàng'),
('L04', 'Acer Nitro ProPanel ANV15-52-59RR | Core 5 210H 16GB 512GB RTX 5050 15.6\' FHD 180Hz', 1, 'Acer', 'Acer Nitro ProPanel ANV15-52-59RR | Core 5 210H 16GB 512GB RTX 5050 15.6\' FHD 180Hz — sản phẩm thương hiệu Acer. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 35990000.00, 'Public/assets/images/L04.jpg', 400, 'Còn Hàng'),
('L05', 'ASUS Zenbook 14 UX3405CA-ST648W | Ultra 9 285H 32GB 1TB Intel® Arc™ Graphics 14\' 3K OLED', 1, 'Asus', 'ASUS Zenbook 14 UX3405CA-ST648W | Ultra 9 285H 32GB 1TB Intel® Arc™ Graphics 14\' 3K OLED — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 43990000.00, 'Public/assets/images/L05.jpg', 200, 'Còn Hàng'),
('L06', 'Lenovo Legion Y7000 2024 | Core i7-13650HX 24GB 512GB RTX 4060 8GB 15.6\' FHD 144Hz', 1, 'Lenovo', 'Lenovo Legion Y7000 2024 | Core i7-13650HX 24GB 512GB RTX 4060 8GB 15.6\' FHD 144Hz — sản phẩm thương hiệu Lenovo. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 34990000.00, 'Public/assets/images/L06.jpg', 550, 'Còn Hàng'),
('L07', 'Laptop HP OmniBook 7 Aero 13-bg1087AU Ryzen AI 5 340/16GB/512GB/13.3\"/Win11/HS24/OS365 (BZ7S1PA)', 1, 'HP', 'Laptop HP OmniBook 7 Aero 13-bg1087AU Ryzen AI 5 340/16GB/512GB/13.3\"/Win11/HS24/OS365 (BZ7S1PA) — sản phẩm thương hiệu HP. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 29790000.00, 'Public/assets/images/L07.webp', 300, 'Còn Hàng'),
('L08', 'Laptop Asus Vivobook X1605VA-MB1826W i3-1315U /8GB/512GB/16\" WUXGA/Win11', 1, 'Asus', 'Laptop Asus Vivobook X1605VA-MB1826W i3-1315U /8GB/512GB/16\" WUXGA/Win11 — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 13990000.00, 'Public/assets/images/L08.webp', 200, 'Còn Hàng'),
('L09', 'Laptop Asus Vivobook S16 M3607GA-SH034W Ryzen AI 7 445/16GB/512GB/16\" OLED/Win11', 1, 'Asus', 'Laptop Asus Vivobook S16 M3607GA-SH034W Ryzen AI 7 445/16GB/512GB/16\" OLED/Win11 — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 30990000.00, 'Public/assets/images/L09.webp', 400, 'Còn Hàng'),
('PC01', 'PC Gaming Core i5-12400F RTX 3050 RGB', 2, 'Custom Build', 'PC Gaming Core i5-12400F RTX 3050 RGB — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 16500000.00, 'Public/assets/images/PC01.jpg', 50, 'Còn Hàng'),
('PC02', 'PC Gaming Intel i5-12400F RTX 3050 16GB RAM', 2, 'Custom Build', 'PC Gaming Intel i5-12400F RTX 3050 16GB RAM — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 17000000.00, 'Public/assets/images/PC02.jpg', 40, 'Còn Hàng'),
('PC03', 'PC Gaming i5-12400F RTX 3050 t?n n??c AIO', 2, 'Custom Build', 'PC Gaming i5-12400F RTX 3050 tn nc AIO — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 18000000.00, 'Public/assets/images/PC03.jpg', 30, 'Còn Hàng'),
('PC04', 'PC Gaming E-Power i5-12400F RTX 3050', 2, 'E-Power', 'PC Gaming E-Power i5-12400F RTX 3050 — sản phẩm thương hiệu E-Power. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 16800000.00, 'Public/assets/images/PC04.jpg', 25, 'Còn Hàng'),
('PC05', 'PC Gaming E-Power Ryzen 5 5600 GTX 1650', 2, 'E-Power', 'PC Gaming E-Power Ryzen 5 5600 GTX 1650 — sản phẩm thương hiệu E-Power. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 12500000.00, 'Public/assets/images/PC05.jpg', 35, 'Còn Hàng'),
('PC06', 'PC Gaming Ryzen 5 5500 GTX 1650', 2, 'Custom Build', 'PC Gaming Ryzen 5 5500 GTX 1650 — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 12000000.00, 'Public/assets/images/PC06.jpg', 45, 'Còn Hàng'),
('PC07', 'PC Gaming Ryzen 5 5600X GTX 1650', 2, 'Custom Build', 'PC Gaming Ryzen 5 5600X GTX 1650 — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 13500000.00, 'Public/assets/images/PC07.jpg', 20, 'Còn Hàng'),
('PC08', 'PC Gaming Ryzen 5 5600 RTX 2060 Super', 2, 'Custom Build', 'PC Gaming Ryzen 5 5600 RTX 2060 Super — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 19000000.00, 'Public/assets/images/PC08.jpg', 15, 'Còn Hàng'),
('PC09', 'PC build case NZXT H9 Elite RGB', 2, 'NZXT', 'PC build case NZXT H9 Elite RGB — sản phẩm thương hiệu NZXT. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 25000000.00, 'Public/assets/images/PC09.jpg', 10, 'Còn Hàng'),
('PC10', 'PC build NZXT H9 Elite White RGB', 2, 'NZXT', 'PC build NZXT H9 Elite White RGB — sản phẩm thương hiệu NZXT. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 26000000.00, 'Public/assets/images/PC010.jpg', 8, 'Còn Hàng'),
('PC11', 'PC build Corsair 4500X RGB', 2, 'Corsair', 'PC build Corsair 4500X RGB — sản phẩm thương hiệu Corsair. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 24000000.00, 'Public/assets/images/PC011.webp', 12, 'Còn Hàng'),
('PC12', 'PC build Corsair 4500X iCUE RGB', 2, 'Corsair', 'PC build Corsair 4500X iCUE RGB — sản phẩm thương hiệu Corsair. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 24500000.00, 'Public/assets/images/PC012.webp', 10, 'Còn Hàng'),
('PC13', 'PC Gaming Ryzen 7 7700 RTX4060', 2, 'Custom Build', 'PC Gaming Ryzen 7 7700 RTX4060 — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 28990000.00, 'Public/assets/images/PC013.jpg', 20, 'Còn Hàng'),
('PC14', 'PC Gaming Core i5-14400F RTX4060', 2, 'Custom Build', 'PC Gaming Core i5-14400F RTX4060 — sản phẩm thương hiệu Custom Build. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 27990000.00, 'Public/assets/images/PC014.jpg', 25, 'Còn Hàng'),
('PC15', 'PC Workstation Ryzen 9 7900 RTX4070', 2, 'AMD', 'PC Workstation Ryzen 9 7900 RTX4070 — sản phẩm thương hiệu AMD. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 43990000.00, 'Public/assets/images/PC015.jpg', 12, 'Còn Hàng'),
('PC16', 'PC Gaming i7-14700KF RTX4070 Super', 2, 'Intel', 'PC Gaming i7-14700KF RTX4070 Super — sản phẩm thương hiệu Intel. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 46990000.00, 'Public/assets/images/PC016.jpg', 10, 'Còn Hàng'),
('PC17', 'PC V?n phòng Core i3-12100', 2, 'Dell', 'PC Vn phòng Core i3-12100 — sản phẩm thương hiệu Dell. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 8990000.00, 'Public/assets/images/PC017.jpg', 40, 'Còn Hàng'),
('PC18', 'PC V?n phòng Ryzen 5 5600G', 2, 'HP', 'PC Vn phòng Ryzen 5 5600G — sản phẩm thương hiệu HP. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 10990000.00, 'Public/assets/images/PC018.jpg', 35, 'Còn Hàng'),
('PC19', 'PC Gaming Core Ultra 7 RTX5060', 2, 'MSI', 'PC Gaming Core Ultra 7 RTX5060 — sản phẩm thương hiệu MSI. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 35990000.00, 'Public/assets/images/PC019.jpg', 18, 'Còn Hàng'),
('PC20', 'PC Mini Intel N100', 2, 'ASUS', 'PC Mini Intel N100 — sản phẩm thương hiệu ASUS. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 6990000.00, 'Public/assets/images/PC020.jpg', 50, 'Còn Hàng'),
('PC21', 'PC Gaming Ryzen 5 9600X RTX5070', 2, 'Gigabyte', 'PC Gaming Ryzen 5 9600X RTX5070 — sản phẩm thương hiệu Gigabyte. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 49990000.00, 'Public/assets/images/PC021.jpg', 8, 'Còn Hàng'),
('PC22', 'PC Workstation Xeon W RTX A2000', 2, 'Lenovo', 'PC Workstation Xeon W RTX A2000 — sản phẩm thương hiệu Lenovo. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 52990000.00, 'Public/assets/images/PC022.jpg', 6, 'Còn Hàng'),
('T01', 'ONIKUMA X20 RGB', 4, 'ONIKUMA', 'ONIKUMA X20 RGB — sản phẩm thương hiệu ONIKUMA. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 350000.00, 'Public/assets/images/T01.jpg', 100, 'Còn Hàng'),
('T02', 'ONIKUMA X25 RGB', 4, 'ONIKUMA', 'ONIKUMA X25 RGB — sản phẩm thương hiệu ONIKUMA. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 420000.00, 'Public/assets/images/T02.jpg', 120, 'Còn Hàng'),
('T03', 'Infinity Saint RGB', 4, 'Infinity', 'Infinity Saint RGB — sản phẩm thương hiệu Infinity. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 390000.00, 'Public/assets/images/T03.jpg', 80, 'Còn Hàng'),
('T04', 'HyperX Cloud Stinger 2', 4, 'HyperX', 'HyperX Cloud Stinger 2 — sản phẩm thương hiệu HyperX. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 890000.00, 'Public/assets/images/T04.jpg', 60, 'Còn Hàng'),
('T05', 'Logitech G733 Lightspeed', 4, 'Logitech', 'Logitech G733 Lightspeed — sản phẩm thương hiệu Logitech. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2990000.00, 'Public/assets/images/T05.jpg', 40, 'Còn Hàng'),
('T06', 'DareU EH469 RGB', 4, 'DareU', 'DareU EH469 RGB — sản phẩm thương hiệu DareU. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 320000.00, 'Public/assets/images/T06.jpg', 100, 'Còn Hàng'),
('T07', 'Havit H2040D', 4, 'Havit', 'Havit H2040D — sản phẩm thương hiệu Havit. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 250000.00, 'Public/assets/images/T07.jpg', 150, 'Còn Hàng'),
('T08', 'Razer BlackShark V2 X', 4, 'Razer', 'Razer BlackShark V2 X — sản phẩm thương hiệu Razer. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1290000.00, 'Public/assets/images/T8.jpg', 70, 'Còn Hàng'),
('T09', 'SteelSeries Arctis 3', 4, 'SteelSeries', 'SteelSeries Arctis 3 — sản phẩm thương hiệu SteelSeries. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1590000.00, 'Public/assets/images/T9.jpg', 50, 'Còn Hàng'),
('T10', 'Sony INZONE H5 Wireless', 4, 'Sony', 'Sony INZONE H5 Wireless — sản phẩm thương hiệu Sony. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 3490000.00, 'Public/assets/images/T10.jpg', 40, 'Còn Hàng'),
('T11', 'Logitech G435 Lightspeed', 4, 'Logitech', 'Logitech G435 Lightspeed — sản phẩm thương hiệu Logitech. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1790000.00, 'Public/assets/images/T11.jpg', 70, 'Còn Hàng'),
('T12', 'HyperX Cloud III', 4, 'HyperX', 'HyperX Cloud III — sản phẩm thương hiệu HyperX. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2490000.00, 'Public/assets/images/T12.jpg', 55, 'Còn Hàng'),
('T13', 'Razer Kraken V4 X', 4, 'Razer', 'Razer Kraken V4 X — sản phẩm thương hiệu Razer. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1890000.00, 'Public/assets/images/T13.jpg', 65, 'Còn Hàng'),
('T14', 'SteelSeries Arctis Nova 5', 4, 'SteelSeries', 'SteelSeries Arctis Nova 5 — sản phẩm thương hiệu SteelSeries. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 4290000.00, 'Public/assets/images/T14.jpg', 30, 'Còn Hàng'),
('T15', 'Corsair HS80 RGB Wireless', 4, 'Corsair', 'Corsair HS80 RGB Wireless — sản phẩm thương hiệu Corsair. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 3290000.00, 'Public/assets/images/T15.jpg', 45, 'Còn Hàng'),
('T16', 'Asus ROG Delta S Core', 4, 'Asus', 'Asus ROG Delta S Core — sản phẩm thương hiệu Asus. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2190000.00, 'Public/assets/images/T16.jpg', 60, 'Còn Hàng'),
('T17', 'MSI Immerse GH30 V2', 4, 'MSI', 'MSI Immerse GH30 V2 — sản phẩm thương hiệu MSI. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1190000.00, 'Public/assets/images/T17.jpg', 80, 'Còn Hàng'),
('T18', 'JBL Quantum 360 Wireless', 4, 'JBL', 'JBL Quantum 360 Wireless — sản phẩm thương hiệu JBL. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 2790000.00, 'Public/assets/images/T18.jpg', 35, 'Còn Hàng'),
('T19', 'Edifier G4 Pro', 4, 'Edifier', 'Edifier G4 Pro — sản phẩm thương hiệu Edifier. Xem bảng thông số kỹ thuật bên dưới để biết cấu hình chi tiết.', 1590000.00, 'Public/assets/images/T19.jpg', 75, 'Còn Hàng');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `reviewId` int(11) NOT NULL,
  `productId` varchar(10) NOT NULL,
  `customerId` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shippinginfo`
--

CREATE TABLE `shippinginfo` (
  `orderId` int(11) NOT NULL,
  `receiverName` varchar(100) DEFAULT NULL,
  `receiverPhone` varchar(20) DEFAULT NULL,
  `receiverEmail` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `houseNumber` varchar(400) DEFAULT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shoppingcart`
--

CREATE TABLE `shoppingcart` (
  `cartId` int(11) NOT NULL,
  `accountId` int(11) NOT NULL,
  `createdAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shoppingcartitem`
--

CREATE TABLE `shoppingcartitem` (
  `cartId` int(11) NOT NULL,
  `productId` varchar(10) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `warranty`
--

CREATE TABLE `warranty` (
  `warrantyId` int(11) NOT NULL,
  `orderId` int(11) NOT NULL,
  `productId` varchar(10) NOT NULL,
  `startDate` date NOT NULL,
  `endDate` date NOT NULL,
  `warrantyPolicy` varchar(100) NOT NULL DEFAULT 'ChinhSachBaoHanhUI.php'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`accountId`),
  ADD UNIQUE KEY `uq_taikhoan_tendangnhap` (`username`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`categoryId`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customerId`),
  ADD UNIQUE KEY `uq_customer_account` (`accountId`),
  ADD KEY `accountId` (`accountId`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`employeeId`),
  ADD UNIQUE KEY `uq_employee_account` (`accountId`),
  ADD KEY `accountId` (`accountId`);




--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`orderId`),
  ADD KEY `customerId` (`customerId`),
  ADD KEY `employeeId` (`employeeId`);

--
-- Indexes for table `orderitem`
--
ALTER TABLE `orderitem`
  ADD PRIMARY KEY (`orderId`,`productId`),
  ADD KEY `productId` (`productId`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`paymentId`),
  ADD UNIQUE KEY `orderId` (`orderId`);


--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`productId`),
  ADD KEY `categoryId` (`categoryId`),
  ADD KEY `idx_madm_gia` (`categoryId`,`price`),
  ADD KEY `idx_hangsx` (`brand`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`reviewId`),
  ADD KEY `customerId` (`customerId`),
  ADD KEY `productId` (`productId`);

--
-- Indexes for table `shippinginfo`
--
ALTER TABLE `shippinginfo`
  ADD PRIMARY KEY (`orderId`);

--
-- Indexes for table `shoppingcart`
--
ALTER TABLE `shoppingcart`
  ADD PRIMARY KEY (`cartId`),
  ADD UNIQUE KEY `uq_cart_account` (`accountId`),
  ADD KEY `accountId` (`accountId`);

--
-- Indexes for table `shoppingcartitem`
--
ALTER TABLE `shoppingcartitem`
  ADD PRIMARY KEY (`cartId`,`productId`),
  ADD KEY `productId` (`productId`);

--
-- Indexes for table `warranty`
--
ALTER TABLE `warranty`
  ADD PRIMARY KEY (`warrantyId`),
  ADD UNIQUE KEY `orderId` (`orderId`,`productId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `accountId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customerId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `employeeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `reviewId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `warranty`
--
ALTER TABLE `warranty`
  MODIFY `warrantyId` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `category` MODIFY `categoryId` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `order` MODIFY `orderId` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `shoppingcart` MODIFY `cartId` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `payment` MODIFY `paymentId` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `khachhang_ibfk_1` FOREIGN KEY (`accountId`) REFERENCES `account` (`accountId`) ON DELETE CASCADE;

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `nhanvien_ibfk_1` FOREIGN KEY (`accountId`) REFERENCES `account` (`accountId`) ON DELETE CASCADE;




--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`customerId`) REFERENCES `customer` (`customerId`),
  ADD CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`employeeId`) REFERENCES `employee` (`employeeId`);

--
-- Constraints for table `orderitem`
--
ALTER TABLE `orderitem`
  ADD CONSTRAINT `chitietdonhang_ibfk_1` FOREIGN KEY (`orderId`) REFERENCES `order` (`orderId`) ON DELETE CASCADE,
  ADD CONSTRAINT `chitietdonhang_ibfk_2` FOREIGN KEY (`productId`) REFERENCES `product` (`productId`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`orderId`) REFERENCES `order` (`orderId`);


--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`categoryId`) REFERENCES `category` (`categoryId`);

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`productId`) REFERENCES `product` (`productId`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_customer` FOREIGN KEY (`customerId`) REFERENCES `customer` (`customerId`);

--
-- Constraints for table `shippinginfo`
--
ALTER TABLE `shippinginfo`
  ADD CONSTRAINT `thongtinnhanhang_ibfk_1` FOREIGN KEY (`orderId`) REFERENCES `order` (`orderId`) ON DELETE CASCADE;

--
-- Constraints for table `shoppingcart`
--
ALTER TABLE `shoppingcart`
  ADD CONSTRAINT `fk_cart_account` FOREIGN KEY (`accountId`) REFERENCES `account` (`accountId`) ON DELETE CASCADE;

--
-- Constraints for table `shoppingcartitem`
--
ALTER TABLE `shoppingcartitem`
  ADD CONSTRAINT `chitiet_giohang_ibfk_1` FOREIGN KEY (`cartId`) REFERENCES `shoppingcart` (`cartId`) ON DELETE CASCADE,
  ADD CONSTRAINT `chitiet_giohang_ibfk_2` FOREIGN KEY (`productId`) REFERENCES `product` (`productId`) ON DELETE CASCADE;

--
-- Constraints for table `warranty`
--
ALTER TABLE `warranty`
  ADD CONSTRAINT `warranty_ibfk_1` FOREIGN KEY (`orderId`,`productId`) REFERENCES `orderitem` (`orderId`, `productId`);
-- Dynamic product specifications
CREATE TABLE `specification` (
  `specificationId` int(11) NOT NULL AUTO_INCREMENT,
  `productId` varchar(10) NOT NULL,
  `specificationName` varchar(50) NOT NULL,
  `specificationValue` varchar(50) NOT NULL,
  PRIMARY KEY (`specificationId`),
  UNIQUE KEY `uq_product_specification` (`productId`, `specificationName`),
  CONSTRAINT `fk_specification_product` FOREIGN KEY (`productId`) REFERENCES `product` (`productId`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `specification` (`productId`, `specificationName`, `specificationValue`) VALUES
('T01', 'Loại tai nghe', 'Over-ear co day RGB'),
('T01', 'Thời lượng sử dụng', 'Khong can sac'),
('T01', 'Trọng lượng', '~350g'),
('T01', 'Thiết bị tương thích', 'PC, Laptop, PS4, Xbox'),
('T01', 'Cổng kết nối / sạc', 'Jack 3.5mm + USB (RGB)'),
('T02', 'Loại tai nghe', 'Over-ear co day RGB'),
('T02', 'Thời lượng sử dụng', 'Khong can sac'),
('T02', 'Trọng lượng', '~360g'),
('T02', 'Thiết bị tương thích', 'PC, Laptop, PS4'),
('T02', 'Cổng kết nối / sạc', 'Jack 3.5mm + USB'),
('T03', 'Loại tai nghe', 'Over-ear co day RGB'),
('T03', 'Thời lượng sử dụng', 'Khong can sac'),
('T03', 'Trọng lượng', '~340g'),
('T03', 'Thiết bị tương thích', 'PC, Laptop'),
('T03', 'Cổng kết nối / sạc', 'Jack 3.5mm'),
('T04', 'Loại tai nghe', 'Over-ear co day'),
('T04', 'Thời lượng sử dụng', 'Khong can sac'),
('T04', 'Trọng lượng', '~275g'),
('T04', 'Thiết bị tương thích', 'PC, Laptop, Console'),
('T04', 'Cổng kết nối / sạc', 'Jack 3.5mm'),
('T05', 'Loại tai nghe', 'Over-ear khong day RGB'),
('T05', 'Thời lượng sử dụng', '~29 gio'),
('T05', 'Trọng lượng', '~278g'),
('T05', 'Thiết bị tương thích', 'PC, Laptop, PS5'),
('T05', 'Cổng kết nối / sạc', 'USB Wireless (Lightspeed) + USB-C'),
('T06', 'Loại tai nghe', 'Over-ear co day RGB'),
('T06', 'Thời lượng sử dụng', 'Khong can sac'),
('T06', 'Trọng lượng', '~330g'),
('T06', 'Thiết bị tương thích', 'PC, Laptop'),
('T06', 'Cổng kết nối / sạc', 'Jack 3.5mm + USB'),
('T07', 'Loại tai nghe', 'Over-ear co day'),
('T07', 'Thời lượng sử dụng', 'Khong can sac'),
('T07', 'Trọng lượng', '~250g'),
('T07', 'Thiết bị tương thích', 'PC, Laptop'),
('T07', 'Cổng kết nối / sạc', 'Jack 3.5mm'),
('T08', 'Loại tai nghe', 'Over-ear co day'),
('T08', 'Thời lượng sử dụng', 'Khong can sac'),
('T08', 'Trọng lượng', '~240g'),
('T08', 'Thiết bị tương thích', 'PC, Laptop, Console'),
('T08', 'Cổng kết nối / sạc', 'Jack 3.5mm'),
('T09', 'Loại tai nghe', 'Over-ear co day'),
('T09', 'Thời lượng sử dụng', 'Khong can sac'),
('T09', 'Trọng lượng', '~300g'),
('T09', 'Thiết bị tương thích', 'PC, Laptop, Console, Mobile'),
('T09', 'Cổng kết nối / sạc', 'Jack 3.5mm'),
('T10', 'Loại tai nghe', 'Over-ear khong day'),
('T10', 'Thời lượng sử dụng', '30 gio'),
('T10', 'Trọng lượng', '260g'),
('T10', 'Thiết bị tương thích', 'PC,PS5,Laptop'),
('T10', 'Cổng kết nối / sạc', 'USB-C'),
('T11', 'Loại tai nghe', 'Over-ear khong day'),
('T11', 'Thời lượng sử dụng', '18 gio'),
('T11', 'Trọng lượng', '165g'),
('T11', 'Thiết bị tương thích', 'PC,Laptop,Mobile'),
('T11', 'Cổng kết nối / sạc', 'USB-C'),
('T12', 'Loại tai nghe', 'Over-ear co day'),
('T12', 'Thời lượng sử dụng', 'Khong can sac'),
('T12', 'Trọng lượng', '320g'),
('T12', 'Thiết bị tương thích', 'PC,PS5,Xbox'),
('T12', 'Cổng kết nối / sạc', 'Jack 3.5mm + USB'),
('T13', 'Loại tai nghe', 'Over-ear co day RGB'),
('T13', 'Thời lượng sử dụng', 'Khong can sac'),
('T13', 'Trọng lượng', '310g'),
('T13', 'Thiết bị tương thích', 'PC,Laptop'),
('T13', 'Cổng kết nối / sạc', 'USB'),
('T14', 'Loại tai nghe', 'Over-ear khong day'),
('T14', 'Thời lượng sử dụng', '60 gio'),
('T14', 'Trọng lượng', '265g'),
('T14', 'Thiết bị tương thích', 'PC,PS5,Mobile'),
('T14', 'Cổng kết nối / sạc', 'USB-C'),
('T15', 'Loại tai nghe', 'Over-ear khong day RGB'),
('T15', 'Thời lượng sử dụng', '20 gio'),
('T15', 'Trọng lượng', '370g'),
('T15', 'Thiết bị tương thích', 'PC,PS5'),
('T15', 'Cổng kết nối / sạc', 'USB-C'),
('T16', 'Loại tai nghe', 'Over-ear co day'),
('T16', 'Thời lượng sử dụng', 'Khong can sac'),
('T16', 'Trọng lượng', '270g'),
('T16', 'Thiết bị tương thích', 'PC,Laptop'),
('T16', 'Cổng kết nối / sạc', 'Jack 3.5mm'),
('T17', 'Loại tai nghe', 'Over-ear co day'),
('T17', 'Thời lượng sử dụng', 'Khong can sac'),
('T17', 'Trọng lượng', '220g'),
('T17', 'Thiết bị tương thích', 'PC,Laptop'),
('T17', 'Cổng kết nối / sạc', 'Jack 3.5mm'),
('T18', 'Loại tai nghe', 'Over-ear khong day'),
('T18', 'Thời lượng sử dụng', '22 gio'),
('T18', 'Trọng lượng', '255g'),
('T18', 'Thiết bị tương thích', 'PC,Mobile,PS5'),
('T18', 'Cổng kết nối / sạc', 'USB-C'),
('T19', 'Loại tai nghe', 'Over-ear co day RGB'),
('T19', 'Thời lượng sử dụng', 'Khong can sac'),
('T19', 'Trọng lượng', '330g'),
('T19', 'Thiết bị tương thích', 'PC,Laptop'),
('T19', 'Cổng kết nối / sạc', 'USB'),
('BP01', 'Loại bàn phím', 'Van phong'),
('BP01', 'Kiểu kết nối', 'Co day'),
('BP01', 'Phạm vi kết nối', '2m'),
('BP01', 'Số phím', '104'),
('BP01', 'Hệ điều hành tương thích', 'Windows'),
('BP01', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP01', 'Cổng kết nối', 'USB'),
('BP02', 'Loại bàn phím', 'Co'),
('BP02', 'Kiểu kết nối', 'Co day'),
('BP02', 'Phạm vi kết nối', '2m'),
('BP02', 'Số phím', '104'),
('BP02', 'Hệ điều hành tương thích', 'Windows'),
('BP02', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP02', 'Cổng kết nối', 'USB'),
('BP03', 'Loại bàn phím', 'Co'),
('BP03', 'Kiểu kết nối', 'Co day'),
('BP03', 'Phạm vi kết nối', '2m'),
('BP03', 'Số phím', '104'),
('BP03', 'Hệ điều hành tương thích', 'Windows'),
('BP03', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP03', 'Cổng kết nối', 'USB'),
('BP04', 'Loại bàn phím', 'Co'),
('BP04', 'Kiểu kết nối', 'Co day'),
('BP04', 'Phạm vi kết nối', '2m'),
('BP04', 'Số phím', '87'),
('BP04', 'Hệ điều hành tương thích', 'Windows'),
('BP04', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP04', 'Cổng kết nối', 'USB'),
('BP05', 'Loại bàn phím', 'Gaming'),
('BP05', 'Kiểu kết nối', 'Co day'),
('BP05', 'Phạm vi kết nối', '2m'),
('BP05', 'Số phím', '104'),
('BP05', 'Hệ điều hành tương thích', 'Windows'),
('BP05', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP05', 'Cổng kết nối', 'USB'),
('BP06', 'Loại bàn phím', 'Co'),
('BP06', 'Kiểu kết nối', 'Co day'),
('BP06', 'Phạm vi kết nối', '2m'),
('BP06', 'Số phím', '104'),
('BP06', 'Hệ điều hành tương thích', 'Windows'),
('BP06', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP06', 'Cổng kết nối', 'USB'),
('BP07', 'Loại bàn phím', 'Gaming'),
('BP07', 'Kiểu kết nối', 'Co day'),
('BP07', 'Phạm vi kết nối', '2m'),
('BP07', 'Số phím', '104'),
('BP07', 'Hệ điều hành tương thích', 'Windows'),
('BP07', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP07', 'Cổng kết nối', 'USB'),
('BP08', 'Loại bàn phím', 'Van phong'),
('BP08', 'Kiểu kết nối', 'Co day'),
('BP08', 'Phạm vi kết nối', '2m'),
('BP08', 'Số phím', '104'),
('BP08', 'Hệ điều hành tương thích', 'Windows'),
('BP08', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP08', 'Cổng kết nối', 'USB'),
('BP09', 'Loại bàn phím', 'Co'),
('BP09', 'Kiểu kết nối', 'Bluetooth/USB'),
('BP09', 'Phạm vi kết nối', '10m'),
('BP09', 'Số phím', '84'),
('BP09', 'Hệ điều hành tương thích', 'Windows/MacOS'),
('BP09', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP09', 'Cổng kết nối', 'USB-C'),
('BP10', 'Loại bàn phím', 'Co'),
('BP10', 'Kiểu kết nối', 'Bluetooth/USB/2.4GHz'),
('BP10', 'Phạm vi kết nối', '10m'),
('BP10', 'Số phím', '84'),
('BP10', 'Hệ điều hành tương thích', 'Windows/MacOS'),
('BP10', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP10', 'Cổng kết nối', 'USB-C'),
('BP11', 'Loại bàn phím', 'Co'),
('BP11', 'Kiểu kết nối', 'Co day'),
('BP11', 'Phạm vi kết nối', '2m'),
('BP11', 'Số phím', '87'),
('BP11', 'Hệ điều hành tương thích', 'Windows'),
('BP11', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP11', 'Cổng kết nối', 'USB'),
('BP12', 'Loại bàn phím', 'Co quang'),
('BP12', 'Kiểu kết nối', 'Co day'),
('BP12', 'Phạm vi kết nối', '2m'),
('BP12', 'Số phím', '61'),
('BP12', 'Hệ điều hành tương thích', 'Windows'),
('BP12', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP12', 'Cổng kết nối', 'USB-C'),
('BP13', 'Loại bàn phím', 'Co'),
('BP13', 'Kiểu kết nối', 'Bluetooth/USB'),
('BP13', 'Phạm vi kết nối', '10m'),
('BP13', 'Số phím', '84'),
('BP13', 'Hệ điều hành tương thích', 'Windows/MacOS'),
('BP13', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP13', 'Cổng kết nối', 'USB-C'),
('BP14', 'Loại bàn phím', 'Co quang'),
('BP14', 'Kiểu kết nối', 'Co day'),
('BP14', 'Phạm vi kết nối', '2m'),
('BP14', 'Số phím', '104'),
('BP14', 'Hệ điều hành tương thích', 'Windows'),
('BP14', 'Sản phẩm tương thích', 'PC'),
('BP14', 'Cổng kết nối', 'USB'),
('BP15', 'Loại bàn phím', 'Co'),
('BP15', 'Kiểu kết nối', 'Co day'),
('BP15', 'Phạm vi kết nối', '2m'),
('BP15', 'Số phím', '87'),
('BP15', 'Hệ điều hành tương thích', 'Windows'),
('BP15', 'Sản phẩm tương thích', 'PC,Laptop'),
('BP15', 'Cổng kết nối', 'USB'),
('BP16', 'Loại bàn phím', 'Co'),
('BP16', 'Kiểu kết nối', 'Co day'),
('BP16', 'Phạm vi kết nối', '2m'),
('BP16', 'Số phím', '104'),
('BP16', 'Hệ điều hành tương thích', 'Windows'),
('BP16', 'Sản phẩm tương thích', 'PC'),
('BP16', 'Cổng kết nối', 'USB'),
('BP17', 'Loại bàn phím', 'Co quang'),
('BP17', 'Kiểu kết nối', 'Co day'),
('BP17', 'Phạm vi kết nối', '2m'),
('BP17', 'Số phím', '87'),
('BP17', 'Hệ điều hành tương thích', 'Windows'),
('BP17', 'Sản phẩm tương thích', 'PC'),
('BP17', 'Cổng kết nối', 'USB-C'),
('BP18', 'Loại bàn phím', 'Co'),
('BP18', 'Kiểu kết nối', 'Co day'),
('BP18', 'Phạm vi kết nối', '2m'),
('BP18', 'Số phím', '104'),
('BP18', 'Hệ điều hành tương thích', 'Windows'),
('BP18', 'Sản phẩm tương thích', 'PC'),
('BP18', 'Cổng kết nối', 'USB'),
('BP19', 'Loại bàn phím', 'Co'),
('BP19', 'Kiểu kết nối', 'Co day'),
('BP19', 'Phạm vi kết nối', '2m'),
('BP19', 'Số phím', '104'),
('BP19', 'Hệ điều hành tương thích', 'Windows'),
('BP19', 'Sản phẩm tương thích', 'PC'),
('BP19', 'Cổng kết nối', 'USB'),
('L01', 'CPU', 'Intel Core i5-13420H'),
('L01', 'RAM', '16GB DDR4'),
('L01', 'Ổ cứng', '512GB SSD'),
('L01', 'Card đồ họa', 'RTX 3050 4GB'),
('L01', 'Màn hình', '16 inch FHD'),
('L01', 'Webcam', 'HD 720p'),
('L01', 'Bluetooth', 'Bluetooth 5.1'),
('L01', 'Pin', '3 cell 50Wh'),
('L01', 'Trọng lượng', '1.8 kg'),
('L01', 'Hệ điều hành', 'Windows 11'),
('L010', 'CPU', 'AMD Ryzen 7 7730U'),
('L010', 'RAM', '16GB DDR4'),
('L010', 'Ổ cứng', '512GB SSD'),
('L010', 'Card đồ họa', 'Radeon Graphics'),
('L010', 'Màn hình', '15.6 inch FHD Touch 120Hz'),
('L010', 'Webcam', 'HD Webcam'),
('L010', 'Bluetooth', 'Bluetooth 5.1'),
('L010', 'Pin', '54Wh'),
('L010', 'Trọng lượng', '1.9 kg'),
('L010', 'Hệ điều hành', 'Windows 11'),
('L011', 'CPU', 'Intel Core i7-1355U'),
('L011', 'RAM', '16GB DDR4'),
('L011', 'Ổ cứng', '1TB SSD'),
('L011', 'Card đồ họa', 'Intel Iris Xe'),
('L011', 'Màn hình', '15.6 inch FHD 120Hz'),
('L011', 'Webcam', 'HD Webcam'),
('L011', 'Bluetooth', 'Bluetooth 5.1'),
('L011', 'Pin', '54Wh'),
('L011', 'Trọng lượng', '1.8 kg'),
('L011', 'Hệ điều hành', 'Windows 11'),
('L012', 'CPU', 'Intel Core i5-12450HX'),
('L012', 'RAM', '16GB DDR4'),
('L012', 'Ổ cứng', '512GB SSD'),
('L012', 'Card đồ họa', 'RTX 3050 6GB'),
('L012', 'Màn hình', '15.6 inch FHD 144Hz'),
('L012', 'Webcam', 'HD Webcam'),
('L012', 'Bluetooth', 'Bluetooth 5.2'),
('L012', 'Pin', '60Wh'),
('L012', 'Trọng lượng', '1.77 kg'),
('L012', 'Hệ điều hành', 'Windows 11'),
('L013', 'CPU', 'AMD Ryzen 7 7445HS'),
('L013', 'RAM', '16GB DDR5'),
('L013', 'Ổ cứng', '512GB SSD'),
('L013', 'Card đồ họa', 'RTX 3050 4GB'),
('L013', 'Màn hình', '15.6 inch FHD 144Hz'),
('L013', 'Webcam', 'HD Webcam'),
('L013', 'Bluetooth', 'Bluetooth 5.2'),
('L013', 'Pin', '48Wh'),
('L013', 'Trọng lượng', '2.3 kg'),
('L013', 'Hệ điều hành', 'Windows 11'),
('L014', 'CPU', 'Intel Core i5-12450H'),
('L014', 'RAM', '16GB DDR4'),
('L014', 'Ổ cứng', '512GB SSD'),
('L014', 'Card đồ họa', 'RTX 3050 6GB'),
('L014', 'Màn hình', '15.6 inch FHD 144Hz'),
('L014', 'Webcam', 'HD Webcam'),
('L014', 'Bluetooth', 'Bluetooth 5.2'),
('L014', 'Pin', '48Wh'),
('L014', 'Trọng lượng', '2.1 kg'),
('L014', 'Hệ điều hành', 'Windows 11'),
('L015', 'CPU', 'Intel Core 5-210H'),
('L015', 'RAM', '16GB DDR5'),
('L015', 'Ổ cứng', '512GB SSD'),
('L015', 'Card đồ họa', 'RTX 4050 6GB'),
('L015', 'Màn hình', '16 inch FHD+ 144Hz'),
('L015', 'Webcam', 'HD Webcam'),
('L015', 'Bluetooth', 'Bluetooth 5.2'),
('L015', 'Pin', '90Wh'),
('L015', 'Trọng lượng', '2.2 kg'),
('L015', 'Hệ điều hành', 'Windows 11'),
('L016', 'CPU', 'AMD Ryzen 5 7533HS'),
('L016', 'RAM', '24GB DDR5'),
('L016', 'Ổ cứng', '512GB SSD'),
('L016', 'Card đồ họa', 'Integrated Graphics'),
('L016', 'Màn hình', '16 inch 16:10'),
('L016', 'Webcam', 'HD Webcam'),
('L016', 'Bluetooth', 'Bluetooth 5.2'),
('L016', 'Pin', '60Wh'),
('L016', 'Trọng lượng', '1.73 kg'),
('L016', 'Hệ điều hành', 'Windows 11'),
('L017', 'CPU', 'Intel Core i5-13420H'),
('L017', 'RAM', '16GB DDR4'),
('L017', 'Ổ cứng', '512GB SSD'),
('L017', 'Card đồ họa', 'RTX2050 4GB'),
('L017', 'Màn hình', '15.6 inch FHD 144Hz'),
('L017', 'Webcam', 'HD Webcam'),
('L017', 'Bluetooth', 'Bluetooth 5.2'),
('L017', 'Pin', '53Wh'),
('L017', 'Trọng lượng', '1.9 kg'),
('L017', 'Hệ điều hành', 'Windows 11'),
('L018', 'CPU', 'AMD Ryzen 5 7530U'),
('L018', 'RAM', '16GB DDR4'),
('L018', 'Ổ cứng', '512GB SSD'),
('L018', 'Card đồ họa', 'AMD Radeon Graphics'),
('L018', 'Màn hình', '15.6 inch FHD'),
('L018', 'Webcam', 'HD Webcam'),
('L018', 'Bluetooth', 'Bluetooth 5.1'),
('L018', 'Pin', '48Wh'),
('L018', 'Trọng lượng', '1.7 kg'),
('L018', 'Hệ điều hành', 'Windows 11'),
('L019', 'CPU', 'Intel Core i5-13420H'),
('L019', 'RAM', '16GB DDR5'),
('L019', 'Ổ cứng', '512GB SSD'),
('L019', 'Card đồ họa', 'RTX4050 6GB'),
('L019', 'Màn hình', '15.6 inch FHD 144Hz'),
('L019', 'Webcam', 'HD Webcam'),
('L019', 'Bluetooth', 'Bluetooth 5.3'),
('L019', 'Pin', '70Wh'),
('L019', 'Trọng lượng', '2.3 kg'),
('L019', 'Hệ điều hành', 'Windows 11'),
('L02', 'CPU', 'AMD Ryzen 5 7530U'),
('L02', 'RAM', '16GB DDR4'),
('L02', 'Ổ cứng', '512GB SSD'),
('L02', 'Card đồ họa', 'Radeon Graphics'),
('L02', 'Màn hình', '15.6 inch FHD'),
('L02', 'Webcam', 'HD 720p'),
('L02', 'Bluetooth', 'Bluetooth 5.0'),
('L02', 'Pin', '3 cell 41Wh'),
('L02', 'Trọng lượng', '1.7 kg'),
('L02', 'Hệ điều hành', 'Windows 11'),
('L020', 'CPU', 'Intel Core i7-14650HX'),
('L020', 'RAM', '24GB DDR5'),
('L020', 'Ổ cứng', '1TB SSD'),
('L020', 'Card đồ họa', 'RTX4060 8GB'),
('L020', 'Màn hình', '15.6 inch QHD 165Hz'),
('L020', 'Webcam', 'FHD Webcam'),
('L020', 'Bluetooth', 'Bluetooth 5.3'),
('L020', 'Pin', '80Wh'),
('L020', 'Trọng lượng', '2.4 kg'),
('L020', 'Hệ điều hành', 'Windows 11'),
('L021', 'CPU', 'Intel Core i5-1334U'),
('L021', 'RAM', '16GB DDR4'),
('L021', 'Ổ cứng', '512GB SSD'),
('L021', 'Card đồ họa', 'Intel Iris Xe'),
('L021', 'Màn hình', '15.6 inch FHD'),
('L021', 'Webcam', 'HD Webcam'),
('L021', 'Bluetooth', 'Bluetooth 5.1'),
('L021', 'Pin', '54Wh'),
('L021', 'Trọng lượng', '1.65 kg'),
('L021', 'Hệ điều hành', 'Windows 11'),
('L022', 'CPU', 'AMD Ryzen 9 AI HX370'),
('L022', 'RAM', '32GB LPDDR5X'),
('L022', 'Ổ cứng', '1TB SSD'),
('L022', 'Card đồ họa', 'RTX4060 8GB'),
('L022', 'Màn hình', '14 inch 2.5K OLED 165Hz'),
('L022', 'Webcam', 'FHD Webcam'),
('L022', 'Bluetooth', 'Bluetooth 5.4'),
('L022', 'Pin', '76Wh'),
('L022', 'Trọng lượng', '1.5 kg'),
('L022', 'Hệ điều hành', 'Windows 11'),
('L023', 'CPU', 'Intel Core i7-13620H'),
('L023', 'RAM', '16GB DDR5'),
('L023', 'Ổ cứng', '1TB SSD'),
('L023', 'Card đồ họa', 'RTX4060 8GB'),
('L023', 'Màn hình', '15.6 inch FHD 144Hz'),
('L023', 'Webcam', 'HD Webcam'),
('L023', 'Bluetooth', 'Bluetooth 5.3'),
('L023', 'Pin', '54Wh'),
('L023', 'Trọng lượng', '2.1 kg'),
('L023', 'Hệ điều hành', 'Windows 11'),
('L024', 'CPU', 'Intel Core i7-13620H'),
('L024', 'RAM', '16GB LPDDR5'),
('L024', 'Ổ cứng', '1TB SSD'),
('L024', 'Card đồ họa', 'Intel Iris Xe'),
('L024', 'Màn hình', '16 inch 1920x1200'),
('L024', 'Webcam', 'FHD Webcam'),
('L024', 'Bluetooth', 'Bluetooth 5.2'),
('L024', 'Pin', '60Wh'),
('L024', 'Trọng lượng', '1.68 kg'),
('L024', 'Hệ điều hành', 'Windows 11'),
('L025', 'CPU', 'AMD Ryzen 7 7730U'),
('L025', 'RAM', '16GB DDR4'),
('L025', 'Ổ cứng', '512GB SSD'),
('L025', 'Card đồ họa', 'AMD Radeon Graphics'),
('L025', 'Màn hình', '15.6 inch FHD IPS'),
('L025', 'Webcam', 'HD Webcam'),
('L025', 'Bluetooth', 'Bluetooth 5.2'),
('L025', 'Pin', '52Wh'),
('L025', 'Trọng lượng', '1.75 kg'),
('L025', 'Hệ điều hành', 'Windows 11'),
('L026', 'CPU', 'Intel Core Ultra 7 155H'),
('L026', 'RAM', '32GB LPDDR5X'),
('L026', 'Ổ cứng', '1TB SSD'),
('L026', 'Card đồ họa', 'Intel Arc Graphics'),
('L026', 'Màn hình', '16 inch WQXGA'),
('L026', 'Webcam', 'FHD Webcam'),
('L026', 'Bluetooth', 'Bluetooth 5.3'),
('L026', 'Pin', '77Wh'),
('L026', 'Trọng lượng', '1.19 kg'),
('L026', 'Hệ điều hành', 'Windows 11'),
('L03', 'CPU', 'AMD Ryzen 7 H 255'),
('L03', 'RAM', '16GB DDR5'),
('L03', 'Ổ cứng', '512GB SSD Gen4'),
('L03', 'Card đồ họa', 'RTX 5060 8GB'),
('L03', 'Màn hình', '15.3 inch 2K+ 180Hz'),
('L03', 'Webcam', 'HD Webcam'),
('L03', 'Bluetooth', 'Bluetooth 5.2'),
('L03', 'Pin', '4 cell 80Wh'),
('L03', 'Trọng lượng', '2.3 kg'),
('L03', 'Hệ điều hành', 'Windows 11'),
('L04', 'CPU', 'Intel Core 5 210H'),
('L04', 'RAM', '16GB DDR5'),
('L04', 'Ổ cứng', '512GB SSD'),
('L04', 'Card đồ họa', 'RTX 5050'),
('L04', 'Màn hình', '15.6 inch FHD 180Hz'),
('L04', 'Webcam', 'HD Webcam'),
('L04', 'Bluetooth', 'Bluetooth 5.2'),
('L04', 'Pin', '4 cell 57Wh'),
('L04', 'Trọng lượng', '2.2 kg'),
('L04', 'Hệ điều hành', 'Windows 11'),
('L05', 'CPU', 'Intel Core Ultra 9 285H'),
('L05', 'RAM', '32GB LPDDR5'),
('L05', 'Ổ cứng', '1TB SSD'),
('L05', 'Card đồ họa', 'Intel Arc Graphics'),
('L05', 'Màn hình', '14 inch 3K OLED'),
('L05', 'Webcam', 'Full HD Webcam'),
('L05', 'Bluetooth', 'Bluetooth 5.3'),
('L05', 'Pin', '75Wh'),
('L05', 'Trọng lượng', '1.2 kg'),
('L05', 'Hệ điều hành', 'Windows 11'),
('L06', 'CPU', 'Intel Core i7-13650HX'),
('L06', 'RAM', '24GB DDR5'),
('L06', 'Ổ cứng', '512GB SSD'),
('L06', 'Card đồ họa', 'RTX 4060 8GB'),
('L06', 'Màn hình', '15.6 inch FHD 144Hz'),
('L06', 'Webcam', 'HD Webcam'),
('L06', 'Bluetooth', 'Bluetooth 5.2'),
('L06', 'Pin', '80Wh'),
('L06', 'Trọng lượng', '2.4 kg'),
('L06', 'Hệ điều hành', 'Windows 11'),
('L07', 'CPU', 'AMD Ryzen AI 5 340'),
('L07', 'RAM', '16GB DDR5'),
('L07', 'Ổ cứng', '512GB SSD'),
('L07', 'Card đồ họa', 'Integrated Graphics'),
('L07', 'Màn hình', '13.3 inch 16:10'),
('L07', 'Webcam', 'Full HD Webcam'),
('L07', 'Bluetooth', 'Bluetooth 5.3'),
('L07', 'Pin', '60Wh'),
('L07', 'Trọng lượng', '1.0 kg'),
('L07', 'Hệ điều hành', 'Windows 11'),
('L08', 'CPU', 'Intel Core i3-1315U'),
('L08', 'RAM', '8GB DDR4'),
('L08', 'Ổ cứng', '512GB SSD'),
('L08', 'Card đồ họa', 'Intel UHD Graphics'),
('L08', 'Màn hình', '16 inch WUXGA'),
('L08', 'Webcam', 'HD Webcam'),
('L08', 'Bluetooth', 'Bluetooth 5.0'),
('L08', 'Pin', '42Wh'),
('L08', 'Trọng lượng', '1.8 kg'),
('L08', 'Hệ điều hành', 'Windows 11'),
('L09', 'CPU', 'AMD Ryzen AI 7 445'),
('L09', 'RAM', '16GB DDR5'),
('L09', 'Ổ cứng', '512GB SSD'),
('L09', 'Card đồ họa', 'Integrated Graphics'),
('L09', 'Màn hình', '16 inch OLED'),
('L09', 'Webcam', 'Full HD Webcam'),
('L09', 'Bluetooth', 'Bluetooth 5.3'),
('L09', 'Pin', '70Wh'),
('L09', 'Trọng lượng', '1.8 kg'),
('L09', 'Hệ điều hành', 'Windows 11'),
('PC01', 'CPU', 'Intel Core i5-12400F'),
('PC01', 'Số nhân', '6'),
('PC01', 'Số luồng', '12'),
('PC01', 'Tốc độ CPU', '2.5GHz up to 4.4GHz'),
('PC01', 'Card đồ họa', 'RTX 3050 8GB'),
('PC01', 'RAM', '16GB'),
('PC01', 'Loại RAM', 'DDR4'),
('PC01', 'Ổ cứng', '512GB SSD NVMe'),
('PC01', 'Chipset', 'B660'),
('PC02', 'CPU', 'Intel Core i5-12400F'),
('PC02', 'Số nhân', '6'),
('PC02', 'Số luồng', '12'),
('PC02', 'Tốc độ CPU', '2.5GHz up to 4.4GHz'),
('PC02', 'Card đồ họa', 'RTX 3050 8GB'),
('PC02', 'RAM', '16GB'),
('PC02', 'Loại RAM', 'DDR4'),
('PC02', 'Ổ cứng', '512GB SSD NVMe'),
('PC02', 'Chipset', 'B660'),
('PC03', 'CPU', 'Intel Core i5-12400F'),
('PC03', 'Số nhân', '6'),
('PC03', 'Số luồng', '12'),
('PC03', 'Tốc độ CPU', '2.5GHz up to 4.4GHz'),
('PC03', 'Card đồ họa', 'RTX 3050 8GB'),
('PC03', 'RAM', '16GB'),
('PC03', 'Loại RAM', 'DDR4'),
('PC03', 'Ổ cứng', '512GB SSD NVMe'),
('PC03', 'Chipset', 'B660'),
('PC04', 'CPU', 'Intel Core i5-12400F'),
('PC04', 'Số nhân', '6'),
('PC04', 'Số luồng', '12'),
('PC04', 'Tốc độ CPU', '2.5GHz up to 4.4GHz'),
('PC04', 'Card đồ họa', 'RTX 3050 8GB'),
('PC04', 'RAM', '16GB'),
('PC04', 'Loại RAM', 'DDR4'),
('PC04', 'Ổ cứng', '512GB SSD NVMe'),
('PC04', 'Chipset', 'B660'),
('PC05', 'CPU', 'AMD Ryzen 5 5600'),
('PC05', 'Số nhân', '6'),
('PC05', 'Số luồng', '12'),
('PC05', 'Tốc độ CPU', '3.5GHz up to 4.4GHz'),
('PC05', 'Card đồ họa', 'GTX 1650 4GB'),
('PC05', 'RAM', '16GB'),
('PC05', 'Loại RAM', 'DDR4'),
('PC05', 'Ổ cứng', '512GB SSD'),
('PC05', 'Chipset', 'B450'),
('PC06', 'CPU', 'AMD Ryzen 5 5500'),
('PC06', 'Số nhân', '6'),
('PC06', 'Số luồng', '12'),
('PC06', 'Tốc độ CPU', '3.6GHz up to 4.2GHz'),
('PC06', 'Card đồ họa', 'GTX 1650 4GB'),
('PC06', 'RAM', '16GB'),
('PC06', 'Loại RAM', 'DDR4'),
('PC06', 'Ổ cứng', '512GB SSD'),
('PC06', 'Chipset', 'B450'),
('PC07', 'CPU', 'AMD Ryzen 5 5600X'),
('PC07', 'Số nhân', '6'),
('PC07', 'Số luồng', '12'),
('PC07', 'Tốc độ CPU', '3.7GHz up to 4.6GHz'),
('PC07', 'Card đồ họa', 'GTX 1650 4GB'),
('PC07', 'RAM', '16GB'),
('PC07', 'Loại RAM', 'DDR4'),
('PC07', 'Ổ cứng', '512GB SSD'),
('PC07', 'Chipset', 'B550'),
('PC08', 'CPU', 'AMD Ryzen 5 5600'),
('PC08', 'Số nhân', '6'),
('PC08', 'Số luồng', '12'),
('PC08', 'Tốc độ CPU', '3.5GHz up to 4.4GHz'),
('PC08', 'Card đồ họa', 'RTX 2060 Super 8GB'),
('PC08', 'RAM', '16GB'),
('PC08', 'Loại RAM', 'DDR4'),
('PC08', 'Ổ cứng', '512GB SSD NVMe'),
('PC08', 'Chipset', 'B550'),
('PC09', 'CPU', 'Intel Core i7-13700F'),
('PC09', 'Số nhân', '16'),
('PC09', 'Số luồng', '24'),
('PC09', 'Tốc độ CPU', '2.1GHz up to 5.2GHz'),
('PC09', 'Card đồ họa', 'RTX 4070 12GB'),
('PC09', 'RAM', '32GB'),
('PC09', 'Loại RAM', 'DDR5'),
('PC09', 'Ổ cứng', '1TB SSD NVMe'),
('PC09', 'Chipset', 'Z790'),
('PC10', 'CPU', 'Intel Core i7-13700F'),
('PC10', 'Số nhân', '16'),
('PC10', 'Số luồng', '24'),
('PC10', 'Tốc độ CPU', '2.1GHz up to 5.2GHz'),
('PC10', 'Card đồ họa', 'RTX 4070 12GB'),
('PC10', 'RAM', '32GB'),
('PC10', 'Loại RAM', 'DDR5'),
('PC10', 'Ổ cứng', '1TB SSD NVMe'),
('PC10', 'Chipset', 'Z790'),
('PC11', 'CPU', 'Intel Core i7-13700F'),
('PC11', 'Số nhân', '16'),
('PC11', 'Số luồng', '24'),
('PC11', 'Tốc độ CPU', '2.1GHz up to 5.2GHz'),
('PC11', 'Card đồ họa', 'RTX 4070 12GB'),
('PC11', 'RAM', '32GB'),
('PC11', 'Loại RAM', 'DDR5'),
('PC11', 'Ổ cứng', '1TB SSD NVMe'),
('PC11', 'Chipset', 'Z790'),
('PC12', 'CPU', 'Intel Core i7-13700F'),
('PC12', 'Số nhân', '16'),
('PC12', 'Số luồng', '24'),
('PC12', 'Tốc độ CPU', '2.1GHz up to 5.2GHz'),
('PC12', 'Card đồ họa', 'RTX 4070 12GB'),
('PC12', 'RAM', '32GB'),
('PC12', 'Loại RAM', 'DDR5'),
('PC12', 'Ổ cứng', '1TB SSD NVMe'),
('PC12', 'Chipset', 'Z790'),
('PC13', 'CPU', 'AMD Ryzen 7 7700'),
('PC13', 'Số nhân', '8'),
('PC13', 'Số luồng', '16'),
('PC13', 'Tốc độ CPU', '3.8GHz up to 5.3GHz'),
('PC13', 'Card đồ họa', 'RTX4060 8GB'),
('PC13', 'RAM', '32GB'),
('PC13', 'Loại RAM', 'DDR5'),
('PC13', 'Ổ cứng', '1TB SSD NVMe'),
('PC13', 'Chipset', 'B650'),
('PC14', 'CPU', 'Intel Core i5-14400F'),
('PC14', 'Số nhân', '10'),
('PC14', 'Số luồng', '16'),
('PC14', 'Tốc độ CPU', '2.5GHz up to 4.7GHz'),
('PC14', 'Card đồ họa', 'RTX4060 8GB'),
('PC14', 'RAM', '16GB'),
('PC14', 'Loại RAM', 'DDR5'),
('PC14', 'Ổ cứng', '1TB SSD NVMe'),
('PC14', 'Chipset', 'B760'),
('PC15', 'CPU', 'AMD Ryzen 9 7900'),
('PC15', 'Số nhân', '12'),
('PC15', 'Số luồng', '24'),
('PC15', 'Tốc độ CPU', '3.7GHz up to 5.4GHz'),
('PC15', 'Card đồ họa', 'RTX4070 12GB'),
('PC15', 'RAM', '64GB'),
('PC15', 'Loại RAM', 'DDR5'),
('PC15', 'Ổ cứng', '2TB SSD NVMe'),
('PC15', 'Chipset', 'X670'),
('PC16', 'CPU', 'Intel Core i7-14700KF'),
('PC16', 'Số nhân', '20'),
('PC16', 'Số luồng', '28'),
('PC16', 'Tốc độ CPU', '3.4GHz up to 5.6GHz'),
('PC16', 'Card đồ họa', 'RTX4070 Super'),
('PC16', 'RAM', '32GB'),
('PC16', 'Loại RAM', 'DDR5'),
('PC16', 'Ổ cứng', '2TB SSD'),
('PC16', 'Chipset', 'Z790'),
('PC17', 'CPU', 'Intel Core i3-12100'),
('PC17', 'Số nhân', '4'),
('PC17', 'Số luồng', '8'),
('PC17', 'Tốc độ CPU', '3.3GHz up to 4.3GHz'),
('PC17', 'Card đồ họa', 'Intel UHD730'),
('PC17', 'RAM', '8GB'),
('PC17', 'Loại RAM', 'DDR4'),
('PC17', 'Ổ cứng', '512GB SSD'),
('PC17', 'Chipset', 'H610'),
('PC18', 'CPU', 'AMD Ryzen 5 5600G'),
('PC18', 'Số nhân', '6'),
('PC18', 'Số luồng', '12'),
('PC18', 'Tốc độ CPU', '3.9GHz up to 4.4GHz'),
('PC18', 'Card đồ họa', 'Radeon Vega 7'),
('PC18', 'RAM', '16GB'),
('PC18', 'Loại RAM', 'DDR4'),
('PC18', 'Ổ cứng', '512GB SSD'),
('PC18', 'Chipset', 'B550'),
('PC19', 'CPU', 'Intel Core Ultra 7 265K'),
('PC19', 'Số nhân', '20'),
('PC19', 'Số luồng', '20'),
('PC19', 'Tốc độ CPU', '3.9GHz up to 5.5GHz'),
('PC19', 'Card đồ họa', 'RTX5060 8GB'),
('PC19', 'RAM', '32GB'),
('PC19', 'Loại RAM', 'DDR5'),
('PC19', 'Ổ cứng', '1TB SSD'),
('PC19', 'Chipset', 'Z890'),
('PC20', 'CPU', 'Intel Processor N100'),
('PC20', 'Số nhân', '4'),
('PC20', 'Số luồng', '4'),
('PC20', 'Tốc độ CPU', '3.4GHz'),
('PC20', 'Card đồ họa', 'Intel UHD'),
('PC20', 'RAM', '8GB'),
('PC20', 'Loại RAM', 'DDR4'),
('PC20', 'Ổ cứng', '256GB SSD'),
('PC20', 'Chipset', 'Integrated'),
('PC21', 'CPU', 'AMD Ryzen 5 9600X'),
('PC21', 'Số nhân', '6'),
('PC21', 'Số luồng', '12'),
('PC21', 'Tốc độ CPU', '3.9GHz up to 5.4GHz'),
('PC21', 'Card đồ họa', 'RTX5070 12GB'),
('PC21', 'RAM', '32GB'),
('PC21', 'Loại RAM', 'DDR5'),
('PC21', 'Ổ cứng', '2TB SSD'),
('PC21', 'Chipset', 'B850'),
('PC22', 'CPU', 'Intel Xeon W-2245'),
('PC22', 'Số nhân', '8'),
('PC22', 'Số luồng', '16'),
('PC22', 'Tốc độ CPU', '3.9GHz up to 4.7GHz'),
('PC22', 'Card đồ họa', 'RTX A2000 12GB'),
('PC22', 'RAM', '64GB'),
('PC22', 'Loại RAM', 'DDR4 ECC'),
('PC22', 'Ổ cứng', '2TB SSD'),
('PC22', 'Chipset', 'C422');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
