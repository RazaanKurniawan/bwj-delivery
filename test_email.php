<?php
// File test untuk memastikan email berfungsi
// Akses file ini di browser: http://localhost/bwj_delivery/test_email.php

require 'config/email.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test Email - BWJ</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f3f4f6; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: #1e40af; }
        .success { background: #d1fae5; border: 2px solid #10b981; padding: 15px; border-radius: 8px; color: #065f46; margin: 20px 0; }
        .error { background: #fee2e2; border: 2px solid #ef4444; padding: 15px; border-radius: 8px; color: #991b1b; margin: 20px 0; }
        .info { background: #dbeafe; border: 2px solid #3b82f6; padding: 15px; border-radius: 8px; color: #1e40af; margin: 20px 0; }
        button { background: #3b82f6; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px; }
        button:hover { background: #2563eb; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🧪 Test Email BWJ Water Delivery</h1>";

if(isset($_POST['test_email'])) {
    $test_email = $_POST['email'];
    
    echo "<div class='info'>📧 Mengirim test email ke: <strong>$test_email</strong></div>";
    
    // Test Email 1: Email Konfirmasi Pelanggan
    $testData1 = [
        'id' => '999',
        'nama' => 'Test User',
        'email' => $test_email,
        'instansi' => 'PT Test Company',
        'jumlah' => '5',
        'surat_jalan' => 'ya',
        'tanggal' => date('d F Y'),
        'jam' => '14:00'
    ];
    
    $result1 = sendEmail(
        $test_email,
        'TEST - Pesanan Anda Diterima - BWJ #999',
        emailTemplateCustomerConfirmation($testData1)
    );
    
    if($result1) {
        echo "<div class='success'>✅ Email konfirmasi pelanggan berhasil dikirim!</div>";
    } else {
        echo "<div class='error'>❌ Gagal mengirim email konfirmasi pelanggan</div>";
    }
    
    // Test Email 2: Email Update Status
    $testData2 = [
        'id' => '999',
        'status' => 'diproses',
        'jumlah' => '5',
        'supir' => 'Pak Budi',
        'estimasi' => date('d F Y - H:i') . ' WIB'
    ];
    
    $result2 = sendEmail(
        $test_email,
        'TEST - Update Status Pesanan BWJ #999',
        emailTemplateCustomerStatusUpdate($testData2)
    );
    
    if($result2) {
        echo "<div class='success'>✅ Email update status berhasil dikirim!</div>";
    } else {
        echo "<div class='error'>❌ Gagal mengirim email update status</div>";
    }
    
    // Test Email 3: Email ke Admin
    $result3 = sendEmail(
        $test_email,
        'TEST - Pesanan Baru BWJ #999',
        emailTemplateAdminNewOrder($testData1)
    );
    
    if($result3) {
        echo "<div class='success'>✅ Email notifikasi admin berhasil dikirim!</div>";
    } else {
        echo "<div class='error'>❌ Gagal mengirim email notifikasi admin</div>";
    }
    
    echo "<div class='info'><strong>⚠️ Catatan:</strong><br>
    - Cek inbox email Anda (mungkin masuk ke folder Spam)<br>
    - Jika tidak ada email masuk, berarti konfigurasi SMTP belum benar<br>
    - Untuk production, disarankan menggunakan PHPMailer dengan SMTP Gmail atau layanan email service</div>";
    
    echo "<hr><a href='test_email.php'><button type='button'>Test Lagi</button></a>";
    
} else {
    echo "
        <div class='info'>
            <strong>ℹ️ Cara Test:</strong><br>
            1. Masukkan email Anda di form bawah<br>
            2. Klik tombol 'Kirim Test Email'<br>
            3. Cek inbox email Anda (atau folder Spam)<br>
            4. Anda akan menerima 3 email test
        </div>
        
        <form method='POST'>
            <label style='display: block; margin: 20px 0 10px 0; font-weight: bold; color: #374151;'>Email Tujuan Test:</label>
            <input type='email' name='email' value='samnurullah53@gmail.com' required 
                   style='width: 100%; padding: 12px; border: 2px solid #d1d5db; border-radius: 8px; font-size: 16px;'>
            <br><br>
            <button type='submit' name='test_email'>📨 Kirim Test Email</button>
        </form>
        
        <hr style='margin: 30px 0;'>
        
        <div class='info'>
            <strong>🔧 Konfigurasi Email:</strong><br>
            - File konfigurasi: <code>config/email.php</code><br>
            - Saat ini menggunakan: PHP mail() function<br>
            - Untuk production: Edit config/email.php dan aktifkan PHPMailer dengan SMTP
        </div>";
}

echo "
    </div>
</body>
</html>";
?>
