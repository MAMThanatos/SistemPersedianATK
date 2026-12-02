<?php
/**
 * CategoryController
 * Mengelola CRUD Kategori Barang dan Satuan Barang pada satu modul terpadu.
 */

require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Unit.php';

class CategoryController
{
    private Category $categoryModel;
    private Unit $unitModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->unitModel = new Unit();
    }

    public function index(): void
    {
        RBAC::authorize('categories.view');

        $categories = $this->categoryModel->all();
        $units = $this->unitModel->all();

        $activePage = 'categories';
        $pageTitle = 'Kategori & Satuan - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/categories/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function storeCategory(): void
    {
        RBAC::authorize('categories.create');
        $this->ensureValidPostRequest();

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($name === '') {
            setFlash('danger', 'Nama kategori wajib diisi.');
            redirect('index.php?page=categories');
        }

        if ($this->categoryModel->existsByName($name)) {
            setFlash('danger', 'Kategori "' . $name . '" sudah terdaftar.');
            redirect('index.php?page=categories');
        }

        $this->categoryModel->create(['name' => $name, 'description' => $description]);
        setFlash('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
        redirect('index.php?page=categories');
    }

    public function updateCategory(): void
    {
        RBAC::authorize('categories.edit');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($id <= 0 || !$this->categoryModel->find($id)) {
            setFlash('danger', 'Data kategori tidak ditemukan.');
            redirect('index.php?page=categories');
        }

        if ($name === '') {
            setFlash('danger', 'Nama kategori wajib diisi.');
            redirect('index.php?page=categories');
        }

        if ($this->categoryModel->existsByName($name, $id)) {
            setFlash('danger', 'Nama kategori "' . $name . '" sudah digunakan.');
            redirect('index.php?page=categories');
        }

        $this->categoryModel->update($id, ['name' => $name, 'description' => $description]);
        setFlash('success', 'Kategori "' . $name . '" berhasil diperbarui.');
        redirect('index.php?page=categories');
    }

    public function deleteCategory(): void
    {
        RBAC::authorize('categories.delete');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $category = $id > 0 ? $this->categoryModel->find($id) : null;

        if (!$category) {
            setFlash('danger', 'Data kategori tidak ditemukan.');
            redirect('index.php?page=categories');
        }

        if ($this->categoryModel->countItems($id) > 0) {
            setFlash('warning', 'Kategori "' . $category['name'] . '" tidak dapat dihapus karena masih digunakan oleh data barang.');
            redirect('index.php?page=categories');
        }

        $this->categoryModel->delete($id);
        setFlash('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
        redirect('index.php?page=categories');
    }

    public function storeUnit(): void
    {
        RBAC::authorize('categories.create');
        $this->ensureValidPostRequest();

        $name = trim((string) ($_POST['name'] ?? ''));
        $symbol = trim((string) ($_POST['symbol'] ?? ''));

        if ($name === '' || $symbol === '') {
            setFlash('danger', 'Nama satuan dan simbol satuan wajib diisi.');
            redirect('index.php?page=categories');
        }

        if ($this->unitModel->existsByName($name)) {
            setFlash('danger', 'Satuan "' . $name . '" sudah terdaftar.');
            redirect('index.php?page=categories');
        }

        $this->unitModel->create(['name' => $name, 'symbol' => $symbol]);
        setFlash('success', 'Satuan "' . $name . '" berhasil ditambahkan.');
        redirect('index.php?page=categories');
    }

    public function updateUnit(): void
    {
        RBAC::authorize('categories.edit');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $symbol = trim((string) ($_POST['symbol'] ?? ''));

        if ($id <= 0 || !$this->unitModel->find($id)) {
            setFlash('danger', 'Data satuan tidak ditemukan.');
            redirect('index.php?page=categories');
        }

        if ($name === '' || $symbol === '') {
            setFlash('danger', 'Nama satuan dan simbol satuan wajib diisi.');
            redirect('index.php?page=categories');
        }

        if ($this->unitModel->existsByName($name, $id)) {
            setFlash('danger', 'Nama satuan "' . $name . '" sudah digunakan.');
            redirect('index.php?page=categories');
        }

        $this->unitModel->update($id, ['name' => $name, 'symbol' => $symbol]);
        setFlash('success', 'Satuan "' . $name . '" berhasil diperbarui.');
        redirect('index.php?page=categories');
    }

    public function deleteUnit(): void
    {
        RBAC::authorize('categories.delete');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $unit = $id > 0 ? $this->unitModel->find($id) : null;

        if (!$unit) {
            setFlash('danger', 'Data satuan tidak ditemukan.');
            redirect('index.php?page=categories');
        }

        if ($this->unitModel->countItems($id) > 0) {
            setFlash('warning', 'Satuan "' . $unit['name'] . '" tidak dapat dihapus karena masih digunakan oleh data barang.');
            redirect('index.php?page=categories');
        }

        $this->unitModel->delete($id);
        setFlash('success', 'Satuan "' . $unit['name'] . '" berhasil dihapus.');
        redirect('index.php?page=categories');
    }

    private function ensureValidPostRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('danger', 'Permintaan tidak valid atau token CSRF kedaluwarsa.');
            redirect('index.php?page=categories');
        }
    }
}
