<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Manajemen Pengguna (User)</h4>
        <p class="text-secondary mb-0">Kelola akun login, penugasan role RBAC, dan status aktif pengguna.</p>
    </div>
    <?php if (RBAC::can('users.create')): ?>
        <button type="button" class="btn btn-primary px-3 py-2 fw-semibold rounded-3"
                data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus me-1"></i> Tambah User
        </button>
    <?php endif; ?>
</div>

<!-- Pencarian User -->
<div class="card app-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(baseUrl('index.php')) ?>" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="users">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="q" value="<?= e($search) ?>"
                           placeholder="Cari nama lengkap, username, email, atau role...">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm px-3">Cari</button>
                <a href="<?= e(baseUrl('index.php?page=users')) ?>" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel User -->
<div class="card app-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nama &amp; Username</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Status</th>
                        <?php if (RBAC::canAny(['users.edit', 'users.delete'])): ?>
                            <th class="text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Belum ada data pengguna.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $usr): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">
                                        <?= e($usr['full_name']) ?>
                                        <?php if ((int) $usr['id'] === Auth::id()): ?>
                                            <span class="badge soft-badge-info rounded-pill ms-1">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-muted table-subtext">@<?= e($usr['username']) ?></div>
                                </td>
                                <td class="text-secondary"><?= e($usr['email']) ?></td>
                                <td class="text-center">
                                    <span class="badge soft-badge-primary rounded-pill"><?= e($usr['role_name']) ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ((int) $usr['is_active'] === 1): ?>
                                        <span class="badge soft-badge-success rounded-pill">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge soft-badge-danger rounded-pill">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <?php if (RBAC::canAny(['users.edit', 'users.delete'])): ?>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-1">
                                            <?php if (RBAC::can('users.edit')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary edit-user-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editUserModal"
                                                        data-id="<?= (int) $usr['id'] ?>"
                                                        data-full-name="<?= e($usr['full_name']) ?>"
                                                        data-username="<?= e($usr['username']) ?>"
                                                        data-email="<?= e($usr['email']) ?>"
                                                        data-role-id="<?= (int) $usr['role_id'] ?>"
                                                        data-is-active="<?= (int) $usr['is_active'] ?>"
                                                        title="Ubah User">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (RBAC::can('users.delete') && (int) $usr['id'] !== Auth::id()): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger delete-confirm-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteConfirmModal"
                                                        data-action="<?= e(baseUrl('index.php?page=users&action=delete')) ?>"
                                                        data-id="<?= (int) $usr['id'] ?>"
                                                        data-label="user <?= e($usr['full_name'] . ' (@' . $usr['username'] . ')') ?>"
                                                        title="Hapus User">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (RBAC::can('users.create')): ?>
<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=users&action=store')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Contoh: Andi Kusuma" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Username Login</label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: andi_gudang" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="andi@invenatk.local" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Role Pengguna</label>
                        <select name="role_id" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= (int) $role['id'] ?>"><?= e($role['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password (min. 6 karakter)</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addUserActive" checked>
                            <label class="form-check-label fw-semibold" for="addUserActive">Akun Aktif</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan User</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (RBAC::can('users.edit')): ?>
<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=users&action=update')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="editUserId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Data Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="full_name" id="editUserFullName" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Username Login</label>
                        <input type="text" name="username" id="editUserUsername" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="editUserEmail" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Role Pengguna</label>
                        <select name="role_id" id="editUserRoleId" class="form-select" required>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= (int) $role['id'] ?>"><?= e($role['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password Baru <small class="text-muted fw-normal">(kosongkan jika tetap)</small></label>
                        <input type="password" name="password" class="form-control" minlength="6" placeholder="Isi hanya jika ingin ganti password">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editUserActive">
                            <label class="form-check-label fw-semibold" for="editUserActive">Akun Aktif</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (RBAC::can('users.delete')): ?>
<!-- Modal Konfirmasi Hapus -->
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
