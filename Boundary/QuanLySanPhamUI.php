<?php

require_once __DIR__ . '/../Controller/SanPhamController.php';

class QuanLySanPhamUI
{
    private $sanPhamController;
    private $productId;

    public function __construct()
    {
        $this->sanPhamController = new SanPhamController();
    }

    public function getAllProducts()
    {
        return $this->sanPhamController->getAllProducts();
    }

    public function getCategories()
    {
        return $this->sanPhamController->getCategories();
    }

    public function selectThemSanPham()
    {
        return [];
    }

    public function themSanPham($productData, $specData)
    {
        return $this->sanPhamController->xuLyThemSanPham($productData, $specData);
    }

    public function selectProduct($productId)
    {
        $this->productId = $productId;
        return $this->sanPhamController->hienThiProductDetail($productId);
    }

    public function xacNhanCapNhat($productData, $specData)
    {
        return $this->sanPhamController->xuLyCapNhatSanPham($this->productId, $productData, $specData);
    }

    public function selectXoaSanPham($productId)
    {
        return $this->selectProduct($productId);
    }

    public function confirmXoa()
    {
        return $this->sanPhamController->xuLyXoaSanPham($this->productId);
    }

}
