<?php
/**
 * Kelas Database (Singleton PDO)
 * Bertugas membuat satu koneksi aman ke MySQL menggunakan Prepared Statements.
 */

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['dbname'],
                $config['charset']
            );

            try {
                self::$instance = new PDO($dsn, $config['username'], $config['password'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Koneksi database gagal. Pastikan MySQL aktif dan database "' . htmlspecialchars($config['dbname'], ENT_QUOTES, 'UTF-8') . '" sudah dibuat.');
            }
        }

        return self::$instance;
    }
}
