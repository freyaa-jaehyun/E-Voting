<?php
session_start();
include('koneksi.php');

$error = '';
if(isset($_POST['submit'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $visi = mysqli_real_escape_string($conn, $_POST['visi']);
    $misi = mysqli_real_escape_string($conn, $_POST['misi']);

    // Cek upload foto
    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ''){
        $foto_name = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $upload_dir = "upload/";
        $ext = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if(in_array($ext, $allowed)){
            $new_name = time().'_'.$foto_name;
            move_uploaded_file($foto_tmp, $upload_dir.$new_name);
            $foto_db = $new_name;
        } else {
            $error = "Format foto tidak didukung!";
        }
    } else {
        $error = "Silakan pilih foto kandidat!";
    }

    if(empty($error)){
        $insert = mysqli_query($conn, "INSERT INTO kandidat (nama, visi, misi, foto) VALUES ('$nama', '$visi', '$misi', '$foto_db')");
        if($insert){
            header('Location: kelola_kandidat.php');
            exit;
        } else {
            $error = "Gagal menambahkan kandidat!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kandidat - Admin</title>
<style>
body {
    font-family: "Poppins", "Segoe UI", Arial, sans-serif;
    background: #f0f2f5;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 500px;
    margin: 50px auto;
    background: #fff;
    padding: 30px 25px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}
h2 {
    text-align: center;
    color: #073b4c;
    margin-bottom: 25px;
}
input[type="text"], textarea, input[type="file"] {
    width: 100%;
    padding: 12px 10px;
    margin: 10px 0 15px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}
button {
    width: 100%;
    padding: 12px;
    background: #06d6a0;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #05c391;
}
p.error {
    color: #ef476f;
    font-weight: 600;
    text-align: center;
    margin-bottom: 15px;
}
a.back {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    color: #0077b6;
    font-weight: 600;
    transition: 0.3s;
}
a.back:hover {
    color: #023e8a;
}
@media (max-width: 600px){
    .container {
        margin: 30px 15px;
        padding: 20px;
    }
}
</style>
</head>
<body>

<div class="container">
    <h2>Tambah Kandidat Baru</h2>
    <?php if($error != '') echo "<p class='error'>$error</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Nama Kandidat:</label>
        <input type="text" name="nama" required>

        <label>Visi:</label>
        <textarea name="visi" rows="3" required></textarea>

        <label>Misi:</label>
        <textarea name="misi" rows="3" required></textarea>

        <label>Foto Kandidat:</label>
        <input type="file" name="foto" accept="image/*" required>

        <button type="submit" name="submit">Tambah Kandidat</button>
    </form>
    <a href="kelola_kandidat.php" class="back">← Kembali ke Kelola Kandidat</a>
</div>

</body>
</html>
