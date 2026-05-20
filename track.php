<?php
require 'config/database.php';
$data = null;
if (isset($_GET['search_id'])) {
    $id = (int) $_GET['search_id'];
    $q = mysqli_query($conn, "SELECT p.*, s.nama_supir, s.plat_nomor FROM pesanan p LEFT JOIN supir s ON p.supir_id = s.id WHERE p.id = $id");
    if(mysqli_num_rows($q) > 0) $data = mysqli_fetch_assoc($q);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan - BWJ Water Delivery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
        .status-pending { background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%); }
        .status-diproses { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
        .status-selesai { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .status-batal { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-blue-50 min-h-screen font-sans">
    
    <!-- Header -->
    <div class="sticky top-0 z-50 backdrop-blur-lg bg-white/90 border-b border-gray-200 shadow-sm">
        <div class="max-w-md mx-auto px-4 py-3 flex items-center gap-3">
            <a href="index.php" class="text-gray-600 hover:text-gray-800 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="font-bold text-gray-800">Lacak Pesanan</h1>
                <p class="text-xs text-gray-500">Cek status pengiriman Anda</p>
            </div>
        </div>
    </div>

    <div class="max-w-md mx-auto p-4 pb-8">
        
        <!-- Search Box -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
            <form class="flex gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                    </svg>
                    <input type="number" name="search_id" placeholder="Masukkan ID Pesanan" value="<?php echo isset($_GET['search_id']) ? $_GET['search_id'] : ''; ?>" class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:outline-none transition text-gray-800 font-semibold" required>
                </div>
                <button class="gradient-bg text-white px-6 rounded-xl font-bold shadow-lg hover:shadow-xl transition active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </form>
        </div>

        <?php if($data): ?>
            <!-- Status Card -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100 mb-6">
                <div class="status-<?php echo $data['status']; ?> p-6 text-white text-center relative">
                    <div class="absolute inset-0 opacity-20">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full translate-x-16 -translate-y-16"></div>
                    </div>
                    <div class="relative z-10">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl mb-3">
                            <?php if($data['status'] == 'pending'): ?>
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            <?php elseif($data['status'] == 'diproses'): ?>
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            <?php elseif($data['status'] == 'selesai'): ?>
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            <?php else: ?>
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm font-medium opacity-90 mb-1">Status Pesanan</p>
                        <h2 class="text-3xl font-black uppercase tracking-wide">
                            <?php 
                            $status_label = [
                                'pending' => 'Menunggu',
                                'diproses' => 'Dalam Perjalanan',
                                'selesai' => 'Selesai',
                                'batal' => 'Dibatalkan'
                            ];
                            echo $status_label[$data['status']] ?? $data['status']; 
                            ?>
                        </h2>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <!-- ID Pesanan -->
                    <div class="text-center pb-5 border-b border-gray-100">
                        <p class="text-xs text-gray-500 font-semibold mb-1">ID PESANAN</p>
                        <p class="text-4xl font-black text-blue-600">#<?php echo $data['id']; ?></p>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 rounded-xl p-4">
                            <p class="text-xs text-blue-600 font-bold mb-1">TANGGAL PESAN</p>
                            <p class="text-sm font-bold text-gray-800"><?php echo date('d/m/Y', strtotime($data['tgl_request'])); ?></p>
                        </div>
                        <div class="bg-purple-50 rounded-xl p-4">
                            <p class="text-xs text-purple-600 font-bold mb-1">JAM PESAN</p>
                            <p class="text-sm font-bold text-gray-800"><?php echo date('H:i', strtotime($data['jam_request'])); ?> WIB</p>
                        </div>
                    </div>

                    <!-- Jumlah Tangki -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-5 text-center">
                        <p class="text-xs text-blue-600 font-bold mb-2">JUMLAH PESANAN</p>
                        <div class="flex items-center justify-center gap-2">
                            <span class="text-5xl font-black text-blue-600"><?php echo $data['jumlah_tangki']; ?></span>
                            <span class="text-lg font-bold text-blue-500">Tangki</span>
                        </div>
                    </div>

                    <!-- Supir Info -->
                    <div class="border-2 border-gray-100 rounded-xl p-4">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 font-semibold">SUPIR & ARMADA</p>
                                <p class="font-bold text-gray-800"><?php echo $data['nama_supir'] ? $data['nama_supir'] : 'Belum ditentukan'; ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Estimasi -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl p-5">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-xs text-green-700 font-bold">ESTIMASI SAMPAI</p>
                        </div>
                        <p class="text-2xl font-black text-green-600">
                            <?php echo $data['estimasi_sampai'] ? date('H:i', strtotime($data['estimasi_sampai'])) . ' WIB' : 'Belum ditentukan'; ?>
                        </p>
                        <?php if($data['estimasi_sampai']): ?>
                            <p class="text-sm text-green-700 font-semibold mt-1"><?php echo date('d F Y', strtotime($data['estimasi_sampai'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php elseif(isset($_GET['search_id'])): ?>
            <!-- Not Found -->
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Pesanan Tidak Ditemukan</h3>
                <p class="text-gray-500 text-sm">ID pesanan yang Anda masukkan tidak terdaftar dalam sistem</p>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Lacak Pesanan Anda</h3>
                <p class="text-gray-500 text-sm">Masukkan ID pesanan untuk melihat status pengiriman</p>
            </div>
        <?php endif; ?>

        <!-- Back Button -->
        <div class="text-center mt-6">
            <a href="index.php" class="inline-flex items-center gap-2 text-gray-500 hover:text-gray-700 font-semibold text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>