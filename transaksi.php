<?php
session_start();
require 'koneksi.php';

// Set timezone agar waktu akurat
date_default_timezone_set('Asia/Jakarta');

/* ================== CEK LOGIN PETUGAS ================== */
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}

$id_user_login = $_SESSION['id_user'];
$nama_user     = $_SESSION['username'];

/* ================== FUNGSI LOG ================== */
function simpanLog($koneksi, $id_user, $aksi) {
    $waktu = date('Y-m-d H:i:s');
    $koneksi->query("INSERT INTO tb_log_aktivitas(id_user, aktivitas, waktu_aktivitas) 
                     VALUES('$id_user', '$aksi', '$waktu')");
}

/* ================== SIMPAN TRANSAKSI (REAL-TIME MASUK) ================== */
if (isset($_POST['simpan'])) {
    $id_kendaraan = $_POST['id_kendaraan'];
    $id_tarif     = $_POST['id_tarif'];
    $id_area      = $_POST['id_area'];
    $waktu_masuk  = date('Y-m-d H:i:s'); // Waktu otomatis saat klik simpan

    $koneksi->query("INSERT INTO tb_transaksi(id_kendaraan, id_tarif, id_area, waktu_masuk, status, id_user)
                     VALUES('$id_kendaraan', '$id_tarif', '$id_area', '$waktu_masuk', 'masuk', '$id_user_login')");

    simpanLog($koneksi, $id_user_login, "Tambah transaksi baru");
    header("Location: transaksi.php");
    exit;
}

/* ================== UPDATE TRANSAKSI ================== */
if (isset($_POST['update'])) {
    $idp         = $_POST['id_parkir'];
    $id_kend     = $_POST['id_kendaraan'];
    $id_tarif    = $_POST['id_tarif'];
    $id_area     = $_POST['id_area'];
    $waktu_masuk = $_POST['waktu_masuk'];

    $koneksi->query("UPDATE tb_transaksi 
                     SET id_kendaraan='$id_kend', id_tarif='$id_tarif', id_area='$id_area',
                         waktu_masuk='$waktu_masuk'
                     WHERE id_parkir='$idp'");

    simpanLog($koneksi, $id_user_login, "Edit transaksi ID $idp");
    header("Location: transaksi.php");
    exit;
}

/* ================== PROSES KELUAR (REAL-TIME KELUAR) ================== */
$struk = null;
if (isset($_GET['keluar'])) {
    $id = $_GET['keluar'];

    $q = $koneksi->query("
        SELECT t.*, k.plat_nomor, a.nama_area, tr.jenis_kendaraan, tr.tarif_per_jam
        FROM tb_transaksi t 
        JOIN tb_kendaraan k ON t.id_kendaraan=k.id_kendaraan
        JOIN tb_tarif tr ON t.id_tarif=tr.id_tarif
        JOIN tb_area_parkir a ON t.id_area=a.id_area
        WHERE id_parkir='$id'
    ");
    $d = $q->fetch_assoc();

    $waktu_keluar = date('Y-m-d H:i:s'); // Waktu keluar otomatis
    $durasi = ceil((strtotime($waktu_keluar) - strtotime($d['waktu_masuk'])) / 3600);
    if ($durasi <= 0) $durasi = 1;

    $biaya = $durasi * $d['tarif_per_jam'];

    $koneksi->query("UPDATE tb_transaksi 
                     SET waktu_keluar='$waktu_keluar', durasi_jam='$durasi', 
                         biaya_total='$biaya', status='keluar' 
                     WHERE id_parkir='$id'");

    simpanLog($koneksi, $id_user_login, "Kendaraan keluar ID $id");

    header("Location: transaksi.php?struk=$id");
    exit;
}

/* ================== DATA UNTUK STRUK ================== */
if (isset($_GET['struk'])) {
    $id_struk = $_GET['struk'];
    $q_struk = $koneksi->query("
        SELECT t.*, k.plat_nomor, a.nama_area, tr.jenis_kendaraan, tr.tarif_per_jam
        FROM tb_transaksi t 
        JOIN tb_kendaraan k ON t.id_kendaraan=k.id_kendaraan
        JOIN tb_tarif tr ON t.id_tarif=tr.id_tarif
        JOIN tb_area_parkir a ON t.id_area=a.id_area
        WHERE id_parkir='$id_struk'
    ");
    $struk = $q_struk->fetch_assoc();
}

/* ================== HAPUS ================== */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM tb_transaksi WHERE id_parkir='$id'");
    simpanLog($koneksi, $id_user_login, "Hapus transaksi ID $id");
    header("Location: transaksi.php");
    exit;
}

/* ================== EDIT ================== */
$edit = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $q = $koneksi->query("SELECT * FROM tb_transaksi WHERE id_parkir='$id_edit'");
    $edit = $q->fetch_assoc();
}

/* ================== DATA TABEL ================== */
$data_transaksi = $koneksi->query("
    SELECT t.*, k.plat_nomor, k.merek_kendaraan, k.warna, k.pemilik, 
           tr.jenis_kendaraan, tr.tarif_per_jam, a.nama_area
    FROM tb_transaksi t
    LEFT JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
    LEFT JOIN tb_tarif tr ON t.id_tarif = tr.id_tarif
    LEFT JOIN tb_area_parkir a ON t.id_area = a.id_area
    ORDER BY t.id_parkir DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi Parkir - Mall of Cilegon</title>
<link rel="stylesheet" href="admin.css">
<style>
    .top-menu { background: #111; padding: 12px 20px; display: flex; justify-content: flex-end; gap: 10px; border-bottom: 5px solid #f1c40f; }
    .top-btn { background: #f1c40f; color: #000; font-weight: bold; padding: 8px 18px; text-decoration: none; border-radius: 8px; border: 2px solid #000; }
    .wrapper { display:flex; gap:20px; padding: 20px; }
    .struk-box { width:320px; background:#656ba0; border-radius:10px; padding:15px; color: white; }
    .struk-title { text-align:center; font-weight:bold; font-size:18px; text-transform: uppercase; }
    .struk-line { border-bottom:1px dashed #fff; margin:10px 0; }
    .struk-row { display:flex; justify-content:space-between; margin-bottom:5px; font-size: 13px; }
    .btn-simpan, .btn-hapus { padding:8px 12px; border-radius:4px; color:#fff; text-decoration:none; cursor: pointer; border: none; font-weight: bold; }
    
    /* Style untuk dropdown kendaraan yang lebih besar */
    select[name="id_kendaraan"] {
        font-size: 13px;
        padding: 12px;
        line-height: 1.5;
    }
    
    @media print {
        body * { visibility: hidden; }
        #strukArea, #strukArea * { visibility: visible; }
        #strukArea { 
            position: absolute; left: 0; top: 0; width: 58mm; 
            background: white !important; color: black !important; padding: 0;
        }
        .struk-box { background: white !important; color: black !important; width: 100%; border-radius: 0; }
        .struk-line { border-bottom: 1px dashed #000; }
        .no-print { display: none !important; }
    }
</style>

<script>
function updateDateTime() {
    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth()+1).padStart(2,'0');
    const d = String(now.getDate()).padStart(2,'0');
    const h = String(now.getHours()).padStart(2,'0');
    const i = String(now.getMinutes()).padStart(2,'0');
    const input = document.getElementById("waktuMasuk");
    if(input && !input.getAttribute('data-edited')) {
        input.value = `${y}-${m}-${d}T${h}:${i}`;
    }
}
<?php if(!$edit): ?>
setInterval(updateDateTime, 1000);
window.onload = updateDateTime;
<?php endif; ?>
</script>
</head>
<body>

<div class="top-menu no-print">
    <a href="petugas_index.php" class="top-btn">Dashboard</a>
    <a href="../logout.php" class="top-btn">Logout</a>
</div>

<div class="container">
<div class="wrapper">

<div style="flex:1;" class="no-print">
    <div class="card">
    <h3><?= $edit ? "Edit Transaksi ID #".$edit['id_parkir'] : "Tambah Transaksi" ?></h3>
    <form method="POST">
        <input type="hidden" name="id_parkir" value="<?= $edit['id_parkir'] ?? '' ?>">

        <label>Kendaraan</label>
        <select name="id_kendaraan" required>
            <option value="">-- Pilih Kendaraan --</option>
            <?php 
            $qk = $koneksi->query("SELECT * FROM tb_kendaraan WHERE status_kendaraan = 'aktif' ORDER BY plat_nomor ASC");
            while($k=$qk->fetch_assoc()): ?>
            <option value="<?= $k['id_kendaraan'] ?>" <?= ($edit && $edit['id_kendaraan'] == $k['id_kendaraan']) ? 'selected':'' ?>>
                <?= strtoupper($k['plat_nomor']) ?> | <?= $k['merek_kendaraan'] ?> | <?= $k['warna'] ?> | <?= $k['pemilik'] ?>
            </option>
            <?php endwhile; ?>
        </select>

        <label>Tarif</label>
        <select name="id_tarif" required>
            <?php 
            $qt = $koneksi->query("SELECT * FROM tb_tarif");
            while($r=$qt->fetch_assoc()): ?>
            <option value="<?= $r['id_tarif'] ?>" <?= ($edit && $edit['id_tarif']==$r['id_tarif'])?'selected':'' ?>>
                <?= $r['jenis_kendaraan'] ?> - Rp <?= number_format($r['tarif_per_jam']) ?>
            </option>
            <?php endwhile; ?>
        </select>

        <label>Area Parkir</label>
        <select name="id_area" required>
            <?php 
            $qa = $koneksi->query("SELECT * FROM tb_area_parkir");
            while($ar=$qa->fetch_assoc()): ?>
            <option value="<?= $ar['id_area'] ?>" <?= ($edit && $edit['id_area']==$ar['id_area']) || $ar['nama_area'] == 'Mall of Cilegon' ?'selected':'' ?>>
                <?= $ar['nama_area'] ?>
            </option>
            <?php endwhile; ?>
        </select>

        <label>Waktu Masuk</label>
        <input type="datetime-local" id="waktuMasuk" name="waktu_masuk" 
               <?= $edit ? 'data-edited="true"' : '' ?>
               value="<?= $edit ? date('Y-m-d\TH:i', strtotime($edit['waktu_masuk'])) : '' ?>">

        <div style="margin-top:15px;">
            <button name="<?= $edit ? 'update' : 'simpan' ?>" class="btn-simpan" style="background:#27ae60; width:100%;">
                <?= $edit ? "UPDATE TRANSAKSI" : "SIMPAN MASUK" ?>
            </button>
            <?php if($edit): ?>
                <a href="transaksi.php" class="btn-hapus" style="background:#7f8c8d; display:block; text-align:center; margin-top:5px;">BATAL</a>
            <?php endif; ?>
        </div>
    </form>
    </div>

    <div class="card" style="margin-top:20px;">
        <h3>Data Transaksi</h3>
        <table border="1" width="100%" style="border-collapse: collapse; text-align: center;">
            <tr style="background: #f1c40f;">
                <th>ID</th><th>Plat</th><th>Merek</th><th>Warna</th><th>Pemilik</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Status</th><th>Aksi</th>
            </tr>
            <?php while($d=$data_transaksi->fetch_assoc()): ?>
            <tr>
                <td><?= $d['id_parkir'] ?></td>
                <td><b><?= strtoupper($d['plat_nomor']) ?></b></td>
                <td><?= $d['merek_kendaraan'] ?></td>
                <td><?= $d['warna'] ?></td>
                <td><?= $d['pemilik'] ?></td>
                <td><?= $d['nama_area'] ?></td>
                <td><small><?= date('d/m/Y H:i', strtotime($d['waktu_masuk'])) ?></small></td>
                <td><small><?= $d['waktu_keluar'] ? date('d/m/Y H:i', strtotime($d['waktu_keluar'])) : '-' ?></small></td>
                <td><span style="color:<?= $d['status']=='masuk'?'#e67e22':'#27ae60' ?>; font-weight:bold;"><?= strtoupper($d['status']) ?></span></td>
                <td>
                    <?php if($d['status']=='masuk'): ?>
                        <a href="?keluar=<?= $d['id_parkir'] ?>" class="btn-simpan" style="background:#e67e22; font-size:11px;">KELUAR</a>
                        <a href="?edit=<?= $d['id_parkir'] ?>" class="btn-simpan" style="background:#f1c40f; color:black; font-size:11px;">EDIT</a>
                    <?php else: ?>
                        <a href="?struk=<?= $d['id_parkir'] ?>" class="btn-simpan" style="background:#3498db; font-size:11px;">STRUK</a>
                        <a href="?edit=<?= $d['id_parkir'] ?>" class="btn-simpan" style="background:#f1c40f; color:black; font-size:11px;">EDIT</a>
                    <?php endif; ?>
                    <a href="?hapus=<?= $d['id_parkir'] ?>" onclick="return confirm('Hapus transaksi ini?')" class="btn-hapus" style="background:#c0392b; font-size:11px;">HAPUS</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<div id="strukArea">
    <div class="struk-box">
    <?php if($struk): ?>
        <div class="struk-title">Mall of Cilegon</div>
        <div style="text-align:center; font-size:10px;">Struk Parkir Kendaraan</div>
        <div class="struk-line"></div>
        <div class="struk-row"><span>ID Transaksi</span><span>#<?= $struk['id_parkir'] ?></span></div>
        <div class="struk-row"><span>No. Plat</span><span><?= strtoupper($struk['plat_nomor']) ?></span></div>
        <div class="struk-row"><span>Jenis</span><span><?= $struk['jenis_kendaraan'] ?></span></div>
        <div class="struk-row"><span>Area</span><span><?= $struk['nama_area'] ?></span></div>
        <div class="struk-line"></div>
        <div class="struk-row"><span>Masuk</span><span><?= date('d/m/Y H:i', strtotime($struk['waktu_masuk'])) ?></span></div>
        <div class="struk-row"><span>Keluar</span><span><?= date('d/m/Y H:i', strtotime($struk['waktu_keluar'])) ?></span></div>
        <div class="struk-row"><span>Durasi</span><span><?= $struk['durasi_jam'] ?> Jam</span></div>
        <div class="struk-line"></div>
        <div class="struk-row" style="font-weight:bold; font-size:15px;">
            <span>TOTAL BIAYA</span><span>Rp <?= number_format($struk['biaya_total']) ?></span>
        </div>
        <div class="struk-line"></div>
        <div style="text-align:center; font-size:9px; margin-top:10px;">
            Terima Kasih Atas Kunjungan Anda<br>
            Harap Simpan Struk Ini
        </div>
        <button onclick="window.print()" class="btn-simpan no-print" style="background:#34495e; width:100%; margin-top:15px;">PRINT STRUK</button>
    <?php else: ?>
        <p style="text-align:center; font-size:12px;">Pilih transaksi "Keluar" atau klik tombol "Struk" untuk melihat detail di sini.</p>
    <?php endif; ?>
    </div>
</div>

</div>
</div>
</body>
</html>