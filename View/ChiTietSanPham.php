<?php
require_once __DIR__ . "/../Config/AssetPath.php";

session_start();

require_once __DIR__ . '/../Boundary/ChiTietSanPhamUI.php';

$ui = new ChiTietSanPhamUI();

// Lấy mã sản phẩm
$productId = $_GET['productId'] ?? '';

if (!is_string($productId) || $productId == "")
{
    exit("Mã sản phẩm không hợp lệ.");
}

// Lấy chi tiết sản phẩm
$data = $ui->selectProductDetail($productId);

if (!$data)
{
    exit("Không thể tải sản phẩm.");
}

// Lấy thông tin sản phẩm
$product = $data['product'];
$specification = $data['specification'];
$reviews = $data['reviews'];

// Kiểm tra khách hàng đăng nhập
$isCustomer = $ui->selectDanhGia();
$customerId = $_SESSION['customerId'] ?? null;

$message = "";

// Tạo token bảo vệ biểu mẫu
if (empty($_SESSION['detailToken']))
{
    $_SESSION['detailToken'] = bin2hex(random_bytes(32));
}

// Xử lý các thao tác của khách hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $token = $_POST['token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['detailToken'], $token))
    {
        exit("Yêu cầu không hợp lệ.");
    }

    $action = $_POST['action'] ?? '';
    if ($action == 'buyNow')
    {
        $message = $ui->selectMuaNgay($productId, $_POST['quantity'] ?? 0);
    }

    if (!$isCustomer && $action != 'cart' && $action != 'buyNow')
    {
        if (isset($_SESSION['accountId']))
        {
            http_response_code(403);
            exit("Chỉ khách hàng được đánh giá. Bạn vẫn đang đăng nhập.");
        }
        header("Location: DangNhap.php");
        exit();
    }

    $action = $_POST['action'] ?? '';

    // Thêm vào giỏ hàng
    if ($action == 'cart')
    {
        $quantity = $_POST['quantity'] ?? 0;

        $result = $ui->selectAddToCart($productId, $quantity);

        if ($result === true)
        {
            $_SESSION['cartSuccess'] = "Đã thêm sản phẩm vào giỏ hàng.";
            header("Location: GioHang.php");
            exit();
        }
        else
        {
            $message = $result;
        }
    }

    // Thêm đánh giá
    if ($action == 'review')
    {
        $comment = $_POST['comment'] ?? '';
        $rating = $_POST['rating'] ?? 0;

        $result = $ui->danhGia($productId, $comment, $rating);

        if ($result === true)
        {
            header("Location: ChiTietSanPham.php?productId="
                   . urlencode($productId) . "#reviews");
            exit();
        }
        else
        {
            $message = $result;
        }
    }

    // Xóa đánh giá
    if ($action == 'delete')
    {
        $reviewId = filter_input(
            INPUT_POST, 'reviewId', FILTER_VALIDATE_INT
        );

        if ($reviewId > 0)
        {
            $ui->selectXoaDanhGia($reviewId);

            $result = $ui->confirmXoa();

            if ($result === true)
            {
                header("Location: ChiTietSanPham.php?productId="
                       . urlencode($productId) . "#reviews");
                exit();
            }
            else
            {
                $message = $result;
            }
        }
    }
}

// Thống kê đánh giá
$ratingCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

$totalStars = 0;
$count = 0;

foreach ($reviews as $review)
{
    $rating = (int)$review['rating'];

    if ($rating >= 1 && $rating <= 5)
    {
        $ratingCounts[$rating]++;
        $totalStars += $rating;
        $count++;
    }
}

// Tính điểm đánh giá trung bình
$avg = 0;

if ($count > 0)
{
    $avg = $totalStars / $count;
}

// Chống XSS khi hiển thị dữ liệu
function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= h($product['productName']) ?> | TechQN</title>

    <link rel="stylesheet" href="../Public/CSS/Header.css">
    <link rel="stylesheet" href="../Public/CSS/Bottom.css">
    <link rel="stylesheet" href="../Public/CSS/ChiTietSanPham.css">
</head>

<body>

    <?php require __DIR__ . '/Header.php'; ?>

    <main class="detail-page">

        <!-- Đường dẫn điều hướng -->
        <div class="detail-crumb">

            <a href="../Index.php">Trang chủ</a> /

            <a href="SanPham.php">Sản phẩm</a> /

            <?= h($product['productName']) ?>

        </div>

        <!-- Thông báo -->
        <?php if ($message != ""): ?>

            <p class="detail-notice">
                <?= h($message) ?>
            </p>

        <?php endif; ?>


        <!-- THÔNG TIN SẢN PHẨM -->

        <section class="detail-card detail-hero">

            <!-- Ảnh sản phẩm -->
            <div class="detail-photo">

                <img src="../<?= h(techqnImage($product['imagePath'])) ?>"
                     alt="<?= h($product['productName']) ?>">

            </div>

            <!-- Thông tin sản phẩm -->
            <div class="detail-info">

                <span class="detail-brand">
                    <?= h($product['brand']) ?>
                </span>

                <h1>
                    <?= h($product['productName']) ?>
                </h1>

                <p>
                    Mã sản phẩm: <?= h($productId) ?>
                </p>

                <a href="#reviews" class="detail-stars">

                    ★ <?= number_format($avg, 1) ?>/5

                    (<?= $count ?> đánh giá)

                </a>

                <p class="detail-price">

                    <?= number_format($product['price'], 0, ',', '.') ?> đ

                </p>

                <p>
                    Trạng thái: <?= h($product['status']) ?>
                </p>

                <p>
                    Tồn kho: <?= h($product['stockQuantity']) ?>
                </p>

                <p class="detail-description">

                    <?= nl2br(h($product['description'])) ?>

                </p>

                <!-- Thêm vào giỏ hàng -->
                <?php if (!isset($_SESSION['accountId']) || $isCustomer): ?>
                <form method="POST" class="detail-purchase">

                    <input type="hidden"
                           name="token"
                           value="<?= h($_SESSION['detailToken']) ?>">

                    <label>
                        Số lượng:

                        <input type="number"
                               name="quantity"
                               min="1"
                               value="1"
                               required>
                    </label>

                    <button type="submit"
                            name="action"
                            value="cart"
                            class="detail-primary">

                        Thêm vào giỏ hàng

                    </button>

                    <button type="submit" name="action" value="buyNow">
                        Mua ngay
                    </button>

                </form>
                <?php endif; ?>

            </div>

        </section>


        <!-- THÔNG SỐ KỸ THUẬT -->

        <section class="detail-card">

            <h2>Thông số kỹ thuật</h2>

            <table class="detail-spec">

                <?php foreach ($specification as $spec): ?>

                    <tr>

                        <th>
                            <?= h($spec['specificationName']) ?>
                        </th>

                        <td>
                            <?= h($spec['specificationValue']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

            <?php if (empty($specification)): ?>

                <p>Chưa có thông số kỹ thuật.</p>

            <?php endif; ?>

        </section>


        <!-- ĐÁNH GIÁ SẢN PHẨM -->

        <section class="detail-card" id="reviews">

            <h2>Đánh giá sản phẩm</h2>

            <!-- Tổng hợp đánh giá -->
            <div class="detail-summary">

                <!-- Điểm trung bình -->
                <div class="detail-score">

                    <strong>
                        <?= number_format($avg, 1) ?>
                    </strong>

                    / 5

                    <div class="detail-stars">

                        <?php for ($i = 1; $i <= 5; $i++): ?>

                            <?php if ($i <= round($avg)): ?>

                                ★

                            <?php else: ?>

                                ☆

                            <?php endif; ?>

                        <?php endfor; ?>

                    </div>

                    <p><?= $count ?> lượt đánh giá</p>

                </div>

                <!-- Thống kê từng mức sao -->
                <div class="detail-bars">

                    <?php for ($i = 5; $i >= 1; $i--): ?>

                        <?php

                            $percent = 0;

                            if ($count > 0)
                            {
                                $percent = round(
                                    $ratingCounts[$i] / $count * 100
                                );
                            }

                        ?>

                        <div>

                            <span><?= $i ?> ★</span>

                            <progress max="100"
                                      value="<?= $percent ?>">
                            </progress>

                            <span>
                                <?= $percent ?>%
                                (<?= $ratingCounts[$i] ?>)
                            </span>

                        </div>

                    <?php endfor; ?>

                </div>

            </div>


            <!-- FORM VIẾT ĐÁNH GIÁ -->

            <?php if ($isCustomer): ?>

                <form method="POST" class="detail-reviewform">

                    <h3>Viết đánh giá của bạn</h3>

                    <input type="hidden"
                           name="token"
                           value="<?= h($_SESSION['detailToken']) ?>">

                    <!-- Chọn số sao -->
                    <div class="detail-rating">

                        <?php for ($i = 5; $i >= 1; $i--): ?>

                            <input type="radio"
                                   name="rating"
                                   id="detail-star<?= $i ?>"
                                   value="<?= $i ?>"
                                   required>

                            <label for="detail-star<?= $i ?>">
                                ★
                            </label>

                        <?php endfor; ?>

                    </div>

                    <textarea name="comment"
                              placeholder="Nhập nội dung đánh giá..."
                              required></textarea>

                    <button type="submit"
                            name="action"
                            value="review"
                            class="detail-primary">

                        Gửi đánh giá

                    </button>

                    <p class="detail-muted">

                        Chỉ khách hàng đã mua và nhận sản phẩm
                        mới được đánh giá.

                    </p>

                </form>

            <?php else: ?>

                <p>
                    <?php if (isset($_SESSION['accountId'])): ?>
                        Chức năng đánh giá dành cho khách hàng đã mua sản phẩm.
                    <?php else: ?>
                        Vui lòng <a href="DangNhap.php">đăng nhập</a> tài khoản khách hàng để đánh giá.
                    <?php endif; ?>
                </p>

            <?php endif; ?>


            <!-- DANH SÁCH ĐÁNH GIÁ -->

            <h3>Nhận xét của khách hàng</h3>

            <?php if (empty($reviews)): ?>

                <p>Chưa có đánh giá nào.</p>

            <?php endif; ?>

            <?php foreach ($reviews as $review): ?>

                <article class="detail-review">

                    <!-- Avatar người đánh giá -->
                    <div class="detail-avatar">

                        <img src="../Public/images/icons/user.svg"
                             alt="Avatar"
                             width="48"
                             height="48">

                    </div>

                    <div class="detail-reviewbody">

                        <!-- Họ tên khách hàng -->
                        <strong>

                            <?= h($review['lastName']) ?>

                            <?= h($review['firstName']) ?>

                        </strong>

                        <!-- Hiển thị số sao -->
                        <div class="detail-stars">

                            <?php for ($i = 1; $i <= 5; $i++): ?>

                                <?php if ($i <= $review['rating']): ?>

                                    ★

                                <?php else: ?>

                                    ☆

                                <?php endif; ?>

                            <?php endfor; ?>

                        </div>

                        <!-- Nội dung đánh giá -->
                        <p>

                            <?= nl2br(h($review['comment'])) ?>

                        </p>

                        <!-- Chỉ chủ đánh giá mới thấy nút xóa -->
                        <?php if ($isCustomer &&
                                  $customerId == $review['customerId']): ?>

                            <form method="POST"
                                  data-confirm="Bạn có muốn xóa đánh giá này không?">

                                <input type="hidden"
                                       name="token"
                                       value="<?= h($_SESSION['detailToken']) ?>">

                                <input type="hidden"
                                       name="reviewId"
                                       value="<?= h($review['reviewId']) ?>">

                                <button type="submit"
                                        name="action"
                                        value="delete"
                                        class="detail-delete">

                                    Xóa đánh giá

                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </section>

    </main>

    <?php require __DIR__ . '/Bottom.php'; ?>

</body>

</html>