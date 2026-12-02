<?php
/**
 * ItemController
 * Mengelola CRUD Master Data Barang ATK beserta perlindungan RBAC dan CSRF.
 */

require_once __DIR__ . '/../Models/Item.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Unit.php';

class ItemController
{
    private Item $itemModel;
    private Category $categoryModel;
    private Unit $unitModel;

    public function __construct()
    {
        $this->itemModel = new Item();
        $this->categoryModel = new Category();
        $this->unitModel = new Unit();
    }

    public function index(): void
    {
        RBAC::authorize('items.view');

        $search = trim((string) ($_GET['q'] ?? ''));
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;
        $lowStockOnly = isset($_GET['low_stock']) && $_GET['low_stock'] === '1';

        $items = $this->itemModel->all($search, $categoryId, $lowStockOnly);
        $categories = $this->categoryModel->all();
        $units = $this->unitModel->all();
        $nextCode = $this->itemModel->generateNextCode();

        $activePage = 'items';
        $pageTitle = 'Data Barang ATK - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/items/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function store(): void
    {
        RBAC::authorize('items.create');
        $this->ensureValidPostRequest();

        $payload = $this->validateItemPayload();
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=items');
        }

        $this->itemModel->create($payload['data']);
        setFlash('success', 'Data barang "' . $payload['data']['name'] . '" berhasil ditambahkan.');
        redirect('index.php?page=items');
    }

    public function update(): void
    {
        RBAC::authorize('items.edit');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0 || !$this->itemModel->find($id)) {
            setFlash('danger', 'Data barang tidak ditemukan.');
            redirect('index.php?page=items');
        }

        $payload = $this->validateItemPayload($id);
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=items');
        }

        $this->itemModel->update($id, $payload['data']);
        setFlash('success', 'Data barang "' . $payload['data']['name'] . '" berhasil diperbarui.');
        redirect('index.php?page=items');
    }

    public function delete(): void
    {
        RBAC::authorize('items.delete');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $item = $id > 0 ? $this->itemModel->find($id) : null;

        if (!$item) {
            setFlash('danger', 'Data barang tidak ditemukan.');
            redirect('index.php?page=items');
        }

        if ($this->itemModel->countTransactions($id) > 0) {
            setFlash('warning', 'Barang "' . $item['name'] . '" tidak dapat dihapus karena sudah memiliki riwayat transaksi stok.');
            redirect('index.php?page=items');
        }

        $this->itemModel->delete($id);
        setFlash('success', 'Data barang "' . $item['name'] . '" berhasil dihapus.');
        redirect('index.php?page=items');
    }

    private function ensureValidPostRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('danger', 'Permintaan tidak valid atau token CSRF kedaluwarsa.');
            redirect('index.php?page=items');
        }
    }

    private function validateItemPayload(?int $excludeId = null): array
    {
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $name = trim((string) ($_POST['name'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $unitId = (int) ($_POST['unit_id'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);
        $minStock = (int) ($_POST['min_stock'] ?? 0);
        $location = trim((string) ($_POST['location'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($code === '' || $name === '' || $categoryId <= 0 || $unitId <= 0) {
            return ['error' => 'Kode barang, nama barang, kategori, dan satuan wajib diisi.', 'data' => []];
        }

        if ($stock < 0 || $minStock < 0) {
            return ['error' => 'Stok dan stok minimum tidak boleh bernilai negatif.', 'data' => []];
        }

        if ($this->itemModel->existsByCode($code, $excludeId)) {
            return ['error' => 'Kode barang "' . $code . '" sudah digunakan oleh barang lain.', 'data' => []];
        }

        if (!$this->categoryModel->find($categoryId) || !$this->unitModel->find($unitId)) {
            return ['error' => 'Kategori atau satuan yang dipilih tidak valid.', 'data' => []];
        }

        return [
            'error' => null,
            'data'  => [
                'code'        => $code,
                'name'        => $name,
                'category_id' => $categoryId,
                'unit_id'     => $unitId,
                'stock'       => $stock,
                'min_stock'   => $minStock,
                'location'    => $location,
                'description' => $description,
            ],
        ];
    }
}
