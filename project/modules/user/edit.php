<?php
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    flash_error('ID pengguna tidak valid.');
    redirect('user/list');
}

$stmt = db()->prepare('SELECT id, nama, email, bio FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();
if (!$user) {
    flash_error('Pengguna tidak ditemukan.');
    redirect('user/list');
}

$errors = [];
$values = ['nama' => $user['nama'], 'email' => $user['email'], 'bio' => (string) $user['bio']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['nama']  = trim((string) ($_POST['nama'] ?? ''));
    $values['email'] = trim((string) ($_POST['email'] ?? ''));
    $values['bio']   = trim((string) ($_POST['bio'] ?? ''));

    if (!csrf_valid()) {
        $errors['email'] = 'Token keamanan tidak valid.';
    }
    if ($values['nama'] === '' || mb_strlen($values['nama']) > 100) {
        $errors['nama'] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if (!validasiEmail($values['email'])) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if (!$errors) {
        try {
            $upd = db()->prepare('UPDATE users SET nama = :nama, email = :email, bio = :bio WHERE id = :id');
            $upd->execute($values + ['id' => $id]);
            flash_success('Data pengguna berhasil diperbarui.');
            redirect('user/list');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errors['email'] = 'Email sudah dipakai pengguna lain.';
            } else {
                error_log($ex->getMessage());
                flash_error('Terjadi kesalahan saat memperbarui data.');
            }
        }
    }
}
$submitLabel = 'Perbarui';
?>
<section>
    <h2>Ubah Pengguna</h2>
    <?php require __DIR__ . '/_form.php'; ?>
</section>
