<?php

require_once __DIR__ . '/../Model/Category.php';
require_once __DIR__ . '/../Model/Product.php';

class DanhMucController
{
    private $categoryModel;
    private $productModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->productModel = new Product();
    }

    // Kiểm tra tên danh mục (tối đa 100 ký tự)
    private function isValidName($categoryName)
    {
        return $categoryName !== '' && mb_strlen($categoryName, 'UTF-8') <= 100;
    }

    // Thêm danh mục
    public function xuLyThemDanhMuc($categoryName)
    {
        try
        {
            $categoryName = trim((string) $categoryName);

            if (!$this->isValidName($categoryName))
            {
                return false;
            }

            return $this->categoryModel->createCategory($categoryName);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }

    // Cập nhật danh mục
    public function xuLyCapNhatDanhMuc($categoryId, $categoryName)
    {
        try
        {
            $categoryName = trim((string) $categoryName);

            if (!$this->isValidName($categoryName) || !$this->categoryModel->getCategoryDetail($categoryId))
            {
                return false;
            }

            return $this->categoryModel->putCategory($categoryId, $categoryName);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }

    // Xóa danh mục khi không còn sản phẩm
    public function xuLyXoaDanhMuc($categoryId)
    {
        try
        {
            if (count($this->productModel->getProductByCategory($categoryId)) > 0)
            {
                return false;
            }

            return $this->categoryModel->deleteCategory($categoryId);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }
}
?>
