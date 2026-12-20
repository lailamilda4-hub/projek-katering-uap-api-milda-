<?php
require_once __DIR__.'/../config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') json_response(['success'=>false,'message'=>'Method tidak diizinkan'],405);
$d=json_input(); $u=trim($d['username']??''); $p=$d['password']??'';
if($u===''||$p==='') json_response(['success'=>false,'message'=>'Username dan password wajib diisi.'],422);
$q=$pdo->prepare('SELECT id,nama,username,password,role FROM users WHERE username=?'); $q->execute([$u]); $user=$q->fetch();
if(!$user || !password_verify($p,$user['password'])) json_response(['success'=>false,'message'=>'Username atau password salah.'],401);
if(($user['role']??'')!=='admin') json_response(['success'=>false,'message'=>'Akun ini tidak memiliki akses admin.'],403);
session_regenerate_id(true); unset($user['password']); $_SESSION['user']=$user; json_response(['success'=>true,'user'=>$user]);
