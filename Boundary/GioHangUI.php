<?php

require_once __DIR__ . '/../Controller/GioHangController.php';

class GioHangUI
{
    private $gioHangController;

    public function __construct()
    {
        $this->gioHangController = new GioHangController();
    }

    // Xem thông tin giỏ hàng
    public function selectGioHang()
    {
        $accountId = $_SESSION['accountId'] ?? null;

        // Lấy thông tin giỏ hàng
        return $this->gioHangController->viewCart($accountId);
    }
    public function selectUpdateCart($productId, $change)
    {
        return $this->gioHangController->updateCart($productId, $change);
    }
}
?>