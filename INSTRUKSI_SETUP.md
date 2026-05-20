# 📧 INSTRUKSI SETUP EMAIL NOTIFIKASI - BWJ WATER DELIVERY

## ✅ FITUR YANG SUDAH DITAMBAHKAN:

### 1. Form Pemesanan (order.php)
- ✅ Field **Email** pelanggan (wajib diisi)
- ✅ Tombol **+** dan **-** untuk quantity tangki dengan icon SVG yang jelas
- ✅ Validasi email format

### 2. Email ke Admin
Dikirim ke: **samnurullah53@gmail.com**

**Kapan dikirim:** Saat ada pesanan baru dari pelanggan

**Isi email:**
- ID Pesanan
- Nama & Email Pelanggan  
- Nama Usaha/Instansi
- Jumlah Tangki
- Kebutuhan Surat Jalan
- Jadwal Pengiriman (Tanggal & Jam)

### 3. Email ke Pelanggan

**Email #1 - Konfirmasi Pesanan**
- Dikirim saat pelanggan submit form pemesanan
- Berisi nomor pesanan, detail pesanan, status awal

**Email #2, #3, dst - Update Status**
- Dikirim otomatis setiap kali admin update status di dashboard
- Berisi status terbaru, info supir, estimasi tiba

**Status yang bisa di-update:**
- ⏳ **Pending** - Menunggu Konfirmasi
- 🚚 **Diproses** - Sedang Dalam Perjalanan  
- ✅ **Selesai** - Terkirim
- ❌ **Batal** - Dibatalkan

---

## 🔧 LANGKAH SETUP (WAJIB):

### STEP 1: Update Database

1. Buka **phpMyAdmin** (http://localhost/phpmyadmin)
2. Pilih database **bwj_db**
3. Klik tab **SQL**
4. Copy paste script ini:

```sql
ALTER TABLE pesanan 
ADD COLUMN email_pelanggan VARCHAR(255) NULL AFTER nama_pelanggan;
```

5. Klik tombol **Go**
6. Selesai! Kolom email_pelanggan sudah ditambahkan

**ATAU** bisa jalankan file `update_database.sql` yang sudah disediakan.

---

### STEP 2: Test Email

1. Buka browser, akses: **http://localhost/bwj_delivery/test_email.php**
2. Masukkan email Anda (default: samnurullah53@gmail.com)
3. Klik "Kirim Test Email"
4. Cek inbox email Anda (atau folder Spam)

**Jika email TIDAK masuk:**
- Berarti konfigurasi SMTP belum benar
- Lanjut ke STEP 3 untuk setup SMTP

**Jika email MASUK:**
- ✅ Setup sudah selesai!
- Email notifikasi sudah berfungsi

---

### STEP 3: Setup SMTP (Opsional tapi Disarankan)

#### Mengapa Perlu SMTP?
PHP `mail()` function di Windows/XAMPP tidak bisa langsung kirim email tanpa mail server.
Untuk email benar-benar terkirim, perlu setup SMTP.

#### Opsi A: Gunakan Gmail SMTP (Paling Mudah)

1. **Install PHPMailer**
   - Download dari: https://github.com/PHPMailer/PHPMailer/releases
   - Extract ke folder `bwj_delivery/vendor/phpmailer/`
   
   ATAU pakai Composer:
   ```bash
   cd c:\xampp\htdocs\bwj_delivery
   composer require phpmailer/phpmailer
   ```

2. **Setup App Password Gmail**
   - Login ke Gmail
   - Buka: https://myaccount.google.com/security
   - Aktifkan "2-Step Verification"
   - Buat "App Password" untuk aplikasi
   - Simpan password yang digenerate

3. **Edit file config/email.php**
   - Buka file `config/email.php`
   - **Uncomment** (hapus `/*` dan `*/`) bagian PHPMailer
   - Ganti:
     - `your-email@gmail.com` dengan email Gmail Anda
     - `your-app-password` dengan App Password yang tadi dibuat

4. **Test ulang** di test_email.php

#### Opsi B: Gunakan Email Service (Production)

Untuk website production yang sudah online, gunakan layanan seperti:
- **SendGrid** (Free 100 email/hari)
- **Mailgun** (Free 5000 email/bulan)
- **AWS SES** (Pay as you go)
- **Mailtrap** (Untuk testing)

---

## 📝 CARA PAKAI SISTEM:

### Untuk Pelanggan:

1. Buka website BWJ
2. Klik "Pesan Sekarang"
3. Isi form:
   - Nama Lengkap ✅
   - **Email** ✅ (Akan dikirimi notifikasi)
   - Nama Usaha (opsional)
   - Butuh surat jalan?
   - Jumlah Tangki (pakai tombol +/-)
   - Tanggal & Jam pengiriman
4. Klik "Kirim Pesanan"
5. **Dapat 2 email:**
   - Email konfirmasi pesanan (langsung)
   - Email update status (saat admin update)

### Untuk Admin:

1. Login ke Dashboard Admin
2. Lihat pesanan masuk di tab "ANTREAN"
3. **Dapat email** notifikasi ada pesanan baru
4. Pilih Supir, set Estimasi, ubah Status
5. Klik "SIMPAN"
6. **Otomatis** pelanggan dapat email update status!

---

## 🎨 TEMPLATE EMAIL:

Semua template email sudah dibuat profesional dengan:
- ✅ Design HTML responsive
- ✅ Warna sesuai brand BWJ (Biru)
- ✅ Icon untuk setiap status
- ✅ Layout yang rapi dan mudah dibaca
- ✅ Mobile-friendly

Template tersimpan di: `config/email.php`

---

## 🐛 TROUBLESHOOTING:

### Email tidak terkirim?
**Cek:**
1. Apakah database sudah di-update? (STEP 1)
2. Apakah ada error di PHP? (Cek `C:\xampp\apache\logs\error.log`)
3. Apakah SMTP sudah dikonfigurasi? (STEP 3)
4. Test dulu pakai test_email.php

### Email masuk Spam?
**Normal untuk development**. Di production:
- Gunakan domain email yang sama dengan website
- Setup SPF, DKIM, DMARC records
- Gunakan dedicated email service

### Database error "Unknown column 'email_pelanggan'"?
**Solusi:** Jalankan STEP 1 (update database)

### PHPMailer error?
**Cek:**
1. Apakah PHPMailer sudah diinstall?
2. Apakah path `require` sudah benar?
3. Apakah Username & Password Gmail benar?
4. Apakah pakai App Password (bukan password biasa)?

---

## 📂 FILE YANG DIUBAH/DITAMBAHKAN:

### File yang Diubah:
1. ✅ `order.php` - Tambah field email
2. ✅ `process.php` - Kirim email saat pesanan baru
3. ✅ `dashboard.php` - Kirim email saat update status

### File Baru:
1. ✅ `config/email.php` - Konfigurasi & template email
2. ✅ `update_database.sql` - Script update database
3. ✅ `test_email.php` - Tool test email
4. ✅ `README_EMAIL.md` - Dokumentasi lengkap
5. ✅ `INSTRUKSI_SETUP.md` - File ini

---

## 🚀 QUICK START (Ringkasan):

```bash
# 1. Update Database
Jalankan update_database.sql di phpMyAdmin

# 2. Test Email  
Buka: http://localhost/bwj_delivery/test_email.php

# 3. Jika email tidak masuk, setup SMTP
Edit config/email.php dan aktifkan PHPMailer

# 4. Selesai! 
Coba buat pesanan dan lihat emailnya
```

---

## 📞 KONTAK & SUPPORT:

Jika ada masalah atau pertanyaan:
1. Cek file README_EMAIL.md untuk troubleshooting lengkap
2. Test dulu menggunakan test_email.php
3. Pastikan STEP 1 (database) sudah dijalankan

---

## ⚡ TIPS PENTING:

1. **SELALU UPDATE DATABASE DULU** (STEP 1) sebelum test
2. **TEST EMAIL DULU** pakai test_email.php sebelum production
3. **SETUP SMTP** untuk email benar-benar terkirim (bukan cuma di development)
4. **CEK SPAM FOLDER** karena email development sering masuk spam
5. **BACKUP DATABASE** sebelum update

---

**SELAMAT! Sistem email notifikasi sudah siap digunakan! 🎉**

Pelanggan akan otomatis dapat email setiap kali:
- ✅ Buat pesanan baru
- ✅ Admin update status pesanan

Admin juga dapat email setiap ada:
- ✅ Pesanan baru masuk

Semua otomatis! 🚀
