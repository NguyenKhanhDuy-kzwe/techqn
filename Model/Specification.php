<?php

require_once __DIR__ . '/../Config/Database.php';

class Specification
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

    public function getSpecification($productId)
    {
        $sql = "SELECT * FROM specification WHERE productId = ? ORDER BY specificationId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function deleteSpecification($productId)
    {
        $sql = "DELETE FROM specification WHERE productId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        return $stmt->execute();
    }

    // Một sản phẩm có thể có bao nhiêu thông số tùy ý.
    public function createSpecification($productId, $specData)
    {
        $sql = "INSERT INTO specification (productId, specificationName, specificationValue)
                VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        foreach ($specData as $spec)
        {
            $stmt->bind_param("sss", $productId, $spec['specificationName'], $spec['specificationValue']);
            $stmt->execute();
        }
        return true;
    }

    public function putSpecification($productId, $specData)
    {
        $this->deleteSpecification($productId);
        return $this->createSpecification($productId, $specData);
    }

}
