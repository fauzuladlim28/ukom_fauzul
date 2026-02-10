<?php
session_start();
include('koneksi.php');

/* ================= PROTEKSI ADMIN ================= */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$nama_user_login = $_SESSION['nama_user'] ?? $_SESSION['username'];

/* ================= HAPUS USER (HARD DELETE) ================= */
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    
    $cek = mysqli_query($koneksi, "SELECT username FROM tb_user WHERE id_user='$id'");
    $d_cek = mysqli_fetch_assoc($cek);
    
    if ($d_cek) {
        $user_lama = $d_cek['username'];
        $sql = "DELETE FROM tb_user WHERE id_user = '$id'";

        if (mysqli_query($koneksi, $sql)) {
            $aktivitas = "Menghapus permanen user: $user_lama";
            mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) VALUES ('$aktivitas', NOW(), '$nama_user_login')");
            header("Location: user.php?pesan=berhasil_hapus");
        } else {
            header("Location: user.php?pesan=gagal_hapus_relasi");
        }
    }
    exit;
}

/* ================= TAMBAH & UPDATE ================= */
if (isset($_POST['simpan'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];  
    $role     = $_POST['role'];
    $status   = $_POST['status_aktif'];

    if (mysqli_query($koneksi, "INSERT INTO tb_user (nama_lengkap, username, password, role, status_aktif, status_login)
              VALUES ('$nama', '$username', '$password', '$role', '$status', 'offline')")) {
        
        // --- LOGIKA LOG MASUK ---
        $aktivitas = "Menambah user baru: $username ($role)";
        mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) VALUES ('$aktivitas', NOW(), '$nama_user_login')");
    }

    header("Location: user.php");
    exit;
}

if (isset($_POST['update'])) {
    $id       = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role     = $_POST['role'];
    $status   = $_POST['status_aktif'];

    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $sql = "UPDATE tb_user SET nama_lengkap='$nama', username='$username', password='$password', role='$role', status_aktif='$status' WHERE id_user='$id'";
    } else {
        $sql = "UPDATE tb_user SET nama_lengkap='$nama', username='$username', role='$role', status_aktif='$status' WHERE id_user='$id'";
    }

    if (mysqli_query($koneksi, $sql)) {
        // --- LOGIKA LOG MASUK ---
        $aktivitas = "Mengubah data user: $username";
        mysqli_query($koneksi, "INSERT INTO tb_log_aktivitas (aktivitas, waktu_aktivitas, nama_user) VALUES ('$aktivitas', NOW(), '$nama_user_login')");
    }

    header("Location: user.php");
    exit;
}

/* ================= AMBIL DATA ================= */
$edit = false;
$e = [];
if (isset($_GET['edit'])) {
    $edit = true;
    $id_edit = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $ambil = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id_edit'");
    $e = mysqli_fetch_assoc($ambil);
}

$data = mysqli_query($koneksi, "SELECT * FROM tb_user ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User Sistem</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        body { background: #121212; color: white; font-family: sans-serif; margin: 0; }
        /* Garis strip kuning hitam di atas */
        .top-strip { height: 10px; background: repeating-linear-gradient(45deg, #f1c40f, #f1c40f 10px, #000 10px, #000 20px); }
        
        .top-bar { background: #1a1a1a; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; }
        .user-info { font-size: 14px; }
        
        /* Gaya tombol navigasi sesuai gambar */
        .top-action { display: flex; gap: 10px; }
        .btn-log { background: #e67e22; color: white; padding: 6px 15px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 14px; }
        .btn-nav { background: #f1c40f; color: black; padding: 6px 15px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 14px; }
        
        .container { padding: 30px; }
        .card { background: #1a1a1a; border: 1px solid #f1c40f; border-radius: 10px; padding: 25px; margin-bottom: 30px; }
        .card-title { text-align: center; color: #f1c40f; margin-top: 0; text-transform: uppercase; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #f1c40f; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 12px; background: #222; border: 1px solid #444; color: white; border-radius: 5px; box-sizing: border-box; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th { background: #f1c40f; color: black; padding: 12px; font-weight: bold; }
        table td { border-bottom: 1px solid #333; padding: 12px; text-align: center; background: #1a1a1a; }
        
        .badge-aktif { background: #27ae60; color: white; padding: 3px 10px; border-radius: 4px; font-size: 11px; }
        .badge-nonaktif { background: #e74c3c; color: white; padding: 3px 10px; border-radius: 4px; font-size: 11px; }
        
        .btn-edit { background: #3498db; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-hapus { background: #e74c3c; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-simpan { background: #f1c40f; color: black; border: none; padding: 12px; font-weight: bold; cursor: pointer; border-radius: 5px; width: auto; min-width: 150px; display: block; margin: 20px auto 0; }
    </style>
</head>
<body>

<div class="top-strip"></div>
<div class="top-bar">
    <div class="user-info">Login sebagai: <b><?= $_SESSION['username']; ?></b></div>
    <div class="top-action">
        <a href="log_aktivitas.php" class="btn-log">Lihat Log</a>
        <a href="index.php" class="btn-nav">Dashboard</a>
        <a href="../logout.php" class="btn-nav" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h3 class="card-title"><?= $edit ? "Edit Pengguna" : "Tambah Pengguna Baru"; ?></h3>
        <form method="POST">
            <input type="hidden" name="id_user" value="<?= $edit ? $e['id_user'] : '' ?>">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= $edit ? $e['nama_lengkap'] : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= $edit ? $e['username'] : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" <?= $edit ? '' : 'required' ?> placeholder="<?= $edit ? 'Kosongkan jika tidak diubah' : '' ?>">
            </div>
            <div class="form-group">
                <label>Hak Akses (Role)</label>
                <select name="role">
                    <option value="admin" <?= ($edit && $e['role']=='admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="petugas" <?= ($edit && $e['role']=='petugas') ? 'selected' : '' ?>>Petugas</option>
                    <option value="owner" <?= ($edit && $e['role']=='owner') ? 'selected' : '' ?>>Owner</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status Akun</label>
                <select name="status_aktif">
                    <option value="1" <?= ($edit && $e['status_aktif']==1) ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= ($edit && $e['status_aktif']==0) ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn-simpan">SIMPAN USER</button>
        </form>
    </div>

    <div class="card">
        <h3 class="card-title">Daftar Pengguna Sistem</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status Akun</th>
                    <th>Status Login</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['nama_lengkap']; ?></td>
                    <td><?= $d['username']; ?></td>
                    <td><?= ucfirst($d['role']); ?></td>
                    <td>
                        <?= $d['status_aktif'] == 1 ? '<span class="badge-aktif">Aktif</span>' : '<span class="badge-nonaktif">Nonaktif</span>'; ?>
                    </td>
                    <td><?= ucfirst($d['status_login']); ?></td>
                    <td>
                        <a href="?edit=<?= $d['id_user']; ?>" class="btn-edit">Edit</a>
                        <a href="?hapus=<?= $d['id_user']; ?>" class="btn-hapus" onclick="return confirm('Hapus PERMANEN?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>