<?php
/**
 * Kumpulan Fungsi Bantuan (Helpers)
 * Digunakan di Controller dan View agar kode lebih ringkas dan aman.
 */

function appConfig(?string $key = null, mixed $default = null): mixed
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../../config/app.php';
    }

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? $default;
}

/**
 * Menghasilkan URL lengkap aplikasi, contoh: baseUrl('index.php?page=dashboard')
 */
function baseUrl(string $path = ''): string
{
    $base = rtrim((string) appConfig('base_url', ''), '/');
    $cleanPath = ltrim($path, '/');

    if ($cleanPath === '') {
        return $base !== '' ? $base . '/' : '/';
    }

    return ($base !== '' ? $base : '') . '/' . $cleanPath;
}

/**
 * Menghasilkan URL ke folder aset statis (public/assets)
 */
function assetUrl(string $path): string
{
    return baseUrl('public/assets/' . ltrim($path, '/'));
}

/**
 * Mencegah serangan XSS saat menampilkan teks dari database ke HTML
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Mengarahkan browser ke halaman lain lalu menghentikan eksekusi skrip
 */
function redirect(string $path): never
{
    header('Location: ' . baseUrl($path));
    exit;
}

/**
 * Menyimpan pesan notifikasi sementara (flash message) di session
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Mengambil dan menghapus pesan notifikasi sementara
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Membuat / mengambil CSRF token untuk keamanan form POST
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memverifikasi CSRF token dari request POST
 */
function verifyCsrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format tanggal ke tampilan ringkas Indonesia (contoh: 28 Nov 2026)
 */
function formatDate(?string $date): string
{
    if (empty($date)) {
        return '-';
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return $date;
    }

    $months = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    $day = date('d', $timestamp);
    $month = $months[(int) date('n', $timestamp)] ?? date('M', $timestamp);
    $year = date('Y', $timestamp);

    return "$day $month $year";
}
