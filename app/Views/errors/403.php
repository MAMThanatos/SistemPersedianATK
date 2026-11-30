<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(assetUrl('css/style.css')) ?>" rel="stylesheet">
</head>
<body class="app-body d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card app-card p-5 rounded-4">
                <div class="text-danger mb-3" style="font-size: 3.5rem;">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
                <h2 class="fw-bold mb-2">403 &mdash; Akses Ditolak</h2>
                <p class="text-secondary mb-4">
                    Maaf, peran akun Anda tidak memiliki izin RBAC untuk mengakses halaman atau aksi tersebut.
                </p>
                <div>
                    <a href="<?= e(baseUrl('index.php?page=dashboard')) ?>" class="btn btn-primary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
