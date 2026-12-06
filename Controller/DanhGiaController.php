<?php
declare(strict_types=1);

final class DanhGiaController
{
    public function __construct(private PDO $db)
    {
    }

    private function customerId(): int
    {
        $account = Auth::requirePermission($this->db, 'customer');
        $customer = (new Customer($this->db))->getCustomer((int)$account['accountId']);
        return (int)($customer['customerId'] ?? 0);
    }

    public function addReview(string $productId, string $comment, int $rating): int
    {
        $customerId = $this->customerId();
        $cleanComment = trim($comment);

        if ($rating < 1 || $rating > 5 || $cleanComment === '' || strlen($cleanComment) > 4000) {
            throw new DomainException('Nội dung hoặc số sao đánh giá không hợp lệ.');
        }

        $orders = (new Order($this->db))->getOrderByCustomer($customerId);
        $orderItemModel = new OrderItem($this->db);

        foreach ($orders as $order) {
            if ($order['order_status'] === 'Đã giao hàng') {
                foreach ($orderItemModel->getOrderItem($order['orderId']) as $item) {
                    if ($item['productId'] === $productId) {
                        return (new Review($this->db))->createReview($productId, $customerId, $cleanComment, $rating);
                    }
                }
            }
        }

        throw new DomainException('Chỉ được đánh giá sản phẩm thuộc đơn hàng đã giao thành công.');
    }

    public function xuLyXoaDanhGia(int $reviewId): void
    {
        $customerId = $this->customerId();
        $reviewModel = new Review($this->db);
        $review = $reviewModel->getReview($reviewId);

        if ((int)($review['customerId'] ?? 0) !== $customerId || !$reviewModel->deleteReview($reviewId, $customerId)) {
            throw new DomainException('Không có quyền xóa đánh giá này.');
        }
    }
}
