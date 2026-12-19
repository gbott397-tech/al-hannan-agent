<?php
require_once '../koneksi.php'; require_once 'auth.php'; wajib_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') balas_auth(false,'Metode tidak diizinkan.',405);
$d=json_decode(file_get_contents('php://input'),true); if(!is_array($d)) balas_auth(false,'Data tidak valid.',400);
$nama=trim((string)($d['nama']??'')); $username=trim((string)($d['username']??'')); $password=(string)($d['password']??'');
if($nama===''||$username===''||$password==='') balas_auth(false,'Semua data wajib diisi.',400);
if(!preg_match('/^[a-zA-Z0-9_]{4,30}$/',$username)) balas_auth(false,'Username harus 4-30 karakter, hanya huruf, angka, dan garis bawah.',400);
if(strlen($password)<8) balas_auth(false,'Password minimal 8 karakter.',400);
$cek=$conn->prepare('SELECT id FROM users WHERE username=? LIMIT 1'); $cek->bind_param('s',$username); $cek->execute(); $cek->store_result(); if($cek->num_rows){$cek->close();balas_auth(false,'Username sudah digunakan.',409);} $cek->close();
$hash=password_hash($password,PASSWORD_DEFAULT); $s=$conn->prepare("INSERT INTO users(nama,username,password,role,status) VALUES(?,?,?,'operator','aktif')"); if(!$s) balas_auth(false,'Gagal menyiapkan pembuatan akun.',500); $s->bind_param('sss',$nama,$username,$hash); if(!$s->execute()) balas_auth(false,'Akun Operator gagal dibuat.',500); $id=$s->insert_id; $s->close(); echo json_encode(['status'=>true,'pesan'=>'Akun Operator berhasil dibuat.','id'=>$id],JSON_UNESCAPED_UNICODE);
