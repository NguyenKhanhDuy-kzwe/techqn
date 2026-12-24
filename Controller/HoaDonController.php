<?php

require_once __DIR__ . '/../Model/Order.php';
require_once __DIR__ . '/../Model/OrderItem.php';
require_once __DIR__ . '/../Model/Payment.php';
require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/Customer.php';
require_once __DIR__ . '/../Model/Warranty.php';

class HoaDonController
{
    private $conn;
    private $orderModel;
    private $orderItemModel;
    private $paymentModel;
    private $productModel;
    private $customerModel;
    private $warrantyModel;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
        $this->orderModel = new Order($this->conn);
        $this->orderItemModel = new OrderItem($this->conn);
        $this->paymentModel = new Payment($this->conn);
        $this->productModel = new Product($this->conn);
        $this->customerModel = new Customer($this->conn);
        $this->warrantyModel = new Warranty($this->conn);
    }

    public function showListOrder()
    {
        $orders = $this->orderModel->getOrder();
        foreach ($orders as $index => $order)
        {
            $orders[$index]['payment'] = $this->paymentModel->getPayment($order['orderId']);
        }
        return $orders;
    }

    public function searchOrder($orderId)
    {
        if (!filter_var($orderId, FILTER_VALIDATE_INT) || $orderId <= 0)
        {
            return null;
        }
        $order = $this->orderModel->getOrderDetail($orderId);
        if (!$order)
        {
            return null;
        }
        $order['payment'] = $this->paymentModel->getPayment($orderId);
        return $order;
    }

    public function viewPaymentInfo($orderId)
    {
        return $this->searchOrder($orderId);
    }

    public function xuLyCapNhatThanhToan($orderId, $paymentStatus)
    {
        if (!in_array($paymentStatus, ['Đã thanh toán', 'Chưa thanh toán'], true))
        {
            return false;
        }
        $this->conn->begin_transaction();
        try
        {
            $order = $this->orderModel->lockOrder($orderId);
            if (!$order || $order['order_status'] == 'Đã hủy')
            {
                $this->conn->rollback();
                return false;
            }
            $payment = $this->paymentModel->getPayment($orderId);
            if (!$payment)
            {
                // Đơn hàng cũ trước khi bổ sung bảng thanh toán vào luồng đặt hàng.
                $this->paymentModel->createPayment($orderId);
                $payment = $this->paymentModel->getPayment($orderId);
            }
            if ($payment['paymentStatus'] == 'Đã thanh toán')
            {
                $this->conn->rollback();
                return $paymentStatus == 'Đã thanh toán';
            }
            if ($paymentStatus == 'Đã thanh toán' &&
                !in_array($order['order_status'], ['Đã giao', 'Hoàn thành'], true))
            {
                $this->conn->rollback();
                return false;
            }
            $this->paymentModel->putPaymentStatus($orderId, $paymentStatus);
            if ($paymentStatus == 'Đã thanh toán')
            {
                $payment = $this->paymentModel->getPayment($orderId);
                $startDate = substr($payment['paymentDate'], 0, 10);
                $endDate = date('Y-m-d', strtotime($startDate . ' +1 year'));
                foreach ($this->orderItemModel->getOrderItem($orderId) as $item)
                {
                    if (!$this->warrantyModel->getWarranty($orderId, $item['productId']))
                    {
                        $this->warrantyModel->createWarranty($orderId, $item['productId'], $startDate, $endDate);
                    }
                }
                $this->orderModel->putOrderStatus($orderId, 'Hoàn thành');
            }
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

    public function updatePaymentStatus($orderId, $paymentStatus)
    {
        return $this->xuLyCapNhatThanhToan($orderId, $paymentStatus);
    }

    public function viewHoaDonDetail($orderId)
    {
        $order = $this->searchOrder($orderId);
        if (!$order)
        {
            return null;
        }
        $customer = $this->customerModel->getCustomer($order['customerId']);
        $items = $this->orderItemModel->getOrderItem($orderId);
        foreach ($items as $index => $item)
        {
            $product = $this->productModel->getProductDetail($item['productId']);
            $items[$index]['productName'] = $product['productName'] ?? $item['productId'];
        }
        return ['order' => $order, 'customer' => $customer, 'items' => $items, 'payment' => $order['payment']];
    }
}
