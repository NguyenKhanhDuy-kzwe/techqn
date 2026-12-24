<?php

require_once __DIR__ . '/../../../Config/QuanTriAuth.php';
$staff = requireQuanTri('NHANVIEN', 'Quản lý sản phẩm');
require_once __DIR__ . '/../../../Boundary/QuanLySanPhamUI.php';
$ui = new QuanLySanPhamUI();
$mode = qInput($_GET, 'mode');
$id = qInput($_GET, 'id');
$edit = [];
$specs = [];
$error = '';
if ($mode == 'add')
{
    $edit = $ui->selectThemSanPham();
}
elseif ($id != '')
{
    $data = $ui->selectProduct($id);
    if ($data)
    {
        $edit = $data['product'];
        $specs = $data['specification'];
    }
    else
    {
        $error = 'Sản phẩm không tồn tại.';
        $mode = '';
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $action = qInput($_POST, 'action');
    $id = qInput($_POST, 'productId');
    if ($action == 'delete')
    {
        $ok = $ui->selectXoaSanPham($id) && $ui->confirmXoa();
        qRedirect('QuanLySanPham.php', $ok ? 'Đã xóa sản phẩm.' : 'Không thể xóa sản phẩm đã có trong đơn hàng.', $ok);
    }
    if ($action == 'add' || $action == 'edit')
    {
        $edit = [];
        foreach (['productId','productName','categoryId','brand','description','price','imagePath','stockQuantity','status'] as $field)
        {
            $edit[$field] = qInput($_POST, $field);
        }
        $specs = [];
        $names = $_POST['specificationName'] ?? [];
        $values = $_POST['specificationValue'] ?? [];
        if (!is_array($names) || !is_array($values)) $error = 'Thông số không hợp lệ.';
        else
        {
            foreach ($names as $i => $name)
            {
                $value = $values[$i] ?? '';
                if (!is_string($name) || !is_string($value)) { $error = 'Thông số không hợp lệ.'; break; }
                if (trim($name) != '' || trim($value) != '')
                {
                    $specs[] = ['specificationName' => trim($name), 'specificationValue' => trim($value)];
                }
            }
        }
        $uploaded = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE)
        {
            $file = $_FILES['image'];
            $imageInfo = $file['error'] == UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
            $extensions = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
            if (!$imageInfo || !isset($extensions[$imageInfo['mime']]) || $file['size'] > 5 * 1024 * 1024)
            {
                $error = 'Ảnh phải là JPG, PNG hoặc WebP, tối đa 5 MB.';
            }
            else
            {
                $uploaded = 'Public/images/uploads/' . bin2hex(random_bytes(12)) . '.' . $extensions[$imageInfo['mime']];
                if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../../../' . $uploaded))
                    $edit['imagePath'] = $uploaded;
                else { $uploaded = ''; $error = 'Không thể lưu ảnh.'; }
            }
        }
        if ($edit['imagePath'] != '' && techqnImage($edit['imagePath'], '') == '')
            $error = 'Đường dẫn ảnh không hợp lệ. Hãy tải ảnh lên hoặc chọn ảnh trong Public/images.';
        $ok = false;
        if ($error == '')
        {
            if ($action == 'add') $ok = $ui->themSanPham($edit, $specs);
            elseif ($ui->selectProduct($id)) $ok = $ui->xacNhanCapNhat($edit, $specs);
        }
        if ($ok) qRedirect('QuanLySanPham.php', 'Đã lưu sản phẩm và thông số.', true);
        if ($uploaded != '') { @unlink(__DIR__ . '/../../../' . $uploaded); $edit['imagePath'] = qInput($_POST, 'imagePath'); }
        if ($error == '') $error = 'Không thể lưu. Kiểm tra mã trùng, danh mục, giá, tồn kho và thông số (tối đa 50 ký tự).';
        $mode = $action;
    }
}
$rows = $ui->getAllProducts();
$categories = $ui->getCategories();

$pageTitle = 'Quản lý sản phẩm';
require __DIR__ . '/../../QuanTri/Layout.php';
?>

<?php if ($error): ?><p class="qt-notice error"><?= qEscape($error) ?></p><?php endif; ?>
<?php if ($mode == 'add' || $mode == 'edit'): ?>
<section class="qt-card">
    <h2><?= $mode == 'add' ? 'Thêm sản phẩm' : 'Cập nhật sản phẩm' ?></h2>
    <form method="POST" enctype="multipart/form-data" class="qt-form">
        
        <label>Mã sản phẩm<input name="productId" maxlength="10" required value="<?= qEscape($edit['productId'] ?? '') ?>" <?= $mode == 'edit' ? 'readonly' : '' ?>>
    </label>
        <label>Danh mục<select name="categoryId" required><option value="">Chọn danh mục</option>
            <?php foreach ($categories as $category): ?><option value="<?= (int)$category['categoryId'] ?>" <?= ($edit['categoryId'] ?? '') == $category['categoryId'] ? 'selected' : '' ?>><?= qEscape($category['categoryName']) ?></option><?php endforeach; ?>
        </select>
    </label>
        <label class="wide">Tên sản phẩm<input name="productName" maxlength="400" required value="<?= qEscape($edit['productName'] ?? '') ?>">
    </label>
        <label>Thương hiệu<input name="brand" maxlength="200" value="<?= qEscape($edit['brand'] ?? '') ?>">
    </label>
        <label>Giá bán (đ)<input name="price" type="number" min="0" step="1" required value="<?= qEscape($edit['price'] ?? '') ?>">
    </label>
        <label>Tồn kho<input name="stockQuantity" type="number" min="0" required value="<?= qEscape($edit['stockQuantity'] ?? '0') ?>">
    </label>
        <label>Trạng thái<select name="status"><?php foreach (['Còn Hàng','Hết Hàng'] as $status): ?><option <?= ($edit['status'] ?? 'Còn Hàng') == $status ? 'selected' : '' ?>><?= qEscape($status) ?></option><?php endforeach; ?></select>
    </label>
        <label>Đường dẫn ảnh<input name="imagePath" maxlength="255" value="<?= qEscape($edit['imagePath'] ?? '') ?>" placeholder="Public/images/...">
    </label>
        <label>Hoặc tải ảnh lên<input type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </label>
        <label class="wide">Mô tả<textarea name="description" rows="4"><?= qEscape($edit['description'] ?? '') ?></textarea>
    </label>
        <div class="wide">
            <h3>Thông số kỹ thuật</h3>
            <div id="specs">
                <?php foreach ($specs as $spec): ?>
                    <div class="qt-spec-row">
                        <input name="specificationName[]" maxlength="50" placeholder="Tên thông số" required value="<?= qEscape($spec['specificationName']) ?>">
                        <input name="specificationValue[]" maxlength="50" placeholder="Giá trị" required value="<?= qEscape($spec['specificationValue']) ?>">
                        <button class="qt-btn danger" type="button" onclick="this.parentNode.remove()">Xóa</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="qt-btn secondary" onclick="addSpec()">+ Thêm thông số</button>
        </div>
        <div class="qt-actions wide"><button class="qt-btn" name="action" value="<?= qEscape($mode) ?>">Lưu sản phẩm</button><a class="qt-btn secondary" href="QuanLySanPham.php">Hủy</a>
    </div>
    </form>
</section>
<script>
function addSpec()
{
    var row = document.createElement('div');
    row.className = 'qt-spec-row';
    row.innerHTML = '<input name="specificationName[]" maxlength="50" placeholder="Tên thông số" required><input name="specificationValue[]" maxlength="50" placeholder="Giá trị" required><button class="qt-btn danger" type="button" onclick="this.parentNode.remove()">Xóa</button>';
    document.getElementById('specs').appendChild(row);
}
</script>
<?php endif; ?>
<section class="qt-card">
    <div class="qt-toolbar"><a class="qt-btn" href="?mode=add">+ Thêm sản phẩm</a>
    </div>
    <div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã</th>
    <th>Sản phẩm</th>
    <th>Danh mục</th>
    <th>Giá</th>
    <th>Tồn kho</th>
    <th>Thao tác</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $product): ?>
<tr>
    <td><?= qEscape($product['productId']) ?></td>
    <td>
    <div class="qt-product"><img src="<?= qEscape($base . techqnImage($product['imagePath'])) ?>" alt=""><?= qEscape($product['productName']) ?></div>
    </td>
    <td><?= qEscape($product['categoryName']) ?></td>
    <td><?= qMoney($product['price']) ?></td>
    <td><?= (int)$product['stockQuantity'] ?></td>
    <td>
    <div class="qt-actions">
        <a class="qt-btn secondary small" href="?mode=edit&amp;id=<?= rawurlencode($product['productId']) ?>">Cập nhật</a>
        <form method="POST" data-confirm="Xóa sản phẩm này?">
            <input type="hidden" name="productId" value="<?= qEscape($product['productId']) ?>">
            <button class="qt-btn danger small" name="action" value="delete">Xóa</button>
        </form>
    </div>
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
