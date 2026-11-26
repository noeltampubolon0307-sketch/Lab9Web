<?php
// config/app.php - pengaturan umum aplikasi

// Ubah ke true setelah .htaccess aktif (URL menjadi /user/list, bukan index.php?page=user/list)
define('USE_REWRITE', false);

// Akun login demo (Tantangan: pembatasan akses).
// Hash dibuat saat runtime agar contoh mudah dijalankan; pada aplikasi nyata simpan hash tetap di database.
define('ADMIN_USER', 'admin');
define('ADMIN_PASSWORD_HASH', password_hash('admin123', PASSWORD_DEFAULT));
