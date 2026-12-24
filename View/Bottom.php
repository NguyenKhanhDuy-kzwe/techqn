<?php
$path = basename(dirname($_SERVER['SCRIPT_NAME'])) == "View" ? "../" : "";
?>

<div class="bottom">

    <!-- Phần bên trái -->
    <div class="bottom-left">
        <h3>TechQN</h3>
        <p>Chuyên cung cấp laptop và phụ kiện máy tính.</p>
    </div>

    <!-- Phần ở giữa -->
    <div class="bottom-mid">
    <h3>Thông tin liên hệ</h3>

    <p>
        <img src="<?= $path ?>Public/images/icons/pin.svg" alt="">
        Địa chỉ: Quy Nhơn, Bình Định
    </p>

    <p>
        <img src="<?= $path ?>Public/images/icons/phone.svg" alt="">
        Hotline: 0123456789
    </p>

    <p>
        <img src="<?= $path ?>Public/images/icons/file.svg" alt="">
        Email: TechQN@gmail.com
    </p>
</div>

    <!-- Phần bên phải -->
    <div class="bottom-right">
    <h3>Hỗ trợ khách hàng</h3>

    <a href="<?= $path ?>View/ChinhSachBaoHanhUI.php">
        <img src="<?= $path ?>Public/images/icons/shield.svg" alt="">
        Chính sách bảo hành
    </a>

    <a href="#">
        <img src="<?= $path ?>Public/images/icons/box.svg" alt="">
        Chính sách đổi trả
    </a>

    <a href="#">
        <img src="<?= $path ?>Public/images/icons/truck.svg" alt="">
        Hướng dẫn mua hàng
    </a>
</div>

    <div class="bottom-social">
    <h3>Kết nối với chúng tôi</h3>

    <div class="social-list">
        <div>
            <a href="#" target="_blank">
                <img src="<?= $path ?>Public/images/fb.png" alt="">
                Facebook
            </a>

            <a href="#" target="_blank">
                <img src="<?= $path ?>Public/images/images.jpe" alt="">
                Instagram
            </a>
        </div>

        <div>
            <a href="#" target="_blank">
                <img src="<?= $path ?>Public/images/Youtube_logo.png" alt="">
                YouTube
            </a>

            <a href="#" target="_blank">
                <img src="<?= $path ?>Public/images/tiktok.jpg" alt="">
                TikTok
            </a>
        </div>
    </div>
</div>

</div>


<?php if (basename($_SERVER['SCRIPT_NAME']) !== 'DatHang.php'): ?>
<link rel="stylesheet" href="<?= $path ?>Public/CSS/ThongBao.css">
<script defer src="<?= $path ?>Public/js/thongbao.js"></script>
<?php endif; ?>
