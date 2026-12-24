<?php

require_once __DIR__ . '/../Controller/HoaDonController.php';

class QuanLyHoaDonUI
{
    private $hoaDonController;
    private $orderId;

    public function __construct()
    {
        $this->hoaDonController = new HoaDonController();
    }

    public function selectTraCuuDonHang()
    {
        return $this->hoaDonController->showListOrder();
    }

    public function traCuuDonHang($orderId)
    {
        return $this->hoaDonController->searchOrder($orderId);
    }

    public function selectDonHang($orderId)
    {
        return $this->hoaDonController->viewPaymentInfo($orderId);
    }

    public function selectCapNhatThanhToan($orderId)
    {
        $this->orderId = $orderId;
        return $this->selectDonHang($orderId);
    }

    public function xacNhanCapNhat($paymentStatus)
    {
        return $this->hoaDonController->xuLyCapNhatThanhToan($this->orderId, $paymentStatus);
    }

    public function selectHoaDon($orderId)
    {
        return $this->hoaDonController->viewHoaDonDetail($orderId);
    }

}
