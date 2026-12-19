<?php
require_once '../koneksi.php'; require_once 'auth.php'; wajib_role('admin');
if($_SERVER['REQUEST_METHOD']!=='GET') balas_auth(false,'Metode tidak diizinkan.',405);
$r=$conn->query("SELECT id,nama,username,status,created_at FROM users WHERE role='operator' ORDER BY id DESC"); if(!$r) balas_auth(false,'Gagal mengambil daftar Operator.',500);
$data=[]; while($x=$r->fetch_assoc()) $data[]=$x;
header('Content-Type: application/json; charset=UTF-8'); echo json_encode(['status'=>true,'jumlah'=>count($data),'data'=>$data],JSON_UNESCAPED_UNICODE);
