<?php
session_start();
// CEK LOGIN
if (!isset($_SESSION['sudah_login'])) {
    header("Location: login.php");
    exit();
}
// LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

require 'config/database.php';
require 'config/email.php';

// UPDATE DATA
if (isset($_POST['update_order'])) {
    $id = $_POST['id'];
    $supir = $_POST['supir_id'] ? "'".$_POST['supir_id']."'" : "NULL";
    $status = $_POST['status'];
    // Gabung Estimasi
    $est_gabung = "NULL";
    if(!empty($_POST['est_tgl']) && !empty($_POST['est_jam'])) {
        $est_gabung = "'".$_POST['est_tgl']." ".$_POST['est_jam'].":00'";
    }
    
    // Update pesanan
    mysqli_query($conn, "UPDATE pesanan SET supir_id=$supir, status='$status', estimasi_sampai=$est_gabung WHERE id=$id");
    
    // Ambil data pesanan untuk email
    $order_data = mysqli_query($conn, "SELECT p.*, s.nama_supir FROM pesanan p LEFT JOIN supir s ON p.supir_id = s.id WHERE p.id = $id");
    $order = mysqli_fetch_assoc($order_data);
    
    // Kirim email ke pelanggan jika ada email
    if($order && !empty($order['email_pelanggan'])) {
        $emailData = [
            'id' => $id,
            'status' => $status,
            'jumlah' => $order['jumlah_tangki'],
            'supir' => $order['nama_supir'],
            'estimasi' => $order['estimasi_sampai'] ? date('d F Y - H:i', strtotime($order['estimasi_sampai'])) . ' WIB' : ''
        ];
        
        // Suppress error untuk development
        @sendEmail(
            $order['email_pelanggan'],
            'Update Status Pesanan BWJ #' . $id,
            emailTemplateCustomerStatusUpdate($emailData)
        );
    }
}

// HAPUS DATA
if (isset($_GET['del'])) {
    mysqli_query($conn, "DELETE FROM pesanan WHERE id=" . $_GET['del']);
    echo "<script>window.location='dashboard.php?tab=selesai';</script>";
}

// LOAD DATA
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'antrean';
$filter = "p.status = 'pending'";
if ($tab == 'proses')  $filter = "p.status = 'diproses'";
if ($tab == 'selesai') $filter = "p.status IN ('selesai', 'batal')";

$orders = mysqli_query($conn, "SELECT p.*, s.nama_supir FROM pesanan p LEFT JOIN supir s ON p.supir_id = s.id WHERE $filter ORDER BY tgl_request ASC, jam_request ASC");
$drivers = mysqli_query($conn, "SELECT * FROM supir");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - BWJ Water Delivery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
        .tab-active { background: white; color: #1e40af; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .tab-inactive { color: rgba(255, 255, 255, 0.7); }
        .card-hover { transition: all 0.2s; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen font-sans pb-24">
    
    <!-- Header Sticky -->
    <div class="sticky top-0 z-50 backdrop-blur-lg bg-white/95 shadow-md">
        <div class="max-w-2xl mx-auto">
            <!-- Top Bar -->
            <div class="flex justify-between items-center px-4 py-3 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center shadow-lg">
                        <span class="text-white font-black text-lg">B</span>
                    </div>
                    <div>
                        <h1 class="font-black text-gray-800 text-sm">ADMIN PANEL</h1>
                        <p class="text-xs text-gray-500">BWJ Water Delivery</p>
                    </div>
                </div>
                <a href="?logout=true" class="bg-red-500 hover:bg-red-600 text-white text-xs px-4 py-2 rounded-lg font-bold shadow-sm transition active:scale-95 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Keluar
                </a>
            </div>
            
            <!-- Tab Navigation -->
            <div class="px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-500">
                <div class="flex gap-2">
                    <a href="?tab=antrean" class="flex-1 text-center py-3 px-3 rounded-xl text-xs font-bold transition <?php echo $tab=='antrean'?'tab-active':'tab-inactive hover:bg-white/10'; ?>">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>ANTREAN</span>
                        </div>
                    </a>
                    <a href="?tab=proses" class="flex-1 text-center py-3 px-3 rounded-xl text-xs font-bold transition <?php echo $tab=='proses'?'tab-active':'tab-inactive hover:bg-white/10'; ?>">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <span>PROSES</span>
                        </div>
                    </a>
                    <a href="?tab=selesai" class="flex-1 text-center py-3 px-3 rounded-xl text-xs font-bold transition <?php echo $tab=='selesai'?'tab-active':'tab-inactive hover:bg-white/10'; ?>">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>RIWAYAT</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Area -->
    <div class="max-w-2xl mx-auto px-4 py-5 space-y-4">
        <?php if(mysqli_num_rows($orders) == 0): ?>
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-200">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <p class="text-gray-500 font-semibold">Tidak ada data</p>
            </div>
        <?php else: ?>
            <?php while($row = mysqli_fetch_assoc($orders)): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden card-hover">
                    <!-- Card Header -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center shadow">
                                <span class="text-white font-black text-sm">#<?php echo $row['id']; ?></span>
                            </div>
                            <div>
                                <p class="font-black text-gray-800"><?php echo $row['nama_pelanggan']; ?></p>
                                <?php if($row['nama_instansi']): ?>
                                    <p class="text-xs text-gray-500 font-medium"><?php echo $row['nama_instansi']; ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if($tab == 'selesai'): ?>
                            <a href="?del=<?php echo $row['id']; ?>&tab=selesai" onclick="return confirm('Yakin hapus pesanan ini?')" class="text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </a>
                        <?php else: ?>
                            <span class="text-xs font-black uppercase px-3 py-1.5 rounded-lg <?php echo $row['status']=='pending'?'bg-orange-100 text-orange-600':'bg-blue-100 text-blue-600'; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 space-y-4">
                        <!-- Info Grid -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-blue-50 rounded-xl p-3 text-center">
                                <p class="text-xs text-blue-600 font-bold mb-1">TANGKI</p>
                                <p class="text-2xl font-black text-blue-600"><?php echo $row['jumlah_tangki']; ?></p>
                            </div>
                            <div class="bg-purple-50 rounded-xl p-3 text-center">
                                <p class="text-xs text-purple-600 font-bold mb-1">TANGGAL</p>
                                <p class="text-sm font-bold text-gray-800"><?php echo date('d/m/y', strtotime($row['tgl_request'])); ?></p>
                            </div>
                            <div class="bg-green-50 rounded-xl p-3 text-center">
                                <p class="text-xs text-green-600 font-bold mb-1">JAM</p>
                                <p class="text-sm font-black text-gray-800"><?php echo date('H:i', strtotime($row['jam_request'])); ?></p>
                            </div>
                        </div>

                        <?php if($row['butuh_surat_jalan'] == 'ya'): ?>
                            <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span class="text-xs font-bold text-purple-700">Perlu Surat Jalan</span>
                            </div>
                        <?php endif; ?>

                        <?php if($tab != 'selesai'): ?>
                        <!-- Form Update -->
                        <form method="POST" class="bg-gray-50 rounded-xl p-4 space-y-3 border border-gray-200">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            
                            <div>
                                <label class="text-xs font-bold text-gray-600 block mb-2">PILIH SUPIR</label>
                                <select name="supir_id" class="w-full p-3 text-sm font-semibold border-2 border-gray-200 rounded-xl bg-white focus:border-blue-500 focus:outline-none transition">
                                    <option value="">-- Pilih Supir --</option>
                                    <?php mysqli_data_seek($drivers, 0); while($d = mysqli_fetch_assoc($drivers)): ?>
                                        <option value="<?php echo $d['id']; ?>" <?php echo $row['supir_id']==$d['id']?'selected':''; ?>>
                                            <?php echo $d['nama_supir']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div>
                                <label class="text-xs font-bold text-gray-600 block mb-2">ESTIMASI SAMPAI</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="date" name="est_tgl" value="<?php echo $row['estimasi_sampai']?date('Y-m-d',strtotime($row['estimasi_sampai'])):date('Y-m-d'); ?>" class="w-full p-3 text-sm font-medium border-2 border-gray-200 rounded-xl bg-white focus:border-blue-500 focus:outline-none transition">
                                    <select name="est_jam" class="w-full p-3 text-sm font-semibold border-2 border-gray-200 rounded-xl bg-white focus:border-blue-500 focus:outline-none transition">
                                        <option value="">-- Jam --</option>
                                        <?php for($i=0;$i<24;$i++){ 
                                            $j=str_pad($i,2,"0",STR_PAD_LEFT).":00"; 
                                            $sel=($row['estimasi_sampai']&&date('H:i:s',strtotime($row['estimasi_sampai']))==$j.":00")?'selected':''; 
                                            echo "<option value='$j' $sel>$j WIB</option>"; 
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="flex gap-2 pt-2">
                                <select name="status" class="flex-1 p-3 text-sm font-bold border-2 border-gray-200 rounded-xl bg-white text-gray-800 focus:border-blue-500 focus:outline-none transition">
                                    <option value="pending" <?php echo $row['status']=='pending'?'selected':''; ?>>⏳ PENDING</option>
                                    <option value="diproses" <?php echo $row['status']=='diproses'?'selected':''; ?>>🚚 DI JALAN</option>
                                    <option value="selesai" <?php echo $row['status']=='selesai'?'selected':''; ?>>✅ SELESAI</option>
                                    <option value="batal" <?php echo $row['status']=='batal'?'selected':''; ?>>❌ BATAL</option>
                                </select>
                                <button name="update_order" class="gradient-bg text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg hover:shadow-xl transition active:scale-95">
                                    SIMPAN
                                </button>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</body>
</html>