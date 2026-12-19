<?php
require_once 'auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') balas_auth(false, 'Metode tidak diizinkan.', 405);
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires'=>time()-42000,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>'Lax']);
}
session_destroy();
header('Content-Type: application/json; charset=UTF-8');
echo json_encode(['status'=>true,'pesan'=>'Logout berhasil.']);
