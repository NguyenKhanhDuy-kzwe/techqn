<?php
declare(strict_types=1);

final class SanPhamController
{
    public const SPECS = [
        'LaptopSpec'    => ['cpu', 'ram', 'storage', 'graphicsCard', 'display', 'webcam', 'bluetooth', 'battery', 'weight', 'operatingSystem'],
        'PCSpec'        => ['cpu', 'coreCount', 'threadCount', 'cpuSpeed', 'gpu', 'ram', 'ramType', 'storage', 'chipset'],
        'KeyboardSpec'  => ['keyboardType', 'connectionType', 'connectionRange', 'keyCount', 'compatibleOS', 'compatibleProducts', 'connectionPort'],
        'HeadphoneSpec' => ['headphoneType', 'usageTime', 'weight', 'compatibleDevices', 'chargingPort'],
    ];

    public function __construct(private PDO $db)
    {
    }

    public function hienThiListProduct(): array
    {
        return (new Product($this->db))->getProduct();
    }

    public function hienThiProductDetail(string $productId): ?array
    {
        return (new Product($this->db))->getProductDetail($productId);
    }

    public function filterProduct(array $filters, string $keyword = ''): array
    {
        return (new Product($this->db))->getFilterProduct($filters, $keyword);
    }

    public function searchProduct(string $keyword): array
    {
        return (new Product($this->db))->getSearchProduct($keyword);
    }

    public function getCategories(): array
    {
        return (new Category($this->db))->getCategory();
    }

    public function getSpecs(string $productId): array
    {
        foreach (['LaptopSpec', 'PCSpec', 'HeadphoneSpec', 'KeyboardSpec'] as $specClass) {
            $row = (new $specClass($this->db))->{'get' . $specClass}($productId);
            if ($row) {
                unset($row['productId']);
                return $row;
            }
        }
        return [];
    }

    private function validate(array $data): array
    {
        foreach (['productName', 'categoryId', 'brand', 'description'] as $key) {
            $data[$key] = trim((string)($data[$key] ?? ''));
        }

        $validCategories = array_column($this->getCategories(), 'categoryId');

        if (
            $data['productName'] === ''
            || strlen($data['productName']) > 400
            || strlen($data['brand']) > 200
            || !in_array($data['categoryId'], $validCategories, true)
            || !preg_match('/^\d{1,15}(\.\d{1,2})?$/D', (string)($data['price'] ?? ''))
            || !preg_match('/^\d{1,9}$/D', (string)($data['stockQuantity'] ?? ''))
        ) {
            throw new DomainException('Dữ liệu sản phẩm không hợp lệ.');
        }

        $data['status'] = (int)$data['stockQuantity'] > 0 ? 'Còn Hàng' : 'Hết Hàng';
        return $data;
    }

    private function saveSpec(string $productId, array $spec): void
    {
        $type = (string)($spec['type'] ?? '');
        if (!isset(self::SPECS[$type])) {
            throw new DomainException('Vui lòng chọn loại thông số kỹ thuật.');
        }

        $data = [];
        foreach (self::SPECS[$type] as $field) {
            $value = trim((string)($spec[$field] ?? ''));
            if (strlen($value) > 100) {
                throw new DomainException('Giá trị thông số kỹ thuật quá dài.');
            }
            $data[$field] = $value;
        }

        foreach (self::SPECS as $specClass => $fields) {
            if ($specClass !== $type) {
                $stmt = $this->db->prepare("DELETE FROM `$specClass` WHERE productId = ?");
                $stmt->execute([$productId]);
            }
        }

        $model = new $type($this->db);
        if ($model->{'get' . $type}($productId)) {
            $model->{'put' . $type}($productId, $data);
        } else {
            $model->{'create' . $type}($productId, $data);
        }
    }

    public function xuLyThemSanPham(array $productData, array $specData): string
    {
        Auth::requirePermission($this->db, 'catalog');
        $validated = $this->validate($productData);

        $this->db->beginTransaction();
        try {
            $productId = (new Product($this->db))->createProduct($validated);
            $this->saveSpec($productId, $specData);
            $this->db->commit();
            return $productId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function xuLyCapNhatSanPham(string $productId, array $productData, array $specData): void
    {
        Auth::requirePermission($this->db, 'catalog');
        $validated = $this->validate($productData);

        $this->db->beginTransaction();
        try {
            $productModel = new Product($this->db);
            if (!$productModel->lockProduct($productId)) {
                throw new DomainException('Không tìm thấy sản phẩm.');
            }
            $productModel->putProduct($productId, $validated);
            $this->saveSpec($productId, $specData);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function xuLyXoaSanPham(string $productId): bool
    {
        Auth::requirePermission($this->db, 'catalog');

        $this->db->beginTransaction();
        try {
            $productModel = new Product($this->db);
            if (!$productModel->lockProduct($productId)) {
                throw new DomainException('Không tìm thấy sản phẩm.');
            }
            if ((new OrderItem($this->db))->getOrderItemByProduct($productId)) {
                throw new DomainException('Sản phẩm đã phát sinh giao dịch, không thể xóa.');
            }
            $result = $productModel->deleteProduct($productId);
            $this->db->commit();
            return $result;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
