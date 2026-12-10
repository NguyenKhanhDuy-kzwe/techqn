<?php

if ($user['permission'] === 'customer') {
    $backPage = 'profile';
} else {
    $backPage = 'dashboard';
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>TechQN | Đổi mật khẩu</title>

    <link rel="stylesheet" href="Public/assets/css/style.css">
    <link rel="stylesheet" href="Public/assets/css/foundation.css">
    <link rel="stylesheet" href="Public/assets/css/phase34.css">
    <link rel="stylesheet" href="Public/assets/css/phase56.css">
    <link rel="stylesheet" href="Public/assets/css/final.css">
</head>

<body>
    <?php require __DIR__ . '/header.php'; ?>

    <main class="container shop56">
        <h1>Đổi mật khẩu</h1>
        <?php if ($error): ?>
            <p class="shop-error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>

        <?php if ($notice): ?>
            <p role="status"><?= e($notice) ?></p>
        <?php endif; ?>

        <form class="shop-shipping" method="post">
            <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">

            <label>
                Mật khẩu hiện tại
                <input type="password" name="oldPassword" autocomplete="current-password" required>
            </label>

      
            <label>
                Mật khẩu mới
                <input type="password" name="password" autocomplete="new-password"
                       minlength="8" maxlength="72" required>
            </label>

   
            <label>
                Xác nhận mật khẩu mới
                <input type="password" name="confirm" autocomplete="new-password"
                       minlength="8" maxlength="72" required>
            </label>

            <button type="submit">Lưu mật khẩu</button>
            <a href="index.php?page=<?= $backPage ?>">Quay lại tài khoản</a>
        </form>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>