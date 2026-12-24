<?php

require_once __DIR__ . '/AssetPath.php';
require_once __DIR__ . '/../Model/Account.php';
require_once __DIR__ . '/../Model/Employee.php';

// Đường dẫn gốc của website, kể cả khi trang nằm trong thư mục con.
function techqnBase()
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    $position = strpos($script, '/View/');
    if ($position !== false)
    {
        return substr($script, 0, $position) . '/';
    }
    return rtrim(dirname($script), '/') . '/';
}

function quanTriHome($role, $type = '')
{
    if ($role == 'ADMIN')
    {
        return 'View/Admin/Index.php';
    }
    $pages = [
        'Bán hàng' => 'View/NhanVien/BanHang/Index.php',
        'Quản lý sản phẩm' => 'View/NhanVien/QuanLySanPham/Index.php',
        'Kế toán' => 'View/NhanVien/KeToan/Index.php'
    ];
    return $pages[$type] ?? 'Index.php';
}

function qEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function qMoney($value)
{
    return number_format((float)$value, 0, ',', '.') . ' đ';
}

function qInput($source, $name, $default = '')
{
    return isset($source[$name]) && is_string($source[$name]) ? trim($source[$name]) : $default;
}


// Kiểm tra lại quyền từ DB để nhân viên đã bị xóa/đổi loại không tiếp tục truy cập.
function requireQuanTri($requiredRole, $requiredType = '')
{
    set_exception_handler(function ($e)
    {
        error_log($e->getMessage());
        http_response_code(500);
        echo 'Không thể xử lý yêu cầu. Vui lòng thử lại.';
    });
    if (session_status() !== PHP_SESSION_ACTIVE)
    {
        session_start();
    }
    if (empty($_SESSION['accountId']))
    {
        header('Location: ' . techqnBase() . 'View/DangNhap.php');
        exit();
    }

    $accountModel = new Account();
    $account = $accountModel->getAccountById($_SESSION['accountId']);
    if (!$account || !$account['status'])
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . techqnBase() . 'View/DangNhap.php');
        exit();
    }
    $profile = [];
    if ($account['role'] == 'NHANVIEN')
    {
        $employeeModel = new Employee();
        $profile = $employeeModel->getEmployeeByAccountId($account['accountId']);
    }
    if ($account['role'] != $requiredRole ||
        ($requiredRole == 'NHANVIEN' && (!$profile || $profile['typeEmployee'] != $requiredType)))
    {
        http_response_code(403);
        exit('Bạn đã đăng nhập nhưng không có quyền truy cập chức năng này.');
    }
    $_SESSION['role'] = $account['role'];
    $_SESSION['typeEmployee'] = $profile['typeEmployee'] ?? '';
    $_SESSION['name'] = $profile ? trim($profile['lastName'] . ' ' . $profile['firstName']) : 'Quản trị viên';
    if ($profile)
    {
        $_SESSION['employeeId'] = $profile['employeeId'];
    }
    return array_merge($account, $profile);
}


function qRedirect($url, $message, $ok)
{
    $_SESSION['quanTriMessage'] = $message;
    $_SESSION['quanTriSuccess'] = $ok;
    header('Location: ' . $url);
    exit();
}
