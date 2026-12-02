<?php
/**
 * Model Supplier
 * Menangani operasi database untuk tabel suppliers.
 */

class Supplier
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(string $search = ''): array
    {
        $sql = 'SELECT s.*, COUNT(t.id) AS tx_count
                FROM suppliers s
                LEFT JOIN stock_transactions t ON t.supplier_id = s.id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (s.name LIKE :s_name OR s.contact_person LIKE :s_pic OR s.phone LIKE :s_phone OR s.address LIKE :s_addr)';
            $like = '%' . $search . '%';
            $params['s_name']  = $like;
            $params['s_pic']   = $like;
            $params['s_phone'] = $like;
            $params['s_addr']  = $like;
        }

        $sql .= ' GROUP BY s.id, s.name, s.contact_person, s.phone, s.email, s.address, s.created_at
                  ORDER BY s.name ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM suppliers WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO suppliers (name, contact_person, phone, email, address)
                VALUES (:name, :contact_person, :phone, :email, :address)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name'           => $data['name'],
            'contact_person' => $data['contact_person'] ?: null,
            'phone'          => $data['phone'] ?: null,
            'email'          => $data['email'] ?: null,
            'address'        => $data['address'] ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE suppliers
                SET name = :name,
                    contact_person = :contact_person,
                    phone = :phone,
                    email = :email,
                    address = :address
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'             => $id,
            'name'           => $data['name'],
            'contact_person' => $data['contact_person'] ?: null,
            'phone'          => $data['phone'] ?: null,
            'email'          => $data['email'] ?: null,
            'address'        => $data['address'] ?: null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM suppliers WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
