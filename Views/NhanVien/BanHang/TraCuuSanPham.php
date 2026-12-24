<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Bán hàng');
require_once __DIR__ . '/../../../Boundary/NhanVienBanHangUI.php';
$ui = new NhanVienBanHangUI();
$keyword = qInput($_GET, 'keyword');
$rows = $keyword == '' ? $ui->selectTraCuuSanPham() : $ui->traCuuSanPham($keyword);
$rows = $rows ?: [];
$productId = qInput($_GET, 'productId');
$detail = $productId != '' ? $ui->selectProductDetail($productId) : null;

$embeddedSearch = qInput($_GET, 'embedded') === '1';
$base = techqnBase();
$pageTitle = 'Tra cứu sản phẩm';
if (empty($embeddedSearch)) require __DIR__ . '/../../QuanTri/Layout.php';
else echo '<link rel="stylesheet" href="' . qEscape($base . 'Public/CSS/QuanTri/QuanTri.css') . '">';
?>

<?php if ($detail): ?>
<section class="qt-card">
    <?php $product = $detail['product']; ?>
    <h2><?= qEscape($product['productName']) ?></h2>
    <div class="qt-product"><img src="<?= qEscape($base . techqnImage($product['imagePath'])) ?>" alt="">
    </div>
    <div class="qt-detail">
        <div><small>Mã sản phẩm</small><?= qEscape($product['productId']) ?></div>
        <div><small>Giá bán</small><?= qMoney($product['price']) ?></div>
        <div><small>Tồn kho</small><?= (int)$product['stockQuantity'] ?></div>
        <div><small>Trạng thái</small><?= qEscape($product['status']) ?></div>
    </div>
    <p><?= qEscape($product['description']) ?></p>
    <h3>Thông số kỹ thuật</h3>
    <table>
        <?php foreach ($detail['specification'] as $spec): ?>
        <tr>
    <th><?= qEscape($spec['specificationName']) ?></th>
    <td><?= qEscape($spec['specificationValue']) ?></td>
    </tr>
        <?php endforeach; ?>
    </table>
    <?php if (!$detail['specification']): ?><p>Chưa có thông số kỹ thuật.</p><?php endif; ?>
</section>
<?php elseif ($productId != ''): ?><p class="qt-notice error">Không tìm thấy sản phẩm.</p><?php endif; ?>
<section class="qt-card">
    <form method="GET" class="qt-toolbar">
        <?php if ($embeddedSearch): ?><input type="hidden" name="embedded" value="1"><?php endif; ?>
        <label>Tên hoặc mã sản phẩm<input name="keyword" value="<?= qEscape($keyword) ?>" placeholder="Nhập tên hoặc mã">
    </label>
        <button class="qt-btn">Tra cứu</button>
        <a class="qt-btn secondary" href="TraCuuSanPham.php<?= $embeddedSearch ? '?embedded=1' : '' ?>">Tất cả</a>
    </form>
<div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã sản phẩm</th>
    <th>Sản phẩm</th>
    <th>Giá</th>
    <th>Chi tiết</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $product): ?>
<tr>
    <td><?= qEscape($product['productId']) ?></td>
    <td>
    <div class="qt-product"><img src="<?= qEscape($base . techqnImage($product['imagePath'])) ?>" alt=""><?= qEscape($product['productName']) ?></div>
    </td>
    <td><?= qMoney($product['price']) ?></td>
    <td><a class="qt-btn secondary small" href="?<?= $embeddedSearch ? 'embedded=1&amp;' : '' ?>keyword=<?= rawurlencode($keyword) ?>&amp;productId=<?= rawurlencode($product['productId']) ?>">Xem sản phẩm</a>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr>
    <td colspan="4" class="qt-empty">Không có dữ liệu phù hợp.</td>
    </tr><?php endif; ?>
        </tbody>
    </table>
</div>
    </section>

<?php if (empty($embeddedSearch)) require __DIR__ . '/../../QuanTri/Footer.php'; ?>
