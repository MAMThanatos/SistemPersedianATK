<?php
/**
 * TransactionController
 * Mengelola CRUD transaksi barang masuk/keluar serta persetujuan (Approve/Reject).
 */

require_once __DIR__ . '/../Models/Transaction.php';
require_once __DIR__ . '/../Models/Item.php';
require_once __DIR__ . '/../Models/Supplier.php';

class TransactionController
{
    private Transaction $txModel;
    private Item $itemModel;
    private Supplier $supplierModel;

    public function __construct()
    {
        $this->txModel = new Transaction();
        $this->itemModel = new Item();
        $this->supplierModel = new Supplier();
    }

    public function index(): void
    {
        RBAC::authorize('transactions.view');

        $type = trim((string) ($_GET['type'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));

        $transactions = $this->txModel->all($type, $status, $search);
        $items = $this->itemModel->all();
        $suppliers = $this->supplierModel->all();

        $activePage = 'transactions';
        $pageTitle = 'Transaksi Barang Masuk & Keluar - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/transactions/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function store(): void
    {
        RBAC::authorize('transactions.create');
        $this->ensureValidPostRequest();

        $payload = $this->validateTransactionPayload();
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=transactions');
        }

        $data = $payload['data'];
        $data['transaction_code'] = $this->txModel->generateNextCode($data['type'], $data['transaction_date']);
        $data['user_id'] = Auth::id();

        $this->txModel->create($data);
        setFlash('success', 'Transaksi ' . $data['transaction_code'] . ' berhasil dicatat dengan status PENDING menunggu persetujuan.');
        redirect('index.php?page=transactions');
    }

    public function update(): void
    {
        RBAC::authorize('transactions.edit');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->txModel->find($id) : null;

        if (!$existing) {
            setFlash('danger', 'Data transaksi tidak ditemukan.');
            redirect('index.php?page=transactions');
        }

        if ($existing['status'] !== 'pending') {
            setFlash('warning', 'Hanya transaksi berstatus pending yang dapat diubah.');
            redirect('index.php?page=transactions');
        }

        $payload = $this->validateTransactionPayload();
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=transactions');
        }

        $this->txModel->updatePending($id, $payload['data']);
        setFlash('success', 'Transaksi ' . $existing['transaction_code'] . ' berhasil diperbarui.');
        redirect('index.php?page=transactions');
    }

    public function delete(): void
    {
        RBAC::authorize('transactions.delete');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->txModel->find($id) : null;

        if (!$existing) {
            setFlash('danger', 'Data transaksi tidak ditemukan.');
            redirect('index.php?page=transactions');
        }

        if ($existing['status'] === 'approved') {
            setFlash('warning', 'Transaksi yang sudah di-approve tidak dapat dihapus demi menjaga akurasi riwayat stok.');
            redirect('index.php?page=transactions');
        }

        $this->txModel->deleteUnapproved($id);
        setFlash('success', 'Transaksi ' . $existing['transaction_code'] . ' berhasil dihapus.');
        redirect('index.php?page=transactions');
    }

    public function approve(): void
    {
        RBAC::authorize('transactions.approve');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $result = $this->txModel->approve($id, (int) Auth::id());
        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('index.php?page=transactions');
    }

    public function reject(): void
    {
        RBAC::authorize('transactions.approve');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $result = $this->txModel->reject($id, (int) Auth::id());
        setFlash($result['success'] ? 'warning' : 'danger', $result['message']);
        redirect('index.php?page=transactions');
    }

    private function ensureValidPostRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('danger', 'Permintaan tidak valid atau token CSRF kedaluwarsa.');
            redirect('index.php?page=transactions');
        }
    }

    private function validateTransactionPayload(): array
    {
        $type = trim((string) ($_POST['type'] ?? ''));
        $itemId = (int) ($_POST['item_id'] ?? 0);
        $supplierIdRaw = (int) ($_POST['supplier_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $transactionDate = trim((string) ($_POST['transaction_date'] ?? date('Y-m-d')));
        $note = trim((string) ($_POST['note'] ?? ''));

        if (!in_array($type, ['in', 'out'], true)) {
            return ['error' => 'Jenis transaksi tidak valid.', 'data' => []];
        }

        $item = $itemId > 0 ? $this->itemModel->find($itemId) : null;
        if (!$item) {
            return ['error' => 'Barang yang dipilih tidak valid.', 'data' => []];
        }

        if ($quantity <= 0) {
            return ['error' => 'Jumlah barang harus lebih dari 0.', 'data' => []];
        }

        if ($type === 'out' && $quantity > (int) $item['stock']) {
            return [
                'error' => 'Jumlah keluar (' . $quantity . ') melebihi stok tersedia "' . $item['name'] . '" (' . (int) $item['stock'] . ' ' . $item['unit_symbol'] . ').',
                'data'  => [],
            ];
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $transactionDate)) {
            return ['error' => 'Format tanggal transaksi tidak valid.', 'data' => []];
        }

        $supplierId = null;
        if ($type === 'in' && $supplierIdRaw > 0) {
            if (!$this->supplierModel->find($supplierIdRaw)) {
                return ['error' => 'Supplier yang dipilih tidak valid.', 'data' => []];
            }
            $supplierId = $supplierIdRaw;
        }

        return [
            'error' => null,
            'data'  => [
                'type'             => $type,
                'item_id'          => $itemId,
                'supplier_id'      => $supplierId,
                'quantity'         => $quantity,
                'transaction_date' => $transactionDate,
                'note'             => $note,
            ],
        ];
    }
}
