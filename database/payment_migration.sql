USE db_catering;

ALTER TABLE orders
  ADD COLUMN IF NOT EXISTS payment_status ENUM('belum_lunas','dp','lunas') NOT NULL DEFAULT 'belum_lunas',
  ADD COLUMN IF NOT EXISTS paid_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS total_amount DECIMAL(14,2) NOT NULL DEFAULT 0;

ALTER TABLE orders
  MODIFY payment_status ENUM('belum_lunas','dp','lunas') NOT NULL DEFAULT 'belum_lunas';
