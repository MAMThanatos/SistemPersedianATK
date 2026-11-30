<?php
/**
 * Kelas Auth
 * Mengelola proses login, logout, pengecekan status login, dan data user di session.
 */

require_once __DIR__ . '/../Models/User.php';

class Auth
{
    /**
     * Mencoba login menggunakan username dan password
     * Mengembalikan ['success' => bool, 'message' => string]
     */
    public static function attempt(string $username, string $password): array
    {
        $username = trim($username);
        if ($username === '' || $password === '') {
            return [
                'success' => false,
                'message' => 'Username dan password wajib diisi.',
            ];
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'message' => 'Username atau password salah.',
            ];
        }

        if ((int) $user['is_active'] !== 1) {
            return [
                'success' => false,
                'message' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin.',
            ];
        }

        // Regenerasi ID session untuk keamanan (mencegah session fixation)
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'        => (int) $user['id'],
            'role_id'   => (int) $user['role_id'],
            'role_name' => $user['role_name'],
            'role_slug' => $user['role_slug'],
            'full_name' => $user['full_name'],
            'username'  => $user['username'],
            'email'     => $user['email'],
        ];

        return [
            'success' => true,
            'message' => 'Login berhasil. Selamat datang, ' . $user['full_name'] . '!',
        ];
    }

    /**
     * Mengecek apakah user sudah login
     */
    public static function check(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    /**
     * Mengambil data user yang sedang login dari session
     */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    public static function roleId(): ?int
    {
        return isset($_SESSION['user']['role_id']) ? (int) $_SESSION['user']['role_id'] : null;
    }

    /**
     * Memastikan halaman hanya bisa diakses jika sudah login
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            setFlash('warning', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
            redirect('index.php?page=login');
        }
    }

    /**
     * Menghapus session login (logout)
     */
    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }
}
