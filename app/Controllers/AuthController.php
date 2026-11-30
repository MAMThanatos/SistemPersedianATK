<?php
/**
 * AuthController
 * Menangani tampilan login, proses autentikasi, dan logout.
 */

class AuthController
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect('index.php?page=dashboard');
        }

        $error = null;
        $oldUsername = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            $oldUsername = trim((string) ($_POST['username'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!verifyCsrf($token)) {
                $error = 'Sesi form tidak valid (CSRF). Silakan muat ulang halaman.';
            } else {
                $result = Auth::attempt($oldUsername, $password);
                if ($result['success']) {
                    setFlash('success', $result['message']);
                    redirect('index.php?page=dashboard');
                }
                $error = $result['message'];
            }
        }

        $pageTitle = 'Login - ' . appConfig('name');
        $flash = getFlash();
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function logout(): void
    {
        Auth::logout();
        setFlash('success', 'Anda telah keluar dari sistem.');
        redirect('index.php?page=login');
    }
}
