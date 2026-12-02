<?php
/**
 * Model Transaction
 * Menangani transaksi barang masuk/keluar serta proses approval yang mengubah stok secara atomik.
 */

class Transaction
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(string $type = '', string $status = '', string $search = ''): array
    {
        $sql = 'SELECT t.*,
                       i.code AS item_code, i.name AS item_name, i.stock AS current_stock,
                       u.symbol AS unit_symbol,
                       s.name AS supplier_name,
                       creator.full_name AS created_by_name,
                       approver.full_name AS approved_by_name
                FROM stock_transactions t
                INNER JOIN items i ON i.id = t.item_id
                INNER JOIN units u ON u.id = i.unit_id
                LEFT JOIN suppliers s ON s.id = t.supplier_id
                INNER JOIN users creator ON creator.id = t.user_id
                LEFT JOIN users approver ON approver.id = t.approved_by
                WHERE 1=1';
        $params = [];

        if (in_array($type, ['in', 'out'], true)) {
            $sql .= ' AND t.type = :type';
            $params['type'] = $type;
        }

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $sql .= ' AND t.status = :status';
            $params['status'] = $status;
        }

        if ($search !== '') {
            $sql .= ' AND (t.transaction_code LIKE :s_code OR i.name LIKE :s_item OR i.code LIKE :s_icode OR t.note LIKE :s_note)';
            $like = '%' . $search . '%';
            $params['s_code']  = $like;
            $params['s_item']  = $like;
            $params['s_icode'] = $like;
            $params['s_note']  = $like;
        }

        $sql .= ' ORDER BY t.transaction_date DESC, t.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT t.*, i.name AS item_name, i.code AS item_code, i.stock AS current_stock, u.symbol AS unit_symbol
                FROM stock_transactions t
                INNER JOIN items i ON i.id = t.item_id
                INNER JOIN units u ON u.id = i.unit_id
                WHERE t.id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Menghasilkan nomor transaksi otomatis, contoh: TRX-IN-20261202-001
     */
    public function generateNextCode(string $type, string $date): string
    {
        $typeCode = $type === 'in' ? 'IN' : 'OUT';
        $datePart = date('Ymd', strtotime($date) ?: time());
        $prefix = "TRX-{$typeCode}-{$datePart}-";

        $stmt = $this->db->prepare('SELECT transaction_code FROM stock_transactions WHERE transaction_code LIKE :prefix ORDER BY id DESC LIMIT 1');
        $stmt->execute(['prefix' => $prefix . '%']);
        $lastCode = $stmt->fetchColumn();

        $nextSeq = 1;
        if ($lastCode && preg_match('/-(\d+)$/', (string) $lastCode, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        }

        return $prefix . sprintf('%03d', $nextSeq);
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO stock_transactions
                (transaction_code, item_id, supplier_id, user_id, type, quantity, note, status, transaction_date)
                VALUES
                (:transaction_code, :item_id, :supplier_id, :user_id, :type, :quantity, :note, :status, :transaction_date)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'transaction_code' => $data['transaction_code'],
            'item_id'          => $data['item_id'],
            'supplier_id'      => $data['supplier_id'],
            'user_id'          => $data['user_id'],
            'type'             => $data['type'],
            'quantity'         => $data['quantity'],
            'note'             => $data['note'] ?: null,
            'status'           => 'pending',
            'transaction_date' => $data['transaction_date'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updatePending(int $id, array $data): bool
    {
        $sql = "UPDATE stock_transactions
                SET item_id = :item_id,
                    supplier_id = :supplier_id,
                    type = :type,
                    quantity = :quantity,
                    note = :note,
                    transaction_date = :transaction_date
                WHERE id = :id AND status = 'pending'";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'               => $id,
            'item_id'          => $data['item_id'],
            'supplier_id'      => $data['supplier_id'],
            'type'             => $data['type'],
            'quantity'         => $data['quantity'],
            'note'             => $data['note'] ?: null,
            'transaction_date' => $data['transaction_date'],
        ]);
    }

    public function deleteUnapproved(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM stock_transactions WHERE id = :id AND status != 'approved'");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Menyetujui transaksi dan memperbarui stok barang dalam satu transaksi database atomik
     */
    public function approve(int $id, int $approverId): array
    {
        try {
            $this->db->beginTransaction();

            $stmtTx = $this->db->prepare('SELECT * FROM stock_transactions WHERE id = :id FOR UPDATE');
            $stmtTx->execute(['id' => $id]);
            $tx = $stmtTx->fetch();

            if (!$tx) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Transaksi tidak ditemukan.'];
            }

            if ($tx['status'] !== 'pending') {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Transaksi ini sudah diproses sebelumnya.'];
            }

            $stmtItem = $this->db->prepare('SELECT id, name, stock FROM items WHERE id = :item_id FOR UPDATE');
            $stmtItem->execute(['item_id' => $tx['item_id']]);
            $item = $stmtItem->fetch();

            if (!$item) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Barang terkait tidak ditemukan.'];
            }

            $qty = (int) $tx['quantity'];
            $currentStock = (int) $item['stock'];

            if ($tx['type'] === 'out' && $currentStock < $qty) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Gagal approve: stok "' . $item['name'] . '" saat ini (' . $currentStock . ') tidak mencukupi untuk pengeluaran ' . $qty . '.',
                ];
            }

            $newStock = $tx['type'] === 'in' ? ($currentStock + $qty) : ($currentStock - $qty);

            $stmtUpdateItem = $this->db->prepare('UPDATE items SET stock = :stock WHERE id = :id');
            $stmtUpdateItem->execute([
                'stock' => $newStock,
                'id'    => $item['id'],
            ]);

            $stmtUpdateTx = $this->db->prepare("UPDATE stock_transactions SET status = 'approved', approved_by = :approved_by WHERE id = :id");
            $stmtUpdateTx->execute([
                'approved_by' => $approverId,
                'id'          => $id,
            ]);

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Transaksi ' . $tx['transaction_code'] . ' disetujui. Stok "' . $item['name'] . '" kini menjadi ' . $newStock . '.',
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['success' => false, 'message' => 'Terjadi kesalahan saat menyetujui transaksi.'];
        }
    }

    public function reject(int $id, int $approverId): array
    {
        $tx = $this->find($id);
        if (!$tx) {
            return ['success' => false, 'message' => 'Transaksi tidak ditemukan.'];
        }

        if ($tx['status'] !== 'pending') {
            return ['success' => false, 'message' => 'Hanya transaksi berstatus pending yang dapat ditolak.'];
        }

        $stmt = $this->db->prepare("UPDATE stock_transactions SET status = 'rejected', approved_by = :approved_by WHERE id = :id AND status = 'pending'");
        $stmt->execute([
            'approved_by' => $approverId,
            'id'          => $id,
        ]);

        return [
            'success' => true,
            'message' => 'Transaksi ' . $tx['transaction_code'] . ' berhasil ditolak (stok tidak berubah).',
        ];
    }
}
