<?php

require_once __DIR__ . '/../Config/Database.php';

class Order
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

    // 1. Tạo đơn hàng
    public function createOrder(
        $customerId, $shippingFee, $totalPayment, $order_status
    )
    {
        $sql = "INSERT INTO `order`
                (customerId, shippingFee, totalPayment, order_status)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "idds",
            $customerId,
            $shippingFee,
            $totalPayment,
            $order_status
        );

        if ($stmt->execute())
        {
            return $this->conn->insert_id;
        }

        return false;
    }

    // 2. Lấy trạng thái đơn hàng của khách hàng
    public function getOrderStatus($orderId, $customerId)
    {
        $sql = "SELECT order_status FROM `order`
                WHERE orderId = ?
                AND customerId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $orderId, $customerId);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // 3. Lấy danh sách đơn hàng của khách hàng
    public function getOrderByCustomer($customerId)
    {
        $sql = "SELECT * FROM `order`
                WHERE customerId = ?
                ORDER BY createdAt DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 4. Lấy tất cả đơn hàng
    public function getOrder()
    {
        $sql = "SELECT * FROM `order`
                ORDER BY createdAt DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 5. Lấy chi tiết đơn hàng
    public function getOrderDetail($orderId)
    {
        $sql = "SELECT * FROM `order`
                WHERE orderId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // 6. Cập nhật trạng thái đơn hàng
    public function putOrderStatus($orderId, $newStatus)
    {
        $sql = "UPDATE `order`
                SET order_status = ?
                WHERE orderId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $newStatus, $orderId);

        return $stmt->execute();
    }

    // 7. Lấy đơn hàng theo khoảng thời gian
    public function getOrderByDate($fromDate, $toDate)
    {
        $sql = "SELECT * FROM `order`
                WHERE DATE(createdAt) BETWEEN ? AND ?
                ORDER BY createdAt DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function assignEmployee($orderId, $employeeId)
    {
        $sql = "UPDATE `order` SET employeeId = ? WHERE orderId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $employeeId, $orderId);
        return $stmt->execute();
    }

    public function lockOrder($orderId)
    {
        $sql = "SELECT * FROM `order` WHERE orderId = ? FOR UPDATE";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
