<?php

require_once __DIR__ . '/../Controller/TaiKhoanController.php';
require_once __DIR__ . '/../Controller/LoginController.php';

class ThongTinCaNhanUI
{
    private $taiKhoanController;

    public function __construct()
    {
        $this->taiKhoanController = new TaiKhoanController();
    }

    public function selectAvatar()
    {
        return $this->taiKhoanController->getThongTinCaNhan($_SESSION['accountId'] ?? 0);
    }

    public function capNhat($firstName, $lastName, $birthDate, $email, $phone, $address)
    {
        return $this->taiKhoanController->xuLyCapNhatThongTin(
            $firstName, $lastName, $birthDate, $email, $phone, $address);
    }

    public function selectDangXuat()
    {
        return "Bạn có muốn đăng xuất không?";
    }

    public function confirmDangXuat()
    {
        $loginController = new LoginController();
        return $loginController->logout();
    }
}
