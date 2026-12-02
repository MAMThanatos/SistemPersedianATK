<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Kategori &amp; Satuan Barang</h4>
        <p class="text-secondary mb-0">Kelola pengelompokan kategori dan satuan ukur barang ATK.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Kategori -->
    <div class="col-lg-7">
        <div class="card app-card h-100">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-tags text-primary me-2"></i>Daftar Kategori
                </h6>
                <?php if (RBAC::can('categories.create')): ?>
                    <button type="button" class="btn btn-primary btn-sm px-3 rounded-3"
                            data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table app-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Nama Kategori</th>
                                <th class="text-center">Jumlah Barang</th>
                                <?php if (RBAC::canAny(['categories.edit', 'categories.delete'])): ?>
                                    <th class="text-end pe-4">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada kategori.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold text-dark"><?= e($cat['name']) ?></div>
                                            <div class="text-muted table-subtext"><?= e($cat['description'] ?: '-') ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge soft-badge-info rounded-pill"><?= (int) $cat['item_count'] ?> barang</span>
                                        </td>
                                        <?php if (RBAC::canAny(['categories.edit', 'categories.delete'])): ?>
                                            <td class="text-end pe-4">
                                                <div class="d-inline-flex gap-1">
                                                    <?php if (RBAC::can('categories.edit')): ?>
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-primary edit-category-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editCategoryModal"
                                                                data-id="<?= (int) $cat['id'] ?>"
                                                                data-name="<?= e($cat['name']) ?>"
                                                                data-description="<?= e($cat['description'] ?? '') ?>">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if (RBAC::can('categories.delete')): ?>
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-danger delete-confirm-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteConfirmModal"
                                                                data-action="<?= e(baseUrl('index.php?page=categories&action=deleteCategory')) ?>"
                                                                data-id="<?= (int) $cat['id'] ?>"
                                                                data-label="kategori <?= e($cat['name']) ?>">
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
    </div>

    <!-- Kolom Kanan: Satuan -->
    <div class="col-lg-5">
        <div class="card app-card h-100">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-rulers text-primary me-2"></i>Daftar Satuan
                </h6>
                <?php if (RBAC::can('categories.create')): ?>
                    <button type="button" class="btn btn-primary btn-sm px-3 rounded-3"
                            data-bs-toggle="modal" data-bs-target="#addUnitModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Satuan
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table app-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Satuan</th>
                                <th class="text-center">Simbol</th>
                                <th class="text-center">Barang</th>
                                <?php if (RBAC::canAny(['categories.edit', 'categories.delete'])): ?>
                                    <th class="text-end pe-4">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($units)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada satuan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($units as $unit): ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold text-dark"><?= e($unit['name']) ?></td>
                                        <td class="text-center">
                                            <span class="badge soft-badge-secondary rounded-pill"><?= e($unit['symbol']) ?></span>
                                        </td>
                                        <td class="text-center text-secondary"><?= (int) $unit['item_count'] ?></td>
                                        <?php if (RBAC::canAny(['categories.edit', 'categories.delete'])): ?>
                                            <td class="text-end pe-4">
                                                <div class="d-inline-flex gap-1">
                                                    <?php if (RBAC::can('categories.edit')): ?>
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-primary edit-unit-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editUnitModal"
                                                                data-id="<?= (int) $unit['id'] ?>"
                                                                data-name="<?= e($unit['name']) ?>"
                                                                data-symbol="<?= e($unit['symbol']) ?>">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if (RBAC::can('categories.delete')): ?>
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-danger delete-confirm-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteConfirmModal"
                                                                data-action="<?= e(baseUrl('index.php?page=categories&action=deleteUnit')) ?>"
                                                                data-id="<?= (int) $unit['id'] ?>"
                                                                data-label="satuan <?= e($unit['name']) ?>">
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
    </div>
</div>

<?php if (RBAC::can('categories.create')): ?>
<!-- Modal Tambah Kategori -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="<?= e(baseUrl('index.php?page=categories&action=storeCategory')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Perlengkapan Rapat" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Keterangan singkat (opsional)"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Satuan -->
<div class="modal fade" id="addUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="<?= e(baseUrl('index.php?page=categories&action=storeUnit')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Satuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Satuan</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Lusin" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Simbol / Singkatan</label>
                    <input type="text" name="symbol" class="form-control" placeholder="Contoh: lsn" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (RBAC::can('categories.edit')): ?>
<!-- Modal Edit Kategori -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="<?= e(baseUrl('index.php?page=categories&action=updateCategory')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="editCategoryId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" id="editCategoryName" class="form-control" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" id="editCategoryDescription" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Satuan -->
<div class="modal fade" id="editUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="<?= e(baseUrl('index.php?page=categories&action=updateUnit')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="editUnitId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Satuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Satuan</label>
                    <input type="text" name="name" id="editUnitName" class="form-control" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Simbol / Singkatan</label>
                    <input type="text" name="symbol" id="editUnitSymbol" class="form-control" required>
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

<?php if (RBAC::can('categories.delete')): ?>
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
