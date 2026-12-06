<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TechQN | Không gian làm việc</title>
  <link rel="stylesheet" href="Public/assets/css/icons.css?v=19">
  <link rel="stylesheet" href="Public/assets/css/final.css?v=19">
</head>
<body>
  <?php require __DIR__ . '/header.php'; ?>
  <main class="container phase-dashboard">
<h1>Xin chào, <?= e($user['username']) ?></h1>
    <p>Vai trò hiện tại: <strong><?= e([
      'admin' => 'Quản trị viên hệ thống (Admin)',
      'sales' => 'Nhân viên bán hàng',
      'catalog' => 'Nhân viên quản lý sản phẩm',
      'accounting' => 'Nhân viên kế toán',
      'customer' => 'Khách hàng',
      'none' => 'Chưa được phân quyền',
    ][$user['permission']]) ?></strong></p>

    <?php
    $workModules = match ($user['permission']) {
      'admin' => [
        'employees' => ['user', 'Quản lý tài khoản nhân viên', 'Thêm, sửa, khóa/mở khóa và cấp tài khoản nhân viên'],
        'activity' => ['chart', 'Báo cáo hoạt động bán hàng', 'Theo dõi thống kê đơn hàng và sản phẩm theo danh mục'],
      ],
      'sales' => [
        'sales-orders' => ['box', 'Quản lý đơn hàng', 'Xác nhận, xử lý, giao hàng và hủy đơn hàng của khách'],
        'warranty' => ['shield', 'Tra cứu bảo hành', 'Kiểm tra thời hạn và chính sách bảo hành theo đơn'],
        'products' => ['search', 'Tra cứu sản phẩm & tồn kho', 'Kiểm tra giá bán, cấu hình và số lượng tồn kho'],
      ],
      'catalog' => [
        'categories' => ['tag', 'Quản lý danh mục', 'Thêm, chỉnh sửa và xóa danh mục sản phẩm'],
        'manage-products' => ['box', 'Quản lý sản phẩm', 'Thêm mới, cập nhật giá, hình ảnh, tồn kho và thông số'],
      ],
      'accounting' => [
        'invoices' => ['file', 'Quản lý đơn hàng & hóa đơn', 'Tra cứu hóa đơn và cập nhật trạng thái thanh toán'],
        'revenue' => ['chart', 'Báo cáo doanh thu', 'Thống kê doanh thu thực thu theo khoảng thời gian'],
      ],
      default => [],
    };
    ?>

    <?php if ($workModules): ?>
      <div class="qn-dash-grid">
        <?php foreach ($workModules as $url => [$icon, $title, $desc]): ?>
          <a href="index.php?page=<?= e($url) ?>" class="dash-module-card">
            <i class="qn-icon qn-<?= e($icon) ?>"></i>
            <strong><?= e($title) ?></strong>
            <span><?= e($desc) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="shop-card">
        <p>Tài khoản của bạn hiện chưa được phân quyền nghiệp vụ. Vui lòng liên hệ Quản trị viên.</p>
      </div>
    <?php endif; ?>

    <div class="phase-nav">
      <a href="index.php">Về trang bán hàng</a>
      <a href="index.php?page=password">Đổi mật khẩu</a>
      <form method="post" action="index.php?page=logout" class="confirm-logout">
        <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
        <button type="submit">Đăng xuất</button>
      </form>
    </div>
  </main>
  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
