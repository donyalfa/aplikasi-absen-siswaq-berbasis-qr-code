<?php
if (session_status() === PHP_SESSION_NONE) session_start();

/**
 * Menampilkan card akses ditolak + redirect ke login
 */
function deny_and_redirect_to_login($message = 'Anda belum login') {
    http_response_code(401);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta http-equiv="refresh" content="4;url=../index.php">';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<title>Belum Login</title></head><body style="background:#f5f5f5">';
    echo '<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh">';
    echo '<div class="card p-4" style="max-width:520px;width:100%">';
    echo '<h5 class="card-title text-center mb-3">Akses Ditolak</h5>';
    echo '<p class="card-text text-center">'.htmlspecialchars($message).'</p>';
    echo '<div class="text-center"><a href="../index.php" class="btn btn-primary">Ke Halaman Login</a></div>';
    echo '<p class="mt-3 text-muted text-center">Anda akan diarahkan otomatis dalam 4 detik.</p>';
    echo '</div></div>';
    echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
    echo '</body></html>';
    exit;
}

/**
 * Fungsi proteksi halaman
 */
function require_login() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['user']) || empty($_SESSION['user']['id'])) {
        deny_and_redirect_to_login('Anda belum login. Silakan masuk terlebih dahulu.');
    }
    return true;
}
