<?php
include 'koneksi.php';

$id_promotor = $_POST['id_promotor'];
$minggu_ke   = $_POST['minggu_ke'];
$hk          = $_POST['hk_jumlah'];
$demo        = $_POST['demo_jumlah'];
$value       = $_POST['value_penjualan'];
$tgl_input   = $_POST['tgl_input'];
$bulan_raw   = $_POST['bulan_raw']; // format: 2025-01

// 1. Konversi format bulan (sama seperti sebelumnya)
$daftar_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
$bln_key = date('m', strtotime($bulan_raw));
$nama_bulan = $daftar_bulan[$bln_key];

// 2. RUMUS POIN HARUS SAMA DENGAN DASHBOARD (SINKRON)
function getSkorHK($x) {
    if ($x <= 0) return 0;
    if ($x <= 2) return -1;
    if ($x == 3) return 1;
    if ($x == 4) return 2;
    if ($x <= 6) return 3;
    return 4;
}

function getSkorDemo($d) {
    if ($d < 5) return -1;
    if ($d == 5) return 1;
    if ($d <= 10) return 2;
    if ($d <= 13) return 3;
    return 4;
}

function getSkorValue($v) {
    if ($v <= 3000000) return -1;
    if ($v <= 10000000) return 1;
    if ($v <= 19999000) return 2;
    return 3;
}

// 3. Hitung Total Poin berdasarkan rumus di atas
$skor_hk    = getSkorHK($hk);
$skor_demo  = getSkorDemo($demo);
$skor_value = getSkorValue($value);

$total_poin = $skor_hk + $skor_demo + $skor_value;

// 4. Simpan ke Database
$sql = "INSERT INTO perankingan (id_promotor, minggu_ke, bulan, hk_jumlah, demo_jumlah, value_penjualan, total_poin, tgl_input) 
        VALUES ('$id_promotor', '$minggu_ke', '$nama_bulan', '$hk', '$demo', '$value', '$total_poin', '$tgl_input')";

if(mysqli_query($conn, $sql)) {
    header("location:dashboard.php?status=success");
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>