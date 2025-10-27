<?php
session_start();
include('koneksi.php');



// Ambil ID kandidat dari URL
if(!isset($_GET['id'])){
    header('Location: kelola_kandidat.php');
    exit;
}

$id = intval($_GET['id']);

// Ambil data kandidat untuk hapus foto
$query = mysqli_query($conn, "SELECT * FROM kandidat WHERE id=$id");
if(mysqli_num_rows($query) == 0){
    echo "Kandidat tidak ditemukan!";
    exit;
}
$kandidat = mysqli_fetch_assoc($query);

// Hapus foto jika ada
$foto_path = "upload/".$kandidat['foto'];
if(file_exists($foto_path)){
    unlink($foto_path);
}

// Hapus data kandidat dari database
$hapus = mysqli_query($conn, "DELETE FROM kandidat WHERE id=$id");
if($hapus){
    header('Location: kelola_kandidat.php');
    exit;
} else {
    echo "Gagal menghapus kandidat!";
}
?>
