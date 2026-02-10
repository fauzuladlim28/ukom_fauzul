<?php
session_start();
include('koneksi.php');

// 1. Proteksi Halaman
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}

// 2. Logika Hapus Log
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tb_log_aktivitas WHERE id_log='$id'");
    header("Location: log_aktivitas.php");
    exit;
}

// 3. Ambil Data Log (Urutkan dari yang terbaru)
$query = "SELECT * FROM tb_log_aktivitas ORDER BY waktu_aktivitas DESC";
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Audit Parkir - Log Aktivitas</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="top-strip"></div>

<div class="top-bar">
    <div class="user-info">Login sebagai: <b><?= $_SESSION['role']; ?></b></div>
    <div class="top-action">
        <a href="index.php" class="btn-nav">Dashboard</a>
        <a href="../logout.php" class="btn-nav btn-logout" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h3 class="card-title">Riwayat Aktivitas Sistem</h3>
        <p style="text-align: center; color: #888; margin-bottom: 20px;">
            Memantau setiap jejak perubahan data yang dilakukan oleh Admin atau Petugas.
        </p>

        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="180">Waktu & Tanggal</th>
                    <th width="150">Operator</th>
                    <th>Detail Aktivitas</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                if (mysqli_num_rows($data) > 0) {
                    while ($d = mysqli_fetch_assoc($data)) { 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <span style="color: #f1c40f; font-weight: bold; font-size: 1.1em;">
                            <?= date('H:i:s', strtotime($d['waktu_aktivitas'])); ?>
                        </span>
                        <br>
                        <small style="color: #aaa;"><?= date('d F Y', strtotime($d['waktu_aktivitas'])); ?></small>
                    </td>
                    <td>
                        <div style="background: #333; padding: 5px; border-radius: 4px; display: inline-block; min-width: 80px;">
                            <b style="color: #fff;"><?= $d['nama_user']; ?></b>
                        </div>
                    </td>
                    <td style="text-align: left; padding-left: 20px;">
                        <span style="color: #3498db;">&raquo;</span> 
                        <span style="color: #ddd; font-style: italic;">"<?= $d['aktivitas']; ?>"</span>
                    </td>
                    <td>
                        <a href="?hapus=<?= $d['id_log']; ?>" 
                           class="btn-hapus" 
                           onclick="return confirm('Hapus permanen baris log ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='5' style='padding: 30px; color: #666;'>Belum ada aktivitas yang terekam.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>