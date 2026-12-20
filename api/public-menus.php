<?php
require_once __DIR__.'/../config/bootstrap.php';

if($_SERVER['REQUEST_METHOD']!=='GET')json_response(['success'=>false,'message'=>'Method tidak diizinkan.'],405);
$menus=$pdo->query("SELECT id,nama_menu,kategori,harga,alergen,foto FROM menus WHERE status='aktif' ORDER BY kategori,nama_menu")->fetchAll();
json_response(['success'=>true,'data'=>$menus]);
