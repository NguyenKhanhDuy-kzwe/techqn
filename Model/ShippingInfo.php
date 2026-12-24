<?php

require_once __DIR__ . '/../Config/Database.php';

class ShippingInfo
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

    // 1. Tạo thông tin giao hàng
    public function createShippingInfo($orderId, $shippingData)
    {
        $sql = "INSERT INTO shippinginfo
                (orderId, receiverName, receiverPhone,
                 receiverEmail, province, city, ward,
                 houseNumber, note)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $receiverName = $shippingData['receiverName'];
        $receiverPhone = $shippingData['receiverPhone'];
        $receiverEmail = $shippingData['receiverEmail'];
        $province = $shippingData['province'];
        $city = $shippingData['city'];
        $ward = $shippingData['ward'];
        $houseNumber = $shippingData['houseNumber'];
        $note = $shippingData['note'] ?? '';

        $stmt->bind_param(
            "issssssss",
            $orderId,
            $receiverName,
            $receiverPhone,
            $receiverEmail,
            $province,
            $city,
            $ward,
            $houseNumber,
            $note
        );

        return $stmt->execute();
    }

    // 2. Lấy thông tin giao hàng
    public function getShippingInfo($orderId)
    {
        $sql = "SELECT * FROM shippinginfo
                WHERE orderId = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $orderId);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}