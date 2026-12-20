CREATE DATABASE IF NOT EXISTS db_catering CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_catering;
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
 role ENUM('admin','staff') NOT NULL DEFAULT 'admin',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS menus (
 id INT AUTO_INCREMENT PRIMARY KEY, nama_menu VARCHAR(150) NOT NULL,
 kategori ENUM('Nasi Kotak','Prasmanan','Kue') NOT NULL,
 harga DECIMAL(12,2) NOT NULL, alergen TEXT NULL, foto VARCHAR(255) NULL,
 status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY, nama_pemesan VARCHAR(100) NOT NULL,
 no_hp VARCHAR(20) NOT NULL, tanggal_acara DATE NOT NULL, alamat TEXT NOT NULL,
 status ENUM('baru','dimasak','dikirim','batal') NOT NULL DEFAULT 'baru',
 payment_status ENUM('belum_lunas','dp','lunas') NOT NULL DEFAULT 'belum_lunas',
 paid_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
 total_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
 user_id INT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_users FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS order_details (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, menu_id INT NOT NULL,
 nama_menu VARCHAR(150) NOT NULL, harga DECIMAL(12,2) NOT NULL,
 jumlah_porsi INT NOT NULL, subtotal DECIMAL(14,2) GENERATED ALWAYS AS (harga*jumlah_porsi) STORED,
 CONSTRAINT fk_details_orders FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_details_menus FOREIGN KEY (menu_id) REFERENCES menus(id),
 CONSTRAINT chk_jumlah_porsi CHECK (jumlah_porsi > 0)
) ENGINE=InnoDB;
INSERT INTO menus (nama_menu,kategori,harga,alergen,status)
SELECT 'Nasi Kotak Ayam Bakar','Nasi Kotak',25000,'Kacang','aktif' WHERE NOT EXISTS (SELECT 1 FROM menus WHERE nama_menu='Nasi Kotak Ayam Bakar');
INSERT INTO menus (nama_menu,kategori,harga,alergen,status)
SELECT 'Nasi Kotak Ayam Goreng','Nasi Kotak',23000,'Telur','aktif' WHERE NOT EXISTS (SELECT 1 FROM menus WHERE nama_menu='Nasi Kotak Ayam Goreng');
INSERT INTO menus (nama_menu,kategori,harga,alergen,status)
SELECT 'Paket Prasmanan Lengkap','Prasmanan',45000,'Udang,Susu','aktif' WHERE NOT EXISTS (SELECT 1 FROM menus WHERE nama_menu='Paket Prasmanan Lengkap');
INSERT INTO menus (nama_menu,kategori,harga,alergen,status)
SELECT 'Kue Bolu Cokelat','Kue',15000,'Telur,Susu','aktif' WHERE NOT EXISTS (SELECT 1 FROM menus WHERE nama_menu='Kue Bolu Cokelat');
INSERT INTO menus (nama_menu,kategori,harga,alergen,status)
SELECT 'Nasi Kotak Ikan Goreng','Nasi Kotak',27000,'Udang','aktif' WHERE NOT EXISTS (SELECT 1 FROM menus WHERE nama_menu='Nasi Kotak Ikan Goreng');
