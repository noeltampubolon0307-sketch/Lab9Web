<?php
// index.php - titik masuk aplikasi sekaligus ROUTER.
session_start();
ob_start(); // memungkinkan redirect (header) dari dalam modul setelah header HTML dimuat

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

// WHITELIST rute: hanya halaman di daftar ini yang boleh dimuat.
// 'auth' => true berarti halaman hanya dapat diakses setelah login.
$routes = [
    'dashboard'   => ['file' => __DIR__ . '/views/dashboard.php',     'title' => 'Dashboard',       'auth' => false],
    'profil'      => ['file' => __DIR__ . '/views/profil.php',        'title' => 'Profil',          'auth' => false],
    'kontak'      => ['file' => __DIR__ . '/views/kontak.php',        'title' => 'Kontak',          'auth' => false],
    'login'       => ['file' => __DIR__ . '/modules/auth/login.php',  'title' => 'Login',           'auth' => false],
    'logout'      => ['file' => __DIR__ . '/modules/auth/logout.php', 'title' => 'Logout',          'auth' => false],
    'user/list'   => ['file' => __DIR__ . '/modules/user/list.php',   'title' => 'Data Pengguna',   'auth' => true],
    'user/add'    => ['file' => __DIR__ . '/modules/user/add.php',    'title' => 'Tambah Pengguna', 'auth' => true],
    'user/edit'   => ['file' => __DIR__ . '/modules/user/edit.php',   'title' => 'Ubah Pengguna',   'auth' => true],
    'user/delete' => ['file' => __DIR__ . '/modules/user/delete.php', 'title' => 'Hapus Pengguna',  'auth' => true],
];

$page = $_GET['page'] ?? 'dashboard';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    // Rute tidak dikenal / tipe salah / kosong -> 404
    http_response_code(404);
    $currentRoute = null;
    $pageTitle    = '404';
    $contentFile  = __DIR__ . '/views/404.php';
} else {
    $currentRoute = $page;
    $route        = $routes[$page];
    $pageTitle    = $route['title'];
    $contentFile  = $route['file'];

    // Pembatasan akses halaman modul
    if ($route['auth'] && !is_logged_in()) {
        flash_error('Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        redirect('login');
    }
}

require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';
ob_end_flush();
