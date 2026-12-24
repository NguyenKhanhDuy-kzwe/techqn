<?php

require_once __DIR__ . '/../Config/Database.php';

class OrderItem
{
    private $conn;

    public function __construct($conn = null)
    {
        if ($conn === null)
        {
            $db = new Database();
            $conn = $db->connect();
        }

        $this->conn = $conn;
    }

    // 1. Tạo chi tiết đơn hàng
    public function createOrderItem(
        $orderId, $productId, $quantity, $unitPrice
    )
    {
        $sql = "INSERT INTO orderitem
                (orderId, productId, quantity, unitPrice)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "isid",
            $orderId,
            $productId,
            $quantity,
            $unitPrice
        );

        return $stmt->execute();
    }

    // 2. Lấy sản phẩm trong đơn hàng
    public function getOrderItem($orderId, $productId = null)
    {
        if ($productId === null)
        {
            $sql = "SELECT * FROM orderitem
                    WHERE orderId = ?";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $orderId);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        else
        {
            $sql = "SELECT * FROM orderitem
                    WHERE orderId = ?
                    AND productId = ?";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("is", $orderId, $productId);
            $stmt->execute();

            return $stmt->get_result()->fetch_assoc();
        }
    }

    public function getOrderItemByProduct($productId)
    {
        $sql = "SELECT * FROM orderitem WHERE productId = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
