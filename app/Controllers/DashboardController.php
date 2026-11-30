<?php
/**
 * DashboardController
 * Menampilkan ringkasan statistik persediaan, peringatan stok minimum, dan transaksi terbaru.
 */

class DashboardController
{
    public function index(): void
    {
        RBAC::authorize('dashboard.view');

        $db = Database::getConnection();

        // Statistik utama
        $stats = [
            'total_items'    => (int) $db->query('SELECT COUNT(*) FROM items')->fetchColumn(),
            'total_stock'    => (int) $db->query('SELECT COALESCE(SUM(stock), 0) FROM items')->fetchColumn(),
            'low_stock'      => (int) $db->query('SELECT COUNT(*) FROM items WHERE stock <= min_stock')->fetchColumn(),
            'pending_tx'     => (int) $db->query("SELECT COUNT(*) FROM stock_transactions WHERE status = 'pending'")->fetchColumn(),
            'total_supplier' => (int) $db->query('SELECT COUNT(*) FROM suppliers')->fetchColumn(),
        ];

        // Daftar barang yang stoknya mencapai/di bawah batas minimum
        $lowStockItems = $db->query(
            'SELECT i.id, i.code, i.name, i.stock, i.min_stock, i.location,
                    c.name AS category_name, u.symbol AS unit_symbol
             FROM items i
             INNER JOIN categories c ON c.id = i.category_id
             INNER JOIN units u ON u.id = i.unit_id
             WHERE i.stock <= i.min_stock
             ORDER BY (i.stock - i.min_stock) ASC, i.name ASC
             LIMIT 6'
        )->fetchAll();

        // 5 Transaksi terbaru
        $recentTransactions = $db->query(
            'SELECT t.id, t.transaction_code, t.type, t.quantity, t.status, t.transaction_date,
                    i.name AS item_name, u.symbol AS unit_symbol, usr.full_name AS created_by
             FROM stock_transactions t
             INNER JOIN items i ON i.id = t.item_id
             INNER JOIN units u ON u.id = i.unit_id
             INNER JOIN users usr ON usr.id = t.user_id
             ORDER BY t.transaction_date DESC, t.id DESC
             LIMIT 5'
        )->fetchAll();

        $currentUser = Auth::user();
        $permissionsCount = count(RBAC::getPermissions());
        $activePage = 'dashboard';
        $pageTitle = 'Dashboard - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/dashboard/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }
}
