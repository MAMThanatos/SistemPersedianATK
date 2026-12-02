<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Data Supplier</h4>
        <p class="text-secondary mb-0">Kelola daftar pemasok resmi Alat Tulis Kantor (ATK).</p>
    </div>
    <?php if (RBAC::can('suppliers.create')): ?>
        <button type="button" class="btn btn-primary px-3 py-2 fw-semibold rounded-3"
                data-bs-toggle="modal" data-bs-target="#addSupplierModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Supplier
        </button>
    <?php endif; ?>
</div>

<!-- Pencarian Supplier -->
<div class="card app-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(baseUrl('index.php')) ?>" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="suppliers">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="q" value="<?= e($search) ?>"
                           placeholder="Cari nama perusahaan, PIC, telepon, atau alamat...">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm px-3">Cari</button>
                <a href="<?= e(baseUrl('index.php?page=suppliers')) ?>" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Supplier -->
<div class="card app-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nama Perusahaan</th>
                        <th>Kontak PIC</th>
                        <th>Telepon &amp; Email</th>
                        <th>Alamat</th>
                        <th class="text-center">Transaksi</th>
                        <?php if (RBAC::canAny(['suppliers.edit', 'suppliers.delete'])): ?>
                            <th class="text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($suppliers)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">Belum ada data supplier.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($suppliers as $sup): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark"><?= e($sup['name']) ?></td>
                                <td class="text-secondary"><?= e($sup['contact_person'] ?: '-') ?></td>
                                <td>
                                    <div class="text-dark"><?= e($sup['phone'] ?: '-') ?></div>
                                    <div class="text-muted table-subtext"><?= e($sup['email'] ?: '-') ?></div>
                                </td>
                                <td class="text-secondary" style="max-width: 260px;">
                                    <?= e($sup['address'] ?: '-') ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge soft-badge-info rounded-pill"><?= (int) $sup['tx_count'] ?> trx</span>
                                </td>
                                <?php if (RBAC::canAny(['suppliers.edit', 'suppliers.delete'])): ?>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-1">
                                            <?php if (RBAC::can('suppliers.edit')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary edit-supplier-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editSupplierModal"
                                                        data-id="<?= (int) $sup['id'] ?>"
                                                        data-name="<?= e($sup['name']) ?>"
                                                        data-contact-person="<?= e($sup['contact_person'] ?? '') ?>"
                                                        data-phone="<?= e($sup['phone'] ?? '') ?>"
                                                        data-email="<?= e($sup['email'] ?? '') ?>"
                                                        data-address="<?= e($sup['address'] ?? '') ?>"
                                                        title="Ubah Supplier">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (RBAC::can('suppliers.delete')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger delete-confirm-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteConfirmModal"
                                                        data-action="<?= e(baseUrl('index.php?page=suppliers&action=delete')) ?>"
                                                        data-id="<?= (int) $sup['id'] ?>"
                                                        data-label="supplier <?= e($sup['name']) ?>"
                                                        title="Hapus Supplier">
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

<?php if (RBAC::can('suppliers.create')): ?>
<!-- Modal Tambah Supplier -->
<div class="modal fade" id="addSupplierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=suppliers&action=store')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold">Nama Perusahaan Supplier</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: PT Sejahtera ATK" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Nama Kontak (PIC)</label>
                        <input type="text" name="contact_person" class="form-control" placeholder="Contoh: Bapak Ahmad">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="021-xxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="sales@perusahaan.com">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Alamat kantor/gudang supplier"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (RBAC::can('suppliers.edit')): ?>
<!-- Modal Edit Supplier -->
<div class="modal fade" id="editSupplierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=suppliers&action=update')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="editSupplierId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Data Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold">Nama Perusahaan Supplier</label>
                        <input type="text" name="name" id="editSupplierName" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Nama Kontak (PIC)</label>
                        <input type="text" name="contact_person" id="editSupplierContact" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" name="phone" id="editSupplierPhone" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="editSupplierEmail" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" id="editSupplierAddress" class="form-control" rows="2"></textarea>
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

<?php if (RBAC::can('suppliers.delete')): ?>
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
