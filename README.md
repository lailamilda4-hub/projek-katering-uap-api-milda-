# Caterin AI — UAP PHP & MySQL

## Persiapan
1. Ekstrak folder `catering-ai` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`, import `database/db_catering.sql`.
4. Untuk database yang sudah berisi data lama, jalankan file migrasi yang belum diterapkan di folder `database/` melalui phpMyAdmin.
5. Buka `http://localhost/catering-ai/buat_user.php` satu kali untuk membuat empat akun admin awal. Setelah berhasil, hapus `buat_user.php`.
6. Isi nomor WhatsApp usaha di `config/whatsapp.php` dengan format internasional tanpa tanda `+`.
7. Halaman katalog pelanggan tersedia di `http://localhost/catering-ai/`; admin masuk melalui `http://localhost/catering-ai/login.php`.

## Akun awal (WAJIB ganti setelah login/untuk ujian)
- petugas1 / GantiPassword1!
- petugas2 / GantiPassword2!
- petugas3 / GantiPassword3!
- petugas4 / GantiPassword4!

## Konfigurasi AI
Edit `config/ai.php` di komputer sendiri. Isi `OMNI_API_KEY` dan `OMNI_MODEL` dengan kredensial yang diberikan di ruang ujian. Jangan kirim file yang berisi API key. Lebih aman gunakan environment variable `OMNI_API_KEY` dan `OMNI_MODEL`. Pastikan ekstensi PHP cURL dan mbstring aktif di XAMPP.

## Endpoint API
Semua endpoint selain login memerlukan sesi login.

| Method | URL | Fungsi | Contoh permintaan |
|---|---|---|---|
| POST | `/api/login.php` | Login | `{"username":"petugas1","password":"..."}` |
| POST | `/api/logout.php` | Logout | `{}` |
| GET | `/api/menus.php` | Daftar semua menu | tanpa body; `?aktif=1` hanya aktif |
| POST | `/api/menus.php` | Tambah menu | `{"nama_menu":"Nasi Ayam","kategori":"Nasi Kotak","harga":25000,"alergen":"Telur"}` |
| PUT | `/api/menus.php?id=1` | Ubah menu | JSON seperti tambah menu |
| PATCH | `/api/menus.php?id=1` | Toggle aktif/nonaktif | `{}` |
| GET | `/api/orders.php` | Daftar pesanan | tanpa body |
| POST | `/api/orders.php` | Buat pesanan | `{"nama_pemesan":"Ani","no_hp":"081234567890","tanggal_acara":"2027-01-10","alamat":"Bandar Lampung","items":[{"menu_id":1,"jumlah_porsi":20}]}` |
| PUT | `/api/orders.php?id=1` | Ubah status | `{"status":"dimasak"}` |
| GET | `/api/kitchen.php` | Daftar kerja dapur | tanpa body |
| GET | `/api/history.php?no_hp=081234567890` | Riwayat pemesan | tanpa body |
| POST | `/api/ai-recommend.php` | Rekomendasi AI | `{"cerita_acara":"Arisan 20 orang, alergi udang"}` |

Contoh jawaban sukses login: `{"success":true,"user":{"id":1,"nama":"Petugas 1","username":"petugas1"}}`.
Contoh jawaban tambah menu: `{"success":true,"message":"Menu tersimpan.","id":6}`.
Contoh jawaban AI sukses: `{"success":true,"message":"Periksa kembali rekomendasi...","recommendation":"...","eligible_menus":[...],"detected_allergens":["udang"]}`. Bentuk jawaban AI bergantung pada model OmniRoute.

## Catatan desain dan keamanan
- Password disimpan dengan `password_hash()` dan diverifikasi memakai `password_verify()`.
- Query database menggunakan PDO prepared statements.
- API key hanya berada di server (`config/ai.php`), tidak di browser.
- AI hanya menerima menu aktif yang sudah disaring dari alergen yang disebutkan. Hasil AI ditampilkan untuk diperiksa petugas dan tidak otomatis disimpan sebagai pesanan.
- Bila AI gagal/lambat, petugas tetap dapat memilih menu dan mencatat pesanan secara manual.
- Pelanggan dapat memilih menu dari katalog publik dan mengirim rincian pesanan melalui WhatsApp. Pesanan WhatsApp perlu dikonfirmasi admin dan dicatat ke sistem secara manual.
- Admin dapat mengunggah foto menu JPG, PNG, atau WebP hingga 5 MB dari halaman Data Menu. Foto akan tampil pada katalog pelanggan.
- Detail pesanan menyimpan snapshot nama menu dan harga saat dipesan. Menu dinonaktifkan, bukan dihapus.
- Aplikasi ini merupakan starter UAP. Sebelum deployment publik, tambahkan CSRF protection, rate limiting, audit log, pengaturan password individual, dan HTTPS.
