<?php

require_once __DIR__ . '/../Controller/HoaDonController.php';

class QuanLyHoaDonUI
{
    private $hoaDonController;

    public function __construct()
    {
        $this->hoaDonController = new HoaDonController();
    }

    // Chọn chức năng tra cứu đơn hàng
    public function selectTraCuuDonHang()
    {
        header("Location: QuanLyHoaDon.php");
        exit();
    }

    // Tra cứu đơn hàng
    public function traCuuDonHang($orderId)
    {
        $orders = $this->hoaDonController->searchOrder($orderId);

        return $orders;
    }

    // Chọn đơn hàng
    public function selectDonHang($orderId)
    {
        $order = $this->hoaDonController->viewHoaDonDetail($orderId);

        return $order;
    }

    // Chọn đơn hàng để xem thông tin thanh toán
    public function selectOrder($orderId)
    {
        $payment = $this->hoaDonController->viewPaymentInfo($orderId);

        return $payment;
    }

    // Xác nhận cập nhật trạng thái thanh toán
    public function xacNhanCapNhat($orderId, $paymentStatus)
    {
        $result = $this->hoaDonController->updatePaymentStatus(
            $orderId,
            $paymentStatus
        );

        return $result;
    }

    // Chọn xem chi tiết hóa đơn
    public function selectHoaDon($orderId)
    {
        $orderDetail = $this->hoaDonController->viewHoaDonDetail($orderId);

        return $orderDetail;
    }
}
