<?php
session_start();
include('koneksi.php');

// Ambil ID kandidat dari URL
if(!isset($_GET['id'])){
    header('Location: kelola_kandidat.php');
    exit;
}
$id = intval($_GET['id']);

// Ambil data kandidat dari database
$query = mysqli_query($conn, "SELECT * FROM kandidat WHERE id=$id");
$kandidat = mysqli_fetch_assoc($query);

// Jika kandidat tidak ada
if(!$kandidat){
    header('Location: kelola_kandidat.php');
    exit;
}

// Inisialisasi variabel error
$error = '';

// Proses form edit
if(isset($_POST['submit'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $visi = mysqli_real_escape_string($conn, $_POST['visi']);
    $misi = mysqli_real_escape_string($conn, $_POST['misi']);

    // Cek apakah ada file foto baru
    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ''){
        $foto_name = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $upload_dir = "upload/";
        $ext = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if(in_array($ext, $allowed)){
            $new_name = time().'_'.$foto_name;
            move_uploaded_file($foto_tmp, $upload_dir.$new_name);
            // Hapus foto lama jika ada
            if(file_exists($upload_dir.$kandidat['foto'])){
                unlink($upload_dir.$kandidat['foto']);
            }
            $foto_db = $new_name;
        } else {
            $error = "Format foto tidak didukung!";
            $foto_db = $kandidat['foto']; // tetap pakai foto lama
        }
    } else {
        $foto_db = $kandidat['foto']; // tetap pakai foto lama
    }

    if(empty($error)){
        $update = mysqli_query($conn, "UPDATE kandidat SET 
            nama='$nama', visi='$visi', misi='$misi', foto='$foto_db' WHERE id=$id");
        if($update){
            header('Location: kelola_kandidat.php');
            exit;
        } else {
            $error = "Gagal memperbarui data kandidat!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Kandidat - Admin</title>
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
    input[type="text"], textarea {
        width: 100%;
        padding: 12px 10px;
        margin: 10px 0 15px 0;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
    }
    input[type="file"] {
        margin-bottom: 15px;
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
    img {
        display: block;
        max-width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        margin: 0 auto 15px auto;
        border: 3px solid #06d6a0;
        background: #e0f7f1;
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
    p.error {
        color: #ef476f;
        font-weight: 600;
        text-align: center;
        margin-bottom: 15px;
    }

    @media (max-width: 600px){
        .container {
            margin: 30px 15px;
            padding: 20px;
        }
        img {
            max-width: 120px;
            height: 120px;
        }
    }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Kandidat</h2>
    <?php if($error != '') echo "<p class='error'>$error</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <img src="upload/<?php echo htmlspecialchars($kandidat['foto']); ?>" alt="Foto Kandidat">
        <label>Nama Kandidat:</label>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($kandidat['nama']); ?>" required>

        <label>Visi:</label>
        <textarea name="visi" rows="3" required><?php echo htmlspecialchars($kandidat['visi']); ?></textarea>

        <label>Misi:</label>
        <textarea name="misi" rows="3" required><?php echo htmlspecialchars($kandidat['misi']); ?></textarea>

        <label>Ganti Foto Kandidat:</label>
        <input type="file" name="foto" accept="image/*">

        <button type="submit" name="submit">Simpan Perubahan</button>
    </form>
    <a href="kelola_kandidat.php" class="back">← Kembali ke Kelola Kandidat</a>
</div>

</body>
</html>
