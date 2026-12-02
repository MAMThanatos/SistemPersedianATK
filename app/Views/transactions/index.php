<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Transaksi Barang Masuk &amp; Keluar</h4>
        <p class="text-secondary mb-0">Catat pengadaan atau pengeluaran ATK. Stok berubah otomatis setelah transaksi disetujui (<strong>Approved</strong>).</p>
    </div>
    <?php if (RBAC::can('transactions.create')): ?>
        <button type="button" class="btn btn-primary px-3 py-2 fw-semibold rounded-3"
                data-bs-toggle="modal" data-bs-target="#addTransactionModal">
            <i class="bi bi-plus-circle me-1"></i> Catat Transaksi
        </button>
    <?php endif; ?>
</div>

<!-- Filter Transaksi -->
<div class="card app-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(baseUrl('index.php')) ?>" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="transactions">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="q" value="<?= e($search) ?>"
                           placeholder="Cari kode transaksi, barang, atau catatan...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="in" <?= $type === 'in' ? 'selected' : '' ?>>Barang Masuk</option>
                    <option value="out" <?= $type === 'out' ? 'selected' : '' ?>>Barang Keluar</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
                <a href="<?= e(baseUrl('index.php?page=transactions')) ?>" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Transaksi -->
<div class="card app-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode &amp; Tanggal</th>
                        <th>Barang</th>
                        <th class="text-center">Jenis</th>
                        <th class="text-center">Jumlah</th>
                        <th>Supplier / Keterangan</th>
                        <th>Petugas</th>
                        <th class="text-center">Status</th>
                        <?php if (RBAC::canAny(['transactions.approve', 'transactions.edit', 'transactions.delete'])): ?>
                            <th class="text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">Belum ada data transaksi yang sesuai.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $tx): ?>
                            <?php
                            $statusBadge = match ($tx['status']) {
                                'approved' => 'soft-badge-success',
                                'rejected' => 'soft-badge-danger',
                                default    => 'soft-badge-warning',
                            };
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= e($tx['transaction_code']) ?></div>
                                    <div class="text-muted table-subtext"><?= e(formatDate($tx['transaction_date'])) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= e($tx['item_name']) ?></div>
                                    <div class="text-muted table-subtext">
                                        <?= e($tx['item_code']) ?> &bull; Stok kini: <?= (int) $tx['current_stock'] ?> <?= e($tx['unit_symbol']) ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php if ($tx['type'] === 'in'): ?>
                                        <span class="badge soft-badge-info rounded-pill">Masuk</span>
                                    <?php else: ?>
                                        <span class="badge soft-badge-secondary rounded-pill">Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-bold text-dark">
                                    <?= (int) $tx['quantity'] ?> <?= e($tx['unit_symbol']) ?>
                                </td>
                                <td style="max-width: 240px;">
                                    <?php if (!empty($tx['supplier_name'])): ?>
                                        <div class="fw-medium text-dark table-subtext">
                                            <i class="bi bi-truck me-1 text-primary"></i><?= e($tx['supplier_name']) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="text-secondary table-subtext"><?= e($tx['note'] ?: '-') ?></div>
                                </td>
                                <td>
                                    <div class="text-dark table-subtext">Input: <strong><?= e($tx['created_by_name']) ?></strong></div>
                                    <?php if (!empty($tx['approved_by_name'])): ?>
                                        <div class="text-muted table-subtext">Proses: <?= e($tx['approved_by_name']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $statusBadge ?> rounded-pill text-uppercase"><?= e($tx['status']) ?></span>
                                </td>
                                <?php if (RBAC::canAny(['transactions.approve', 'transactions.edit', 'transactions.delete'])): ?>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-1">
                                            <?php if ($tx['status'] === 'pending' && RBAC::can('transactions.approve')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-success tx-decision-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#txDecisionModal"
                                                        data-action="<?= e(baseUrl('index.php?page=transactions&action=approve')) ?>"
                                                        data-id="<?= (int) $tx['id'] ?>"
                                                        data-decision="approve"
                                                        data-label="<?= e($tx['transaction_code'] . ' (' . $tx['item_name'] . ' - ' . $tx['quantity'] . ' ' . $tx['unit_symbol'] . ')') ?>"
                                                        title="Setujui Transaksi">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger tx-decision-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#txDecisionModal"
                                                        data-action="<?= e(baseUrl('index.php?page=transactions&action=reject')) ?>"
                                                        data-id="<?= (int) $tx['id'] ?>"
                                                        data-decision="reject"
                                                        data-label="<?= e($tx['transaction_code'] . ' (' . $tx['item_name'] . ' - ' . $tx['quantity'] . ' ' . $tx['unit_symbol'] . ')') ?>"
                                                        title="Tolak Transaksi">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($tx['status'] === 'pending' && RBAC::can('transactions.edit')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary edit-tx-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editTransactionModal"
                                                        data-id="<?= (int) $tx['id'] ?>"
                                                        data-type="<?= e($tx['type']) ?>"
                                                        data-item-id="<?= (int) $tx['item_id'] ?>"
                                                        data-supplier-id="<?= (int) ($tx['supplier_id'] ?? 0) ?>"
                                                        data-quantity="<?= (int) $tx['quantity'] ?>"
                                                        data-date="<?= e($tx['transaction_date']) ?>"
                                                        data-note="<?= e($tx['note'] ?? '') ?>"
                                                        title="Ubah Transaksi Pending">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($tx['status'] !== 'approved' && RBAC::can('transactions.delete')): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger delete-confirm-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteConfirmModal"
                                                        data-action="<?= e(baseUrl('index.php?page=transactions&action=delete')) ?>"
                                                        data-id="<?= (int) $tx['id'] ?>"
                                                        data-label="transaksi <?= e($tx['transaction_code']) ?>"
                                                        title="Hapus Transaksi">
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

<?php if (RBAC::can('transactions.create')): ?>
<!-- Modal Catat Transaksi -->
<div class="modal fade" id="addTransactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=transactions&action=store')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Catat Transaksi Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Transaksi</label>
                        <select name="type" id="addTxType" class="form-select tx-type-select" data-supplier-group="addTxSupplierGroup" required>
                            <option value="in">Barang Masuk (Penambahan Stok)</option>
                            <option value="out">Barang Keluar (Pengambilan/Permintaan)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Transaksi</label>
                        <input type="date" name="transaction_date" class="form-control" value="<?= e(date('Y-m-d')) ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Pilih Barang ATK</label>
                        <select name="item_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php foreach ($items as $item): ?>
                                <option value="<?= (int) $item['id'] ?>">
                                    <?= e($item['code']) ?> - <?= e($item['name']) ?> (Stok: <?= (int) $item['stock'] ?> <?= e($item['unit_symbol']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jumlah</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-12" id="addTxSupplierGroup">
                        <label class="form-label fw-semibold">Supplier (Untuk Barang Masuk)</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">-- Pilih Supplier (Opsional) --</option>
                            <?php foreach ($suppliers as $sup): ?>
                                <option value="<?= (int) $sup['id'] ?>"><?= e($sup['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan / Divisi Peminta</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Contoh: Pengadaan rutin bulan ini / Permintaan Divisi Keuangan"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Transaksi (Pending)</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (RBAC::can('transactions.edit')): ?>
<!-- Modal Edit Transaksi Pending -->
<div class="modal fade" id="editTransactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="<?= e(baseUrl('index.php?page=transactions&action=update')) ?>" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="editTxId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Transaksi Pending</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Transaksi</label>
                        <select name="type" id="editTxType" class="form-select tx-type-select" data-supplier-group="editTxSupplierGroup" required>
                            <option value="in">Barang Masuk</option>
                            <option value="out">Barang Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Transaksi</label>
                        <input type="date" name="transaction_date" id="editTxDate" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Pilih Barang ATK</label>
                        <select name="item_id" id="editTxItemId" class="form-select" required>
                            <?php foreach ($items as $item): ?>
                                <option value="<?= (int) $item['id'] ?>">
                                    <?= e($item['code']) ?> - <?= e($item['name']) ?> (Stok: <?= (int) $item['stock'] ?> <?= e($item['unit_symbol']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jumlah</label>
                        <input type="number" name="quantity" id="editTxQuantity" class="form-control" min="1" required>
                    </div>
                    <div class="col-12" id="editTxSupplierGroup">
                        <label class="form-label fw-semibold">Supplier (Untuk Barang Masuk)</label>
                        <select name="supplier_id" id="editTxSupplierId" class="form-select">
                            <option value="">-- Pilih Supplier (Opsional) --</option>
                            <?php foreach ($suppliers as $sup): ?>
                                <option value="<?= (int) $sup['id'] ?>"><?= e($sup['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="note" id="editTxNote" class="form-control" rows="2"></textarea>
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

<?php if (RBAC::can('transactions.approve')): ?>
<!-- Modal Konfirmasi Approve / Reject -->
<div class="modal fade" id="txDecisionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="txDecisionForm" action="" class="modal-content border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" id="txDecisionId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="txDecisionTitle">Konfirmasi Keputusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2" id="txDecisionDesc"></p>
                <div class="p-3 bg-light rounded-3 small fw-semibold text-dark" id="txDecisionLabel"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn px-4" id="txDecisionSubmitBtn">Lanjutkan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (RBAC::can('transactions.delete')): ?>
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
