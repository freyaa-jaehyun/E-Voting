<?php
session_start();
include('koneksi.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kandidat - E-Voting Sekolah</title>
<style>
/* ====== Global Style ====== */
body {
    font-family: "Poppins", "Segoe UI", Arial, sans-serif;
    background: #f5f6fa;
    color: #333;
    line-height: 1.6;
}

/* ====== Header ====== */
header {
    background: linear-gradient(90deg, #1e3a5f, #1e3a5f);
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

/* ====== Navigasi ====== */
nav {
    margin-top: 12px;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 0 15px;
    font-weight: 600;
    font-size: 15px;
    transition: 0.3s;
}

nav a:hover {
    color: #caf0f8;
    text-decoration: underline;
}

/* ====== Tombol Kembali (floating di samping kiri) ====== */
.btn-back {
    position: fixed; /* floating di layar */
    left: 20px;
    top: 20px;
    background: #0077b6;
    color: white;
    border: none;
    padding: 12px 16px;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
    z-index: 1000;
    transition: 0.3s ease;
}
.btn-back:hover {
    background: #023e8a;
}

/* ====== Container ====== */
.container {
    width: 80%;
    margin: 80px auto 40px; /* beri margin-top agar tidak tertutup tombol */
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
}

/* ====== Card Kandidat ====== */
.card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    padding: 15px 10px;
    text-align: center;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* ====== Foto Kandidat ====== */
.card img {
    width: 65%;
    height: 220px;
    object-fit: cover;
    border-radius: 12px;
    margin: 10px auto;
    display: block;
    border: 3px solid #00b4d8;
    background: #eaf4fb;
}

/* ====== Isi Kartu ====== */
.card-content {
    padding: 10px;
    text-align: center;
}

.card h3 {
    color: #023e8a;
    font-size: 17px;
    margin: 10px 0;
    font-weight: 700;
}

.card p {
    font-size: 14px;
    line-height: 1.5;
    margin: 6px 0;
    color: #444;
}

/* ====== Tombol Pilih ====== */
.btn {
    display: inline-block;
    background: #0077b6;
    color: white;
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    margin-top: 10px;
    transition: 0.3s;
    font-size: 13px;
}

.btn:hover {
    background: #023e8a;
}

/* ====== Footer ====== */
footer {
    background: linear-gradient(90deg, #1e3a5f, #1e3a5f);
    color: #ffffff;
    text-align: center;
    padding: 18px 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    font-size: 14px;
}

/* ====== Pesan kosong ====== */
.empty {
    text-align: center;
    font-size: 15px;
    color: #555;
    margin-top: 40px;
}

/* ====== Responsif ====== */
@media (max-width: 600px) {
    .container {
        width: 95%;
        margin-top: 70px;
    }
    .card img {
        width: 70%;
        height: 180px;
    }
    .card h3 {
        font-size: 15px;
    }
    .btn-back {
        left: 15px;
        top: 15px;
        padding: 10px 14px;
        font-size: 18px;
    }
}
</style>
</head>
<body>

<header>
    <h1>Kandidat E-Voting Sekolah</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="kandidat.php">Kandidat</a>
        <a href="hasil.php">Hasil Voting</a>
        <?php if(isset($_SESSION['login'])): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Tombol kembali floating di kiri atas -->
<button class="btn-back" onclick="history.back()">←</button>

<div class="container">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM kandidat");
    if(mysqli_num_rows($query) > 0):
        while($data = mysqli_fetch_assoc($query)):
    ?>
        <div class="card">
            <img src="upload/<?php echo htmlspecialchars($data['foto']); ?>" alt="Foto Kandidat">
            <div class="card-content">
                <h3><?php echo htmlspecialchars($data['nama']); ?></h3>
                <p><strong>Visi:</strong> <?php echo htmlspecialchars($data['visi']); ?></p>
                <p><strong>Misi:</strong> <?php echo htmlspecialchars($data['misi']); ?></p>
                <?php if(isset($_SESSION['login'])): ?>
                    <a href="voting.php?id=<?php echo $data['id']; ?>" class="btn">Pilih Kandidat</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login untuk Memilih</a>
                <?php endif; ?>
            </div>
        </div>
    <?php
        endwhile;
    else:
        echo "<p class='empty'>Belum ada data kandidat yang tersedia.</p>";
    endif;
    ?>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> Sistem E-Voting Sekolah | Semua Hak Dilindungi</p>
</footer>

</body>
</html>
