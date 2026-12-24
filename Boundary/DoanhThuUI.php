<?php

require_once __DIR__ . '/../Controller/DoanhThuController.php';

class DoanhThuUI
{
    private $doanhThuController;

    public function __construct()
    {
        $this->doanhThuController = new DoanhThuController();
    }

    public function selectBaoCaoDoanhThu()
    {
        return [];
    }

    public function xemBaoCao($fromDate, $toDate, $type = "day")
    {
        return $this->doanhThuController->viewRevenueReport($fromDate, $toDate, $type);
    }

}
