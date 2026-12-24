<?php

require_once __DIR__ . '/../Config/Database.php';

class Product
{
    private $conn;

    public function __construct($conn = null)
    {
        if ($conn === null)
        {
            $database = new Database();
            $conn = $database->connect();
        }

        $this->conn = $conn;
    }

    // 1. Lấy danh sách sản phẩm
    public function getProduct()
    {
        $sql = "SELECT productId, productName, imagePath, price
                FROM product ORDER BY productId";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 2. Tìm kiếm sản phẩm theo tên
    public function getSearchProduct($keyword)
    {
        $sql = "SELECT productId, productName, imagePath, price
                FROM product WHERE productName LIKE ? OR productId = ?
                ORDER BY productId";

        $productId = $keyword;
        $keyword = "%" . $keyword . "%";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $keyword, $productId);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 3. Lọc sản phẩm theo các điều kiện
    public function getFilterProduct($filters)
    {
        $sql = "SELECT productId, productName, imagePath, price
                FROM product WHERE 1 = 1";

        $params = [];
        $types = "";

        if (isset($filters['keyword']) && $filters['keyword'] !== "")
        {
            $sql .= " AND productName LIKE ?";
            $params[] = "%" . $filters['keyword'] . "%";
            $types .= "s";
        }

        if (!empty($filters['categoryId']))
        {
            $sql .= " AND categoryId = ?";
            $params[] = $filters['categoryId'];
            $types .= "i";
        }

        if (!empty($filters['brand']))
        {
            $sql .= " AND LOWER(brand) = LOWER(?)";
            $params[] = $filters['brand'];
            $types .= "s";
        }

        if (isset($filters['minPrice']) && $filters['minPrice'] !== "")
        {
            $sql .= " AND price >= ?";
            $params[] = $filters['minPrice'];
            $types .= "d";
        }

        if (isset($filters['maxPrice']) && $filters['maxPrice'] !== "")
        {
            $sql .= " AND price <= ?";
            $params[] = $filters['maxPrice'];
            $types .= "d";
        }

        // Sắp xếp sản phẩm
        $sort = "";

        if (isset($filters['sort']))
        {
            $sort = $filters['sort'];
        }

        switch ($sort)
        {
            case "price_asc":
                $sql .= " ORDER BY price ASC, productId";
                break;

            case "price_desc":
                $sql .= " ORDER BY price DESC, productId";
                break;

            case "name_asc":
                $sql .= " ORDER BY productName ASC, productId";
                break;

            case "name_desc":
                $sql .= " ORDER BY productName DESC, productId";
                break;

            default:
                $sql .= " ORDER BY productId";
                break;
        }

        $stmt = $this->conn->prepare($sql);

        if (!empty($params))
        {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 4. Lấy chi tiết một sản phẩm
    public function getProductDetail($productId)
    {
        $sql = "SELECT * FROM product WHERE productId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // 5. Cập nhật số lượng tồn kho
    public function putProduct($productId, $productData)
    {
        if (is_array($productData))
        {
            return $this->updateProductData($productId, $productData);
        }
        $stockQuantity = $productData;
        if ($stockQuantity < 0)
        {
            return false;
        }

        $sql = "UPDATE product
                SET stockQuantity = ?
                WHERE productId = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "is",
            $stockQuantity,
            $productId
        );

        return $stmt->execute();
    }

    public function getAllProducts()
    {
        $sql = "SELECT p.*, c.categoryName FROM product p JOIN category c ON p.categoryId = c.categoryId ORDER BY p.productId";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProductByCategory($categoryId)
    {
        $sql = "SELECT * FROM product WHERE categoryId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createProduct($productData)
    {
        $sql = "INSERT INTO product (productId, productName, categoryId, brand, description, price, imagePath, stockQuantity, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssissdsis", $productData['productId'], $productData['productName'], $productData['categoryId'], $productData['brand'], $productData['description'], $productData['price'], $productData['imagePath'], $productData['stockQuantity'], $productData['status']);
        return $stmt->execute();
    }

    public function updateProductData($productId, $productData)
    {
        $sql = "UPDATE product SET productName = ?, categoryId = ?, brand = ?, description = ?, price = ?, imagePath = ?, stockQuantity = ?, status = ? WHERE productId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sissdsiss", $productData['productName'], $productData['categoryId'], $productData['brand'], $productData['description'], $productData['price'], $productData['imagePath'], $productData['stockQuantity'], $productData['status'], $productId);
        return $stmt->execute();
    }

    public function deleteProduct($productId)
    {
        $sql = "DELETE FROM product WHERE productId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function getProductForUpdate($productId)
    {
        $sql = "SELECT * FROM product WHERE productId = ? FOR UPDATE";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
