<?php
session_start();
include('koneksi.php');

// 1. Proteksi Halaman
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}

// Tambahkan kolom status_kendaraan secara otomatis jika belum ada
$check_column = mysqli_query($koneksi, "SHOW COLUMNS FROM tb_kendaraan LIKE 'status_kendaraan'");
if (mysqli_num_rows($check_column) == 0) {
    mysqli_query($koneksi, "ALTER TABLE tb_kendaraan ADD COLUMN status_kendaraan ENUM('aktif', 'dihapus') DEFAULT 'aktif'");
}

// Data user untuk log
$id_user_login   = $_SESSION['id_user'] ?? 0;
$nama_user_login = $_SESSION['username'] ?? $_SESSION['role']; 

$error_msg = ""; // Variabel untuk menyimpan pesan error

/* ================= TAMBAH DATA ================= */
if (isset($_POST['simpan'])) {
    $plat    = strtoupper(mysqli_real_escape_string($koneksi, $_POST['plat_nomor']));
    $jenis   = $_POST['jenis_kendaraan'];
    $warna   = mysqli_real_escape_string($koneksi, $_POST['warna']);
    $pemilik = mysqli_real_escape_string($koneksi, $_POST['pemilik']);
    $merek   = mysqli_real_escape_string($koneksi, $_POST['merek_kendaraan']);

    // VALIDASI: Cek apakah plat nomor sudah ada (yang statusnya aktif)
    $cek_plat = mysqli_query($koneksi, "SELECT plat_nomor FROM tb_kendaraan WHERE plat_nomor = '$plat' AND status_kendaraan = 'aktif'");
    
    if (mysqli_num_rows($cek_plat) > 0) {
        $error_msg = "Gagal! Plat nomor $plat sudah terdaftar di sistem.";
    } else {
        $query = "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, merek_kendaraan, id_user, status_kendaraan)
                  VALUES ('$plat', '$jenis', '$warna', '$pemilik', '$merek', '$id_user_login', 'aktif')";

        if (mysqli_query($koneksi, $query)) {
            $aktivitas = "Input kendaraan baru: $plat ($jenis)";
            mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user)
                                    VALUES ('$aktivitas', NOW(), '$nama_user_login')");
            header("Location: crud_kendaraan.php");
            exit;
        }
    }
}

/* ================= HAPUS (SOFT DELETE) ================= */
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);

    $ambil_info = mysqli_query($koneksi, "SELECT plat_nomor FROM tb_kendaraan WHERE id_kendaraan='$id'");
    $data_lama  = mysqli_fetch_assoc($ambil_info);
    $plat_log   = $data_lama['plat_nomor'] ?? 'Unknown';

    $cek_transaksi = mysqli_query($koneksi, "SELECT id_kendaraan FROM tb_transaksi WHERE id_kendaraan='$id'");
    
    if (mysqli_num_rows($cek_transaksi) > 0) {
        $q_hapus = "UPDATE tb_kendaraan SET status_kendaraan='dihapus' WHERE id_kendaraan='$id'";
    } else {
        $q_hapus = "DELETE FROM tb_kendaraan WHERE id_kendaraan='$id'";
    }

    if (mysqli_query($koneksi, $q_hapus)) {
        $aktivitas = "Menghapus kendaraan: $plat_log";
        mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user)
                                VALUES ('$aktivitas', NOW(), '$nama_user_login')");
    }

    header("Location: crud_kendaraan.php");
    exit;
}

/* ================= EDIT (Ambil Data) ================= */
$edit = false;
$e = [];
if (isset($_GET['edit'])) {
    $edit = true;
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $ambil = mysqli_query($koneksi, "SELECT * FROM tb_kendaraan WHERE id_kendaraan='$id'");
    $e = mysqli_fetch_assoc($ambil);
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {
    $id      = $_POST['id_kendaraan'];
    $plat    = strtoupper(mysqli_real_escape_string($koneksi, $_POST['plat_nomor']));
    $jenis   = $_POST['jenis_kendaraan'];
    $warna   = mysqli_real_escape_string($koneksi, $_POST['warna']);
    $pemilik = mysqli_real_escape_string($koneksi, $_POST['pemilik']);
    $merek   = mysqli_real_escape_string($koneksi, $_POST['merek_kendaraan']);

    // VALIDASI: Cek plat nomor duplikat kecuali milik ID ini sendiri
    $cek_plat = mysqli_query($koneksi, "SELECT plat_nomor FROM tb_kendaraan WHERE plat_nomor = '$plat' AND id_kendaraan != '$id' AND status_kendaraan = 'aktif'");

    if (mysqli_num_rows($cek_plat) > 0) {
        $error_msg = "Gagal! Plat nomor $plat sudah digunakan kendaraan lain.";
        // Tetap di mode edit
        $edit = true;
        $ambil = mysqli_query($koneksi, "SELECT * FROM tb_kendaraan WHERE id_kendaraan='$id'");
        $e = mysqli_fetch_assoc($ambil);
    } else {
        $query = "UPDATE tb_kendaraan SET
                  plat_nomor='$plat',
                  jenis_kendaraan='$jenis',
                  warna='$warna',
                  pemilik='$pemilik',
                  merek_kendaraan='$merek'
                  WHERE id_kendaraan='$id'";

        if (mysqli_query($koneksi, $query)) {
            $aktivitas = "Mengupdate data kendaraan: $plat";
            mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user)
                                    VALUES ('$aktivitas', NOW(), '$nama_user_login')");
            header("Location: crud_kendaraan.php");
            exit;
        }
    }
}

/* ================= TAMPIL DATA ================= */
$data = mysqli_query($koneksi, "SELECT * FROM tb_kendaraan WHERE status_kendaraan = 'aktif' ORDER BY id_kendaraan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Parkir - Manajemen Kendaraan</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        body { background-color: #121212; color: white; font-family: Arial, sans-serif; margin: 0; }
        .top-strip { height: 8px; background: repeating-linear-gradient(45deg, #f1c40f, #f1c40f 10px, #000 10px, #000 20px); }
        .top-bar { background: #1a1a1a; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; }
        .btn-nav { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 13px; margin-left: 5px; color: black; border: none; cursor: pointer; }
        .btn-orange { background: #e67e22; color: white; }
        .btn-yellow { background: #f1c40f; }
        
        .container { padding: 20px; }
        .card { background: #1a1a1a; border: 1px solid #f1c40f; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .card-title { text-align: center; color: #f1c40f; font-size: 18px; margin-top: 0; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #ccc; }
        .form-group input, .form-group select { width: 100%; padding: 10px; background: #222; border: 1px solid #444; color: white; border-radius: 4px; box-sizing: border-box; }
        
        .btn-simpan { background: #f1c40f; color: black; border: none; padding: 10px 20px; font-weight: bold; cursor: pointer; border-radius: 4px; width: 100%; max-width: 200px; display: block; margin: 20px auto 0; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #1a1a1a; }
        table th { background: #f1c40f; color: black; padding: 12px; }
        table td { border: 1px solid #333; padding: 10px; text-align: center; }
        
        .badge-plat { background: #2c3e50; color: #f1c40f; padding: 4px 8px; border-radius: 3px; font-family: 'Courier New', monospace; font-weight: bold; }
        .btn-edit { background: #3498db; color: white; padding: 4px 8px; border-radius: 3px; text-decoration: none; font-size: 12px; }
        .btn-hapus { background: #e74c3c; color: white; padding: 4px 8px; border-radius: 3px; text-decoration: none; font-size: 12px; }
        
        /* Style Tambahan untuk Pesan Error */
        .alert-error { background: #e74c3c; color: white; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<div class="top-strip"></div>

<div class="top-bar">
    <div class="user-info">Login sebagai: <b><?= $_SESSION['role']; ?></b></div>
    <div class="top-action">
        <a href="log_aktivitas.php" class="btn-nav btn-orange">Lihat Log</a>
        <a href="index.php" class="btn-nav btn-yellow">Dashboard</a>
        <a href="../logout.php" class="btn-nav btn-yellow" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </div>
</div>

<div class="container">
    <?php if ($error_msg != ""): ?>
        <div class="alert-error"><?= $error_msg; ?></div>
    <?php endif; ?>

    <div class="card">
        <h3 class="card-title"><?= $edit ? "Edit Data Kendaraan" : "Input Kendaraan Masuk"; ?></h3>
        <form method="POST">
            <input type="hidden" name="id_kendaraan" value="<?= $edit ? $e['id_kendaraan'] : '' ?>">
            
            <div class="form-group">
                <label>Plat Nomor</label>
                <input type="text" name="plat_nomor" value="<?= $edit ? $e['plat_nomor'] : '' ?>" required style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label>Merek</label>
                <input type="text" name="merek_kendaraan" value="<?= $edit ? $e['merek_kendaraan'] : '' ?>" required placeholder="Contoh: Alpart">
            </div>

            <div class="form-group">
                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Motor" <?= $edit && $e['jenis_kendaraan']=='Motor' ? 'selected' : '' ?>>Motor</option>
                    <option value="Mobil" <?= $edit && $e['jenis_kendaraan']=='Mobil' ? 'selected' : '' ?>>Mobil</option>
                </select>
            </div>

            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="warna" value="<?= $edit ? $e['warna'] : '' ?>" required>
            </div>

            <div class="form-group">
                <label>Pemilik</label>
                <input type="text" name="pemilik" value="<?= $edit ? $e['pemilik'] : '' ?>" required>
            </div>

            <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn-simpan">
                <?= $edit ? 'UPDATE DATA' : 'SIMPAN KENDARAAN' ?>
            </button>
        </form>
    </div>

    <div class="card">
        <h3 class="card-title">Daftar Kendaraan Terdaftar</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Plat Nomor</th>
                    <th>Merek</th>
                    <th>Jenis</th>
                    <th>Warna</th>
                    <th>Pemilik</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d=mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><span class="badge-plat"><?= strtoupper($d['plat_nomor']); ?></span></td>
                    <td><?= $d['merek_kendaraan']; ?></td>
                    <td><?= $d['jenis_kendaraan']; ?></td>
                    <td><?= $d['warna']; ?></td>
                    <td><?= $d['pemilik']; ?></td>
                    <td>
                        <a href="?edit=<?= $d['id_kendaraan']; ?>" class="btn-edit">Edit</a>
                        <a href="?hapus=<?= $d['id_kendaraan']; ?>" class="btn-hapus" onclick="return confirm('Hapus data kendaraan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>