<?php
/**
 * Model User
 * Menangani query database yang berkaitan dengan tabel users dan relasinya ke roles.
 */

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Mengambil seluruh daftar pengguna beserta nama role-nya
     */
    public function all(string $search = ''): array
    {
        $sql = 'SELECT u.id, u.role_id, u.full_name, u.username, u.email, u.is_active, u.created_at,
                       r.name AS role_name, r.slug AS role_slug
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (u.full_name LIKE :s_name OR u.username LIKE :s_user OR u.email LIKE :s_email OR r.name LIKE :s_role)';
            $like = '%' . $search . '%';
            $params['s_name']  = $like;
            $params['s_user']  = $like;
            $params['s_email'] = $like;
            $params['s_role']  = $like;
        }

        $sql .= ' ORDER BY u.id ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Mengambil data user berdasarkan username beserta informasi role-nya
     */
    public function findByUsername(string $username): ?array
    {
        $sql = 'SELECT u.id, u.role_id, u.full_name, u.username, u.email, u.password_hash, u.is_active,
                       r.name AS role_name, r.slug AS role_slug
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                WHERE u.username = :username
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    /**
     * Mengambil data user berdasarkan ID beserta informasi role-nya
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT u.id, u.role_id, u.full_name, u.username, u.email, u.is_active,
                       r.name AS role_name, r.slug AS role_slug
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                WHERE u.id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function existsByUsername(string $username, ?int $excludeId = null): bool
    {
        return $this->existsByColumn('username', $username, $excludeId);
    }

    public function existsByEmail(string $email, ?int $excludeId = null): bool
    {
        return $this->existsByColumn('email', $email, $excludeId);
    }

    private function existsByColumn(string $column, string $value, ?int $excludeId = null): bool
    {
        $allowed = ['username', 'email'];
        if (!in_array($column, $allowed, true)) {
            return false;
        }

        $sql = "SELECT COUNT(*) FROM users WHERE LOWER($column) = LOWER(:val)";
        $params = ['val' => $value];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO users (role_id, full_name, username, email, password_hash, is_active)
                VALUES (:role_id, :full_name, :username, :email, :password_hash, :is_active)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'role_id'       => $data['role_id'],
            'full_name'     => $data['full_name'],
            'username'      => $data['username'],
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'is_active'     => $data['is_active'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $params = [
            'id'        => $id,
            'role_id'   => $data['role_id'],
            'full_name' => $data['full_name'],
            'username'  => $data['username'],
            'email'     => $data['email'],
            'is_active' => $data['is_active'],
        ];

        $passwordSql = '';
        if (!empty($data['password'])) {
            $passwordSql = ', password_hash = :password_hash';
            $params['password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        $sql = "UPDATE users
                SET role_id = :role_id,
                    full_name = :full_name,
                    username = :username,
                    email = :email,
                    is_active = :is_active
                    $passwordSql
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function countTransactions(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM stock_transactions WHERE user_id = :uid OR approved_by = :aid');
        $stmt->execute(['uid' => $id, 'aid' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
