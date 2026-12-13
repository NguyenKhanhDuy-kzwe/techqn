<?php

require_once __DIR__ . '/../Controller/DoanhThuController.php';

class DoanhThuUI
{
    private $doanhThuController;

    public function __construct()
    {
        $this->doanhThuController = new DoanhThuController();
    }

    // Chọn chức năng xem báo cáo doanh thu
    public function selectBaoCaoDoanhThu()
    {
        header("Location: DoanhThu.php");
        exit();
    }

    // Xem báo cáo doanh thu
   public function xemBaoCao($fromDate, $toDate, $type = "day")
    {
    $revenueReport = $this->doanhThuController->viewRevenueReport(
        $fromDate,
        $toDate,
        $type
    );
    return $revenueReport;
    }
}
