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
    http_response_code(403);
    exit('Chức năng này dành cho khách hàng. Bạn vẫn đang đăng nhập.');
}
require_once __DIR__ . '/../Boundary/LichSuDonHangUI.php';
$ui = new LichSuDonHangUI();
$orders = $ui->selectLichSuDonHang();
$id = (int)qInput($_GET, 'orderId', '0');
$detail = $id > 0 ? $ui->selectOrderStatus($id) : null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lịch sử đơn hàng | TechQN</title>
    <link rel="stylesheet" href="../Public/CSS/Header.css">
    <link rel="stylesheet" href="../Public/CSS/Bottom.css">
    <link rel="stylesheet" href="../Public/CSS/HoSo.css">
</head>
<body>
<?php require __DIR__ . '/Header.php'; ?>
<main class="profile-page order-history">
    <h1>Lịch sử đơn hàng</h1>
    <?php if ($detail): ?>
        <section class="profile-card">
            <h2>Đơn hàng #<?= $id ?></h2>
            <p>Trạng thái: <strong><?= qEscape($detail['order']['order_status']) ?></strong></p>
            <p>Người nhận: <?= qEscape($detail['order']['receiverName'] ?? '') ?></p>
            <div class="profile-table"><table><thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Đơn giá</th></tr></thead>
                <tbody><?php foreach ($detail['items'] as $item): ?><tr><td><a href="ChiTietSanPham.php?productId=<?= rawurlencode($item['productId']) ?>"><?= qEscape($item['productName']) ?></a></td><td><?= (int)$item['quantity'] ?></td><td><?= qMoney($item['unitPrice']) ?></td></tr><?php endforeach; ?></tbody>
            </table></div>
            <p><strong>Tổng tiền: <?= qMoney($detail['order']['totalPayment']) ?></strong></p>
        </section>
    <?php elseif ($id > 0): ?><p class="profile-error">Không tìm thấy đơn hàng của bạn.</p><?php endif; ?>
    <section class="profile-card">
        <div class="profile-table"><table>
            <thead><tr><th>Mã đơn hàng</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr><td>#<?= (int)$order['orderId'] ?></td><td><?= qEscape($order['createdAt']) ?></td><td><?= qMoney($order['totalPayment']) ?></td><td><?= qEscape($order['order_status']) ?></td><td><a href="?orderId=<?= (int)$order['orderId'] ?>">Xem chi tiết</a></td></tr>
            <?php endforeach; ?>
            <?php if (!$orders): ?><tr><td colspan="5">Bạn chưa có đơn hàng.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </section>
</main>
<?php require __DIR__ . '/Bottom.php'; ?>
</body>
</html>
