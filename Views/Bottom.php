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
        <img src="<?= $path ?>Public/icons/pin.svg" alt="">
        Địa chỉ: Quy Nhơn, Bình Định
    </p>

    <p>
        <img src="<?= $path ?>Public/icons/phone.svg" alt="">
        Hotline: 0123456789
    </p>

    <p>
        <img src="<?= $path ?>Public/icons/file.svg" alt="">
        Email: TechQN@gmail.com
    </p>
</div>

    <!-- Phần bên phải -->
    <div class="bottom-right">
    <h3>Hỗ trợ khách hàng</h3>

    <a href="#">
        <img src="<?= $path ?>Public/icons/shield.svg" alt="">
        Chính sách bảo hành
    </a>

    <a href="#">
        <img src="<?= $path ?>Public/icons/box.svg" alt="">
        Chính sách đổi trả
    </a>

    <a href="#">
        <img src="<?= $path ?>Public/icons/truck.svg" alt="">
        Hướng dẫn mua hàng
    </a>
</div>

    <div class="bottom-social">
    <h3>Kết nối với chúng tôi</h3>

    <div class="social-list">
        <div>
            <a href="#" target="_blank">
                
                Facebook
            </a>

            <a href="#" target="_blank">
                
                Instagram
            </a>
        </div>

        <div>
            <a href="#" target="_blank">
                
                YouTube
            </a>

            <a href="#" target="_blank">
                
                TikTok
            </a>
        </div>
    </div>
</div>

</div>

