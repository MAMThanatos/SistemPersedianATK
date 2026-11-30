<?php
/**
 * Kelas RBAC (Role-Based Access Control)
 * Mengambil hak akses (permissions) user secara dinamis dari database
 * dan membatasi akses ke fitur atau URL yang tidak diizinkan.
 */

class RBAC
{
    /**
     * Cache daftar slug permission dalam satu siklus request HTTP
     * agar tidak mengulang query SQL berkali-kali dalam satu halaman.
     */
    private static ?array $cachedPermissions = null;

    /**
     * Mengambil seluruh slug permission milik user yang sedang login dari database
     */
    public static function getPermissions(): array
    {
        if (!Auth::check()) {
            return [];
        }

        if (self::$cachedPermissions !== null) {
            return self::$cachedPermissions;
        }

        $db = Database::getConnection();
        $sql = 'SELECT p.slug
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                INNER JOIN role_permissions rp ON rp.role_id = r.id
                INNER JOIN permissions p ON p.id = rp.permission_id
                WHERE u.id = :user_id AND u.is_active = 1';

        $stmt = $db->prepare($sql);
        $stmt->execute(['user_id' => Auth::id()]);

        self::$cachedPermissions = $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
        return self::$cachedPermissions;
    }

    /**
     * Mengecek apakah user memiliki suatu izin (contoh: RBAC::can('items.create'))
     */
    public static function can(string $permissionSlug): bool
    {
        return in_array($permissionSlug, self::getPermissions(), true);
    }

    /**
     * Mengecek apakah user memiliki minimal satu dari daftar izin yang diberikan
     */
    public static function canAny(array $permissionSlugs): bool
    {
        $userPermissions = self::getPermissions();
        foreach ($permissionSlugs as $slug) {
            if (in_array($slug, $userPermissions, true)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Melindungi aksi di Controller. Jika tidak punya izin, tampilkan halaman 403.
     */
    public static function authorize(string $permissionSlug): void
    {
        Auth::requireLogin();

        if (!self::can($permissionSlug)) {
            http_response_code(403);
            $errorView = __DIR__ . '/../Views/errors/403.php';
            if (file_exists($errorView)) {
                require $errorView;
            } else {
                echo '<h1>403 - Akses Ditolak</h1><p>Anda tidak memiliki izin (' . e($permissionSlug) . ') untuk mengakses halaman ini.</p>';
            }
            exit;
        }
    }

    /**
     * Mereset cache permission (berguna jika ada perubahan role/permission di request yang sama)
     */
    public static function clearCache(): void
    {
        self::$cachedPermissions = null;
    }
}
