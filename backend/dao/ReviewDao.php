<?php
require_once __DIR__ . '/BaseDao.php';

class ReviewDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('reviews');
    }

    /** All reviews. Public, so only "Amina H." and not the full name */
    public function getAll(): array
    {
        return $this->connection->query(
            "SELECT r.*, CONCAT(u.first_name, ' ', LEFT(u.last_name, 1), '.') AS user_name,
                    p.name AS product_name
             FROM reviews r
             INNER JOIN users u ON u.id = r.user_id
             LEFT JOIN products p ON p.id = r.product_id
             ORDER BY r.created_at DESC"
        )->fetchAll();
    }

    public function getByUserId(int $userId): array
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM reviews WHERE user_id = :user_id ORDER BY created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function getByProductId(int $productId): array
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM reviews WHERE product_id = :product_id ORDER BY created_at DESC'
        );
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }
}
