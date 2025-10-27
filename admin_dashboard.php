<?php
session_start();

// Cek apakah admin sudah login
if(!isset($_SESSION['admin_login'])){
    header('Location: login_admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | E-Voting Sekolah</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            background: #f0f4f8;
        }
        header {
            background: linear-gradient(135deg, #0d47a1, #1976d2);
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        header h1 {
            margin: 0;
            font-size: 24px;
        }
        nav {
            background: #1565c0;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            padding: 10px 0;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        nav a:hover {
            background: #0d47a1;
        }
        .container {
            padding: 30px;
            max-width: 1000px;
            margin: auto;
        }
        .welcome {
            background: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .welcome h2 {
            color: #0d47a1;
            margin-bottom: 10px;
        }
        .cards {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            border-radius: 12px;
            text-align: center;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .card h3 {
            color: #1565c0;
            margin-bottom: 10px;
        }
        .card p {
            color: #555;
            font-size: 14px;
        }
        footer {
            text-align: center;
            padding: 15px;
            background: #1565c0;
            color: white;
            margin-top: 50px;
        }
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Dashboard Admin E-Voting Sekolah</h1>
</header>

<nav>
    <a href="admin_dashboard.php">🏠 Beranda</a>
    
    <a href="logout_admin.php">🚪 Logout</a>
</nav>

<div class="container">
    <div class="welcome">
        <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_login']); ?>!</h2>
        <p>Anda masuk sebagai <b>Admin Demo</b>. Di sini Anda dapat mengelola data kandidat, memantau hasil voting, dan mengatur sistem e-voting sekolah.</p>
    </div>

    <div class="cards">
    <a href="kelola_kandidat.php" class="card-link">
        <div class="card">
            <h3>👥 Kandidat</h3>
            <p>Kelola daftar kandidat yang ikut serta dalam pemilihan.</p>
        </div>
    </a>
    <a href="hasil.php" class="card-link">
        <div class="card">
            <h3>🗳️ Hasil Voting</h3>
            <p>Lihat hasil perhitungan suara secara real-time.</p>
        </div>
    </a>
    <a href="kelola_pemilih.php" class="card-link">
        <div class="card">
            <h3>👤 Pemilih</h3>
            <p>Kelola akun pemilih dan pantau status voting mereka.</p>
        </div>
    </a>
    
</div>

<style>
.card-link {
    text-decoration: none;
}
.card-link .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
</style>

</div>

<footer>
    &copy; <?php echo date('Y'); ?> E-Voting Sekolah | Admin Panel
</footer>

</body>
</html>
