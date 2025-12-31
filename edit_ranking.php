<?php
session_start();
include 'koneksi.php';
if ($_SESSION['status'] != "login" || $_SESSION['tim_akses'] != "all") { header("location:dashboard.php"); exit; }

$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM perankingan WHERE id_ranking='$id'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data | Academy Vaganza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#f8faf6] flex items-center justify-center min-h-screen p-4 font-['Plus_Jakarta_Sans']">
    <div class="bg-white p-8 rounded-[2.5rem] w-full max-w-md shadow-2xl border border-[#9caf88]/20">
        <h2 class="text-2xl font-black text-[#3d4a35] uppercase mb-6 text-center tracking-tighter">Edit Performa</h2>
        <form action="update_ranking.php" method="POST" class="space-y-4">
            <input type="hidden" name="id_ranking" value="<?php echo $d['id_ranking']; ?>">
            <div><label class="text-[10px] font-bold text-[#9caf88] uppercase ml-2">Zona Minggu</label>
                <select name="minggu" class="w-full p-4 rounded-2xl bg-gray-50 border-none outline-none ring-1 ring-gray-200 focus:ring-[#9caf88]">
                    <?php for($i=1; $i<=4; $i++) { echo "<option value='$i' ".($d['minggu_ke']==$i?'selected':'').">Zona $i</option>"; } ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="text-[10px] font-bold text-[#9caf88] uppercase ml-2">HK</label>
                <input type="number" name="hk" value="<?php echo $d['hk_jumlah']; ?>" class="w-full p-4 rounded-2xl bg-gray-50 border-none outline-none ring-1 ring-gray-200"></div>
                <div><label class="text-[10px] font-bold text-[#9caf88] uppercase ml-2">Demo</label>
                <input type="number" name="demo" value="<?php echo $d['demo_jumlah']; ?>" class="w-full p-4 rounded-2xl bg-gray-50 border-none outline-none ring-1 ring-gray-200"></div>
            </div>
            <div><label class="text-[10px] font-bold text-[#9caf88] uppercase ml-2">Value Penjualan</label>
            <input type="number" name="value" value="<?php echo $d['value_penjualan']; ?>" class="w-full p-4 rounded-2xl bg-gray-50 border-none outline-none ring-1 ring-gray-200"></div>
            <div class="flex gap-2 pt-4">
                <button type="submit" class="flex-grow bg-[#3d4a35] text-white p-4 rounded-2xl font-bold uppercase text-xs shadow-lg hover:bg-black transition">Update Data</button>
                <a href="dashboard.php" class="bg-gray-100 text-gray-500 p-4 rounded-2xl font-bold uppercase text-xs hover:bg-gray-200 transition text-center">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>