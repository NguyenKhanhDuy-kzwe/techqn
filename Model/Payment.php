<?php

require_once __DIR__ . '/../Config/Database.php';

class Payment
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

    public function getPayment($orderId)
    {
        $sql = "SELECT * FROM payment WHERE orderId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createPayment($orderId)
    {
        $sql = "INSERT INTO payment (orderId, paymentMethod, paidAmount, paymentStatus) VALUES (?, 'COD', 0, 'Chưa thanh toán')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        return $stmt->execute();
    }

    public function putPaymentStatus($orderId, $paymentStatus)
    {
        $sql = "UPDATE payment p JOIN `order` o ON o.orderId = p.orderId
                SET p.paidAmount = IF(? = 'Đã thanh toán', o.totalPayment, 0),
                    p.paymentDate = IF(? = 'Đã thanh toán', COALESCE(p.paymentDate, NOW()), NULL),
                    p.paymentStatus = ?
                WHERE p.orderId = ? AND o.order_status <> 'Đã hủy'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $paymentStatus, $paymentStatus, $paymentStatus, $orderId);
        return $stmt->execute();
    }

    public function getPaymentByDate($fromDate, $toDate, $paymentStatus)
    {
        $sql = "SELECT * FROM payment WHERE paymentDate >= ? AND paymentDate < DATE_ADD(?, INTERVAL 1 DAY) AND paymentStatus = ? ORDER BY paymentDate";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $fromDate, $toDate, $paymentStatus);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

}
