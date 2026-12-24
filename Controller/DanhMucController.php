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

    public function getCategories()
    {
        return $this->categoryModel->getCategory();
    }

    public function getCategoryDetail($categoryId)
    {
        return $this->categoryModel->getCategoryDetail($categoryId);
    }

    public function xuLyThemDanhMuc($categoryName)
    {
        $categoryName = trim($categoryName);
        if ($categoryName == "" || mb_strlen($categoryName) > 100)
        {
            return false;
        }
        try
        {
            if ($this->categoryModel->findCategoryName($categoryName))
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

    public function xuLyCapNhatDanhMuc($categoryId, $categoryName)
    {
        $categoryName = trim($categoryName);
        if ($categoryName == "" || mb_strlen($categoryName) > 100 || !$this->getCategoryDetail($categoryId))
        {
            return false;
        }
        try
        {
            if ($this->categoryModel->findCategoryName($categoryName, $categoryId))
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

    public function xuLyXoaDanhMuc($categoryId)
    {
        try
        {
            if ($this->productModel->getProductByCategory($categoryId))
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
