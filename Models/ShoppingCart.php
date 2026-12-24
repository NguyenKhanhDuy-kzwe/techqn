<?php

require_once __DIR__ . '/../Config/Database.php';

class ShoppingCart
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Lấy giỏ hàng theo mã tài khoản
    public function getShoppingCart($accountId)
    {
        $sql = "SELECT * FROM shoppingcart
                WHERE accountId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $accountId);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Tạo giỏ hàng mới
    public function createShoppingCart($accountId)
    {
        $sql = "INSERT INTO shoppingcart (accountId)
                VALUES (?)
                ON DUPLICATE KEY UPDATE
                cartId = LAST_INSERT_ID(cartId)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $accountId);

        if ($stmt->execute())
        {
            return $this->conn->insert_id;
        }

        return false;
    }
}
?>