<?php
session_start();
include('koneksi.php'); // pastikan file ini mendefinisikan $conn, bukan $konek

// Pastikan pengguna sudah login
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

// Jika ada id kandidat yang dikirim dari tombol "Pilih Kandidat"
if (isset($_GET['id'])) {
    $id_kandidat = intval($_GET['id']); // amankan input
    $nama_pemilih = $_SESSION['login'];
    $email_pemilih = $_SESSION['email'];

    // Cek apakah pemilih sudah pernah memilih
    $cek = mysqli_query($conn, "SELECT * FROM hasil_voting WHERE email = '$email_pemilih'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "⚠️ Anda sudah memberikan suara sebelumnya!";
    } else {
        // Simpan hasil voting
        $query = "INSERT INTO hasil_voting (nama_pemilih, email, id_kandidat) 
                  VALUES ('$nama_pemilih', '$email_pemilih', '$id_kandidat')";
        if (mysqli_query($conn, $query)) {
            $pesan = "✅ Terima kasih, suara Anda berhasil disimpan!";
        } else {
            $pesan = "❌ Terjadi kesalahan saat menyimpan suara.";
        }
    }
}

// Ambil daftar kandidat
$kandidat = mysqli_query($conn, "SELECT * FROM kandidat");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Mulai Voting Sekarang</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
:root {
    --biru: #0077b6;
    --biru-tua: #023e8a;
    --biru-muda: #f1f5f9ff;
    --putih: #ffffff;
}

body {
    font-family: 'Poppins', Arial, sans-serif;
    background: var(--biru-muda);
    margin: 0;
    padding: 0;
    color: #333;
}

header {
    background: linear-gradient(90deg, #1e3a5f, #1e3a5f);
    color: #ffffff;
    text-align: center;
    padding: 25px 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

header h1 {
    margin: 0;
    font-size: 26px;
}

header p {
    margin: 5px 0 0;
    font-weight: 500;
}

.container {
    width: 95%;
    max-width: 1100px;
    margin: 40px auto;
    text-align: center;
}

/* Tombol kembali dengan panah saja */
.btn-back {
    display: inline-block;
    background: #0077b6;
    color: white;
    padding: 10px 14px;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    margin-bottom: 25px;
    cursor: pointer;
    transition: 0.3s;
    font-size: 18px;
}
.btn-back:hover {
    background: #023e8a;
}

.pesan {
    background: #caf0f8;
    border-left: 5px solid var(--biru);
    padding: 12px 20px;
    border-radius: 8px;
    display: inline-block;
    color: var(--biru-tua);
    font-weight: 600;
    margin-bottom: 25px;
}

h2 {
    color: var(--biru-tua);
    margin-bottom: 20px;
}

.kandidat {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    justify-items: center;
}

.card {
    background: var(--putih);
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    overflow: hidden;
    transition: all 0.3s ease;
    width: 100%;
    max-width: 300px;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card-content {
    padding: 15px;
}

.card h3 {
    color: var(--biru);
    margin: 10px 0 8px;
}

.card p {
    font-size: 14px;
    color: #444;
    margin: 5px 0;
    text-align: left;
}

.btn-pilih {
    background: var(--biru);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: inline-block;
    margin-top: 12px;
    transition: background 0.3s;
}

.btn-pilih:hover {
    background: var(--biru-tua);
}

footer {
    background: linear-gradient(90deg, #1e3a5f, #1e3a5f);
    color: #ffffff;
    text-align: center;
    padding: 20px 0;
    font-size: 14px;
    box-shadow: 0 -2px 6px rgba(0,0,0,0.1);
    margin-top: 40px;
}

@media (max-width: 600px) {
    header h1 {
        font-size: 22px;
    }
    .card img {
        height: 180px;
    }
    .btn-pilih, .btn-back {
        padding: 8px 16px;
    }
}
</style>
</head>
<body>

<header>
    <h1>🗳️ E-Voting Sekolah</h1>
    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['login']); ?>!</p>
</header>

<div class="container">
   <button class="btn-back" onclick="history.back()">←</button>

    <?php if (isset($pesan)) echo "<div class='pesan'>$pesan</div>"; ?>

    <h2>Silakan Pilih Kandidat Terbaik Anda</h2>
    <div class="kandidat">
        <?php
        if (mysqli_num_rows($kandidat) > 0) {
            while ($data = mysqli_fetch_assoc($kandidat)) {
                echo "
                <div class='card'>
                    <img src='upload/" . htmlspecialchars($data['foto']) . "' alt='" . htmlspecialchars($data['nama']) . "'>
                    <div class='card-content'>
                        <h3>" . htmlspecialchars($data['nama']) . "</h3>
                        <p><strong>Visi:</strong> " . htmlspecialchars($data['visi']) . "</p>
                        <p><strong>Misi:</strong> " . htmlspecialchars($data['misi']) . "</p>
                        <a class='btn-pilih' href='voting.php?id=" . $data['id'] . "'>Pilih Kandidat</a>
                    </div>
                </div>
                ";
            }
        } else {
            echo "<p>Tidak ada data kandidat.</p>";
        }
        ?>
    </div>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> E-Voting Sekolah | Dikembangkan oleh Dieng Cyber
</footer>

</body>
</html>
