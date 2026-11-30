<div class="dashboard-hero d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 p-4 rounded-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Dashboard Persediaan</h3>
        <p class="text-secondary mb-0">
            Selamat datang kembali, <strong class="text-dark"><?= e($currentUser['full_name'] ?? '-') ?></strong>.
            Peran aktif: <span class="badge soft-badge-primary rounded-pill"><?= e($currentUser['role_name'] ?? '-') ?></span>
            dengan <strong><?= (int) $permissionsCount ?></strong> hak akses RBAC.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (RBAC::can('transactions.create')): ?>
            <a href="<?= e(baseUrl('index.php?page=transactions')) ?>" class="btn btn-primary px-3 py-2 fw-semibold rounded-3">
                <i class="bi bi-plus-circle me-1"></i> Catat Transaksi
            </a>
        <?php endif; ?>
        <?php if (RBAC::can('rbac.view')): ?>
            <a href="<?= e(baseUrl('index.php?page=rbac')) ?>" class="btn btn-light border px-3 py-2 fw-semibold rounded-3">
                <i class="bi bi-shield-lock me-1 text-primary"></i> Kelola Matriks RBAC
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Kartu Ringkasan KPI -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-primary h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Jenis Barang ATK</div>
                    <div class="kpi-value"><?= (int) $stats['total_items'] ?></div>
                </div>
                <div class="stat-icon soft-icon-primary">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-success h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Total Unit Tersedia</div>
                    <div class="kpi-value"><?= (int) $stats['total_stock'] ?></div>
                </div>
                <div class="stat-icon soft-icon-success">
                    <i class="bi bi-archive"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-danger h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Stok Menipis</div>
                    <div class="kpi-value text-danger"><?= (int) $stats['low_stock'] ?></div>
                </div>
                <div class="stat-icon soft-icon-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-warning h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Menunggu Approval</div>
                    <div class="kpi-value text-warning-emphasis"><?= (int) $stats['pending_tx'] ?></div>
                </div>
                <div class="stat-icon soft-icon-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Peringatan Stok & Transaksi Terbaru -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card app-card h-100">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-exclamation-circle-fill text-danger me-2"></i>Peringatan Stok Minimum
                </h6>
                <?php if (RBAC::can('items.view')): ?>
                    <a href="<?= e(baseUrl('index.php?page=items')) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Lihat Semua
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table app-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Kode & Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center pe-4">Min</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lowStockItems)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        Semua stok barang masih dalam batas aman.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lowStockItems as $item): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold text-dark"><?= e($item['name']) ?></div>
                                            <div class="text-muted table-subtext"><?= e($item['code']) ?> &bull; <?= e($item['location'] ?: '-') ?></div>
                                        </td>
                                        <td class="text-secondary"><?= e($item['category_name']) ?></td>
                                        <td class="text-center">
                                            <span class="badge soft-badge-danger rounded-pill">
                                                <?= (int) $item['stock'] ?> <?= e($item['unit_symbol']) ?>
                                            </span>
                                        </td>
                                        <td class="text-center text-secondary pe-4"><?= (int) $item['min_stock'] ?> <?= e($item['unit_symbol']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card app-card h-100">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-clock-history text-primary me-2"></i>Transaksi Terbaru
                </h6>
                <?php if (RBAC::can('transactions.view')): ?>
                    <a href="<?= e(baseUrl('index.php?page=transactions')) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Lihat Semua
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table app-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Kode / Tanggal</th>
                                <th>Barang</th>
                                <th class="text-center">Jenis</th>
                                <th class="text-center pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentTransactions)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">Belum ada data transaksi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentTransactions as $tx): ?>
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
                                            <div class="fw-medium text-dark"><?= e($tx['item_name']) ?></div>
                                            <div class="text-muted table-subtext"><?= (int) $tx['quantity'] ?> <?= e($tx['unit_symbol']) ?> &bull; <?= e($tx['created_by']) ?></div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($tx['type'] === 'in'): ?>
                                                <span class="badge soft-badge-info rounded-pill">Masuk</span>
                                            <?php else: ?>
                                                <span class="badge soft-badge-secondary rounded-pill">Keluar</span>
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
    </div>
</div>
