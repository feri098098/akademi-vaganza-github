<?php
include 'koneksi.php';

// --- FITUR 1: AMBIL LIST TIM UNTUK FILTER ---
$q_tim = mysqli_query($conn, "SELECT DISTINCT tim_penempatan FROM promotor ORDER BY tim_penempatan ASC");
$list_tim = [];
while($t = mysqli_fetch_assoc($q_tim)) { $list_tim[] = $t['tim_penempatan']; }

// --- FITUR 2: QUERY MASTER & LOGIKA PERHITUNGAN POINT ---
$sql_master = "SELECT 
    p.id_promotor, p.nama_promotor, p.tim_penempatan, p.foto,
    SUM(r.hk_jumlah) as s_hk, SUM(r.demo_jumlah) as s_demo, SUM(r.value_penjualan) as s_value,
    SUM(CASE WHEN r.hk_jumlah <= 0 THEN 0 WHEN r.hk_jumlah <= 2 THEN -1 WHEN r.hk_jumlah = 3 THEN 1 WHEN r.hk_jumlah = 4 THEN 2 WHEN r.hk_jumlah <= 6 THEN 3 ELSE 4 END) as p_hk,
    SUM(CASE WHEN r.demo_jumlah < 5 THEN -1 WHEN r.demo_jumlah = 5 THEN 1 WHEN r.demo_jumlah <= 10 THEN 2 WHEN r.demo_jumlah <= 13 THEN 3 ELSE 4 END) as p_demo,
    SUM(CASE WHEN r.value_penjualan < 3000000 THEN -1 WHEN r.value_penjualan <= 10000000 THEN 1 WHEN r.value_penjualan <= 20000000 THEN 2 ELSE 3 END) as p_value
FROM perankingan r JOIN promotor p ON r.id_promotor = p.id_promotor GROUP BY r.id_promotor";

$sql_final = "SELECT *, (p_hk + p_demo + p_value) AS final_score FROM ($sql_master) t ORDER BY final_score DESC";
$res_all = mysqli_query($conn, $sql_final);

$all_data = [];
while($row = mysqli_fetch_assoc($res_all)) { $all_data[] = $row; }
$podium = array_slice($all_data, 0, 3);

$metrics = [
    'total' => ['val' => 'final_score', 'lbl' => 'Final Score'],
    'hk'    => ['val' => 's_hk', 'lbl' => 'Total HK'],
    'demo'  => ['val' => 's_demo', 'lbl' => 'Total Demo'],
    'value' => ['val' => 's_value', 'lbl' => 'Total Value']
];
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zen Elite - Leaderboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #040804; }
        .bamboo-bg {
            background-image: linear-gradient(to bottom, rgba(4, 8, 4, 0.85), rgba(4, 8, 4, 0.98)), 
                              url('bambu.jpg');
            background-attachment: fixed; background-size: cover; background-position: center;
        }
        @keyframes gold-pulse {
            0%, 100% { box-shadow: 0 0 15px rgba(243, 203, 81, 0.3); border-color: #F3CB51; }
            50% { box-shadow: 0 0 30px rgba(243, 203, 81, 0.5); border-color: #fef3c7; }
        }
        .animate-gold-master { animation: gold-pulse 2s infinite ease-in-out; }
        .tab-active { @apply bg-emerald-600 text-white shadow-md; }
        .rank-panel { display: none; }
        .rank-panel.active { display: block; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .expert-card { --x: 50%; --y: 50%; }
    </style>
</head>
<body class="text-slate-200 antialiased overflow-x-hidden bamboo-bg">

    <div class="relative z-10 max-w-7xl mx-auto px-4 py-6 md:py-20">
        
        <header class="text-center mb-10 md:mb-24" data-aos="fade-down">
            <h1 class="text-4xl md:text-8xl font-black uppercase tracking-tighter leading-none mb-2 text-white">
                Academy <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-yellow-400"> Vaganza</span>
            </h1>
            <p class="text-emerald-500 font-bold uppercase tracking-[0.3em] text-[9px] md:text-xs opacity-80">
                Top Ranking Promotor Academy
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8 mb-16 md:mb-24 items-end">
            <?php foreach($podium as $i => $p): 
                $rank = $i + 1;
                $order = ($rank == 1) ? 'md:order-2 scale-100 md:scale-105 z-20' : (($rank == 2) ? 'md:order-1 z-10' : 'md:order-3 z-10');
                
                $theme = match($rank) {
                    1 => ['color' => 'from-[#F3CB51] to-[#D4AF37]', 'label' => 'GOLD MASTER', 'border' => 'border-[#F3CB51]/50', 'bg' => 'bg-[#F3CB51]/10', 'animate' => 'animate-gold-master'],
                    2 => ['color' => 'from-[#c0c0c0] to-[#a0a0a0]', 'label' => 'SILVER ELITE', 'border' => 'border-[#c0c0c0]/30', 'bg' => 'bg-[#c0c0c0]/10', 'animate' => ''],
                    3 => ['color' => 'from-[#CD7F32] to-[#A0522D]', 'label' => 'BRONZE ZEN', 'border' => 'border-[#CD7F32]/30', 'bg' => 'bg-[#CD7F32]/10', 'animate' => '']
                };
            ?>
            <div class="<?php echo $order; ?>" data-aos="fade-up" data-aos-delay="<?php echo $rank * 100; ?>">
                <div class="relative flex flex-col items-center p-6 md:p-8 rounded-[2rem] border backdrop-blur-md <?php echo $theme['border'].' '.$theme['bg'].' '.$theme['animate']; ?>">
                    <div class="absolute -top-3 bg-gradient-to-r <?php echo $theme['color']; ?> px-4 py-1 rounded-full text-[9px] font-black tracking-widest text-black uppercase"><?php echo $theme['label']; ?></div>
                    <div class="relative mb-4 mt-2">
                        <div class="w-24 h-24 md:w-44 md:h-44 rounded-full p-1 bg-gradient-to-tr <?php echo $theme['color']; ?>">
                            <img src="uploads/<?php echo $p['foto'] ?: 'default.jpg'; ?>" class="w-full h-full object-cover rounded-full border-2 md:border-4 border-[#0a120a]">
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-8 h-8 md:w-12 md:h-12 bg-white text-black rounded-full border-2 md:border-4 border-[#0a120a] flex items-center justify-center font-black text-xs md:text-xl"><?php echo $rank; ?></div>
                    </div>
                    <h2 class="text-lg md:text-3xl font-black text-white text-center uppercase truncate w-full"><?php echo $p['nama_promotor']; ?></h2>
                    <p class="text-emerald-500 text-[10px] uppercase mb-4 opacity-70"><?php echo $p['tim_penempatan']; ?></p>
                    <div class="w-full bg-black/40 rounded-2xl p-4 md:p-6 border border-white/5 text-center">
                        <span class="text-[8px] md:text-[10px] font-bold text-slate-500 uppercase block">Final Score</span>
                        <span class="text-2xl md:text-5xl font-black text-white"><?php echo $p['final_score']; ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="flex flex-col md:flex-row gap-3 mb-8">
            <div class="flex-1 flex gap-1 bg-black/40 backdrop-blur-xl p-1.5 rounded-2xl border border-white/10 overflow-x-auto no-scrollbar">
                <?php foreach(['total'=>'Overall','hk'=>'HK','demo'=>'Demo','value'=>'Value'] as $tid => $tlb): ?>
                    <button onclick="switchTab('<?php echo $tid; ?>')" id="btn-<?php echo $tid; ?>" 
                        class="tab-btn <?php echo $tid=='total'?'tab-active':'text-slate-400'; ?> px-4 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all flex-1">
                        <?php echo $tlb; ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <select id="filter-tim" onchange="filterTim()" 
                class="w-full md:w-64 bg-emerald-600 text-white px-6 py-3.5 rounded-2xl text-[9px] font-black uppercase tracking-widest border-none cursor-pointer focus:ring-2 focus:ring-emerald-400 outline-none">
                <option value="all">🔍 Filter Department</option>
                <?php foreach($list_tim as $t): ?>
                    <option value="<?php echo $t; ?>"><?php echo strtoupper($t); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="bg-black/60 backdrop-blur-xl rounded-[1.5rem] md:rounded-[3rem] overflow-hidden border border-white/10 shadow-2xl mb-24 relative z-10">
            <div class="overflow-x-auto no-scrollbar">
                <?php foreach($metrics as $key => $m): 
                    $sorted_data = $all_data;
                    if($key != 'total') { usort($sorted_data, function($a, $b) use ($m) { return $b[$m['val']] <=> $a[$m['val']]; }); }
                ?>
                <div id="panel-<?php echo $key; ?>" class="rank-panel <?php echo $key=='total'?'active':''; ?>">
                    <table class="w-full text-left">
                        <thead class="bg-white/5 text-[8px] md:text-[11px] font-black uppercase text-emerald-500 tracking-widest border-b border-white/5">
                            <tr>
                                <th class="w-10 md:w-24 px-2 md:px-8 py-5 text-center">Rank</th>
                                <th class="px-2 md:px-8 py-5">Promotor</th>
                                <?php if($key=='total'): ?>
                                    <th class="w-10 md:w-20 py-5 text-center text-slate-500">HK</th>
                                    <th class="w-10 md:w-20 py-5 text-center text-slate-500">DM</th>
                                    <th class="w-20 md:w-32 py-5 text-center text-slate-500">Value</th>
                                <?php endif; ?>
                                <th class="px-4 md:px-8 py-5 text-right text-white"><?php echo $m['lbl']; ?></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <?php foreach($sorted_data as $row): ?>
                            <tr class="row-data hover:bg-white/[0.03] group transition-all" data-tim="<?php echo $row['tim_penempatan']; ?>">
                                <td class="px-2 md:px-8 py-6 text-center font-black text-sm md:text-2xl text-slate-700 group-hover:text-emerald-500 rank-number italic">#</td>
                                <td class="px-2 md:px-8 py-6">
                                    <div class="flex items-center gap-2 md:gap-6">
                                        <img src="uploads/<?php echo $row['foto'] ?: 'default.jpg'; ?>" class="w-8 h-8 md:w-16 md:h-16 rounded-lg object-cover border border-white/10">
                                        <div class="min-w-0">
                                            <div class="font-bold text-white text-[9px] md:text-lg uppercase truncate leading-tight"><?php echo $row['nama_promotor']; ?></div>
                                            <div class="text-[7px] md:text-[10px] font-bold text-emerald-500 uppercase opacity-60"><?php echo $row['tim_penempatan']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <?php if($key=='total'): ?>
                                    <td class="py-6 text-center text-[9px] md:text-sm font-bold text-slate-400"><?php echo $row['s_hk']; ?></td>
                                    <td class="py-6 text-center text-[9px] md:text-sm font-bold text-slate-400"><?php echo $row['s_demo']; ?></td>
                                    <td class="py-6 text-center text-[8px] md:text-xs text-slate-500 font-medium whitespace-nowrap">
                                        <?php echo number_format($row['s_value'], 0, ',', '.'); ?>
                                    </td>
                                <?php endif; ?>
                                <td class="px-4 md:px-8 py-6 text-right">
                                    <div class="text-[10px] md:text-3xl font-black text-white whitespace-nowrap">
                                        <?php echo ($key == 'value') ? number_format($row[$m['val']],0,',','.') : $row[$m['val']]; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <section id="ld-experts" class="py-12 md:py-24 rounded-[2rem] md:rounded-[3rem] bg-black/60 backdrop-blur-md border border-emerald-500/40 relative overflow-hidden px-4 md:px-12 shadow-xl">
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[url('https://grainy-gradients.vercel.app/noise.svg')]"></div>
            <div class="text-center mb-16 relative z-10" data-aos="fade-up">
                <h2 class="text-emerald-500 font-black tracking-[0.3em] text-[8px] md:text-[10px] uppercase mb-2">The Architects of Growth</h2>
                <h3 class="text-3xl md:text-6xl font-light text-white">Our <span class="font-black italic text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-yellow-400">LND Teams</span></h3>
            </div>
            <div class="flex md:grid md:grid-cols-3 gap-6 md:gap-10 overflow-x-auto md:overflow-visible no-scrollbar snap-x pb-8 relative z-10">
                <?php 
                $experts = [
                    ['name' => 'Bian Brilliante', 'role' => 'Leader', 'img' => 'lnd/Bian.JPEG', 'ig' => '@bianbrilliante'],
                    ['name' => 'Ajiono', 'role' => 'Coordinator & ASD Surabaya', 'img' => 'lnd/Ajiono.JPG', 'ig' => '@ajio_ono'],
                    ['name' => 'Reza Fahmi Pratama', 'role' => 'ASD Tim Sidoarjo', 'img' => 'lnd/Reza.JPEG', 'ig' => '@reza_fahmi_pratama'],
                    ['name' => 'Arik Rustam Nawawi', 'role' => 'Coach Tim Malang', 'img' => 'lnd/Arik.JPEG', 'ig' => '@arikrstm'],
                    ['name' => 'Randy Iswin Pradana', 'role' => 'Coach Tim Sidoarjo', 'img' => 'lnd/Randi.JPEG', 'ig' => '@rafasafaraz_f'],
                    ['name' => 'Carloz Legho', 'role' => 'Rekruter', 'img' => 'lnd/Carlos.JPEG', 'ig' => '@carlozlegho']
                ];
                $d_experts = 0;
                foreach($experts as $ex):
                ?>
                <div class="expert-card min-w-[280px] md:min-w-full snap-center group relative bg-zinc-900/40 rounded-[2rem] overflow-hidden border border-white/10 transition-all duration-500 hover:border-emerald-500/50 hover:shadow-2xl" data-aos="fade-up" data-aos-delay="<?php echo $d_experts; ?>">
                    <div class="spotlight absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none z-30" style="background: radial-gradient(600px circle at var(--x) var(--y), rgba(16, 185, 129, 0.15), transparent 40%);"></div>
                    <div class="aspect-[4/5] overflow-hidden relative">
                        <img src="<?php echo $ex['img']; ?>" class="w-full h-full object-cover grayscale transition duration-1000 ease-in-out group-hover:grayscale-0 group-hover:scale-110" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-90 transition-opacity duration-500 group-hover:opacity-80"></div>
                        <div class="absolute inset-4 border border-white/0 group-hover:border-white/10 transition-all duration-700 rounded-[1.5rem] pointer-events-none z-20"></div>
                        <div class="absolute top-6 right-6 translate-y-[-10px] opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 delay-100 z-40">
                            <a href="https://instagram.com/<?php echo str_replace('@', '', $ex['ig']); ?>" target="_blank" class="flex items-center gap-2 bg-black/50 backdrop-blur-md border border-white/20 py-1.5 px-3 rounded-full hover:bg-emerald-500 transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-white"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                                <span class="text-[10px] text-white font-bold tracking-wide"><span class="text-emerald-400">@</span><?php echo ltrim($ex['ig'], '@'); ?></span>
                            </a>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 p-6 md:p-8 w-full z-40">
                        <div class="overflow-hidden"><p class="text-emerald-400 font-mono text-[9px] md:text-[10px] mb-1.5 uppercase tracking-[0.2em] font-bold translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500"><?php echo $ex['role']; ?></p></div>
                        <h4 class="text-xl md:text-2xl font-black text-white tracking-tight group-hover:text-emerald-400 transition-colors duration-500"><?php echo $ex['name']; ?></h4>
                        <div class="w-0 h-[2px] bg-emerald-500 mt-4 transition-all duration-700 delay-150 group-hover:w-10 rounded-full"></div>
                    </div>
                </div>
                <?php $d_experts += 100; endforeach; ?>
            </div>
        </section>

    </div>

    <a href="login.php" class="fixed bottom-6 right-6 w-12 h-12 md:w-16 md:h-16 bg-emerald-500 text-black rounded-xl md:rounded-2xl flex items-center justify-center shadow-2xl z-50 transition-all active:scale-90 hover:rotate-12">
        <i data-lucide="shield-check" class="w-5 h-5 md:w-7 md:h-7"></i>
    </a>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        AOS.init({ duration: 800, once: true });
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.expert-card');
            cards.forEach(card => {
                card.addEventListener('mousemove', e => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    card.style.setProperty('--x', `${x}px`);
                    card.style.setProperty('--y', `${y}px`);
                });
            });
        });
        function switchTab(t){
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('tab-active'));
            document.getElementById('btn-'+t).classList.add('tab-active');
            document.querySelectorAll('.rank-panel').forEach(p => p.classList.remove('active'));
            document.getElementById('panel-'+t).classList.add('active');
            filterTim();
        }
        function filterTim(){
            const val = document.getElementById('filter-tim').value;
            const activePanel = document.querySelector('.rank-panel.active');
            let vRank = 1;
            activePanel.querySelectorAll('.row-data').forEach(r => {
                if (val === 'all' || r.dataset.tim === val) {
                    r.style.display = 'table-row';
                    r.querySelector('.rank-number').innerText = '#' + vRank++;
                } else { r.style.display = 'none'; }
            });
        }
        window.onload = filterTim;
    </script>
</body>
</html>