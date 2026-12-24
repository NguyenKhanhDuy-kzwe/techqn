<?php

require_once __DIR__ . '/../Config/Database.php';

class ShoppingCartItem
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

    // 1. Thêm sản phẩm vào giỏ hàng
    public function createShoppingCartItem(
        $cartId, $productId, $quantity
    )
    {
        $sql = "INSERT INTO shoppingcartitem
                (cartId, productId, quantity)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE
                quantity = quantity + VALUES(quantity)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isi", $cartId, $productId, $quantity);

        return $stmt->execute();
    }

    // 2. Lấy danh sách mặt hàng trong giỏ hàng
    public function getShoppingCartItem($cartId)
    {
        $sql = "SELECT * FROM shoppingcartitem
                WHERE cartId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $cartId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 3. Cập nhật số lượng sản phẩm trong giỏ hàng
    public function updateShoppingCartItem(
        $cartId, $productId, $quantity
    )
    {
        if ($quantity < 1)
        {
            return false;
        }

        $sql = "UPDATE shoppingcartitem
                SET quantity = ?
                WHERE cartId = ?
                AND productId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iis", $quantity, $cartId, $productId);

        return $stmt->execute();
    }

    // 4. Xóa một sản phẩm khỏi giỏ hàng
    public function deleteShoppingCartItem($cartId, $productId)
    {
        $sql = "DELETE FROM shoppingcartitem
                WHERE cartId = ?
                AND productId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $cartId, $productId);

        return $stmt->execute();
    }

    // 5. Xóa toàn bộ sản phẩm sau khi đặt hàng
    public function clearShoppingCartItem($cartId)
    {
        $sql = "DELETE FROM shoppingcartitem
                WHERE cartId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $cartId);

        return $stmt->execute();
    }
}
?>