<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Login - InvenATK') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(assetUrl('css/style.css')) ?>" rel="stylesheet">
</head>
<body class="login-page d-flex align-items-center min-vh-100 py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card login-shell border-0 shadow-lg overflow-hidden rounded-4">
                <div class="row g-0">
                    <!-- Panel Kiri: Showcase Aplikasi -->
                    <div class="col-md-5 login-brand-panel text-white p-4 p-lg-5 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-4">
                                <span class="login-brand-icon">
                                    <i class="bi bi-box-seam-fill"></i>
                                </span>
                                <div>
                                    <div class="fs-4 fw-bold lh-1"><?= e(appConfig('name')) ?></div>
                                    <small class="text-white-50">Inventory Management</small>
                                </div>
                            </div>

                            <h5 class="fw-bold mb-2">Kelola Stok ATK Lebih Terstruktur</h5>
                            <p class="text-white-50 mb-4" style="font-size: 0.92rem;">
                                <?= e(appConfig('full_name')) ?> berbasis web dengan pengendalian hak akses dinamis.
                            </p>

                            <ul class="list-unstyled d-grid gap-3 mb-0" style="font-size: 0.9rem;">
                                <li class="d-flex align-items-start gap-2">
                                    <i class="bi bi-check-circle-fill text-info mt-1"></i>
                                    <span>Pantau stok aktual &amp; peringatan stok minimum secara real-time</span>
                                </li>
                                <li class="d-flex align-items-start gap-2">
                                    <i class="bi bi-check-circle-fill text-info mt-1"></i>
                                    <span>Alur barang masuk &amp; keluar dilengkapi verifikasi persetujuan</span>
                                </li>
                                <li class="d-flex align-items-start gap-2">
                                    <i class="bi bi-check-circle-fill text-info mt-1"></i>
                                    <span>Pengelolaan Role &amp; Matriks RBAC langsung dari dashboard</span>
                                </li>
                            </ul>
                        </div>

                        <div class="pt-4 mt-4 border-top border-white border-opacity-10 small text-white-50">
                            &copy; <?= date('Y') ?> <?= e(appConfig('name')) ?> &bull; Web Pemrograman 2
                        </div>
                    </div>

                    <!-- Panel Kanan: Form Login -->
                    <div class="col-md-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <span class="badge soft-badge-primary rounded-pill mb-2">Portal Masuk Sistem</span>
                            <h3 class="fw-bold text-dark mb-1">Selamat Datang Kembali</h3>
                            <p class="text-secondary mb-0">Masukkan username dan password akun Anda.</p>
                        </div>

                        <?php if (!empty($flash)): ?>
                            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show py-2 border-0 shadow-sm" role="alert">
                                <?= e($flash['message']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger py-2 border-0 shadow-sm" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= e($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?= e(baseUrl('index.php?page=login')) ?>" autocomplete="off">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold text-dark">Username</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0 text-secondary">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1 fs-6" id="username" name="username"
                                           value="<?= e($oldUsername ?? '') ?>" placeholder="Contoh: admin" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold text-dark">Password</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0 text-secondary">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control border-start-0 border-end-0 ps-1 fs-6" id="password" name="password"
                                           placeholder="Masukkan password" required>
                                    <button type="button" class="input-group-text bg-light text-secondary" id="togglePasswordBtn" aria-label="Tampilkan Password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold rounded-3 login-submit-btn">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
                            </button>
                        </form>

                        <!-- Akun Demo Ringkas -->
                        <div class="mt-4 pt-3 border-top">
                            <div class="text-secondary small fw-semibold mb-2">
                                <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Uji Coba Cepat Akun Demo:
                            </div>
                            <div class="row g-2">
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 py-2 demo-fill-btn"
                                            data-username="admin" data-password="admin123">
                                        <div class="fw-bold text-dark">Admin</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">admin / admin123</div>
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 py-2 demo-fill-btn"
                                            data-username="staff" data-password="staff123">
                                        <div class="fw-bold text-dark">Staff</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">staff / staff123</div>
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 py-2 demo-fill-btn"
                                            data-username="manager" data-password="manager123">
                                        <div class="fw-bold text-dark">Manager</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">manager / manager123</div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(assetUrl('js/app.js')) ?>"></script>
</body>
</html>
