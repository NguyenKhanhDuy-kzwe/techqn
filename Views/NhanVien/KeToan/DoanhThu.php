<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Kế toán');
require_once __DIR__ . '/../../../Boundary/DoanhThuUI.php';
$ui = new DoanhThuUI();
$fromDate = qInput($_GET, 'fromDate', date('Y-m-01'));
$toDate = qInput($_GET, 'toDate', date('Y-m-d'));
$valid = $fromDate <= $toDate;
$type = qInput($_GET, 'type', 'day');
if (!in_array($type, ['day','month','year'], true)) $type = 'day';
$rows = $ui->selectBaoCaoDoanhThu();
if ($valid) $rows = $ui->xemBaoCao($fromDate, $toDate, $type);
$total = array_sum(array_column($rows, 'revenue'));
$count = array_sum(array_column($rows, 'totalOrders'));

$pageTitle = 'Báo cáo doanh thu';
require __DIR__ . '/../../QuanTri/Layout.php';
?>

<section class="qt-card">
    <form method="GET" class="qt-toolbar">
        <label>Từ ngày<input type="date" name="fromDate" required value="<?= qEscape($fromDate) ?>">
    </label>
<label>Đến ngày<input type="date" name="toDate" required value="<?= qEscape($toDate) ?>">
    </label>
        <label>Thống kê theo<select name="type"><?php foreach (['day'=>'Ngày','month'=>'Tháng','year'=>'Năm'] as $key=>$label): ?><option value="<?= $key ?>" <?= $type == $key ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select>
    </label>
        <button class="qt-btn">Xem báo cáo</button>
    </form>
    <?php if (!$valid): ?><p class="qt-notice error">Khoảng thời gian không hợp lệ.</p><?php endif; ?>
</section>
<div class="qt-grid">
    <div class="qt-tile">Tổng doanh thu<strong class="qt-metric"><?= qMoney($total) ?></strong>
    </div>
    <div class="qt-tile">Đơn đã thanh toán<strong class="qt-metric"><?= (int)$count ?></strong>
    </div>
    </div>
<section class="qt-card">
    <h2>Thống kê theo kỳ</h2>
    <div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Kỳ báo cáo</th>
    <th>Số đơn đã thanh toán</th>
    <th>Doanh thu</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $row): ?>
<tr>
    <td><?= qEscape($row['period']) ?></td>
    <td><?= (int)$row['totalOrders'] ?></td>
    <td><?= qMoney($row['revenue']) ?></td>
    </tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr>
    <td colspan="3" class="qt-empty">Không có dữ liệu phù hợp.</td>
    </tr><?php endif; ?>
        </tbody>
    </table>
</div>
</section>

<?php require __DIR__ . '/../../QuanTri/Footer.php'; ?>
