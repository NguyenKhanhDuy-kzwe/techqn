<?php
session_start();
require_once __DIR__ . '/../Config/QuanTriAuth.php';

if (!isset($_SESSION['accountId']))
{
    header('Location: DangNhap.php');
    exit();
}
if (($_SESSION['role'] ?? '') != 'KHACHHANG')
{
    header('Location: ' . techqnBase() . quanTriHome($_SESSION['role'], $_SESSION['typeEmployee'] ?? ''));
    exit();
}
require_once __DIR__ . '/../Boundary/ThongTinCaNhanUI.php';
$ui = new ThongTinCaNhanUI();
if (empty($_SESSION['accountToken']))
{
    $_SESSION['accountToken'] = bin2hex(random_bytes(32));
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    if (!hash_equals($_SESSION['accountToken'], qInput($_POST, 'token')))
    {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ.');
    }
    $result = $ui->capNhat(qInput($_POST, 'firstName'), qInput($_POST, 'lastName'),
        qInput($_POST, 'birthDate'), qInput($_POST, 'email'), qInput($_POST, 'phone'), qInput($_POST, 'address'));
    if ($result === true)
    {
        $_SESSION['profileNotice'] = 'Đã cập nhật thông tin cá nhân.';
        header('Location: ThongTinCaNhan.php');
        exit();
    }
    $error = $result;
}
$profile = $ui->selectAvatar() ?: [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thông tin cá nhân | TechQN</title>
    <link rel="stylesheet" href="../Public/CSS/Header.css">
    <link rel="stylesheet" href="../Public/CSS/Bottom.css">
    <link rel="stylesheet" href="../Public/CSS/HoSo.css">
</head>
<body>
<?php require __DIR__ . '/Header.php'; ?>
<main class="profile-page">
    <h1>Thông tin cá nhân</h1>
    <section class="profile-card">
        <div class="profile-identity">
            <img src="../<?= qEscape(techqnImage($_SESSION['avatar'] ?? '', 'Public/images/icons/user.svg')) ?>" alt="Ảnh đại diện">
            <div><h2><?= qEscape($_SESSION['name']) ?></h2><p>Khách hàng #<?= (int)$_SESSION['customerId'] ?></p></div>
        </div>
        <?php if ($error): ?><p class="profile-error"><?= qEscape($error) ?></p><?php endif; ?>
        <?php if (!empty($_SESSION['profileNotice'])): ?><p class="profile-success"><?= qEscape($_SESSION['profileNotice']) ?></p><?php unset($_SESSION['profileNotice']); endif; ?>
        <div class="profile-fields">
            <?php foreach (['lastName'=>'Họ','firstName'=>'Tên','birthDate'=>'Ngày sinh','email'=>'Email liên hệ','phone'=>'Số điện thoại','address'=>'Địa chỉ'] as $key=>$label): ?>
                <p><?= qEscape($label) ?>: <?= qEscape($profile[$key] ?? '') ?></p>
            <?php endforeach; ?>
        </div>
        <div class="profile-actions">
        <button type="button" class="profile-btn" onclick="var f=document.getElementById('editProfile'); f.style.display=f.style.display==='none'?'':'none';">Sửa thông tin</button>
        <a class="profile-btn" href="DoiMatKhau.php">Đổi mật khẩu</a>
        <form action="DangXuat.php" method="POST" data-confirm="<?= qEscape($ui->selectDangXuat()) ?>">
            <input type="hidden" name="token" value="<?= qEscape($_SESSION['accountToken']) ?>">
            <button class="profile-btn logout">Đăng xuất</button>
        </form>
        </div>
        <form method="POST" class="profile-fields" id="editProfile" style="<?= $error ? '' : 'display:none' ?>">
            <input type="hidden" name="token" value="<?= qEscape($_SESSION['accountToken']) ?>">
            <?php foreach (['lastName'=>'Họ','firstName'=>'Tên','birthDate'=>'Ngày sinh','email'=>'Email liên hệ','phone'=>'Số điện thoại','address'=>'Địa chỉ'] as $key=>$label): ?>
                <label><?= qEscape($label) ?><input name="<?= $key ?>" type="<?= ['birthDate'=>'date','email'=>'email','phone'=>'tel'][$key] ?? 'text' ?>" required value="<?= qEscape($key == 'birthDate' ? substr($profile[$key] ?? '',0,10) : ($profile[$key] ?? '')) ?>"></label>
            <?php endforeach; ?>
            <button class="profile-btn">Cập nhật</button>
        </form>

    </section>
</main>
<?php require __DIR__ . '/Bottom.php'; ?>
</body>
</html>
