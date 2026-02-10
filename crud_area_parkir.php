<?php
session_start();
include('koneksi.php');

// 1. Proteksi Halaman
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}

$nama_user_login = $_SESSION['username'] ?? $_SESSION['role'];

/* =============== LOGIKA CRUD =============== */
if (isset($_POST['simpan']) || isset($_POST['update'])) {
    $nama = "Mall of Cilegon"; 
    $kap  = $_POST['kapasitas'];
    $ter  = $_POST['terisi'];
    
    if (isset($_POST['update'])) {
        $id = $_POST['id_area'];
        $q  = "UPDATE tb_area_parkir SET nama_area='$nama', kapasitas='$kap', terisi='$ter' WHERE id_area='$id'";
        $aktivitas = "Mengupdate data area parkir (ID: $id)";
    } else {
        $q  = "INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi) VALUES ('$nama', '$kap', '$ter')";
        $aktivitas = "Menambah area parkir baru: $nama";
    }
    
    if (mysqli_query($koneksi, $q)) {
        // --- CATAT KE LOG ---
        mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) 
                                VALUES ('$aktivitas', NOW(), '$nama_user_login')");
        
        header("Location: crud_area_parkir.php");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Ambil info area sebelum dihapus untuk catatan log
    $ambil_info = mysqli_query($koneksi, "SELECT nama_area FROM tb_area_parkir WHERE id_area='$id'");
    $data_lama  = mysqli_fetch_assoc($ambil_info);
    $nama_area_log = $data_lama['nama_area'] ?? 'Area Tidak Diketahui';

    // Hapus relasi di transaksi dulu agar tidak error foreign key
    mysqli_query($koneksi, "DELETE FROM tb_transaksi WHERE id_area='$id'");
    
    if (mysqli_query($koneksi, "DELETE FROM tb_area_parkir WHERE id_area='$id'")) {
        // --- CATAT KE LOG HAPUS ---
        $aktivitas = "Menghapus area parkir: $nama_area_log";
        mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) 
                                VALUES ('$aktivitas', NOW(), '$nama_user_login')");
    }
    
    header("Location: crud_area_parkir.php");
    exit;
}

/* =============== EDIT DATA =============== */
$edit = false; $e = [];
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $e = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_area_parkir WHERE id_area='$id'"));
}

$data = mysqli_query($koneksi, "SELECT * FROM tb_area_parkir ORDER BY id_area DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Area Parkir</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        /* CSS UNTUK STRIP KUNING HITAM */
        .top-strip {
            height: 20px;
            background: repeating-linear-gradient(
                45deg,
                #f1c40f,
                #f1c40f 20px,
                #222 20px,
                #222 40px
            ); 
            width: 100%;
        }

        /* CSS TOMBOL NAVIGASI */
        .top-bar {
            background-color: #1a1a1a;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-nav {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            font-size: 16px;
            margin-left: 10px;
            border: none;
            transition: 0.3s;
        }

        .btn-log { background-color: #e67e22; color: white; }
        .btn-dash { background-color: #f1c40f; color: black; }
        .btn-out { background-color: #f1c40f; color: black; }

        .btn-nav:hover { opacity: 0.8; transform: translateY(-2px); }

        /* CSS KAPSUL TENGAH */
        .kapsul-container {
            width: 100%;
            background-color: #222; 
            border-radius: 50px;
            height: 24px;
            position: relative;
            border: 1px solid #444;
            overflow: hidden;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.5);
        }
        
        .kapsul-bar {
            height: 100%;
            border-radius: 50px;
            transition: width 1s ease-in-out;
            background: linear-gradient(to bottom, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 50%, rgba(0,0,0,0.2) 100%);
        }

        .kapsul-text {
            position: absolute;
            width: 100%;
            text-align: center;
            top: 0;
            left: 0;
            font-size: 13px;
            line-height: 24px;
            font-weight: bold;
            color: #fff;
            z-index: 2;
            text-shadow: 1px 1px 2px #000;
        }

        input[readonly] {
            background-color: #1a1a1a !important;
            color: #f1c40f !important;
            border: 1px solid #333 !important;
        }
    </style>
</head>
<body>

<div class="top-strip"></div>

<div class="top-bar">
    <div class="user-info" style="color: white;">Login sebagai: <b><?= $_SESSION['role']; ?></b></div>
    <div class="top-action">
        <a href="log_aktivitas.php" class="btn-nav btn-log">Lihat Log</a>
        <a href="index.php" class="btn-nav btn-dash">Dashboard</a>
        <a href="../logout.php" class="btn-nav btn-out" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card" style="margin-top: 20px;">
        <h3 class="card-title"><?= $edit ? "Edit Area" : "Tambah Area"; ?></h3>
        <form method="POST">
            <input type="hidden" name="id_area" value="<?= $edit ? $e['id_area'] : '' ?>">
            <div class="form-group">
                <label>Nama Area</label>
                <input type="text" value="Mall of Cilegon" readonly>
            </div>
            <div class="form-group">
                <label>Kapasitas</label>
                <input type="number" name="kapasitas" value="<?= $edit ? $e['kapasitas'] : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Terisi</label>
                <input type="number" name="terisi" value="<?= $edit ? $e['terisi'] : '0' ?>" required>
            </div>
            <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn-simpan" style="background:#f1c40f; color:black; font-weight:bold; cursor:pointer; padding:10px 20px; border-radius:5px; border:none; display: block; margin: 0 auto;">
                <?= $edit ? 'Update Data' : 'Simpan Data' ?>
            </button>
        </form>
    </div>

    <div class="card">
        <h3 class="card-title">Data Lokasi Parkir</h3>
        <table>
            <thead>
                <tr style="background: #f1c40f; color: #000;">
                    <th>No</th>
                    <th>Nama Area</th>
                    <th>Kapasitas</th>
                    <th>Terisi</th>
                    <th>Sisa Slot</th>
                    <th width="200">Sisa Area</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d = mysqli_fetch_assoc($data)) { 
                    $sisa = $d['kapasitas'] - $d['terisi'];
                    $persen = ($d['kapasitas'] > 0) ? ($sisa / $d['kapasitas']) * 100 : 0;

                    // --- LOGIKA 3 ZONA WARNA ---
                    if ($persen < 10) {
                        $warna = "#ff4d4d"; // MERAH (Kritis)
                    } elseif ($persen <= 30) {
                        $warna = "#f1c40f"; // KUNING (Peringatan)
                    } else {
                        $warna = "#2ecc71"; // HIJAU (Aman)
                    }
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['nama_area']; ?></td>
                    <td><?= $d['kapasitas']; ?></td>
                    <td><?= $d['terisi']; ?></td>
                    <td style="color: #f1c40f; font-weight: bold;"><?= $sisa; ?></td>
                    <td>
                        <div class="kapsul-container">
                            <div class="kapsul-bar" style="width: <?= $persen; ?>%; background-color: <?= $warna; ?>;"></div>
                            <span class="kapsul-text"><?= number_format($persen, 1); ?>%</span>
                        </div>
                    </td>
                    <td>
                        <a href="?edit=<?= $d['id_area']; ?>" style="background:#3498db; color:white; padding:5px 10px; border-radius:4px; text-decoration:none; font-size:12px;">Edit</a>
                        <a href="?hapus=<?= $d['id_area']; ?>" style="background:#e74c3c; color:white; padding:5px 10px; border-radius:4px; text-decoration:none; font-size:12px;" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>