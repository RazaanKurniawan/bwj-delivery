-- Script untuk menambahkan kolom email_pelanggan ke tabel pesanan
-- Jalankan script ini di phpMyAdmin atau MySQL console

-- Tambah kolom email_pelanggan
ALTER TABLE pesanan 
ADD COLUMN email_pelanggan VARCHAR(255) NULL AFTER nama_pelanggan;

-- Update: Jika ingin membuat email wajib diisi untuk pesanan baru, 
-- setelah mengisi email untuk semua pesanan lama, jalankan:
-- ALTER TABLE pesanan MODIFY email_pelanggan VARCHAR(255) NOT NULL;
