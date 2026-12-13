<?php

require_once __DIR__ . '/../Controller/SanPhamController.php';

class QuanLySanPhamUI
{
    private $sanPhamController;

    public function __construct()
    {
        $this->sanPhamController = new SanPhamController();
    }

    // Thêm sản phẩm
    public function themSanPham($productData, $specData)
    {
        if ($this->sanPhamController->xuLyThemSanPham($productData, $specData))
        {
            echo "Thêm sản phẩm thành công";
        }
        else
        {
            echo "Thêm không thành công";
        }
    }

    // Xác nhận cập nhật sản phẩm
    public function xacNhanCapNhat($productData, $specData)
    {
        $productId = trim((string) ($_POST['id'] ?? ''));

        if ($this->sanPhamController->xuLyCapNhatSanPham($productId, $productData, $specData))
        {
            echo "Cập nhật thành công";
        }
        else
        {
            echo "Cập nhật thất bại";
        }
    }

    // Xác nhận xóa sản phẩm
    public function confirmxoa()
    {
        $productId = trim((string) ($_POST['id'] ?? ''));

        if ($this->sanPhamController->xuLyXoaPham($productId))
        {
            echo "Xóa sản phẩm thành công";
        }
        else
        {
            echo "Không thể xóa sản phẩm";
        }
    }
}
?>
