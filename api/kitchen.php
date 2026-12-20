<?php
require_once __DIR__.'/../config/bootstrap.php'; require_admin();
$q=$pdo->query("SELECT o.id,o.nama_pemesan,o.no_hp,o.tanggal_acara,o.alamat,o.status,GROUP_CONCAT(CONCAT(d.nama_menu,' - ',d.jumlah_porsi,' porsi') SEPARATOR '; ') menu FROM orders o JOIN order_details d ON d.order_id=o.id WHERE o.status IN ('baru','dimasak') GROUP BY o.id ORDER BY o.tanggal_acara ASC,o.id ASC"); json_response(['success'=>true,'data'=>$q->fetchAll()]);
