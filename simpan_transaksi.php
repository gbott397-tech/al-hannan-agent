<?php
header('Content-Type: application/json; charset=UTF-8');require_once '../koneksi.php';require_once 'auth.php';wajib_role('operator');
if($_SERVER['REQUEST_METHOD']!=='POST')balas_auth(false,'Metode tidak diizinkan.',405);
$d=json_decode(file_get_contents('php://input'),true);if(!is_array($d))balas_auth(false,'Data tidak valid.',400);
$operator=(string)$_SESSION['nama'];$jenis=trim((string)($d['jenis_transaksi']??''));$nominal=$d['nominal']??0;$fee=$d['fee']??0;
if($jenis===''||!is_numeric($nominal)||!is_numeric($fee)||(float)$nominal<0||(float)$fee<0)balas_auth(false,'Data transaksi tidak valid.',400);
$s=$conn->prepare('INSERT INTO transaksi(nama_operator,jenis_transaksi,nominal,fee) VALUES(?,?,?,?)');if(!$s)balas_auth(false,'Gagal menyiapkan transaksi.',500);$nominal=(float)$nominal;$fee=(float)$fee;$s->bind_param('ssdd',$operator,$jenis,$nominal,$fee);if(!$s->execute())balas_auth(false,'Gagal menyimpan transaksi.',500);$id=$s->insert_id;$s->close();echo json_encode(['status'=>true,'pesan'=>'Transaksi berhasil disimpan.','id'=>$id],JSON_UNESCAPED_UNICODE);
