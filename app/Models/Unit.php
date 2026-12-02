<?php
/**
 * Model Unit
 * Menangani operasi database untuk tabel units (satuan barang).
 */

class Unit
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(): array
    {
        $sql = 'SELECT u.id, u.name, u.symbol, u.created_at, COUNT(i.id) AS item_count
                FROM units u
                LEFT JOIN items i ON i.unit_id = u.id
                GROUP BY u.id, u.name, u.symbol, u.created_at
                ORDER BY u.name ASC';

        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM units WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function existsByName(string $name, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM units WHERE LOWER(name) = LOWER(:name)';
        $params = ['name' => $name];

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
        $stmt = $this->db->prepare('INSERT INTO units (name, symbol) VALUES (:name, :symbol)');
        $stmt->execute([
            'name'   => $data['name'],
            'symbol' => $data['symbol'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE units SET name = :name, symbol = :symbol WHERE id = :id');
        return $stmt->execute([
            'id'     => $id,
            'name'   => $data['name'],
            'symbol' => $data['symbol'],
        ]);
    }

    public function countItems(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM items WHERE unit_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM units WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
