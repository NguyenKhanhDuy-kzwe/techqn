<?php

require_once __DIR__ . '/../Config/Database.php';

class Category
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

    public function getCategory()
    {
        $sql = "SELECT * FROM category ORDER BY categoryId";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getCategoryDetail($categoryId)
    {
        $sql = "SELECT * FROM category WHERE categoryId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createCategory($categoryName)
    {
        $sql = "INSERT INTO category (categoryName) VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $categoryName);
        return $stmt->execute();
    }

    public function putCategory($categoryId, $categoryName)
    {
        $sql = "UPDATE category SET categoryName = ? WHERE categoryId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $categoryName, $categoryId);
        return $stmt->execute();
    }

    public function deleteCategory($categoryId)
    {
        $sql = "DELETE FROM category WHERE categoryId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    // Không cho hai danh mục có cùng tên.
    public function findCategoryName($categoryName, $categoryId = 0)
    {
        $sql = "SELECT categoryId FROM category WHERE categoryName = ? AND categoryId <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $categoryName, $categoryId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
