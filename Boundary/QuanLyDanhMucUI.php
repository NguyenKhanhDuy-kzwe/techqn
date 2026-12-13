<?php

require_once __DIR__ . '/../Controller/DanhMucController.php';

class QuanLyDanhMucUI
{
    private $danhMucController;

    public function __construct()
    {
        $this->danhMucController = new DanhMucController();
    }

    // Thêm danh mục
    public function themDanhMuc($categoryName)
    {
        if ($this->danhMucController->xuLyThemDanhMuc($categoryName))
        {
            echo "Thêm danh mục thành công";
        }
        else
        {
            echo "Thêm danh mục thất bại";
        }
    }

    // Xác nhận chỉnh sửa danh mục
    public function xacNhanChinhSua($categoryName)
    {
        $categoryId = (int) ($_POST['id'] ?? 0);

        if ($this->danhMucController->xuLyCapNhatDanhMuc($categoryId, $categoryName))
        {
            echo "Cập nhật thành công";
        }
        else
        {
            echo "Cập nhật thất bại";
        }
    }

    // Xác nhận xóa danh mục
    public function confirmXoa()
    {
        $categoryId = (int) ($_POST['id'] ?? 0);

        if ($this->danhMucController->xuLyXoaDanhMuc($categoryId))
        {
            echo "Xóa danh mục thành công";
        }
        else
        {
            echo "Không đủ điều kiện xóa danh mục";
        }
    }
}
?>
