<?php
// Halaman Kontak: memakai validasiEmail() (Latihan 2) dan flash message (Tantangan 2)
$errors = [];
$old = ['nama' => '', 'email' => '', 'pesan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama']  = trim((string) ($_POST['nama'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $old['pesan'] = trim((string) ($_POST['pesan'] ?? ''));

    if (!csrf_valid()) {
        $errors['umum'] = 'Token keamanan tidak valid. Muat ulang halaman.';
    } else {
        if ($old['nama'] === '')  { $errors['nama'] = 'Nama wajib diisi.'; }
        if (!validasiEmail($old['email'])) { $errors['email'] = 'Format email tidak valid.'; }
        if ($old['pesan'] === '') { $errors['pesan'] = 'Pesan wajib diisi.'; }
    }

    if (!$errors) {
        // Pada aplikasi nyata pesan disimpan/dikirim; di sini hanya simulasi.
        flash_success('Terima kasih, ' . $old['nama'] . '. Pesan Anda sudah diterima.');
        redirect('kontak');
    }
}
?>
<section>
    <h2>Kontak</h2>
    <?php if (isset($errors['umum'])): ?><div class="flash flash-error"><?= e($errors['umum']) ?></div><?php endif; ?>
    <form method="post" action="">
        <?= csrf_field() ?>
        <label>Nama</label>
        <input type="text" name="nama" value="<?= e($old['nama']) ?>">
        <?php if (isset($errors['nama'])): ?><span class="error-text"><?= e($errors['nama']) ?></span><?php endif; ?>

        <label>Email</label>
        <input type="text" name="email" value="<?= e($old['email']) ?>">
        <?php if (isset($errors['email'])): ?><span class="error-text"><?= e($errors['email']) ?></span><?php endif; ?>

        <label>Pesan</label>
        <textarea name="pesan" rows="4"><?= e($old['pesan']) ?></textarea>
        <?php if (isset($errors['pesan'])): ?><span class="error-text"><?= e($errors['pesan']) ?></span><?php endif; ?>

        <button type="submit" class="btn">Kirim</button>
    </form>
</section>
