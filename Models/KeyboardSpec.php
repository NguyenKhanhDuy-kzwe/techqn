<?php
declare(strict_types=1);

final class KeyboardSpec extends Entity
{
    public function getKeyboardSpec(string $productId): ?array
    {
        return $this->one('SELECT * FROM KeyboardSpec WHERE productId = ?', [$productId]);
    }

    public function createKeyboardSpec(string $productId, array $specData): void
    {
        $specData['productId'] = $productId;
        $this->insert(
            'KeyboardSpec',
            $specData,
            ['productId', 'keyboardType', 'connectionType', 'connectionRange', 'keyCount', 'compatibleOS', 'compatibleProducts', 'connectionPort']
        );
    }

    public function putKeyboardSpec(string $productId, array $specData): bool
    {
        return $this->update(
            'KeyboardSpec',
            $specData,
            ['keyboardType', 'connectionType', 'connectionRange', 'keyCount', 'compatibleOS', 'compatibleProducts', 'connectionPort'],
            'productId = ?',
            [$productId]
        );
    }
}
