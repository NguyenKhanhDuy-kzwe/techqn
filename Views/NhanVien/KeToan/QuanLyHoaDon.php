<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Kế toán');
require_once __DIR__ . '/../../../Boundary/QuanLyHoaDonUI.php';
$ui = new QuanLyHoaDonUI();
$search = qInput($_GET, 'orderId');
$id = (int)qInput($_GET, 'id', '0');
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id = (int)qInput($_POST, 'orderId', '0');
    $ok = $ui->selectCapNhatThanhToan($id) && $ui->xacNhanCapNhat(qInput($_POST, 'paymentStatus'));
    qRedirect('QuanLyHoaDon.php?id=' . $id, $ok ? 'Đã cập nhật thông tin thanh toán.' : 'Không thể cập nhật. Đơn COD phải đã giao và chưa hủy.', $ok);
}
$rows = $ui->selectTraCuuDonHang();
if ($search != '')
{
    $order = $ui->traCuuDonHang($search);
    $rows = $order ? [$order] : [];
}
$detail = $id > 0 ? $ui->selectHoaDon($id) : null;

$pageTitle = 'Quản lý hóa đơn';
require __DIR__ . '/../../QuanTri/Layout.php';
?>

<?php if ($detail): ?>
<?php $order = $detail['order']; $items = $detail['items']; $payment = $detail['payment'] ?: ['paymentMethod'=>'COD', 'paidAmount'=>0, 'paymentStatus'=>'Chưa thanh toán']; $customer = $detail['customer'] ?? []; ?>
<section class="qt-card">
    <h2>Hóa đơn #<?= (int)$id ?></h2>
    <p>Khách hàng: <?= qEscape(($customer['lastName'] ?? '') . ' ' . ($customer['firstName'] ?? '')) ?> · <?= qEscape($customer['email'] ?? '') ?></p>
    <div class="qt-detail">
<div><small>Ngày đặt</small><strong><?= qEscape($order['createdAt'] ?? '') ?></strong>
    </div>
<div><small>Trạng thái đơn</small><strong><?= qEscape($order['order_status'] ?? '') ?></strong>
    </div>
<div><small>Tổng cần trả</small><strong><?= qMoney($order['totalPayment'] ?? '') ?></strong>
    </div>
</div>
    <div class="qt-detail">
<div><small>Phương thức</small><strong><?= qEscape($payment['paymentMethod'] ?? '') ?></strong>
    </div>
<div><small>Đã trả</small><strong><?= qMoney($payment['paidAmount'] ?? '') ?></strong>
    </div>
<div><small>Trạng thái thanh toán</small><strong><?= qEscape($payment['paymentStatus'] ?? '') ?></strong>
    </div>
<div><small>Ngày thanh toán</small><strong><?= qEscape($payment['paymentDate'] ?? '') ?></strong>
    </div>
</div>
    <div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã sản phẩm</th>
    <th>Tên sản phẩm</th>
    <th>Số lượng</th>
    <th>Đơn giá</th>
    <th>Thành tiền</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($items as $item): ?>
<tr>
    <td><?= qEscape($item['productId']) ?></td>
    <td><?= qEscape($item['productName']) ?></td>
    <td><?= (int)$item['quantity'] ?></td>
    <td><?= qMoney($item['unitPrice']) ?></td>
    <td><?= qMoney($item['quantity'] * $item['unitPrice']) ?></td>
    </tr>
<?php endforeach; ?>

        </tbody>
    </table>
</div>
    <p><strong>Phí giao hàng: <?= qMoney($order['shippingFee']) ?></strong>
    </p>
    <div class="qt-actions">
        <?php if (($payment['paymentStatus'] ?? '') != 'Đã thanh toán' && $order['order_status'] != 'Đã hủy'): ?>
            <form method="POST" class="qt-toolbar" data-confirm="Bạn đã xác minh giao dịch COD?">
                
                <input type="hidden" name="orderId" value="<?= (int)$id ?>">
                <label>Trạng thái thanh toán<select name="paymentStatus"><option>Chưa thanh toán</option><option>Đã thanh toán</option></select>
    </label>
                <button class="qt-btn">Cập nhật thanh toán</button>
            </form>
        <?php endif; ?>
        <button class="qt-btn secondary" type="button" onclick="window.print()">In hóa đơn</button>
    </div>
</section>
<?php elseif ($id): ?><p class="qt-notice error">Không tìm thấy đơn hàng.</p><?php endif; ?>
<section class="qt-card">
    <form method="GET" class="qt-toolbar">
        <label>Mã đơn hàng<input name="orderId" type="number" min="1" value="<?= qEscape($search) ?>">
    </label>
        <button class="qt-btn">Tra cứu</button><a class="qt-btn secondary" href="QuanLyHoaDon.php">Tất cả</a>
    </form>
    <div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã đơn</th>
    <th>Ngày đặt</th>
    <th>Tổng cần trả</th>
    <th>Trạng thái đơn</th>
    <th>Thanh toán</th>
    <th>Thao tác</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $order): ?>
<tr>
    <td>#<?= (int)$order['orderId'] ?></td>
    <td><?= qEscape($order['createdAt']) ?></td>
    <td><?= qMoney($order['totalPayment']) ?></td>
    <td><span class="qt-status"><?= qEscape($order['order_status']) ?></span>
    </td>
    <td><?= qEscape($order['payment']['paymentStatus'] ?? 'Chưa thanh toán') ?></td>
    <td><a class="qt-btn secondary small" href="?id=<?= (int)$order['orderId'] ?>">Xem hóa đơn / thanh toán</a>
    </td>
    </tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr>
    <td colspan="6" class="qt-empty">Không có dữ liệu phù hợp.</td>
    </tr><?php endif; ?>
        </tbody>
    </table>
</div>
</section>

<?php require __DIR__ . '/../../QuanTri/Footer.php'; ?>
