<?php require_once __DIR__.'/config/bootstrap.php';require_admin_page('login.php','pelanggan.php'); $counts=$pdo->query("SELECT COUNT(*) total, SUM(status='baru') baru, SUM(status='dimasak') dimasak FROM orders")->fetch(); $menus=(int)$pdo->query("SELECT COUNT(*) FROM menus WHERE status='aktif'")->fetchColumn(); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard | Caterin AI</title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="assets/css/reminders.css"></head><body><div class="app-shell"><aside class="sidebar"><a class="brand" href="dashboard.php"><span class="brand-mark small">CA</span><span>Caterin <b>AI</b></span></a><p class="nav-label">MENU UTAMA</p><a class="nav active" href="dashboard.php">▦ &nbsp; Dashboard</a><a class="nav" href="pages/menu.php">☷ &nbsp; Data Menu</a><a class="nav" href="pages/pesanan.php">▤ &nbsp; Pesanan</a><a class="nav" href="pages/dapur.php">♨ &nbsp; Kerja Dapur</a><a class="nav" href="pages/rekomendasi.php">✦ &nbsp; Rekomendasi AI</a><a class="nav" href="pages/riwayat.php">◷ &nbsp; Riwayat Pemesan</a><div class="sidebar-bottom"><span><?=e($_SESSION['user']['nama'])?></span><button class="btn ghost full" onclick="logout()">Keluar</button></div></aside><main class="main"><header class="topbar"><div><p class="eyebrow">RINGKASAN OPERASIONAL</p><h1>Dashboard</h1></div><div class="dashboard-actions"><button id="reminderBell" class="reminder-bell" type="button" title="Pengingat pesanan">🔔<span id="reminderCount">0</span></button><span class="user-chip">Admin: <?=e($_SESSION['user']['nama'])?></span></div></header><section class="welcome"><div><p class="eyebrow light">PUSAT KENDALI KATERING</p><h2>Semua pesanan, lebih teratur.</h2><p>Kelola menu dan pantau pekerjaan dapur dari satu tempat.</p></div><div class="welcome-icon">✦</div></section><section class="stats"><article class="stat"><span>Total pesanan</span><strong><?= (int)$counts['total']?></strong><small>Seluruh pesanan tercatat</small></article><article class="stat"><span>Pesanan baru</span><strong><?= (int)$counts['baru']?></strong><small>Menunggu diproses</small></article><article class="stat"><span>Sedang dimasak</span><strong><?= (int)$counts['dimasak']?></strong><small>Dalam pengerjaan dapur</small></article><article class="stat"><span>Menu aktif</span><strong><?=$menus?></strong><small>Tersedia untuk pesanan</small></article></section><section class="reminder-section"><div class="section-head"><div><p class="eyebrow">NOTIFIKASI OPERASIONAL</p><h2>Pengingat hari ini</h2></div><button class="btn tiny" type="button" onclick="loadReminders()">↻ Segarkan</button></div><div id="reminders" class="reminder-grid"><article class="reminder-card muted-card">Memuat pengingat...</article></div></section><section class="section-head"><div><p class="eyebrow">AKSES CEPAT</p><h2>Mulai pekerjaan</h2></div></section><section class="quick-grid"><a class="quick-card" href="pages/pesanan.php"><b>＋</b><h3>Buat pesanan</h3><p>Catat pelanggan, tanggal acara, dan menu.</p></a><a class="quick-card" href="pages/menu.php"><b>☷</b><h3>Kelola menu</h3><p>Atur harga, kategori, dan informasi alergen.</p></a><a class="quick-card" href="pages/rekomendasi.php"><b>✦</b><h3>Coba rekomendasi AI</h3><p>Cari menu berdasarkan kebutuhan acara.</p></a></section></main></div><script src="assets/js/app.js"></script><script>
async function loadReminders(){
 try{
  const x=await api('api/reminders.php');
  const c=x.counts;
  document.getElementById('reminderCount').textContent=c.new+c.deadline+c.production+c.delivery+c.payment;
  const cards=[
   ['Pesanan baru',c.new,'＋','Pesanan masuk menunggu diproses.',x.data.new.map(o=>o.nama_pemesan)],
   ['Deadline pesanan',c.deadline,'⏱','Acara mendekati hari ini atau besok.',x.data.deadline.map(o=>o.nama_pemesan)],
   ['Jadwal produksi',c.production,'♨','Pesanan sedang atau siap diproduksi.',x.data.production.map(o=>o.nama_pemesan)],
   ['Pengiriman',c.delivery,'▰','Pesanan perlu segera dikirim.',x.data.delivery.map(o=>o.nama_pemesan)],
   ['Pembayaran',c.payment,'Rp','Pesanan masih belum lunas.',x.data.payment.map(o=>o.nama_pemesan)]
  ];
  document.getElementById('reminders').innerHTML=cards.map(([title,count,icon,desc,names])=>`
   <article class="reminder-card ${count?'':'clear'}">
    <div class="reminder-top"><span class="reminder-icon">${icon}</span><span class="reminder-number">${count}</span></div>
    <h3>${title}</h3><p>${desc}</p>
    ${names.length?'<small>'+names.slice(0,3).map(esc).join(' · ')+'</small>':'<small>Tidak ada item mendesak</small>'}
   </article>`).join('');
 }catch(e){
  document.getElementById('reminders').innerHTML='<article class="reminder-card clear">Pengingat tidak dapat dimuat.</article>';
 }
}
loadReminders();
setInterval(loadReminders,60000);
</script></body></html>
