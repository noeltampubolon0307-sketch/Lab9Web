<?php
// config/database.php - satu-satunya tempat koneksi database dikelola.
// Koneksi dibuat saat pertama kali db() dipanggil, sehingga halaman tanpa database tetap bisa dibuka.

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = 'localhost';
    $name = 'Lab9web';
    $user = 'root';
    $pass = '';

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$name;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Terjadi kesalahan pada koneksi database.');
    }
    return $pdo;
}
