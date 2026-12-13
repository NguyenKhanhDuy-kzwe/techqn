<?php

require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/Specification.php';
require_once __DIR__ . '/../Model/Review.php';

class SanPhamController
{
    private $productModel;
    private $specificationModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->specificationModel = new Specification();
        $this->reviewModel = new Review();
    }

    // Hiển thị danh sách sản phẩm
    public function hienThiListProduct()
    {
        try
        {
            return $this->productModel->getProduct();
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }

    // Tìm kiếm sản phẩm
    public function searchProduct($keyword)
    {
        try
        {
            return $this->productModel->getSearchProduct($keyword);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }

    // Lọc sản phẩm
    public function filterProduct($filters)
    {
        try
        {
            return $this->productModel->getFilterProduct($filters);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }

    // Hiển thị chi tiết sản phẩm và thông số kỹ thuật
    public function hienThiProductDetail($productId)
    {
        try
        {
            // Lấy thông tin sản phẩm
            $product = $this->productModel->getProductDetail($productId);

            // Kiểm tra sản phẩm có tồn tại không
            if (!$product)
            {
                return null;
            }

            // Lấy danh sách thông số kỹ thuật của sản phẩm
            $specification = $this->specificationModel->getSpecification($productId);

            $reviews = $this->reviewModel->getReviewByProduct($productId);

            // Trả về toàn bộ thông tin chi tiết sản phẩm
            return [
                'product' => $product,
                'specification' => $specification,
                'reviews' => $reviews
            ];
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }
}
?>
