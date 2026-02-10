<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['id_user'])) {
    $id = $_SESSION['id_user'];
    $nama_user_login = $_SESSION['username'];

    // 1. Catat Log Logout
    $aktivitas = "User $nama_user_login telah logout dari sistem";
    mysqli_query($koneksi, "
        INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) 
        VALUES ('$aktivitas', NOW(), '$nama_user_login')
    ");

    // 2. Update status login menjadi offline
    mysqli_query($koneksi, "UPDATE tb_user SET status_login='offline' WHERE id_user='$id'");
}

session_destroy();
header("Location: login.php");
exit;
?>