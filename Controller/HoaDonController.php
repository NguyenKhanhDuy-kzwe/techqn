<?php

require_once __DIR__ . '/../Model/Order.php';
require_once __DIR__ . '/../Model/OrderItem.php';
require_once __DIR__ . '/../Model/Payment.php';

class HoaDonController
{
    private $orderModel;
    private $orderItemModel;
    private $paymentModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->paymentModel = new Payment();
    }

    // Tra cứu đơn hàng
    public function searchOrder($orderId)
    {
        $orderId = trim($orderId);

        $orders = $this->orderModel->getOrder($orderId);

        return $orders;
    }

    // Xem thông tin thanh toán
    public function viewPaymentInfo($orderId)
    {
        $order = $this->orderModel->getOrderDetail($orderId);

        return $order;
    }

    // Cập nhật trạng thái thanh toán
    public function updatePaymentStatus($orderId, $paymentStatus)
    {
        if ($orderId == "") {
            return false;
        }

        if ($paymentStatus != "Đã thanh toán" &&
            $paymentStatus != "Chưa thanh toán") {
            return false;
        }

        $result = $this->paymentModel->putPaymentStatus(
            $orderId,
            $paymentStatus
        );

        return $result;
    }

    // Xem chi tiết hóa đơn
    public function viewHoaDonDetail($orderId)
    {
        // Lấy thông tin đơn hàng
        $order = $this->orderModel->getOrderDetail($orderId);

        if (!$order) {
            return array(
                'order' => $order,
                'items' => array()
            );
        }

        // Lấy danh sách sản phẩm trong đơn hàng
        $items = $this->orderItemModel->getOrderItem($orderId);

        // Trả về thông tin chi tiết hóa đơn
        return array(
            'order' => $order,
            'items' => $items
        );
    }
}
