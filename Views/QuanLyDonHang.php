<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Bán hàng');
require_once __DIR__ . '/../../../Boundary/QuanLyDonHangUI.php';
$ui = new QuanLyDonHangUI();
$id = (int)qInput($_GET, 'id', '0');
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id = (int)qInput($_POST, 'orderId', '0');
    $action = qInput($_POST, 'action');
    $ok = false;
    if ($ui->selectOrder($id))
    {
        if ($action == 'confirm' && $ui->selectXacNhanDonHang())
        {
            $ok = $ui->acceptConfirm();
        }
        elseif ($action == 'change' && $ui->selectStatus(qInput($_POST, 'newStatus')))
        {
            $ok = $ui->confirmChange();
        }
    }
    qRedirect('QuanLyDonHang.php?id=' . $id, $ok ? 'Đã cập nhật đơn hàng.' : 'Không thể cập nhật trạng thái này.', $ok);
}
$rows = $ui->selectDanhSachDonHang();
$status = qInput($_GET, 'status');
if ($status != '')
{
    $rows = array_filter($rows, function ($order) use ($status) { return $order['order_status'] == $status; });
}
$detail = $id > 0 ? $ui->selectOrder($id) : null;
$next = [
    'Chờ xác nhận' => ['Đã hủy'],
    'Đang xử lý' => ['Đang giao hàng', 'Đã hủy'],
    'Đang giao hàng' => ['Đã giao', 'Đã hủy']
];

$pageTitle = 'Quản lý đơn hàng';
require __DIR__ . '/../../QuanTri/Layout.php';
?>

<?php if ($detail): ?>
    <?php $order = $detail['order']; $items = $detail['items']; ?>
    <section class="qt-card">
        <h2>Chi tiết đơn hàng #<?= (int)$order['orderId'] ?></h2>
        <div class="qt-detail">
<div><small>Trạng thái</small><strong><?= qEscape($order['order_status'] ?? '') ?></strong>
    </div>
<div><small>Người nhận</small><strong><?= qEscape($order['receiverName'] ?? '') ?></strong>
    </div>
<div><small>Số điện thoại</small><strong><?= qEscape($order['receiverPhone'] ?? '') ?></strong>
    </div>
<div><small>Email</small><strong><?= qEscape($order['receiverEmail'] ?? '') ?></strong>
    </div>
<div><small>Địa chỉ</small><strong><?= qEscape($order['houseNumber'] ?? '') ?></strong>
    </div>
<div><small>Phường/Xã</small><strong><?= qEscape($order['ward'] ?? '') ?></strong>
    </div>
<div><small>Quận/Huyện</small><strong><?= qEscape($order['city'] ?? '') ?></strong>
    </div>
<div><small>Tỉnh/Thành phố</small><strong><?= qEscape($order['province'] ?? '') ?></strong>
    </div>
<div><small>Ghi chú</small><strong><?= qEscape($order['note'] ?? '') ?></strong>
    </div>
<div><small>Tổng thanh toán</small><strong><?= qMoney($order['totalPayment'] ?? '') ?></strong>
    </div>
</div>
        <p>Khách hàng: <?= qEscape(($order['customer']['lastName'] ?? '') . ' ' . ($order['customer']['firstName'] ?? '')) ?></p>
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
        <div class="qt-toolbar" style="margin-top:18px">
            <?php if ($order['order_status'] == 'Chờ xác nhận'): ?>
            <form method="POST" data-confirm="Xác nhận đơn hàng này?">
                
                <input type="hidden" name="orderId" value="<?= (int)$id ?>">
                <button class="qt-btn" name="action" value="confirm">Xác nhận đơn hàng</button>
            </form>
            <?php endif; ?>
            <?php if (!empty($next[$order['order_status']])): ?>
            <form method="POST" class="qt-toolbar" data-confirm="Đổi trạng thái đơn hàng?">
                
                <input type="hidden" name="orderId" value="<?= (int)$id ?>">
                <label>Trạng thái mới<select name="newStatus"><?php foreach ($next[$order['order_status']] as $value): ?><option><?= qEscape($value) ?></option><?php endforeach; ?></select>
    </label>
                <button class="qt-btn" name="action" value="change">Cập nhật trạng thái</button>
            </form>
            <?php endif; ?>
        </div>
    </section>
<?php elseif ($id): ?>
    <p class="qt-notice error">Không tìm thấy đơn hàng.</p>
<?php endif; ?>
<section class="qt-card">
    <h2>Danh sách đơn hàng</h2>
    <form method="GET" class="qt-toolbar">
        <label>Trạng thái<select name="status">
            <option value="">Tất cả</option>
            <?php foreach (['Chờ xác nhận','Đang xử lý','Đang giao hàng','Đã giao','Hoàn thành','Đã hủy'] as $value): ?>
                <option <?= $status == $value ? 'selected' : '' ?>><?= qEscape($value) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
        <button class="qt-btn">Lọc</button>
        <a class="qt-btn secondary" href="TraCuuLichSuDonHang.php">Tra cứu lịch sử</a>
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
    <td><a class="qt-btn secondary small" href="QuanLyDonHang.php?id=<?= (int)$order['orderId'] ?>">Xem chi tiết</a>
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

<section class="qt-card">
    <button type="button" class="qt-btn" onclick="var p=document.getElementById('lookupPanel'); p.hidden=!p.hidden;">Tra cứu đơn hàng</button>
    <div id="lookupPanel" hidden>
        <iframe title="Tra cứu đơn hàng" src="TraCuuLichSuDonHang.php?embedded=1" style="width:100%;height:650px;border:0"></iframe>
    </div>
</section>
<?php require __DIR__ . '/../../QuanTri/Footer.php'; ?>
