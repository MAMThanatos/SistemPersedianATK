<?php
$user = Auth::user();
$activePage = $activePage ?? '';
$flash = getFlash();
?>
<!-- Sidebar Navigasi Dinamis (Menyesuaikan Hak Akses RBAC) -->
<aside id="appSidebar" class="app-sidebar text-white d-flex flex-column">
    <div class="sidebar-header px-3 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center justify-content-between">
        <a href="<?= e(baseUrl('index.php?page=dashboard')) ?>" class="text-decoration-none text-white d-flex align-items-center gap-2">
            <span class="brand-logo-box">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <div>
                <div class="fw-bold fs-5 lh-1"><?= e(appConfig('name')) ?></div>
                <small class="sidebar-subtitle">Sistem Persediaan ATK</small>
            </div>
        </a>
        <button type="button" class="btn btn-sm btn-outline-light d-lg-none" id="sidebarCloseBtn" aria-label="Tutup Menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="sidebar-nav flex-grow-1 p-3 overflow-y-auto">
        <ul class="nav flex-column gap-1">
            <?php if (RBAC::can('dashboard.view')): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>"
                       href="<?= e(baseUrl('index.php?page=dashboard')) ?>">
                        <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                    </a>
                </li>
            <?php endif; ?>

            <?php if (RBAC::canAny(['items.view', 'categories.view', 'suppliers.view'])): ?>
                <li class="nav-section-title mt-3 mb-1 px-2 text-uppercase">Master Persediaan</li>
                <?php if (RBAC::can('items.view')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'items' ? 'active' : '' ?>"
                           href="<?= e(baseUrl('index.php?page=items')) ?>">
                            <i class="bi bi-boxes me-2"></i> Data Barang ATK
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (RBAC::can('categories.view')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'categories' ? 'active' : '' ?>"
                           href="<?= e(baseUrl('index.php?page=categories')) ?>">
                            <i class="bi bi-tags me-2"></i> Kategori & Satuan
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (RBAC::can('suppliers.view')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'suppliers' ? 'active' : '' ?>"
                           href="<?= e(baseUrl('index.php?page=suppliers')) ?>">
                            <i class="bi bi-truck me-2"></i> Data Supplier
                        </a>
                    </li>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (RBAC::canAny(['transactions.view', 'reports.view'])): ?>
                <li class="nav-section-title mt-3 mb-1 px-2 text-uppercase">Transaksi & Laporan</li>
                <?php if (RBAC::can('transactions.view')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'transactions' ? 'active' : '' ?>"
                           href="<?= e(baseUrl('index.php?page=transactions')) ?>">
                            <i class="bi bi-arrow-left-right me-2"></i> Barang Masuk & Keluar
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (RBAC::can('reports.view')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'reports' ? 'active' : '' ?>"
                           href="<?= e(baseUrl('index.php?page=reports')) ?>">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Persediaan
                        </a>
                    </li>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (RBAC::canAny(['users.view', 'rbac.view'])): ?>
                <li class="nav-section-title mt-3 mb-1 px-2 text-uppercase">Administrasi & RBAC</li>
                <?php if (RBAC::can('users.view')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'users' ? 'active' : '' ?>"
                           href="<?= e(baseUrl('index.php?page=users')) ?>">
                            <i class="bi bi-people me-2"></i> Manajemen User
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (RBAC::can('rbac.view')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'rbac' ? 'active' : '' ?>"
                           href="<?= e(baseUrl('index.php?page=rbac')) ?>">
                            <i class="bi bi-shield-lock me-2"></i> Role & Matriks RBAC
                        </a>
                    </li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="p-3 border-top border-white border-opacity-10">
        <div class="sidebar-user-card d-flex align-items-center justify-content-between p-2 rounded-3">
            <div class="d-flex align-items-center gap-2 text-truncate pe-2">
                <span class="user-avatar-circle">
                    <?= e(strtoupper(substr((string) ($user['full_name'] ?? 'U'), 0, 1))) ?>
                </span>
                <div class="text-truncate">
                    <div class="fw-semibold text-truncate text-white" style="font-size: 0.9rem;">
                        <?= e($user['full_name'] ?? 'Pengguna') ?>
                    </div>
                    <div class="sidebar-role-text"><?= e($user['role_name'] ?? '-') ?></div>
                </div>
            </div>
            <a href="<?= e(baseUrl('index.php?page=logout')) ?>" class="btn btn-sm btn-outline-light border-opacity-25" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</aside>

<!-- Area Konten Utama -->
<div class="app-main flex-grow-1 d-flex flex-column min-vh-100">
    <header class="app-topbar bg-white px-3 px-md-4 d-flex align-items-center justify-content-between sticky-top">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggleBtn" aria-label="Buka Menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h6 class="mb-0 fw-semibold text-dark"><?= e(appConfig('full_name')) ?></h6>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-sm-flex align-items-center gap-2 topbar-user-pill">
                <i class="bi bi-person-circle text-primary"></i>
                <span class="text-secondary">Akun:</span>
                <strong class="text-dark"><?= e($user['username'] ?? '-') ?></strong>
                <span class="badge soft-badge-primary rounded-pill"><?= e($user['role_name'] ?? '-') ?></span>
            </div>
            <a href="<?= e(baseUrl('index.php?page=logout')) ?>" class="btn btn-sm btn-outline-danger rounded-3 px-3">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </a>
        </div>
    </header>

    <main class="p-3 p-md-4 flex-grow-1">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm border-0" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
