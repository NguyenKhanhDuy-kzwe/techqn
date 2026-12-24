<?php
require_once __DIR__ . "/../Config/AssetPath.php";
require_once __DIR__ . "/../Config/QuanTriAuth.php";

// Xác định đường dẫn theo vị trí trang hiện tại
if (basename(dirname($_SERVER['SCRIPT_NAME'])) == "View")
{
    $path = "../";
}
else
{
    $path = "";
}

?>

<div class="header">

    <!-- Hotline và Email -->
    <div class="header-header">

        <a href="tel:0123456789">
            Hotline: 0123456789
        </a>

        <a href="mailto:TechQN@gmail.com">
            Email: TechQN@gmail.com
        </a>

    </div>

    <!-- Phần chính của Header -->
    <div class="header-mid">

        <!-- Logo -->
		<a href="<?= $path ?>Index.php" class="logo">TechQN</a>

        <!-- Tìm kiếm sản phẩm -->
        <form action="<?= $path ?>View/SanPham.php"
              method="GET"
              class="search">

            <input type="text"
                   name="keyword"
                   placeholder="Bạn muốn tìm gì?">

            <button type="submit">

                <img src="<?= $path ?>Public/images/icons/search.svg"
                     alt="Tìm kiếm">

            </button>

        </form>

        <?php if (!isset($_SESSION['accountId']) || ($_SESSION['role'] ?? '') == 'KHACHHANG'): ?>
        <!-- Lịch sử đơn hàng -->
        <a href="<?= $path ?>Index.php?action=lichSuDonHang"
           class="header-link">

            <img src="<?= $path ?>Public/images/icons/file.svg"
                 alt="Lịch sử đơn hàng">

            Lịch Sử Đơn Hàng

        </a>

        <!-- Giỏ hàng -->
        <a href="<?= $path ?>Index.php?action=gioHang"
           class="header-link">

            <img src="<?= $path ?>Public/images/icons/cart.svg"
                 alt="Giỏ hàng">

            Giỏ Hàng

        </a>

        <?php endif; ?>

        <!-- Kiểm tra người dùng đã đăng nhập chưa -->
        <?php if (isset($_SESSION['accountId'])): ?>

            <!-- Thông tin tài khoản -->
            <a href="<?= qEscape(($_SESSION['role'] ?? '') == 'KHACHHANG' ? $path . 'Index.php?action=avatar' : $path . quanTriHome($_SESSION['role'], $_SESSION['typeEmployee'] ?? '')) ?>"
               class="header-link">

                <?php if (!empty($_SESSION['avatar'])): ?>

                    <img class="header-avatar"
                         src="<?= htmlspecialchars($path . techqnImage($_SESSION['avatar'], 'Public/images/icons/user.svg')) ?>"
                         alt="Ảnh đại diện">

                <?php else: ?>

                    <img src="<?= $path ?>Public/images/icons/user.svg"
                         alt="Tài khoản">

                <?php endif; ?>

                Chào, <?= htmlspecialchars($_SESSION['name'] ?? '') ?>

            </a>

        <?php else: ?>

            <!-- Đăng nhập -->
            <a href="<?= $path ?>Index.php?action=dangNhap"
               class="header-link">

                <img src="<?= $path ?>Public/images/icons/user.svg"
                     alt="Đăng nhập">

                Đăng Nhập

            </a>

        <?php endif; ?>

    </div>

    <!-- Menu điều hướng -->
    <div class="header-bottom">

        <!-- Trang chủ -->
        <a href="<?= $path ?>Index.php">

            <img src="<?= $path ?>Public/images/icons/home.svg"
                 alt="Trang chủ">

            Trang chủ

        </a>

        <!-- Sản phẩm -->
        <a href="<?= $path ?>Index.php?action=sanPham">

            <img src="<?= $path ?>Public/images/icons/laptop.svg"
                 alt="Sản phẩm">

            Sản Phẩm

        </a>

    </div>

</div>