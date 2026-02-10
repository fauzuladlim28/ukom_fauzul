<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_parkir";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
} 

function tambah_log($koneksi, $aktivitas) {
    $id_user = $_SESSION['id_user'];
    $nama    = $_SESSION['username'];

    mysqli_query($koneksi, "
        INSERT INTO tb_log_aktivitas (id_user, nama_user, aktivitas)
        VALUES ('$id_user', '$nama', '$aktivitas')
    ");
}

// echo "Koneksi berhasil";
?>
