<?php

require_once __DIR__ . '/../Config/Database.php';

class Warranty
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

    public function getWarranty($orderId, $productId)
    {
        $sql = "SELECT w.*, p.productName FROM warranty w JOIN product p ON w.productId = p.productId WHERE w.orderId = ? AND w.productId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $orderId, $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createWarranty($orderId, $productId, $startDate, $endDate)
    {
        $sql = "INSERT INTO warranty (orderId, productId, startDate, endDate) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isss", $orderId, $productId, $startDate, $endDate);
        return $stmt->execute();
    }

}
