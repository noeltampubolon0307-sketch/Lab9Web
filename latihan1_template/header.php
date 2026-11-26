<?php
// Template bersama: awal dokumen HTML, judul, dan navigasi.
// Variabel $judulHalaman diisi oleh masing-masing halaman sebelum header dimuat.
$judulHalaman = $judulHalaman ?? 'Aplikasi PHP Modular';
$halamanAktif = basename($_SERVER['SCRIPT_NAME']);

function navAktif(string $file, string $aktif): string {
    return $file === $aktif ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($judulHalaman, ENT_QUOTES, 'UTF-8'); ?> - Aplikasi PHP Modular</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Latihan 1 - Template multi-halaman</p>
    </header>
    <nav>
        <a href="home.php"   class="<?php echo navAktif('home.php', $halamanAktif); ?>">Home</a>
        <a href="profil.php" class="<?php echo navAktif('profil.php', $halamanAktif); ?>">Profil</a>
        <a href="kontak.php" class="<?php echo navAktif('kontak.php', $halamanAktif); ?>">Kontak</a>
    </nav>
    <main>
