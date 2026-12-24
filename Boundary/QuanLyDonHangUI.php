<?php

require_once __DIR__ . '/../Controller/DonHangController.php';

class QuanLyDonHangUI
{
    private $donHangController;
    private $orderId;
    private $newStatus;

    public function __construct()
    {
        $this->donHangController = new DonHangController();
    }

    public function selectDanhSachDonHang()
    {
        return $this->donHangController->showListOrder();
    }

    public function selectOrder($orderId)
    {
        $this->orderId = $orderId;
        return $this->donHangController->viewOrderDetail($orderId);
    }

    public function selectXacNhanDonHang()
    {
        return $this->orderId !== null;
    }

    public function acceptConfirm()
    {
        return $this->donHangController->xuLyXacNhanDonHang($this->orderId);
    }

    public function selectStatus($newStatus)
    {
        $this->newStatus = $newStatus;
        return $this->orderId !== null;
    }

    public function confirmChange()
    {
        return $this->donHangController->xuLyCapNhatTrangThai($this->orderId, $this->newStatus);
    }

    public function selectTraCuuLichSuDonHang()
    {
        return [];
    }

    public function traCuuDonHang($orderId)
    {
        return $this->donHangController->searchOrder($orderId);
    }

}
