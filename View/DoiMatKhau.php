<?php
session_start();
require_once __DIR__ . '/../Config/QuanTriAuth.php';
require_once __DIR__ . '/../Boundary/DoiMatKhauUI.php';
if (empty($_SESSION['accountId'])) { header('Location: DangNhap.php'); exit(); }
$home = techqnBase() . (($_SESSION['role'] ?? '') === 'KHACHHANG' ? 'View/ThongTinCaNhan.php' : quanTriHome($_SESSION['role'], $_SESSION['typeEmployee'] ?? ''));
if (empty($_SESSION['passwordToken'])) { $_SESSION['passwordToken'] = bin2hex(random_bytes(32)); }
$message = '';
$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if (!hash_equals($_SESSION['passwordToken'], qInput($_POST, 'token'))) { http_response_code(403); exit(); }
    $ui = new DoiMatKhauUI();
    $result = $ui->doiMatKhau($_SESSION['accountId'], $_POST['old'] ?? '', $_POST['new'] ?? '', $_POST['confirm'] ?? '');
    $ok = $result === true;
    $message = $ok ? 'Đổi mật khẩu thành công.' : $result;
}
?>
<!DOCTYPE html>
<html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Đổi mật khẩu</title><link rel="stylesheet" href="../Public/CSS/TaiKhoan.css"><link rel="stylesheet" href="../Public/CSS/ThongBao.css">
<script defer src="../Public/js/thongbao.js"></script>
</head>
<body class="password-page">
<main class="auth-layout password-layout">
<section class="auth-form">
<div class="password-brand">Tech<span>QN</span></div>
<h2>Đổi mật khẩu</h2>
<p class="password-subtitle">Cập nhật mật khẩu tài khoản của bạn</p>
<?php if ($message): ?><p class="<?= $ok ? 'auth-notice' : 'auth-error' ?>"><?= qEscape($message) ?></p><?php endif; ?>
<form method="POST">
<input type="hidden" name="token" value="<?= qEscape($_SESSION['passwordToken']) ?>">
<p><label>Mật khẩu hiện tại<input type="password" name="old" required></label></p>
<p><label>Mật khẩu mới<input type="password" name="new" minlength="8" required></label></p>
<p><label>Xác nhận mật khẩu mới<input type="password" name="confirm" required></label></p>
<button type="submit">Đổi mật khẩu</button>
<a class="password-back" href="<?= qEscape($home) ?>">← Quay lại</a>
</form>
</section>
</main>
</body>
</html>
