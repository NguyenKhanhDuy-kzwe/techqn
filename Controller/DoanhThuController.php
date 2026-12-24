<?php

require_once __DIR__ . '/../Model/Payment.php';

class DoanhThuController
{
    private $paymentModel;

    public function __construct()
    {
        $this->paymentModel = new Payment();
    }

    // Xem báo cáo doanh thu
    public function viewRevenueReport($fromDate, $toDate, $type = "day")
    {
        // Kiểm tra khoảng thời gian
        if ($fromDate == "" || $toDate == "") {
            return array();
        }

        if ($fromDate > $toDate || !in_array($type, ["day", "month", "year"], true)) {
            return array();
        }

        // Chỉ lấy những đơn hàng đã thanh toán
        $paymentStatus = "Đã thanh toán";

        $payments = $this->paymentModel->getPaymentByDate(
            $fromDate,
            $toDate,
            $paymentStatus
        );

        // Tính doanh thu
        $revenueReport = $this->tinhDoanhThu($payments, $type);

        return $revenueReport;
    }

    // Tính doanh thu
    public function tinhDoanhThu($payments, $type)
    {
        $revenueReport = array();

        foreach ($payments as $payment) {

            $paymentDate = $payment['paymentDate'];
            $paidAmount = $payment['paidAmount'];

            // Thống kê theo tháng
            if ($type == "month") {
                $period = date("Y-m", strtotime($paymentDate));
            }

            // Thống kê theo năm
            elseif ($type == "year") {
                $period = date("Y", strtotime($paymentDate));
            }

            // Thống kê theo ngày
            else {
                $period = date("Y-m-d", strtotime($paymentDate));
            }

            // Khởi tạo dữ liệu thống kê
            if (!isset($revenueReport[$period])) {
                $revenueReport[$period] = array(
                    'period' => $period,
                    'totalOrders' => 0,
                    'revenue' => 0
                );
            }

            // Đếm số đơn hàng đã thanh toán
            $revenueReport[$period]['totalOrders']++;

            // Cộng số tiền vào doanh thu
            $revenueReport[$period]['revenue'] += $paidAmount;
        }

        return $revenueReport;
    }
}