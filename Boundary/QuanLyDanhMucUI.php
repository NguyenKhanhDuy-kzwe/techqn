<?php

require_once __DIR__ . '/../Controller/DanhMucController.php';

class QuanLyDanhMucUI
{
    private $danhMucController;
    private $categoryId;

    public function __construct()
    {
        $this->danhMucController = new DanhMucController();
    }

    public function getCategories()
    {
        return $this->danhMucController->getCategories();
    }

    public function selectThemDanhMuc()
    {
        return [];
    }

    public function themDanhMuc($categoryName)
    {
        return $this->danhMucController->xuLyThemDanhMuc($categoryName);
    }

    public function selectCategory($categoryId)
    {
        $this->categoryId = $categoryId;
        return $this->danhMucController->getCategoryDetail($categoryId);
    }

    public function xacNhanChinhSua($categoryName)
    {
        return $this->danhMucController->xuLyCapNhatDanhMuc($this->categoryId, $categoryName);
    }

    public function selectXoaDanhMuc($categoryId)
    {
        return $this->selectCategory($categoryId);
    }

    public function confirmXoa()
    {
        return $this->danhMucController->xuLyXoaDanhMuc($this->categoryId);
    }

}
