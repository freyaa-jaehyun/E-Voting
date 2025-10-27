<?php
session_start();
include('koneksi.php');

// Pastikan sudah login
if(!isset($_SESSION['login'])){
    header('Location: login.php');
    exit;
}

// Jika ada parameter id di URL
if(isset($_GET['id'])){
    $id_kandidat = $_GET['id'];

    // Ambil detail kandidat berdasarkan ID
    $query = mysqli_query($konek, "SELECT * FROM kandidat WHERE id = '$id_kandidat'");
    $kandidat = mysqli_fetch_assoc($query);

    // Jika data tidak ditemukan
    if(!$kandidat){
        echo "<script>alert('Kandidat tidak ditemukan!'); window.location='voting.php';</script>";
        exit;
    }
} else {
    // Kalau tidak ada ID di URL
    header('Location: voting.php');
    exit;
}

// Jika tombol "Kirim Suara" ditekan
if(isset($_POST['submit'])){
    $nama_pemilih = $_SESSION['login'];
    $email_pemilih = $_SESSION['email'];

    // Cek apakah sudah pernah memilih
    $cek = mysqli_query($konek, "SELECT * FROM hasil_voting WHERE email = '$email_pemilih'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Anda sudah memberikan suara sebelumnya!'); window.location='hasil.php';</script>";
        exit;
    }

    // Simpan hasil voting
    $insert = mysqli_query($konek, "INSERT INTO hasil_voting (nama_pemilih, email, id_kandidat) 
                                    VALUES ('$nama_pemilih', '$email_pemilih', '$id_kandidat')");
    if($insert){
        echo "<script>alert('Terima kasih, suara Anda berhasil disimpan!'); window.location='hasil.php';</script>";
        exit;
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan suara!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Kandidat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e0f2fe;
            margin: 0;
            padding: 0;
        }
        header {
            background: #0077b6;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            text-align: center;
        }
        .foto {
            width: 300px;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        h2 {
            color: #0077b6;
        }
        .btn {
            background: #0077b6;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin: 10px;
            font-size: 16px;
        }
        .btn:hover {
            background: #023e8a;
        }
        .btn-back {
            background: #ccc;
            color: #333;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
        }
        .btn-back:hover {
            background: #999;
        }
    </style>
</head>
<body>

<header>
    <h1>🗳️ Pilih Kandidat Anda</h1>
</header>

<div class="container">
    <img class="foto" src="upload/<?php echo htmlspecialchars($kandidat['foto']); ?>" alt="Foto Kandidat">
    <h2><?php echo htmlspecialchars($kandidat['nama']); ?></h2>
    <p><strong>Visi:</strong> <?php echo htmlspecialchars($kandidat['visi']); ?></p>
    <p><strong>Misi:</strong> <?php echo htmlspecialchars($kandidat['misi']); ?></p>

    <form method="post">
        <button type="submit" name="submit" class="btn">Kirim Suara</button>
        <a href="voting.php" class="btn-back">Kembali</a>
    </form>
</div>

</body>
</html>
