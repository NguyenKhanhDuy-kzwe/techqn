<?php

require_once __DIR__ . '/../Config/Database.php';

class Specification
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Lấy danh sách thông số kỹ thuật của sản phẩm
    public function getSpecification($productId)
    {
        $sql = "SELECT * FROM specification
                WHERE productId = ?
                ORDER BY specificationId";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
