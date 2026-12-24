<?php
$base = techqnBase();
$roleName = $_SESSION['role'] == 'ADMIN' ? 'Quản trị viên' : 'Nhân viên ' . mb_strtolower($_SESSION['typeEmployee']);
$menu = ['Index.php' => ['Tổng quan', 'home']];
switch ($_SESSION['typeEmployee'])
{
    case 'Bán hàng':
        $menu += [
            'QuanLyDonHang.php' => ['Quản lý đơn hàng', 'file'],
            'TraCuuBaoHanh.php' => ['Tra cứu bảo hành', 'shield']
        ];
        break;
    case 'Quản lý sản phẩm':
        $menu += ['QuanLySanPham.php' => ['Quản lý sản phẩm', 'box'], 'QuanLyDanhMuc.php' => ['Quản lý danh mục', 'tag']];
        break;
    case 'Kế toán':
        $menu += ['QuanLyHoaDon.php' => ['Quản lý hóa đơn', 'file'], 'DoanhThu.php' => ['Báo cáo doanh thu', 'chart']];
        break;
    default:
        $menu += ['QuanLyTaiKhoanNhanVien.php' => ['Tài khoản nhân viên', 'user'], 'QuanLyHoatDong.php' => ['Báo cáo hoạt động', 'chart']];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= qEscape($pageTitle) ?> | TechQN</title>
    <link rel="stylesheet" href="<?= qEscape($base . 'Public/CSS/QuanTri/QuanTri.css') ?>">
<link rel="stylesheet" href="<?= qEscape($base) ?>Public/CSS/ThongBao.css">
<script defer src="<?= qEscape($base) ?>Public/js/thongbao.js"></script>
</head>
<body>
    <div class="qt-layout">
        <?php require __DIR__ . '/Sidebar.php'; ?>
        <div class="qt-main">
            <?php require __DIR__ . '/Header.php'; ?>
            <main class="qt-content">
                <?php if (isset($_SESSION['quanTriMessage'])): ?>
                    <p class="qt-notice <?= $_SESSION['quanTriSuccess'] ? 'success' : 'error' ?>">
                        <?= qEscape($_SESSION['quanTriMessage']) ?>
                    </p>
                    <?php unset($_SESSION['quanTriMessage'], $_SESSION['quanTriSuccess']); ?>
                <?php endif; ?>
