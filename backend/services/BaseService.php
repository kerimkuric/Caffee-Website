<?php
require_once __DIR__ . '/../dao/BaseDao.php';
require_once __DIR__ . '/AppException.php';

class BaseService
{
    public function __construct(protected BaseDao $dao)
    {
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): array
    {
        $row = $this->dao->getById($id);
        if (!$row) {
            throw new AppException('Resource not found', 404);
        }
        return $row;
    }

    public function create(array $data): array
    {
        return $this->dao->insert($data);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);
        $this->dao->update($id, $data);
        return $this->dao->getById($id);
    }

    public function delete(int $id): bool
    {
        $this->getById($id);
        return $this->dao->delete($id);
    }

    /** Admins get every row, everyone else only their own (DAO must have getByUserId) */
    public function getAllFor(array $user): array
    {
        return $this->isAdmin($user) ? $this->dao->getAll() : $this->dao->getByUserId($user['id']);
    }

    protected function isAdmin(array $user): bool
    {
        return $user['role'] === 'admin';
    }

    /** Ownership check: 403 unless the data belongs to the user (admins may see everything) */
    public function checkOwner(int $ownerId, array $user): void
    {
        if ($ownerId !== (int) $user['id'] && !$this->isAdmin($user)) {
            throw new AppException('You can only access your own data', 403);
        }
    }

    protected function requireFields(array $data, array $fields): void
    {
        foreach ($fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '' || is_array($data[$field])) {
                throw new AppException("Field '$field' is required");
            }
        }
    }

    protected function only(array $data, array $allowed): array
    {
        $filtered = array_intersect_key($data, array_flip($allowed));
        if ($filtered === []) {
            throw new AppException('No valid fields provided');
        }
        return $filtered;
    }

    protected function requireInt($value, string $field): int
    {
        if (!is_numeric($value) || (int) $value < 1) {
            throw new AppException("Field '$field' must be a positive integer");
        }
        return (int) $value;
    }
}
