# Lab9Web - Praktikum 9: PHP Modular

## Tujuan Project
Menerapkan modularisasi program PHP: template bersama (header/footer), library function (helper),
struktur direktori modular, dan router sederhana dengan whitelist rute. Project juga mencakup
refactoring CRUD pengguna dan seluruh tantangan mandiri.

## Kebutuhan Perangkat
- PHP 8.0+ (memakai `str_starts_with`), ekstensi PDO MySQL dan mbstring
- Apache + MySQL/MariaDB (XAMPP/Laragon), `mod_rewrite` untuk tantangan URL rewrite
- Browser dan Visual Studio Code

## Cara Menjalankan
1. Letakkan folder `Lab9Web` di docroot (`htdocs` / `www`).
2. Import `project/database.sql` melalui phpMyAdmin (membuat database `db_latihan` dan tabel `users`).
3. Sesuaikan kredensial pada `project/config/database.php` bila perlu.
4. Latihan 1: buka `http://localhost/Lab9Web/latihan1_template/home.php`.
5. Latihan 2-4 dan tantangan: buka `http://localhost/Lab9Web/project/index.php`.
6. Login demo: **admin / admin123** (diperlukan untuk modul Pengguna).

## Struktur Direktori
```
Lab9Web/
├── latihan1_template/        # Latihan 1: header, footer, home, profil, kontak, style.css
└── project/                  # Latihan 2, 3, 4 + tantangan
    ├── index.php             # router (whitelist rute, 404, pembatasan akses)
    ├── .htaccess             # URL rewrite (opsional)
    ├── database.sql
    ├── config/
    │   ├── app.php           # pengaturan umum (USE_REWRITE, akun demo)
    │   └── database.php      # satu-satunya koneksi database (PDO)
    ├── views/                # header, footer, dashboard, profil, kontak, 404
    ├── helpers/functions.php # formatRupiah, hitungDiskon, hitungTotal, validasiEmail, ringkasTeks,
    │                         # e, url, asset, flash_*, csrf_*, is_active, is_logged_in
    ├── modules/
    │   ├── user/             # list, add, edit, delete, _form (partial)
    │   └── auth/             # login, logout
    └── assets/css, assets/js
```

## Daftar Rute
| Rute | File | Akses |
|---|---|---|
| `dashboard` (default) | views/dashboard.php | publik |
| `profil` | views/profil.php | publik |
| `kontak` | views/kontak.php | publik |
| `login` | modules/auth/login.php | publik |
| `logout` | modules/auth/logout.php | publik (POST) |
| `user/list` | modules/user/list.php | **login** |
| `user/add` | modules/user/add.php | **login** |
| `user/edit` | modules/user/edit.php | **login** |
| `user/delete` | modules/user/delete.php | **login**, hanya POST |
| selain itu | views/404.php | status HTTP 404 |

## Pemetaan Latihan
- **Latihan 1**: `latihan1_template/` (header/footer dimuat dengan `require_once`, tanpa salinan kode).
- **Latihan 2**: `project/helpers/functions.php`; dipakai di dashboard (formatRupiah, hitungDiskon, hitungTotal, ringkasTeks),
  kontak/add/edit (validasiEmail), dan list (ringkasTeks).
- **Latihan 3**: `project/index.php` (9 rute, whitelist, 404, input `page` tidak pernah dipakai sebagai path).
- **Latihan 4**: `project/modules/user/*` + `config/database.php`; semua tautan memakai `url()`.

## Tantangan Mandiri
1. **Menu aktif**: `is_active()` / `nav_class()` membandingkan `$currentRoute` dengan menu (lihat `views/header.php`).
2. **Pesan sukses/gagal**: `flash_success()`, `flash_error()`, `flash_render()` berbasis session.
3. **Pembatasan akses**: rute ber-`'auth' => true` di router diarahkan ke login bila belum login.
4. **URL rewrite**: salin `.htaccess`, sesuaikan `RewriteBase`, lalu ubah `USE_REWRITE` menjadi `true` pada `config/app.php`.
   Syarat: `mod_rewrite` aktif dan `AllowOverride All` pada direktori htdocs. Contoh hasil: `/Lab9Web/project/user/list`.

## Catatan Keamanan
Query memakai prepared statement, output di-escape dengan `e()`, operasi ubah/hapus lewat POST dengan token CSRF,
`session_regenerate_id()` saat login, dan rute dibatasi whitelist.

## Kendala dan Solusi
(Isi dengan kendala Anda sendiri, contoh: CSS tidak tampil saat rewrite aktif -> gunakan path aset absolut lewat `asset()`.)

## Screenshot
(Tambahkan screenshot struktur direktori, template, function, routing, dan hasil pengujian CRUD.)
