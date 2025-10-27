<?php
session_start();
include('koneksi.php'); // koneksi tetap boleh

// Pastikan pengguna sudah login
if (!isset($_SESSION['email'])) {
    header('Location: login_pemilih.php');
    exit;
}

// Simpan email dari session
$email_login = $_SESSION['email'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Pemilih</title>
<style>
/* ===== CSS tetap sama ===== */
* {box-sizing:border-box;}
html, body {height:100%; margin:0; font-family:'Poppins', sans-serif; background:#f0f4f8;}
body {display:flex; flex-direction:column; min-height:100vh;}
header {
    background: linear-gradient(135deg,#0d47a1,#1976d2);
    color:white;
    padding:20px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
header h1 {margin:0; font-size:24px;}
nav {
    background:#1565c0;
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    padding:10px 0;
}
nav a {
    color:white;
    text-decoration:none;
    font-weight:600;
    padding:8px 16px;
    border-radius:8px;
    transition:0.3s;
}
nav a:hover { background:#0d47a1; }
.btn-back {
    position: fixed;
    left: 20px;
    top: 20px;
    background: #023e8a;
    color: white;
    font-weight: 700;
    border-radius: 50%;
    padding: 12px 16px;
    font-size: 20px;
    text-decoration: none;
    z-index: 1000;
    transition: 0.3s;
}
.btn-back:hover { background: #5b6102ff; }
.container {flex:1; max-width:1200px; margin:80px auto 30px auto; padding:20px;}
h2 {text-align:center; color:#073b4c; margin-bottom:20px;}
.table-wrapper {overflow-x:auto; background:white; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1);}
table {width:100%; border-collapse:collapse; min-width:600px;}
table th, table td {padding:12px 15px; text-align:left; border-bottom:1px solid #e0e0e0;}
table th {background:#ffb703; color:white; font-weight:600;}
footer {
    text-align:center;
    padding:15px;
    background:#1565c0;
    color:white;
    font-size:14px;
    margin-top:auto;
}
</style>
</head>
<body>

<header>
<h1>Kelola Pemilih</h1>
</header>

<a href="admin_dashboard.php" class="btn-back">←</a>

<nav>
<a href="admin_dashboard.php">🏠 Dashboard</a>
<a href="kelola_kandidat.php">👥 Kelola Kandidat</a>
<a href="kelola_pemilih.php">🗳️ Kelola Pemilih</a>
<a href="logout_admin.php">🚪 Logout</a>
</nav>

<div class="container">
<h2>Data Pemilih</h2>
<div class="table-wrapper">
<table>
<tr><th>No</th><th>Email Pemilih</th></tr>
<tr>
  <td>1</td>
  <td><?php echo htmlspecialchars($email_login); ?></td>
</tr>
</table>
</div>
</div>

<footer>
&copy; <?php echo date('Y'); ?> E-Voting Sekolah | Admin Panel
</footer>

</body>
</html>
