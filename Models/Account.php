<?php

require_once __DIR__ . '/../Config/Database.php';

class Account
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

    // Lấy thông tin tài khoản theo username
    public function getAccount($username)
    {
        $sql = "SELECT * FROM Account WHERE username = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Tạo tài khoản khách hàng
    public function createAccount($email, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $role = "KHACHHANG";

        $sql = "INSERT INTO Account
                (username, password, role, status)
                VALUES (?, ?, ?, 1)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sss", $email, $hash, $role);

        $result = $stmt->execute();

        if ($result == true)
        {
            return $this->conn->insert_id;
        }

        return false;
    }
}