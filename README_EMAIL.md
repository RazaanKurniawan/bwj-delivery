# Setup Email Notifikasi - BWJ Water Delivery

## Perubahan yang Dilakukan:

### 1. Form Pemesanan (order.php)
- ✅ Tombol + dan - untuk quantity tangki sudah terlihat dengan icon
- ✅ Ditambahkan field **Email** yang wajib diisi
- ✅ Email digunakan untuk menerima notifikasi status pesanan

### 2. Database
- ✅ Perlu menambahkan kolom `email_pelanggan` ke tabel `pesanan`
- **Cara Update Database:**
  1. Buka phpMyAdmin (http://localhost/phpmyadmin)
  2. Pilih database `bwj_db`
  3. Klik tab "SQL"
  4. Copy dan paste isi file `update_database.sql`
  5. Klik "Go" untuk menjalankan

### 3. Sistem Email Notifikasi

#### Email ke Admin (samnurullah53@gmail.com)
Dikirim saat ada pesanan baru dengan info:
- ID Pesanan
- Nama & Email Pelanggan
- Jumlah Tangki
- Jadwal Pengiriman
- Kebutuhan Surat Jalan

#### Email ke Pelanggan
**Email Pertama** - Saat pesanan dibuat:
- Nomor pesanan
- Detail pesanan
- Status: Menunggu Konfirmasi

**Email Update** - Saat admin ubah status:
- Status terbaru (Pending/Diproses/Selesai/Batal)
- Info supir (jika sudah ditentukan)
- Estimasi tiba (jika sudah ditentukan)

## Konfigurasi Email Server

### Penting! Setup SMTP untuk Email Berfungsi:

PHP `mail()` function perlu SMTP server untuk bekerja. Pilihan:

### Opsi 1: Menggunakan Gmail SMTP (Recommended)
Install PHPMailer:
```bash
composer require phpmailer/phpmailer
```

Atau download manual dari: https://github.com/PHPMailer/PHPMailer

### Opsi 2: Setup Local Mail Server
1. Install sendmail/postfix di server
2. Konfigurasi php.ini

### Opsi 3: Untuk Testing (Windows - XAMPP)
1. Install Mercury Mail
2. Atau gunakan fake SMTP seperti Mailtrap.io

## Testing Email

Untuk test apakah email berfungsi, buat file `test_email.php`:

```php
<?php
$to = "samnurullah53@gmail.com";
$subject = "Test Email BWJ";
$message = "<h1>Test Email Berhasil!</h1><p>Konfigurasi email sudah benar.</p>";
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: BWJ <noreply@bwj-delivery.com>" . "\r\n";

if(mail($to, $subject, $message, $headers)) {
    echo "Email berhasil dikirim!";
} else {
    echo "Gagal mengirim email. Cek konfigurasi SMTP.";
}
?>
```

## Catatan Penting:

1. **Update Database Dulu**: Jalankan script SQL sebelum test fitur email
2. **SMTP Setup**: Email tidak akan terkirim tanpa konfigurasi SMTP yang benar
3. **Production**: Gunakan email service seperti SendGrid, AWS SES, atau Mailgun untuk production
4. **Spam**: Email mungkin masuk folder spam, cek folder tersebut

## Fitur yang Sudah Ditambahkan:

✅ Field email di form pemesanan
✅ Tombol +/- quantity tangki dengan icon yang jelas
✅ Email notifikasi ke admin saat pesanan baru
✅ Email konfirmasi ke pelanggan saat pesanan dibuat
✅ Email update ke pelanggan saat admin ubah status
✅ Template email HTML yang profesional
✅ Info lengkap dalam setiap email

## Troubleshooting:

**Email tidak terkirim?**
- Cek error log PHP
- Pastikan SMTP sudah dikonfigurasi
- Test dengan script test_email.php
- Gunakan layanan email service untuk production

**Email masuk spam?**
- Normal untuk development
- Di production, gunakan SPF, DKIM, DMARC
- Gunakan dedicated email service

**Database error?**
- Pastikan sudah jalankan update_database.sql
- Cek apakah kolom email_pelanggan sudah ada di tabel pesanan
