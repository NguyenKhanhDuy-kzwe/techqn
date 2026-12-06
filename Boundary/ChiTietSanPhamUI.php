<?php
declare(strict_types=1);

final class ChiTietSanPhamUI
{
    public function __construct(private PDO $db)
    {
    }

    public function selectProductDetail(string $productId): void
    {
        $controller = new SanPhamController($this->db);
        $user = Auth::current($this->db);

        $product = $controller->hienThiProductDetail($productId);
        if (!$product) {
            http_response_code(404);
            echo 'Không tìm thấy sản phẩm';
            return;
        }

        $specs = $controller->getSpecs($productId);
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::verify();
            $action = (string)($_POST['action'] ?? '');

            try {
                if ($action === 'review') {
                    (new DanhGiaController($this->db))->addReview(
                        $productId,
                        (string)($_POST['comment'] ?? ''),
                        (int)($_POST['rating'] ?? 0)
                    );
                    Auth::redirect('detail&id=' . urlencode($productId));
                }

                if ($action === 'deleteReview') {
                    (new DanhGiaController($this->db))->xuLyXoaDanhGia((int)($_POST['reviewId'] ?? 0));
                    Auth::redirect('detail&id=' . urlencode($productId));
                }

                if (in_array($action, ['buy', 'cart'], true) && !$user) {
                    $_SESSION['notice'] = 'Vui lòng đăng nhập tài khoản khách hàng để mua hàng hoặc thêm vào giỏ.';
                    Auth::redirect('login');
                }

                if ($action === 'buy') {
                    $account = Auth::requirePermission($this->db, 'customer');
                    $qty = (int)($_POST['quantity'] ?? 0);
                    if ($qty < 1 || $qty > (int)$product['stockQuantity']) {
                        throw new DomainException('Số lượng không hợp lệ hoặc vượt quá tồn kho.');
                    }
                    $_SESSION['directBuy'] = [
                        'accountId' => (int)$account['accountId'],
                        'productId' => $productId,
                        'quantity'  => $qty,
                    ];
                    Auth::redirect('checkout&mode=buy');
                }

                $this->selectAddToCart($productId, (int)($_POST['quantity'] ?? 0));
                Auth::redirect('cart');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }

        $reviews = (new Review($this->db))->getReviewByProduct($productId);
        $cid = ($user['permission'] ?? '') === 'customer'
            ? (int)((new Customer($this->db))->getCustomer((int)$user['accountId'])['customerId'] ?? 0)
            : 0;

        $screen = 'detail';
        require __DIR__ . '/../Views/shop.php';
    }

    public function selectAddToCart(string $productId, int $quantity): void
    {
        (new GioHangController($this->db))->addToCart($productId, $quantity);
    }
}
