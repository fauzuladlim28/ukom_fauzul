<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: ../login.php");
    exit;
}

// Jika koneksi.php ada di folder owner → pakai baris ini:
include "koneksi.php";

// Jika koneksi.php ada di folder project_ukom → pakai ini:
// include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Transaksi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #000;
            color: white;
            padding: 30px;
        }

        /* ===================== NAVIGATION ===================== */
        .top-nav {
            display: flex;
            justify-content: flex-end;     /* tombol di pojok kanan */
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn-nav {
            background: #f1c40f;
            color: black;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-nav:hover {
            background: #d4ac0d;
        }

        /* ===================== TABLE ===================== */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #1a1a1a;
            box-shadow: 0 0 20px rgba(255,255,255,0.1);
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #333;
        }

        th {
            background: #f1c40f;
            color: black;
        }

        h1 {
            margin-bottom: 10px;
            color: #f1c40f;
        }
    </style>
</head>
<body>

<h1>📊 Rekap Transaksi</h1>

<!-- ===================== NAVIGATION BUTTONS ===================== -->
<div class="top-nav">
    <a href="owner_index.php" class="btn-nav">Dashboard</a>
    <a href="../logout.php" class="btn-nav" onclick="return confirm('Yakin logout?')">Logout</a>
</div>

<table>
    <tr>
        <th>No</th>
        <th>ID Kendaraan</th>
        <th>Waktu Masuk</th>
        <th>Waktu Keluar</th>
        <th>Durasi (Jam)</th>
        <th>Total Bayar</th>
        <th>Status</th>
        <th>ID User</th>
        <th>ID Area</th>
    </tr>

    <?php
    $no = 1;

    $query = mysqli_query($koneksi, "SELECT * FROM tb_transaksi ORDER BY id_parkir DESC");

    while ($data = mysqli_fetch_assoc($query)) {
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['id_kendaraan']; ?></td>
            <td><?= $data['waktu_masuk']; ?></td>
            <td><?= $data['waktu_keluar']; ?></td>
            <td><?= $data['durasi_jam']; ?> Jam</td>
            <td>Rp <?= number_format($data['biaya_total'], 0, ',', '.'); ?></td>
            <td><?= ucfirst($data['status']); ?></td>
            <td><?= $data['id_user']; ?></td>
            <td><?= $data['id_area']; ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
