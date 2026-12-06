<?php
$user = $user ?? null;
if (!$user && !empty($_SESSION['accountId'])) {
    $user = Auth::current(Database::connect());
}
$route = $_GET['page'] ?? 'home';
$permission = $user['permission'] ?? '';
$rolePortalLabel = match ($permission) {
    'admin' => 'Trang quản trị (Admin)',
    'sales' => 'Không gian làm việc (Bán hàng)',
    'catalog' => 'Không gian làm việc (Quản lý SP)',
    'accounting' => 'Không gian làm việc (Kế toán)',
    default => 'Thông tin tài khoản',
};
$roleBadgeName = match ($permission) {
    'admin' => 'Quản trị viên',
    'sales' => 'NV Bán hàng',
    'catalog' => 'NV Quản lý SP',
    'accounting' => 'NV Kế toán',
    default => '',
};
?>
<header class="qn-header">
  <div class="container qn-top">
    <a class="qn-brand" href="index.php">Tech<span>QN</span></a>
    <form class="qn-searchbar" method="get" action="index.php">
      <input type="hidden" name="page" value="products">
      <input aria-label="Tìm sản phẩm" name="keyword" placeholder="Tìm laptop, PC, phụ kiện..." value="<?= e($_GET['keyword'] ?? '') ?>">
      <button type="submit" aria-label="Tìm kiếm"><i class="qn-icon qn-search"></i></button>
    </form>
    <div class="qn-account">
      <?php if (!$user || $permission === 'customer'): ?>
        <a class="qn-header-link" href="index.php?page=cart"><i class="qn-icon qn-cart"></i>Giỏ hàng</a>
      <?php endif; ?>
      <?php if ($user): ?>
        <?php $customer = $permission === 'customer' ? (new Customer(Database::connect()))->getCustomer((int)$user['accountId']) : null; ?>
        <?php if ($permission !== 'customer' && $permission !== 'none'): ?>
          <a class="qn-header-link" href="index.php?page=dashboard"><i class="qn-icon qn-settings"></i><?= e($rolePortalLabel) ?></a>
        <?php endif; ?>
        <details class="account-menu">
          <summary>
            <i class="qn-icon qn-user"></i>
            <?= e($customer ? trim($customer['lastName'] . ' ' . $customer['firstName']) : ($user['username'] ?? 'Tài khoản')) ?>
            <?php if ($roleBadgeName): ?>
              <span class="role-pill"><?= e($roleBadgeName) ?></span>
            <?php endif; ?>
          </summary>
          <div class="account-dropdown">
            <a href="index.php?page=<?= $permission === 'customer' ? 'profile' : 'dashboard' ?>"><i class="qn-icon qn-user"></i><?= e($rolePortalLabel) ?></a>
            <?php if ($permission === 'customer'): ?>
              <a href="index.php?page=orders"><i class="qn-icon qn-box"></i>Đơn hàng của tôi</a>
              <a href="index.php?page=password"><i class="qn-icon qn-lock"></i>Đổi mật khẩu</a>
            <?php else: ?>
              <a href="index.php?page=password"><i class="qn-icon qn-lock"></i>Đổi mật khẩu</a>
            <?php endif; ?>
            <form method="post" action="index.php?page=logout" class="confirm-logout">
              <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
              <button type="submit" class="qn-logout-button"><i class="qn-icon qn-logout"></i>Đăng xuất</button>
            </form>
          </div>
        </details>
      <?php else: ?>
        <a class="qn-header-link" href="index.php?page=login"><i class="qn-icon qn-user"></i>Đăng nhập</a>
        <a class="qn-header-link" href="index.php?page=register">Đăng ký</a>
      <?php endif; ?>
    </div>
  </div>
  <nav class="qn-nav container">
    <a href="index.php" class="<?= $route === 'home' ? 'active' : '' ?>"><i class="qn-icon qn-home"></i>Trang chủ</a>
    <a href="index.php?page=products" class="<?= $route === 'products' ? 'active' : '' ?>"><i class="qn-icon qn-laptop"></i>Sản phẩm</a>
    <a href="index.php?page=compare" class="<?= $route === 'compare' ? 'active' : '' ?>"><i class="qn-icon qn-monitor"></i>So sánh</a>
    <a href="index.php?page=news" class="<?= $route === 'news' ? 'active' : '' ?>"><i class="qn-icon qn-file"></i>Tin tức</a>
  </nav>
</header>
