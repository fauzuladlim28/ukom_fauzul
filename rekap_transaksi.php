<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: ../login.php");
    exit;
}

include "koneksi.php"; 

// Ambil input tanggal dari form (jika ada)
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';

// Filter Otomatis
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$query_kondisi = "";
$judul_halaman = "Semua Rekap Transaksi";
$sub_judul = "Menampilkan seluruh data transaksi";

if ($tgl_mulai != '' && $tgl_selesai != '') {
    // Jika user menginput tanggal manual
    $query_kondisi = "WHERE DATE(waktu_keluar) BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
    $judul_halaman = "Laporan Pendapatan Kustom";
    $sub_judul = "Periode: " . date('d/m/Y', strtotime($tgl_mulai)) . " s/d " . date('d/m/Y', strtotime($tgl_selesai));
    $filter = 'custom'; // Tandai agar tombol navigasi tidak ada yang aktif kecuali custom
} elseif ($filter == 'hari') {
    $query_kondisi = "WHERE DATE(waktu_keluar) = CURDATE()";
    $judul_halaman = "Laporan Pendapatan Hari Ini";
    $sub_judul = "Tanggal: " . date('d F Y');
} elseif ($filter == 'minggu') {
    $query_kondisi = "WHERE YEARWEEK(waktu_keluar, 1) = YEARWEEK(CURDATE(), 1)";
    $judul_halaman = "Laporan Pendapatan Minggu Ini";
    $sub_judul = "Minggu Ini (Tahun " . date('Y') . ")";
} elseif ($filter == 'bulan') {
    $query_kondisi = "WHERE MONTH(waktu_keluar) = MONTH(CURDATE()) AND YEAR(waktu_keluar) = YEAR(CURDATE())";
    $judul_halaman = "Laporan Pendapatan Bulan Ini";
    $sub_judul = "Bulan: " . date('F Y');
} elseif ($filter == 'tahun') {
    $query_kondisi = "WHERE YEAR(waktu_keluar) = YEAR(CURDATE())";
    $judul_halaman = "Laporan Pendapatan Tahun Ini";
    $sub_judul = "Tahun: " . date('Y');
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
        .header-container { display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px; }
        .top-row { display: flex; justify-content: space-between; align-items: flex-start; }
        .info-periode { color: #f1c40f; margin-top: 5px; font-size: 16px; font-weight: 600; }
        
        /* Form Filter Style */
        .filter-section { background: #1a1a1a; padding: 15px; border-radius: 8px; display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-end; border: 1px solid #333; }
        .input-group { display: flex; flex-direction: column; gap: 5px; }
        .input-group label { font-size: 12px; color: #ccc; }
        .input-group input { background: #333; border: 1px solid #444; color: white; padding: 8px; border-radius: 4px; }
        
        .top-nav { display: flex; gap: 10px; }
        .filter-nav { display: flex; gap: 8px; margin-top: 10px; }
        
        .btn-nav { background: #f1c40f; color: black; padding: 10px 18px; border-radius: 6px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-pdf { background: #e74c3c; color: white; }
        .btn-filter { background: #333; color: white; border: 1px solid #444; font-size: 13px; }
        .btn-filter.active { background: #f1c40f; color: black; border-color: #f1c40f; }
        .btn-cari { background: #27ae60; color: white; padding: 9px 20px; }

        table { width: 100%; border-collapse: collapse; background: #1a1a1a; margin-top: 15px; }
        table th, table td { padding: 12px; border: 1px solid #333; text-align: left; }
        th { background: #f1c40f; color: black; text-transform: uppercase; font-size: 12px; }
        .total-box { margin-top: 20px; background: #1a1a1a; padding: 20px; border-left: 5px solid #f1c40f; font-size: 22px; font-weight: bold; }
        h1 { color: #f1c40f; margin: 0; }

        @media print {
            .top-nav, .filter-section, .filter-nav { display: none !important; }
            body { background: white; color: black; padding: 0; }
            table { background: white; color: black; border: 1px solid #000; }
            th { background: #eee !important; color: black !important; border: 1px solid #000 !important; }
            td { border: 1px solid #000 !important; }
            h1 { color: black !important; }
            .info-periode { color: #000 !important; }
            .total-box { color: black !important; border-color: black; background: #f9f9f9; }
        }
    </style>
</head>
<body>

<div class="header-container">
    <div class="top-row">
        <div>
            <h1><?= $judul_halaman; ?></h1>
            <div class="info-periode"><?= $sub_judul; ?></div>
        </div>
        <div class="top-nav">
            <button onclick="window.print()" class="btn-nav btn-pdf">📄 Simpan ke PDF</button>
            <a href="owner_index.php" class="btn-nav">Dashboard</a>
            <a href="../logout.php" class="btn-nav" onclick="return confirm('Yakin logout?')">Logout</a>
        </div>
    </div>

    <form method="GET" class="filter-section">
        <div class="input-group">
            <label>Dari Tanggal:</label>
            <input type="date" name="tgl_mulai" value="<?= $tgl_mulai; ?>" required>
        </div>
        <div class="input-group">
            <label>Sampai Tanggal:</label>
            <input type="date" name="tgl_selesai" value="<?= $tgl_selesai; ?>" required>
        </div>
        <button type="submit" class="btn-nav btn-cari">🔍 Tampilkan Laporan</button>
        <a href="?" class="btn-nav btn-filter">Reset</a>
    </form>

    <div class="filter-nav">
        <a href="?filter=semua" class="btn-nav btn-filter <?= $filter == 'semua' ? 'active' : ''; ?>">Semua</a>
        <a href="?filter=hari" class="btn-nav btn-filter <?= $filter == 'hari' ? 'active' : ''; ?>">Hari Ini</a>
        <a href="?filter=minggu" class="btn-nav btn-filter <?= $filter == 'minggu' ? 'active' : ''; ?>">Minggu Ini</a>
        <a href="?filter=bulan" class="btn-nav btn-filter <?= $filter == 'bulan' ? 'active' : ''; ?>">Bulan Ini</a>
        <a href="?filter=tahun" class="btn-nav btn-filter <?= $filter == 'tahun' ? 'active' : ''; ?>">Tahun Ini</a>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Kendaraan</th>
            <th>Tgl Keluar</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Durasi</th>
            <th>Total Bayar</th>
            <th>Petugas</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $grand_total = 0;
        $sql = "SELECT *, DATE(waktu_keluar) as tgl_keluar FROM tb_transaksi $query_kondisi ORDER BY id_parkir DESC";
        $query = mysqli_query($koneksi, $sql);

        if(mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_assoc($query)) {
                $grand_total += $data['biaya_total'];
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($data['id_kendaraan']); ?></strong></td>
                <td><?= date('d/m/Y', strtotime($data['tgl_keluar'])); ?></td>
                <td><?= date('H:i', strtotime($data['waktu_masuk'])); ?></td>
                <td><?= date('H:i', strtotime($data['waktu_keluar'])); ?></td>
                <td><?= $data['durasi_jam']; ?> Jam</td>
                <td>Rp <?= number_format($data['biaya_total'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($data['id_user']); ?></td>
            </tr>
        <?php } } else { echo "<tr><td colspan='8' style='text-align:center;'>Tidak ada data transaksi ditemukan.</td></tr>"; } ?>
    </tbody>
</table>

<div class="total-box">
    TOTAL PENDAPATAN: Rp <?= number_format($grand_total, 0, ',', '.'); ?>
</div>

</body>
</html>