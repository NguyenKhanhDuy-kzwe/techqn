<?php

require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/ShoppingCart.php';
require_once __DIR__ . '/../Model/ShoppingCartItem.php';

class GioHangController
{
    private $productModel;
    private $shoppingCartModel;
    private $shoppingCartItemModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->shoppingCartModel = new ShoppingCart();
        $this->shoppingCartItemModel = new ShoppingCartItem();
    }

    // Thêm sản phẩm vào giỏ hàng
    public function addToCart($productId, $quantity)
    {
        try
        {
            // Kiểm tra đăng nhập
            if (isset($_SESSION['accountId']) &&
                ($_SESSION['role'] ?? '') != 'KHACHHANG')
            {
                return "Chức năng giỏ hàng dành cho khách hàng. Bạn vẫn đang đăng nhập.";
            }

            $accountId = $_SESSION['accountId'] ?? null;

            // Kiểm tra số lượng hợp lệ
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

            if ($quantity === false || $quantity <= 0)
            {
                return "Số lượng không hợp lệ.";
            }

            // Kiểm tra sản phẩm có tồn tại không
            $product = $this->productModel->getProductDetail($productId);

            if (!$product)
            {
                return "Sản phẩm không tồn tại.";
            }

            if ($accountId === null) {
                $newQuantity = ($_SESSION['guestCart'][$productId] ?? 0) + $quantity;
                if ($newQuantity > $product['stockQuantity']) return "Số lượng vượt tồn kho.";
                $_SESSION['guestCart'][$productId] = $newQuantity;
                return true;
            }
            // Lấy giỏ hàng của tài khoản
            $cart = $this->shoppingCartModel->getShoppingCart($accountId);

            // Nếu chưa có giỏ hàng thì tạo mới
            if (!$cart)
            {
                $cartId = $this->shoppingCartModel->createShoppingCart($accountId);

                if (!$cartId)
                {
                    return "Không thể tạo giỏ hàng.";
                }
            }
            else
            {
                $cartId = $cart['cartId'];
            }

            $current = 0;
            foreach ($this->shoppingCartItemModel->getShoppingCartItem($cartId) as $item) {
                if ($item['productId'] == $productId) $current = $item['quantity'];
            }
            if ($current + $quantity > $product['stockQuantity']) return "Số lượng vượt tồn kho.";
            // Thêm sản phẩm vào giỏ hàng
            $result = $this->shoppingCartItemModel->createShoppingCartItem(
                $cartId,
                $productId,
                $quantity
            );

            if ($result)
            {
                return true;
            }

            return "Thêm giỏ hàng thất bại.";
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return "Lỗi xử lý giỏ hàng.";
        }
    }

    // Xem giỏ hàng của tài khoản
    public function viewCart($accountId)
    {
        try
        {
            if (!isset($_SESSION['accountId']) && $accountId === null) {
                $items = []; $total = 0;
                foreach ($_SESSION['guestCart'] ?? [] as $id => $quantity) {
                    $product = $this->productModel->getProductDetail($id);
                    if (!$product) continue;
                    $subtotal = $product['price'] * $quantity;
                    $items[] = ['product'=>$product, 'quantity'=>$quantity, 'subtotal'=>$subtotal];
                    $total += $subtotal;
                }
                return ['items'=>$items, 'total'=>$total];
            }
            // Kiểm tra quyền xem giỏ hàng
            if (!isset($_SESSION['accountId']) ||
                $_SESSION['accountId'] != $accountId ||
                ($_SESSION['role'] ?? '') != 'KHACHHANG')
            {
                return false;
            }

            // Lấy giỏ hàng của tài khoản
            $cart = $this->shoppingCartModel->getShoppingCart($accountId);

            // Danh sách sản phẩm và tổng tiền
            $items = [];
            $total = 0;

            // Nếu chưa có giỏ hàng
            if (!$cart)
            {
                return [
                    'items' => $items,
                    'total' => $total
                ];
            }

            // Lấy danh sách mặt hàng trong giỏ hàng
            $cartItems = $this->shoppingCartItemModel->getShoppingCartItem(
                $cart['cartId']
            );

            // Lấy thông tin từng sản phẩm
            foreach ($cartItems as $cartItem)
            {
                $product = $this->productModel->getProductDetail(
                    $cartItem['productId']
                );

                if ($product)
                {
                    $quantity = $cartItem['quantity'];

                    // Tính thành tiền của sản phẩm
                    $subtotal = $product['price'] * $quantity;

                    // Thêm thông tin vào danh sách
                    $items[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal
                    ];

                    // Tính tổng tiền giỏ hàng
                    $total += $subtotal;
                }
            }

            // Trả về thông tin giỏ hàng
            return [
                'items' => $items,
                'total' => $total
            ];
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }
    public function updateCart($productId, $change)
    {
        if (!in_array($change, [-1, 0, 1], true)) return "Thao tác không hợp lệ.";
        $accountId = $_SESSION['accountId'] ?? null;
        $data = $this->viewCart($accountId);
        if ($data === false) return "Không thể cập nhật giỏ hàng.";
        foreach ($data['items'] as $item) {
            if ($item['product']['productId'] != $productId) continue;
            $quantity = $change === 0 ? 0 : $item['quantity'] + $change;
            if ($change > 0 && $quantity > $item['product']['stockQuantity']) return "Số lượng vượt tồn kho.";
            if ($accountId === null) {
                if ($quantity <= 0) unset($_SESSION['guestCart'][$productId]);
                else $_SESSION['guestCart'][$productId] = $quantity;
                return true;
            }
            $cart = $this->shoppingCartModel->getShoppingCart($accountId);
            $ok = $quantity <= 0 ? $this->shoppingCartItemModel->deleteShoppingCartItem($cart['cartId'], $productId) : $this->shoppingCartItemModel->updateShoppingCartItem($cart['cartId'], $productId, $quantity);
            return $ok ? true : "Không thể cập nhật giỏ hàng.";
        }
        return "Không tìm thấy sản phẩm trong giỏ hàng.";
    }
}
?>