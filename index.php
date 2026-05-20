<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BWJ Water Delivery - Layanan Air Tangki 24 Jam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
        .card-shadow { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        .btn-primary { transition: all 0.3s ease; }
        .btn-primary:active { transform: scale(0.98); }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-blue-50 min-h-screen font-sans">

    <!-- Header dengan Logo Admin -->
    <div class="sticky top-0 z-50 backdrop-blur-lg bg-white/80 border-b border-gray-200">
        <div class="max-w-md mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center">
                    <span class="text-white font-black text-sm">B</span>
                </div>
                <span class="font-bold text-gray-800 text-sm">BWJ Delivery</span>
            </div>
            <a href="login.php" class="flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-full transition text-gray-700 text-xs font-semibold">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                Admin
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-md mx-auto px-4 py-8">
        
        <!-- Hero Section -->
        <div class="bg-white card-shadow rounded-3xl overflow-hidden mb-6">
            <div class="gradient-bg px-6 py-12 text-center relative">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 left-0 w-32 h-32 bg-white rounded-full -translate-x-16 -translate-y-16"></div>
                    <div class="absolute bottom-0 right-0 w-40 h-40 bg-white rounded-full translate-x-20 translate-y-20"></div>
                </div>
                <div class="relative z-10">
                    <h1 class="text-5xl font-black text-white mb-2 tracking-tight">BWJ</h1>
                    <p class="text-blue-100 text-sm font-medium mb-6">Layanan Air Tangki Terpercaya</p>
                    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full border border-white/30">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-white text-xs font-semibold">BUKA 24 JAM NONSTOP</span>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="p-6 space-y-3">
                <a href="order.php" class="btn-primary block w-full gradient-bg hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl shadow-lg text-center group">
                    <div class="flex items-center justify-center gap-3">
                        <svg class="w-6 h-6 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="text-lg">Pesan Sekarang</span>
                    </div>
                </a>
                
                <a href="track.php" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3.5 px-6 rounded-2xl text-center transition">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span>Lacak Pesanan</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-4 text-center border border-gray-100">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-xs text-gray-500 font-medium mb-1">Waktu Respon</p>
                <p class="text-sm font-bold text-gray-800">Cepat & Tepat</p>
            </div>
            <div class="bg-white rounded-2xl p-4 text-center border border-gray-100">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-xs text-gray-500 font-medium mb-1">Kualitas Air</p>
                <p class="text-sm font-bold text-gray-800">Terjamin Bersih</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center pt-4">
            <p class="text-gray-400 text-xs font-medium">&copy; <?php echo date('Y'); ?> BWJ Water Delivery. All rights reserved.</p>
        </div>
    </div>

</body>
</html>