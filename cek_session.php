<?php
require_once 'auth.php';
$pengguna = data_pengguna_login();
header('Content-Type: application/json; charset=UTF-8');
echo json_encode(['status'=>true,'pengguna'=>$pengguna], JSON_UNESCAPED_UNICODE);
