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
    public function getCustomerByAccountId($accountId)
    {
        $sql = "SELECT * FROM customer WHERE accountId = ?";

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
        $sql = "INSERT INTO customer
                (accountId, firstName, lastName, birthDate,
                 email, phone, address)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("issssss", $id, $firstName, $lastName,
                          $birthDate, $email, $phone, $address);

        return $stmt->execute();
    }

    public function getCustomer($customerId)
    {
        $sql = "SELECT * FROM customer WHERE customerId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function putCustomer($customerId, $firstName, $lastName, $birthDate, $email, $phone, $address)
    {
        $sql = "UPDATE customer SET firstName = ?, lastName = ?, birthDate = ?, email = ?, phone = ?, address = ? WHERE customerId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssi", $firstName, $lastName, $birthDate, $email, $phone, $address, $customerId);
        return $stmt->execute();
    }


}
