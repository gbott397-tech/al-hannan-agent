<?php
require_once '../koneksi.php';require_once 'auth.php';wajib_role('admin');
if($_SERVER['REQUEST_METHOD']!=='GET')balas_auth(false,'Gunakan metode GET untuk mengunduh backup.',405);
$tables=['users','transaksi','laporan'];$sql="-- BACKUP DATABASE AL-HANNAN AGENT\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";
foreach($tables as $table){$st=$conn->query("SHOW CREATE TABLE `$table`");if(!$st)balas_auth(false,"Gagal membaca tabel $table.",500);$row=$st->fetch_assoc();$create=array_values($row)[1];$sql.="DROP TABLE IF EXISTS `$table`;\n$create;\n\n";$data=$conn->query("SELECT * FROM `$table`");if(!$data)balas_auth(false,"Gagal membaca data $table.",500);while($r=$data->fetch_assoc()){$cols=[];$vals=[];foreach($r as $k=>$v){$cols[]="`".$conn->real_escape_string($k)."`";$vals[]=$v===null?'NULL':"'".$conn->real_escape_string((string)$v)."'";}$sql.="INSERT INTO `$table` (".implode(',',$cols).") VALUES (".implode(',',$vals).");\n";}$sql.="\n";}
$sql.="SET FOREIGN_KEY_CHECKS=1;\n";$file='backup_al_hannan_'.date('Y-m-d_H-i-s').'.sql';header('Content-Type: application/sql; charset=utf-8');header('Content-Disposition: attachment; filename="'.$file.'"');echo $sql;exit;
