<?php

require_once __DIR__ . '/../Controller/SanPhamController.php';
require_once __DIR__ . '/../Controller/DonHangController.php';
require_once __DIR__ . '/../Controller/BaoHanhController.php';

class NhanVienBanHangUI
{
    private $sanPhamController;
    private $donHangController;
    private $baoHanhController;

    public function __construct()
    {
        $this->sanPhamController = new SanPhamController();
        $this->donHangController = new DonHangController();
        $this->baoHanhController = new BaoHanhController();
    }

    public function selectTraCuuSanPham()
    {
        return $this->sanPhamController->getAllProducts();
    }

    public function traCuuSanPham($keyword)
    {
        return $this->sanPhamController->searchProduct($keyword);
    }

    public function selectQuanLyDonHang()
    {
        return "QuanLyDonHang.php";
    }

    public function selectTraCuuBaoHanh()
    {
        return "TraCuuBaoHanh.php";
    }

    public function selectProductDetail($productId)
    {
        return $this->sanPhamController->hienThiProductDetail($productId);
    }
}
