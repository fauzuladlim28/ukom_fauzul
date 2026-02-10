<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Petugas Parkir</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: "Inter", sans-serif;
            background: linear-gradient(135deg, #0f0f1e 0%, #1a1a2e 50%, #16213e 100%);
            color: #f2f2f2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 15% 25%, rgba(241, 196, 15, 0.06) 0%, transparent 50%),
                        radial-gradient(circle at 85% 75%, rgba(241, 196, 15, 0.08) 0%, transparent 50%);
            animation: pulse 8s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }

        .hazard {
            height: 8px;
            background: repeating-linear-gradient(45deg, #f1c40f 0 20px, #1a1a2e 20px 40px);
            animation: moveHazard 4s linear infinite;
            box-shadow: 0 3px 15px rgba(241, 196, 15, 0.4);
            z-index: 10;
        }

        @keyframes moveHazard { to { background-position: 56.57px 0; } }

        .navbar {
            background: rgba(17, 17, 30, 0.95);
            backdrop-filter: blur(15px);
            border-bottom: 2px solid rgba(241, 196, 15, 0.4);
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.5);
            z-index: 10;
            gap: 15px;
            flex-wrap: wrap;
        }

        .menu { display: flex; gap: 15px; flex-wrap: wrap; }
        .menu a { text-decoration: none; }

        .menu button {
            background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
            border: none;
            padding: 13px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(241, 196, 15, 0.35);
            color: #1a1a2e;
        }

        .menu button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 30px rgba(241, 196, 15, 0.5);
        }

        .user {
            padding: 12px 24px;
            background: linear-gradient(135deg, rgba(241, 196, 15, 0.15) 0%, rgba(243, 156, 18, 0.1) 100%);
            border-radius: 12px;
            border: 1px solid rgba(241, 196, 15, 0.3);
            font-size: 14px;
        }

        .user b { color: #f1c40f; font-size: 15px; }

        .user a {
            color: #f1c40f;
            text-decoration: none;
            font-weight: 700;
            margin-left: 12px;
            padding: 6px 18px;
            background: rgba(241, 196, 15, 0.2);
            border-radius: 8px;
            transition: all 0.3s;
            display: inline-block;
        }

        .user a:hover {
            background: rgba(241, 196, 15, 0.35);
            transform: scale(1.08);
        }

        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            position: relative;
            z-index: 1;
        }

        .dashboard-container { width: 100%; max-width: 1100px; }

        .welcome-card {
            background: linear-gradient(135deg, rgba(30, 30, 45, 0.95) 0%, rgba(20, 20, 35, 0.95) 100%);
            backdrop-filter: blur(12px);
            border: 2px solid rgba(241, 196, 15, 0.35);
            border-radius: 24px;
            padding: 45px 55px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.6), 0 0 40px rgba(241, 196, 15, 0.15);
            margin-bottom: 40px;
            animation: fadeIn 0.7s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }

        .icon-badge {
            font-size: 80px;
            margin-bottom: 20px;
            display: block;
            filter: drop-shadow(0 8px 20px rgba(241, 196, 15, 0.4));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }

        .welcome-card h1 {
            font-size: 46px;
            font-weight: 900;
            background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .subtitle { font-size: 19px; color: #d1d5db; margin-bottom: 12px; }

        .role-badge {
            display: inline-block;
            background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
            color: #1a1a2e;
            padding: 10px 28px;
            border-radius: 25px;
            font-weight: 800;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 12px;
            box-shadow: 0 6px 20px rgba(241, 196, 15, 0.45);
        }

        .divider {
            height: 3px;
            background: linear-gradient(90deg, transparent, #f1c40f, transparent);
            width: 50%;
            margin: 35px auto;
        }

        .task-section { margin-top: 35px; }
        .task-section h2 { text-align: center; font-size: 24px; color: #f1c40f; margin-bottom: 25px; }

        .task-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .task-card {
            background: linear-gradient(135deg, rgba(30, 30, 45, 0.9) 0%, rgba(20, 20, 35, 0.9) 100%);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(241, 196, 15, 0.25);
            border-radius: 16px;
            padding: 30px 25px;
            text-align: center;
            transition: all 0.4s;
        }

        .task-card:hover {
            transform: translateY(-8px);
            border-color: #f1c40f;
            box-shadow: 0 15px 40px rgba(241, 196, 15, 0.3);
        }

        .task-icon {
            font-size: 50px;
            margin-bottom: 15px;
            display: block;
            filter: drop-shadow(0 4px 12px rgba(241, 196, 15, 0.35));
        }

        .task-card h3 { font-size: 18px; color: #f1c40f; margin-bottom: 8px; font-weight: 700; }
        .task-card p { font-size: 14px; color: #9ca3af; line-height: 1.6; }

        .quick-action { margin-top: 40px; text-align: center; }

        .action-btn {
            display: inline-block;
            background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
            color: #1a1a2e;
            padding: 18px 50px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 8px 30px rgba(241, 196, 15, 0.4);
            transition: all 0.4s;
        }

        .action-btn:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 12px 40px rgba(241, 196, 15, 0.6);
        }

        footer {
            text-align: center;
            padding: 20px;
            opacity: 0.6;
            font-size: 13px;
            background: rgba(10, 10, 20, 0.5);
            border-top: 1px solid rgba(241, 196, 15, 0.2);
            z-index: 10;
        }

        @media(max-width: 768px) {
            .navbar { flex-direction: column; padding: 15px 20px; }
            .welcome-card { padding: 35px 25px; }
            .welcome-card h1 { font-size: 32px; }
            .icon-badge { font-size: 60px; }
            .task-grid { grid-template-columns: 1fr; }
            .action-btn { width: 100%; padding: 16px 30px; }
        }
    </style>
</head>
<body>
    <div class="hazard"></div>

    <nav class="navbar">
        <div class="menu">
            <a href="transaksi.php"><button>🚘 Transaksi Parkir</button></a>
        </div>
        <div class="user">
            <b>Halo, <?= htmlspecialchars($_SESSION['username']); ?></b>
            <a href="logout.php">Logout →</a>
        </div>
    </nav>

    <div class="content">
        <div class="dashboard-container">
            <div class="welcome-card">
                <span class="icon-badge">👮‍♂️</span>
                <h1>Dashboard Petugas</h1>
                <p class="subtitle">Selamat datang, <b><?= htmlspecialchars($_SESSION['username']); ?></b></p>
                <span class="role-badge">⚡ Petugas Parkir</span>
                <div class="divider"></div>
                <p style="font-size: 16px; color: #d1d5db;">Sistem siap untuk melayani transaksi parkir hari ini</p>
            </div>

            <div class="task-section">
                <h2>📌 Tugas & Tanggung Jawab Anda</h2>
                <div class="task-grid">
                    <div class="task-card">
                        <span class="task-icon">🚗</span>
                        <h3>Catat Kendaraan Masuk</h3>
                        <p>Mencatat setiap kendaraan yang masuk area parkir dengan detail lengkap</p>
                    </div>
                    <div class="task-card">
                        <span class="task-icon">🚙</span>
                        <h3>Proses Kendaraan Keluar</h3>
                        <p>Menghitung durasi parkir dan biaya yang harus dibayar</p>
                    </div>
                    <div class="task-card">
                        <span class="task-icon">🧾</span>
                        <h3>Cetak Struk Parkir</h3>
                        <p>Mencetak bukti pembayaran parkir untuk setiap transaksi</p>
                    </div>
                    <div class="task-card">
                        <span class="task-icon">✅</span>
                        <h3>Validasi Data Akurat</h3>
                        <p>Memastikan semua data tercatat dengan benar dan akurat</p>
                    </div>
                </div>
            </div>

            <div class="quick-action">
                <a href="transaksi.php" class="action-btn">🚀 Mulai Transaksi Sekarang</a>
            </div>
        </div>
    </div>

    <div class="hazard"></div>
    <footer>&copy; 2026 Smart Parking System - Petugas Dashboard</footer>
</body>
</html>