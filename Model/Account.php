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
        $sql = "SELECT *, status+0 AS status FROM account WHERE username = ?";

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

        $sql = "INSERT INTO account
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

    public function getAccountById($accountId)
    {
        $sql = "SELECT accountId, username, role, status+0 AS status FROM account WHERE accountId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $accountId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createEmployeeAccount($username, $hash)
    {
        $sql = "INSERT INTO account (username, password, role, status) VALUES (?, ?, 'NHANVIEN', 1)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $hash);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    public function deleteAccount($accountId)
    {
        $sql = "DELETE FROM account WHERE accountId = ? AND role = 'NHANVIEN'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $accountId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    // Trạng thái tài khoản là hoạt động/khóa, không phải trạng thái đăng nhập.
    public function putTrangThaiTaiKhoan($accountId, $status)
    {
        $sql = "UPDATE account SET status = ? WHERE accountId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $status, $accountId);
        return $stmt->execute();
    }
    public function updatePassword($accountId, $hash)
    {
        $sql = "UPDATE account SET password = ? WHERE accountId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $hash, $accountId);
        return $stmt->execute();
    }
}
