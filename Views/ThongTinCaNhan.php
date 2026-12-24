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
$pwError = '';
$showPwModal = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    if (!hash_equals($_SESSION['accountToken'], qInput($_POST, 'token')))
    {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ.');
    }

    $action = qInput($_POST, 'action');

    if ($action === 'changePassword')
    {
        $showPwModal = true;
        $oldPassword = qInput($_POST, 'oldPassword');
        $newPassword = qInput($_POST, 'newPassword');
        $confirmPassword = qInput($_POST, 'confirmPassword');

        if ($newPassword !== $confirmPassword)
        {
            $pwError = 'Mật khẩu xác nhận không khớp.';
        }
        elseif (strlen($newPassword) < 6)
        {
            $pwError = 'Mật khẩu mới phải có tối thiểu 6 ký tự.';
        }
        else
        {
            require_once __DIR__ . '/../Boundary/DoiMatKhauUI.php';
            $pwUi = new DoiMatKhauUI();
            $result = $pwUi->doiMatKhau($oldPassword, $newPassword, $confirmPassword);
            if ($result === true)
            {
                $_SESSION['profileNotice'] = 'Đã đổi mật khẩu thành công.';
                header('Location: ThongTinCaNhan.php');
                exit();
            }
            $pwError = $result;
        }
    }
    else
    {
        $result = $ui->capNhat(
            qInput($_POST, 'firstName'),
            qInput($_POST, 'lastName'),
            qInput($_POST, 'birthDate'),
            qInput($_POST, 'email'),
            qInput($_POST, 'phone'),
            qInput($_POST, 'address')
        );
        if ($result === true)
        {
            $_SESSION['profileNotice'] = 'Đã cập nhật thông tin cá nhân.';
            header('Location: ThongTinCaNhan.php');
            exit();
        }
        $error = $result;
    }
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
    <link rel="stylesheet" href="../Public/CSS/HoSo.css?v=2">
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
            <button type="button" class="profile-btn" onclick="document.getElementById('pwModal').classList.add('show'); document.body.style.overflow='hidden';">Đổi mật khẩu</button>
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

<!-- POPUP ĐỔI MẬT KHẨU -->
<div id="pwModal" class="pw-modal-overlay <?= $showPwModal ? 'show' : '' ?>" onclick="if(event.target===this){this.classList.remove('show'); document.body.style.overflow='';}">
    <div class="pw-modal-card">
        <button type="button" class="pw-close-btn" onclick="document.getElementById('pwModal').classList.remove('show'); document.body.style.overflow='';" aria-label="Đóng">&times;</button>
        <div class="pw-header">
            <span class="pw-badge">TechQN</span>
            <h2>Đổi mật khẩu</h2>
            <p>Cập nhật mật khẩu tài khoản của bạn để bảo mật tốt hơn.</p>
        </div>

        <?php if ($pwError): ?>
            <div class="pw-error-box"><?= qEscape($pwError) ?></div>
        <?php endif; ?>

        <form method="POST" action="ThongTinCaNhan.php">
            <input type="hidden" name="token" value="<?= qEscape($_SESSION['accountToken']) ?>">
            <input type="hidden" name="action" value="changePassword">

            <div class="pw-group">
                <label for="old_pw">Mật khẩu hiện tại</label>
                <div class="pw-input-wrap">
                    <input type="password" id="old_pw" name="oldPassword" placeholder="Nhập mật khẩu hiện tại" required>
                    <button type="button" class="pw-toggle" onclick="var el=document.getElementById('old_pw'); el.type=el.type==='password'?'text':'password'; this.textContent=el.type==='password'?'Hiện':'Ẩn';">Hiện</button>
                </div>
            </div>

            <div class="pw-group">
                <label for="new_pw">Mật khẩu mới</label>
                <div class="pw-input-wrap">
                    <input type="password" id="new_pw" name="newPassword" placeholder="Tối thiểu 6 ký tự" required>
                    <button type="button" class="pw-toggle" onclick="var el=document.getElementById('new_pw'); el.type=el.type==='password'?'text':'password'; this.textContent=el.type==='password'?'Hiện':'Ẩn';">Hiện</button>
                </div>
            </div>

            <div class="pw-group">
                <label for="confirm_pw">Xác nhận mật khẩu mới</label>
                <div class="pw-input-wrap">
                    <input type="password" id="confirm_pw" name="confirmPassword" placeholder="Nhập lại mật khẩu mới" required>
                    <button type="button" class="pw-toggle" onclick="var el=document.getElementById('confirm_pw'); el.type=el.type==='password'?'text':'password'; this.textContent=el.type==='password'?'Hiện':'Ẩn';">Hiện</button>
                </div>
            </div>

            <button type="submit" class="pw-submit-btn">Lưu mật khẩu mới</button>
            <button type="button" class="pw-cancel-btn" onclick="document.getElementById('pwModal').classList.remove('show'); document.body.style.overflow='';">Hủy</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/Bottom.php'; ?>
</body>
</html>
