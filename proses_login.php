<?php
session_start();
include "koneksi.php";

// Cek input
if (empty($_POST['username']) || empty($_POST['password'])) {
    echo "Silakan isi username dan password!";
    exit;
}

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

// QUERY LOGIN
$sql = "SELECT * FROM tb_user WHERE username = '$username' AND password = '$password' AND status_aktif = 1 LIMIT 1";
$q = mysqli_query($koneksi, $sql);

if (!$q) { die("Query error: " . mysqli_error($koneksi)); }

$user = mysqli_fetch_assoc($q);

if ($user) {
    // 1. Set SESSION
    $_SESSION['id_user']   = $user['id_user'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['role']      = $user['role'];

    $nama_user_login = $user['username'];

    // 2. Update status login menjadi online
    mysqli_query($koneksi, "UPDATE tb_user SET status_login='online' WHERE id_user = '{$user['id_user']}'");

    // 3. CATAT KE LOG AKTIVITAS
    $aktivitas = "User $nama_user_login berhasil login ke sistem";
    mysqli_query($koneksi, "
        INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) 
        VALUES ('$aktivitas', NOW(), '$nama_user_login')
    ");

    // 4. Redirect sesuai ROLE
    if ($user['role'] == "admin") {
        header("Location: index.php");
        exit;
    } else if ($user['role'] == "petugas") {
        header("Location: petugas_index.php");
        exit;
    } else if ($user['role'] == "owner") {
        header("Location: owner_index.php");
        exit;
    } else {
        echo "Role tidak dikenal!";
    }

} else {
    echo "⚠️ Login gagal! Username atau password salah, atau akun tidak aktif.";
}
?>