<?php

require_once __DIR__ . '/../Config/Database.php';
require_once __DIR__ . '/../Model/Order.php';
require_once __DIR__ . '/../Model/OrderItem.php';
require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/ShippingInfo.php';
require_once __DIR__ . '/../Model/ShoppingCart.php';
require_once __DIR__ . '/../Model/ShoppingCartItem.php';
require_once __DIR__ . '/../Model/Customer.php';
require_once __DIR__ . '/../Model/Payment.php';

class DonHangController
{
    private $conn;
    private $orderModel;
    private $itemModel;
    private $productModel;
    private $shippingModel;
    private $cartModel;
    private $cartItemModel;
    private $customerModel;
    private $paymentModel;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();

        $this->orderModel = new Order($this->conn);
        $this->itemModel = new OrderItem($this->conn);
        $this->productModel = new Product($this->conn);
        $this->shippingModel = new ShippingInfo($this->conn);
        $this->cartModel = new ShoppingCart();
        $this->cartItemModel = new ShoppingCartItem($this->conn);
        $this->customerModel = new Customer($this->conn);
        $this->paymentModel = new Payment($this->conn);
    }

    // Chuẩn bị một sản phẩm theo đúng cấu trúc mà View/DatHang.php sử dụng.
    public function getMuaNgay($productId, $quantity)
    {
        $product = $this->productModel->getProductDetail($productId);
        if (!$product || $quantity < 1)
        {
            return [];
        }

        $total = $product['price'] * $quantity;
        $item = [
            'productId' => $product['productId'],
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $total
        ];
        return ['items' => [$item], 'total' => $total];
    }

    // 1. Xử lý đặt hàng
    public function xuLyDatHang($shippingData, $items, $muaNgay = false)
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['accountId']) ||
            ($_SESSION['role'] ?? '') != 'KHACHHANG')
        {
            return [
                'success' => false,
                'message' => 'Vui lòng đăng nhập để đặt hàng.'
            ];
        }

        $accountId = $_SESSION['accountId'];

        // Lấy thông tin khách hàng
        $customer = $this->customerModel->getCustomerByAccountId($accountId);

        if (!$customer)
        {
            return [
                'success' => false,
                'message' => 'Không tìm thấy khách hàng.'
            ];
        }

        $customerId = $customer['customerId'];

        // Kiểm tra thông tin giao hàng
        $requiredFields = [
            'receiverName',
            'receiverPhone',
            'receiverEmail',
            'province',
            'city',
            'ward',
            'houseNumber'
        ];

        foreach ($requiredFields as $field)
        {
            if (empty(trim($shippingData[$field] ?? '')))
            {
                return [
                    'success' => false,
                    'message' => 'Vui lòng nhập đầy đủ thông tin giao hàng.'
                ];
            }
        }

        // Kiểm tra email
        if (!filter_var(
            $shippingData['receiverEmail'],
            FILTER_VALIDATE_EMAIL
        ))
        {
            return [
                'success' => false,
                'message' => 'Email không hợp lệ.'
            ];
        }

        if (!$muaNgay)
        {
            // Lấy giỏ hàng của khách hàng
            $cart = $this->cartModel->getShoppingCart($accountId);

            if (!$cart)
            {
                return [
                    'success' => false,
                    'message' => 'Không tìm thấy giỏ hàng.'
                ];
            }

            $cartId = $cart['cartId'];
        }

        // Bắt đầu transaction
        $this->conn->begin_transaction();

        try
        {
            if (!$muaNgay)
            {
                // Lấy lại giỏ hàng từ database
                $items = $this->cartItemModel
                              ->getShoppingCartItem($cartId);
            }

            if (empty($items))
            {
                throw new Exception('Giỏ hàng đang trống.');
            }

            $total = 0;
            $shippingFee = 0;
            $orderItems = [];

            // Kiểm tra sản phẩm và tồn kho
            foreach ($items as $item)
            {
                $productId = $item['productId'];
                $quantity = (int)$item['quantity'];

                $product = $this->productModel
                                ->getProductForUpdate($productId);

                if (!$product)
                {
                    throw new Exception(
                        'Sản phẩm không tồn tại.'
                    );
                }

                if ($quantity <= 0)
                {
                    throw new Exception(
                        'Số lượng sản phẩm không hợp lệ.'
                    );
                }

                if ($quantity > $product['stockQuantity'])
                {
                    throw new Exception(
                        $product['productName'] .
                        ' không đủ số lượng tồn kho.'
                    );
                }

                $unitPrice = $product['price'];

                $total += $unitPrice * $quantity;

                $orderItems[] = [
                    'productId' => $productId,
                    'quantity' => $quantity,
                    'unitPrice' => $unitPrice,
                    'stockQuantity' => $product['stockQuantity']
                ];
            }

            $totalPayment = $total + $shippingFee;

            // Tạo đơn hàng
            $orderId = $this->orderModel->createOrder(
                $customerId,
                $shippingFee,
                $totalPayment,
                'Chờ xác nhận'
            );

            if (!$orderId)
            {
                throw new Exception('Không thể tạo đơn hàng.');
            }

            // Tạo bản ghi COD chưa thanh toán.
            $this->paymentModel->createPayment($orderId);

            // Tạo chi tiết đơn hàng
            foreach ($orderItems as $item)
            {
                $result = $this->itemModel->createOrderItem(
                    $orderId,
                    $item['productId'],
                    $item['quantity'],
                    $item['unitPrice']
                );

                if (!$result)
                {
                    throw new Exception(
                        'Không thể tạo chi tiết đơn hàng.'
                    );
                }
            }

            // Lưu thông tin giao hàng
            $result = $this->shippingModel->createShippingInfo(
                $orderId,
                $shippingData
            );

            if (!$result)
            {
                throw new Exception(
                    'Không thể lưu thông tin giao hàng.'
                );
            }

            // Cập nhật số lượng tồn kho
            foreach ($orderItems as $item)
            {
                $newStock = $item['stockQuantity']
                            - $item['quantity'];

                $result = $this->productModel->putProduct(
                    $item['productId'],
                    $newStock
                );

                if (!$result)
                {
                    throw new Exception(
                        'Không thể cập nhật tồn kho.'
                    );
                }
            }

            if (!$muaNgay)
            {
                // Xóa sản phẩm khỏi giỏ hàng
                $result = $this->cartItemModel
                               ->clearShoppingCartItem($cartId);

                if (!$result)
                {
                    throw new Exception(
                        'Không thể cập nhật giỏ hàng.'
                    );
                }
            }

            // Xác nhận lưu dữ liệu
            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Đặt hàng thành công!',
                'orderId' => $orderId
            ];
        }
        catch (Throwable $e)
        {
            // Hủy toàn bộ thay đổi nếu xảy ra lỗi
            $this->conn->rollback();

            if ($e instanceof Exception &&
                !($e instanceof mysqli_sql_exception))
            {
                $message = $e->getMessage();
            }
            else
            {
                $message = 'Đặt hàng thất bại. Vui lòng thử lại.';
            }

            return [
                'success' => false,
                'message' => $message
            ];
        }
    }

    // 2. Hiển thị danh sách đơn hàng
    public function showListOrder()
    {
        return $this->orderModel->getOrder();
    }

    // 3. Tìm kiếm đơn hàng
    public function searchOrder($orderId)
    {
        return $this->orderModel->getOrderDetail($orderId);
    }

    // 4. Xem chi tiết đơn hàng
    public function viewOrderDetail($orderId)
    {
        $order = $this->orderModel->getOrderDetail($orderId);

        if (!$order)
        {
            return null;
        }

        $order['customer'] = $this->customerModel->getCustomer($order['customerId']);

        $shipping = $this->shippingModel
                         ->getShippingInfo($orderId);

        if ($shipping)
        {
            $order = array_merge($order, $shipping);
        }

        $items = $this->itemModel->getOrderItem($orderId);

        foreach ($items as $index => $item)
        {
            $product = $this->productModel
                            ->getProductDetail($item['productId']);

            $items[$index]['productName'] =
                $product['productName'] ?? 'Sản phẩm không tồn tại';
        }

        return [
            'order' => $order,
            'items' => $items
        ];
    }

    // 5. Xác nhận đơn hàng
    public function xuLyXacNhanDonHang($orderId)
    {
        return $this->xuLyCapNhatTrangThai(
            $orderId,
            'Đang xử lý'
        );
    }

    // 6. Cập nhật trạng thái đơn hàng
    public function xuLyCapNhatTrangThai($orderId, $newStatus)
    {
        $this->conn->begin_transaction();
        try
        {
            $order = $this->orderModel->lockOrder($orderId);
            $next = [
                'Chờ xác nhận' => ['Đang xử lý', 'Đã hủy'],
                'Đang xử lý' => ['Đang giao hàng', 'Đã hủy'],
                'Đang giao hàng' => ['Đã giao', 'Đã hủy']
            ];
            if (!$order || !in_array($newStatus, $next[$order['order_status']] ?? [], true))
            {
                $this->conn->rollback();
                return false;
            }
            $payment = $this->paymentModel->getPayment($orderId);
            if ($newStatus == 'Đã hủy')
            {
                if (($payment['paymentStatus'] ?? '') == 'Đã thanh toán')
                {
                    $this->conn->rollback();
                    return false;
                }
                // Hoàn lại tồn kho đã trừ lúc đặt hàng, chỉ thực hiện một lần.
                foreach ($this->itemModel->getOrderItem($orderId) as $item)
                {
                    $product = $this->productModel->getProductForUpdate($item['productId']);
                    $this->productModel->putProduct($item['productId'], $product['stockQuantity'] + $item['quantity']);
                }
            }
            $this->orderModel->putOrderStatus($orderId, $newStatus);
            $this->orderModel->assignEmployee($orderId, $_SESSION['employeeId']);
            $this->conn->commit();
            return true;
        }
        catch (mysqli_sql_exception $e)
        {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }

    // 7. Thống kê hoạt động
    public function tinhThongKeHoatDong($fromDate, $toDate)
    {
        $orders = $this->orderModel->getOrderByDate(
            $fromDate,
            $toDate
        );

        $rows = [];

        foreach ($orders as $order)
        {
            $items = $this->itemModel
                          ->getOrderItem($order['orderId']);

            foreach ($items as $item)
            {
                $product = $this->productModel
                                ->getProductDetail(
                                    $item['productId']
                                );

                $rows[] = [
                    'orderId' => $order['orderId'],
                    'createdAt' => $order['createdAt'],
                    'status' => $order['order_status'],
                    'productName' => $product['productName'] ?? '',
                    'categoryId' => $product['categoryId'] ?? null,
                    'quantity' => $item['quantity'],
                    'amount' => $item['quantity'] * $item['unitPrice']
                ];
            }
        }

        return $rows;
    }

    // Chỉ xem lịch sử của khách hàng đang đăng nhập.
    public function getListOrder($customerId)
    {
        if (($_SESSION['role'] ?? '') != 'KHACHHANG' || ($_SESSION['customerId'] ?? 0) != $customerId)
        {
            return [];
        }
        return $this->orderModel->getOrderByCustomer($customerId);
    }

    public function viewOrderStatus($orderId)
    {
        if (($_SESSION['role'] ?? '') != 'KHACHHANG' || !isset($_SESSION['customerId']))
        {
            return null;
        }
        $status = $this->orderModel->getOrderStatus($orderId, $_SESSION['customerId']);
        if (!$status)
        {
            return null;
        }
        return $this->viewOrderDetail($orderId);
    }
}
