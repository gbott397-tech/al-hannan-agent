<?php
require_once '../koneksi.php'; require_once 'auth.php'; wajib_role('admin');
if($_SERVER['REQUEST_METHOD']!=='POST') balas_auth(false,'Metode tidak diizinkan.',405);
$d=json_decode(file_get_contents('php://input'),true);$id=(int)($d['id']??0);$password=(string)($d['password']??'');
if($id<1||strlen($password)<8)balas_auth(false,'ID tidak valid atau password kurang dari 8 karakter.',400);
$hash=password_hash($password,PASSWORD_DEFAULT);$s=$conn->prepare("UPDATE users SET password=? WHERE id=? AND role='operator'");$s->bind_param('si',$hash,$id);$s->execute();$affected=$s->affected_rows;$s->close();
$c=$conn->prepare("SELECT id FROM users WHERE id=? AND role='operator'");$c->bind_param('i',$id);$c->execute();$c->store_result();$ada=$c->num_rows>0;$c->close();if(!$ada)balas_auth(false,'Akun Operator tidak ditemukan.',404);
echo json_encode(['status'=>true,'pesan'=>'Password Operator berhasil diperbarui.']);
