<?php

require_once __DIR__ . '/../Controller/DonHangController.php';

class LichSuDonHangUI
{
    private $donHangController;

    public function __construct()
    {
        $this->donHangController = new DonHangController();
    }

    public function selectLichSuDonHang()
    {
        return $this->donHangController->getListOrder($_SESSION['customerId']);
    }

    public function selectOrderStatus($orderId)
    {
        return $this->donHangController->viewOrderStatus($orderId);
    }
}
