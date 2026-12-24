<?php
require_once __DIR__ . "/../Config/AssetPath.php";

session_start();
if (isset($_SESSION['accountId']) && ($_SESSION['role'] ?? '') != 'KHACHHANG')
{
    http_response_code(403);
    exit("Chức năng giỏ hàng dành cho khách hàng. Bạn vẫn đang đăng nhập.");
}

require_once __DIR__ . '/../Boundary/GioHangUI.php';

// Khởi tạo lớp giao diện giỏ hàng
$ui = new GioHangUI();

$items = [];
$total = 0;
$error = "";

// Xử lý tăng hoặc giảm số lượng
if (isset($_POST['change'], $_POST['productId']))
{
    $productId = $_POST['productId'];
    $change = (int)$_POST['change'];

    $result = $ui->selectUpdateCart($productId, $change);

    if ($result !== true)
    {
        $_SESSION['cartError'] = $result;
    }

    header("Location: GioHang.php");
    exit();
}

// Lấy thông báo lỗi nếu có
$message = $_SESSION['cartError'] ?? "";
unset($_SESSION['cartError']);
$notice = $_SESSION['cartSuccess'] ?? '';
unset($_SESSION['cartSuccess']);

// Lấy thông tin giỏ hàng
$data = $ui->selectGioHang();

// Kiểm tra kết quả trả về
if ($data === false)
{
    $error = "Không thể tải thông tin giỏ hàng.";
}
else
{
    $items = $data['items'];
    $total = $data['total'];
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TechQN | Giỏ hàng</title>

    <link rel="stylesheet" href="../Public/CSS/Header.css">
    <link rel="stylesheet" href="../Public/CSS/Bottom.css">
    <link rel="stylesheet" href="../Public/CSS/GioHang.css?v=20261216">
</head>

<body>

    <!-- Header -->
    <?php require_once __DIR__ . '/Header.php'; ?>

    <main class="cart-page">

        <!-- Điều hướng -->
        <nav class="cart-breadcrumb">
            <a href="../Index.php">Trang chủ</a>
            <span>/</span>
            <span>Giỏ hàng</span>
        </nav>

        <!-- Tiêu đề -->
        <div class="cart-heading">

            <div>
                <h1>
                    Giỏ hàng
                    <span><?= count($items) ?></span>
                </h1>

                <p class="cart-subtitle">
                    Kiểm tra sản phẩm trước khi tiến hành đặt hàng.
                </p>
            </div>

        </div>

        <?php if ($notice !== ''): ?><p class="cart-success"><?= htmlspecialchars($notice) ?></p><?php endif; ?>
        <?php if ($message !== ''): ?><p class="cart-error"><?= htmlspecialchars($message) ?></p><?php endif; ?>
        <!-- Thông báo lỗi -->
        <?php if ($error != ""): ?>

            <p class="cart-error">
                <?= htmlspecialchars($error) ?>
            </p>

        <!-- Giỏ hàng trống -->
        <?php elseif (empty($items)): ?>

            <section class="cart-empty-card">

                <div class="cart-empty-icon">
                    🛒
                </div>

                <h2>Giỏ hàng đang trống</h2>

                <p>Bạn chưa thêm sản phẩm nào vào giỏ hàng.</p>

                <a class="cart-primary-button" href="../Index.php">
                    Tiếp tục mua sắm
                </a>

            </section>

        <?php else: ?>

            <div class="cart-layout">

                <!-- Danh sách sản phẩm -->
                <section class="cart-list-card">

                    <div class="cart-list-heading">

                        <h2>Sản phẩm trong giỏ hàng</h2>

                        <span><?= count($items) ?> mặt hàng</span>

                    </div>

                    <?php foreach ($items as $item): ?>

                        <?php $product = $item['product']; ?>

                        <article class="cart-item">

                            <!-- Hình ảnh sản phẩm -->
                            <div class="cart-product-image">

                                <?php if (!empty($product['imagePath'])): ?>

                                    <img
                                        src="../<?= htmlspecialchars(techqnImage($product['imagePath'])) ?>"
                                        alt="<?= htmlspecialchars($product['productName']) ?>"
                                    >

                                <?php else: ?>

                                    <span>Chưa có ảnh</span>

                                <?php endif; ?>

                            </div>

                            <!-- Thông tin sản phẩm -->
                            <div class="cart-product-info">

                                <p class="cart-product-brand">
                                    <?= htmlspecialchars($product['brand']) ?>
                                </p>

                                <h3>
                                    <?= htmlspecialchars($product['productName']) ?>
                                </h3>

                            </div>

                            <!-- Đơn giá và số lượng -->
                            <div class="cart-item-controls">

    <strong class="cart-unit-price">

        <?= number_format($product['price'], 0, ',', '.') ?> đ

    </strong>

    <form method="POST" class="cart-quantity-form">

        <input type="hidden"
               name="productId"
               value="<?= htmlspecialchars($product['productId']) ?>">

        <!-- Giảm số lượng -->
        <button type="submit"
                name="change"
                value="-1"
                class="quantity-button"
                <?= $item['quantity'] <= 1 ? 'disabled' : '' ?>>
            -
        </button>

        <!-- Số lượng hiện tại -->
        <span class="quantity-value">
            <?= (int)$item['quantity'] ?>
        </span>

        <!-- Tăng số lượng -->
        <button type="submit"
                name="change"
                value="1"
                class="quantity-button">
            +
        </button>

        <button type="submit" name="change" value="0" class="quantity-button" title="Xóa sản phẩm">×</button>
    </form>

</div>

                            <!-- Thành tiền -->
                            <div class="cart-line-total">

                                <span>Thành tiền</span>

                                <strong>

                                    <?= number_format($item['subtotal'], 0, ',', '.') ?> đ

                                </strong>

                            </div>

                        </article>

                    <?php endforeach; ?>

                    <a class="cart-continue" href="../Index.php">

                        ← Tiếp tục mua sắm

                    </a>

                </section>

                <!-- Tổng tiền giỏ hàng -->
                <aside class="cart-summary-card">

                    <h2>Tóm tắt đơn hàng</h2>

                    <div class="cart-summary-row">

                        <span>Số mặt hàng</span>

                        <strong><?= count($items) ?></strong>

                    </div>

                    <div class="cart-summary-row">

                        <span>Tạm tính</span>

                        <strong>

                            <?= number_format($total, 0, ',', '.') ?> đ

                        </strong>

                    </div>

                    <div class="cart-summary-row">

                        <span>Phí giao hàng</span>

                        <span class="cart-shipping-note">

                            Tính khi đặt hàng

                        </span>

                    </div>

                    <div class="cart-summary-total">

                        <span>Tổng tiền hàng</span>

                        <strong>

                            <?= number_format($total, 0, ',', '.') ?> đ

                        </strong>

                    </div>

                    <!-- Chuyển sang trang đặt hàng -->
                    <a class="cart-checkout-button" href="DatHang.php">

                        Tiến hành đặt hàng →

                    </a>

                </aside>

            </div>

        <?php endif; ?>

    </main>

    <!-- Footer -->
    <?php require_once __DIR__ . '/Bottom.php'; ?>

</body>

</html>