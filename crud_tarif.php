<?php
session_start();
include('koneksi.php');

// 1. Proteksi Halaman
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}

// Data user untuk log
$id_user_login   = $_SESSION['id_user'] ?? 0; 
$nama_user_login = $_SESSION['username'];

// Variable untuk pesan
$pesan = "";
$tipe_pesan = ""; // success, error, warning

/* ================== TAMBAH DATA ================== */
if (isset($_POST['simpan'])) {
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_kendaraan']);
    $tarif = mysqli_real_escape_string($koneksi, $_POST['tarif_per_jam']);
    $merk  = mysqli_real_escape_string($koneksi, $_POST['merk_kendaraan']);

    $query = "
        INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam, merk_kendaraan) 
        VALUES ('$jenis','$tarif','$merk')
    ";
    
    if (mysqli_query($koneksi, $query)) {
        // Log aktivitas
        $aktivitas = mysqli_real_escape_string($koneksi, "Menambah tarif baru: $jenis ($merk) - Rp $tarif");
        mysqli_query($koneksi, "
            INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user)
            VALUES ('$aktivitas', NOW(), '$nama_user_login')
        ");
        
        $pesan = "Tarif berhasil ditambahkan!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal menambahkan tarif!";
        $tipe_pesan = "error";
    }
}

/* ================== HAPUS ================== */
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);

    // Cek apakah tarif ini masih digunakan di transaksi
    $cek_transaksi = mysqli_query($koneksi, "
        SELECT COUNT(*) as jumlah 
        FROM tb_transaksi 
        WHERE id_tarif='$id'
    ");
    $data_transaksi = mysqli_fetch_assoc($cek_transaksi);
    
    if ($data_transaksi['jumlah'] > 0) {
        // Tarif masih digunakan, tidak bisa dihapus
        $pesan = "Tarif tidak dapat dihapus karena masih digunakan dalam " . $data_transaksi['jumlah'] . " transaksi!";
        $tipe_pesan = "warning";
    } else {
        // Ambil data tarif untuk log
        $cek = mysqli_query($koneksi, "SELECT jenis_kendaraan, merk_kendaraan FROM tb_tarif WHERE id_tarif='$id'");
        $d_cek = mysqli_fetch_assoc($cek);
        $jenis_lama = $d_cek['jenis_kendaraan'];
        $merk_lama = $d_cek['merk_kendaraan'];

        // Hapus tarif
        if (mysqli_query($koneksi, "DELETE FROM tb_tarif WHERE id_tarif='$id'")) {
            // Log aktivitas
            $aktivitas = mysqli_real_escape_string($koneksi, "Menghapus tarif kendaraan: $jenis_lama ($merk_lama)");
            mysqli_query($koneksi, "
                INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) 
                VALUES ('$aktivitas', NOW(), '$nama_user_login')
            ");
            
            $pesan = "Tarif berhasil dihapus!";
            $tipe_pesan = "success";
        } else {
            $pesan = "Gagal menghapus tarif!";
            $tipe_pesan = "error";
        }
    }
    
    // Redirect dengan pesan
    $_SESSION['pesan'] = $pesan;
    $_SESSION['tipe_pesan'] = $tipe_pesan;
    header("Location: crud_tarif.php");
    exit;
}

/* ================== AMBIL DATA EDIT ================== */
$edit = false;
$e = [];
if (isset($_GET['edit'])) {
    $edit = true;
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);

    $ambil = mysqli_query($koneksi, "SELECT * FROM tb_tarif WHERE id_tarif='$id'");
    $e = mysqli_fetch_assoc($ambil);
}

/* ================== UPDATE ================== */
if (isset($_POST['update'])) {
    $id    = mysqli_real_escape_string($koneksi, $_POST['id_tarif']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_kendaraan']);
    $tarif = mysqli_real_escape_string($koneksi, $_POST['tarif_per_jam']);
    $merk  = mysqli_real_escape_string($koneksi, $_POST['merk_kendaraan']);

    $query = "
        UPDATE tb_tarif 
        SET jenis_kendaraan='$jenis', tarif_per_jam='$tarif', merk_kendaraan='$merk'
        WHERE id_tarif='$id'
    ";
    
    if (mysqli_query($koneksi, $query)) {
        $aktivitas = mysqli_real_escape_string($koneksi, "Mengubah tarif $jenis menjadi Rp $tarif");
        mysqli_query($koneksi, "
            INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) 
            VALUES ('$aktivitas', NOW(), '$nama_user_login')
        ");
        
        $pesan = "Tarif berhasil diupdate!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal mengupdate tarif!";
        $tipe_pesan = "error";
    }
}

// Ambil pesan dari session (untuk redirect)
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    $tipe_pesan = $_SESSION['tipe_pesan'];
    unset($_SESSION['pesan']);
    unset($_SESSION['tipe_pesan']);
}

/* ================== TAMPIL DATA ================== */
$data = mysqli_query($koneksi, "SELECT * FROM tb_tarif ORDER BY id_tarif DESC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Tarif Parkir</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
    </style>
</head>
<body>

<div class="top-strip"></div>
<div class="top-bar">
    <div class="user-info">Login sebagai: <b><?= $_SESSION['role']; ?></b></div>
    <div class="top-action">
        <a href="log_aktivitas.php" class="btn-nav" style="background:#e67e22;color:white;">Lihat Log</a>
        <a href="index.php" class="btn-nav">Dashboard</a>
        <a href="../logout.php" class="btn-nav" onclick="return confirm('Logout?')">Logout</a>
    </div>
</div>

<div class="container">
    
    <?php if (!empty($pesan)): ?>
        <div class="alert alert-<?= $tipe_pesan; ?>">
            <?= $pesan; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3 class="card-title"><?= $edit ? "Edit Tarif Parkir" : "Tambah Tarif Parkir"; ?></h3>

        <form method="POST">
            <input type="hidden" name="id_tarif" value="<?= $edit ? $e['id_tarif'] : '' ?>">

            <div class="form-group">
                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan" required>
                    <option value="">-- Pilih --</option>
                    <option value="Motor" <?= $edit && $e['jenis_kendaraan']=='Motor' ? 'selected' : '' ?>>Motor</option>
                    <option value="Mobil" <?= $edit && $e['jenis_kendaraan']=='Mobil' ? 'selected' : '' ?>>Mobil</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tarif / Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" value="<?= $edit ? $e['tarif_per_jam'] : '' ?>" required>
            </div>

            <div class="form-group">
                <label>Merk/Keterangan</label>
                <input type="text" name="merk_kendaraan" value="<?= $edit ? $e['merk_kendaraan'] : '' ?>">
            </div>

            <div class="tombol-group" style="text-align: center;">
                <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn-simpan">
                    <?= $edit ? 'Update' : 'Simpan' ?>
                </button>

                <?php if ($edit) : ?>
                    <a href="crud_tarif.php" class="btn-batal">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <h3 class="card-title">Data Tarif Parkir</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Kendaraan</th>
                    <th>Tarif / Jam</th>
                    <th>Merk / Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while ($d = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['jenis_kendaraan']); ?></td>
                    <td>Rp <?= number_format($d['tarif_per_jam'], 0, ',', '.'); ?></td>
                    <td><?= htmlspecialchars($d['merk_kendaraan'] ?: '-'); ?></td>
                    <td>
                        <a href="?edit=<?= $d['id_tarif']; ?>" class="btn-edit">Edit</a>
                        <a href="?hapus=<?= $d['id_tarif']; ?>" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus tarif ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>