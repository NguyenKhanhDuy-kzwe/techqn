<?php
declare(strict_types=1);

final class HeadphoneSpec extends Entity
{
    public function getHeadphoneSpec(string $productId): ?array
    {
        return $this->one('SELECT * FROM HeadphoneSpec WHERE productId = ?', [$productId]);
    }

    public function createHeadphoneSpec(string $productId, array $specData): void
    {
        $specData['productId'] = $productId;
        $this->insert(
            'HeadphoneSpec',
            $specData,
            ['productId', 'headphoneType', 'usageTime', 'weight', 'compatibleDevices', 'chargingPort']
        );
    }

    public function putHeadphoneSpec(string $productId, array $specData): bool
    {
        return $this->update(
            'HeadphoneSpec',
            $specData,
            ['headphoneType', 'usageTime', 'weight', 'compatibleDevices', 'chargingPort'],
            'productId = ?',
            [$productId]
        );
    }
}
