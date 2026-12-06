<?php
declare(strict_types=1);

final class QuanLyHoaDonUI
{
    public function __construct(private PDO $db)
    {
    }

    public function selectTraCuuDonHang(): void
    {
        Auth::requirePermission($this->db, 'accounting');
        $controller = new HoaDonController($this->db);
        $error = '';
        $id = (string)($_GET['id'] ?? '');
        $invoice = null;

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Auth::verify();
                $controller->xuLyCapNhatThanhToan($id, (string)($_POST['status'] ?? ''));
            }
            if ($id !== '') {
                $invoice = $controller->viewHoaDonDetail($id);
            }
        } catch (DomainException $e) {
            $error = $e->getMessage();
        }

        $orders = $controller->getListOrder();
        $screen = 'invoice';
        require __DIR__ . '/../Views/management910.php';
    }
}
