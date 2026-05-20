<?php
require 'config/database.php';
require 'config/email.php';
$sukses = false; $id_pesanan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $email_pelanggan = mysqli_real_escape_string($conn, $_POST['email_pelanggan']);
    $nama_instansi  = mysqli_real_escape_string($conn, $_POST['nama_instansi']);
    $surat_jalan    = $_POST['surat_jalan'];
    $jumlah_tangki  = (int) $_POST['jumlah_tangki'];
    $tgl_request    = $_POST['tgl_request'];
    $jam_request    = $_POST['jam_request'];

    $query = "INSERT INTO pesanan (nama_pelanggan, email_pelanggan, nama_instansi, butuh_surat_jalan, jumlah_tangki, tgl_request, jam_request, status) 
              VALUES ('$nama_pelanggan', '$email_pelanggan', '$nama_instansi', '$surat_jalan', '$jumlah_tangki', '$tgl_request', '$jam_request', 'pending')";

    if (mysqli_query($conn, $query)) {
        $sukses = true;
        $id_pesanan = mysqli_insert_id($conn);
        
        // Data untuk email
        $emailData = [
            'id' => $id_pesanan,
            'nama' => $nama_pelanggan,
            'email' => $email_pelanggan,
            'instansi' => $nama_instansi,
            'jumlah' => $jumlah_tangki,
            'surat_jalan' => $surat_jalan,
            'tanggal' => date('d F Y', strtotime($tgl_request)),
            'jam' => $jam_request
        ];
        
        // Kirim email ke admin (suppress error untuk development)
        @sendEmail(
            'samnurullah53@gmail.com',
            'Pesanan Baru BWJ #' . $id_pesanan,
            emailTemplateAdminNewOrder($emailData)
        );
        
        // Kirim email ke pelanggan (suppress error untuk development)
        @sendEmail(
            $email_pelanggan,
            'Pesanan Anda Diterima - BWJ #' . $id_pesanan,
            emailTemplateCustomerConfirmation($emailData)
        );
    } else {
        echo "Error: " . mysqli_error($conn); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - BWJ Water Delivery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
        .checkmark { animation: checkmark 0.8s ease-in-out; }
        @keyframes checkmark {
            0% { transform: scale(0) rotate(0deg); opacity: 0; }
            50% { transform: scale(1.2) rotate(180deg); opacity: 1; }
            100% { transform: scale(1) rotate(360deg); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-blue-50 min-h-screen flex items-center justify-center p-4 font-sans">
    
    <?php if($sukses): ?>
        <div class="w-full max-w-md">
            <!-- Success Card -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <!-- Success Header -->
                <div class="gradient-bg px-6 py-10 text-center relative">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 left-0 w-32 h-32 bg-white rounded-full -translate-x-16 -translate-y-16"></div>
                        <div class="absolute bottom-0 right-0 w-40 h-40 bg-white rounded-full translate-x-20 translate-y-20"></div>
                    </div>
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 checkmark">
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-black text-white mb-2">Pesanan Berhasil!</h2>
                        <p class="text-blue-100 text-sm font-medium">Pesanan Anda telah kami terima</p>
                    </div>
                </div>

                <!-- Order ID Section -->
                <div class="p-8">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl p-6 mb-6">
                        <p class="text-xs text-blue-600 font-bold mb-2 text-center">NOMOR PESANAN ANDA</p>
                        <div class="text-center mb-3">
                            <span class="text-6xl font-black text-blue-600">#<?php echo $id_pesanan; ?></span>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-xl p-3">
                            <p class="text-center text-xs font-bold text-red-600 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Simpan nomor ini untuk melacak pesanan
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        <a href="track.php?search_id=<?php echo $id_pesanan; ?>" class="block w-full gradient-bg hover:shadow-xl text-white font-bold py-4 rounded-2xl text-center shadow-lg transition active:scale-98">
                            <div class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span>Lacak Pesanan Saya</span>
                            </div>
                        </a>
                        
                        <a href="index.php" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3.5 rounded-2xl text-center transition">
                            <div class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                <span>Kembali ke Beranda</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Footer -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">Admin akan segera memproses pesanan Anda</p>
            </div>
        </div>
    <?php else: ?>
        <!-- Error State -->
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8 text-center">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-2">Terjadi Kesalahan</h2>
            <p class="text-gray-500 text-sm mb-6">Pesanan gagal diproses, silakan coba lagi</p>
            <a href="index.php" class="inline-block gradient-bg text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition">
                Kembali ke Beranda
            </a>
        </div>
    <?php endif; ?>

</body>
</html>