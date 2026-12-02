<?php
/**
 * Model Report
 * Menyediakan query agregasi laporan transaksi masuk/keluar dan posisi stok barang.
 */

class Report
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getTransactionReport(string $startDate, string $endDate, string $type = '', string $status = ''): array
    {
        $sql = 'SELECT t.transaction_code, t.transaction_date, t.type, t.quantity, t.status, t.note,
                       i.code AS item_code, i.name AS item_name,
                       c.name AS category_name,
                       u.symbol AS unit_symbol,
                       s.name AS supplier_name,
                       creator.full_name AS created_by_name,
                       approver.full_name AS approved_by_name
                FROM stock_transactions t
                INNER JOIN items i ON i.id = t.item_id
                INNER JOIN categories c ON c.id = i.category_id
                INNER JOIN units u ON u.id = i.unit_id
                LEFT JOIN suppliers s ON s.id = t.supplier_id
                INNER JOIN users creator ON creator.id = t.user_id
                LEFT JOIN users approver ON approver.id = t.approved_by
                WHERE t.transaction_date BETWEEN :start_date AND :end_date';
        $params = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ];

        if (in_array($type, ['in', 'out'], true)) {
            $sql .= ' AND t.type = :type';
            $params['type'] = $type;
        }

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $sql .= ' AND t.status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY t.transaction_date DESC, t.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getTransactionSummary(string $startDate, string $endDate, string $type = '', string $status = ''): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_tx,
                    COALESCE(SUM(CASE WHEN t.type = 'in' AND t.status = 'approved' THEN t.quantity ELSE 0 END), 0) AS total_in_approved,
                    COALESCE(SUM(CASE WHEN t.type = 'out' AND t.status = 'approved' THEN t.quantity ELSE 0 END), 0) AS total_out_approved,
                    COALESCE(SUM(CASE WHEN t.status = 'pending' THEN 1 ELSE 0 END), 0) AS total_pending
                FROM stock_transactions t
                WHERE t.transaction_date BETWEEN :start_date AND :end_date";
        $params = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ];

        if (in_array($type, ['in', 'out'], true)) {
            $sql .= ' AND t.type = :type';
            $params['type'] = $type;
        }

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $sql .= ' AND t.status = :status';
            $params['status'] = $status;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: [
            'total_tx'           => 0,
            'total_in_approved'  => 0,
            'total_out_approved' => 0,
            'total_pending'      => 0,
        ];
    }

    public function getStockSummary(): array
    {
        $sql = 'SELECT i.code, i.name, i.stock, i.min_stock, i.location,
                       c.name AS category_name, u.symbol AS unit_symbol
                FROM items i
                INNER JOIN categories c ON c.id = i.category_id
                INNER JOIN units u ON u.id = i.unit_id
                ORDER BY (i.stock <= i.min_stock) DESC, i.code ASC';

        return $this->db->query($sql)->fetchAll();
    }
}
