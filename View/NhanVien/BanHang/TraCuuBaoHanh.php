<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Bán hàng');
require_once __DIR__ . '/../../../Boundary/TraCuuBaoHanhUI.php';
$ui = new TraCuuBaoHanhUI();
$orderId = qInput($_GET, 'orderId');
$productId = qInput($_GET, 'productId');
$result = null;
if (ctype_digit($orderId) && $productId != '')
{
    $result = $ui->traCuuBaoHanh($productId, (int)$orderId);
}

$pageTitle = 'Tra cứu bảo hành';
require __DIR__ . '/../../QuanTri/Layout.php';
?>

<section class="qt-card">
    <form method="GET" class="qt-toolbar">
        <label>Mã đơn hàng<input type="number" min="1" name="orderId" value="<?= qEscape($orderId) ?>" required>
    </label>
        <label>Mã sản phẩm<input name="productId" maxlength="10" value="<?= qEscape($productId) ?>" required>
    </label>
        <button class="qt-btn">Tra cứu</button>
    </form>
</section>
<?php if ($result): ?>
<section class="qt-card">
    <h2>Thông tin bảo hành</h2>
    <div class="qt-detail">
<div><small>Mã bảo hành</small><strong><?= qEscape($result['warrantyId'] ?? '') ?></strong>
    </div>
<div><small>Sản phẩm</small><strong><?= qEscape($result['productName'] ?? '') ?></strong>
    </div>
<div><small>Mã đơn hàng</small><strong><?= qEscape($result['orderId'] ?? '') ?></strong>
    </div>
<div><small>Ngày bắt đầu</small><strong><?= qEscape($result['startDate'] ?? '') ?></strong>
    </div>
<div><small>Ngày kết thúc</small><strong><?= qEscape($result['endDate'] ?? '') ?></strong>
    </div>
</div>
    <p><span class="qt-status"><?= $result['endDate'] >= date('Y-m-d') ? 'Còn bảo hành' : 'Hết bảo hành' ?></span>
    </p>
    <p>Chính sách: <a href="<?= qEscape($base) ?>View/ChinhSachBaoHanhUI.php">Xem chính sách bảo hành</a>
    </p>
</section>
<?php elseif ($orderId != '' || $productId != ''): ?>
    <p class="qt-notice error">Không tìm thấy thông tin bảo hành.</p>
<?php endif; ?>

<?php require __DIR__ . '/../../QuanTri/Footer.php'; ?>
