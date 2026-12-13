<?php

require_once __DIR__ . '/../Config/Database.php';

class OrderItem
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Lấy sản phẩm trong đơn hàng
    public function getOrderItem($orderId, $productId)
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
?>