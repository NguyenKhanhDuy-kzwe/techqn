<?php

require_once __DIR__ . '/../Config/Database.php';
require_once __DIR__ . '/../Model/Account.php';
require_once __DIR__ . '/../Model/Customer.php';

class TaiKhoanController
{
    private $conn;
    private $account;
    private $customer;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();

        $this->account = new Account($this->conn);
        $this->customer = new Customer($this->conn);
    }

    // Xử lý đăng ký tài khoản khách hàng
    public function xuLyDangKy(
        $firstName,
        $lastName,
        $birthDate,
        $email,
        $password,
        $phone,
        $address
    )
    {
        // Loại bỏ khoảng trắng thừa
        $firstName = trim($firstName);
        $lastName = trim($lastName);
        $email = strtolower(trim($email));
        $phone = trim($phone);
        $address = trim($address);

        // Kiểm tra thông tin bắt buộc
        if ($firstName == "" ||
            $lastName == "" ||
            $birthDate == "" ||
            $email == "" ||
            $password == "" ||
            $phone == "" ||
            $address == "")
        {
            return "Vui lòng nhập đầy đủ thông tin.";
        }

        // Kiểm tra email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            return "Email không hợp lệ.";
        }

        // Kiểm tra mật khẩu
        if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^a-zA-Z0-9\s])\S{8,20}$/D', $password))
        {
            return "Mật khẩu phải từ 8 đến 20 ký tự, có chữ hoa, chữ thường, số và ký tự đặc biệt.";
        }

        // Kiểm tra số điện thoại
        if (!preg_match('/^0[0-9]{9}$/D', $phone))
        {
            return "Số điện thoại không hợp lệ.";
        }

        // Kiểm tra ngày sinh
        if ($birthDate > date("Y-m-d"))
        {
            return "Ngày sinh không được lớn hơn ngày hiện tại.";
        }

        try
        {
            // Kiểm tra email đã tồn tại chưa
            $account = $this->account->getAccount($email);

            if ($account)
            {
                return "Email đã được sử dụng.";
            }

            // Bắt đầu Transaction
            $this->conn->begin_transaction();

            // Tạo tài khoản và lấy accountId
            $accountId = $this->account->createAccount(
                $email,
                $password
            );

            if (!$accountId)
            {
                $this->conn->rollback();

                return "Không thể tạo tài khoản.";
            }

            // Tạo thông tin khách hàng
            $result = $this->customer->createCustomer(
                $accountId,
                $firstName,
                $lastName,
                $birthDate,
                $email,
                $phone,
                $address
            );

            if (!$result)
            {
                $this->conn->rollback();

                return "Không thể tạo thông tin khách hàng.";
            }

            // Lưu dữ liệu vào cả hai bảng
            $this->conn->commit();

            return true;
        }

        catch (mysqli_sql_exception $e)
        {
            $this->conn->rollback();

            error_log($e->getMessage());

            return "Đăng ký không thành công.";
        }
    }

    // Lấy thông tin cá nhân
    public function getThongTinCaNhan($accountId)
    {
        try
        {
            return $this->customer->getCustomer($accountId);
        }

        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());

            return false;
        }
    }
}
?>