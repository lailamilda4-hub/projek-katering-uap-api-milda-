<?php
require_once __DIR__.'/config/bootstrap.php';
require_once __DIR__.'/config/whatsapp.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pesan Katering | Caterin</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/storefront.css">
  <link rel="stylesheet" href="assets/css/menu-photos.css">
</head>
<body class="storefront">
  <header class="store-nav">
    <a class="store-brand" href="pelanggan.php"><span>CA</span><b>Caterin</b></a>
    <nav><a href="#menu">Pilihan menu</a><a href="#pesan">Cara memesan</a><a class="admin-link" href="login.php">Area admin</a></nav>
  </header>
  <main>
    <section class="store-hero">
      <div class="hero-copy">
        <span class="store-kicker">HIDANGAN ISTIMEWA UNTUK SETIAP MOMEN</span>
        <h1>Acara berkesan,<br><em>hidangan yang tepat.</em></h1>
        <p>Pilih menu katering untuk acara Anda. Kirim detail pesanan kepada tim kami melalui WhatsApp untuk konfirmasi.</p>
        <a class="store-cta" href="#menu">Lihat pilihan menu <span>↓</span></a>
        <div class="hero-note"><span>✓</span> Menu disiapkan untuk kebutuhan acara Anda</div>
      </div>
      <div class="hero-art" aria-hidden="true">
        <div class="hero-plate"><span>🍱</span></div>
        <div class="hero-sticker">Dibuat dengan<br><b>sepenuh hati</b></div>
        <i class="art-dot dot-one"></i><i class="art-dot dot-two"></i>
      </div>
    </section>

    <section class="store-section" id="menu">
      <div class="store-section-heading">
        <div><span class="store-kicker">KATALOG KAMI</span><h2>Menu pilihan</h2><p>Pilih menu dan tentukan jumlah porsi yang Anda butuhkan.</p></div>
        <span class="menu-count" id="menuCount">Memuat menu...</span>
      </div>
      <div class="store-menu-grid" id="menuGrid"><div class="store-empty">Sedang memuat pilihan menu...</div></div>
    </section>

    <section class="order-section" id="pesan">
      <div class="order-intro">
        <span class="store-kicker">LANGKAH BERIKUTNYA</span>
        <h2>Mari siapkan acara Anda</h2>
        <p>Lengkapi informasi pemesanan. Kami akan menyiapkan pesan WhatsApp agar tim dapat membantu mengonfirmasi ketersediaan dan detailnya.</p>
        <div class="order-help"><span>01</span><div><b>Pilih menu</b><small>Tentukan menu dan jumlah porsi</small></div></div>
        <div class="order-help"><span>02</span><div><b>Kirim permintaan</b><small>Pesan dibuka di WhatsApp Anda</small></div></div>
        <div class="order-help"><span>03</span><div><b>Tunggu konfirmasi</b><small>Pesanan berlaku setelah dikonfirmasi tim katering</small></div></div>
      </div>
      <form class="customer-form" id="customerForm">
        <h3>Informasi pemesan</h3>
        <div class="form-pair">
          <label>Nama lengkap<input name="nama" maxlength="100" required placeholder="Nama Anda"></label>
          <label>Nomor WhatsApp<input name="telepon" type="tel" maxlength="20" required placeholder="08xxxxxxxxxx"></label>
        </div>
        <div class="form-pair">
          <label>Tanggal acara<input name="tanggal" type="date" required></label>
          <label>Alamat acara<input name="alamat" maxlength="300" required placeholder="Alamat pengantaran"></label>
        </div>
        <label>Catatan tambahan <span class="optional">(opsional)</span><textarea name="catatan" rows="3" maxlength="500" placeholder="Contoh: permintaan waktu pengiriman atau informasi alergi"></textarea></label>
        <div class="order-total"><span>Perkiraan total menu</span><b id="customerTotal">Rp0</b></div>
        <button class="store-submit" type="submit"><span>✆</span> Lanjutkan ke WhatsApp</button>
        <p class="form-disclaimer">Pesan WhatsApp akan terbuka dengan detail pesanan Anda. Tim kami akan mengonfirmasi pesanan, harga akhir, dan pembayaran.</p>
        <a class="whatsapp-fallback" id="whatsappFallback" href="#" target="_blank" rel="noopener">Buka WhatsApp untuk mengirim pesanan</a>
        <p id="customerMessage" class="customer-message" aria-live="polite"></p>
      </form>
    </section>
  </main>
  <footer class="store-footer"><a class="store-brand" href="pelanggan.php"><span>CA</span><b>Caterin</b></a><p>Melayani kebutuhan hidangan untuk momen istimewa Anda.</p><a href="login.php">Masuk area admin</a></footer>
  <script src="assets/js/app.js"></script>
  <script>
  const whatsappNumber=<?=json_encode(CATERING_WHATSAPP_NUMBER)?>;
  const menuGrid=document.getElementById('menuGrid');
  const menuCount=document.getElementById('menuCount');
  const customerForm=document.getElementById('customerForm');
  const fallback=document.getElementById('whatsappFallback');
  let customerMenus=[];

  function selectedItems(){
    return [...document.querySelectorAll('.store-quantity')].map(input=>{
      const menu=customerMenus.find(item=>item.id===Number(input.dataset.menuId));
      const quantity=Math.max(0,Number(input.value)||0);
      return menu&&quantity?{menu,quantity,subtotal:Number(menu.harga)*quantity}:null;
    }).filter(Boolean);
  }
  function refreshCart(){
    const items=selectedItems();
    const total=items.reduce((sum,item)=>sum+item.subtotal,0);
    document.getElementById('customerTotal').textContent=money(total);
    menuCount.textContent=items.reduce((sum,item)=>sum+item.quantity,0)+' porsi dipilih';
    document.querySelectorAll('.store-menu-card').forEach(card=>{
      card.classList.toggle('selected',Number(card.querySelector('.store-quantity').value)>0);
    });
  }
  async function loadCustomerMenus(){
    try{
      const response=await api('api/public-menus.php');
      customerMenus=response.data;
      menuGrid.innerHTML=customerMenus.map(menu=>{
        const fallback=menu.kategori==='Kue'?'🍰':(menu.kategori==='Prasmanan'?'🍲':'🍱');
        const image=menu.foto?`<img src="${esc(menu.foto)}" alt="Foto ${esc(menu.nama_menu)}" loading="lazy" onerror="this.remove()">`:'';
        return `
        <article class="store-menu-card">
          <div class="dish-art" data-fallback="${fallback}">${image}</div>
          <div class="dish-info"><span>${esc(menu.kategori)}</span><h3>${esc(menu.nama_menu)}</h3>
            <p class="dish-allergen">${menu.alergen?'Informasi alergen: '+esc(menu.alergen):'Tanyakan informasi bahan kepada tim kami'}</p>
            <div class="dish-order"><b>${money(menu.harga)}<small> / porsi</small></b>
              <div class="quantity-control"><button type="button" class="quantity-minus" aria-label="Kurangi jumlah">−</button><input class="store-quantity" data-menu-id="${menu.id}" type="number" min="0" max="9999" value="0" aria-label="Jumlah porsi ${esc(menu.nama_menu)}"><button type="button" class="quantity-plus" aria-label="Tambah jumlah">+</button></div>
            </div>
          </div>
        </article>`}).join('')||'<div class="store-empty">Belum ada menu yang tersedia. Silakan hubungi kami melalui WhatsApp.</div>';
      menuCount.textContent=customerMenus.length+' pilihan tersedia';
    }catch(error){
      menuCount.textContent='Menu belum tersedia';
      menuGrid.innerHTML='<div class="store-empty">Pilihan menu belum dapat dimuat. Silakan coba beberapa saat lagi.</div>';
    }
  }
  menuGrid.addEventListener('click',event=>{
    const button=event.target.closest('.quantity-minus,.quantity-plus');
    if(!button)return;
    const input=button.parentElement.querySelector('.store-quantity');
    input.value=Math.max(0,(Number(input.value)||0)+(button.classList.contains('quantity-plus')?1:-1));
    refreshCart();
  });
  menuGrid.addEventListener('input',event=>{if(event.target.matches('.store-quantity'))refreshCart()});
  customerForm.addEventListener('submit',event=>{
    event.preventDefault();
    const items=selectedItems();
    const message=document.getElementById('customerMessage');
    if(!items.length){message.textContent='Silakan pilih minimal satu menu dan jumlah porsinya.';return}
    if(!customerForm.reportValidity())return;
    const data=Object.fromEntries(new FormData(customerForm));
    const total=items.reduce((sum,item)=>sum+item.subtotal,0);
    const lines=[
      'Halo Caterin, saya ingin menanyakan pemesanan katering.',
      '',
      'Nama: '+data.nama,
      'Nomor WhatsApp: '+data.telepon,
      'Tanggal acara: '+data.tanggal,
      'Alamat acara: '+data.alamat,
      '',
      'Pesanan:',
      ...items.map(item=>'- '+item.menu.nama_menu+' x '+item.quantity+' porsi = '+money(item.subtotal)),
      '',
      'Perkiraan total: '+money(total),
      data.catatan?'Catatan: '+data.catatan:'',
      '',
      'Mohon konfirmasi ketersediaan menu dan detail pemesanan. Terima kasih.'
    ].filter(line=>line!==undefined);
    const url='https://wa.me/'+whatsappNumber+'?text='+encodeURIComponent(lines.join('\n'));
    fallback.href=url;
    fallback.classList.add('visible');
    message.textContent='Detail pesanan siap dikirim. Silakan kirim pesan melalui WhatsApp untuk menunggu konfirmasi tim kami.';
    const popup=window.open(url,'_blank');
    if(popup)popup.opener=null;
    else message.textContent='Detail pesanan siap. Tekan tautan WhatsApp yang muncul untuk mengirimnya.';
  });
  const dateInput=customerForm.elements.tanggal;
  dateInput.min=new Date().toISOString().slice(0,10);
  loadCustomerMenus();
  </script>
</body>
</html>
