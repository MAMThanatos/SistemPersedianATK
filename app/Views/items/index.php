<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Data Barang ATK</h4>
        <p class="text-secondary mb-0">Kelola daftar barang persediaan, batas stok minimum, dan lokasi penyimpanan.</p>
    </div>
    <?php if (RBAC::can('items.create')): ?>
        <button type="button" class="btn btn-primary px-3 py-2 fw-semibold rounded-3"
                data-bs-toggle="modal" data-bs-target="#addItemModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Barang
        </button>
    <?php endif; ?>
</div>

<!-- Filter & Pencarian -->
<div class="card app-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(baseUrl('index.php')) ?>" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="items">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="q" value="<?= e($search) ?>"
                           placeholder="Cari kode, nama barang, atau lokasi rak...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="low_stock" value="1" id="filterLowStock"
                           <?= $lowStockOnly ? 'checked' : '' ?>>
                    <label class="form-check-label small fw-medium" for="filterLowStock">Stok Menipis</label>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
                <a href="<?= e(baseUrl('index.php?page=items')) ?>" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Barang -->
<div class="card app-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Nama Barang &amp; Lokasi</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok Aktual</th>
                        <th class="text-center">Stok Min</th>
                        <th class="text-center">Status</th>
                        <?php if (RBAC::canAny(['items.edit', 'items.delete'])): ?>
                            <th class="text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                Belum ada data barang yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                            <?php $isLow = (int) $item['stock'] <= (int) $item['min_stock']; ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="badge soft-badge-secondary rounded-pill"><?= e($item['code']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= e($item['name']) ?></div>
                                    <div class="text-muted table-subtext">
                                        <i class="bi bi-geo-alt me-1"></i><?= e($item['location'] ?: 'Belum diatur') ?>
                                        <?php if (!empty($item['description'])): ?>
                                            &bull; <?= e($item['description']) ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="text-secondary"><?= e($item['category_name']) ?></td>
                                <td class="text-center fw-bold text-dark">
                                    <?= (int) $item['stock'] ?> <?= e($item['unit_symbol']) ?>
                                </td>
                                <td class="text-center text-secondary">
                                    <?= (int) $item['min_stock'] ?> <?= e($item['unit_symbol']) ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($isLow): ?>
                                        <span class="badge soft-badge-danger rounded-pill">Menipis</span>
                                    <?php else: ?>
                                        <span class="badge soft-badge-success rounded-pill">Aman</span>
                                    <?php endif; ?>
                                </td>
                                <?php if (RBAC::canAny(['items.edit', 'items.delete'])): ?>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-1">
                                            <?php if (RBAC::can('items.edit')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary edit-item-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editItemModal"
                                                        data-id="<?= (int) $item['id'] ?>"
                                                        data-code="<?= e($item['code']) ?>"
                                                        data-name="<?= e($item['name']) ?>"
                                                        data-category-id="<?= (int) $item['category_id'] ?>"
                                                        data-unit-id="<?= (int) $item['unit_id'] ?>"
                                                        data-stock="<?= (int) $item['stock'] ?>"
                                                        data-min-stock="<?= (int) $item['min_stock'] ?>"
                                                        data-location="<?= e($item['location'] ?? '') ?>"
                                                        data-description="<?= e($item['description'] ?? '') ?>"
                                                        title="Ubah Barang">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (RBAC::can('items.delete')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger delete-confirm-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteConfirmModal"
                                                        data-action="<?= e(baseUrl('index.php?page=items&action=delete')) ?>"
                                                        data-id="<?= (int) $item['id'] ?>"
                                                        data-label="<?= e($item['code'] . ' - ' . $item['name']) ?>"
                                                        title="Hapus Barang">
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

<?php if (RBAC::can('items.create')): ?>
<!-- Modal Tambah Barang -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=items&action=store')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Barang ATK</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Barang</label>
                        <input type="text" name="code" class="form-control" value="<?= e($nextCode) ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Kertas HVS A4 80gsm" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Satuan</label>
                        <select name="unit_id" class="form-select" required>
                            <option value="">-- Pilih Satuan --</option>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= (int) $unit['id'] ?>"><?= e($unit['name']) ?> (<?= e($unit['symbol']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stok Awal</label>
                        <input type="number" name="stock" class="form-control" min="0" value="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Batas Stok Minimum</label>
                        <input type="number" name="min_stock" class="form-control" min="0" value="5" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Lokasi Rak</label>
                        <input type="text" name="location" class="form-control" placeholder="Contoh: Rak A-03">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Spesifikasi singkat barang (opsional)"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (RBAC::can('items.edit')): ?>
<!-- Modal Edit Barang -->
<div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=items&action=update')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="editItemId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Data Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Barang</label>
                        <input type="text" name="code" id="editItemCode" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" name="name" id="editItemName" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category_id" id="editItemCategoryId" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Satuan</label>
                        <select name="unit_id" id="editItemUnitId" class="form-select" required>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= (int) $unit['id'] ?>"><?= e($unit['name']) ?> (<?= e($unit['symbol']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stok Saat Ini</label>
                        <input type="number" name="stock" id="editItemStock" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Batas Stok Minimum</label>
                        <input type="number" name="min_stock" id="editItemMinStock" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Lokasi Rak</label>
                        <input type="text" name="location" id="editItemLocation" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="description" id="editItemDescription" class="form-control" rows="2"></textarea>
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

<?php if (RBAC::can('items.delete')): ?>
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
                <p class="mb-0">Apakah Anda yakin ingin menghapus data <strong id="deleteConfirmLabel"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
