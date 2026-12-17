<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/ReservationDao.php';
require_once __DIR__ . '/../dao/UserDao.php';

class ReservationService extends BaseService
{
    private UserDao $userDao;

    public function __construct()
    {
        parent::__construct(new ReservationDao());
        $this->userDao = new UserDao();
    }

    public function getOne(int $id, array $user): array
    {
        $row = $this->getById($id);
        $this->checkOwner((int) $row['user_id'], $user);
        return $row;
    }

    public function getByUserId(int $userId, array $user): array
    {
        $this->checkOwner($userId, $user);
        if (!$this->userDao->getById($userId)) {
            throw new AppException('User not found', 404);
        }
        return $this->dao->getByUserId($userId);
    }

    public function createReservation(array $data, array $user): array
    {
        if (!$this->isAdmin($user)) {
            $data['user_id'] = $user['id']; // from the token, never from the body
            $data['status'] = 'pending';
        }
        $data['user_id'] = $data['user_id'] ?? $user['id'];
        $this->requireFields($data, ['user_id', 'reservation_date', 'reservation_time', 'party_size']);
        $data = $this->validatedPayload($data, true);
        $this->checkNotPast($data);
        return $this->dao->insert($data);
    }

    public function updateReservation(int $id, array $data, array $user): array
    {
        $this->getOne($id, $user);
        $customer = !$this->isAdmin($user);
        if ($customer) {
            // Customers can cancel; any other change must be confirmed by staff again
            unset($data['user_id']);
            $data['status'] = ($data['status'] ?? '') === 'cancelled' ? 'cancelled' : 'pending';
        }
        $data = $this->validatedPayload($data, false);
        if ($customer) {
            $this->checkNotPast($data);
        }
        $this->dao->update($id, $data);
        return $this->getById($id);
    }

    private function checkNotPast(array $data): void
    {
        if (isset($data['reservation_date']) && $data['reservation_date'] < date('Y-m-d')) {
            throw new AppException('reservation_date cannot be in the past');
        }
    }

    private function validatedPayload(array $data, bool $creating): array
    {
        $data = $this->only($data, ['user_id', 'reservation_date', 'reservation_time', 'party_size', 'status', 'notes']);
        if (isset($data['user_id'])) {
            $data['user_id'] = $this->requireInt($data['user_id'], 'user_id');
            if (!$this->userDao->getById($data['user_id'])) {
                throw new AppException('User not found', 400);
            }
        }
        if (isset($data['reservation_date'])) {
            $date = DateTime::createFromFormat('Y-m-d', $data['reservation_date']);
            if (!$date || $date->format('Y-m-d') !== $data['reservation_date']) {
                throw new AppException('reservation_date must be YYYY-MM-DD');
            }
        }
        if (isset($data['reservation_time'])) {
            $time = DateTime::createFromFormat('H:i:s', $data['reservation_time']);
            if (!$time || $time->format('H:i:s') !== $data['reservation_time']) {
                $time = DateTime::createFromFormat('H:i', $data['reservation_time']);
            }
            if (!$time) {
                throw new AppException('reservation_time must be HH:MM or HH:MM:SS');
            }
            $data['reservation_time'] = $time->format('H:i:s');
        }
        if (isset($data['party_size'])) {
            $size = (int) $data['party_size'];
            if ($size < 1 || $size > 20) {
                throw new AppException('party_size must be between 1 and 20');
            }
            $data['party_size'] = $size;
        }
        if (isset($data['status']) && !in_array($data['status'], ['pending', 'confirmed', 'cancelled'], true)) {
            throw new AppException('Invalid reservation status');
        } elseif ($creating) {
            $data['status'] = $data['status'] ?? 'pending';
        }
        return $data;
    }
}
