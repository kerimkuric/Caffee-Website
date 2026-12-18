<?php
require_once __DIR__ . '/../dao/DashboardDao.php';

class DashboardService
{
    private DashboardDao $dao;

    public function __construct()
    {
        $this->dao = new DashboardDao();
    }

    /** Same URL, different data: admins get shop totals, customers their own numbers */
    public function getStats(array $user): array
    {
        return $user['role'] === 'admin'
            ? $this->dao->getAdminStats()
            : $this->dao->getCustomerStats($user['id']);
    }
}
