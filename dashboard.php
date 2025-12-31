<?php
session_start();
include 'koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username'];
$tim_akses = $_SESSION['tim_akses']; 

// --- AMBIL DATA ADMIN (FOLDER: lnd & AUTO-DETECT EKSTENSI) ---
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
$user_data = mysqli_fetch_assoc($query_user);

// 1. Logika Nama Admin
if (isset($user_data['nama_lengkap']) && $user_data['nama_lengkap'] != "") {
    $nama_admin = $user_data['nama_lengkap'];
} elseif (isset($user_data['nama']) && $user_data['nama'] != "") {
    $nama_admin = $user_data['nama'];
} else {
    $nama_admin = $username; 
}

// 2. Logika Foto Admin (Mendukung .JPEG, .JPG, .png dll)
$foto_db = (isset($user_data['foto'])) ? $user_data['foto'] : '';
$foto_admin = "lnd/default.jpg"; 

if ($foto_db != "") {
    if (file_exists("lnd/" . $foto_db)) {
        $foto_admin = "lnd/" . $foto_db;
    } else {
        $variasi_ext = ['.jpg', '.JPG', '.jpeg', '.JPEG', '.png', '.PNG'];
        foreach ($variasi_ext as $ext) {
            if (file_exists("lnd/" . $foto_db . $ext)) {
                $foto_admin = "lnd/" . $foto_db . $ext;
                break;
            }
        }
    }
}

// --- DATA VALIDASI DUPLIKAT (FITUR ASLI) ---
$all_records = [];
$check_sql = mysqli_query($conn, "SELECT id_promotor, minggu_ke, bulan FROM perankingan");
while($row = mysqli_fetch_assoc($check_sql)) {
    $all_records[] = $row['id_promotor'] . '-' . $row['minggu_ke'] . '-' . $row['bulan'];
}
$json_records = json_encode($all_records);

// --- LIST BULAN (FITUR ASLI) ---
$bulan_list = [];
$res_bln = mysqli_query($conn, "SELECT DISTINCT bulan FROM perankingan ORDER BY id_ranking DESC");
while($b = mysqli_fetch_assoc($res_bln)) { $bulan_list[] = $b['bulan']; }

$where_clause = ($tim_akses == 'all') ? "" : " WHERE p.tim_penempatan = '$tim_akses' ";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Zen Elite | Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(rgba(49, 48, 48, 0.91), rgba(0,0,0,0.95)), url('bambu.jpg') center/cover fixed; 
            color: white; min-height: 100vh;
            -webkit-tap-highlight-color: transparent;
        }
        .glass-panel { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .zen-input { background: #0a0a0a !important; border: 1px solid rgba(16, 185, 129, 0.4) !important; color: white !important; width: 100%; }
        
        .nav-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; transition: 0.3s; color: #94a3b8; }
        .nav-btn i { width: 20px; height: 20px; }
        .nav-btn span { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        .nav-btn.active { color: #10b981; }

        @media (min-width: 768px) {
            .nav-btn { flex-direction: row; justify-content: flex-start; gap: 12px; padding: 14px 20px; border-radius: 18px; }
            .nav-btn span { font-size: 11px; }
            .nav-btn.active { background: #10b981; color: white; }
        }

        .page-content { display: none; animation: fadeIn 0.3s ease-out; }
        .page-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        @media (max-width: 768px) {
            .res-table thead { display: none; }
            .res-table tr { display: block; margin-bottom: 1rem; background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 1.5rem; border: 1px solid rgba(255,255,255,0.1); }
            .res-table td { display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
            .res-table td:last-child { border: none; }
            .res-table td::before { content: attr(data-label); font-weight: 800; color: #10b981; font-size: 0.7rem; text-transform: uppercase; }
        }
    </style>
</head>
<body class="flex flex-col md:flex-row pb-24 md:pb-0">

<aside class="fixed bottom-0 left-0 right-0 z-50 glass-panel border-t border-white/10 md:relative md:w-72 md:h-screen md:border-r md:border-t-0 md:flex md:flex-col md:p-6 md:sticky md:top-0">
    <div class="hidden md:flex items-center gap-3 px-2 mb-8">
        <span class="font-black text-xl tracking-tighter uppercase">Learning & <span class="text-emerald-500">Development</span></span>
    </div>

    <div class="hidden md:flex flex-col items-center p-4 mb-6 rounded-3xl bg-white/5 border border-white/10">
        <div class="relative mb-3">
            <img src="<?php echo $foto_admin; ?>" class="w-20 h-20 rounded-2xl object-cover border-2 border-emerald-500">
            <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-500 border-4 border-[#0a0a0a] rounded-full"></div>
        </div>
        <div class="text-center">
            <p class="text-[9px] font-black text-emerald-500 uppercase tracking-widest mb-1 italic">Active Admin</p>
            <h4 class="font-bold text-sm truncate w-40 uppercase"><?php echo $nama_admin; ?></h4>
        </div>
    </div>

    <nav class="flex justify-around items-center p-3 md:flex-col md:gap-2 md:p-0 md:items-stretch">
        <button onclick="switchPage('dashboard')" id="nav-dashboard" class="nav-btn active">
            <i data-lucide="layout-grid"></i><span>Home</span>
        </button>
        <button onclick="switchPage('ranking')" id="nav-ranking" class="nav-btn">
            <i data-lucide="trophy"></i><span>Rank</span>
        </button>
        <button onclick="switchPage('input')" id="nav-input" class="nav-btn">
            <i data-lucide="plus-circle"></i><span>Input</span>
        </button>
        <a href="logout.php" class="nav-btn text-red-400 md:mt-auto">
            <i data-lucide="log-out"></i><span>Exit</span>
        </a>
    </nav>
</aside>

<main class="flex-grow p-5 md:p-12 max-w-7xl mx-auto w-full">

    <div class="flex md:hidden items-center justify-between mb-8 bg-white/5 p-4 rounded-2xl border border-white/10">
        <div class="flex items-center gap-3">
            <img src="<?php echo $foto_admin; ?>" class="w-12 h-12 rounded-xl object-cover border border-emerald-500">
            <div>
                <p class="text-[8px] font-bold text-emerald-500 uppercase">Welcome back,</p>
                <p class="text-xs font-black uppercase"><?php echo $nama_admin; ?></p>
            </div>
        </div>
        <i data-lucide="shield-check" class="text-emerald-500 w-5 h-5"></i>
    </div>

    <section id="page-dashboard" class="page-content active">
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-black uppercase italic">Active <span class="text-emerald-500">Promotors</span></h2>
            <p class="text-gray-500 text-xs mt-1">Daftar anggota tim aktif saat ini.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            <?php 
            $res_p = mysqli_query($conn, ($tim_akses == 'all') ? "SELECT * FROM promotor" : "SELECT * FROM promotor WHERE tim_penempatan = '$tim_akses'");
            while($p = mysqli_fetch_assoc($res_p)): 
                // Deteksi Foto Promotor di folder lnd
                $f_p = $p['foto'];
                $path_p = "uploads/default.jpg";
                if($f_p != "") {
                    if(file_exists("uploads/".$f_p)) $path_p = "uploads/".$f_p;
                    else {
                        foreach(['.jpg','.JPG','.jpeg','.JPEG'] as $e) {
                            if(file_exists("uploads/".$f_p.$e)) { $path_p = "uploads/".$f_p.$e; break; }
                        }
                    }
                }
            ?>
            <div class="glass-panel p-5 rounded-[2rem] flex items-center gap-4 border border-white/5">
                <div class="relative">
                    <img src="<?php echo $path_p; ?>" class="w-14 h-14 md:w-16 md:h-16 rounded-2xl object-cover border border-emerald-500/30">
                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-black rounded-full"></div>
                </div>
                <div>
                    <div class="font-black text-sm uppercase leading-tight"><?php echo $p['nama_promotor']; ?></div>
                    <div class="text-[9px] font-bold text-emerald-500 tracking-widest uppercase mt-1"><?php echo $p['tim_penempatan']; ?></div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section id="page-ranking" class="page-content">
        <div class="mb-6">
            <h2 class="text-2xl font-black uppercase italic mb-4">Leader<span class="text-emerald-500">board</span></h2>
            <div class="flex overflow-x-auto gap-2 no-scrollbar pb-2">
                <button onclick="showRank('final')" id="btn-final" class="bg-white/5 px-4 py-2 rounded-xl text-[10px] font-black uppercase whitespace-nowrap active border border-white/10">🏆 Overall</button>
                <button onclick="showRank('hk')" id="btn-hk" class="bg-white/5 px-4 py-2 rounded-xl text-[10px] font-black uppercase whitespace-nowrap border border-white/10">📅 HK</button>
                <button onclick="showRank('demo')" id="btn-demo" class="bg-white/5 px-4 py-2 rounded-xl text-[10px] font-black uppercase whitespace-nowrap border border-white/10">🎤 Demo</button>
                <button onclick="showRank('value')" id="btn-value" class="bg-white/5 px-4 py-2 rounded-xl text-[10px] font-black uppercase whitespace-nowrap border border-white/10">💰 Value</button>
                <button onclick="showRank('zona')" id="btn-zona" class="bg-emerald-500/10 text-emerald-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase whitespace-nowrap border border-emerald-500/20">📍 Filter</button>
            </div>
        </div>

        <div class="glass-panel rounded-[2rem] overflow-hidden border border-white/5">
            <div id="rank-final" class="rank-card">
                <table class="w-full res-table">
                    <thead class="bg-white/5 text-[10px] font-black text-emerald-500 uppercase">
                        <tr><th class="p-5 text-left">Rank</th><th class="text-left">Nama</th><th class="text-center">HK</th><th class="text-center">Demo</th><th class="text-center">Value</th><th class="p-5 text-right">PTS</th></tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 uppercase text-xs">
                        <?php
                        $sql_f = "SELECT p.nama_promotor, SUM(r.hk_jumlah) as t_hk, SUM(r.demo_jumlah) as t_demo, SUM(r.value_penjualan) as t_val, SUM(r.total_poin) as g_total,
                                  SUM(CASE WHEN r.hk_jumlah <= 0 THEN 0 WHEN r.hk_jumlah <= 2 THEN -1 WHEN r.hk_jumlah = 3 THEN 1 WHEN r.hk_jumlah = 4 THEN 2 WHEN r.hk_jumlah <= 6 THEN 3 ELSE 4 END) as s_hk,
                                  SUM(CASE WHEN r.demo_jumlah < 5 THEN -1 WHEN r.demo_jumlah = 5 THEN 1 WHEN r.demo_jumlah <= 10 THEN 2 WHEN r.demo_jumlah <= 13 THEN 3 ELSE 4 END) as s_demo,
                                  SUM(CASE WHEN r.value_penjualan <= 3000000 THEN -1 WHEN r.value_penjualan <= 10000000 THEN 1 WHEN r.value_penjualan <= 19999000 THEN 2 ELSE 3 END) as s_val
                                  FROM perankingan r JOIN promotor p ON r.id_promotor = p.id_promotor $where_clause GROUP BY r.id_promotor ORDER BY g_total DESC";
                        $res_f = mysqli_query($conn, $sql_f); $rk=1;
                        while($rf = mysqli_fetch_assoc($res_f)): ?>
                        <tr class="hover:bg-white/5">
                            <td data-label="Rank" class="p-5 font-black text-emerald-500 text-lg">#<?php echo $rk++; ?></td>
                            <td data-label="Nama" class="p-5 font-bold"><?php echo $rf['nama_promotor']; ?></td>
                            <td data-label="HK" class="text-center font-bold"><?php echo $rf['t_hk']; ?><br><span class="bg-emerald-500 text-black px-2 rounded-full text-[8px] font-black"><?php echo $rf['s_hk']; ?> PTS</span></td>
                            <td data-label="Demo" class="text-center font-bold"><?php echo $rf['t_demo']; ?><br><span class="bg-emerald-500 text-black px-2 rounded-full text-[8px] font-black"><?php echo $rf['s_demo']; ?> PTS</span></td>
                            <td data-label="Value" class="text-center font-bold"><?php echo number_format($rf['t_val'],0,',','.'); ?><br><span class="bg-emerald-500 text-black px-2 rounded-full text-[8px] font-black"><?php echo $rf['s_val']; ?> PTS</span></td>
                            <td data-label="Total" class="p-5 text-right font-black text-xl text-emerald-400"><?php echo $rf['g_total']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <div id="rank-hk" class="rank-card hidden">
                <table class="w-full res-table uppercase text-xs">
                    <thead class="bg-white/5 text-[10px] text-emerald-500 font-black"><tr><th class="p-5 text-left">Rank</th><th>Nama</th><th class="text-right">Ach</th><th class="p-5 text-right">PTS</th></tr></thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $res_h = mysqli_query($conn, "SELECT p.nama_promotor, SUM(r.hk_jumlah) as ach, SUM(CASE WHEN r.hk_jumlah <= 0 THEN 0 WHEN r.hk_jumlah <= 2 THEN -1 WHEN r.hk_jumlah = 3 THEN 1 WHEN r.hk_jumlah = 4 THEN 2 WHEN r.hk_jumlah <= 6 THEN 3 ELSE 4 END) as pts FROM perankingan r JOIN promotor p ON r.id_promotor = p.id_promotor $where_clause GROUP BY r.id_promotor ORDER BY ach DESC"); $rk=1;
                        while($rh = mysqli_fetch_assoc($res_h)): ?>
                        <tr><td data-label="Rank" class="p-5 font-black text-emerald-500">#<?php echo $rk++; ?></td><td data-label="Nama" class="p-5 font-bold"><?php echo $rh['nama_promotor']; ?></td><td data-label="Ach" class="text-right font-black"><?php echo $rh['ach']; ?></td><td data-label="PTS" class="p-5 text-right"><span class="bg-emerald-600 px-3 py-1 rounded-lg text-[10px] font-black"><?php echo $rh['pts']; ?> PTS</span></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div id="rank-demo" class="rank-card hidden">
                <table class="w-full res-table uppercase text-xs">
                    <thead class="bg-white/5 text-[10px] text-emerald-500 font-black"><tr><th class="p-5 text-left">Rank</th><th>Nama</th><th class="text-right">Ach</th><th class="p-5 text-right">PTS</th></tr></thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $res_d = mysqli_query($conn, "SELECT p.nama_promotor, SUM(r.demo_jumlah) as ach, SUM(CASE WHEN r.demo_jumlah < 5 THEN -1 WHEN r.demo_jumlah = 5 THEN 1 WHEN r.demo_jumlah <= 10 THEN 2 WHEN r.demo_jumlah <= 13 THEN 3 ELSE 4 END) as pts FROM perankingan r JOIN promotor p ON r.id_promotor = p.id_promotor $where_clause GROUP BY r.id_promotor ORDER BY ach DESC"); $rk=1;
                        while($rd = mysqli_fetch_assoc($res_d)): ?>
                        <tr><td data-label="Rank" class="p-5 font-black text-emerald-500">#<?php echo $rk++; ?></td><td data-label="Nama" class="p-5 font-bold"><?php echo $rd['nama_promotor']; ?></td><td data-label="Ach" class="text-right font-black"><?php echo $rd['ach']; ?></td><td data-label="PTS" class="p-5 text-right"><span class="bg-emerald-600 px-3 py-1 rounded-lg text-[10px] font-black"><?php echo $rd['pts']; ?> PTS</span></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div id="rank-value" class="rank-card hidden">
                <table class="w-full res-table uppercase text-xs">
                    <thead class="bg-white/5 text-[10px] text-emerald-500 font-black"><tr><th class="p-5 text-left">Rank</th><th>Nama</th><th class="text-right">Ach</th><th class="p-5 text-right">PTS</th></tr></thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $res_v = mysqli_query($conn, "SELECT p.nama_promotor, SUM(r.value_penjualan) as ach, SUM(CASE WHEN r.value_penjualan <= 3000000 THEN -1 WHEN r.value_penjualan <= 10000000 THEN 1 WHEN r.value_penjualan <= 19999000 THEN 2 ELSE 3 END) as pts FROM perankingan r JOIN promotor p ON r.id_promotor = p.id_promotor $where_clause GROUP BY r.id_promotor ORDER BY ach DESC"); $rk=1;
                        while($rv = mysqli_fetch_assoc($res_v)): ?>
                        <tr><td data-label="Rank" class="p-5 font-black text-emerald-500">#<?php echo $rk++; ?></td><td data-label="Nama" class="p-5 font-bold"><?php echo $rv['nama_promotor']; ?></td><td data-label="Ach" class="text-right font-black"><?php echo number_format($rv['ach'],0); ?></td><td data-label="PTS" class="p-5 text-right"><span class="bg-emerald-600 px-3 py-1 rounded-lg text-[10px] font-black"><?php echo $rv['pts']; ?> PTS</span></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div id="rank-zona" class="rank-card hidden p-5">
                <div class="flex flex-col gap-3 mb-6">
                    <select id="f_z" onchange="runFilter()" class="zen-input p-4 rounded-2xl text-xs uppercase font-bold"><option value="1">Zona 1</option><option value="2">Zona 2</option><option value="3">Zona 3</option><option value="4">Zona 4</option></select>
                    <select id="f_b" onchange="runFilter()" class="zen-input p-4 rounded-2xl text-xs uppercase font-bold"><?php foreach($bulan_list as $bln) echo "<option value='$bln'>$bln</option>"; ?></select>
                    <select id="f_m" onchange="runFilter()" class="zen-input p-4 rounded-2xl text-xs uppercase font-bold !text-emerald-400"><option value="all">Semua Metrik</option><option value="hk">HK Only</option><option value="demo">Demo Only</option><option value="value">Value Only</option></select>
                </div>
                <div id="z_content">
                    <?php foreach($bulan_list as $bln): for($z=1; $z<=4; $z++): ?>
                        <div class="z-item hidden" data-z="<?php echo $z; ?>" data-b="<?php echo $bln; ?>">
                            <table class="w-full res-table uppercase text-[10px]">
                                <thead class="bg-white/5 text-emerald-500 font-black italic"><tr><th>Rank</th><th>Nama</th><th class="c-hk">HK</th><th class="c-demo">Demo</th><th class="c-value">Value</th><th class="text-right">Total</th></tr></thead>
                                <tbody>
                                    <?php
                                    $sql_z = "SELECT p.nama_promotor, r.*, (CASE WHEN r.hk_jumlah <= 0 THEN 0 WHEN r.hk_jumlah <= 2 THEN -1 WHEN r.hk_jumlah = 3 THEN 1 WHEN r.hk_jumlah = 4 THEN 2 WHEN r.hk_jumlah <= 6 THEN 3 ELSE 4 END) as p_hk, (CASE WHEN r.demo_jumlah < 5 THEN -1 WHEN r.demo_jumlah = 5 THEN 1 WHEN r.demo_jumlah <= 10 THEN 2 WHEN r.demo_jumlah <= 13 THEN 3 ELSE 4 END) as p_demo, (CASE WHEN r.value_penjualan <= 3000000 THEN -1 WHEN r.value_penjualan <= 10000000 THEN 1 WHEN r.value_penjualan <= 19999000 THEN 2 ELSE 3 END) as p_val FROM perankingan r JOIN promotor p ON r.id_promotor = p.id_promotor WHERE r.minggu_ke = '$z' AND r.bulan = '$bln' " . (($tim_akses == 'all') ? "" : " AND p.tim_penempatan = '$tim_akses' ") . " ORDER BY r.total_poin DESC";
                                    $res_z = mysqli_query($conn, $sql_z); $rz=1;
                                    while($row = mysqli_fetch_assoc($res_z)): ?>
                                    <tr class="border-t border-white/5"><td data-label="Rank" class="p-4 font-black">#<?php echo $rz++; ?></td><td data-label="Nama" class="p-4 font-bold"><?php echo $row['nama_promotor']; ?></td><td data-label="HK" class="p-4 c-hk"><?php echo $row['hk_jumlah']; ?><br><span class="text-[8px] bg-emerald-500 text-black px-1 rounded font-black"><?php echo $row['p_hk']; ?> PTS</span></td><td data-label="Demo" class="p-4 c-demo"><?php echo $row['demo_jumlah']; ?><br><span class="text-[8px] bg-emerald-500 text-black px-1 rounded font-black"><?php echo $row['p_demo']; ?> PTS</span></td><td data-label="Value" class="p-4 c-value"><?php echo number_format($row['value_penjualan'],0); ?><br><span class="text-[8px] bg-emerald-500 text-black px-1 rounded font-black"><?php echo $row['p_val']; ?> PTS</span></td><td data-label="Total" class="p-4 text-right font-black text-emerald-400"><?php echo $row['total_poin']; ?></td></tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endfor; endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section id="page-input" class="page-content">
        <div class="max-w-xl mx-auto glass-panel p-6 md:p-10 rounded-[2.5rem] border-t-4 border-emerald-500 shadow-2xl mb-10">
            <h3 class="text-xl font-black uppercase mb-6 italic text-center">New Performance <span class="text-emerald-500">Report</span></h3>
            <form action="simpan_ranking.php" method="POST" onsubmit="return validasi()" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1"><label class="text-[10px] font-bold text-emerald-500 ml-2 uppercase">Bulan</label><input type="month" name="bulan_raw" id="in_b" class="zen-input p-4 rounded-xl font-bold" required></div>
                    <div class="space-y-1"><label class="text-[10px] font-bold text-emerald-500 ml-2 uppercase">Zona</label><select name="minggu_ke" id="in_z" class="zen-input p-4 rounded-xl font-bold" required><option value="1">ZONA 1</option><option value="2">ZONA 2</option><option value="3">ZONA 3</option><option value="4">ZONA 4</option></select></div>
                </div>
                <div class="space-y-1"><label class="text-[10px] font-bold text-emerald-500 ml-2 uppercase">Promotor</label><select name="id_promotor" id="in_id" class="zen-input p-4 rounded-xl font-bold" required><option value="">-- PILIH NAMA --</option><?php $res_o = mysqli_query($conn, ($tim_akses == 'all') ? "SELECT * FROM promotor" : "SELECT * FROM promotor WHERE tim_penempatan = '$tim_akses'"); while($o = mysqli_fetch_assoc($res_o)) echo "<option value='{$o['id_promotor']}'>{$o['nama_promotor']}</option>"; ?></select></div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1"><label class="text-[10px] font-bold text-emerald-500 ml-2 uppercase">HK (Max 7)</label><input type="number" name="hk_jumlah" class="zen-input p-4 rounded-xl font-bold" placeholder="0" required oninput="limitHK(this)"></div>
                    <div class="space-y-1"><label class="text-[10px] font-bold text-emerald-500 ml-2 uppercase">Demo</label><input type="number" name="demo_jumlah" class="zen-input p-4 rounded-xl font-bold" placeholder="0" required></div>
                </div>
                <div class="space-y-1"><label class="text-[10px] font-bold text-emerald-500 ml-2 uppercase">Value Penjualan</label>
                    <div class="relative"><span class="absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500 font-black">Rp</span><input type="text" id="in_val_show" class="zen-input p-4 pl-12 rounded-xl text-lg font-black text-emerald-400" placeholder="0" oninput="formatRp(this)" required></div>
                    <input type="hidden" name="value_penjualan" id="in_val_real">
                </div>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 p-4 rounded-xl font-black uppercase tracking-widest transition-all shadow-lg shadow-emerald-600/20">Send Data</button>
            </form>
        </div>
    </section>

</main>

<script>
    lucide.createIcons();

    function switchPage(p) {
        document.querySelectorAll('.page-content').forEach(el => el.classList.remove('active'));
        document.getElementById('page-'+p).classList.add('active');
        document.querySelectorAll('.nav-btn').forEach(el => el.classList.remove('active'));
        const nav = document.getElementById('nav-'+p);
        if(nav) nav.classList.add('active');
        localStorage.setItem('zenP', p);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function showRank(t) {
        document.querySelectorAll('.rank-card').forEach(c => c.classList.add('hidden'));
        const target = document.getElementById('rank-'+t);
        if(target) target.classList.remove('hidden');
        document.querySelectorAll('#page-ranking button').forEach(b => {
            b.classList.remove('bg-emerald-500', 'text-black');
            b.classList.add('bg-white/5');
        });
        const activeBtn = document.getElementById('btn-'+t);
        if(activeBtn) {
            activeBtn.classList.add('bg-emerald-500', 'text-black');
            activeBtn.classList.remove('bg-white/5');
        }
        if(t === 'zona') runFilter();
    }

    function runFilter() {
        const z = document.getElementById('f_z').value;
        const b = document.getElementById('f_b').value;
        const m = document.getElementById('f_m').value;
        document.querySelectorAll('.z-item').forEach(w => w.classList.add('hidden'));
        const target = document.querySelector(`.z-item[data-z="${z}"][data-b="${b}"]`);
        if(target) {
            target.classList.remove('hidden');
            target.querySelectorAll('.c-hk').forEach(e => e.style.display = (m==='all'||m==='hk')?'':'none');
            target.querySelectorAll('.c-demo').forEach(e => e.style.display = (m==='all'||m==='demo')?'':'none');
            target.querySelectorAll('.c-value').forEach(e => e.style.display = (m==='all'||m==='value')?'':'none');
        }
    }

    function formatRp(el) {
        let v = el.value.replace(/[^0-9]/g, '');
        document.getElementById('in_val_real').value = v;
        el.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function limitHK(el) {
        if(el.value > 7) el.value = 7;
        if(el.value < 0 && el.value !== '') el.value = 0;
    }

    const records = <?php echo $json_records; ?>;
    function validasi() {
        const id = document.getElementById('in_id').value;
        const z = document.getElementById('in_z').value;
        const bRaw = document.getElementById('in_b').value;
        if(!bRaw) return false;
        const listB = {'01':'Januari','02':'Februari','03':'Maret','04':'April','05':'Mei','06':'Juni','07':'Juli','08':'Agustus','09':'September','10':'Oktober','11':'November','12':'Desember'};
        const key = id + '-' + z + '-' + listB[bRaw.split('-')[1]];
        if(records.includes(key)) {
            Swal.fire({ title: 'Duplikat!', text: 'Data periode ini sudah ada.', icon: 'error', background: '#0a0a0a', color: '#fff' });
            return false;
        }
        return true;
    }

    window.onload = () => {
        switchPage(localStorage.getItem('zenP') || 'dashboard');
    };
</script>
</body>
</html>