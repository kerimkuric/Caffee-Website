<?php
require_once __DIR__ . '/BaseDao.php';

class DashboardDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('orders');
    }

    public function getAdminStats(): array
    {
        return $this->connection->query(
            "SELECT
                (SELECT COUNT(*) FROM orders WHERE status IN ('pending', 'preparing', 'ready')) AS open_orders,
                (SELECT COUNT(*) FROM reservations WHERE status = 'pending') AS pending_reservations,
                (SELECT COUNT(*) FROM products) AS products,
                (SELECT COUNT(*) FROM users) AS users"
        )->fetch();
    }

    public function getCustomerStats(int $userId): array
    {
        $stmt = $this->connection->prepare(
            "SELECT
                (SELECT COUNT(*) FROM orders WHERE user_id = :u1) AS my_orders,
                (SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = :u2 AND status <> 'cancelled') AS total_spent,
                (SELECT COUNT(*) FROM reservations
                    WHERE user_id = :u3 AND reservation_date >= CURDATE() AND status <> 'cancelled') AS upcoming_reservations,
                (SELECT COUNT(*) FROM reviews WHERE user_id = :u4) AS my_reviews"
        );
        $stmt->execute(['u1' => $userId, 'u2' => $userId, 'u3' => $userId, 'u4' => $userId]);
        return $stmt->fetch();
    }
}
