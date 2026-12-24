<?php

session_start();

require_once __DIR__ . '/../Boundary/DangKyUI.php';

$dangKyUI = new DangKyUI();

$error = "";

// Kiểm tra người dùng đã nhấn nút đăng ký chưa
if ($_SERVER['REQUEST_METHOD'] == "POST")
{
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $birthDate = $_POST['birthDate'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $confirm = $_POST['confirm'];

    // Kiểm tra mật khẩu xác nhận
    if ($password != $confirm)
    {
        $error = "Mật khẩu xác nhận không khớp.";
    }
    else
    {
        // Gọi phương thức đăng ký
        $result = $dangKyUI->dangKy(
            $firstName,
            $lastName,
            $birthDate,
            $email,
            $password,
            $phone,
            $address
        );

        if ($result === true)
        {
            $_SESSION['notice'] = "Đăng ký tài khoản thành công.";

            header("Location: DangNhap.php");
            exit();
        }
        else
        {
            $error = $result;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký | TechQN</title>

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

        <!-- Banner giới thiệu bên trái -->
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

            <!-- Khối đồ họa quả cầu năng lượng neon -->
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

        <!-- Form đăng ký bên phải (2 cột gọn gàng) -->
        <section class="auth-form register-form">
            <h2>Đăng ký</h2>
            <p class="auth-subtitle" style="margin-bottom: 18px;">Chào mừng bạn đến với TechQN. Tạo tài khoản mới.</p>

            <!-- Hiển thị thông báo lỗi -->
            <?php if ($error != ""): ?>
                <p class="auth-error">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="DangKy.php">
                <div class="form-grid">
                    <div>
                        <label for="lastName">Họ</label>
                        <div class="input-group">
                            <i class="fa-regular fa-user input-icon"></i>
                            <input type="text"
                                   id="lastName"
                                   name="lastName"
                                   placeholder="Nhập họ"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label for="firstName">Tên</label>
                        <div class="input-group">
                            <i class="fa-regular fa-user input-icon"></i>
                            <input type="text"
                                   id="firstName"
                                   name="firstName"
                                   placeholder="Nhập tên"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label for="birthDate">Ngày sinh</label>
                        <div class="input-group">
                            <i class="fa-regular fa-calendar input-icon"></i>
                            <input type="date"
                                   id="birthDate"
                                   name="birthDate"
                                   max="<?php echo date('Y-m-d'); ?>"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label for="phone">Số điện thoại</label>
                        <div class="input-group">
                            <i class="fa-solid fa-phone input-icon"></i>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   pattern="[0-9]{9,11}"
                                   minlength="9"
                                   maxlength="11"
                                   placeholder="Nhập số điện thoại"
                                   required>
                        </div>
                    </div>

                    <div class="field-full">
                        <label for="email">Email</label>
                        <div class="input-group">
                            <i class="fa-regular fa-envelope input-icon"></i>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   placeholder="Nhập email"
                                   required>
                        </div>
                    </div>

                    <div class="field-full">
                        <label for="address">Địa chỉ</label>
                        <div class="input-group">
                            <i class="fa-solid fa-location-dot input-icon"></i>
                            <input type="text"
                                   id="address"
                                   name="address"
                                   placeholder="Nhập địa chỉ"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label for="password">Mật khẩu</label>
                        <div class="input-group">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Nhập mật khẩu"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label for="confirm">Xác nhận mật khẩu</label>
                        <div class="input-group">
                            <i class="fa-solid fa-shield-halved input-icon"></i>
                            <input type="password"
                                   id="confirm"
                                   name="confirm"
                                   placeholder="Nhập lại mật khẩu"
                                   required>
                        </div>
                    </div>
                </div>

                <button type="submit">
                    Đăng ký <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <!-- Chuyển sang trang đăng nhập -->
            <p class="auth-switch">
                Đã có tài khoản?
                <a href="DangNhap.php">Đăng nhập</a>
            </p>
        </section>

    </main>

</body>

</html>