<?php
// Penghapusan hanya lewat POST + CSRF; membuka URL via GET tidak menghapus data.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_error('Penghapusan harus dilakukan melalui tombol Hapus.');
    redirect('user/list');
}
if (!csrf_valid()) {
    flash_error('Token keamanan tidak valid.');
    redirect('user/list');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    flash_error('ID pengguna tidak valid.');
    redirect('user/list');
}

$stmt = db()->prepare('DELETE FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);
if ($stmt->rowCount() > 0) {
    flash_success('Pengguna berhasil dihapus.');
} else {
    flash_error('Pengguna tidak ditemukan.');
}
redirect('user/list');
