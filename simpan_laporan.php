<?php
header('Content-Type: application/json; charset=UTF-8');
require_once '../koneksi.php'; require_once 'auth.php'; wajib_role('operator');
function jawab_laporan($ok,$pesan,$kode=200,$extra=[]){http_response_code($kode);echo json_encode(array_merge(['status'=>$ok,'pesan'=>$pesan],$extra),JSON_UNESCAPED_UNICODE);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST') jawab_laporan(false,'Metode tidak diizinkan.',405);
$data=json_decode(file_get_contents('php://input'),true);if(!is_array($data))jawab_laporan(false,'Format data tidak valid.',400);
$operator=(string)$_SESSION['nama'];
$fields=['saldoAwal'=>'saldo_awal','total'=>'total','selisih'=>'selisih','uangDipakai'=>'uang_dipakai','uangTambahan'=>'uang_tambahan','fee'=>'fee','chase'=>'chase','brimo'=>'brimo','smile'=>'smile','payfazz'=>'payfazz','digiPos'=>'digi_pos','qris'=>'qris','merchant'=>'merchant','bsi'=>'bsi'];$n=[];
foreach($fields as $key=>$col){$v=$data[$key]??0;if(!is_numeric($v))jawab_laporan(false,"Nilai $key tidak valid.",400);$n[$col]=(float)$v;}
$qrisCount=max(0,(int)($data['qrisCount']??0));$merchantCount=max(0,(int)($data['merchantCount']??0));
$catatan=(string)($data['catatan']??'');$ketBsi=(string)($data['ketBsi']??'');$ketUangDipakai=(string)($data['ketUangDipakai']??'');$ketUangTambahan=(string)($data['ketUangTambahan']??'');$ketTotalFee=(string)($data['ketTotalFee']??'');
try{$waktu=!empty($data['timestamp'])?(new DateTime($data['timestamp']))->format('Y-m-d H:i:s'):date('Y-m-d H:i:s');}catch(Exception $e){jawab_laporan(false,'Tanggal laporan tidak valid.',400);}
$sql='INSERT INTO laporan (tanggal,operator,saldo_awal,total,selisih,uang_dipakai,uang_tambahan,fee,chase,brimo,smile,payfazz,digi_pos,qris,merchant,bsi,qris_count,merchant_count,ket_bsi,ket_uang_dipakai,ket_uang_tambahan,ket_total_fee,catatan) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
$s=$conn->prepare($sql);if(!$s)jawab_laporan(false,'Gagal menyiapkan penyimpanan laporan.',500);
$types='ss'.str_repeat('d',14).'ii'.str_repeat('s',5);
$s->bind_param($types,$waktu,$operator,$n['saldo_awal'],$n['total'],$n['selisih'],$n['uang_dipakai'],$n['uang_tambahan'],$n['fee'],$n['chase'],$n['brimo'],$n['smile'],$n['payfazz'],$n['digi_pos'],$n['qris'],$n['merchant'],$n['bsi'],$qrisCount,$merchantCount,$ketBsi,$ketUangDipakai,$ketUangTambahan,$ketTotalFee,$catatan);
if(!$s->execute())jawab_laporan(false,'Gagal menyimpan laporan ke database.',500);$id=$s->insert_id;$s->close();echo json_encode(['status'=>true,'pesan'=>'Laporan berhasil disimpan.','id'=>$id],JSON_UNESCAPED_UNICODE);
