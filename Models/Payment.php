<?php
declare(strict_types=1);

final class Payment extends Entity
{
    public function getPayment(string $orderId): ?array
    {
        return $this->one('SELECT * FROM Payment WHERE orderId = ?', [$orderId]);
    }

    public function createPayment(string $orderId, string $paymentMethod): string
    {
        $id = $this->id();
        $this->run('INSERT INTO Payment (paymentId, orderId, paymentMethod) VALUES (?, ?, ?)', [$id, $orderId, $paymentMethod]);
        return $id;
    }

    public function putPaymentStatus(string $orderId, string $paymentStatus): bool
    {
        $sql = "UPDATE Payment p
                JOIN `Order` o ON p.orderId = o.orderId
                SET p.paymentStatus = ?,
                    p.paidAmount = CASE WHEN ? = 'Đã thanh toán' THEN o.totalPayment ELSE 0 END,
                    p.paymentDate = CASE WHEN ? = 'Đã thanh toán' THEN COALESCE(p.paymentDate, NOW()) ELSE NULL END
                WHERE p.orderId = ?";

        return $this->run($sql, [$paymentStatus, $paymentStatus, $paymentStatus, $orderId])->rowCount() > 0;
    }

    public function getPaymentByDate(string $fromDate, string $toDate, string $paymentStatus): array
    {
        return $this->all(
            'SELECT * FROM Payment WHERE paymentDate >= ? AND paymentDate < DATE_ADD(?, INTERVAL 1 DAY) AND paymentStatus = ?',
            [$fromDate, $toDate, $paymentStatus]
        );
    }
}
