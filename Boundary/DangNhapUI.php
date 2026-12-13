<?php

require_once __DIR__ . '/../Controller/LoginController.php';

class DangNhapUI
{
    private $loginController;

    public function __construct()
    {
        $this->loginController = new LoginController();
    }

    // Hiển thị form đăng nhập
    public function selectDangNhap()
    {
        require __DIR__ . '/../View/DangNhap.php';
    }

    // Người dùng nhấn nút đăng nhập
    public function dangNhap($username, $password)
    {
        return $this->loginController->checkLogin(
            $username,
            $password
        );
    }
}