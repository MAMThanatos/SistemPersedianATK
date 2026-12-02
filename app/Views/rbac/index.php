<?php
$canManageRbac = RBAC::can('rbac.manage');
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Manajemen Role &amp; Matriks RBAC</h4>
        <p class="text-secondary mb-0">Kelola daftar peran pengguna dan tentukan izin akses setiap role secara dinamis.</p>
    </div>
    <?php if ($canManageRbac): ?>
        <button type="button" class="btn btn-primary px-3 py-2 fw-semibold rounded-3"
                data-bs-toggle="modal" data-bs-target="#addRoleModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Role Baru
        </button>
    <?php endif; ?>
</div>

<!-- Bagian 1: Daftar Role (CRUD Role) -->
<div class="card app-card mb-4">
    <div class="card-header bg-white py-3 px-4">
        <h6 class="mb-0 fw-bold text-dark">
            <i class="bi bi-person-badge text-primary me-2"></i>Daftar Role Pengguna
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nama Role</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-center">User</th>
                        <th class="text-center">Izin Aktif</th>
                        <?php if ($canManageRbac): ?>
                            <th class="text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roles as $role): ?>
                        <tr>
                            <td class="ps-4 fw-semibold text-dark"><?= e($role['name']) ?></td>
                            <td><code><?= e($role['slug']) ?></code></td>
                            <td class="text-secondary" style="max-width: 340px;"><?= e($role['description'] ?: '-') ?></td>
                            <td class="text-center">
                                <span class="badge soft-badge-info rounded-pill"><?= (int) $role['user_count'] ?> user</span>
                            </td>
                            <td class="text-center">
                                <span class="badge soft-badge-primary rounded-pill"><?= (int) $role['permission_count'] ?> izin</span>
                            </td>
                            <?php if ($canManageRbac): ?>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary edit-role-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editRoleModal"
                                                data-id="<?= (int) $role['id'] ?>"
                                                data-name="<?= e($role['name']) ?>"
                                                data-description="<?= e($role['description'] ?? '') ?>"
                                                title="Ubah Role">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <?php if ($role['slug'] !== 'admin'): ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger delete-confirm-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteConfirmModal"
                                                    data-action="<?= e(baseUrl('index.php?page=rbac&action=deleteRole')) ?>"
                                                    data-id="<?= (int) $role['id'] ?>"
                                                    data-label="role <?= e($role['name']) ?>"
                                                    title="Hapus Role">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bagian 2: Matriks Hak Akses (Role-Based Access Control) -->
<form method="POST" action="<?= e(baseUrl('index.php?page=rbac&action=saveMatrix')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

    <div class="card app-card">
        <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-shield-lock-fill text-primary me-2"></i>Matriks Pengaturan Hak Akses (RBAC)
                </h6>
                <small class="text-muted">
                    Centang hak akses yang diizinkan untuk tiap role. Izin <code>rbac.view</code> &amp; <code>rbac.manage</code> pada role Admin selalu dikunci aktif.
                </small>
            </div>
            <?php if ($canManageRbac): ?>
                <button type="submit" class="btn btn-primary px-4 fw-semibold rounded-3">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Matriks RBAC
                </button>
            <?php endif; ?>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table app-table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="min-width: 280px;">Modul &amp; Hak Akses (Permission)</th>
                            <?php foreach ($roles as $role): ?>
                                <th class="text-center" style="min-width: 145px;">
                                    <div class="fw-bold text-dark"><?= e($role['name']) ?></div>
                                    <?php if ($canManageRbac): ?>
                                        <label class="d-inline-flex align-items-center gap-1 mt-1 text-muted fw-normal" style="font-size: 0.75rem; cursor: pointer;">
                                            <input type="checkbox" class="form-check-input mt-0 rbac-select-all" data-role-id="<?= (int) $role['id'] ?>">
                                            Pilih Semua
                                        </label>
                                    <?php endif; ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groupedPermissions as $moduleName => $perms): ?>
                            <tr class="table-light">
                                <td colspan="<?= 1 + count($roles) ?>" class="ps-4 fw-bold text-primary py-2">
                                    <i class="bi bi-folder2-open me-1"></i> Modul <?= e($moduleName) ?>
                                </td>
                            </tr>
                            <?php foreach ($perms as $perm): ?>
                                <?php
                                $permId = (int) $perm['id'];
                                $isProtectedSlug = in_array($perm['slug'], ['rbac.view', 'rbac.manage'], true);
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold text-dark"><?= e($perm['name']) ?></div>
                                        <div class="text-muted table-subtext">
                                            <code><?= e($perm['slug']) ?></code> &mdash; <?= e($perm['description']) ?>
                                        </div>
                                    </td>
                                    <?php foreach ($roles as $role): ?>
                                        <?php
                                        $roleId = (int) $role['id'];
                                        $isChecked = !empty($rolePermMap[$roleId][$permId]);
                                        $isLocked = ($role['slug'] === 'admin' && $isProtectedSlug);
                                        ?>
                                        <td class="text-center">
                                            <input type="checkbox"
                                                   class="form-check-input rbac-checkbox rbac-role-<?= $roleId ?>"
                                                   name="permissions[<?= $roleId ?>][]"
                                                   value="<?= $permId ?>"
                                                   <?= ($isChecked || $isLocked) ? 'checked' : '' ?>
                                                   <?= (!$canManageRbac || $isLocked) ? 'disabled' : '' ?>>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($canManageRbac): ?>
            <div class="card-footer bg-white py-3 px-4 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4 fw-semibold rounded-3">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Matriks RBAC
                </button>
            </div>
        <?php endif; ?>
    </div>
</form>

<?php if ($canManageRbac): ?>
<!-- Modal Tambah Role -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="<?= e(baseUrl('index.php?page=rbac&action=storeRole')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Role Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Role</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Auditor" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Tugas singkat role ini (opsional)"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Role</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Role -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="<?= e(baseUrl('index.php?page=rbac&action=updateRole')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="editRoleId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Role</label>
                    <input type="text" name="name" id="editRoleName" class="form-control" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" id="editRoleDescription" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Role -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="deleteConfirmForm" action="" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="deleteConfirmId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin menghapus <strong id="deleteConfirmLabel"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
