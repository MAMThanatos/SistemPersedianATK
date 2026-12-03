<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Login - StockFlow') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(assetUrl('css/style.css')) ?>" rel="stylesheet">
</head>
<body class="login-page d-flex align-items-center justify-content-center min-vh-100 py-5 px-3">
<?php
$popupFlash = $flash ?? (!empty($error) ? ['type' => 'danger', 'message' => $error] : null);
require __DIR__ . '/../layouts/flash_popup.php';
?>

<div class="login-container w-100">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center gap-2 mb-2">
            <span class="login-logo-mark">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <span class="fs-4 fw-bold text-dark tracking-tight"><?= e(appConfig('name')) ?></span>
        </div>
        <p class="text-secondary small mb-0"><?= e(appConfig('full_name')) ?></p>
    </div>

    <div class="card login-card border-0 rounded-4">
        <div class="card-body p-4 p-sm-5">
            <div class="mb-4">
                <h5 class="fw-bold text-dark mb-1">Masuk ke Akun</h5>
                <p class="text-secondary small mb-0">Masukkan kredensial Anda untuk mengakses sistem.</p>
            </div>

            <form method="POST" action="<?= e(baseUrl('index.php?page=login')) ?>" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold text-dark">Username</label>
                    <input type="text"
                           class="form-control login-input"
                           id="username"
                           name="username"
                           value="<?= e($oldUsername ?? '') ?>"
                           placeholder="Masukkan username"
                           required
                           autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                    <div class="input-group">
                        <input type="password"
                               class="form-control login-input border-end-0"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               required>
                        <button type="button"
                                class="btn btn-outline-secondary login-eye-btn"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan Password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn login-submit-btn w-100 fw-semibold rounded-3">
                    Masuk
                </button>
            </form>
        </div>
    </div>

    <p class="text-center text-muted small mt-4 mb-0">
        &copy; <?= date('Y') ?> <?= e(appConfig('name')) ?>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(assetUrl('js/app.js')) ?>"></script>
</body>
</html>
