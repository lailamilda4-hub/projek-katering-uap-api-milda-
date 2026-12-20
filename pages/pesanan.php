<?php require_once __DIR__.'/../config/bootstrap.php';require_admin_page('../login.php','../pelanggan.php'); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pesanan | Caterin AI</title><link rel="stylesheet" href="../assets/css/style.css"></head><body><div class="app-shell"><aside class="sidebar"><a class="brand" href="../dashboard.php"><span class="brand-mark small">CA</span>Caterin <b>AI</b></a><p class="nav-label">MENU UTAMA</p><a class="nav" href="../dashboard.php">▦ &nbsp; Dashboard</a><a class="nav" href="menu.php">☷ &nbsp; Data Menu</a><a class="nav active" href="pesanan.php">▤ &nbsp; Pesanan</a><a class="nav" href="dapur.php">♨ &nbsp; Kerja Dapur</a><a class="nav" href="rekomendasi.php">✦ &nbsp; Rekomendasi AI</a><a class="nav" href="riwayat.php">◷ &nbsp; Riwayat Pemesan</a><div class="sidebar-bottom"><?=e($_SESSION['user']['nama'])?><button class="btn ghost full" onclick="logout('../')">Keluar</button></div></aside><main class="main"><header class="topbar"><div><p class="eyebrow">TRANSAKSI</p><h1>Pesanan katering</h1></div></header><div class="two-col"><section class="panel"><h2>Tambah pesanan</h2><form id="orderForm"><label>Nama pemesan<input name="nama_pemesan" required></label><label>Nomor HP<input name="no_hp" required placeholder="08xxxxxxxxxx"></label><label>Tanggal acara<input name="tanggal_acara" type="date" required></label><label>Alamat pengantaran<textarea name="alamat" required rows="2"></textarea></label><div class="section-head"><h3>Menu yang dipesan</h3><button type="button" class="btn tiny" onclick="addItem()">＋ Tambah menu</button></div><div id="items"></div><div class="two-col" style="grid-template-columns:repeat(3,1fr);gap:10px">
<label>Status pembayaran<select id="payment_status" name="payment_status"><option value="belum_lunas">Belum bayar</option><option value="dp">DP</option><option value="lunas">Lunas</option></select></label>
<label>Total pesanan<input id="order_total" type="text" value="Rp0" readonly></label>
<label>Jumlah dibayar<input id="paid_amount" name="paid_amount" type="number" min="0" step="1000" value="0" disabled><small id="payment_hint">Pilih DP untuk mencatat pembayaran sebagian.</small></label>
</div><p id="balance_preview" class="payment-balance">Sisa tagihan: Rp0</p><button class="btn primary full">Simpan pesanan</button><p id="msg" class="form-message"></p></form></section><section class="panel"><h2>Daftar pesanan</h2><div class="table-wrap"><table><thead><tr><th>Pemesan</th><th>Tanggal acara</th><th>Menu</th><th>Status</th><th>Pembayaran</th><th>Ubah</th></tr></thead><tbody id="orders"><tr><td colspan="6">Memuat...</td></tr></tbody></table></div></section></div></main></div><script src="../assets/js/app.js"></script><script>
const apiBase='../api/';let menus=[];
async function init(){let m=await api(apiBase+'menus.php?aktif=1');menus=m.data;addItem();loadOrders()}
document.getElementById('payment_status').addEventListener('change',e=>{
 const paid=document.getElementById('paid_amount');
 if(e.target.value==='lunas')calculateOrderTotal();
 else if(e.target.value==='belum_lunas')paid.value=0;
 paid.disabled=e.target.value!=='dp';
 document.getElementById('payment_hint').textContent=e.target.value==='dp'?'Masukkan nominal DP yang dibayarkan.':'Pilih DP untuk mencatat pembayaran sebagian.';
 calculateOrderTotal();
});
function calculateOrderTotal(){
 let total=0;
 document.querySelectorAll('.item-row').forEach(row=>{
  const menu=menus.find(m=>m.id===Number(row.querySelector('.item-menu').value));
  const quantity=Math.max(0,Number(row.querySelector('.item-qty').value)||0);
  if(menu)total+=Number(menu.harga)*quantity;
 });
 document.getElementById('order_total').value=money(total);
 const paid=document.getElementById('paid_amount');
 if(document.getElementById('payment_status').value==='lunas')paid.value=total;
 else if(document.getElementById('payment_status').value==='dp'&&Number(paid.value)>total)paid.value=total;
 document.getElementById('balance_preview').textContent='Sisa tagihan: '+money(Math.max(0,total-(Number(paid.value)||0)));
 return total;
}
function addItem(){
 let d=document.createElement('div');
 d.className='item-row';
 d.innerHTML=`<select class="item-menu">${menus.map(m=>`<option value="${m.id}">${esc(m.nama_menu)} — ${money(m.harga)}</option>`).join('')}</select><input class="item-qty" type="number" min="1" value="1"><button type="button" class="btn tiny danger" onclick="this.parentElement.remove();calculateOrderTotal()">×</button>`;
 d.querySelector('.item-menu').addEventListener('change',calculateOrderTotal);
 d.querySelector('.item-qty').addEventListener('input',calculateOrderTotal);
 document.getElementById('items').append(d);
 calculateOrderTotal();
}
document.getElementById('orderForm').addEventListener('submit',async e=>{
 e.preventDefault();
 let d=Object.fromEntries(new FormData(e.target));
 d.items=[...document.querySelectorAll('.item-row')].map(r=>({menu_id:+r.querySelector('.item-menu').value,jumlah_porsi:+r.querySelector('.item-qty').value}));
 try{
  let x=await api(apiBase+'orders.php',{method:'POST',body:JSON.stringify(d)});
  document.getElementById('msg').textContent=x.message;
  e.target.reset();
  document.getElementById('payment_status').value='belum_lunas';
  document.getElementById('paid_amount').disabled=true;
  document.getElementById('payment_hint').textContent='Pilih DP untuk mencatat pembayaran sebagian.';
  document.getElementById('items').innerHTML='';
  addItem();
  loadOrders();
 }catch(x){document.getElementById('msg').textContent=x.message}
});
async function loadOrders(){
 let x=await api(apiBase+'orders.php');
 document.getElementById('orders').innerHTML=x.data.map(o=>{
  const paid=Number(o.paid_amount||0),total=Number(o.total_amount||0);
  const payment=o.payment_status==='lunas'?'lunas':(o.payment_status==='dp'?'dp':'belum-lunas');
  return `<tr>
   <td>${esc(o.nama_pemesan)}<small>${esc(o.no_hp)}</small></td>
   <td>${o.tanggal_acara}</td><td>${esc(o.menu||'-')}</td>
   <td><span class="pill ${o.status}">${o.status}</span></td>
   <td><span class="pill ${payment}">${o.payment_status==='lunas'?'Lunas':(o.payment_status==='dp'?'DP':'Belum bayar')}</span><small>Dibayar ${money(paid)} · Sisa ${money(Math.max(0,total-paid))}</small></td>
   <td>
    <select onchange="statusOrder(${o.id},this.value)">
     <option value="baru" ${o.status==='baru'?'selected':''}>Baru</option>
     <option value="dimasak" ${o.status==='dimasak'?'selected':''}>Dimasak</option>
     <option value="dikirim" ${o.status==='dikirim'?'selected':''}>Dikirim</option>
     <option value="batal" ${o.status==='batal'?'selected':''}>Batal</option>
    </select>
    <select id="pay-status-${o.id}" style="margin-top:5px" onchange="togglePaymentAmount(${o.id},this.value)">
     <option value="belum_lunas" ${o.payment_status==='belum_lunas'?'selected':''}>Belum bayar</option>
     <option value="dp" ${o.payment_status==='dp'?'selected':''}>DP</option>
     <option value="lunas" ${o.payment_status==='lunas'?'selected':''}>Lunas</option>
    </select>
    <input id="pay-amount-${o.id}" type="number" min="0" max="${total}" step="1000" value="${paid}" ${o.payment_status==='dp'?'':'disabled'} style="margin-top:5px" aria-label="Jumlah pembayaran DP">
    <button class="btn tiny" type="button" style="margin-top:5px" onclick="paymentOrder(${o.id},${total})">Simpan pembayaran</button>
   </td>
  </tr>`;
 }).join('')||'<tr><td colspan="6">Belum ada pesanan.</td></tr>';
}
async function statusOrder(id,status){await api(apiBase+`orders.php?id=${id}`,{method:'PUT',body:JSON.stringify({status})});loadOrders()}
function togglePaymentAmount(id,status){
 const amount=document.getElementById('pay-amount-'+id);
 amount.disabled=status!=='dp';
 if(status==='belum_lunas')amount.value=0;
}
async function paymentOrder(id,total){
 const status=document.getElementById('pay-status-'+id).value;
 const paid=status==='lunas'?total:(status==='dp'?Number(document.getElementById('pay-amount-'+id).value):0);
 try{await api(apiBase+`orders.php?id=${id}`,{method:'PUT',body:JSON.stringify({payment_status:status,paid_amount:paid})});loadOrders()}
 catch(error){alert(error.message)}
}
init();</script></body></html>
