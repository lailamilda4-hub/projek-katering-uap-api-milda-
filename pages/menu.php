<?php require_once __DIR__.'/../config/bootstrap.php';require_admin_page('../login.php','../pelanggan.php'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Data Menu | Caterin AI</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/menu-photos.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="../dashboard.php"><span class="brand-mark small">CA</span>Caterin <b>AI</b></a>
    <p class="nav-label">MENU UTAMA</p>
    <a class="nav" href="../dashboard.php">▦ &nbsp; Dashboard</a>
    <a class="nav active" href="menu.php">☷ &nbsp; Data Menu</a>
    <a class="nav" href="pesanan.php">▤ &nbsp; Pesanan</a>
    <a class="nav" href="dapur.php">♨ &nbsp; Kerja Dapur</a>
    <a class="nav" href="rekomendasi.php">✦ &nbsp; Rekomendasi AI</a>
    <a class="nav" href="riwayat.php">◷ &nbsp; Riwayat Pemesan</a>
    <div class="sidebar-bottom"><?=e($_SESSION['user']['nama'])?><button class="btn ghost full" onclick="logout('../')">Keluar</button></div>
  </aside>
  <main class="main">
    <header class="topbar">
      <div><p class="eyebrow">KATALOG KATERING</p><h1>Data Menu</h1></div>
      <button class="btn primary" onclick="openMenu()">＋ Tambah menu</button>
    </header>
    <p class="menu-photo-tip">Tambahkan foto makanan agar pelanggan lebih mudah melihat pilihan menu Anda. Format JPG, PNG, atau WebP, maksimal 5 MB.</p>
    <div class="panel">
      <div class="table-wrap">
        <table>
          <thead><tr><th>Foto</th><th>Nama menu</th><th>Kategori</th><th>Harga/porsi</th><th>Alergen</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody id="rows"><tr><td colspan="7">Memuat data...</td></tr></tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<div class="modal" id="menuModal">
  <form class="modal-card menu-modal-card" id="menuForm">
    <div class="modal-head"><h2 id="modalTitle">Tambah menu</h2><button type="button" class="close" onclick="closeMenu()">×</button></div>
    <input type="hidden" name="id">
    <label>Nama menu<input name="nama_menu" required></label>
    <label>Kategori<select name="kategori"><option>Nasi Kotak</option><option>Prasmanan</option><option>Kue</option></select></label>
    <label>Harga per porsi<input name="harga" type="number" min="0" required></label>
    <label>Alergen (pisahkan koma)<input name="alergen" placeholder="Kacang, Udang, Telur, Susu"></label>
    <label>Foto makanan<input id="menuPhoto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP. Maksimal 5 MB.</small></label>
    <div class="menu-photo-preview"><img id="photoImage" alt="Pratinjau foto menu" hidden><span id="photoPlaceholder">Pratinjau foto akan tampil di sini</span></div>
    <button class="btn primary full">Simpan menu</button>
    <p id="formMsg" class="form-message"></p>
  </form>
</div>
<script src="../assets/js/app.js"></script>
<script>
const apiBase='../api/';
let menus=[];
let previewUrl='';

async function loadMenus(){
  const response=await api(apiBase+'menus.php');
  menus=response.data;
  document.getElementById('rows').innerHTML=menus.map(menu=>{
    const photo=menu.foto
      ? `<img class="menu-thumb" src="../${esc(menu.foto)}" alt="Foto ${esc(menu.nama_menu)}" loading="lazy">`
      : '<div class="menu-thumb menu-thumb-empty" aria-label="Foto belum tersedia">🍽</div>';
    return `<tr>
      <td>${photo}</td>
      <td><b>${esc(menu.nama_menu)}</b></td>
      <td>${esc(menu.kategori)}</td>
      <td>${money(menu.harga)}</td>
      <td>${esc(menu.alergen||'-')}</td>
      <td><span class="pill ${menu.status}">${esc(menu.status)}</span></td>
      <td><button class="btn tiny" onclick="editMenu(${Number(menu.id)})">Edit</button>
        <button class="btn tiny ${menu.status==='aktif'?'danger':'success'}" onclick="toggleMenu(${Number(menu.id)})">${menu.status==='aktif'?'Nonaktifkan':'Aktifkan'}</button></td>
    </tr>`;
  }).join('')||'<tr><td colspan="7">Belum ada menu.</td></tr>';
}
function clearPreview(){
  if(previewUrl)URL.revokeObjectURL(previewUrl);
  previewUrl='';
  document.getElementById('photoImage').removeAttribute('src');
  document.getElementById('photoImage').hidden=true;
  document.getElementById('photoPlaceholder').hidden=false;
}
function showPreview(src){
  const image=document.getElementById('photoImage');
  image.src=src;
  image.hidden=false;
  document.getElementById('photoPlaceholder').hidden=true;
}
function openMenu(){
  document.getElementById('menuForm').reset();
  document.querySelector('[name=id]').value='';
  document.getElementById('formMsg').textContent='';
  document.getElementById('modalTitle').textContent='Tambah menu';
  clearPreview();
  document.getElementById('menuModal').classList.add('show');
}
function closeMenu(){
  document.getElementById('menuModal').classList.remove('show');
  clearPreview();
}
function editMenu(id){
  const menu=menus.find(item=>Number(item.id)===id);
  if(!menu)return;
  openMenu();
  document.getElementById('modalTitle').textContent='Edit menu';
  for(const key of ['id','nama_menu','kategori','harga','alergen']){
    document.querySelector(`[name="${key}"]`).value=menu[key]??'';
  }
  if(menu.foto)showPreview('../'+menu.foto);
}
document.getElementById('menuPhoto').addEventListener('change',event=>{
  const file=event.target.files[0];
  if(!file)return;
  if(file.size>5*1024*1024||!['image/jpeg','image/png','image/webp'].includes(file.type)){
    event.target.value='';
    document.getElementById('formMsg').textContent='Pilih foto JPG, PNG, atau WebP maksimal 5 MB.';
    return;
  }
  if(previewUrl)URL.revokeObjectURL(previewUrl);
  previewUrl=URL.createObjectURL(file);
  showPreview(previewUrl);
});
async function toggleMenu(id){
  if(confirm('Ubah status menu ini?')){
    await api(apiBase+`menus.php?id=${id}`,{method:'PATCH',body:'{}'});
    loadMenus();
  }
}
async function uploadPhoto(id,file){
  const form=new FormData();
  form.append('foto',file);
  const response=await fetch(apiBase+`menu-photo.php?id=${id}`,{method:'POST',body:form});
  let data;
  try{data=await response.json()}catch{throw new Error('Respons server saat mengunggah foto tidak valid.')}
  if(!response.ok||data.success===false)throw new Error(data.message||'Foto gagal diunggah.');
}
document.getElementById('menuForm').addEventListener('submit',async event=>{
  event.preventDefault();
  const form=event.currentTarget;
  const values=Object.fromEntries(new FormData(form));
  const photo=form.elements.foto.files[0];
  const method=values.id?'PUT':'POST';
  const submit=form.querySelector('button[type="submit"],button:not([type])');
  submit.disabled=true;
  document.getElementById('formMsg').textContent='';
  try{
    const saved=await api(apiBase+'menus.php'+(values.id?'?id='+values.id:''),{
      method,
      body:JSON.stringify({id:values.id,nama_menu:values.nama_menu,kategori:values.kategori,harga:values.harga,alergen:values.alergen})
    });
    const id=values.id||saved.id;
    document.querySelector('[name=id]').value=id;
    if(photo)await uploadPhoto(id,photo);
    closeMenu();
    await loadMenus();
  }catch(error){
    document.getElementById('formMsg').textContent=error.message;
  }finally{
    submit.disabled=false;
  }
});
loadMenus();
</script>
</body>
</html>
