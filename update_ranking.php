<?php
session_start();
include 'koneksi.php';
if ($_SESSION['status'] != "login" || $_SESSION['tim_akses'] != "all") { exit; }

$id = $_POST['id_ranking'];
$hk = $_POST['hk']; $demo = $_POST['demo']; $val = $_POST['value'];
$poin = ($hk * 10) + ($demo * 5) + ($val / 100000); // Rumus lo

$sql = "UPDATE perankingan SET minggu_ke='{$_POST['minggu']}', hk_jumlah='$hk', demo_jumlah='$demo', value_penjualan='$val', total_poin='$poin' WHERE id_ranking='$id'";
if(mysqli_query($conn, $sql)) { header("location:dashboard.php?pesan=updated"); }
?>