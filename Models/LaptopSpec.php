<?php
declare(strict_types=1);

final class LaptopSpec extends Entity
{
    public function getLaptopSpec(string $productId): ?array
    {
        return $this->one('SELECT * FROM LaptopSpec WHERE productId = ?', [$productId]);
    }

    public function createLaptopSpec(string $productId, array $specData): void
    {
        $specData['productId'] = $productId;
        $this->insert(
            'LaptopSpec',
            $specData,
            ['productId', 'cpu', 'ram', 'storage', 'graphicsCard', 'display', 'webcam', 'bluetooth', 'battery', 'weight', 'operatingSystem']
        );
    }

    public function putLaptopSpec(string $productId, array $specData): bool
    {
        return $this->update(
            'LaptopSpec',
            $specData,
            ['cpu', 'ram', 'storage', 'graphicsCard', 'display', 'webcam', 'bluetooth', 'battery', 'weight', 'operatingSystem'],
            'productId = ?',
            [$productId]
        );
    }
}
