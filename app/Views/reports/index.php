<?php
$exportQuery = http_build_query([
    'page'       => 'reports',
    'action'     => 'exportCsv',
    'start_date' => $filters['start_date'],
    'end_date'   => $filters['end_date'],
    'type'       => $filters['type'],
    'status'     => $filters['status'],
]);
?>

<!-- Kop Laporan Khusus Saat Dicetak -->
<div class="d-none d-print-block mb-4 pb-3 border-bottom border-dark">
    <h4 class="fw-bold mb-1">LAPORAN PERSEDIAAN &amp; TRANSAKSI BARANG ATK</h4>
    <div class="small text-dark">
        <strong><?= e(appConfig('name')) ?></strong> &mdash; <?= e(appConfig('full_name')) ?>
    </div>
    <div class="small text-muted mt-1">
        Periode: <?= e(formatDate($filters['start_date'])) ?> s/d <?= e(formatDate($filters['end_date'])) ?>
        &bull; Dicetak pada: <?= e(date('d M Y H:i')) ?>
    </div>
</div>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 d-print-none">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Laporan Persediaan ATK</h4>
        <p class="text-secondary mb-0">Rekap transaksi barang masuk/keluar dan posisi stok barang gudang saat ini.</p>
    </div>
    <?php if (RBAC::can('reports.export')): ?>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline-dark px-3 py-2 fw-semibold rounded-3">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
            <a href="<?= e(baseUrl('index.php?' . $exportQuery)) ?>" class="btn btn-success px-3 py-2 fw-semibold rounded-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Filter Periode Laporan -->
<div class="card app-card mb-4 d-print-none">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(baseUrl('index.php')) ?>" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="reports">
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= e($filters['start_date']) ?>">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= e($filters['end_date']) ?>">
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Jenis</label>
                <select name="type" class="form-select">
                    <option value="">Semua</option>
                    <option value="in" <?= $filters['type'] === 'in' ? 'selected' : '' ?>>Masuk</option>
                    <option value="out" <?= $filters['type'] === 'out' ? 'selected' : '' ?>>Keluar</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="approved" <?= $filters['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="rejected" <?= $filters['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm px-3 py-2">Tampilkan</button>
                <a href="<?= e(baseUrl('index.php?page=reports')) ?>" class="btn btn-outline-secondary btn-sm px-3 py-2">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Periode -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-primary h-100">
            <div class="card-body p-3">
                <div class="kpi-label">Transaksi Ditemukan</div>
                <div class="kpi-value"><?= (int) $summary['total_tx'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-success h-100">
            <div class="card-body p-3">
                <div class="kpi-label">Barang Masuk (Approved)</div>
                <div class="kpi-value text-success"><?= (int) $summary['total_in_approved'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-warning h-100">
            <div class="card-body p-3">
                <div class="kpi-label">Barang Keluar (Approved)</div>
                <div class="kpi-value text-warning-emphasis"><?= (int) $summary['total_out_approved'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-danger h-100">
            <div class="card-body p-3">
                <div class="kpi-label">Item Stok Menipis Saat Ini</div>
                <div class="kpi-value text-danger"><?= (int) $lowStockCount ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel 1: Laporan Transaksi -->
<div class="card app-card mb-4">
    <div class="card-header bg-white py-3 px-4">
        <h6 class="mb-0 fw-bold text-dark">
            <i class="bi bi-journal-text text-primary me-2"></i>Laporan Riwayat Transaksi
            <span class="text-muted fw-normal small ms-1">
                (<?= e(formatDate($filters['start_date'])) ?> &ndash; <?= e(formatDate($filters['end_date'])) ?>)
            </span>
        </h6>
    </div>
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
                        <th class="text-center pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td>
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
                                    <div class="text-muted table-subtext"><?= e($tx['item_code']) ?> &bull; <?= e($tx['category_name']) ?></div>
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
                                <td>
                                    <?php if (!empty($tx['supplier_name'])): ?>
                                        <div class="fw-medium text-dark table-subtext"><?= e($tx['supplier_name']) ?></div>
                                    <?php endif; ?>
                                    <div class="text-secondary table-subtext"><?= e($tx['note'] ?: '-') ?></div>
                                </td>
                                <td class="table-subtext">
                                    <div>Input: <?= e($tx['created_by_name']) ?></div>
                                    <?php if (!empty($tx['approved_by_name'])): ?>
                                        <div class="text-muted">Proses: <?= e($tx['approved_by_name']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center pe-4">
                                    <span class="badge <?= $statusBadge ?> rounded-pill text-uppercase"><?= e($tx['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tabel 2: Laporan Posisi Stok Saat Ini -->
<div class="card app-card">
    <div class="card-header bg-white py-3 px-4">
        <h6 class="mb-0 fw-bold text-dark">
            <i class="bi bi-clipboard-data text-primary me-2"></i>Posisi Stok Barang ATK Saat Ini
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table app-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th class="text-center">Stok Aktual</th>
                        <th class="text-center">Stok Min</th>
                        <th class="text-center pe-4">Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stockItems)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data barang.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($stockItems as $item): ?>
                            <?php $isLow = (int) $item['stock'] <= (int) $item['min_stock']; ?>
                            <tr>
                                <td class="ps-4 fw-semibold"><?= e($item['code']) ?></td>
                                <td class="fw-medium text-dark"><?= e($item['name']) ?></td>
                                <td class="text-secondary"><?= e($item['category_name']) ?></td>
                                <td class="text-secondary"><?= e($item['location'] ?: '-') ?></td>
                                <td class="text-center fw-bold"><?= (int) $item['stock'] ?> <?= e($item['unit_symbol']) ?></td>
                                <td class="text-center text-secondary"><?= (int) $item['min_stock'] ?> <?= e($item['unit_symbol']) ?></td>
                                <td class="text-center pe-4">
                                    <?php if ($isLow): ?>
                                        <span class="badge soft-badge-danger rounded-pill">Perlu Restock</span>
                                    <?php else: ?>
                                        <span class="badge soft-badge-success rounded-pill">Aman</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
