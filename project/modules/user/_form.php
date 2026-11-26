<?php
// Partial form bersama untuk add & edit.
// Variabel: $values (nama, email, bio), $errors, $submitLabel
?>
<form method="post" action="">
    <?= csrf_field() ?>
    <label>Nama</label>
    <input type="text" name="nama" value="<?= e($values['nama']) ?>" required>
    <?php if (isset($errors['nama'])): ?><span class="error-text"><?= e($errors['nama']) ?></span><?php endif; ?>

    <label>Email</label>
    <input type="text" name="email" value="<?= e($values['email']) ?>" required>
    <?php if (isset($errors['email'])): ?><span class="error-text"><?= e($errors['email']) ?></span><?php endif; ?>

    <label>Bio</label>
    <textarea name="bio" rows="4"><?= e($values['bio']) ?></textarea>

    <button type="submit" class="btn"><?= e($submitLabel) ?></button>
    <a href="<?= e(url('user/list')) ?>">Batal</a>
</form>
