<?php

require_once __DIR__ . '/../Model/Employee.php';
require_once __DIR__ . '/../Model/Account.php';

class NhanVienController
{
    private $conn;
    private $employeeModel;
    private $accountModel;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
        $this->employeeModel = new Employee($this->conn);
        $this->accountModel = new Account($this->conn);
    }

    public function getEmployees()
    {
        return $this->employeeModel->getEmployees();
    }

    public function getEmployeeInfo($employeeId)
    {
        return $this->employeeModel->getEmployee($employeeId);
    }

    private function kiemTraNhanVien($data, $employeeId)
    {
        if (trim($data['firstName']) == "" || trim($data['lastName']) == "" ||
            trim($data['position']) == "" || !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            !preg_match('/^[0-9]{9,15}$/D', $data['phone']) ||
            !is_numeric($data['salary']) || $data['salary'] < 0 ||
            !in_array($data['typeEmployee'], ['Bán hàng', 'Quản lý sản phẩm', 'Kế toán'], true))
        {
            return false;
        }
        $date = DateTime::createFromFormat('!Y-m-d', $data['birthDate']);
        if (!$date || $date->format('Y-m-d') != $data['birthDate'] || $data['birthDate'] > date('Y-m-d'))
        {
            return false;
        }
        return !$this->employeeModel->emailExists($data['email'], $employeeId);
    }

    public function xuLyThemNhanVien($employeeData)
    {
        try
        {
            if (!$this->kiemTraNhanVien($employeeData, 0) ||
                !filter_var($employeeData['username'], FILTER_VALIDATE_EMAIL) ||
                strlen($employeeData['password']) < 8 || strlen($employeeData['password']) > 72 ||
                $this->accountModel->getAccount($employeeData['username']))
            {
                return false;
            }
            $this->conn->begin_transaction();
            $hash = password_hash($employeeData['password'], PASSWORD_DEFAULT);
            $employeeData['accountId'] = $this->accountModel->createEmployeeAccount($employeeData['username'], $hash);
            $this->employeeModel->createEmployee($employeeData);
            $this->conn->commit();
            return true;
        }
        catch (mysqli_sql_exception $e)
        {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }

    public function xuLyCapNhatNhanVien($employeeId, $employeeData)
    {
        try
        {
            if (!$this->getEmployeeInfo($employeeId) || !$this->kiemTraNhanVien($employeeData, $employeeId))
            {
                return false;
            }
            return $this->employeeModel->putEmployee($employeeId, $employeeData);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }

    public function xuLyXoaEmployee($employeeId)
    {
        try
        {
            $employee = $this->getEmployeeInfo($employeeId);
            if (!$employee || $this->employeeModel->getEmployeeOrders($employeeId))
            {
                return false;
            }
            $this->conn->begin_transaction();
            $this->employeeModel->deleteEmployee($employeeId);
            $this->accountModel->deleteAccount($employee['accountId']);
            $this->conn->commit();
            return true;
        }
        catch (mysqli_sql_exception $e)
        {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }
}
