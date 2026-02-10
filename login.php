<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Parkir Modern</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* =========================
           GLOBAL / BODY BACKGROUND
        ========================== */
        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            margin: 0;

            background:
                linear-gradient(
                    to bottom,
                    rgba(5, 10, 25, 0.75),
                    rgba(5, 10, 25, 0.9)
                ),
                url('assets/img/bg-parking-futuristic.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Efek neon ambient */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: radial-gradient(
                circle at center,
                rgba(0, 200, 255, 0.15),
                transparent 60%
            );
            pointer-events: none;
            z-index: 0;
        }

        /* =========================
           LOGIN CONTAINER
        ========================== */
        .login-container {
            position: relative;
            z-index: 1;

            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);

            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.25);

            box-shadow:
                0 0 35px rgba(0, 200, 255, 0.3),
                0 30px 60px rgba(0, 0, 0, 0.7);

            width: 100%;
            max-width: 420px;
            padding: 45px;
            color: #fff;
        }

        /* =========================
           HEADER
        ========================== */
        .login-header h2 {
            font-weight: 800;
            letter-spacing: 3px;
            color: #f1c40f;
            text-shadow: 0 0 15px rgba(241, 196, 15, 0.6);
        }

        .login-header p {
            opacity: 0.8;
        }

        hr {
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* =========================
           FORM
        ========================== */
        .form-label {
            color: #ecf0f1;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 14px;
            padding: 12px 15px;
            border: none;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 15px rgba(241, 196, 15, 0.6);
            transform: scale(1.02);
        }

        /* =========================
           BUTTON
        ========================== */
        .btn-custom {
            background: linear-gradient(
                135deg,
                #f1c40f,
                #f39c12
            );
            color: #111;
            border-radius: 14px;
            padding: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            border: none;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-custom:hover {
            background: linear-gradient(
                135deg,
                #f39c12,
                #d4ac0d
            );
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
            color: #000;
        }

        /* =========================
           ALERT
        ========================== */
        .alert {
            border-radius: 12px;
            border: none;
        }

        /* =========================
           FOOTER
        ========================== */
        .footer-text {
            opacity: 0.6;
        }
    </style>
</head>

<body>

    <div class="login-container text-center">

        <div class="login-header mb-3">
            <h2>🅿️ PARKING</h2>
            <p class="small">Sistem Manajemen Parkir Digital</p>
        </div>

        <hr class="my-4">
        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == "gagal") {
                echo "<div class='alert alert-danger py-2 small'>Username / Password salah!</div>";
            } else if ($_GET['pesan'] == "logout") {
                echo "<div class='alert alert-success py-2 small'>Berhasil logout.</div>";
            } else if ($_GET['pesan'] == "belum_login") {
                echo "<div class='alert alert-warning py-2 small'>Silakan login terlebih dahulu.</div>";
            }
        }
        ?>

        <form action="proses_login.php" method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control"
                    placeholder="Masukkan username" required autofocus>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-4 footer-text">
            <small>&copy; 2026 - Smart Parking Futuristic</small>
        </div>

    </div>

</body>

</html>
