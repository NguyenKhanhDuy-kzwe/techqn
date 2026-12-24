<?php

require_once __DIR__ . '/../Model/Account.php';
require_once __DIR__ . '/../Model/Customer.php';
require_once __DIR__ . '/../Model/Employee.php';
require_once __DIR__ . '/GioHangController.php';

class LoginController
{
    private $account;
    private $customer;
    private $employee;

    public function __construct()
    {
        $this->account = new Account();
        $this->customer = new Customer();
        $this->employee = new Employee();
    }

    // Kiểm tra thông tin đăng nhập
    public function checkLogin($username, $password)
    {
        try
        {
            $username = trim($username);

            // Lấy thông tin tài khoản
            $account = $this->account->getAccount($username);

            // Kiểm tra tài khoản tồn tại
            if (!$account)
            {
                return false;
            }

            // Kiểm tra tài khoản có bị khóa không
            if (!$account['status'])
            {
                return false;
            }

            // Kiểm tra mật khẩu
            if (!password_verify($password, $account['password']))
            {
                return false;
            }

            $accountId = $account['accountId'];
            $role = $account['role'];

            $profile = [];
            $typeEmployee = "";

            // Khách hàng
            if ($role == "KHACHHANG")
            {
                $profile = $this->customer->getCustomerByAccountId($accountId);

                if (!$profile)
                {
                    return false;
                }
            }

            // Nhân viên
            elseif ($role == "NHANVIEN")
            {
                $profile = $this->employee->getEmployeeByAccountId($accountId);

                if (!$profile)
                {
                    return false;
                }

                $typeEmployee = trim($profile['typeEmployee']);

                // Kiểm tra loại nhân viên
                if ($typeEmployee != "Bán hàng" &&
                    $typeEmployee != "Quản lý sản phẩm" &&
                    $typeEmployee != "Kế toán")
                {
                    return false;
                }
            }

            // Kiểm tra vai trò còn lại có phải Admin không
            elseif ($role != "ADMIN")
            {
                return false;
            }

            // Tạo phiên đăng nhập
            $this->createSession(
                $accountId,
                $role,
                $profile,
                $typeEmployee
            );

            return true;
        }

        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());

            return false;
        }
    }

    // Tạo session sau khi đăng nhập thành công
    private function createSession(
        $accountId,
        $role,
        $profile,
        $typeEmployee
    )
    {
        // Đổi mã session để chống Session Fixation
        session_regenerate_id(true);

        // Xóa dữ liệu phiên đăng nhập cũ
        $guestCart = $_SESSION['guestCart'] ?? [];
        $checkoutReturn = $_SESSION['checkoutReturn'] ?? false;
        $_SESSION = [];
        $_SESSION['checkoutReturn'] = $checkoutReturn;

        // Lưu thông tin tài khoản
        $_SESSION['accountId'] = $accountId;
        $_SESSION['role'] = $role;
        $_SESSION['typeEmployee'] = $typeEmployee;

        // Lưu mã khách hàng
        if (isset($profile['customerId']))
        {
            $_SESSION['customerId'] = $profile['customerId'];
        }

        // Lưu mã nhân viên
        if (isset($profile['employeeId']))
        {
            $_SESSION['employeeId'] = $profile['employeeId'];
        }

        // Lưu họ tên
        if (isset($profile['lastName']) &&
            isset($profile['firstName']))
        {
            $_SESSION['name'] = $profile['lastName']
                              . " "
                              . $profile['firstName'];
        }
        else
        {
            $_SESSION['name'] = "Admin";
        }

        if ($role == 'KHACHHANG') {
            $_SESSION['phone'] = $profile['phone'] ?? '';
            $_SESSION['email'] = $profile['email'] ?? '';
            $_SESSION['address'] = $profile['address'] ?? '';
            $cart = new GioHangController();
            foreach ($guestCart as $id => $quantity) {
                $result = $cart->addToCart($id, $quantity);
                if ($result !== true) $_SESSION['cartError'] = 'Một số sản phẩm khách chưa được chuyển vào giỏ: ' . $result;
            }
        } else {
            $_SESSION['guestCart'] = $guestCart;
        }
        // Lưu ảnh đại diện
        if (!empty($profile['avatar']))
        {
            $_SESSION['avatar'] = $profile['avatar'];
        }
        else
        {
            $_SESSION['avatar'] = "Public/images/icons/user.svg";
        }
    }

    // Đăng xuất khỏi hệ thống
    public function logout()
    {
        // Xóa toàn bộ dữ liệu session
        $_SESSION = [];

        // Xóa cookie session
        if (ini_get("session.use_cookies"))
        {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 3600,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Hủy phiên đăng nhập
        session_destroy();

        return true;
    }
}