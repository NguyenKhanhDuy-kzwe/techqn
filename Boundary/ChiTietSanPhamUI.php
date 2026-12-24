<?php

require_once __DIR__ . '/../Controller/SanPhamController.php';
require_once __DIR__ . '/../Controller/GioHangController.php';
require_once __DIR__ . '/../Controller/DanhGiaController.php';

class ChiTietSanPhamUI
{
    private $sanPhamController;
    private $gioHangController;
    private $danhGiaController;
    private $reviewId;

    public function __construct()
    {
        $this->sanPhamController = new SanPhamController();
        $this->gioHangController = new GioHangController();
        $this->danhGiaController = new DanhGiaController();
    }

    // Xem chi tiết sản phẩm
    public function selectProductDetail($productId)
    {
        return $this->sanPhamController->hienThiProductDetail($productId);
    }

    // Mua ngay chỉ chuyển tới bước nhập thông tin nhận hàng.
    public function selectMuaNgay($productId, $quantity)
    {
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
        if (!is_string($productId) || trim($productId) === '' || $quantity < 1)
        {
            return "Mã sản phẩm hoặc số lượng không hợp lệ.";
        }

        $url = "DatHang.php?productId=" . rawurlencode($productId)
             . "&quantity=" . $quantity;
        header("Location: " . $url);
        exit();
    }

    // Thêm sản phẩm vào giỏ hàng
    public function selectAddToCart($productId, $quantity)
    {
        return $this->gioHangController->addToCart($productId, $quantity);
    }

    // Kiểm tra đăng nhập để hiển thị form đánh giá
    public function selectDanhGia()
    {
        if (isset($_SESSION['customerId'], $_SESSION['role'])
            && $_SESSION['role'] == 'KHACHHANG')
        {
            return true;
        }

        return false;
    }

    // Gửi đánh giá sản phẩm
    public function danhGia($productId, $comment, $rating)
    {
        return $this->danhGiaController->addReview($productId, $comment, $rating);
    }

    // Chọn đánh giá cần xóa
    public function selectXoaDanhGia($reviewId)
    {
        $this->reviewId = $reviewId;
    }

    // Xác nhận xóa đánh giá
    public function confirmXoa()
    {
        if ($this->reviewId == null)
        {
            return "Chưa chọn đánh giá cần xóa.";
        }

        $result = $this->danhGiaController->xuLyXoaDanhGia($this->reviewId);

        $this->reviewId = null;

        return $result;
    }

    // Hủy xóa đánh giá
    public function huyXoa()
    {
        $this->reviewId = null;

        return true;
    }
}
?>