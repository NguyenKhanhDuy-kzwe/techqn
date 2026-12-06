<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TechQN | Quản trị &amp; Báo cáo</title>
  <link rel="stylesheet" href="Public/assets/css/icons.css?v=19">
  <link rel="stylesheet" href="Public/assets/css/final.css?v=19">
</head>
<body>
  <?php require __DIR__ . '/header.php'; ?>
  <main class="container shop56 manage910 phase1112">
<?php if ($error): ?>
      <p role="alert" class="shop-error"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($screen === 'employees'): ?>
      <h1>Quản lý nhân viên</h1>
      <div class="phase-nav">
        <a href="index.php?page=employees">Thêm nhân viên mới</a>
        <a href="index.php?page=activity">Báo cáo hoạt động</a>
      </div>
      <h2><?= $edit ? 'Cập nhật hồ sơ nhân viên' : 'Thêm hồ sơ nhân viên' ?></h2>
      <form method="post" class="editor910">
        <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <?php foreach ([
          'lastName' => 'Họ',
          'firstName' => 'Tên',
          'birthDate' => 'Ngày sinh',
          'email' => 'Email',
          'phone' => 'Điện thoại',
          'position' => 'Chức vụ',
          'salary' => 'Lương',
        ] as $k => $label): ?>
          <label><?= e($label) ?>
            <input
              required
              name="<?= e($k) ?>"
              type="<?= e(match($k) { 'birthDate' => 'date', 'email' => 'email', 'salary' => 'number', default => 'text' }) ?>"
              <?= $k === 'salary' ? 'min="0" step="0.01"' : '' ?>
              value="<?= e($k === 'birthDate' ? substr((string)($edit[$k] ?? ''), 0, 10) : ($edit[$k] ?? '')) ?>"
            >
          </label>
        <?php endforeach; ?>
        <label>Bộ phận
          <select name="department">
            <?php foreach (NhanVienController::DEPARTMENTS as $d): ?>
              <option <?= ($edit['department'] ?? '') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <button type="submit" name="action" value="<?= $edit ? 'edit' : 'add' ?>">Lưu hồ sơ</button>
      </form>

      <div class="table910">
        <table>
          <thead>
            <tr>
              <th>Mã</th>
              <th>Họ tên</th>
              <th>Bộ phận</th>
              <th>Tài khoản</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($employees as $r): ?>
              <tr>
                <td><strong><?= e($r['employeeId']) ?></strong></td>
                <td><?= e($r['lastName'] . ' ' . $r['firstName']) ?></td>
                <td><?= e($r['department']) ?></td>
                <td><?= e($r['accountId'] ?? 'Chưa cấp') ?></td>
                <td style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                  <a class="qn-back-btn" href="index.php?page=employees&amp;id=<?= e($r['employeeId']) ?>">Sửa / cấp tài khoản</a>
                  <form method="post" style="display:inline-flex; gap:6px;">
                    <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
                    <input type="hidden" name="id" value="<?= e($r['employeeId']) ?>">
                    <button type="submit" name="action" value="delete" data-confirm="Xóa nhân viên này?">Xóa</button>
                    <?php if ($r['accountId']): ?>
                      <button type="submit" name="action" value="lock">Khóa</button>
                      <button type="submit" name="action" value="unlock">Mở khóa</button>
                    <?php endif; ?>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($edit && !$edit['accountId']): ?>
        <h2>Cấp tài khoản cho <?= e($edit['firstName']) ?></h2>
        <form method="post" class="editor910">
          <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
          <input type="hidden" name="id" value="<?= e($id) ?>">
          <label>Tên đăng nhập (Email)
            <input type="email" name="username" required value="<?= e($edit['email']) ?>">
          </label>
          <label>Mật khẩu
            <input type="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password">
          </label>
          <button type="submit" name="action" value="account">Cấp tài khoản</button>
        </form>
      <?php endif; ?>

    <?php else: ?>
      <h1><?= $screen === 'revenue' ? 'Báo cáo doanh thu' : 'Báo cáo hoạt động bán hàng' ?></h1>
      <form method="get" class="editor910">
        <input type="hidden" name="page" value="<?= e($screen) ?>">
        <label>Từ ngày<input type="date" name="from" required value="<?= e($from) ?>"></label>
        <label>Đến ngày<input type="date" name="to" required value="<?= e($to) ?>"></label>
        <?php if ($screen === 'activity'): ?>
          <label>Danh mục
            <select name="category">
              <option value="">Tất cả danh mục</option>
              <?php foreach ($categories as $r): ?>
                <option value="<?= e($r['categoryId']) ?>" <?= $category === $r['categoryId'] ? 'selected' : '' ?>><?= e($r['categoryName']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        <?php endif; ?>
        <button type="submit">Xem báo cáo</button>
      </form>

      <?php if ($report !== null): ?>
        <?php if ($screen === 'revenue'): ?>
          <h2>Doanh thu thực thu: <?= e(number_format($report['total'], 0, ',', '.')) ?> đ</h2>
          <div class="table910">
            <table>
              <thead>
                <tr>
                  <th>Mã đơn</th>
                  <th>Ngày thanh toán</th>
                  <th>Số tiền</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($report['rows'] as $r): ?>
                  <tr>
                    <td><?= e($r['orderId']) ?></td>
                    <td><?= e($r['paymentDate']) ?></td>
                    <td><?= e(number_format((float)$r['paidAmount'], 0, ',', '.')) ?> đ</td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p>Giá trị hàng hóa thống kê theo trạng thái đơn hàng (không bao gồm phí giao hàng).</p>
          <div class="table910">
            <table>
              <thead>
                <tr>
                  <th>Trạng thái</th>
                  <th>Số đơn</th>
                  <th>Số sản phẩm</th>
                  <th>Giá trị</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($report['summary'] as $s => $r): ?>
                  <tr>
                    <td><?= e($s) ?></td>
                    <td><?= e($r['orders']) ?></td>
                    <td><?= e($r['quantity']) ?></td>
                    <td><?= e(number_format($r['amount'], 0, ',', '.')) ?> đ</td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <h2>Chi tiết sản phẩm theo đơn</h2>
          <div class="table910">
            <table>
              <thead>
                <tr>
                  <th>Mã đơn</th>
                  <th>Sản phẩm</th>
                  <th>Trạng thái</th>
                  <th>Số lượng</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($report['rows'] as $r): ?>
                  <tr>
                    <td><?= e($r['orderId']) ?></td>
                    <td><?= e($r['product']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td><?= e($r['quantity']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
        <?php if (!$report['rows']): ?>
          <p style="margin-top:14px;">Không có dữ liệu trong khoảng thời gian đã chọn.</p>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>
  </main>
  <script src="Public/assets/js/phase910.js"></script>
  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
