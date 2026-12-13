

<?php
require_once __DIR__ . "/Config/AssetPath.php";

session_start();

require_once __DIR__ . '/Boundary/TrangChuUI.php';

$trangChuUI = new TrangChuUI();

$action = "";

if (isset($_GET['action']))
{
    $action = $_GET['action'];
}

// Kiểm tra đăng nhập
if ($action == "gioHang" ||
    $action == "lichSuDonHang" ||
    $action == "avatar")
{
    if (!isset($_SESSION['accountId']))
    {
        $trangChuUI->selectDangNhap();
    }
}

// Xử lý điều hướng
switch ($action)
{
    case 'dangNhap':
        $trangChuUI->selectDangNhap();
        break;

    case 'sanPham':
        $trangChuUI->selectSanPham();
        break;

    case 'gioHang':
        $trangChuUI->selectGioHang();
        break;

    case 'lichSuDonHang':
        $trangChuUI->selectLichSuDonHang();
        break;

    case 'avatar':
        $trangChuUI->selectAvatar();
        break;
}

// Lấy danh sách sản phẩm
$products = $trangChuUI->selectTrangChu();

// Kiểm tra lỗi
if ($products === false)
{
    $products = [];
}

// Lấy 8 sản phẩm đầu tiên
$featuredProducts = array_slice($products, 0, 8);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechQN - Cửa hàng máy tính</title>

    <link rel="stylesheet" href="Public/CSS/Header.css">
    <link rel="stylesheet" href="Public/CSS/Index.css">
    <link rel="stylesheet" href="Public/CSS/Bottom.css">
</head>

<body>

    <?php include __DIR__ . '/View/Header.php'; ?>

    <main class="home">

        <!-- Banner giới thiệu -->
        <section class="home-banner">

            <div class="banner-content">

                <h1>Chào mừng đến với TechQN</h1>

                <h2>Thế giới laptop và phụ kiện công nghệ</h2>

                <p>
                    Khám phá những sản phẩm công nghệ chất lượng
                    với mức giá phù hợp.
                </p>

                <a href="Index.php?action=sanPham" class="banner-button">
                    Khám phá ngay
                </a>

            </div>
			
			<div class="banner-image">
				<img src="<?= htmlspecialchars(techqnImage("Public/images/banana.jpe")) ?>">
			</div>

        </section>

        <!-- Danh mục sản phẩm -->
        <section class="home-category">

            <h2>Danh mục sản phẩm</h2>

            <div class="category-list">

                <!-- Laptop -->
                <a href="View/SanPham.php?categoryId=1" class="category-item">
                    <img src="Public/icons/laptop.svg">
                    <h3>Laptop</h3>
                    <p>Các dòng laptop học tập và làm việc</p>
                </a>

                <!-- PC -->
                <a href="View/SanPham.php?categoryId=2" class="category-item">
                    <img src="Public/icons/monitor.svg">
                    <h3>PC</h3>
                    <p>Máy tính để bàn</p>
                </a>

                <!-- Bàn phím -->
                <a href="View/SanPham.php?categoryId=3" class="category-item">
                    <img src="Public/icons/keyboard.svg">
                    <h3>Bàn phím</h3>
                    <p>Bàn phím máy tính</p>
                </a>

                <!-- Tai nghe -->
                <a href="View/SanPham.php?categoryId=4" class="category-item">
                    <img src="Public/icons/headphones.svg">
                    <h3>Tai nghe</h3>
                    <p>Thiết bị âm thanh</p>
                </a>


            </div>

        </section>

        <!-- Sản phẩm nổi bật -->

<section class="home-products">

    <h2>Sản phẩm nổi bật</h2>

    <div class="product-list">

        <?php foreach ($featuredProducts as $product): ?>

            <div class="product-item">

                <!-- Hình ảnh sản phẩm -->
                <div class="product-image">

                    <img
                        src="<?php echo htmlspecialchars(techqnImage($product['imagePath'])); ?>"
                        alt="<?php echo htmlspecialchars($product['productName']); ?>"
                    >

                </div>

                <!-- Tên sản phẩm -->
                <h3>
                    <?php echo htmlspecialchars($product['productName']); ?>
                </h3>

                <!-- Giá sản phẩm -->
                <p class="product-price">
                    <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
                </p>

                <!-- Nút xem sản phẩm -->
                <a href="Index.php?action=sanPham">
                    Xem sản phẩm
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</section>


        <!-- Banner khuyến mãi -->
        <section class="home-promotion">

            <h2>Ưu đãi hấp dẫn tại TechQN</h2>

            <p>
                Khám phá các sản phẩm công nghệ với nhiều ưu đãi.
            </p>

            <a href="Index.php?action=sanPham">
                Mua sắm ngay
            </a>

        </section>

    </main>

    <?php include __DIR__ . '/View/Bottom.php'; ?>

</body>
</html>
