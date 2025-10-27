<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "evoting_db"; // nama database kamu

$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("❌ Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
