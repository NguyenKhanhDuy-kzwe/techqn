<?php
declare(strict_types=1);

final class PCSpec extends Entity
{
    public function getPCSpec(string $productId): ?array
    {
        return $this->one('SELECT * FROM PCSpec WHERE productId = ?', [$productId]);
    }

    public function createPCSpec(string $productId, array $specData): void
    {
        $specData['productId'] = $productId;
        $this->insert(
            'PCSpec',
            $specData,
            ['productId', 'cpu', 'coreCount', 'threadCount', 'cpuSpeed', 'gpu', 'ram', 'ramType', 'storage', 'chipset']
        );
    }

    public function putPCSpec(string $productId, array $specData): bool
    {
        return $this->update(
            'PCSpec',
            $specData,
            ['cpu', 'coreCount', 'threadCount', 'cpuSpeed', 'gpu', 'ram', 'ramType', 'storage', 'chipset'],
            'productId = ?',
            [$productId]
        );
    }
}
