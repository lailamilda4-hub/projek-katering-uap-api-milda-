<?php
require_once __DIR__.'/../config/bootstrap.php'; require_admin();
$m=$_SERVER['REQUEST_METHOD'];
if($m==='GET'){ $only=($_GET['aktif']??'')==='1'; $sql='SELECT * FROM menus'.($only?" WHERE status='aktif'":'').' ORDER BY nama_menu'; json_response(['success'=>true,'data'=>$pdo->query($sql)->fetchAll()]); }
$d=json_input();
if($m==='POST'||$m==='PUT'){
 $id=(int)($_GET['id']??$d['id']??0); $name=trim($d['nama_menu']??''); $cat=$d['kategori']??''; $price=$d['harga']??''; $all=trim($d['alergen']??'');
 if($name===''||!in_array($cat,['Nasi Kotak','Prasmanan','Kue'],true)||!is_numeric($price)||(float)$price<0) json_response(['success'=>false,'message'=>'Nama, kategori, dan harga harus valid.'],422);
 if($m==='POST'){ $s=$pdo->prepare('INSERT INTO menus(nama_menu,kategori,harga,alergen) VALUES(?,?,?,?)'); $s->execute([$name,$cat,$price,$all]); $id=(int)$pdo->lastInsertId(); }
 else { if(!$id) json_response(['success'=>false,'message'=>'ID menu tidak valid.'],422); $s=$pdo->prepare('UPDATE menus SET nama_menu=?,kategori=?,harga=?,alergen=? WHERE id=?'); $s->execute([$name,$cat,$price,$all,$id]); }
 json_response(['success'=>true,'message'=>'Menu tersimpan.','id'=>$id]);
}
if($m==='PATCH'){ $id=(int)($_GET['id']??0); if(!$id) json_response(['success'=>false,'message'=>'ID menu wajib.'],422); $s=$pdo->prepare("UPDATE menus SET status=IF(status='aktif','nonaktif','aktif') WHERE id=?"); $s->execute([$id]); json_response(['success'=>true,'message'=>'Status menu diperbarui.']); }
json_response(['success'=>false,'message'=>'Method tidak diizinkan.'],405);
