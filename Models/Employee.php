<?php

require_once __DIR__ . '/../Config/Database.php';

class Employee
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Lấy thông tin nhân viên theo accountId
    public function getEmployee($accountId)
    {
        $sql = "SELECT * FROM Employee WHERE accountId = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $accountId);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }
}