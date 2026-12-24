<?php

require_once __DIR__ . '/../Config/Database.php';

class Review
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Thêm đánh giá sản phẩm
    public function createReview($productId, $customerId, $comment, $rating)
    {
        $sql = "INSERT INTO review
                (productId, customerId, comment, rating)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sisi", $productId, $customerId, $comment, $rating);

        return $stmt->execute();
    }

    // Lấy thông tin một đánh giá
    public function getReview($reviewId)
    {
        $sql = "SELECT * FROM review
                WHERE reviewId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $reviewId);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Xóa đánh giá của khách hàng
    public function deleteReview($reviewId, $customerId)
    {
        $sql = "DELETE FROM review
                WHERE reviewId = ?
                AND customerId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $reviewId, $customerId);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    // Lấy tất cả đánh giá của một sản phẩm
    public function getReviewByProduct($productId)
    {
        $sql = "SELECT r.*, c.firstName, c.lastName
                FROM review r
                JOIN customer c
                ON r.customerId = c.customerId
                WHERE r.productId = ?
                ORDER BY r.reviewId DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $productId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>