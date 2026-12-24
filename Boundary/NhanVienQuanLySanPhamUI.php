<?php

require_once __DIR__ . '/../Controller/SanPhamController.php';
require_once __DIR__ . '/../Controller/DanhMucController.php';

class NhanVienQuanLySanPhamUI
{
    private $sanPhamController;
    private $danhMucController;

    public function __construct()
    {
        $this->sanPhamController = new SanPhamController();
        $this->danhMucController = new DanhMucController();
    }

    public function selectQuanLySanPham()
    {
        return "QuanLySanPham.php";
    }

    public function selectQuanLyDanhMuc()
    {
        return "QuanLyDanhMuc.php";
    }

}
