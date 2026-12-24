<?php

require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/Specification.php';
require_once __DIR__ . '/../Model/Review.php';
require_once __DIR__ . '/../Model/Category.php';
require_once __DIR__ . '/../Model/OrderItem.php';

class SanPhamController
{
    private $conn;
    private $reviewModel;
    private $categoryModel;
    private $orderItemModel;
    private $productModel;
    private $specificationModel;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
        $this->productModel = new Product($this->conn);
        $this->specificationModel = new Specification($this->conn);
        $this->categoryModel = new Category($this->conn);
        $this->orderItemModel = new OrderItem($this->conn);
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

    // Danh sách đầy đủ cho nhân viên quản lý.
    public function getAllProducts()
    {
        return $this->productModel->getAllProducts();
    }

    public function getCategories()
    {
        return $this->categoryModel->getCategory();
    }

    private function kiemTraSanPham($data, $specData)
    {
        if (!preg_match('/^[A-Za-z0-9_-]{1,10}$/D', $data['productId']) ||
            trim($data['productName']) == "" || mb_strlen($data['productName']) > 400 ||
            !$this->categoryModel->getCategoryDetail($data['categoryId']) ||
            !is_numeric($data['price']) || $data['price'] < 0 ||
            filter_var($data['stockQuantity'], FILTER_VALIDATE_INT) === false ||
            $data['stockQuantity'] < 0 || mb_strlen($data['brand']) > 200 ||
            mb_strlen($data['imagePath']) > 255 ||
            !in_array($data['status'], ['Còn Hàng', 'Hết Hàng'], true))
        {
            return false;
        }

        $names = [];
        foreach ($specData as $spec)
        {
            $name = trim($spec['specificationName']);
            $value = trim($spec['specificationValue']);
            if ($name == "" || $value == "" || mb_strlen($name) > 50 ||
                mb_strlen($value) > 50 || in_array(mb_strtolower($name), $names, true))
            {
                return false;
            }
            $names[] = mb_strtolower($name);
        }
        return true;
    }

    public function xuLyThemSanPham($productData, $specData)
    {
        try
        {
            if (!$this->kiemTraSanPham($productData, $specData) ||
                $this->productModel->getProductDetail($productData['productId']))
            {
                return false;
            }
            $this->conn->begin_transaction();
            $this->productModel->createProduct($productData);
            $this->specificationModel->createSpecification($productData['productId'], $specData);
            $this->conn->commit();
            return true;
        }
        catch (mysqli_sql_exception $e)
        {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }

    public function xuLyCapNhatSanPham($productId, $productData, $specData)
    {
        try
        {
            $productData['productId'] = $productId;
            if (!$this->kiemTraSanPham($productData, $specData) ||
                !$this->productModel->getProductDetail($productId))
            {
                return false;
            }
            $this->conn->begin_transaction();
            $this->productModel->putProduct($productId, $productData);
            $this->specificationModel->putSpecification($productId, $specData);
            $this->conn->commit();
            return true;
        }
        catch (mysqli_sql_exception $e)
        {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }

    public function xuLyXoaSanPham($productId)
    {
        try
        {
            if ($this->orderItemModel->getOrderItemByProduct($productId))
            {
                return false;
            }
            // Khóa ngoại tự xóa thông số, đánh giá và sản phẩm trong giỏ.
            return $this->productModel->deleteProduct($productId);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }
}
