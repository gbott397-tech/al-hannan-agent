<?php
header('Content-Type: application/json; charset=UTF-8');require_once '../koneksi.php';require_once 'auth.php';wajib_login();
if($_SERVER['REQUEST_METHOD']!=='GET')balas_auth(false,'Metode tidak diizinkan.',405);
$sql='SELECT id,nama_operator,jenis_transaksi,nominal,fee,tanggal FROM transaksi';if($_SESSION['role']==='operator'){$sql.=' WHERE nama_operator=? ORDER BY tanggal DESC';$s=$conn->prepare($sql);$s->bind_param('s',$_SESSION['nama']);$s->execute();$r=$s->get_result();}else{$sql.=' ORDER BY tanggal DESC';$r=$conn->query($sql);}if(!$r)balas_auth(false,'Gagal mengambil data transaksi.',500);$data=[];while($row=$r->fetch_assoc())$data[]=$row;if(isset($s))$s->close();echo json_encode(['status'=>true,'jumlah'=>count($data),'data'=>$data],JSON_UNESCAPED_UNICODE);
