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
}
