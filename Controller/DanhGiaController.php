<?php

require_once __DIR__ . '/../Model/Order.php';
require_once __DIR__ . '/../Model/OrderItem.php';
require_once __DIR__ . '/../Model/Review.php';

class DanhGiaController
{
    private $orderModel;
    private $orderItemModel;
    private $reviewModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->reviewModel = new Review();
    }

    // Thêm đánh giá sản phẩm
    // Thêm đánh giá sản phẩm
public function addReview($productId, $comment, $rating)
{
    try
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['customerId']) ||
            ($_SESSION['role'] ?? '') != 'KHACHHANG')
        {
            return "Vui lòng đăng nhập để đánh giá.";
        }

        $customerId = $_SESSION['customerId'];

        // Lấy tất cả đơn hàng của khách hàng
        $orders = $this->orderModel->getOrderByCustomer($customerId);

        $daMuaHang = false;

        // Kiểm tra khách hàng đã mua sản phẩm chưa
        foreach ($orders as $order)
        {
            // Chỉ kiểm tra đơn hàng đã hoàn thành
            if ($order['order_status'] == 'Hoàn thành')
            {
                $item = $this->orderItemModel->getOrderItem(
                    $order['orderId'],
                    $productId
                );

                if ($item)
                {
                    $daMuaHang = true;
                    break;
                }
            }
        }

        if ($daMuaHang == false)
        {
            return "Bạn chưa mua hoặc nhận sản phẩm này.";
        }

        // Kiểm tra nội dung đánh giá
        if (!is_string($comment) || trim($comment) == "")
        {
            return "Vui lòng nhập nội dung đánh giá.";
        }

        $comment = trim($comment);

        // Kiểm tra số sao
        $rating = filter_var($rating, FILTER_VALIDATE_INT);

        if ($rating === false || $rating < 1 || $rating > 5)
        {
            return "Số sao phải từ 1 đến 5.";
        }

        // Thêm đánh giá
        $result = $this->reviewModel->createReview(
            $productId,
            $customerId,
            $comment,
            $rating
        );

        if ($result)
        {
            return true;
        }

        return "Thêm đánh giá thất bại.";
    }
    catch (mysqli_sql_exception $e)
    {
        error_log($e->getMessage());
        return "Lỗi xử lý đánh giá.";
    }
}

    // Xử lý xóa đánh giá
    public function xuLyXoaDanhGia($reviewId)
    {
        try
        {
            // Kiểm tra đăng nhập
            if (!isset($_SESSION['customerId']) ||
                ($_SESSION['role'] ?? '') != 'KHACHHANG')
            {
                return "Vui lòng đăng nhập.";
            }

            $customerId = $_SESSION['customerId'];

            // Lấy thông tin đánh giá
            $review = $this->reviewModel->getReview($reviewId);

            // Kiểm tra đánh giá có tồn tại không
            if (!$review)
            {
                return "Đánh giá không tồn tại.";
            }

            // Kiểm tra đánh giá có thuộc khách hàng không
            if ($review['customerId'] != $customerId)
            {
                return "Bạn không có quyền xóa đánh giá này.";
            }

            // Xóa đánh giá
            $result = $this->reviewModel->deleteReview(
                $reviewId,
                $customerId
            );

            if ($result)
            {
                return true;
            }

            return "Xóa đánh giá thất bại.";
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return "Lỗi xử lý xóa đánh giá.";
        }
    }
}
?>
