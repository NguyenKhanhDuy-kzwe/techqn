<?php
session_start();
require_once __DIR__ . "/../Config/AssetPath.php";

require_once __DIR__ . '/../Boundary/DatHangUI.php';

// Có mã sản phẩm thì mua riêng. URL trống dùng giỏ hàng như cũ.
$productId = $_GET['productId'] ?? null;
$quantity = filter_var($_GET['quantity'] ?? 1, FILTER_VALIDATE_INT);
$checkoutUrl = 'DatHang.php';
if ($productId !== null)
{
    if (!is_string($productId) || trim($productId) === '' || $quantity < 1)
    {
        http_response_code(400);
        exit('Mã sản phẩm hoặc số lượng không hợp lệ.');
    }
    $checkoutUrl .= '?productId=' . rawurlencode($productId) . '&quantity=' . $quantity;
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['accountId']))
{
    $_SESSION['checkoutReturn'] = $checkoutUrl;
    header("Location: DangNhap.php");
    exit();
}

if (($_SESSION['role'] ?? '') !== 'KHACHHANG') { http_response_code(403); exit('Chỉ khách hàng được đặt hàng. Bạn vẫn đang đăng nhập.'); }
$defaults = ['receiverName'=>$_SESSION['name'] ?? '', 'receiverPhone'=>$_SESSION['phone'] ?? '', 'receiverEmail'=>$_SESSION['email'] ?? '', 'houseNumber'=>$_SESSION['address'] ?? ''];
$ui = new DatHangUI();

$data = $ui->selectDatHang($productId, $quantity);
if (empty($_SESSION['orderToken']))
{
    $_SESSION['orderToken'] = bin2hex(random_bytes(32));
}
$formToken = hash_hmac('sha256', $checkoutUrl, $_SESSION['orderToken']);

$items = $data['items'] ?? [];
$total = $data['total'] ?? 0;

$shippingFee = 0;
$totalPayment = $total + $shippingFee;

$message = "";
$success = false;
$orderId = null;

// Xử lý khi khách hàng nhấn đặt hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $token = $_POST['orderToken'] ?? '';
    if (!is_string($token) || !hash_equals($formToken, $token) || empty($items))
    {
        http_response_code(400);
        exit('Đơn hàng không hợp lệ hoặc đã được gửi. Vui lòng tải lại trang.');
    }

    $shippingData = [
        'receiverName' => trim($_POST['receiverName'] ?? ''),
        'receiverPhone' => trim($_POST['receiverPhone'] ?? ''),
        'receiverEmail' => trim($_POST['receiverEmail'] ?? ''),
        'province' => trim($_POST['province'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'ward' => trim($_POST['ward'] ?? ''),
        'houseNumber' => trim($_POST['houseNumber'] ?? ''),
        'note' => trim($_POST['note'] ?? '')
    ];

    $result = $ui->datHang($shippingData, $items, $productId !== null);

    $message = $result['message'];
    $success = $result['success'];

    if ($success)
    {
        unset($_SESSION['orderToken']);
        $_SESSION['orderSuccess'] = $message;
        $_SESSION['newOrderId'] = $result['orderId'];

        header("Location: DatHang.php");
        exit();
    }
}

// Hiển thị thông báo sau khi đặt hàng thành công
if (isset($_SESSION['orderSuccess']))
{
    $success = true;
    $message = $_SESSION['orderSuccess'];
    $orderId = $_SESSION['newOrderId'];

    unset($_SESSION['orderSuccess']);
    unset($_SESSION['newOrderId']);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechQN | Đặt hàng</title>
    <link rel="stylesheet" href="../Public/CSS/Header.css">
    <link rel="stylesheet" href="../Public/CSS/DatHang.css?v=2">
    <link rel="stylesheet" href="../Public/CSS/Bottom.css">
</head>
<body>
<?php include __DIR__ . '/Header.php'; ?>
<main class="checkout-page">
    <nav class="checkout-breadcrumb">
        <a href="../Index.php">Trang chủ</a><span>/</span>
        <a href="GioHang.php">Giỏ hàng</a><span>/</span><span>Đặt hàng</span>
    </nav>
    <?php if ($success): ?>
        <section class="checkout-success-card" role="status">
            <div class="checkout-success-icon">✓</div>
            <p class="checkout-eyebrow">ĐẶT HÀNG THÀNH CÔNG</p>
            <h1>Cảm ơn bạn đã đặt hàng</h1>
            <p>Mã đơn hàng: <strong>#<?= htmlspecialchars((string)$orderId) ?></strong></p>
            <p>Đơn hàng đang chờ nhân viên xác nhận.</p>
            <a class="checkout-button" href="../Index.php">Tiếp tục mua sắm</a>
        </section>
    <?php elseif ($productId !== null && empty($items)): ?>
        <section class="checkout-login-card">
            <h1>Sản phẩm không còn tồn tại</h1>
            <a class="checkout-button" href="SanPham.php">Chọn sản phẩm khác</a>
        </section>
    <?php elseif (empty($items)): ?>
        <section class="checkout-login-card">
            <h1>Giỏ hàng của bạn đang trống</h1>
            <p>Vui lòng thêm sản phẩm trước khi đặt hàng.</p>
            <a class="checkout-button" href="SanPham.php">Mua sắm ngay</a>
        </section>
    <?php else: ?>
        <header class="checkout-heading">
            <p class="checkout-eyebrow">HOÀN TẤT ĐƠN HÀNG</p>
            <h1>Đặt hàng</h1>
            <p>Kiểm tra thông tin nhận hàng và xác nhận đơn hàng của bạn.</p>
        </header>
        <?php if ($message != ''): ?>
            <p class="checkout-error" role="alert"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form method="POST" action="<?= htmlspecialchars($checkoutUrl, ENT_QUOTES, 'UTF-8') ?>" class="checkout-layout">
            <input type="hidden" name="orderToken" value="<?= $formToken ?>">
            <section class="checkout-form-card">
                <div class="checkout-section-heading"><span>01</span><div><h2>Thông tin người nhận</h2><p>Đơn hàng sẽ được giao theo thông tin bên dưới.</p></div></div>
                <div class="checkout-fields">
                    <label class="checkout-field checkout-field-wide">Họ và tên *
                        <input name="receiverName" type="text" maxlength="100" required value="<?= htmlspecialchars($_POST['receiverName'] ?? $defaults['receiverName']) ?>">
                    </label>
                    <label class="checkout-field">Số điện thoại *
                        <input name="receiverPhone" type="tel" maxlength="20" required value="<?= htmlspecialchars($_POST['receiverPhone'] ?? $defaults['receiverPhone']) ?>">
                    </label>
                    <label class="checkout-field">Email *
                        <input name="receiverEmail" type="email" maxlength="100" required value="<?= htmlspecialchars($_POST['receiverEmail'] ?? $defaults['receiverEmail']) ?>">
                    </label>
                    <label class="checkout-field">Tỉnh/Thành phố *
                        <input name="province" type="text" maxlength="100" required value="<?= htmlspecialchars($_POST['province'] ?? '') ?>">
                    </label>
                    <label class="checkout-field">Quận/Huyện *
                        <input name="city" type="text" maxlength="100" required value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                    </label>
                    <label class="checkout-field">Phường/Xã *
                        <input name="ward" type="text" maxlength="100" required value="<?= htmlspecialchars($_POST['ward'] ?? '') ?>">
                    </label>
                    <label class="checkout-field checkout-field-wide">Địa chỉ cụ thể *
                        <input name="houseNumber" type="text" maxlength="400" required value="<?= htmlspecialchars($_POST['houseNumber'] ?? $defaults['houseNumber']) ?>">
                    </label>
                    <label class="checkout-field checkout-field-wide">Ghi chú đơn hàng
                        <textarea name="note" rows="3"><?= htmlspecialchars($_POST['note'] ?? '') ?></textarea>
                    </label>
                </div>
            </section>
            <aside class="checkout-summary-card">
                <div class="checkout-summary-title"><h2>Đơn hàng của bạn</h2><span><?= count($items) ?> sản phẩm</span></div>
                <div class="checkout-summary-items">
                    <?php foreach ($items as $item): ?>
                        <?php $product = $item['product']; $quantity = (int)$item['quantity']; $subtotal = $product['price'] * $quantity; ?>
                        <article class="checkout-product">
                            <div class="checkout-product-image">
                                <img src="../<?= htmlspecialchars(techqnImage($product['imagePath'] ?? '')) ?>" alt="<?= htmlspecialchars($product['productName']) ?>">
                                <b><?= $quantity ?></b>
                            </div>
                            <div class="checkout-product-copy">
                                <strong><?= htmlspecialchars($product['productName']) ?></strong>
                                <small><?= number_format($product['price'], 0, ',', '.') ?> đ / sản phẩm</small>
                            </div>
                            <strong class="checkout-product-total"><?= number_format($subtotal, 0, ',', '.') ?> đ</strong>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="checkout-total-row"><span>Tạm tính</span><strong><?= number_format($total, 0, ',', '.') ?> đ</strong></div>
                <div class="checkout-total-row"><span>Phí giao hàng</span><strong><?= number_format($shippingFee, 0, ',', '.') ?> đ</strong></div>
                <div class="checkout-grand-total"><span>Tổng cần thanh toán</span><strong><?= number_format($totalPayment, 0, ',', '.') ?> <small>đ</small></strong></div>
                <button class="checkout-button checkout-submit" type="submit">Đặt hàng <span aria-hidden="true">→</span></button>
                <a class="checkout-back-link" href="GioHang.php">← Quay lại giỏ hàng</a>
                <p class="checkout-terms">Bằng việc đặt hàng, bạn xác nhận thông tin nhận hàng là chính xác.</p>
            </aside>
        </form>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/Bottom.php'; ?>
</body>
</html>
