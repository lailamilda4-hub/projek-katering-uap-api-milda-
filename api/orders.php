<?php
require_once __DIR__.'/../config/bootstrap.php'; require_admin(); $m=$_SERVER['REQUEST_METHOD'];
if($m==='GET'){ $q=$pdo->query("SELECT o.*, GROUP_CONCAT(CONCAT(d.nama_menu,' (',d.jumlah_porsi,' porsi)') SEPARATOR ', ') AS menu FROM orders o LEFT JOIN order_details d ON d.order_id=o.id GROUP BY o.id ORDER BY o.tanggal_acara"); json_response(['success'=>true,'data'=>$q->fetchAll()]); }
$d=json_input();
if($m==='POST'){
 $name=trim($d['nama_pemesan']??''); $phone=trim($d['no_hp']??''); $date=$d['tanggal_acara']??''; $address=trim($d['alamat']??''); $items=$d['items']??[];
 $paymentStatus=in_array($d['payment_status']??'belum_lunas',['belum_lunas','dp','lunas'],true)?$d['payment_status']:'belum_lunas';
 $paidAmount=is_numeric($d['paid_amount']??0)?max(0,(float)$d['paid_amount']):0;
 if($name===''||!preg_match('/^[0-9+() -]{7,20}$/',$phone)||!$date||strtotime($date)===false||$address===''||!is_array($items)||!count($items)) json_response(['success'=>false,'message'=>'Lengkapi data pemesan, tanggal, alamat, dan minimal satu menu.'],422);
 foreach($items as $it){ if((int)($it['menu_id']??0)<1||(int)($it['jumlah_porsi']??0)<1) json_response(['success'=>false,'message'=>'Menu dan jumlah porsi harus valid.'],422); }
 try{$pdo->beginTransaction();  $s=$pdo->prepare("INSERT INTO orders(nama_pemesan,no_hp,tanggal_acara,alamat,payment_status,paid_amount,total_amount,user_id) VALUES(?,?,?,?,?,?,?,?)"); $s->execute([$name,$phone,$date,$address,$paymentStatus,$paidAmount,0,$_SESSION['user']['id']]); $oid=(int)$pdo->lastInsertId();
 $find=$pdo->prepare("SELECT id,nama_menu,harga FROM menus WHERE id=? AND status='aktif'"); $ins=$pdo->prepare('INSERT INTO order_details(order_id,menu_id,nama_menu,harga,jumlah_porsi) VALUES(?,?,?,?,?)');
 $total=0;
 foreach($items as $it){$find->execute([(int)$it['menu_id']]);$menu=$find->fetch();if(!$menu)throw new Exception('Ada menu yang sudah nonaktif. Silakan pilih menu aktif.');$qty=(int)$it['jumlah_porsi'];$ins->execute([$oid,$menu['id'],$menu['nama_menu'],$menu['harga'],$qty]);$total+=(float)$menu['harga']*$qty;}
 if($paymentStatus==='lunas'){$paidAmount=$total;$finalStatus='lunas';}
 elseif($paymentStatus==='dp'){
  if($paidAmount<=0||$paidAmount>=$total)throw new Exception('Nominal DP harus lebih dari Rp0 dan kurang dari total pesanan.');
  $finalStatus='dp';
 }else{$paidAmount=0;$finalStatus='belum_lunas';}
 $update=$pdo->prepare('UPDATE orders SET paid_amount=?,total_amount=?,payment_status=? WHERE id=?');
 $update->execute([$paidAmount,$total,$finalStatus,$oid]);
 $pdo->commit(); json_response(['success'=>true,'message'=>'Pesanan berhasil disimpan.','id'=>$oid],201);
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();json_response(['success'=>false,'message'=>$e->getMessage()],422);}
}
if($m==='PUT'){
 $id=(int)($_GET['id']??0);
 $status=$d['status']??'';
 $paymentStatus=$d['payment_status']??null;
 $paidAmount=$d['paid_amount']??null;
 if(!$id)json_response(['success'=>false,'message'=>'ID pesanan tidak valid.'],422);
 if($status!==''&&!in_array($status,['baru','dimasak','dikirim','batal'],true))json_response(['success'=>false,'message'=>'Status pesanan tidak valid.'],422);
 if($paymentStatus!==null&&!in_array($paymentStatus,['belum_lunas','dp','lunas'],true))json_response(['success'=>false,'message'=>'Status pembayaran tidak valid.'],422);
 $order=$pdo->prepare('SELECT id,total_amount,paid_amount,payment_status FROM orders WHERE id=?');$order->execute([$id]);$current=$order->fetch();if(!$current)json_response(['success'=>false,'message'=>'Pesanan tidak ditemukan.'],404);
 if($status!==''&&$paymentStatus===null&&$paidAmount===null){$s=$pdo->prepare('UPDATE orders SET status=? WHERE id=?');$s->execute([$status,$id]);}
 else{
  $newPaid=$paidAmount!==null?(float)$paidAmount:(float)$current['paid_amount'];
  $total=(float)$current['total_amount'];
  if($paymentStatus==='lunas')$newPaid=$total;
  elseif($paymentStatus==='belum_lunas')$newPaid=0;
  elseif($newPaid<0||$newPaid>$total)json_response(['success'=>false,'message'=>'Jumlah pembayaran tidak valid.'],422);
  $newStatus=$paymentStatus??($newPaid<=0?'belum_lunas':($newPaid>=$total?'lunas':'dp'));
  if($newStatus==='dp'&&($newPaid<=0||$newPaid>=$total))json_response(['success'=>false,'message'=>'Nominal DP harus lebih dari Rp0 dan kurang dari total pesanan.'],422);
  $parts=[];$values=[];
  if($status!==''){$parts[]='status=?';$values[]=$status;}
  $parts[]='paid_amount=?';$values[]=$newPaid;
  $parts[]='payment_status=?';$values[]=$newStatus;
  $values[]=$id;
  $pdo->prepare('UPDATE orders SET '.implode(',',$parts).' WHERE id=?')->execute($values);
 }
 json_response(['success'=>true,'message'=>'Pesanan diperbarui.']);
}
json_response(['success'=>false,'message'=>'Method tidak diizinkan.'],405);
