<?php
/**
 * Front Controller (Pintu Masuk Utama Aplikasi InvenATK)
 * Semua request halaman masuk melalui file ini.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/app/Core/Helpers.php';

date_default_timezone_set((string) appConfig('timezone', 'Asia/Jakarta'));

require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Auth.php';
require_once __DIR__ . '/app/Core/RBAC.php';
require_once __DIR__ . '/app/Core/Router.php';

Router::dispatch();
