<?php
declare(strict_types=1);

final class HoaDonController
{
    public function __construct(private PDO $db)
    {
    }

    public function getListOrder(): array
    {
        Auth::requirePermission($this->db, 'accounting');
        return (new Order($this->db))->getOrder();
    }

    public function searchOrder(string $orderId): ?array
    {
        Auth::requirePermission($this->db, 'accounting');
        $order = (new Order($this->db))->getOrderDetail($orderId);
        if (!$order) {
            return null;
        }

        return [
            'order'   => $order,
            'payment' => (new Payment($this->db))->getPayment($orderId),
        ];
    }

    public function viewHoaDonDetail(string $orderId): array
    {
        $record = $this->searchOrder($orderId);
        if (!$record) {
            throw new DomainException('Không tìm thấy đơn hàng.');
        }

        $record['customer'] = (new Customer($this->db))->getCustomerById((int)$record['order']['customerId']);
        $record['items'] = (new OrderItem($this->db))->getOrderItem($orderId);

        $productModel = new Product($this->db);
        foreach ($record['items'] as &$item) {
            $product = $productModel->getProductDetail($item['productId']);
            $item['productName'] = $product['productName'] ?? $item['productId'];
        }
        unset($item);

        return $record;
    }

    public function xuLyCapNhatThanhToan(string $orderId, string $paymentStatus): void
    {
        Auth::requirePermission($this->db, 'accounting');

        if (!in_array($paymentStatus, ['Đã thanh toán', 'Chưa thanh toán'], true)) {
            throw new DomainException('Trạng thái thanh toán không hợp lệ.');
        }

        $this->db->beginTransaction();
        try {
            $order = (new Order($this->db))->lockOrder($orderId);
            if (
                !$order
                || $order['order_status'] === 'Đã hủy'
                || ($order['order_status'] === 'Đã giao hàng' && $paymentStatus !== 'Đã thanh toán')
                || ($paymentStatus === 'Đã thanh toán' && $order['order_status'] !== 'Đã giao hàng')
            ) {
                throw new DomainException('Đơn COD chỉ ghi nhận đã thanh toán khi giao hàng thành công.');
            }

            $paymentModel = new Payment($this->db);
            if (!$paymentModel->getPayment($orderId)) {
                $paymentModel->createPayment($orderId, 'COD');
            }
            $paymentModel->putPaymentStatus($orderId, $paymentStatus);

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
