<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Owner Parkir</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: "Inter", sans-serif;
            background: linear-gradient(135deg, #0a0a14, #1a1a2e, #14192e);
            color: #f2f2f2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .hazard {
            height: 8px;
            background: repeating-linear-gradient(45deg, #3498db 0 20px, #1a1a2e 20px 40px);
            animation: moveHazard 4s linear infinite;
        }

        @keyframes moveHazard { to { background-position: 56.57px 0; } }

        .navbar {
            background: rgba(17, 17, 30, 0.95);
            backdrop-filter: blur(15px);
            border-bottom: 2px solid rgba(52, 152, 219, 0.4);
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .menu { display: flex; gap: 15px; flex-wrap: wrap; }
        .menu a { text-decoration: none; }

        .menu button {
            background: linear-gradient(135deg, #3498db, #2980b9);
            border: none;
            padding: 13px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            color: #fff;
        }

        .menu button:hover { transform: translateY(-3px); }

        .user {
            padding: 12px 24px;
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.15), rgba(41, 128, 185, 0.1));
            border-radius: 12px;
            border: 1px solid rgba(52, 152, 219, 0.3);
            font-size: 14px;
        }

        .user b { color: #3498db; font-size: 15px; }

        .user a {
            color: #3498db;
            text-decoration: none;
            font-weight: 700;
            margin-left: 12px;
            padding: 6px 18px;
            background: rgba(52, 152, 219, 0.2);
            border-radius: 8px;
            transition: all 0.3s;
            display: inline-block;
        }

        .user a:hover { background: rgba(52, 152, 219, 0.35); }

        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }

        .dashboard-container { width: 100%; max-width: 1200px; }

        .welcome-card {
            background: linear-gradient(135deg, rgba(30, 30, 45, 0.95), rgba(20, 20, 35, 0.95));
            border: 2px solid rgba(52, 152, 219, 0.35);
            border-radius: 24px;
            padding: 45px 55px;
            text-align: center;
            margin-bottom: 40px;
        }

        .icon-badge {
            font-size: 80px;
            margin-bottom: 20px;
            display: block;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }

        .welcome-card h1 {
            font-size: 46px;
            font-weight: 900;
            background: linear-gradient(135deg, #3498db, #2980b9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .subtitle { font-size: 19px; color: #d1d5db; margin-bottom: 12px; }

        .role-badge {
            display: inline-block;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: #fff;
            padding: 10px 28px;
            border-radius: 25px;
            font-weight: 800;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 12px;
        }

        .divider {
            height: 3px;
            background: linear-gradient(90deg, transparent, #3498db, transparent);
            width: 50%;
            margin: 35px auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-box {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.15), rgba(41, 128, 185, 0.1));
            padding: 25px;
            border-radius: 16px;
            border: 2px solid rgba(52, 152, 219, 0.3);
            text-align: center;
            transition: all 0.3s;
        }

        .stat-box:hover { transform: scale(1.05); }

        .stat-number { font-size: 36px; font-weight: 900; color: #3498db; margin-bottom: 5px; }
        .stat-label { font-size: 13px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; }

        .feature-section h2 {
            text-align: center;
            font-size: 24px;
            color: #3498db;
            margin-bottom: 25px;
            font-weight: 700;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(30, 30, 45, 0.9), rgba(20, 20, 35, 0.9));
            border: 2px solid rgba(52, 152, 219, 0.25);
            border-radius: 16px;
            padding: 30px 25px;
            text-align: center;
            transition: all 0.4s;
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: #3498db;
        }

        .feature-icon { font-size: 50px; margin-bottom: 15px; display: block; }
        .feature-card h3 { font-size: 18px; color: #3498db; margin-bottom: 8px; font-weight: 700; }
        .feature-card p { font-size: 14px; color: #9ca3af; line-height: 1.6; }

        .quick-action { margin-top: 40px; text-align: center; }

        .action-btn {
            display: inline-block;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: #fff;
            padding: 18px 50px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.4s;
        }

        .action-btn:hover { transform: translateY(-4px) scale(1.05); }

        footer {
            text-align: center;
            padding: 20px;
            opacity: 0.6;
            font-size: 13px;
            background: rgba(10, 10, 20, 0.5);
            border-top: 1px solid rgba(52, 152, 219, 0.2);
        }

        @media(max-width: 768px) {
            .navbar { flex-direction: column; padding: 15px 20px; }
            .welcome-card { padding: 35px 25px; }
            .welcome-card h1 { font-size: 32px; }
            .icon-badge { font-size: 60px; }
            .feature-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .action-btn { width: 100%; padding: 16px 30px; }
        }
    </style>
</head>
<body>
    <div class="hazard"></div>

    <nav class="navbar">
        <div class="menu">
            <a href="rekap_transaksi.php"><button>📊 Rekap Transaksi</button></a>

        </div>
        <div class="user">
            <b>Halo, <?= htmlspecialchars($_SESSION['username']); ?></b>
            <a href="logout.php">Logout →</a>
        </div>
    </nav>

    <div class="content">
        <div class="dashboard-container">
            <div class="welcome-card">
                <span class="icon-badge">👔</span>
                <h1>Dashboard Owner</h1>
                <p class="subtitle">Selamat datang, <b><?= htmlspecialchars($_SESSION['username']); ?></b></p>
                <span class="role-badge">⭐ Owner</span>
                <div class="divider"></div>
                <p style="font-size: 16px; color: #d1d5db;">Pantau dan kelola bisnis parkir Anda dengan efisien</p>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number">📊</div>
                    <div class="stat-label">Analytics</div>
                </div>
            </div>

            <div class="feature-section">
                <h2>🎯 Fitur Manajemen</h2>
                <div class="feature-grid">
                    <div class="feature-card" onclick="window.location.href='rekap_transaksi.php'">
                        <span class="feature-icon">📊</span>
                        <h3>Rekap Transaksi</h3>
                        <p>Lihat riwayat lengkap semua transaksi parkir yang terjadi</p>
                    </div>
            </div>

            <div class="quick-action">
                <a href="rekap_transaksi.php" class="action-btn">📊 Lihat Rekap Sekarang</a>
            </div>
        </div>
    </div>

    
</body>
</html>