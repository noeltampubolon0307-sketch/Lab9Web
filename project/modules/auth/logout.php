<?php
// Logout hanya diproses via POST + token CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    unset($_SESSION['user']);
    session_regenerate_id(true);
    flash_success('Anda telah logout.');
}
redirect('dashboard');
