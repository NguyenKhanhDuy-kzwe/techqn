<?php
require_once __DIR__ . "/../Config/AssetPath.php";

session_start();

require_once __DIR__ . '/../Boundary/SanPhamUI.php';
require_once __DIR__ . '/../Boundary/ChiTietSanPhamUI.php';

$sanPhamUI = new SanPhamUI();
$categories = $sanPhamUI->getCategories();
$chiTietSanPhamUI = new ChiTietSanPhamUI();

$error = "";
$message = "";

if (isset($_POST['buyNow']))
{
    $message = $chiTietSanPhamUI->selectMuaNgay($_POST['productId'] ?? '', 1);
}

if (isset($_POST['addToCart']))
{

    $productId = $_POST['productId'];
    $quantity = 1;

    $result = $chiTietSanPhamUI->selectAddToCart($productId, $quantity);

    if ($result === true)
    {
        $_SESSION['cartSuccess'] = "Thêm vào giỏ hàng thành công!";
        header("Location: GioHang.php");
        exit();
    }
    else
    {
        $message = $result;
    }
}
// Lấy thông tin từ URL
$keyword = trim($_GET['keyword'] ?? "");
$categoryId = $_GET['categoryId'] ?? "";
$brand = $_GET['brand'] ?? "";
$minPrice = $_GET['minPrice'] ?? "";
$maxPrice = $_GET['maxPrice'] ?? "";
$sort = $_GET['sort'] ?? "";

// Kiểm tra kiểu sắp xếp
$allowedSort = ["", "name_asc", "name_desc", "price_asc", "price_desc"];

if (!in_array($sort, $allowedSort))
{
    $sort = "";
}

// Nếu tìm kiếm theo tên thì bỏ các điều kiện lọc
if ($keyword != "")
{
    $categoryId = "";
    $brand = "";
    $minPrice = "";
    $maxPrice = "";
}

// Tạo mảng điều kiện lọc
$filters = [
    'keyword' => $keyword,
    'categoryId' => $categoryId,
    'brand' => $brand,
    'minPrice' => $minPrice,
    'maxPrice' => $maxPrice,
    'sort' => $sort
];

// Kiểm tra giá sản phẩm
if (($minPrice != "" && (!is_numeric($minPrice) || $minPrice < 0)) ||
    ($maxPrice != "" && (!is_numeric($maxPrice) || $maxPrice < 0)))
{
    $error = "Giá sản phẩm không hợp lệ.";
    $products = [];
}
else if ($minPrice != "" && $maxPrice != "" && $minPrice > $maxPrice)
{
    $error = "Giá thấp nhất không được lớn hơn giá cao nhất.";
    $products = [];
}

// Tìm kiếm sản phẩm
else if ($keyword != "" && $sort == "")
{
    $products = $sanPhamUI->selectSearchProduct($keyword);
}

// Lọc và sắp xếp sản phẩm
else if ($categoryId != "" || $brand != "" ||
         $minPrice != "" || $maxPrice != "" || $sort != "")
{
    $products = $sanPhamUI->selectLocSanPham($filters);
}

// Hiển thị tất cả sản phẩm
else
{
    $products = $sanPhamUI->selectProduct();
}

// Kiểm tra lỗi truy vấn
if ($products === false)
{
    $error = "Không thể lấy danh sách sản phẩm.";
    $products = [];
}


// ==================== PHÂN TRANG ====================

// Số sản phẩm trên mỗi trang
$limit = 9;

// Đếm tổng số sản phẩm
$totalProducts = count($products);

// Tính tổng số trang
$totalPages = ceil($totalProducts / $limit);

// Lấy trang hiện tại
$page = (int)($_GET['page'] ?? 1);

// Kiểm tra trang hợp lệ
$page = max(1, min($page, $totalPages));

// Tính vị trí bắt đầu
$offset = ($page - 1) * $limit;

// Lấy sản phẩm của trang hiện tại
$products = array_slice($products, $offset, $limit);

// Hiển thị tối đa 5 số trang
$startPage = max(1, $page - 2);
$endPage = min($totalPages, $startPage + 4);
$startPage = max(1, $endPage - 4);

// Tạo đường dẫn phân trang
function getPageUrl($page, $filters)
{
    $filters['page'] = $page;

    return "SanPham.php?" . http_build_query($filters);
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sản phẩm - TechQN</title>

    <link rel="stylesheet" href="../Public/CSS/Header.css">
    <link rel="stylesheet" href="../Public/CSS/Product.css">
    <link rel="stylesheet" href="../Public/CSS/Bottom.css">

</head>

<body>

    <?php include __DIR__ . '/Header.php'; ?>

    <main class="products-page">

        <!-- Banner sản phẩm -->
        <div class="product-banner">

            <img src="../<?= htmlspecialchars(techqnImage("Public/images/HQC.jpg")) ?>"
                 alt="Banner sản phẩm TechQN">

        </div>

        <div class="products-container">

            <!-- ==================== BỘ LỌC ==================== -->

            <aside class="filter">

                <h3>Bộ lọc</h3>

                <form method="GET" action="SanPham.php">

                    <!-- Lọc theo danh mục -->
                    <div class="filter-group">

                        <label for="category">

                            <img src="../Public/images/icons/menu.svg">

                            Danh mục

                        </label>

                        <select id="category" name="categoryId">

                            <option value="">
                                Tất cả danh mục
                            </option>

                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int)$category['categoryId'] ?>" <?= $categoryId == $category['categoryId'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['categoryName']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- Lọc theo thương hiệu -->
                    <div class="filter-group">

                        <label for="brand">

                            <img src="../Public/images/icons/tag.svg">

                            Thương hiệu

                        </label>

                        <select id="brand" name="brand">

                            <option value="">
                                Tất cả hãng
                            </option>

                            <?php

                            $brands = [
                                "ASUS",
                                "DELL",
                                "LENOVO",
                                "ACER",
                                "HP",
                                "MSI"
                            ];

                            foreach ($brands as $item):

                            ?>

                                <option value="<?php echo $item; ?>"
                                    <?php if ($brand == $item) echo "selected"; ?>>

                                    <?php echo $item; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- Lọc theo khoảng giá -->
                    <div class="filter-group">

                        <label>

                            <img src="../Public/images/icons/cash.svg">

                            Khoảng giá

                        </label>

                        <div class="price-inputs">

                            <input type="number"
                                   id="min-price"
                                   name="minPrice"
                                   placeholder="Giá thấp nhất"
                                   min="0"
                                   value="<?php echo htmlspecialchars($minPrice); ?>">

                            <span>-</span>

                            <input type="number"
                                   id="max-price"
                                   name="maxPrice"
                                   placeholder="Giá cao nhất"
                                   min="0"
                                   value="<?php echo htmlspecialchars($maxPrice); ?>">

                        </div>

                    </div>

                    <!-- Nút áp dụng bộ lọc -->
                    <button type="submit" id="filter-button">

                        Áp dụng bộ lọc

                    </button>

                </form>


                <!-- Nút xóa bộ lọc -->
                <form method="GET" action="SanPham.php">

                    <button type="submit"
                            id="reset-button"
                            class="reset-button">

                        Xóa bộ lọc

                    </button>

                </form>

            </aside>


            <!-- ==================== SẢN PHẨM ==================== -->

            <section class="product-content">

                <!-- Tìm kiếm sản phẩm -->
                <div class="product-search">

                    <label for="keyword">
                        Từ khóa tìm kiếm
                    </label>

                    <form class="search-form"
                          method="GET"
                          action="SanPham.php">

                        <input type="text"
                               id="keyword"
                               name="keyword"
                               value="<?php echo htmlspecialchars($keyword); ?>"
                               placeholder="Nhập tên sản phẩm...">

                        <button type="submit" id="search-button">

                            Tìm kiếm

                        </button>

                    </form>

                </div>


                <!-- Sắp xếp sản phẩm -->
                <div class="product-toolbar">

                    <form method="GET" action="SanPham.php">

                        <!-- Giữ lại các điều kiện hiện tại -->

                        <input type="hidden"
                               name="keyword"
                               value="<?php echo htmlspecialchars($keyword); ?>">

                        <input type="hidden"
                               name="categoryId"
                               value="<?php echo htmlspecialchars($categoryId); ?>">

                        <input type="hidden"
                               name="brand"
                               value="<?php echo htmlspecialchars($brand); ?>">

                        <input type="hidden"
                               name="minPrice"
                               value="<?php echo htmlspecialchars($minPrice); ?>">

                        <input type="hidden"
                               name="maxPrice"
                               value="<?php echo htmlspecialchars($maxPrice); ?>">

                        <label for="sort">
                            Sắp xếp theo:
                        </label>

                        <select id="sort"
                                name="sort"
                                onchange="this.form.submit()">

                            <option value=""
                                <?php if ($sort == "") echo "selected"; ?>>

                                Mặc định

                            </option>

                            <option value="name_asc"
                                <?php if ($sort == "name_asc") echo "selected"; ?>>

                                Tên sản phẩm: A - Z

                            </option>

                            <option value="name_desc"
                                <?php if ($sort == "name_desc") echo "selected"; ?>>

                                Tên sản phẩm: Z - A

                            </option>

                            <option value="price_asc"
                                <?php if ($sort == "price_asc") echo "selected"; ?>>

                                Giá: Thấp đến cao

                            </option>

                            <option value="price_desc"
                                <?php if ($sort == "price_desc") echo "selected"; ?>>

                                Giá: Cao đến thấp

                            </option>

                        </select>

                    </form>

                </div>


                <!-- Danh sách sản phẩm -->
                <div class="product-list" id="product-list">

                    <?php foreach ($products as $product): ?>

                        <div class="product-item">

                            <!-- Chuyển đến chi tiết sản phẩm -->
                            <a href="ChiTietSanPham.php?productId=<?php echo urlencode($product['productId']); ?>">

                                <!-- Hình ảnh sản phẩm -->
                                <div class="product-image">

                                    <img src="../<?php echo htmlspecialchars(techqnImage($product['imagePath'])); ?>"
                                         alt="<?php echo htmlspecialchars($product['productName']); ?>">

                                </div>

                                <!-- Tên sản phẩm -->
                                <h3>

                                    <?php echo htmlspecialchars($product['productName']); ?>

                                </h3>

                            </a>

                            <!-- Giá sản phẩm -->
                            <p class="product-price">

                                <?php echo number_format($product['price'], 0, ',', '.'); ?>đ

                            </p>

                            <!-- Các nút chức năng -->
                            <div class="product-buttons">

                                <?php if (!isset($_SESSION['accountId']) || ($_SESSION['role'] ?? '') == 'KHACHHANG'): ?>
                                <form method="POST">
                                    <input type="hidden" name="productId"
                                     value="<?= htmlspecialchars($product['productId']) ?>">

                                    <button type="submit"
                                    name="addToCart"
                                    class="add-cart">

                                    Thêm vào giỏ

                                    </button>
                                </form>
                                <form method="POST">
                                    <input type="hidden" name="productId"
                                           value="<?= htmlspecialchars($product['productId']) ?>">
                                    <button type="submit" name="buyNow" class="buy-now">
                                        Mua ngay
                                    </button>
                                </form>
                                <?php endif; ?>

                                </div>
                            </div>

                    <?php endforeach; ?>

                </div>


                <!-- Hiển thị thông báo lỗi -->
                <?php if ($error != ""): ?>

                    <p class="no-result">

                        <?php echo htmlspecialchars($error); ?>

                    </p>

                <?php elseif (count($products) == 0): ?>

                    <p id="no-result" class="no-result">

                        Không tìm thấy sản phẩm phù hợp.

                    </p>

                <?php endif; ?>


                <!-- ==================== PHÂN TRANG ==================== -->

                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <!-- Trang đầu tiên -->
                        <a href="<?php echo htmlspecialchars(getPageUrl(1, $filters)); ?>"
                           class="<?php if ($page == 1) echo 'disabled'; ?>">

                            Start

                        </a>


                        <!-- Trang trước -->
                        <?php if ($page > 1): ?>

                            <a href="<?php echo htmlspecialchars(getPageUrl($page - 1, $filters)); ?>">

                                &laquo;

                            </a>

                        <?php endif; ?>


                        <!-- Hiển thị các số trang -->
                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

                            <a href="<?php echo htmlspecialchars(getPageUrl($i, $filters)); ?>"
                               class="<?php if ($page == $i) echo 'active'; ?>">

                                <?php echo $i; ?>

                            </a>

                        <?php endfor; ?>


                        <!-- Trang tiếp theo -->
                        <?php if ($page < $totalPages): ?>

                            <a href="<?php echo htmlspecialchars(getPageUrl($page + 1, $filters)); ?>">

                                &raquo;

                            </a>

                        <?php endif; ?>


                        <!-- Trang cuối cùng -->
                        <a href="<?php echo htmlspecialchars(getPageUrl($totalPages, $filters)); ?>"
                           class="<?php if ($page == $totalPages) echo 'disabled'; ?>">

                            End

                        </a>

                    </div>

                <?php endif; ?>

            </section>

        </div>

    </main>

    <?php include __DIR__ . '/Bottom.php'; ?>

</body>

</html>