<?php

require_once __DIR__ . '/../Controller/SanPhamController.php';

class TrangChuUI
{
    private $sanPhamController;

    public function __construct()
    {
        $this->sanPhamController = new SanPhamController();
    }

    // Người dùng chọn trang chủ
    public function selectTrangChu()
    {
        return $this->sanPhamController->hienThiListProduct();
    }

    // Người dùng chọn đăng nhập
    public function selectDangNhap()
    {
        header("Location: View/DangNhap.php");
        exit();
    }

    // Người dùng chọn sản phẩm
    public function selectSanPham()
    {
        header("Location: View/SanPham.php");
        exit();
    }

    // Người dùng chọn giỏ hàng
    public function selectGioHang()
    {
        header("Location: View/GioHang.php");
        exit();
    }

    // Người dùng chọn lịch sử đơn hàng
    public function selectLichSuDonHang()
    {
        header("Location: View/LichSuDonHang.php");
        exit();
    }

    // Người dùng nhấn vào avatar
    public function selectAvatar()
    {
        header("Location: View/ThongTinCaNhan.php");
        exit();
    }

    public function getCategories()
    {
        return $this->sanPhamController->getCategories();
    }
}
