<?php
if (is_logged_in()) {
    redirect('user/list');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_valid()) {
        $error = 'Token keamanan tidak valid.';
    } elseif ($username === ADMIN_USER && password_verify($password, ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);          // cegah session fixation
        $_SESSION['user'] = $username;
        flash_success('Login berhasil.');
        redirect('user/list');
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<section>
    <h2>Login</h2>
    <p>Akun demo: <strong>admin</strong> / <strong>admin123</strong></p>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="">
        <?= csrf_field() ?>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn">Masuk</button>
    </form>
</section>
