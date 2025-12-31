<?php 
session_start();

// Proses penghancuran session di sisi server
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminating Session...</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --emerald-zen: #10b981;
            --dark-depth: #040804;
        }
        body { 
            background-color: var(--dark-depth); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
            color: white;
        }
        
        /* Efek Fade Out & Zoom Out */
        .exit-animation {
            animation: zenExit 1.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes zenExit {
            0% { opacity: 1; transform: scale(1); filter: blur(0px); }
            70% { opacity: 1; transform: scale(0.95); filter: blur(0px); }
            100% { opacity: 0; transform: scale(0.9); filter: blur(10px); }
        }

        .loader-ring {
            width: 40px;
            height: 40px;
            border: 2px solid rgba(16, 185, 129, 0.1);
            border-bottom-color: var(--emerald-zen);
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }

        @keyframes rotation {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .glass-icon {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="exit-animation">

    <div class="text-center">
        <div class="w-24 h-24 glass-icon rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-2xl">
            <i data-lucide="shield-off" class="w-10 h-10 text-emerald-500"></i>
        </div>

        <h2 class="text-white font-extrabold italic uppercase tracking-tighter text-2xl mb-2">
            Session <span class="text-emerald-500">Closed</span>
        </h2>
        <p class="text-[10px] font-bold text-white/30 uppercase tracking-[0.4em] mb-10">
            Securely Returning to Gateway
        </p>
        
        <div class="relative flex items-center justify-center">
            <span class="loader-ring"></span>
        </div>
    </div>

    <script>
        // Inisialisasi icon
        lucide.createIcons();

        // Redirect ke login.php setelah animasi selesai
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 1450); 
    </script>
</body>
</html>