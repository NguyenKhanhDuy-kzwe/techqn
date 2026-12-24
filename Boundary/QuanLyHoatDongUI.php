<?php

require_once __DIR__ . '/../Controller/DonHangController.php';

class QuanLyHoatDongUI
{
    private $donHangController;

    public function __construct()
    {
        $this->donHangController = new DonHangController();
    }

    public function selectBaoCaoHoatDong($fromDate, $toDate)
    {
        return $this->donHangController->tinhThongKeHoatDong($fromDate, $toDate);
    }

}
