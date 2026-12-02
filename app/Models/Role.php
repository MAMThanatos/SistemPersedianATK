<?php
/**
 * Model Role
 * Mengelola daftar role dan sinkronisasi matriks hak akses (role_permissions).
 */

class Role
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(): array
    {
        $sql = 'SELECT r.*,
                       (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id) AS user_count,
                       (SELECT COUNT(*) FROM role_permissions rp WHERE rp.role_id = r.id) AS permission_count
                FROM roles r
                ORDER BY r.id ASC';

        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function existsBySlug(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM roles WHERE LOWER(slug) = LOWER(:slug)';
        $params = ['slug' => $slug];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function makeSlug(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        $slug = trim($slug, '-');
        return $slug !== '' ? $slug : 'role-' . time();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO roles (name, slug, description) VALUES (:name, :slug, :description)');
        $stmt->execute([
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'description' => $data['description'] ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE roles SET name = :name, slug = :slug, description = :description WHERE id = :id');
        return $stmt->execute([
            'id'          => $id,
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'description' => $data['description'] ?: null,
        ]);
    }

    public function countUsers(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE role_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM roles WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Mengambil peta hak akses seluruh role: [role_id => [permission_id => true]]
     */
    public function getRolePermissionsMap(): array
    {
        $rows = $this->db->query('SELECT role_id, permission_id FROM role_permissions')->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['role_id']][(int) $row['permission_id']] = true;
        }
        return $map;
    }

    /**
     * Memperbarui hak akses untuk satu role secara atomik
     */
    public function syncPermissions(int $roleId, array $permissionIds): bool
    {
        try {
            $this->db->beginTransaction();

            $delStmt = $this->db->prepare('DELETE FROM role_permissions WHERE role_id = :role_id');
            $delStmt->execute(['role_id' => $roleId]);

            if (!empty($permissionIds)) {
                $insStmt = $this->db->prepare('INSERT INTO role_permissions (role_id, permission_id) VALUES (:role_id, :permission_id)');
                foreach (array_unique($permissionIds) as $permId) {
                    $insStmt->execute([
                        'role_id'       => $roleId,
                        'permission_id' => (int) $permId,
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }
}
