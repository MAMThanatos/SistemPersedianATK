<?php
$popup = $popupFlash ?? $flash ?? null;
if (!empty($popup)):
    $type = $popup['type'] ?? 'info';
    $meta = match ($type) {
        'success' => ['title' => 'Berhasil',  'icon' => 'bi-check-circle-fill',        'tone' => 'success'],
        'danger'  => ['title' => 'Gagal',     'icon' => 'bi-x-circle-fill',            'tone' => 'danger'],
        'warning' => ['title' => 'Perhatian', 'icon' => 'bi-exclamation-triangle-fill', 'tone' => 'warning'],
        default   => ['title' => 'Informasi', 'icon' => 'bi-info-circle-fill',         'tone' => 'info'],
    };
?>
<div class="toast-container position-fixed top-0 end-0 p-3 d-print-none" style="z-index: 1090;">
    <div id="appFlashToast"
         class="toast app-toast app-toast-<?= e($meta['tone']) ?> border-0 rounded-4"
         role="alert" aria-live="assertive" aria-atomic="true"
         data-bs-autohide="true" data-bs-delay="4500">
        <div class="d-flex align-items-start gap-3 p-3">
            <span class="app-toast-icon soft-icon-<?= e($meta['tone']) ?>">
                <i class="bi <?= e($meta['icon']) ?>"></i>
            </span>
            <div class="flex-grow-1">
                <div class="fw-bold text-dark mb-1" style="font-size: 0.92rem;"><?= e($meta['title']) ?></div>
                <div class="text-secondary" style="font-size: 0.88rem;"><?= e($popup['message'] ?? '') ?></div>
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>
<?php endif; ?>
