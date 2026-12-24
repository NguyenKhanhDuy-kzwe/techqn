<?php

require_once __DIR__ . '/../../Config/QuanTriAuth.php';
$staff = requireQuanTri('ADMIN', '');
require_once __DIR__ . '/../../Boundary/QuanLyTaiKhoanNhanVienUI.php';
$ui = new QuanLyTaiKhoanNhanVienUI();
$mode = qInput($_GET, 'mode');
$id = (int)qInput($_GET, 'id', '0');
$edit = $mode == 'add' ? $ui->selectThemNhanVien() : ($id > 0 ? $ui->selectSuaNhanVien($id) : []);
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $action = qInput($_POST, 'action');
    $id = (int)qInput($_POST, 'employeeId', '0');
    $ok = false;
    if ($action == 'delete')
    {
        $ok = $ui->selectXoaNhanVien($id) && $ui->confirmXoa();
        qRedirect('QuanLyTaiKhoanNhanVien.php', $ok ? 'Đã xóa tài khoản nhân viên.' : 'Không thể xóa nhân viên đã liên kết đơn hàng.', $ok);
    }
    $edit = [];
    foreach (['firstName','lastName','birthDate','email','position','typeEmployee','phone','salary','username','password'] as $field)
        $edit[$field] = qInput($_POST, $field);
    $edit['employeeId'] = $id;
    $edit['password'] = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($action == 'add') $ok = $ui->themNhanVien($edit);
    elseif ($action == 'edit' && $ui->selectSuaNhanVien($id)) $ok = $ui->xacNhanCapNhat($edit);
    if ($ok) qRedirect('QuanLyTaiKhoanNhanVien.php', 'Đã lưu thông tin nhân viên.', true);
    $error = 'Không thể lưu. Kiểm tra email, tài khoản đã tồn tại, ngày sinh, số điện thoại và lương.';
    $mode = $action;
}
$rows = $ui->getEmployees();

$pageTitle = 'Quản lý tài khoản nhân viên';
require __DIR__ . '/../QuanTri/Layout.php';
?>

<?php if ($error): ?><p class="qt-notice error"><?= qEscape($error) ?></p><?php endif; ?>
<?php if ($mode == 'add' || ($mode == 'edit' && $edit)): ?>
<section class="qt-card">
    <h2><?= $mode == 'add' ? 'Thêm nhân viên' : 'Sửa thông tin nhân viên' ?></h2>
    <form method="POST" class="qt-form">
        
        <input type="hidden" name="employeeId" value="<?= (int)$id ?>">
        <label>Họ<input name="lastName" maxlength="100" required value="<?= qEscape($edit['lastName'] ?? '') ?>">
    </label>
        <label>Tên<input name="firstName" maxlength="100" required value="<?= qEscape($edit['firstName'] ?? '') ?>">
    </label>
        <label>Ngày sinh<input type="date" name="birthDate" max="<?= date('Y-m-d') ?>" required value="<?= qEscape(substr($edit['birthDate'] ?? '', 0, 10)) ?>">
    </label>
        <label>Email<input type="email" name="email" maxlength="100" required value="<?= qEscape($edit['email'] ?? '') ?>">
    </label>
        <label>Số điện thoại<input name="phone" maxlength="15" required value="<?= qEscape($edit['phone'] ?? '') ?>">
    </label>
        <label>Loại nhân viên<select name="typeEmployee"><?php foreach (['Bán hàng','Quản lý sản phẩm','Kế toán'] as $type): ?><option <?= ($edit['typeEmployee'] ?? '') == $type ? 'selected' : '' ?>><?= qEscape($type) ?></option><?php endforeach; ?></select>
    </label>
        <label>Chức vụ<input name="position" maxlength="100" required value="<?= qEscape($edit['position'] ?? '') ?>">
    </label>
        <label>Lương<input type="number" name="salary" min="0" step="1" required value="<?= qEscape($edit['salary'] ?? '') ?>">
    </label>
        <?php if ($mode == 'add'): ?>
            <label>Email đăng nhập<input name="username" type="email" maxlength="200" required value="<?= qEscape($edit['username'] ?? '') ?>">
    </label>
            <label>Mật khẩu<input name="password" type="password" minlength="8" maxlength="72" required>
    </label>
        <?php endif; ?>
        <div class="qt-actions wide"><button class="qt-btn" name="action" value="<?= qEscape($mode) ?>">Lưu nhân viên</button><a class="qt-btn secondary" href="QuanLyTaiKhoanNhanVien.php">Hủy</a>
    </div>
    </form>
</section>
<?php endif; ?>
<section class="qt-card">
    <div class="qt-toolbar"><a class="qt-btn" href="?mode=add">+ Thêm nhân viên</a>
    </div>
    <div class="qt-table-wrap">
    <table>
        <thead>
    <tr>
    <th>Mã NV</th>
    <th>Họ tên</th>
    <th>Tài khoản</th>
    <th>Loại nhân viên</th>
    <th>Điện thoại</th>
    <th>Lương</th>
    <th>Thao tác</th>
    </tr>
    </thead>
        <tbody>
<?php foreach ($rows as $employee): ?>
<tr>
    <td><?= (int)$employee['employeeId'] ?></td>
    <td><?= qEscape($employee['lastName'] . ' ' . $employee['firstName']) ?></td>
    <td><?= qEscape($employee['username']) ?></td>
    <td><?= qEscape($employee['typeEmployee']) ?></td>
    <td><?= qEscape($employee['phone']) ?></td>
    <td><?= qMoney($employee['salary']) ?></td>
    <td>
    <div class="qt-actions">
        <a class="qt-btn secondary small" href="?mode=edit&amp;id=<?= (int)$employee['employeeId'] ?>">Sửa</a>
        <form method="POST" data-confirm="Xóa tài khoản và hồ sơ nhân viên này?">
            <input type="hidden" name="employeeId" value="<?= (int)$employee['employeeId'] ?>"><button class="qt-btn danger small" name="action" value="delete">Xóa</button>
        </form>
    </div>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr>
    <td colspan="7" class="qt-empty">Không có dữ liệu phù hợp.</td>
    </tr><?php endif; ?>
        </tbody>
    </table>
</div>
</section>

<?php require __DIR__ . '/../QuanTri/Footer.php'; ?>
