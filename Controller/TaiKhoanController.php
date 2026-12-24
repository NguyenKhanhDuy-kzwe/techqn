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

        // Kiểm tra số điện thoại
        if (!preg_match('/^[0-9]{9,11}$/D', $phone))
        {
            return "Số điện thoại phải có từ 9 đến 11 chữ số.";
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
            return $this->customer->getCustomerByAccountId($accountId);
        }

        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());

            return false;
        }
    }

    public function xuLyCapNhatThongTin($firstName, $lastName, $birthDate, $email, $phone, $address)
    {
        if (($_SESSION['role'] ?? '') != 'KHACHHANG' || !isset($_SESSION['accountId']))
        {
            return "Bạn không có quyền cập nhật thông tin khách hàng.";
        }
        if (trim($firstName) == "" || trim($lastName) == "" || trim($address) == "" ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9]{9,11}$/D', $phone) ||
            $birthDate == "" || $birthDate > date('Y-m-d'))
        {
            return "Thông tin không hợp lệ.";
        }
        try
        {
            $customer = $this->customer->getCustomerByAccountId($_SESSION['accountId']);
            if (!$customer) return "Không tìm thấy khách hàng.";
            $result = $this->customer->putCustomer($customer['customerId'], $firstName, $lastName, $birthDate, $email, $phone, $address);
            if ($result)
            {
                $_SESSION['name'] = $lastName . " " . $firstName;
                $_SESSION['phone'] = $phone;
                $_SESSION['email'] = $email;
                $_SESSION['address'] = $address;
                return true;
            }
            return "Cập nhật thất bại.";
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return "Không thể cập nhật thông tin.";
        }
    }
    public function doiMatKhau($id, $old, $new, $confirm)
    {
        $info = $this->account->getAccountById($id);
        $account = $info ? $this->account->getAccount($info['username']) : null;
        if (!$account || !$account['status'] || !password_verify($old, $account['password']))
        {
            return 'Mật khẩu hiện tại không đúng.';
        }
        if ($new !== $confirm || strlen($new) < 8)
        {
            return 'Mật khẩu mới phải có ít nhất 8 ký tự và khớp xác nhận.';
        }
        return $this->account->updatePassword($id, password_hash($new, PASSWORD_DEFAULT)) ? true : 'Không thể đổi mật khẩu.';
    }
}
