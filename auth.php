<?php
// Helper autentikasi untuk seluruh API AL-HANNAN.
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
function balas_auth($status, $pesan, $kode = 200, $tambahan = []) {
    http_response_code($kode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(array_merge(['status' => $status, 'pesan' => $pesan], $tambahan), JSON_UNESCAPED_UNICODE);
    exit;
}
function wajib_login() {
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) balas_auth(false, 'Silakan login terlebih dahulu.', 401);
}
function wajib_role($role) {
    wajib_login();
    if ($_SESSION['role'] !== $role) balas_auth(false, 'Akses ditolak. Hak akses tidak mencukupi.', 403);
}
function data_pengguna_login() {
    wajib_login();
    return ['id' => (int)$_SESSION['user_id'], 'nama' => (string)$_SESSION['nama'], 'username' => (string)$_SESSION['username'], 'role' => (string)$_SESSION['role']];
}
