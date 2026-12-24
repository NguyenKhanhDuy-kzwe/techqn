<?php

require_once __DIR__ . '/../Controller/HoaDonController.php';
require_once __DIR__ . '/../Controller/DoanhThuController.php';

class NhanVienKeToanUI
{
    private $hoaDonController;
    private $doanhThuController;

    public function __construct()
    {
        $this->hoaDonController = new HoaDonController();
        $this->doanhThuController = new DoanhThuController();
    }

    public function selectQuanLyHoaDon()
    {
        return "QuanLyHoaDon.php";
    }

    public function selectBaoCaoDoanhThu()
    {
        return "DoanhThu.php";
    }

}
