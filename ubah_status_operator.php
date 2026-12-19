<?php
require_once '../koneksi.php'; require_once 'auth.php'; wajib_role('admin');
if($_SERVER['REQUEST_METHOD']!=='POST') balas_auth(false,'Metode tidak diizinkan.',405);
$d=json_decode(file_get_contents('php://input'),true); $id=(int)($d['id']??0); $status=(string)($d['status']??'');
if($id<1||!in_array($status,['aktif','nonaktif'],true)) balas_auth(false,'Data perubahan status tidak valid.',400);
$s=$conn->prepare("UPDATE users SET status=? WHERE id=? AND role='operator'"); if(!$s) balas_auth(false,'Gagal menyiapkan perubahan.',500); $s->bind_param('si',$status,$id); $s->execute(); $s->close();
$c=$conn->prepare("SELECT id FROM users WHERE id=? AND role='operator'");$c->bind_param('i',$id);$c->execute();$c->store_result();$ada=$c->num_rows>0;$c->close();if(!$ada)balas_auth(false,'Akun Operator tidak ditemukan.',404);
echo json_encode(['status'=>true,'pesan'=>'Status Operator berhasil diperbarui.'],JSON_UNESCAPED_UNICODE);
