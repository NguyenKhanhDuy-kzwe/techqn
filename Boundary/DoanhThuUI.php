<?php
declare(strict_types=1);

final class DoanhThuUI
{
    public function __construct(private PDO $db)
    {
    }

    public function selectBaoCaoDoanhThu(): void
    {
        Auth::requirePermission($this->db, 'accounting');
        $from = (string)($_GET['from'] ?? date('Y-m-01'));
        $to   = (string)($_GET['to'] ?? date('Y-m-d'));
        $error = '';
        $report = null;

        try {
            $report = $this->xemBaoCao($from, $to);
        } catch (DomainException $e) {
            $error = $e->getMessage();
        }

        $screen = 'revenue';
        require __DIR__ . '/../Views/management1112.php';
    }

    public function xemBaoCao(string $fromDate, string $toDate): array
    {
        return (new DoanhThuController($this->db))->viewRevenueReport($fromDate, $toDate);
    }
}
