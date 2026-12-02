<?php
/**
 * Model Permission
 * Mengambil daftar izin akses granular yang dikelompokkan per modul.
 */

class Permission
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function allGroupedByModule(): array
    {
        $rows = $this->db->query('SELECT * FROM permissions ORDER BY id ASC')->fetchAll();
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['module']][] = $row;
        }
        return $grouped;
    }

    public function allIds(): array
    {
        return array_map('intval', $this->db->query('SELECT id FROM permissions')->fetchAll(PDO::FETCH_COLUMN));
    }

    public function getProtectedAdminIds(): array
    {
        $rows = $this->db->query("SELECT id FROM permissions WHERE slug IN ('rbac.view', 'rbac.manage')")->fetchAll(PDO::FETCH_COLUMN);
        return array_map('intval', $rows);
    }
}
