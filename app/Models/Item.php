<?php
/**
 * Model Item
 * Menangani operasi database untuk master data barang ATK (tabel items).
 */

class Item
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Mengambil daftar barang dengan filter pencarian, kategori, dan status stok menipis
     */
    public function all(string $search = '', ?int $categoryId = null, bool $lowStockOnly = false): array
    {
        $sql = 'SELECT i.*, c.name AS category_name, u.name AS unit_name, u.symbol AS unit_symbol
                FROM items i
                INNER JOIN categories c ON c.id = i.category_id
                INNER JOIN units u ON u.id = i.unit_id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (i.code LIKE :search_code OR i.name LIKE :search_name OR i.location LIKE :search_loc)';
            $like = '%' . $search . '%';
            $params['search_code'] = $like;
            $params['search_name'] = $like;
            $params['search_loc']  = $like;
        }

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= ' AND i.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($lowStockOnly) {
            $sql .= ' AND i.stock <= i.min_stock';
        }

        $sql .= ' ORDER BY i.code ASC, i.name ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT i.*, c.name AS category_name, u.symbol AS unit_symbol
                FROM items i
                INNER JOIN categories c ON c.id = i.category_id
                INNER JOIN units u ON u.id = i.unit_id
                WHERE i.id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function existsByCode(string $code, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM items WHERE UPPER(code) = UPPER(:code)';
        $params = ['code' => $code];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Membuat saran kode barang berikutnya (contoh: ATK-009)
     */
    public function generateNextCode(): string
    {
        $lastCode = $this->db->query("SELECT code FROM items WHERE code LIKE 'ATK-%' ORDER BY id DESC LIMIT 1")->fetchColumn();
        if ($lastCode && preg_match('/^ATK-(\d+)$/i', (string) $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
            return sprintf('ATK-%03d', $nextNumber);
        }

        $count = (int) $this->db->query('SELECT COUNT(*) FROM items')->fetchColumn();
        return sprintf('ATK-%03d', $count + 1);
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO items (code, name, category_id, unit_id, stock, min_stock, location, description)
                VALUES (:code, :name, :category_id, :unit_id, :stock, :min_stock, :location, :description)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'code'        => $data['code'],
            'name'        => $data['name'],
            'category_id' => $data['category_id'],
            'unit_id'     => $data['unit_id'],
            'stock'       => $data['stock'],
            'min_stock'   => $data['min_stock'],
            'location'    => $data['location'] ?: null,
            'description' => $data['description'] ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE items
                SET code = :code,
                    name = :name,
                    category_id = :category_id,
                    unit_id = :unit_id,
                    stock = :stock,
                    min_stock = :min_stock,
                    location = :location,
                    description = :description
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'          => $id,
            'code'        => $data['code'],
            'name'        => $data['name'],
            'category_id' => $data['category_id'],
            'unit_id'     => $data['unit_id'],
            'stock'       => $data['stock'],
            'min_stock'   => $data['min_stock'],
            'location'    => $data['location'] ?: null,
            'description' => $data['description'] ?: null,
        ]);
    }

    public function countTransactions(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM stock_transactions WHERE item_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM items WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
