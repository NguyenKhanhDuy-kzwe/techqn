<?php
declare(strict_types=1);

final class DoanhThuController
{
    public function __construct(private PDO $db)
    {
    }

    private function validateDateRange(string $from, string $to): void
    {
        foreach ([$from, $to] as $dateStr) {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateStr);
            if (!$date || $date->format('Y-m-d') !== $dateStr) {
                throw new DomainException('Định dạng ngày không hợp lệ.');
            }
        }

        if ($from > $to) {
            throw new DomainException('Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.');
        }
    }

    public function viewRevenueReport(string $fromDate, string $toDate): array
    {
        $this->validateDateRange($fromDate, $toDate);
        $rows = (new Payment($this->db))->getPaymentByDate($fromDate, $toDate, 'Đã thanh toán');

        return [
            'rows'  => $rows,
            'total' => $this->tinhDoanhThu($rows),
        ];
    }

    public function tinhDoanhThu(array $rows): float
    {
        return array_sum(array_map(fn($row) => (float)$row['paidAmount'], $rows));
    }

    public function getBaoCao(string $fromDate, string $toDate, string $categoryId = ''): array
    {
        $this->validateDateRange($fromDate, $toDate);
        $orders = (new Order($this->db))->getOrderByDate($fromDate, $toDate);
        $itemModel = new OrderItem($this->db);
        $productModel = new Product($this->db);

        $rows = [];
        foreach ($orders as $order) {
            foreach ($itemModel->getOrderItem($order['orderId']) as $item) {
                $product = $productModel->getProductDetail($item['productId']);
                if ($categoryId !== '' && ($product['categoryId'] ?? '') !== $categoryId) {
                    continue;
                }

                $rows[] = [
                    'orderId'  => $order['orderId'],
                    'status'   => $order['order_status'],
                    'product'  => $product['productName'] ?? $item['productId'],
                    'quantity' => (int)$item['quantity'],
                    'amount'   => (float)$item['unitPrice'] * (int)$item['quantity'],
                ];
            }
        }

        return [
            'rows'    => $rows,
            'summary' => $this->tinhThongKe($rows),
        ];
    }

    public function tinhThongKe(array $rows): array
    {
        $summary = [];
        $countedOrders = [];

        foreach ($rows as $row) {
            $status = $row['status'];
            $summary[$status] ??= [
                'orders'   => 0,
                'quantity' => 0,
                'amount'   => 0,
            ];

            if (!isset($countedOrders[$row['orderId']])) {
                $summary[$status]['orders']++;
                $countedOrders[$row['orderId']] = true;
            }

            $summary[$status]['quantity'] += (int)$row['quantity'];
            $summary[$status]['amount'] += $row['amount'];
        }

        return $summary;
    }
}
