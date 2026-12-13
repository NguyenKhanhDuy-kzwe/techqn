<?php

require_once __DIR__ . '/../Controller/TaiKhoanController.php';

class DangKyUI
{
    private $taiKhoanController;

    public function __construct()
    {
        $this->taiKhoanController = new TaiKhoanController();
    }

    // Hiển thị form đăng ký
    public function selectDangKy()
    {
        require __DIR__ . '/../View/DangKy.php';
    }

    // Người dùng nhấn nút đăng ký
    public function dangKy(
        $firstName,
        $lastName,
        $birthDate,
        $email,
        $password,
        $phone,
        $address
    )
    {
        return $this->taiKhoanController->xuLyDangKy(
            $firstName,
            $lastName,
            $birthDate,
            $email,
            $password,
            $phone,
            $address
        );
    }
}