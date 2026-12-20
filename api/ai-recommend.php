<?php
require_once __DIR__.'/../config/bootstrap.php'; require_once __DIR__.'/../config/ai.php'; require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST')json_response(['success'=>false,'message'=>'Method tidak diizinkan.'],405);
$d=json_input();$story=trim($d['cerita_acara']??'');$action=trim($d['action']??'recommend');
if($story==='')json_response(['success'=>false,'message'=>'Ceritakan kebutuhan acara terlebih dahulu.'],422);
if(!in_array($action,['recommend','whatsapp','menu-description'],true))$action='recommend';
if(OMNI_API_KEY===''||OMNI_MODEL==='')json_response(['success'=>false,'message'=>'AI belum dikonfigurasi. Silakan pilih menu secara manual.'],503);
$menus=$pdo->query("SELECT id,nama_menu,kategori,harga,alergen FROM menus WHERE status='aktif' ORDER BY nama_menu")->fetchAll();
$allergens=[];foreach(['kacang','udang','telur','susu'] as $a){if(mb_stripos($story,$a)!==false)$allergens[]=$a;}
$safe=array_values(array_filter($menus,function($menu)use($allergens){foreach($allergens as $a){if(mb_stripos($menu['alergen']??'',$a)!==false)return false;}return true;}));
if(!$safe)json_response(['success'=>false,'message'=>'Tidak ada menu aktif yang lolos penyaringan alergen. Silakan periksa menu secara manual.'],200);
$instructions=[
 'recommend'=>'Anda konsultan menu untuk usaha katering. Berikan saran yang terasa ditulis oleh staf katering berpengalaman: profesional, hangat, jelas, dan tidak kaku. Pilih hanya menu dari data yang diberikan. Awali dengan satu kalimat singkat yang relevan, lalu sebutkan pilihan menu dan alasan praktisnya. Hindari pengantar generik, pengulangan, dan klaim yang tidak didukung data.',
 'whatsapp'=>'Anda staf layanan pelanggan katering yang komunikatif. Tulis satu pesan WhatsApp siap kirim, profesional, ramah, dan alami. Hindari bahasa promosi berlebihan. Jangan mengarang harga, ketersediaan, atau detail pesanan yang tidak diberikan.',
 'menu-description'=>'Anda penulis materi menu untuk usaha katering. Buat deskripsi singkat yang menggugah selera, profesional, dan wajar dibaca pelanggan. Gunakan hanya informasi yang tersedia dan jangan membuat klaim kesehatan.'
];
$task=[
 'recommend'=>'Kebutuhan acara: '.$story,
 'whatsapp'=>'Rancang pesan WhatsApp untuk kebutuhan pemesan: '.$story,
 'menu-description'=>'Buat deskripsi promosi untuk menu yang paling relevan dengan kebutuhan: '.$story
][$action];
$style=' Gunakan bahasa Indonesia yang alami, sopan, formal tetapi tetap hangat. Jangan menyebut diri sebagai AI. Jangan gunakan format Markdown, tanda pagar, heading dengan #, tanda bintang, emoji, atau garis pemisah. Susun jawaban dalam paragraf singkat dan rapi. Jangan menyatakan menu pasti aman dari alergi; petugas wajib memeriksa bahan.';
$payload=['model'=>OMNI_MODEL,'messages'=>[['role'=>'system','content'=>$instructions[$action].$style],['role'=>'user','content'=>$task."\nData menu aktif yang tersedia: ".json_encode($safe,JSON_UNESCAPED_UNICODE)]],'temperature'=>0.3];
$ch=curl_init(OMNI_ENDPOINT);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.OMNI_API_KEY],CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_TIMEOUT=>25]);$raw=curl_exec($ch);$err=curl_error($ch);$code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
if($raw===false||$code<200||$code>=300){json_response(['success'=>false,'message'=>'AI gagal atau terlalu lama merespons. Pesanan tetap dapat dicatat manual.','detail'=>'Periksa koneksi dan konfigurasi OmniRoute.'],200);}
$j=json_decode($raw,true);$answer=$j['choices'][0]['message']['content']??'';if(!is_string($answer)||trim($answer)==='')json_response(['success'=>false,'message'=>'AI tidak memberikan rekomendasi. Silakan pilih menu manual.'],200);
// Keluaran hanya ditampilkan untuk ditinjau petugas; tidak otomatis disimpan sebagai pesanan.
json_response(['success'=>true,'message'=>'Periksa kembali rekomendasi dan informasi alergi sebelum dipilih.','recommendation'=>$answer,'eligible_menus'=>$safe,'detected_allergens'=>$allergens]);
