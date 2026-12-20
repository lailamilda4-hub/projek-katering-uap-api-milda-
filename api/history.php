<?php
require_once __DIR__.'/../config/bootstrap.php'; require_admin(); $phone=trim($_GET['no_hp']??''); if($phone==='')json_response(['success'=>false,'message'=>'Masukkan nomor HP.'],422);
$s=$pdo->prepare("SELECT o.id,o.nama_pemesan,o.no_hp,o.tanggal_acara,o.status,o.alamat,GROUP_CONCAT(CONCAT(d.nama_menu,' (',d.jumlah_porsi,' porsi)') SEPARATOR ', ') menu FROM orders o LEFT JOIN order_details d ON d.order_id=o.id WHERE o.no_hp=? GROUP BY o.id ORDER BY o.tanggal_acara DESC");$s->execute([$phone]);json_response(['success'=>true,'data'=>$s->fetchAll()]);
