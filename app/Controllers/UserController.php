<?php
/**
 * UserController
 * Mengelola CRUD Pengguna (users) beserta penugasan Role dengan proteksi RBAC & CSRF.
 */

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Role.php';

class UserController
{
    private User $userModel;
    private Role $roleModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->roleModel = new Role();
    }

    public function index(): void
    {
        RBAC::authorize('users.view');

        $search = trim((string) ($_GET['q'] ?? ''));
        $users = $this->userModel->all($search);
        $roles = $this->roleModel->all();

        $activePage = 'users';
        $pageTitle = 'Manajemen User - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/users/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function store(): void
    {
        RBAC::authorize('users.create');
        $this->ensureValidPostRequest();

        $payload = $this->validateUserPayload(true);
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=users');
        }

        $this->userModel->create($payload['data']);
        setFlash('success', 'Akun pengguna "' . $payload['data']['username'] . '" berhasil ditambahkan.');
        redirect('index.php?page=users');
    }

    public function update(): void
    {
        RBAC::authorize('users.edit');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->userModel->findById($id) : null;
        if (!$existing) {
            setFlash('danger', 'Data pengguna tidak ditemukan.');
            redirect('index.php?page=users');
        }

        $payload = $this->validateUserPayload(false, $id);
        if ($payload['error'] !== null) {
            setFlash('danger', $payload['error']);
            redirect('index.php?page=users');
        }

        // Cegah user menonaktifkan akunnya sendiri saat sedang login
        if ($id === Auth::id() && $payload['data']['is_active'] === 0) {
            setFlash('warning', 'Anda tidak dapat menonaktifkan akun yang sedang Anda gunakan saat ini.');
            redirect('index.php?page=users');
        }

        $this->userModel->update($id, $payload['data']);

        // Perbarui session jika user yang diubah adalah user yang sedang login
        if ($id === Auth::id()) {
            $fresh = $this->userModel->findById($id);
            if ($fresh) {
                $_SESSION['user'] = [
                    'id'        => (int) $fresh['id'],
                    'role_id'   => (int) $fresh['role_id'],
                    'role_name' => $fresh['role_name'],
                    'role_slug' => $fresh['role_slug'],
                    'full_name' => $fresh['full_name'],
                    'username'  => $fresh['username'],
                    'email'     => $fresh['email'],
                ];
                RBAC::clearCache();
            }
        }

        setFlash('success', 'Data pengguna "' . $payload['data']['username'] . '" berhasil diperbarui.');
        redirect('index.php?page=users');
    }

    public function delete(): void
    {
        RBAC::authorize('users.delete');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $user = $id > 0 ? $this->userModel->findById($id) : null;

        if (!$user) {
            setFlash('danger', 'Data pengguna tidak ditemukan.');
            redirect('index.php?page=users');
        }

        if ($id === Auth::id()) {
            setFlash('warning', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
            redirect('index.php?page=users');
        }

        if ($this->userModel->countTransactions($id) > 0) {
            setFlash('warning', 'Pengguna "' . $user['full_name'] . '" sudah memiliki riwayat transaksi stok. Silakan ubah statusnya menjadi Nonaktif saja.');
            redirect('index.php?page=users');
        }

        $this->userModel->delete($id);
        setFlash('success', 'Akun pengguna "' . $user['full_name'] . '" berhasil dihapus.');
        redirect('index.php?page=users');
    }

    private function ensureValidPostRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('danger', 'Permintaan tidak valid atau token CSRF kedaluwarsa.');
            redirect('index.php?page=users');
        }
    }

    private function validateUserPayload(bool $isCreate, ?int $excludeId = null): array
    {
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $password = (string) ($_POST['password'] ?? '');
        $isActive = isset($_POST['is_active']) && $_POST['is_active'] === '1' ? 1 : 0;

        if ($fullName === '' || $username === '' || $email === '' || $roleId <= 0) {
            return ['error' => 'Nama lengkap, username, email, dan role wajib diisi.', 'data' => []];
        }

        if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
            return ['error' => 'Username harus 3–50 karakter dan hanya boleh huruf, angka, titik, strip, atau underscore.', 'data' => []];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Format email tidak valid.', 'data' => []];
        }

        if (!$this->roleModel->find($roleId)) {
            return ['error' => 'Role yang dipilih tidak valid.', 'data' => []];
        }

        if ($isCreate && strlen($password) < 6) {
            return ['error' => 'Password minimal 6 karakter untuk akun baru.', 'data' => []];
        }

        if (!$isCreate && $password !== '' && strlen($password) < 6) {
            return ['error' => 'Password baru minimal 6 karakter.', 'data' => []];
        }

        if ($this->userModel->existsByUsername($username, $excludeId)) {
            return ['error' => 'Username "' . $username . '" sudah digunakan.', 'data' => []];
        }

        if ($this->userModel->existsByEmail($email, $excludeId)) {
            return ['error' => 'Email "' . $email . '" sudah digunakan.', 'data' => []];
        }

        return [
            'error' => null,
            'data'  => [
                'full_name' => $fullName,
                'username'  => $username,
                'email'     => $email,
                'role_id'   => $roleId,
                'password'  => $password,
                'is_active' => $isActive,
            ],
        ];
    }
}
