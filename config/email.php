<?php
// File: config/email.php
// Konfigurasi email untuk BWJ Water Delivery

// PILIH SALAH SATU METHOD DI BAWAH INI:
// Method 1: Pakai PHPMailer (Email benar-benar terkirim) - Uncomment jika sudah install PHPMailer
// Method 2: Pakai mail() PHP (Untuk development, email tidak terkirim) - Aktif sekarang

// ============================================================================
// METHOD 1: PHPMailer dengan Gmail SMTP (PRODUCTION - Email Terkirim)
// ============================================================================
// Uncomment (hapus //) bagian ini setelah install PHPMailer


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Jika pakai Composer (comment baris ini karena pakai manual)
// require __DIR__ . '/../vendor/autoload.php';

// Manual download (AKTIF - PHPMailer sudah di folder PHPMailer/)
require __DIR__ . '/../PHPMailer/src/Exception.php';
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';

function sendEmail($to, $subject, $message) {
    $mail = new PHPMailer(true);
    
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'samnurullah53@gmail.com';  // Email Gmail Anda
        $mail->Password   = 'fkvf rbrq hjbw oick';       // App Password dari Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Email Settings
        $mail->setFrom('samnurullah53@gmail.com', 'BWJ Water Delivery');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->CharSet = 'UTF-8';
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email Error: {$mail->ErrorInfo}");
        return false;
    }
}

/*
// ============================================================================
// METHOD 2: PHP mail() Function (DEVELOPMENT - Email Tidak Terkirim)
// ============================================================================
// Comment bagian ini jika sudah pakai PHPMailer di atas
*/
// function sendEmail($to, $subject, $message) {
//     $headers = "MIME-Version: 1.0" . "\r\n";
//     $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
//     $headers .= "From: BWJ Water Delivery <noreply@bwj-delivery.com>" . "\r\n";
    
//     return mail($to, $subject, $message, $headers);
// }



// Template Email untuk Admin - Pesanan Baru
function emailTemplateAdminNewOrder($data) {
    return "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
            .info-box { background: white; padding: 15px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #3b82f6; }
            .label { color: #6b7280; font-size: 12px; font-weight: bold; text-transform: uppercase; }
            .value { color: #111827; font-size: 16px; font-weight: bold; margin-top: 5px; }
            .footer { text-align: center; margin-top: 20px; color: #6b7280; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1 style='margin: 0; font-size: 24px;'>Pesanan Baru Masuk!</h1>
                <p style='margin: 10px 0 0 0; opacity: 0.9;'>BWJ Water Delivery</p>
            </div>
            <div class='content'>
                <div class='info-box'>
                    <div class='label'>ID Pesanan</div>
                    <div class='value'>#{$data['id']}</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Nama Pelanggan</div>
                    <div class='value'>{$data['nama']}</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Email Pelanggan</div>
                    <div class='value'>{$data['email']}</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Nama Usaha/Instansi</div>
                    <div class='value'>" . ($data['instansi'] ? $data['instansi'] : '-') . "</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Jumlah Tangki</div>
                    <div class='value'>{$data['jumlah']} Tangki</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Surat Jalan</div>
                    <div class='value'>" . ($data['surat_jalan'] == 'ya' ? 'Ya, Diperlukan' : 'Tidak Perlu') . "</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Jadwal Pengiriman</div>
                    <div class='value'>{$data['tanggal']} - {$data['jam']} WIB</div>
                </div>
                <div class='footer'>
                    <p>Silakan segera proses pesanan ini melalui Dashboard Admin</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
}

// Template Email untuk Pelanggan - Konfirmasi Pesanan
function emailTemplateCustomerConfirmation($data) {
    return "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
            .success-icon { background: #10b981; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 30px; }
            .order-id { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border: 2px solid #3b82f6; padding: 20px; text-align: center; border-radius: 10px; margin: 20px 0; }
            .info-box { background: white; padding: 15px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #3b82f6; }
            .label { color: #6b7280; font-size: 12px; font-weight: bold; text-transform: uppercase; }
            .value { color: #111827; font-size: 16px; font-weight: bold; margin-top: 5px; }
            .alert { background: #fef3c7; border: 1px solid #fbbf24; padding: 15px; border-radius: 8px; margin: 15px 0; }
            .footer { text-align: center; margin-top: 20px; color: #6b7280; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <div class='success-icon'>✓</div>
                <h1 style='margin: 0; font-size: 24px;'>Pesanan Berhasil Dibuat!</h1>
                <p style='margin: 10px 0 0 0; opacity: 0.9;'>Terima kasih atas pesanan Anda</p>
            </div>
            <div class='content'>
                <div class='order-id'>
                    <div class='label'>Nomor Pesanan Anda</div>
                    <div style='font-size: 48px; font-weight: bold; color: #2563eb; margin: 10px 0;'>#{$data['id']}</div>
                </div>
                <div class='alert'>
                    <strong>⚠️ Penting:</strong> Simpan nomor pesanan ini untuk melacak status pengiriman Anda.
                </div>
                <h3 style='color: #1e40af; margin-top: 20px;'>Detail Pesanan:</h3>
                <div class='info-box'>
                    <div class='label'>Nama Pelanggan</div>
                    <div class='value'>{$data['nama']}</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Jumlah Tangki</div>
                    <div class='value'>{$data['jumlah']} Tangki</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Jadwal Pengiriman</div>
                    <div class='value'>{$data['tanggal']} - {$data['jam']} WIB</div>
                </div>
                <div class='info-box'>
                    <div class='label'>Status Saat Ini</div>
                    <div class='value' style='color: #f59e0b;'>⏳ Menunggu Konfirmasi Admin</div>
                </div>
                <div class='footer'>
                    <p><strong>BWJ Water Delivery</strong></p>
                    <p>Anda akan menerima email update saat status pesanan berubah.</p>
                    <p style='margin-top: 10px;'>Hubungi kami jika ada pertanyaan.</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
}

// Template Email untuk Pelanggan - Update Status
function emailTemplateCustomerStatusUpdate($data) {
    $status_config = [
        'pending' => ['label' => 'Menunggu Konfirmasi', 'color' => '#f59e0b', 'icon' => '⏳'],
        'diproses' => ['label' => 'Sedang Dalam Perjalanan', 'color' => '#3b82f6', 'icon' => '🚚'],
        'selesai' => ['label' => 'Selesai - Terkirim', 'color' => '#10b981', 'icon' => '✅'],
        'batal' => ['label' => 'Dibatalkan', 'color' => '#ef4444', 'icon' => '❌']
    ];
    
    $status = $status_config[$data['status']];
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
            .status-box { background: white; border: 3px solid {$status['color']}; padding: 20px; text-align: center; border-radius: 10px; margin: 20px 0; }
            .info-box { background: white; padding: 15px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #3b82f6; }
            .label { color: #6b7280; font-size: 12px; font-weight: bold; text-transform: uppercase; }
            .value { color: #111827; font-size: 16px; font-weight: bold; margin-top: 5px; }
            .footer { text-align: center; margin-top: 20px; color: #6b7280; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1 style='margin: 0; font-size: 24px;'>Status Pesanan Diperbarui</h1>
                <p style='margin: 10px 0 0 0; opacity: 0.9;'>BWJ Water Delivery</p>
            </div>
            <div class='content'>
                <div class='info-box'>
                    <div class='label'>Nomor Pesanan</div>
                    <div class='value'>#{$data['id']}</div>
                </div>
                <div class='status-box'>
                    <div style='font-size: 48px; margin-bottom: 10px;'>{$status['icon']}</div>
                    <div class='label'>Status Terbaru</div>
                    <div style='font-size: 24px; font-weight: bold; color: {$status['color']}; margin-top: 10px;'>{$status['label']}</div>
                </div>";
    
    if(!empty($data['supir'])) {
        $message .= "
                <div class='info-box'>
                    <div class='label'>Supir & Armada</div>
                    <div class='value'>{$data['supir']}</div>
                </div>";
    }
    
    if(!empty($data['estimasi'])) {
        $message .= "
                <div class='info-box'>
                    <div class='label'>Estimasi Tiba</div>
                    <div class='value'>{$data['estimasi']}</div>
                </div>";
    }
    
    $message .= "
                <div class='info-box'>
                    <div class='label'>Jumlah Pesanan</div>
                    <div class='value'>{$data['jumlah']} Tangki</div>
                </div>
                <div class='footer'>
                    <p><strong>BWJ Water Delivery</strong></p>
                    <p>Terima kasih atas kepercayaan Anda</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return $message;
}
?>
