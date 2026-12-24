<?php

session_start();
require_once __DIR__ . '/../Config/QuanTriAuth.php';

require_once __DIR__ . '/../Boundary/DangNhapUI.php';

$dangNhapUI = new DangNhapUI();

$error = "";

// Kiểm tra người dùng đã gửi form đăng nhập chưa
if ($_SERVER['REQUEST_METHOD'] == "POST")
{
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    // Kiểm tra thông tin nhập vào
    if (!is_string($username) or !is_string($password) or
        trim($username) == "" or $password == "")
    {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    }
    else
    {
        // Gọi phương thức đăng nhập
        $result = $dangNhapUI->dangNhap($username, $password);

        if ($result === true)
        {
            if (!empty($_SESSION['checkoutReturn']) && ($_SESSION['role'] ?? '') === 'KHACHHANG') {
                $checkoutUrl = $_SESSION['checkoutReturn'];
                unset($_SESSION['checkoutReturn']);
                header("Location: " . (is_string($checkoutUrl) ? $checkoutUrl : 'DatHang.php'));
                exit();
            }
            unset($_SESSION['checkoutReturn']);
            header("Location: " . techqnBase() . quanTriHome($_SESSION['role'], $_SESSION['typeEmployee'] ?? ''));
            exit();
        }
        else
        {
            $error = "Tài khoản hoặc mật khẩu không chính xác.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập | TechQN</title>

    <link rel="stylesheet" href="../Public/CSS/Header.css">
    <link rel="stylesheet" href="../Public/CSS/TaiKhoan.css">
    <link rel="stylesheet" href="../Public/CSS/ThongBao.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="../Public/js/thongbao.js"></script>
</head>

<body class="auth-page">

    <!-- Dải sóng ánh sáng nền -->
    <div class="bg-wave wave-1"></div>
    <div class="bg-wave wave-2"></div>

    <main class="auth-layout">

        <!-- Banner bên trái -->
        <section class="auth-banner">
            <a class="auth-logo" href="../Index.php">
                <span class="logo-chip"><i class="fa-solid fa-microchip"></i></span>
                <span class="logo-text">
                    <strong>TechQN</strong>
                </span>
            </a>

            <div class="auth-banner-content">
                <h1>
                    Công nghệ đỉnh cao.
                    <br>
                    Trải nghiệm khác biệt.
                </h1>

                <p>Laptop, PC và phụ kiện chính hãng.</p>

                <div class="auth-badge">
                    <i class="fa-solid fa-check"></i> Hàng chính hãng • Bảo hành 24 tháng
                </div>
            </div>

            <!-- Khối đồ họa quả cầu năng lượng neon (không cần ảnh ngoài) -->
            <div class="cyber-visual" aria-hidden="true">
                <div class="orb-ring ring-outer"></div>
                <div class="orb-ring ring-middle"></div>
                <div class="orb-core">
                    <i class="fa-solid fa-atom"></i>
                </div>
                <div class="hud-card hud-left">
                    <span class="hud-dot"></span>
                    <div class="hud-bars">
                        <i style="height: 45%"></i>
                        <i style="height: 80%"></i>
                        <i style="height: 60%"></i>
                        <i style="height: 95%"></i>
                    </div>
                </div>
                <div class="hud-card hud-right">
                    <span class="hud-line"></span>
                    <span class="hud-line short"></span>
                    <span class="hud-line"></span>
                </div>
            </div>
        </section>

        <!-- Form đăng nhập bên phải -->
        <section class="auth-form">
            <h2>Đăng nhập</h2>
            <p class="auth-subtitle">Chào mừng bạn đến với TechQN. Khám phá công nghệ mới nhất.</p>

            <!-- Thông báo lỗi -->
            <?php if ($error != ""): ?>
                <p class="auth-error">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Thông báo đăng ký thành công -->
            <?php if (!empty($_SESSION['notice'])): ?>
                <p class="auth-notice">
                    <?php echo htmlspecialchars($_SESSION['notice']); ?>
                </p>
                <?php unset($_SESSION['notice']); ?>
            <?php endif; ?>

            <!-- Form đăng nhập -->
            <form method="POST" action="DangNhap.php">
                <label for="username">Email</label>
                <div class="input-group">
                    <i class="fa-regular fa-envelope input-icon"></i>
                    <input type="email"
                           id="username"
                           name="username"
                           placeholder="Nhập email của bạn"
                           required>
                </div>

                <label for="password">Mật khẩu</label>
                <div class="input-group">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Nhập mật khẩu"
                           required>
                    <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
                </div>

                <button type="submit">
                    Đăng nhập <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <p class="auth-switch">
                Chưa có tài khoản?
                <a href="DangKy.php">Đăng ký ngay</a>
            </p>
        </section>

    </main>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                togglePassword.classList.toggle('fa-eye');
                togglePassword.classList.toggle('fa-eye-slash');
            });
        }
    </script>

</body>

</html>