<?php
$errors = [];
$values = ['nama' => '', 'email' => '', 'bio' => ''];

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
            $stmt = db()->prepare('INSERT INTO users (nama, email, bio) VALUES (:nama, :email, :bio)');
            $stmt->execute($values);
            flash_success('Pengguna berhasil ditambahkan.');
            redirect('user/list');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errors['email'] = 'Email sudah terdaftar.';
            } else {
                error_log($ex->getMessage());
                flash_error('Terjadi kesalahan saat menyimpan data.');
            }
        }
    }
}
$submitLabel = 'Simpan';
?>
<section>
    <h2>Tambah Pengguna</h2>
    <?php require __DIR__ . '/_form.php'; ?>
</section>
