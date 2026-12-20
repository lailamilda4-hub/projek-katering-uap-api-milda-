<?php require_once __DIR__.'/../config/bootstrap.php';require_admin_page('../login.php','../pelanggan.php'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Rekomendasi AI | Caterin AI</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/ai.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="../dashboard.php"><span class="brand-mark small">CA</span>Caterin <b>AI</b></a>
    <p class="nav-label">MENU UTAMA</p>
    <a class="nav" href="../dashboard.php">▦ &nbsp; Dashboard</a>
    <a class="nav" href="menu.php">☷ &nbsp; Data Menu</a>
    <a class="nav" href="pesanan.php">▤ &nbsp; Pesanan</a>
    <a class="nav" href="dapur.php">♨ &nbsp; Kerja Dapur</a>
    <a class="nav active" href="rekomendasi.php">✦ &nbsp; Rekomendasi AI</a>
    <a class="nav" href="riwayat.php">◷ &nbsp; Riwayat Pemesan</a>
    <div class="sidebar-bottom"><?=e($_SESSION['user']['nama'])?><button class="btn ghost full" onclick="logout('../')">Keluar</button></div>
  </aside>
  <main class="main ai-page">
    <header class="topbar ai-topbar">
      <div><p class="eyebrow">ASISTEN MENU CERDAS</p><h1>Rekomendasi AI</h1></div>
      <div class="ai-status"><span></span> Siap membantu</div>
    </header>

    <div class="ai-workspace">
      <aside class="ai-guide">
        <div class="ai-guide-hero">
          <span class="ai-guide-icon">✦</span>
          <div>
            <p>AI Catering Assistant</p>
            <h2>Pilih menu yang tepat untuk setiap acara</h2>
          </div>
        </div>
        <p class="ai-guide-copy">Tuliskan jumlah tamu, jenis acara, anggaran, dan keterangan alergi. AI akan menyarankan menu dari daftar menu aktif katering.</p>
        <div class="ai-checklist">
          <div><span>01</span><p><b>Jumlah tamu</b><small>Ceritakan perkiraan tamu acara</small></p></div>
          <div><span>02</span><p><b>Keperluan menu</b><small>Jenis acara atau waktu penyajian</small></p></div>
          <div><span>03</span><p><b>Kebutuhan khusus</b><small>Contoh: alergi kacang atau udang</small></p></div>
        </div>
      </aside>

      <section class="ai-content">
        <div class="ai-composer panel">
          <div class="ai-heading">
            <div>
              <h2>Ceritakan kebutuhan acara</h2>
              <p class="muted">Semakin lengkap deskripsi, semakin relevan rekomendasinya.</p>
            </div>
            <span class="ai-spark">✦</span>
          </div>
          <div class="ai-action-tabs" role="tablist" aria-label="Fungsi AI">
            <button type="button" class="ai-action active" data-action="recommend">Rekomendasi menu</button>
            <button type="button" class="ai-action" data-action="whatsapp">Pesan WhatsApp</button>
            <button type="button" class="ai-action" data-action="menu-description">Deskripsi menu</button>
          </div>
          <form id="aiForm">
            <label>
              Deskripsi acara
              <textarea id="cerita_acara" name="cerita_acara" rows="6" required placeholder="Contoh: Pernikahan 100 orang dengan anggaran menengah. Salah satu tamu memiliki alergi kacang. Sarankan paket utama dan kue."></textarea>
            </label>
            <div class="ai-prompts">
              <span>Contoh cepat:</span>
              <button type="button" class="prompt-chip" data-story="Arisan 20 orang, salah satu peserta alergi udang. Sarankan paket ringan dan kue.">Arisan ringan</button>
              <button type="button" class="prompt-chip" data-story="Acara kantor 50 orang, siang hari, anggaran menengah. Sarankan nasi kotak dan minuman.">Rapat kantor</button>
              <button type="button" class="prompt-chip" data-story="Pernikahan 100 tamu, dengan menu utama lengkap dan kudapan penutup.">Pernikahan</button>
            </div>
            <button id="aiSubmit" class="btn primary ai-submit" type="submit"><span>✦</span> Buat rekomendasi</button>
          </form>
        </div>

        <div id="result" class="ai-result" aria-live="polite"></div>

        <p class="ai-notice"><span>!</span><span><b>Perlu pemeriksaan petugas.</b> Hasil AI bukan jaminan keamanan makanan. Konfirmasi komposisi menu dan alergi kepada pelanggan sebelum pesanan diproses.</span></p>
      </section>
    </div>
  </main>
</div>
<script src="../assets/js/app.js"></script>
<script>
const form=document.getElementById('aiForm');
const result=document.getElementById('result');
const submit=document.getElementById('aiSubmit');
const story=document.getElementById('cerita_acara');
let aiAction='recommend';
const actionLabels={
  recommend:{button:'Buat rekomendasi',loading:'Sedang menyiapkan saran menu...',title:'Saran menu untuk acara Anda'},
  whatsapp:{button:'Buat pesan WhatsApp',loading:'Sedang menyusun pesan...',title:'Pesan untuk pelanggan'},
  'menu-description':{button:'Buat deskripsi menu',loading:'Sedang menulis deskripsi...',title:'Deskripsi menu'}
};

document.querySelectorAll('.ai-action').forEach(button=>{
  button.addEventListener('click',()=>{
    document.querySelectorAll('.ai-action').forEach(item=>item.classList.remove('active'));
    button.classList.add('active');
    aiAction=button.dataset.action;
    submit.innerHTML='<span>✦</span> '+actionLabels[aiAction].button;
  });
});

document.querySelectorAll('.prompt-chip').forEach(chip=>{
  chip.addEventListener('click',()=>{
    story.value=chip.dataset.story;
    story.focus();
  });
});

form.addEventListener('submit',async e=>{
  e.preventDefault();
  submit.disabled=true;
  submit.innerHTML='<span class="spinner"></span> '+actionLabels[aiAction].loading;
  result.className='ai-result ai-loading';
  result.innerHTML='<div class="loading-head"><span class="loading-orb">✦</span><div><b>'+actionLabels[aiAction].loading+'</b><small>Menyesuaikan hasil dengan menu dan kebutuhan acara.</small></div></div><div class="loading-lines"><i></i><i></i><i></i></div>';

  try{
    const x=await api('../api/ai-recommend.php',{
      method:'POST',
      body:JSON.stringify({...Object.fromEntries(new FormData(form)),action:aiAction})
    });
    const allergenHtml=aiAction==='recommend'?(x.detected_allergens?.length
      ? '<div class="result-meta"><span class="meta-label">Alergen terdeteksi</span>'+x.detected_allergens.map(a=>'<span class="allergen-chip">'+esc(a)+'</span>').join('')+'</div>'
      : '<div class="result-meta"><span class="meta-label">Alergen disebutkan</span><span class="safe-meta">Tidak terdeteksi</span></div>'):'';
    const menuHtml=aiAction==='recommend'&&x.eligible_menus?.length
      ? '<div class="eligible-section"><div class="eligible-head"><div><span>MENU DIPERTIMBANGKAN</span><h3>Pilihan yang lolos penyaringan</h3></div><b>'+x.eligible_menus.length+' menu</b></div><div class="eligible-grid">'+x.eligible_menus.map(m=>
          '<article class="eligible-card"><span class="menu-icon">🍽</span><div><b>'+esc(m.nama_menu)+'</b><small>'+esc(m.kategori||'Menu katering')+' · '+money(m.harga)+'</small></div></article>'
        ).join('')+'</div></div>'
      : '';

    result.className='ai-result ai-success';
    const cleanAnswer=String(x.recommendation||x.message)
      .replace(/\r\n?/g,'\n')
      .replace(/^\s*#{1,6}\s*/gm,'')
      .replace(/^\s*[-*]\s+/gm,'')
      .replace(/\*\*(.*?)\*\*/g,'$1')
      .replace(/\*(.*?)\*/g,'$1')
      .replace(/`+/g,'')
      .replace(/^\s*[-_]{3,}\s*$/gm,'')
      .trim();
    result.innerHTML='<div class="result-head"><span class="result-icon">✦</span><div><span>ASISTEN CATERING</span><h2>'+actionLabels[aiAction].title+'</h2></div></div>'+allergenHtml+'<div class="recommendation-text">'+esc(cleanAnswer).replace(/\n/g,'<br>')+'</div>'+menuHtml;
  }catch(error){
    result.className='ai-result ai-error';
    result.innerHTML='<div class="error-state"><span>!</span><div><b>Rekomendasi belum dapat dibuat</b><p>'+esc(error.message||'Terjadi kesalahan saat menghubungi AI.')+'</p></div></div>';
  }finally{
    submit.disabled=false;
    submit.innerHTML='<span>✦</span> '+actionLabels[aiAction].button;
  }
});
</script>
</body>
</html>
