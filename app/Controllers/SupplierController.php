<?php
/**
 * SupplierController
 * Mengelola CRUD Data Supplier dengan perlindungan RBAC & CSRF.
 */

require_once __DIR__ . '/../Models/Supplier.php';

class SupplierController
{
    private Supplier $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new Supplier();
    }

    public function index(): void
    {
        RBAC::authorize('suppliers.view');

        $search = trim((string) ($_GET['q'] ?? ''));
        $suppliers = $this->supplierModel->all($search);

        $activePage = 'suppliers';
        $pageTitle = 'Data Supplier - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/suppliers/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function store(): void
    {
        RBAC::authorize('suppliers.create');
        $this->ensureValidPostRequest();

        $payload = $this->validateSupplierPayload();
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=suppliers');
        }

        $this->supplierModel->create($payload['data']);
        setFlash('success', 'Supplier "' . $payload['data']['name'] . '" berhasil ditambahkan.');
        redirect('index.php?page=suppliers');
    }

    public function update(): void
    {
        RBAC::authorize('suppliers.edit');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0 || !$this->supplierModel->find($id)) {
            setFlash('danger', 'Data supplier tidak ditemukan.');
            redirect('index.php?page=suppliers');
        }

        $payload = $this->validateSupplierPayload();
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=suppliers');
        }

        $this->supplierModel->update($id, $payload['data']);
        setFlash('success', 'Data supplier "' . $payload['data']['name'] . '" berhasil diperbarui.');
        redirect('index.php?page=suppliers');
    }

    public function delete(): void
    {
        RBAC::authorize('suppliers.delete');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $supplier = $id > 0 ? $this->supplierModel->find($id) : null;

        if (!$supplier) {
            setFlash('danger', 'Data supplier tidak ditemukan.');
            redirect('index.php?page=suppliers');
        }

        $this->supplierModel->delete($id);
        setFlash('success', 'Supplier "' . $supplier['name'] . '" berhasil dihapus.');
        redirect('index.php?page=suppliers');
    }

    private function ensureValidPostRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('danger', 'Permintaan tidak valid atau token CSRF kedaluwarsa.');
            redirect('index.php?page=suppliers');
        }
    }

    private function validateSupplierPayload(): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $contactPerson = trim((string) ($_POST['contact_person'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));

        if ($name === '') {
            return ['error' => 'Nama perusahaan supplier wajib diisi.', 'data' => []];
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Format alamat email supplier tidak valid.', 'data' => []];
        }

        return [
            'error' => null,
            'data'  => [
                'name'           => $name,
                'contact_person' => $contactPerson,
                'phone'          => $phone,
                'email'          => $email,
                'address'        => $address,
            ],
        ];
    }
}
