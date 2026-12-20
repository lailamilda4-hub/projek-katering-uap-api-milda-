USE db_catering;

ALTER TABLE users
  ADD COLUMN IF NOT EXISTS role ENUM('admin','staff') NOT NULL DEFAULT 'admin';

UPDATE users SET role='admin' WHERE role IS NULL OR role='';
