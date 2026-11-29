<?php
/**
 * Konfigurasi Koneksi Database MySQL / MariaDB
 * Default di bawah ini disesuaikan untuk XAMPP lokal.
 * Saat di-hosting, ubah nilai host/dbname/username/password atau buat database.local.php.
 */

$dbConfig = [
    'host'     => '127.0.0.1',
    'port'     => '3306',
    'dbname'   => 'inven_atk',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
];

$localDbPath = __DIR__ . '/database.local.php';
if (file_exists($localDbPath)) {
    $localDb = require $localDbPath;
    if (is_array($localDb)) {
        $dbConfig = array_merge($dbConfig, $localDb);
    }
}

return $dbConfig;
