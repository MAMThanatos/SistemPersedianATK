<?php
/**
 * Konfigurasi Umum Aplikasi StockFlow
 */

// Deteksi base URL otomatis agar berjalan di XAMPP maupun hosting (termasuk subfolder)
$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$scriptDir = str_replace('\\', '/', $scriptDir);
$scriptDir = rtrim($scriptDir, '/');
$scriptDir = str_replace(' ', '%20', $scriptDir);

$config = [
    'name'      => 'StockFlow',
    'full_name' => 'Sistem Informasi Persediaan Barang & ATK',
    'timezone'  => 'Asia/Jakarta',
    'base_url'  => $scriptDir,
];

// Jika ada file konfigurasi lokal (opsional, diabaikan oleh Git), gabungkan
$localConfigPath = __DIR__ . '/app.local.php';
if (file_exists($localConfigPath)) {
    $localConfig = require $localConfigPath;
    if (is_array($localConfig)) {
        $config = array_merge($config, $localConfig);
    }
}

return $config;
