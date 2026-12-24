<header class="qt-header">
    <div>
        <div class="qt-breadcrumb">TechQN / <?= qEscape($roleName) ?></div>
        <h1><?= qEscape($pageTitle) ?></h1>
    </div>
    <div class="qt-profile">
        <img src="<?= qEscape($base . 'Public/images/icons/user.svg') ?>" alt="Ảnh đại diện">
        <div>
            <strong><?= qEscape($_SESSION['name']) ?></strong>
            <small><?= qEscape($roleName) ?><?= isset($staff['employeeId']) ? ' · NV' . (int)$staff['employeeId'] : '' ?></small>
            <small><?= qEscape($staff['email'] ?? $staff['username']) ?><?= !empty($staff['position']) ? ' · ' . qEscape($staff['position']) : '' ?></small>
        </div>
    </div>
</header>
