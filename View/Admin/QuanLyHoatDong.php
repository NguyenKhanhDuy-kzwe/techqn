<?php

require_once __DIR__ . '/../../Config/QuanTriAuth.php';
$staff = requireQuanTri('ADMIN', '');
require_once __DIR__ . '/../../Boundary/QuanLyHoatDongUI.php';
$ui = new QuanLyHoatDongUI();
$fromDate = qInput($_GET, 'fromDate', date('Y-m-01'));
$toDate = qInput($_GET, 'toDate', date('Y-m-d'));
$valid = $fromDate <= $toDate;
require_once __DIR__ . '/../../Controller/DanhMucController.php';
$danhMuc = new DanhMucController();
$categories = $danhMuc->getCategories();
$categoryId = qInput($_GET, 'categoryId');
$rows = $valid ? $ui->selectBaoCaoHoatDong($fromDate, $toDate) : [];
if ($categoryId != '')
{
    $rows = array_filter($rows, function ($row) use ($categoryId) { return $row['categoryId'] == $categoryId; });
}
$orders = array_unique(array_column($rows,'orderId'));
$quantity = 0;
$amount = 0;
foreach ($rows as $row)
{
    if ($row['status'] == 'Hoàn thành')
    {
        $quantity += $row['quantity'];
        $amount += $row['amount'];
    }
}

$pageTitle = 'Báo cáo hoạt động';
require __DIR__ . '/../QuanTri/Layout.php';
?>

<section class="qt-card">
<form method="GET" class="qt-toolbar">
    <label>Từ ngày<input type="date" name="fromDate" required value="<?= qEscape($fromDate) ?>">
    </label>
<label>Đến ngày<input type="date" name="toDate" required value="<?= qEscape($toDate) ?>">
    </label>
    <label>Loại sản phẩm<select name="categoryId">
        <option value="">Tất cả</option>
        <?php foreach ($categories as $category): ?><option value="<?= (int)$category['categoryId'] ?>" <?= $categoryId == $category['categoryId'] ? 'selected' : '' ?>><?= qEscape($category['categoryName']) ?></option><?php endforeach; ?>
    </select>
    </label>
    <button class="qt-btn">Xem báo cáo</button>
</form>
<?php if (!$valid): ?><p class="qt-notice error">Khoảng thời gian không hợp lệ.</p><?php endif; ?>
</section>
<div class="qt-grid">
    <div class="qt-tile">Số đơn hàng<strong class="qt-metric"><?= count($orders) ?></strong>
    </div>
    <div class="qt-tile">Sản phẩm đã bán (hoàn thành)<strong class="qt-metric"><?= (int)$quantity ?></strong>
    </div>
    <div class="qt-tile">Giá trị sản phẩm đã bán<strong class="qt-metric"><?= qMoney($amount) ?></strong>
    </div>
</div>
<section class="qt-card">
    <h2>Chi tiết hoạt động</h2>
<div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã đơn</th>
    <th>Ngày đặt</th>
    <th>Sản phẩm</th>
    <th>Số lượng</th>
    <th>Giá trị</th>
    <th>Trạng thái</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $row): ?>
<tr>
    <td>#<?= (int)$row['orderId'] ?></td>
    <td><?= qEscape($row['createdAt']) ?></td>
    <td><?= qEscape($row['productName']) ?></td>
    <td><?= (int)$row['quantity'] ?></td>
    <td><?= qMoney($row['amount']) ?></td>
    <td><span class="qt-status"><?= qEscape($row['status']) ?></span>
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

<?php require __DIR__ . '/../QuanTri/Footer.php'; ?>
