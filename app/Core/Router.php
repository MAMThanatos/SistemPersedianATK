<?php
/**
 * Kelas Router
 * Mengarahkan parameter ?page=... dan ?action=... ke Controller dan method yang sesuai.
 */

class Router
{
    /**
     * Daftar halaman resmi aplikasi dan Controller penanganannya
     */
    private static array $routes = [
        'login'        => ['controller' => 'AuthController',        'defaultAction' => 'loginForm'],
        'logout'       => ['controller' => 'AuthController',        'defaultAction' => 'logout'],
        'dashboard'    => ['controller' => 'DashboardController',   'defaultAction' => 'index'],
        'items'        => ['controller' => 'ItemController',        'defaultAction' => 'index'],
        'categories'   => ['controller' => 'CategoryController',    'defaultAction' => 'index'],
        'suppliers'    => ['controller' => 'SupplierController',    'defaultAction' => 'index'],
        'transactions' => ['controller' => 'TransactionController', 'defaultAction' => 'index'],
        'reports'      => ['controller' => 'ReportController',      'defaultAction' => 'index'],
        'users'        => ['controller' => 'UserController',        'defaultAction' => 'index'],
        'rbac'         => ['controller' => 'RbacController',        'defaultAction' => 'index'],
    ];

    public static function dispatch(): void
    {
        $defaultPage = Auth::check() ? 'dashboard' : 'login';
        $page = trim((string) ($_GET['page'] ?? $defaultPage));

        if (!isset(self::$routes[$page])) {
            http_response_code(404);
            echo '<h1>404 - Halaman Tidak Ditemukan</h1><p>Halaman "' . e($page) . '" tidak tersedia.</p>';
            exit;
        }

        $route = self::$routes[$page];
        $controllerName = $route['controller'];
        $controllerFile = __DIR__ . '/../Controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(501);
            echo '<h1>Modul Belum Tersedia</h1><p>Controller <code>' . e($controllerName) . '</code> belum dibuat pada tahap ini.</p>';
            exit;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            exit('Class controller tidak ditemukan: ' . e($controllerName));
        }

        $controller = new $controllerName();
        $action = trim((string) ($_GET['action'] ?? $route['defaultAction']));

        // Pastikan nama method hanya karakter aman dan ada di dalam Controller
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $action) || !method_exists($controller, $action)) {
            http_response_code(404);
            echo '<h1>404 - Aksi Tidak Ditemukan</h1><p>Aksi "' . e($action) . '" tidak tersedia pada modul ini.</p>';
            exit;
        }

        $controller->$action();
    }
}
