<aside class="qt-sidebar">
    <a class="qt-logo" href="<?= qEscape($base . quanTriHome($_SESSION['role'], $_SESSION['typeEmployee'])) ?>">Tech<span>QN</span></a>
    <p class="qt-role"><?= qEscape($roleName) ?></p>
    <nav>
        <?php foreach ($menu as $file => $label): ?>
            <a href="<?= qEscape($file) ?>" class="<?= basename($_SERVER['SCRIPT_NAME']) == $file ? 'active' : '' ?>">
                <img src="<?= qEscape($base . 'Public/images/icons/' . $label[1] . '.svg') ?>" alt="">
                <?= qEscape($label[0]) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="qt-sidebar-bottom">
        <a href="<?= qEscape($base . 'Index.php') ?>">Xem cửa hàng</a>
        <form method="POST" data-confirm="Bạn có muốn đăng xuất không?" action="<?= qEscape($base . 'View/DangXuat.php') ?>">
            
            <button type="submit">Đăng xuất</button>
        </form>
    </div>
</aside>
