<?php
$users = db()->query('SELECT id, nama, email, bio FROM users ORDER BY id DESC')->fetchAll();
?>
<section>
    <h2>Data Pengguna</h2>
    <a class="btn" href="<?= e(url('user/add')) ?>">+ Tambah Pengguna</a>
    <table>
        <tr><th>No</th><th>Nama</th><th>Email</th><th>Bio</th><th>Aksi</th></tr>
        <?php if (!$users): ?>
            <tr><td colspan="5">Belum ada data.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $i => $u): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($u['nama']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e(ringkasTeks((string) $u['bio'], 60)) ?></td>
            <td>
                <a href="<?= e(url('user/edit', ['id' => $u['id']])) ?>">Ubah</a>
                <form method="post" action="<?= e(url('user/delete')) ?>" class="inline-form"
                      onsubmit="return confirm('Hapus pengguna ini?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</section>
