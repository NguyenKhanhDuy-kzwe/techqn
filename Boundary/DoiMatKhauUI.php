<?php
require_once __DIR__ . '/../Controller/TaiKhoanController.php';
class DoiMatKhauUI
{
    public function doiMatKhau($id, $old, $new, $confirm)
    {
        $controller = new TaiKhoanController();
        return $controller->doiMatKhau($id, $old, $new, $confirm);
    }
}
