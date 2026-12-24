<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Kế toán');
require_once __DIR__ . '/../../../Boundary/NhanVienKeToanUI.php';
$ui = new NhanVienKeToanUI();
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
    <a class="qt-tile" href="<?= qEscape($ui->selectQuanLyHoaDon()) ?>"><img src="<?= qEscape($base) ?>Public/images/icons/file.svg" alt=""><strong>Quản lý hóa đơn</strong></a>
    <a class="qt-tile" href="<?= qEscape($ui->selectBaoCaoDoanhThu()) ?>"><img src="<?= qEscape($base) ?>Public/images/icons/chart.svg" alt=""><strong>Báo cáo doanh thu</strong></a>
</div>

<?php require __DIR__ . '/../../QuanTri/Footer.php'; ?>
