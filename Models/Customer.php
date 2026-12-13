<?php

require_once __DIR__ . '/../Config/Database.php';

class Customer
{
    private $conn;

    public function __construct($conn = null)
    {
        if ($conn == null)
        {
            $database = new Database();
            $this->conn = $database->connect();
        }
        else
        {
            $this->conn = $conn;
        }
    }

    // Lấy thông tin khách hàng theo accountId
    public function getCustomer($accountId)
    {
        $sql = "SELECT * FROM Customer WHERE accountId = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $accountId);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Tạo thông tin khách hàng sau khi tạo tài khoản
    public function createCustomer($id, $firstName, $lastName,
                                   $birthDate, $email, $phone, $address)
    {
        $sql = "INSERT INTO Customer
                (accountId, firstName, lastName, birthDate,
                 email, phone, address)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("issssss", $id, $firstName, $lastName,
                          $birthDate, $email, $phone, $address);

        return $stmt->execute();
    }
}