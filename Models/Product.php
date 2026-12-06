<?php
declare(strict_types=1);

final class Product extends Entity
{
    private const SELECT_WITH_RATING = 'SELECT p.*, (SELECT AVG(r.rating) FROM Review r WHERE r.productId = p.productId) AS avgRating, (SELECT COUNT(*) FROM Review r WHERE r.productId = p.productId) AS reviewCount FROM Product p';

    public function getProduct(): array
    {
        return $this->all(self::SELECT_WITH_RATING . ' ORDER BY p.productName');
    }

    public function getProductDetail(string $productId): ?array
    {
        return $this->one('SELECT * FROM Product WHERE productId = ?', [$productId]);
    }

    public function getProductByCategory(string $categoryId): array
    {
        return $this->all('SELECT * FROM Product WHERE categoryId = ?', [$categoryId]);
    }

    public function getFilterProduct(array $filters, string $keyword = ''): array
    {
        $where = [];
        $args  = [];

        $map = [
            'categoryId' => ['p.categoryId', '='],
            'brand'      => ['p.brand', '='],
            'minPrice'   => ['p.price', '>='],
            'maxPrice'   => ['p.price', '<='],
        ];

        foreach ($map as $key => [$column, $operator]) {
            if (isset($filters[$key]) && $filters[$key] !== '') {
                $where[] = "$column $operator ?";
                $args[]  = $filters[$key];
            }
        }

        if ($keyword !== '') {
            $where[] = '(p.productName LIKE ? OR p.productId LIKE ? OR p.brand LIKE ?)';
            $like = '%' . $keyword . '%';
            array_push($args, $like, $like, $like);
        }

        $sql = self::SELECT_WITH_RATING
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY p.productName';

        return $this->all($sql, $args);
    }

    public function getSearchProduct(string $keyword): array
    {
        $like = '%' . $keyword . '%';
        return $this->all(
            self::SELECT_WITH_RATING . ' WHERE p.productName LIKE ? OR p.productId LIKE ? OR p.brand LIKE ? ORDER BY p.productName',
            [$like, $like, $like]
        );
    }

    public function createProduct(array $productData): string
    {
        $productData['productId'] ??= $this->id();
        $this->insert(
            'Product',
            $productData,
            ['productId', 'productName', 'categoryId', 'brand', 'description', 'price', 'imagePath', 'stockQuantity', 'status']
        );
        return $productData['productId'];
    }

    public function putProduct(string $productId, array|int $productData): bool
    {
        if (is_int($productData)) {
            $productData = ['stockQuantity' => $productData];
        }
        return $this->update(
            'Product',
            $productData,
            ['productName', 'categoryId', 'brand', 'description', 'price', 'imagePath', 'stockQuantity', 'status'],
            'productId = ?',
            [$productId]
        );
    }

    public function deleteProduct(string $productId): bool
    {
        return $this->run('DELETE FROM Product WHERE productId = ?', [$productId])->rowCount() > 0;
    }

    public function lockProduct(string $productId): ?array
    {
        return $this->one('SELECT * FROM Product WHERE productId = ? FOR UPDATE', [$productId]);
    }

    public function getBestSelling(): array
    {
        return $this->all(
            "SELECT p.*,
                    (SELECT AVG(r.rating) FROM Review r WHERE r.productId = p.productId) AS avgRating,
                    (SELECT COUNT(*) FROM Review r WHERE r.productId = p.productId) AS reviewCount,
                    COALESCE(s.sold, 0) AS sold
             FROM Product p
             LEFT JOIN (
                 SELECT i.productId, SUM(i.quantity) AS sold
                 FROM OrderItem i
                 JOIN `Order` o ON o.orderId = i.orderId
                 WHERE o.order_status = 'Đã giao hàng'
                 GROUP BY i.productId
             ) s ON s.productId = p.productId
             ORDER BY sold DESC, p.productName"
        );
    }
}
