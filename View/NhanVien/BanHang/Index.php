<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Bán hàng');
require_once __DIR__ . '/../../../Boundary/NhanVienBanHangUI.php';
$ui = new NhanVienBanHangUI();
$staff['name'] = $_SESSION['name'];
$staff['position'] = $staff['position'] ?? 'Quản trị viên';
$pageTitle = 'Tổng quan';
require __DIR__ . '/../../QuanTri/Layout.php';
?>

<section class="qt-card">
    <div class="qt-account-heading">
        <h2>Thông tin tài khoản</h2>
        <a class="qt-btn" href="<?= qEscape($base . 'View/DoiMatKhau.php') ?>">Đổi mật khẩu</a>
    </div>
<div class="qt-detail">
<div><small>Họ tên</small><strong><?= qEscape($staff['name'] ?? '') ?></strong>
    </div>
<div><small>Email đăng nhập</small><strong><?= qEscape($staff['username'] ?? '') ?></strong>
    </div>
<div><small>Chức vụ</small><strong><?= qEscape($staff['position'] ?? '') ?></strong>
    </div>
<div><small>Số điện thoại</small><strong><?= qEscape($staff['phone'] ?? '') ?></strong>
    </div>
</div>
</section>
<h2>Chức năng</h2>
<div class="qt-grid">
    <a class="qt-tile" href="<?= qEscape($ui->selectQuanLyDonHang()) ?>"><img src="<?= qEscape($base) ?>Public/images/icons/file.svg" alt=""><strong>Quản lý đơn hàng</strong></a>
    <a class="qt-tile" href="<?= qEscape($ui->selectTraCuuBaoHanh()) ?>"><img src="<?= qEscape($base) ?>Public/images/icons/shield.svg" alt=""><strong>Tra cứu bảo hành</strong></a>
</div>

<section class="qt-card">
    <button type="button" class="qt-btn" onclick="var p=document.getElementById('lookupPanel'); p.hidden=!p.hidden;">Tra cứu sản phẩm</button>
    <div id="lookupPanel" hidden>
        <iframe title="Tra cứu sản phẩm" src="TraCuuSanPham.php?embedded=1" style="width:100%;height:650px;border:0"></iframe>
    </div>
</section>
<?php require __DIR__ . '/../../QuanTri/Footer.php'; ?>
