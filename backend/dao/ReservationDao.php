<?php
require_once __DIR__ . '/BaseDao.php';

class ReservationDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('reservations');
    }

    /** All reservations with the guest name */
    public function getAll(): array
    {
        return $this->connection->query(
            "SELECT r.*, CONCAT(u.first_name, ' ', u.last_name) AS user_name
             FROM reservations r
             INNER JOIN users u ON u.id = r.user_id
             ORDER BY r.reservation_date, r.reservation_time"
        )->fetchAll();
    }

    public function getByUserId(int $userId): array
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM reservations WHERE user_id = :user_id ORDER BY reservation_date, reservation_time'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
}
