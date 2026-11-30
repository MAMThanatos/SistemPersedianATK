<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Login - InvenATK') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(assetUrl('css/style.css')) ?>" rel="stylesheet">
</head>
<body class="login-page d-flex align-items-center min-vh-100 py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-7">
            <div class="card border-0 shadow-lg overflow-hidden rounded-4">
                <div class="row g-0">
                    <!-- Panel Kiri: Identitas Aplikasi -->
                    <div class="col-md-5 bg-primary text-white p-4 d-flex flex-column justify-content-between login-brand-panel">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-white text-primary rounded-3 p-2 fs-5">
                                    <i class="bi bi-box-seam-fill"></i>
                                </span>
                                <span class="fs-4 fw-bold"><?= e(appConfig('name')) ?></span>
                            </div>
                            <p class="small opacity-75 mb-4">
                                <?= e(appConfig('full_name')) ?> dengan penerapan Role Based Access Control (RBAC).
                            </p>
                        </div>

                        <div class="bg-white bg-opacity-10 rounded-3 p-3 small">
                            <div class="fw-semibold mb-2">
                                <i class="bi bi-person-badge me-1"></i> Akun Demo (Klik untuk isi):
                            </div>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-sm btn-light text-start demo-fill-btn"
                                        data-username="admin" data-password="admin123">
                                    <strong>Admin:</strong> <code>admin</code> / <code>admin123</code>
                                </button>
                                <button type="button" class="btn btn-sm btn-light text-start demo-fill-btn"
                                        data-username="staff" data-password="staff123">
                                    <strong>Staff:</strong> <code>staff</code> / <code>staff123</code>
                                </button>
                                <button type="button" class="btn btn-sm btn-light text-start demo-fill-btn"
                                        data-username="manager" data-password="manager123">
                                    <strong>Manager:</strong> <code>manager</code> / <code>manager123</code>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Panel Kanan: Form Login -->
                    <div class="col-md-7 p-4 p-md-5 bg-white">
                        <h4 class="fw-bold mb-1">Masuk ke Sistem</h4>
                        <p class="text-muted small mb-4">Gunakan akun Anda untuk mengelola persediaan ATK.</p>

                        <?php if (!empty($flash)): ?>
                            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show py-2 small" role="alert">
                                <?= e($flash['message']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger py-2 small" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= e($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?= e(baseUrl('index.php?page=login')) ?>" autocomplete="off">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="username" name="username"
                                           value="<?= e($oldUsername ?? '') ?>" placeholder="Masukkan username" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password"
                                           placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <p class="text-center text-muted small mt-3 mb-0">
                &copy; <?= date('Y') ?> <?= e(appConfig('name')) ?> &mdash; Web Pemrograman 2
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(assetUrl('js/app.js')) ?>"></script>
</body>
</html>
