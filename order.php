<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - BWJ Water Delivery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
        input:focus, select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .input-field { transition: all 0.2s; }
        .radio-card input:checked + div { border-color: #3b82f6; background-color: #eff6ff; }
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
                <h1 class="font-bold text-gray-800">Formulir Pemesanan</h1>
                <p class="text-xs text-gray-500">Isi data dengan lengkap</p>
            </div>
        </div>
    </div>

    <!-- Form Content -->
    <div class="max-w-md mx-auto p-4 pb-8">
        <form action="process.php" method="POST" class="space-y-5">
            
            <!-- Informasi Pelanggan -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h2 class="font-bold text-gray-800">Informasi Pelanggan</h2>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pelanggan" required class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-800 placeholder-gray-400" placeholder="Masukkan nama Anda">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email_pelanggan" required class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-800 placeholder-gray-400" placeholder="email@example.com">
                        <p class="text-xs text-gray-500 mt-1">Email untuk menerima notifikasi status pesanan</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Usaha/Instansi <span class="text-gray-400 text-xs font-normal">(Opsional)</span></label>
                        <input type="text" name="nama_instansi" class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-800 placeholder-gray-400" placeholder="Contoh: PT. ABC Indonesia">
                    </div>
                </div>
            </div>

            <!-- Detail Pesanan -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h2 class="font-bold text-gray-800">Detail Pesanan</h2>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Butuh Surat Jalan? <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="radio-card cursor-pointer">
                                <input type="radio" name="surat_jalan" value="tidak" checked class="hidden">
                                <div class="border-2 border-gray-200 rounded-xl p-3 text-center transition">
                                    <p class="font-semibold text-gray-800 text-sm">Tidak</p>
                                </div>
                            </label>
                            <label class="radio-card cursor-pointer">
                                <input type="radio" name="surat_jalan" value="ya" class="hidden">
                                <div class="border-2 border-gray-200 rounded-xl p-3 text-center transition">
                                    <p class="font-semibold text-gray-800 text-sm">Ya, Perlu</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Tangki <span class="text-red-500">*</span></label>
                        <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden bg-white">
                            <button type="button" onclick="kurangTangki()" class="px-6 py-4 bg-gray-100 hover:bg-gray-200 active:bg-gray-300 transition border-r-2 border-gray-200">
                                <span class="text-2xl font-bold text-gray-700">−</span>
                            </button>
                            <input type="number" id="jml" name="jumlah_tangki" value="1" min="1" readonly class="flex-1 p-3 text-center font-black text-3xl text-blue-600 bg-white border-none outline-none">
                            <button type="button" onclick="tambahTangki()" class="px-6 py-4 bg-gray-100 hover:bg-gray-200 active:bg-gray-300 transition border-l-2 border-gray-200">
                                <span class="text-2xl font-bold text-gray-700">+</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Pengiriman -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h2 class="font-bold text-gray-800">Jadwal Pengiriman</h2>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="tgl_request" required class="input-field w-full px-3 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-800 text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jam <span class="text-red-500">*</span></label>
                        <select name="jam_request" required class="input-field w-full px-3 py-3 border border-gray-200 rounded-xl bg-gray-50 font-semibold text-gray-800 text-sm">
                            <?php for($i=0; $i<24; $i++) { $j=str_pad($i,2,"0",STR_PAD_LEFT).":00"; echo "<option value='$j'>$j WIB</option>"; } ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full gradient-bg hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl shadow-lg transition active:scale-98">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Kirim Pesanan</span>
                </div>
            </button>
        </form>
    </div>

    <script>
        // Set tanggal hari ini sebagai default
        document.querySelector('input[type="date"]').valueAsDate = new Date();
        
        // Fungsi tambah jumlah tangki
        function tambahTangki() { 
            var el = document.getElementById('jml'); 
            var val = parseInt(el.value); 
            el.value = val + 1; 
        }
        
        // Fungsi kurang jumlah tangki
        function kurangTangki() { 
            var el = document.getElementById('jml'); 
            var val = parseInt(el.value); 
            if(val > 1) {
                el.value = val - 1; 
            }
        }
    </script>
</body>
</html>