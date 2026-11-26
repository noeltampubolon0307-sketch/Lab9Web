<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Aplikasi') ?> - Lab9Web</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="container">
    <header>
        <h1>Lab9Web - PHP Modular</h1>
        <p>CRUD pengguna dengan template, helper, dan router</p>
    </header>
    <nav>
        <a href="<?= e(url('dashboard')) ?>" class="<?= nav_class('dashboard') ?>">Dashboard</a>
        <a href="<?= e(url('profil')) ?>"    class="<?= nav_class('profil') ?>">Profil</a>
        <a href="<?= e(url('kontak')) ?>"    class="<?= nav_class('kontak') ?>">Kontak</a>
        <a href="<?= e(url('user/list')) ?>" class="<?= nav_class('user') ?>">Pengguna</a>
        <span class="spacer"></span>
        <?php if (is_logged_in()): ?>
            <span>Halo, <?= e($_SESSION['user']) ?></span>
            <form method="post" action="<?= e(url('logout')) ?>" class="inline-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-link">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= e(url('login')) ?>" class="<?= nav_class('login') ?>">Login</a>
        <?php endif; ?>
    </nav>
    <main>
        <?= flash_render() ?>
