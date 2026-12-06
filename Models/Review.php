<?php
declare(strict_types=1);

final class Review extends Entity
{
    public function getReview(int $reviewId): ?array
    {
        return $this->one('SELECT * FROM Review WHERE reviewId = ?', [$reviewId]);
    }

    public function getReviewByProduct(string $productId): array
    {
        return $this->all('SELECT * FROM Review WHERE productId = ?', [$productId]);
    }

    public function createReview(string $productId, int $customerId, string $comment, int $rating): int
    {
        $this->run(
            'INSERT INTO Review (productId, customerId, comment, rating) VALUES (?, ?, ?, ?)',
            [$productId, $customerId, $comment, $rating]
        );
        return (int)$this->db->lastInsertId();
    }

    public function deleteReview(int $reviewId, int $customerId): bool
    {
        return $this->run('DELETE FROM Review WHERE reviewId = ? AND customerId = ?', [$reviewId, $customerId])->rowCount() > 0;
    }
}
