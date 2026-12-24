<?php

require_once __DIR__ . '/../Controller/NhanVienController.php';

class QuanLyTaiKhoanNhanVienUI
{
    private $nhanVienController;
    private $employeeId;

    public function __construct()
    {
        $this->nhanVienController = new NhanVienController();
    }

    public function getEmployees()
    {
        return $this->nhanVienController->getEmployees();
    }

    public function selectThemNhanVien()
    {
        return [];
    }

    public function themNhanVien($employeeData)
    {
        return $this->nhanVienController->xuLyThemNhanVien($employeeData);
    }

    public function selectSuaNhanVien($employeeId)
    {
        $this->employeeId = $employeeId;
        return $this->nhanVienController->getEmployeeInfo($employeeId);
    }

    public function xacNhanCapNhat($employeeData)
    {
        return $this->nhanVienController->xuLyCapNhatNhanVien($this->employeeId, $employeeData);
    }

    public function selectXoaNhanVien($employeeId)
    {
        return $this->selectSuaNhanVien($employeeId);
    }

    public function confirmXoa()
    {
        return $this->nhanVienController->xuLyXoaEmployee($this->employeeId);
    }

}
