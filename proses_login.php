<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        
        $_SESSION['status']    = "login";
        $_SESSION['username']  = $data['username'];
        $_SESSION['role']      = $data['role'];
        $_SESSION['tim_akses'] = $data['tim_akses'];

        header("location:dashboard.php");
        exit; // Selalu gunakan exit setelah header redirect
    } else {
        // Alihkan balik ke login.php dengan pesan gagal agar ditangkap oleh Vue/PHP di halaman login
        header("location:login.php?pesan=gagal");
        exit;
    }
}
?>