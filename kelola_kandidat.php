<?php
session_start();
include('koneksi.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Kandidat - E-Voting Sekolah</title>
<style>
    /* ===== Global ===== */
    body {
        font-family: "Poppins", "Segoe UI", Arial, sans-serif;
        background: #f0f2f5;
        margin: 0;
        padding: 0;
        color: #333;
    }

    header {
        background: linear-gradient(90deg,#1e3a5f,#1e3a5f);
        color: #fff;
        text-align: center;
        padding: 20px 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    header h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }
    nav {
        margin-top: 10px;
    }
    nav a {
        color: white;
        text-decoration: none;
        margin: 0 15px;
        font-weight: 600;
        font-size: 16px;
        transition: 0.3s;
    }
    nav a:hover {
        color: #ffd166;
    }

    /* ===== Container ===== */
    .container {
        max-width: 1200px;
        margin: 80px auto 60px auto; /* margin-top cukup untuk tombol floating */
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        justify-items: center;
        padding: 0 20px;
        position: relative;
    }

    .btn-add {
        grid-column: 1/-1;
        text-align: center;
        display: inline-block;
        padding: 14px 24px;
        margin-bottom: 20px;
        background: #06d6a0;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn-add:hover { background: #05c391; }

    /* ===== Tombol Kembali floating kiri atas ===== */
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
    .btn-back:hover {
        background: #022f61;
    }

    /* ===== Card ===== */
    .card {
        background: #fff;
        border-radius: 15px;
        padding: 25px 20px;
        box-shadow: 0 12px 25px rgba(0,0,0,0.12);
        text-align: center;
        width: 100%;
        max-width: 280px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .card img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #06d6a0;
        margin-bottom: 15px;
        background: #e0f7f1;
    }

    .card h3 {
        font-size: 20px;
        margin: 10px 0;
        color: #073b4c;
        font-weight: 700;
    }
    .card p {
        font-size: 14px;
        color: #555;
        margin: 5px 0;
        line-height: 1.5;
    }

    .btn {
        display: inline-block;
        padding: 8px 14px;
        margin: 5px 3px 0 3px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        color: white;
        transition: 0.3s;
    }
    .btn-edit { background: #ffd166; color: #073b4c; }
    .btn-edit:hover { background: #f4c542; }
    .btn-hapus { background: #ef476f; }
    .btn-hapus:hover { background: #d41d53; }

    /* ===== Footer ===== */
    footer {
        background: #1e3a5f;
        color: #fff;
        text-align: center;
        padding: 20px 0;
        margin-top: 50px;
    }

    .empty {
        grid-column: 1/-1;
        text-align: center;
        font-size: 16px;
        color: #777;
        margin-top: 40px;
    }

    @media (max-width: 600px) {
        .container { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .card img { width: 100px; height: 100px; }
        .btn-back { left: 15px; top: 15px; padding: 10px 14px; font-size: 18px; }
    }
</style>
</head>
<body>

<header>
    <h1>Kelola Kandidat - E-Voting Sekolah</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="kelola_kandidat.php">Kelola Kandidat</a>
        <a href="hasil.php">Hasil Voting</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<!-- Tombol Kembali floating kiri atas -->
<a href="admin_dashboard.php" class="btn-back">←</a>

<div class="container">
    <!-- Tombol Tambah Kandidat -->
    <a href="tambah_kandidat.php" class="btn-add">+ Tambah Kandidat</a>

    <?php
    $query = mysqli_query($conn, "SELECT * FROM kandidat");
    if(mysqli_num_rows($query) > 0):
        while($data = mysqli_fetch_assoc($query)):
    ?>
        <div class="card">
            <img src="upload/<?php echo htmlspecialchars($data['foto']); ?>" alt="Foto Kandidat">
            <h3><?php echo htmlspecialchars($data['nama']); ?></h3>
            <p><strong>Visi:</strong> <?php echo htmlspecialchars($data['visi']); ?></p>
            <p><strong>Misi:</strong> <?php echo htmlspecialchars($data['misi']); ?></p>
            <a href="edit_kandidat.php?id=<?php echo $data['id']; ?>" class="btn btn-edit">Edit</a>
            <a href="hapus_kandidat.php?id=<?php echo $data['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus kandidat ini?')">Hapus</a>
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
