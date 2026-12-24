<?php

require_once __DIR__ . '/../Controller/DonHangController.php';
require_once __DIR__ . '/../Controller/GioHangController.php';

class DatHangUI
{
    private $donHangController;
    private $gioHangController;

    public function __construct()
    {
        $this->donHangController = new DonHangController();
        $this->gioHangController = new GioHangController();
    }

    // 1. Hiển thị thông tin đặt hàng
    public function selectDatHang($productId = null, $quantity = 1)
    {
        if (!isset($_SESSION['accountId']))
        {
            return [];
        }

        if ($productId !== null)
        {
            return $this->donHangController->getMuaNgay($productId, $quantity);
        }

        $accountId = $_SESSION['accountId'];

        return $this->gioHangController->viewCart($accountId);
    }

    // 2. Thực hiện đặt hàng
    public function datHang($shippingData, $items, $muaNgay = false)
    {
        return $this->donHangController->xuLyDatHang(
            $shippingData,
            $items,
            $muaNgay
        );
    }
}
?>