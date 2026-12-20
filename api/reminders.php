<?php
require_once __DIR__.'/../config/bootstrap.php';
require_admin();

$today=(new DateTimeImmutable('today'))->format('Y-m-d');
$tomorrow=(new DateTimeImmutable('tomorrow'))->format('Y-m-d');

$new=$pdo->query("SELECT id,nama_pemesan,tanggal_acara,created_at FROM orders WHERE status='baru' ORDER BY created_at DESC LIMIT 10")->fetchAll();
$deadline=$pdo->query("SELECT id,nama_pemesan,tanggal_acara,status FROM orders WHERE status IN ('baru','dimasak') AND tanggal_acara BETWEEN '$today' AND '$tomorrow' ORDER BY tanggal_acara ASC")->fetchAll();
$production=$pdo->query("SELECT id,nama_pemesan,tanggal_acara,status FROM orders WHERE status='dimasak' ORDER BY tanggal_acara ASC")->fetchAll();
$delivery=$pdo->query("SELECT id,nama_pemesan,tanggal_acara,status,alamat FROM orders WHERE status IN ('dimasak','baru') AND tanggal_acara BETWEEN '$today' AND '$tomorrow' ORDER BY tanggal_acara ASC")->fetchAll();
$payment=$pdo->query("SELECT id,nama_pemesan,tanggal_acara,total_amount,paid_amount,payment_status FROM orders WHERE payment_status IN ('belum_lunas','dp') AND status!='batal' ORDER BY tanggal_acara ASC")->fetchAll();

json_response([
 'success'=>true,
 'counts'=>[
  'new'=>count($new),
  'deadline'=>count($deadline),
  'production'=>count($production),
  'delivery'=>count($delivery),
  'payment'=>count($payment)
 ],
 'data'=>[
  'new'=>$new,
  'deadline'=>$deadline,
  'production'=>$production,
  'delivery'=>$delivery,
  'payment'=>$payment
 ]
]);
