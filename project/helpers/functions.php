<?php
// helpers/functions.php - function umum yang dipakai banyak modul.

/* ===================== LATIHAN 2: Library function ===================== */

/** Escaping teks sebelum dicetak ke HTML. */
function e(?string $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/** Format angka menjadi Rupiah, contoh: 150000 -> "Rp 150.000". */
function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/** Menghitung NILAI diskon (bukan harga akhir). Persen default 10. */
function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

/** Menghitung total belanja. */
function hitungTotal(float $harga, int $jumlah): float
{
    return $harga * $jumlah;
}

/** Mengembalikan true jika format email valid. */
function validasiEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Meringkas teks panjang menjadi maksimal $batas karakter + "...". */
function ringkasTeks(string $teks, int $batas = 100): string
{
    $teks = trim($teks);
    if (mb_strlen($teks, 'UTF-8') <= $batas) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $batas, 'UTF-8')) . '...';
}

/* ===================== URL, routing, dan aset ===================== */

/** Path dasar aplikasi, contoh: "/Lab9Web/project" (kosong jika di root domain). */
function base_path(): string
{
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
}

/** Membuat URL ke sebuah rute. Mengikuti pengaturan USE_REWRITE. */
function url(string $route = 'dashboard', array $params = []): string
{
    $query = $params ? http_build_query($params) : '';

    if (USE_REWRITE) {
        $path = base_path() . '/' . ($route === 'dashboard' ? '' : $route);
        return $path . ($query ? '?' . $query : '');
    }
    return base_path() . '/index.php?page=' . $route . ($query ? '&' . $query : '');
}

/** URL aset statis (absolut dari root domain agar aman saat URL rewrite aktif). */
function asset(string $path): string
{
    return base_path() . '/assets/' . ltrim($path, '/');
}

function redirect(string $route, array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

/** Tantangan 1: menu aktif. Cocok jika rute sama atau berada di bawah prefix (user -> user/list). */
function is_active(string $prefix): bool
{
    $current = $GLOBALS['currentRoute'] ?? null;
    if ($current === null) {
        return false;
    }
    return $current === $prefix || str_starts_with($current, $prefix . '/');
}

function nav_class(string $prefix): string
{
    return is_active($prefix) ? 'active' : '';
}

/* ===================== Tantangan 2: Pesan flash ===================== */

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_success(string $message): void { flash_set('success', $message); }
function flash_error(string $message): void   { flash_set('error', $message); }

/** Mengambil lalu menghapus pesan, kemudian mengembalikan HTML-nya. */
function flash_render(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $html = '';
    foreach ($_SESSION['flash'] as $f) {
        $html .= '<div class="flash flash-' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

/* ===================== Keamanan: CSRF ===================== */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

/* ===================== Tantangan 3: Autentikasi ===================== */

function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}
