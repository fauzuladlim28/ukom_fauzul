<?php
session_start();

// CEK ROLE ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin Parkir</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
            color: #f2f2f2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        /* BACKGROUND ANIMASI */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(250, 204, 21, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(250, 204, 21, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* GARIS STRIP PARKIR MODERN */
        .strip {
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, 
                #facc15 0%, #facc15 15%, 
                transparent 15%, transparent 35%,
                #facc15 35%, #facc15 50%,
                transparent 50%, transparent 70%,
                #facc15 70%, #facc15 85%,
                transparent 85%, transparent 100%
            );
            background-size: 200px 6px;
            animation: slideStrip 3s linear infinite;
            box-shadow: 0 2px 10px rgba(250, 204, 21, 0.3);
        }

        @keyframes slideStrip {
            0% { background-position: 0 0; }
            100% { background-position: 200px 0; }
        }

        /* NAVBAR */
        .navbar {
            background: rgba(20, 20, 30, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid rgba(250, 204, 21, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            position: relative;
            z-index: 10;
        }

        .menu {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .menu a {
            text-decoration: none;
        }

        .menu button {
            background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
            color: #111;
            border: none;
            padding: 12px 24px;
            font-weight: 700;
            font-size: 14px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(250, 204, 21, 0.3);
            position: relative;
            overflow: hidden;
        }

        .menu button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .menu button:hover::before {
            left: 100%;
        }

        .menu button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(250, 204, 21, 0.5);
        }

        .menu button:active {
            transform: translateY(0);
        }

        .user {
            font-size: 14px;
            text-align: right;
            padding: 10px 20px;
            background: rgba(250, 204, 21, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(250, 204, 21, 0.3);
        }

        .user strong {
            color: #facc15;
            font-size: 16px;
        }

        .user a {
            color: #facc15;
            text-decoration: none;
            font-weight: 700;
            margin-left: 12px;
            padding: 6px 16px;
            background: rgba(250, 204, 21, 0.2);
            border-radius: 6px;
            transition: all 0.3s;
            display: inline-block;
        }

        .user a:hover {
            background: rgba(250, 204, 21, 0.3);
            transform: scale(1.05);
        }

        /* AREA KONTEN */
        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            position: relative;
            z-index: 1;
        }

        .dashboard-container {
            width: 100%;
            max-width: 1200px;
        }

        /* WELCOME CARD */
        .welcome-card {
            background: linear-gradient(135deg, rgba(30, 30, 40, 0.95) 0%, rgba(20, 20, 30, 0.95) 100%);
            backdrop-filter: blur(10px);
            padding: 40px 50px;
            border-radius: 20px;
            border: 2px solid rgba(250, 204, 21, 0.3);
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            margin-bottom: 40px;
            animation: fadeInUp 0.6s ease-out;
        }

        .welcome-card h2 {
            font-size: 48px;
            margin-bottom: 15px;
            font-weight: 900;
            background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(250, 204, 21, 0.3);
        }

        .welcome-card .subtitle {
            font-size: 20px;
            color: #d1d5db;
            margin-bottom: 10px;
        }

        .welcome-card .role-badge {
            display: inline-block;
            background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
            color: #111;
            padding: 8px 24px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(250, 204, 21, 0.4);
        }

        /* MENU GRID */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            animation: fadeInUp 0.8s ease-out;
        }

        .menu-item {
            background: linear-gradient(135deg, rgba(30, 30, 40, 0.9) 0%, rgba(20, 20, 30, 0.9) 100%);
            backdrop-filter: blur(10px);
            padding: 35px 30px;
            border-radius: 16px;
            border: 2px solid rgba(250, 204, 21, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(250, 204, 21, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .menu-item:hover::before {
            opacity: 1;
        }

        .menu-item:hover {
            transform: translateY(-8px);
            border-color: #facc15;
            box-shadow: 0 15px 40px rgba(250, 204, 21, 0.3);
        }

        .menu-item .icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
            filter: drop-shadow(0 4px 10px rgba(250, 204, 21, 0.3));
        }

        .menu-item h3 {
            font-size: 22px;
            color: #facc15;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .menu-item p {
            font-size: 14px;
            color: #9ca3af;
            line-height: 1.6;
        }

        /* ANIMASI */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* STATS SECTION */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
            animation: fadeInUp 1s ease-out;
        }

        .stat-box {
            background: linear-gradient(135deg, rgba(250, 204, 21, 0.15) 0%, rgba(245, 158, 11, 0.1) 100%);
            padding: 25px;
            border-radius: 16px;
            border: 2px solid rgba(250, 204, 21, 0.3);
            text-align: center;
            transition: all 0.3s;
        }

        .stat-box:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(250, 204, 21, 0.2);
        }

        .stat-box .stat-number {
            font-size: 36px;
            font-weight: 900;
            color: #facc15;
            margin-bottom: 5px;
        }

        .stat-box .stat-label {
            font-size: 13px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .welcome-card {
                padding: 30px 20px;
            }

            .welcome-card h2 {
                font-size: 32px;
            }

            .navbar {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            .menu {
                justify-content: center;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .stats-section {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* FLOATING ANIMATION */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .welcome-card h2 {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>

<body>

    <!-- GARIS STRIP PARKIR -->
    <div class="strip"></div>

    <nav class="navbar">
        <div class="menu">
            <a href="user.php"><button>👤 User</button></a>
            <a href="crud_tarif.php"><button>💰 Tarif</button></a>
            <a href="crud_area_parkir.php"><button>🅿️ Area</button></a>
            <a href="crud_kendaraan.php"><button>🚘 Kendaraan</button></a>
            <a href="log_aktivitas.php"><button>📄 Aktivitas</button></a>
        </div>

        <div class="user">
            <strong>👨‍💼 Admin Panel</strong><br>
            Halo, <b><?= htmlspecialchars($_SESSION['username']); ?></b>
            <a href="logout.php">Logout →</a>
        </div>
    </nav>

    <main class="content">
        <div class="dashboard-container">
            
            <!-- WELCOME CARD -->
            <div class="welcome-card">
                <h2>🅿️ Dashboard Admin</h2>
                <p class="subtitle">Selamat datang, <b><?= htmlspecialchars($_SESSION['username']); ?></b></p>
                <span class="role-badge">⚡ Administrator</span>
            </div>

            <!-- STATS SECTION -->
            <div class="stats-section">
                <div class="stat-box">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Operasional</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Terkendali</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">5+</div>
                    <div class="stat-label">Fitur</div>
                </div>
            </div>

            <!-- MENU GRID -->
            <div class="menu-grid">
                <div class="menu-item" onclick="window.location.href='crud_tarif.php'">
                    <span class="icon">💰</span>
                    <h3>Kelola Tarif</h3>
                    <p>Atur dan kelola tarif parkir untuk berbagai jenis kendaraan dan durasi</p>
                </div>

                <div class="menu-item" onclick="window.location.href='crud_area_parkir.php'">
                    <span class="icon">🅿️</span>
                    <h3>Kelola Area</h3>
                    <p>Manajemen area parkir, kapasitas, dan status ketersediaan slot</p>
                </div>

                <div class="menu-item" onclick="window.location.href='crud_kendaraan.php'">
                    <span class="icon">🚘</span>
                    <h3>Transaksi Kendaraan</h3>
                    <p>Catat kendaraan masuk/keluar dan cetak struk parkir otomatis</p>
                </div>

                <div class="menu-item" onclick="window.location.href='log_aktivitas.php'">
                    <span class="icon">📄</span>
                    <h3>Log Aktivitas</h3>
                    <p>Monitor semua aktivitas user dan riwayat transaksi sistem</p>
                </div>

                <div class="menu-item" onclick="window.location.href='user.php'">
                    <span class="icon">👥</span>
                    <h3>Manajemen User</h3>
                    <p>Kelola akun pengguna, peran, dan hak akses sistem</p>
                </div>
            </div>

        </div>
    </main>

    <!-- STRIP BAGIAN BAWAH -->
    <div class="strip"></div>

</body>

</html>