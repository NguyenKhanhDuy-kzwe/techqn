<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Bán hàng');
require_once __DIR__ . '/../../../Boundary/QuanLyDonHangUI.php';
$ui = new QuanLyDonHangUI();
$rows = $ui->selectTraCuuLichSuDonHang();
$orderId = qInput($_GET, 'orderId');
if ($orderId != '' && ctype_digit($orderId))
{
    $order = $ui->traCuuDonHang((int)$orderId);
    if ($order) $rows[] = $order;
}

$embeddedSearch = qInput($_GET, 'embedded') === '1';
$base = techqnBase();
$pageTitle = 'Tra cứu lịch sử đơn hàng';
if (empty($embeddedSearch)) require __DIR__ . '/../../QuanTri/Layout.php';
else echo '<link rel="stylesheet" href="' . qEscape($base . 'Public/CSS/QuanTri/QuanTri.css') . '">';
?>

<section class="qt-card">
    <form method="GET" class="qt-toolbar">
        <?php if ($embeddedSearch): ?><input type="hidden" name="embedded" value="1"><?php endif; ?>
        <label>Mã đơn hàng<input name="orderId" type="number" min="1" value="<?= qEscape($orderId) ?>" required>
    </label>
        <button class="qt-btn">Tra cứu</button>
    </form>
    <div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã đơn</th>
    <th>Mã khách hàng</th>
    <th>Ngày đặt</th>
    <th>Tổng thanh toán</th>
    <th>Trạng thái</th>
    <th>Chi tiết</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $order): ?>
<tr>
    <td>#<?= (int)$order['orderId'] ?></td>
    <td><?= (int)$order['customerId'] ?></td>
    <td><?= qEscape($order['createdAt']) ?></td>
    <td><?= qMoney($order['totalPayment']) ?></td>
    <td><span class="qt-status"><?= qEscape($order['order_status']) ?></span>
    </td>
    <td><a class="qt-btn secondary small" target="_parent" href="QuanLyDonHang.php?id=<?= (int)$order['orderId'] ?>">Xem chi tiết</a>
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

<?php if (empty($embeddedSearch)) require __DIR__ . '/../../QuanTri/Footer.php'; ?>
