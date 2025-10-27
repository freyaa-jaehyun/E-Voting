<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Utama E-Voting Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* ===== Reset & Umum ===== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Poppins", "Segoe UI", Arial, sans-serif;
            background: #f5f6fa;
            color: #333;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        /* ===== Header & Footer (sama) ===== */
        header, footer {
            background: linear-gradient(90deg, #1e3a5f, #1e3a5f); /* Warna seragam */
            color: #ffffff;
            text-align: center;
            padding: 20px 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        nav a {
            color: #ffffff;
            margin: 0 16px;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #a8dadc;
        }

        /* ===== Konten Utama ===== */
        .container {
            max-width: 800px;
            margin: 60px auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 40px 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            text-align: center;
        }

        h2 {
            font-size: 22px;
            color: #1e3a5f;
            margin-bottom: 15px;
        }

        p {
            font-size: 16px;
            color: #444;
            margin-bottom: 25px;
        }

        /* ===== Tombol ===== */
        .btn {
            display: inline-block;
            background: #1e6091;
            color: #fff;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 15px;
            transition: background 0.3s, transform 0.2s;
        }

        .btn:hover {
            background: #184e77;
            transform: scale(1.03);
        }

        /* ===== Footer ===== */
        footer {
            font-size: 14px;
            margin-top: 60px;
        }

        footer p {
            color: #ffffff; /* pastikan putih penuh */
            margin: 0;
        }

        /* ===== Responsif ===== */
        @media (max-width: 768px) {
            header h1 {
                font-size: 20px;
            }

            nav a {
                display: inline-block;
                margin: 6px 10px;
                font-size: 14px;
            }

            .container {
                margin: 40px 20px;
                padding: 30px 20px;
            }

            h2 {
                font-size: 20px;
            }

            .btn {
                padding: 10px 22px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Sistem E-Voting Sekolah</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="kandidat.php">Kandidat</a>
        <a href="hasil.php">Hasil</a>
        <?php if(isset($_SESSION['login'])): ?>
        <a href="login_admin.php">Admin</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <?php if(isset($_SESSION['login'])): ?>
        <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['login']); ?>!</h2>
        <p>Terima kasih telah bergabung dalam sistem e-voting sekolah.<br>
        Gunakan hak suara Anda dengan bijak untuk memilih kandidat terbaik.</p>
        <p><a href="voting.php" class="btn">Mulai Voting</a></p>
    <?php else: ?>
        <h2>Selamat Datang di Sistem E-Voting Sekolah</h2>
        <p>Pilih calon terbaik yang akan menjadi pemimpin organisasi sekolah kita.</p>
        <a href="login.php" class="btn">Login untuk Memulai</a>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> Sistem E-Voting Sekolah • Dikembangkan oleh <strong>Dieng Cyber</strong></p>
</footer>

</body>
</html>
