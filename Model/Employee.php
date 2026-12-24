<?php

require_once __DIR__ . '/../Config/Database.php';

class Employee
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

    public function getEmployeeByAccountId($accountId)
    {
        $sql = "SELECT * FROM employee WHERE accountId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $accountId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getEmployees()
    {
        $sql = "SELECT e.*, a.username FROM employee e JOIN account a ON e.accountId = a.accountId WHERE a.role = 'NHANVIEN' ORDER BY e.employeeId";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getEmployee($employeeId)
    {
        $sql = "SELECT e.*, a.username FROM employee e JOIN account a ON e.accountId = a.accountId WHERE e.employeeId = ? AND a.role = 'NHANVIEN'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createEmployee($employeeData)
    {
        $sql = "INSERT INTO employee (accountId, firstName, lastName, birthDate, email, position, typeEmployee, phone, salary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssssssd", $employeeData['accountId'], $employeeData['firstName'], $employeeData['lastName'], $employeeData['birthDate'], $employeeData['email'], $employeeData['position'], $employeeData['typeEmployee'], $employeeData['phone'], $employeeData['salary']);
        return $stmt->execute();
    }

    public function putEmployee($employeeId, $employeeData)
    {
        $sql = "UPDATE employee SET firstName = ?, lastName = ?, birthDate = ?, email = ?, position = ?, typeEmployee = ?, phone = ?, salary = ? WHERE employeeId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssdi", $employeeData['firstName'], $employeeData['lastName'], $employeeData['birthDate'], $employeeData['email'], $employeeData['position'], $employeeData['typeEmployee'], $employeeData['phone'], $employeeData['salary'], $employeeId);
        return $stmt->execute();
    }

    public function deleteEmployee($employeeId)
    {
        $sql = "DELETE FROM employee WHERE employeeId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $employeeId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function getEmployeeOrders($employeeId)
    {
        $sql = "SELECT orderId FROM `order` WHERE employeeId = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function emailExists($email, $employeeId)
    {
        $sql = "SELECT employeeId FROM employee WHERE email = ? AND employeeId <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $email, $employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

}
