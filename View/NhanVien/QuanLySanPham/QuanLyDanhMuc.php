<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Quản lý sản phẩm');
require_once __DIR__ . '/../../../Boundary/QuanLyDanhMucUI.php';
$ui = new QuanLyDanhMucUI();
$mode = qInput($_GET, 'mode');
$id = (int)qInput($_GET, 'id', '0');
$edit = $mode == 'add' ? $ui->selectThemDanhMuc() : ($id ? $ui->selectCategory($id) : null);
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $action = qInput($_POST, 'action');
    $id = (int)qInput($_POST, 'id', '0');
    $name = qInput($_POST, 'categoryName');
    $ok = false;
    if ($action == 'add') $ok = $ui->themDanhMuc($name);
    elseif ($action == 'edit' && $ui->selectCategory($id)) $ok = $ui->xacNhanChinhSua($name);
    elseif ($action == 'delete' && $ui->selectXoaDanhMuc($id)) $ok = $ui->confirmXoa();
    qRedirect('QuanLyDanhMuc.php', $ok ? 'Thao tác thành công.' : 'Không thể thực hiện. Kiểm tra dữ liệu hoặc danh mục đang có sản phẩm.', $ok);
}
$rows = $ui->getCategories();

$pageTitle = 'Quản lý danh mục';
require __DIR__ . '/../../QuanTri/Layout.php';
?>

<section class="qt-card">
    <div class="qt-toolbar"><a class="qt-btn" href="?mode=add">+ Thêm danh mục</a>
    </div>
    <?php if ($mode == 'add' || ($mode == 'edit' && $edit)): ?>
        <form method="POST" class="qt-toolbar">
            
            <input type="hidden" name="id" value="<?= (int)$id ?>">
            <label>Tên danh mục<input name="categoryName" maxlength="100" required value="<?= qEscape($edit['categoryName'] ?? '') ?>">
    </label>
            <button class="qt-btn" name="action" value="<?= qEscape($mode) ?>">Lưu danh mục</button>
            <a class="qt-btn secondary" href="QuanLyDanhMuc.php">Hủy</a>
        </form>
    <?php endif; ?>
    <div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã danh mục</th>
    <th>Tên danh mục</th>
    <th>Thao tác</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $category): ?>
<tr>
    <td><?= (int)$category['categoryId'] ?></td>
    <td><?= qEscape($category['categoryName']) ?></td>
<td>
    <div class="qt-actions">
    <a class="qt-btn secondary small" href="?mode=edit&amp;id=<?= (int)$category['categoryId'] ?>">Sửa</a>
    <form method="POST" data-confirm="Xóa danh mục này?">
        <input type="hidden" name="id" value="<?= (int)$category['categoryId'] ?>">
        <button class="qt-btn danger small" name="action" value="delete">Xóa</button>
    </form>
</div>
    </td>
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
