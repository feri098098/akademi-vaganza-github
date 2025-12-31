<?php
session_start();
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    header("location:dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnel Gateway | Zen Elite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --emerald-zen: #10b981;
            --gold-zen: #fbbf24;
            --dark-depth: #040804;
        }
        body { background: var(--dark-depth); font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        .bg-forest {
            position: fixed; inset: 0;
            background: url('bambu.jpg') center/cover;
            filter: brightness(0.12) blur(12px);
            z-index: -1;
        }

        #particles-js { position: fixed; width: 100%; height: 100%; z-index: 1; pointer-events: none; }

        .shimmer-gold {
            background: linear-gradient(90deg, #fff, var(--gold-zen), #fff);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s linear infinite;
        }
        @keyframes shine { to { background-position: 200% center; } }
        
        .glass-panel { 
            background: rgba(255, 255, 255, 0.02); 
            backdrop-filter: blur(40px); 
            border: 1px solid rgba(255, 255, 255, 0.08); 
        }

        .admin-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .admin-card:hover {
            background: rgba(16, 185, 129, 0.1);
            border-color: var(--emerald-zen);
            transform: translateX(10px);
            box-shadow: -15px 0 30px -15px var(--emerald-zen);
        }

        /* Styling Foto - Grayscale dihapus */
        .admin-photo {
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .admin-card:hover .admin-photo {
            transform: scale(1.15);
        }

        [v-cloak] { display: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 lg:p-12">

    <div class="bg-forest"></div>
    <div id="particles-js"></div>

    <main id="app" v-cloak class="relative z-10 w-full max-w-6xl">
        <div class="flex flex-col lg:flex-row glass-panel rounded-[3.5rem] overflow-hidden shadow-[0_50px_100px_-20px_rgba(0,0,0,1)]">
            
            <div class="w-full lg:w-1/2 p-8 md:p-16 border-b lg:border-b-0 lg:border-r border-white/10 flex flex-col justify-center">
                <div class="mb-10 text-center lg:text-left">
                    <div class="w-12 h-12 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl flex items-center justify-center mb-6 mx-auto lg:mx-0">
                        <i data-lucide="lock" class="w-6 h-6 text-emerald-500"></i>
                    </div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tighter uppercase italic">Admin <span class="text-emerald-500">Access</span></h1>
                    <p class="text-white/30 text-[10px] font-bold tracking-[0.3em] uppercase mt-2">Verified Personnel Only</p>
                </div>

                <form @submit="handleSubmit" action="proses_login.php" method="POST" class="space-y-5">
                    <div class="relative group">
                        <i data-lucide="user" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-white/20 group-focus-within:text-emerald-500 transition-all"></i>
                        <input type="text" name="username" class="w-full h-16 bg-white/5 border border-white/10 rounded-2xl pl-14 pr-6 text-white font-semibold outline-none focus:border-emerald-500/40 transition-all placeholder:text-white/10" placeholder="Username" required>
                    </div>
                    <div class="relative group">
                        <i data-lucide="shield-check" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-white/20 group-focus-within:text-emerald-500 transition-all"></i>
                        <input type="password" name="password" class="w-full h-16 bg-white/5 border border-white/10 rounded-2xl pl-14 pr-6 text-white font-semibold outline-none focus:border-emerald-500/40 transition-all placeholder:text-white/10" placeholder="Password" required>
                    </div>
                    <button type="submit" class="w-full h-16 bg-emerald-600 hover:bg-emerald-500 text-white font-black uppercase tracking-widest rounded-2xl transition-all flex items-center justify-center gap-3 active:scale-95">
                        Initialise Login <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </button>
                </form>

                <div class="mt-10 flex justify-center lg:justify-start">
                    <a href="index.php" class="text-[9px] font-black text-white/20 hover:text-emerald-500 tracking-[0.4em] uppercase flex items-center gap-3 transition-all">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i> Return to Board
                    </a>
                </div>
            </div>

            <div class="w-full lg:w-1/2 bg-black/40 p-8 md:p-12">
                <div class="mb-8 text-center lg:text-left">
                    <h2 class="text-xl font-black text-white uppercase tracking-tight shimmer-gold mb-1">Learning & Development</h2>
                    <p class="text-white/20 text-[9px] uppercase tracking-[0.3em] font-bold">Authorized LND Team</p>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div class="admin-card p-4 rounded-[1.8rem] flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-emerald-500/30 shrink-0">
                            <img src="lnd/Bian.JPEG" alt="Bian" class="admin-photo w-full h-full" onerror="this.src='https://ui-avatars.com/api/?name=Bian+Brilliante&background=10b981&color=fff'">
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-white font-black text-sm md:text-base uppercase tracking-tight">Bian Brilliante</h3>
                                <i data-lucide="crown" class="w-4 h-4 text-amber-400"></i>
                            </div>
                            <p class="text-emerald-500 text-[10px] font-bold uppercase tracking-[0.2em]">Super Administrator</p>
                        </div>
                    </div>

                    <div class="admin-card p-4 rounded-[1.8rem] flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden border border-white/10 shrink-0">
                            <img src="lnd/Ajiono.JPG" alt="Ajiono" class="admin-photo w-full h-full" onerror="this.src='https://ui-avatars.com/api/?name=Ajiono&background=333&color=fff'">
                        </div>
                        <div>
                            <h3 class="text-white font-black text-sm md:text-base uppercase tracking-tight">Ajiono</h3>
                            <p class="text-white/30 text-[10px] font-bold uppercase tracking-[0.2em]">LND Tim Surabaya</p>
                        </div>
                    </div>

                    <div class="admin-card p-4 rounded-[1.8rem] flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden border border-white/10 shrink-0">
                            <img src="lnd/Reza.JPEG" alt="Reza" class="admin-photo w-full h-full" onerror="this.src='https://ui-avatars.com/api/?name=Reza+Fahmi&background=333&color=fff'">
                        </div>
                        <div>
                            <h3 class="text-white font-black text-sm md:text-base uppercase tracking-tight">Reza Fahmi Pratama</h3>
                            <p class="text-white/30 text-[10px] font-bold uppercase tracking-[0.2em]">LND Tim Sidoarjo</p>
                        </div>
                    </div>

                    <div class="admin-card p-4 rounded-[1.8rem] flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden border border-white/10 shrink-0">
                            <img src="lnd/Arik.JPEG" alt="Arik" class="admin-photo w-full h-full" onerror="this.src='https://ui-avatars.com/api/?name=Arik+Rustam&background=333&color=fff'">
                        </div>
                        <div>
                            <h3 class="text-white font-black text-sm md:text-base uppercase tracking-tight">Arik Rustam Nawawi</h3>
                            <p class="text-white/30 text-[10px] font-bold uppercase tracking-[0.2em]">LND Tim Malang</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        const { createApp, ref, onMounted } = Vue;
        createApp({
            setup() {
                const isSubmitting = ref(false);
                const handleSubmit = () => { isSubmitting.value = true; };
                onMounted(() => {
                    lucide.createIcons();
                    particlesJS("particles-js", {
                        "particles": {
                            "number": { "value": 30 },
                            "color": { "value": "#10b981" },
                            "opacity": { "value": 0.15 },
                            "move": { "enable": true, "speed": 0.5 }
                        }
                    });
                });
                return { isSubmitting, handleSubmit };
            }
        }).mount('#app');
    </script>
</body>
</html>