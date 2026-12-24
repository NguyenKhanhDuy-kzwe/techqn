<?php

require_once __DIR__ . '/../Controller/SanPhamController.php';

class SanPhamUI
{
    private $sanPhamController;

    public function __construct()
    {
        $this->sanPhamController = new SanPhamController();
    }

    // Người dùng chọn xem danh sách sản phẩm
    public function selectProduct()
    {
        return $this->sanPhamController->hienThiListProduct();
    }

    // Người dùng chọn lọc sản phẩm
    public function selectLocSanPham($filters)
    {
        return $this->sanPhamController->filterProduct($filters);
    }

    // Người dùng nhập từ khóa và tìm kiếm
    public function selectSearchProduct($keyword)
    {
        return $this->sanPhamController->searchProduct($keyword);
    }

    public function getCategories()
    {
        return $this->sanPhamController->getCategories();
    }
}
