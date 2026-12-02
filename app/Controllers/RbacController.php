<?php
/**
 * RbacController
 * Mengelola CRUD Role dan pengaturan Matriks RBAC (role_permissions) secara dinamis.
 */

require_once __DIR__ . '/../Models/Role.php';
require_once __DIR__ . '/../Models/Permission.php';

class RbacController
{
    private Role $roleModel;
    private Permission $permissionModel;

    public function __construct()
    {
        $this->roleModel = new Role();
        $this->permissionModel = new Permission();
    }

    public function index(): void
    {
        RBAC::authorize('rbac.view');

        $roles = $this->roleModel->all();
        $groupedPermissions = $this->permissionModel->allGroupedByModule();
        $rolePermMap = $this->roleModel->getRolePermissionsMap();

        $activePage = 'rbac';
        $pageTitle = 'Role & Matriks RBAC - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/rbac/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function storeRole(): void
    {
        RBAC::authorize('rbac.manage');
        $this->ensureValidPostRequest();

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($name === '') {
            setFlash('danger', 'Nama role wajib diisi.');
            redirect('index.php?page=rbac');
        }

        $slug = $this->roleModel->makeSlug($name);
        if ($this->roleModel->existsBySlug($slug)) {
            setFlash('danger', 'Role dengan nama/slug "' . $slug . '" sudah ada.');
            redirect('index.php?page=rbac');
        }

        $this->roleModel->create([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $description,
        ]);

        setFlash('success', 'Role baru "' . $name . '" berhasil dibuat. Silakan atur hak aksesnya pada Matriks RBAC di bawah.');
        redirect('index.php?page=rbac');
    }

    public function updateRole(): void
    {
        RBAC::authorize('rbac.manage');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $role = $id > 0 ? $this->roleModel->find($id) : null;
        if (!$role) {
            setFlash('danger', 'Data role tidak ditemukan.');
            redirect('index.php?page=rbac');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if ($name === '') {
            setFlash('danger', 'Nama role wajib diisi.');
            redirect('index.php?page=rbac');
        }

        $slug = $role['slug'] === 'admin' ? 'admin' : $this->roleModel->makeSlug($name);
        if ($this->roleModel->existsBySlug($slug, $id)) {
            setFlash('danger', 'Nama/slug role "' . $slug . '" sudah digunakan role lain.');
            redirect('index.php?page=rbac');
        }

        $this->roleModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $description,
        ]);

        setFlash('success', 'Role "' . $name . '" berhasil diperbarui.');
        redirect('index.php?page=rbac');
    }

    public function deleteRole(): void
    {
        RBAC::authorize('rbac.manage');
        $this->ensureValidPostRequest();

        $id = (int) ($_POST['id'] ?? 0);
        $role = $id > 0 ? $this->roleModel->find($id) : null;
        if (!$role) {
            setFlash('danger', 'Data role tidak ditemukan.');
            redirect('index.php?page=rbac');
        }

        if ($role['slug'] === 'admin') {
            setFlash('warning', 'Role utama Admin tidak dapat dihapus.');
            redirect('index.php?page=rbac');
        }

        if ($this->roleModel->countUsers($id) > 0) {
            setFlash('warning', 'Role "' . $role['name'] . '" masih digunakan oleh pengguna. Pindahkan role pengguna tersebut terlebih dahulu.');
            redirect('index.php?page=rbac');
        }

        $this->roleModel->delete($id);
        setFlash('success', 'Role "' . $role['name'] . '" berhasil dihapus.');
        redirect('index.php?page=rbac');
    }

    public function saveMatrix(): void
    {
        RBAC::authorize('rbac.manage');
        $this->ensureValidPostRequest();

        $roles = $this->roleModel->all();
        $validPermIds = $this->permissionModel->allIds();
        $protectedAdminIds = $this->permissionModel->getProtectedAdminIds();
        $submitted = $_POST['permissions'] ?? [];

        foreach ($roles as $role) {
            $roleId = (int) $role['id'];
            $rawIds = isset($submitted[$roleId]) && is_array($submitted[$roleId]) ? $submitted[$roleId] : [];
            $cleanIds = array_values(array_intersect($validPermIds, array_map('intval', $rawIds)));

            // Pastikan role Admin selalu mempertahankan izin manajemen RBAC agar tidak terkunci
            if ($role['slug'] === 'admin') {
                $cleanIds = array_values(array_unique(array_merge($cleanIds, $protectedAdminIds)));
            }

            $this->roleModel->syncPermissions($roleId, $cleanIds);
        }

        RBAC::clearCache();
        setFlash('success', 'Matriks hak akses RBAC berhasil disimpan dan langsung diterapkan.');
        redirect('index.php?page=rbac');
    }

    private function ensureValidPostRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('danger', 'Permintaan tidak valid atau token CSRF kedaluwarsa.');
            redirect('index.php?page=rbac');
        }
    }
}
