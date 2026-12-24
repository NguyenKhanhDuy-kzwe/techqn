<?php

require_once __DIR__ . '/../Controller/NhanVienController.php';
require_once __DIR__ . '/../Controller/DonHangController.php';

class QuanTriVienUI
{
    private $nhanVienController;
    private $donHangController;

    public function __construct()
    {
        $this->nhanVienController = new NhanVienController();
        $this->donHangController = new DonHangController();
    }

    public function selectQuanLyTaiKhoanNhanVien()
    {
        return "QuanLyTaiKhoanNhanVien.php";
    }

    public function selectQuanLyHoatDong()
    {
        return "QuanLyHoatDong.php";
    }

}
