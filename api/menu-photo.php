<?php
require_once __DIR__.'/../config/bootstrap.php';
require_admin();

if($_SERVER['REQUEST_METHOD']!=='POST')json_response(['success'=>false,'message'=>'Method tidak diizinkan.'],405);
$menuId=(int)($_GET['id']??0);
if($menuId<1)json_response(['success'=>false,'message'=>'Menu tidak ditemukan.'],422);
if(!isset($_FILES['foto']))json_response(['success'=>false,'message'=>'Pilih foto menu terlebih dahulu.'],422);

$file=$_FILES['foto'];
if($file['error']!==UPLOAD_ERR_OK)json_response(['success'=>false,'message'=>'Foto gagal diunggah. Periksa ukuran file dan coba lagi.'],422);
if($file['size']<1||$file['size']>5*1024*1024)json_response(['success'=>false,'message'=>'Ukuran foto maksimal 5 MB.'],422);

$imageInfo=@getimagesize($file['tmp_name']);
$fileInfo=new finfo(FILEINFO_MIME_TYPE);
$mime=$fileInfo->file($file['tmp_name']);
$extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
if(!$imageInfo||!isset($extensions[$mime])||$imageInfo['mime']!==$mime)json_response(['success'=>false,'message'=>'Format foto harus JPG, PNG, atau WebP.'],422);
if($imageInfo[0]>6000||$imageInfo[1]>6000)json_response(['success'=>false,'message'=>'Resolusi foto terlalu besar. Maksimal 6000 × 6000 piksel.'],422);

$find=$pdo->prepare('SELECT foto FROM menus WHERE id=?');
$find->execute([$menuId]);
$menu=$find->fetch();
if(!$menu)json_response(['success'=>false,'message'=>'Menu tidak ditemukan.'],404);

$directory=dirname(__DIR__).DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.'menus';
if(!is_dir($directory)&&!mkdir($directory,0755,true)&&!is_dir($directory))json_response(['success'=>false,'message'=>'Folder foto menu tidak dapat disiapkan.'],500);
$filename=bin2hex(random_bytes(16)).'.'.$extensions[$mime];
$destination=$directory.DIRECTORY_SEPARATOR.$filename;
if(!move_uploaded_file($file['tmp_name'],$destination))json_response(['success'=>false,'message'=>'Foto tidak dapat disimpan.'],500);

$relativePath='uploads/menus/'.$filename;
try{
    $update=$pdo->prepare('UPDATE menus SET foto=? WHERE id=?');
    $update->execute([$relativePath,$menuId]);
}catch(PDOException $error){
    if(is_file($destination))unlink($destination);
    json_response(['success'=>false,'message'=>'Foto gagal ditautkan ke menu. Silakan coba lagi.'],500);
}

$oldPhoto=$menu['foto']??'';
if(strpos($oldPhoto,'uploads/menus/')===0){
    $oldFile=$directory.DIRECTORY_SEPARATOR.basename($oldPhoto);
    if(is_file($oldFile))unlink($oldFile);
}

json_response(['success'=>true,'message'=>'Foto menu berhasil diperbarui.','foto'=>$relativePath]);
