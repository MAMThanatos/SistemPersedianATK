<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Persediaan</h4>
        <p class="text-muted mb-0 small">
            Selamat datang, <strong><?= e($currentUser['full_name'] ?? '-') ?></strong>.
            Anda login dengan role <span class="badge bg-primary"><?= e($currentUser['role_name'] ?? '-') ?></span>
            (memiliki <strong><?= (int) $permissionsCount ?></strong> izin akses aktif di RBAC).
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (RBAC::can('transactions.create')): ?>
            <a href="<?= e(baseUrl('index.php?page=transactions')) ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Catat Transaksi
            </a>
        <?php endif; ?>
        <?php if (RBAC::can('rbac.view')): ?>
            <a href="<?= e(baseUrl('index.php?page=rbac')) ?>" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-shield-lock me-1"></i> Kelola Matriks RBAC
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Kartu Ringkasan KPI -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Jenis Barang ATK</div>
                    <div class="fs-3 fw-bold"><?= (int) $stats['total_items'] ?></div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Unit Tersedia</div>
                    <div class="fs-3 fw-bold"><?= (int) $stats['total_stock'] ?></div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-archive"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Peringatan Stok Menipis</div>
                    <div class="fs-3 fw-bold text-danger"><?= (int) $stats['low_stock'] ?></div>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Menunggu Approval</div>
                    <div class="fs-3 fw-bold text-warning"><?= (int) $stats['pending_tx'] ?></div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Peringatan Stok & Transaksi Terbaru -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-exclamation-circle text-danger me-1"></i> Peringatan Stok Minimum
                </h6>
                <?php if (RBAC::can('items.view')): ?>
                    <a href="<?= e(baseUrl('index.php?page=items')) ?>" class="btn btn-sm btn-link text-decoration-none">Lihat Semua</a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode & Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Min</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lowStockItems)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Semua stok barang masih dalam batas aman.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lowStockItems as $item): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold"><?= e($item['name']) ?></div>
                                            <small class="text-muted"><?= e($item['code']) ?> &bull; <?= e($item['location'] ?: '-') ?></small>
                                        </td>
                                        <td><?= e($item['category_name']) ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-danger"><?= (int) $item['stock'] ?> <?= e($item['unit_symbol']) ?></span>
                                        </td>
                                        <td class="text-center text-muted"><?= (int) $item['min_stock'] ?> <?= e($item['unit_symbol']) ?></td>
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
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-clock-history text-primary me-1"></i> Transaksi Terbaru
                </h6>
                <?php if (RBAC::can('transactions.view')): ?>
                    <a href="<?= e(baseUrl('index.php?page=transactions')) ?>" class="btn btn-sm btn-link text-decoration-none">Lihat Semua</a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode / Tanggal</th>
                                <th>Barang</th>
                                <th class="text-center">Jenis</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentTransactions)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data transaksi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentTransactions as $tx): ?>
                                    <?php
                                    $statusBadge = match ($tx['status']) {
                                        'approved' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        default    => 'bg-warning text-dark',
                                    };
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold"><?= e($tx['transaction_code']) ?></div>
                                            <small class="text-muted"><?= e(formatDate($tx['transaction_date'])) ?></small>
                                        </td>
                                        <td>
                                            <div><?= e($tx['item_name']) ?></div>
                                            <small class="text-muted"><?= (int) $tx['quantity'] ?> <?= e($tx['unit_symbol']) ?> &bull; <?= e($tx['created_by']) ?></small>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($tx['type'] === 'in'): ?>
                                                <span class="badge bg-info text-dark">Masuk</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Keluar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?= $statusBadge ?> text-uppercase"><?= e($tx['status']) ?></span>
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
