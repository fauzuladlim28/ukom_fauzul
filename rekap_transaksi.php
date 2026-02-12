<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: ../login.php");
    exit;
}

include "koneksi.php"; 

// Filter Otomatis
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$query_kondisi = "";
$judul_halaman = "Semua Rekap Transaksi";

if ($filter == 'hari') {
    $query_kondisi = "WHERE DATE(waktu_keluar) = CURDATE()";
    $judul_halaman = "Laporan Pendapatan Hari Ini";
} elseif ($filter == 'bulan') {
    $query_kondisi = "WHERE MONTH(waktu_keluar) = MONTH(CURDATE()) AND YEAR(waktu_keluar) = YEAR(CURDATE())";
    $judul_halaman = "Laporan Pendapatan Bulan Ini";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul_halaman; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: #000; color: white; padding: 30px; }
        .header-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .top-nav { display: flex; gap: 10px; }
        .btn-nav { background: #f1c40f; color: black; padding: 10px 18px; border-radius: 6px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-pdf { background: #e74c3c; color: white; }
        table { width: 100%; border-collapse: collapse; background: #1a1a1a; }
        table th, table td { padding: 12px; border: 1px solid #333; text-align: left; }
        th { background: #f1c40f; color: black; }
        .total-box { margin-top: 20px; background: #1a1a1a; padding: 20px; border-left: 5px solid #f1c40f; font-size: 20px; font-weight: bold; }
        h1 { color: #f1c40f; margin: 0; }

        @media print {
            .top-nav, .btn-nav { display: none !important; }
            body { background: white; color: black; padding: 0; }
            table { background: white; color: black; border: 1px solid #000; }
            th { background: #eee !important; color: black !important; }
            table td, table th { border: 1px solid #000 !important; }
            h1, .total-box { color: black !important; border-color: black; }
        }
    </style>
</head>
<body>

<div class="header-container">
    <h1><?= $judul_halaman; ?></h1>
    <div class="top-nav">
        <button onclick="window.print()" class="btn-nav btn-pdf">📄 Simpan ke PDF</button>
        <a href="owner_index.php" class="btn-nav">Dashboard</a>
        <a href="../logout.php" class="btn-nav" onclick="return confirm('Yakin logout?')">Logout</a>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Kendaraan</th>
            <th>Waktu Masuk</th>
            <th>Waktu Keluar</th>
            <th>Durasi</th>
            <th>Total Bayar</th>
            <th>Status</th>
            <th>Petugas</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $grand_total = 0;
        $sql = "SELECT * FROM tb_transaksi $query_kondisi ORDER BY id_parkir DESC";
        $query = mysqli_query($koneksi, $sql);

        if(mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_assoc($query)) {
                $grand_total += $data['biaya_total'];
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($data['id_kendaraan']); ?></td>
                <td><?= $data['waktu_masuk']; ?></td>
                <td><?= $data['waktu_keluar']; ?></td>
                <td><?= $data['durasi_jam']; ?> Jam</td>
                <td>Rp <?= number_format($data['biaya_total'], 0, ',', '.'); ?></td>
                <td><?= ucfirst($data['status']); ?></td>
                <td><?= htmlspecialchars($data['id_user']); ?></td>
            </tr>
        <?php } } else { echo "<tr><td colspan='8' style='text-align:center;'>Tidak ada data.</td></tr>"; } ?>
    </tbody>
</table>

<div class="total-box">
    TOTAL PENDAPATAN: Rp <?= number_format($grand_total, 0, ',', '.'); ?>
</div>

</body>
</html>