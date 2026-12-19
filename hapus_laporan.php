<?php
require_once '../koneksi.php';require_once 'auth.php';wajib_role('admin');
if($_SERVER['REQUEST_METHOD']!=='POST')balas_auth(false,'Metode tidak diizinkan.',405);
if(!$conn->query('DELETE FROM laporan'))balas_auth(false,'Gagal menghapus data laporan.',500);
$conn->query('ALTER TABLE laporan AUTO_INCREMENT=1');echo json_encode(['status'=>true,'pesan'=>'Seluruh laporan berhasil dihapus.'],JSON_UNESCAPED_UNICODE);
