<?php
session_start();
include('koneksi.php');

// Pastikan pengguna sudah login
if(!isset($_SESSION['login'])){
    header('Location: login.php');
    exit;
}

// Ambil total suara per kandidat
$query = "
    SELECT k.id, k.nama, k.foto, k.visi, k.misi, 
    COUNT(h.id) AS total_suara
    FROM kandidat k
    LEFT JOIN hasil_voting h ON k.id = h.id_kandidat
    GROUP BY k.id, k.nama, k.foto, k.visi, k.misi
";
$hasil = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Voting</title>
    <style>
        /* ====== Reset & Global ====== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: "Poppins", Arial, sans-serif;
            background: #f1f5f9;
            color: #333;
            line-height: 1.6;
        }

        /* ====== Header ====== */
        header {
            background: linear-gradient(90deg, #1e3a5f, #1e3a5f);
            color: #ffffff;
            text-align: center;
            padding: 25px 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* ====== Container ====== */
        .container {
            width: 90%;
            margin: 40px auto;
            position: relative;
        }

        h2 {
            color: #023e8a;
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        /* Tombol kembali berupa ikon saja */
        .btn-back {
            position: absolute;
            left: 0;
            top: -10px;
            background: #0077b6;
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 50%;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s ease;
        }
        .btn-back:hover {
            background: #023e8a;
        }

        /* ====== Grid Kandidat ====== */
        .kandidat {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            justify-items: center;
        }

        /* ====== Card ====== */
        .card {
            background: white;
            width: 100%;
            max-width: 320px;
            padding: 18px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }

        .card img {
            width: 120px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
            border: 3px solid #0077b6;
        }

        .card h3 {
            color: #023e8a;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 14px;
            color: #444;
            text-align: left;
            margin-bottom: 6px;
            width: 100%;
        }

        .jumlah-suara {
            background: #caf0f8;
            padding: 8px;
            border-radius: 8px;
            margin-top: 10px;
            font-weight: 600;
            color: #023e8a;
            width: 100%;
            text-align: center;
        }

        /* ====== Footer ====== */
        footer {
            background: linear-gradient(90deg, #1e3a5f, #1e3a5f);
            color: #ffffff;
            text-align: center;
            padding: 20px 0;
            font-size: 14px;
            box-shadow: 0 -2px 6px rgba(0,0,0,0.1);
            margin-top: 40px;
        }

        /* ====== Responsif ====== */
        @media (max-width: 768px) {
            header h1 {
                font-size: 20px;
            }
            .container {
                margin: 25px auto;
            }
            .btn-back {
                padding: 8px 12px;
                font-size: 16px;
            }
            .card img {
                width: 100px;
                height: 130px;
            }
            .card h3 {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .card {
                padding: 15px;
            }
            .card img {
                width: 90px;
                height: 110px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Hasil Voting</h1>
</header>

<div class="container">
    <!-- Tombol kembali sebagai ikon -->
    <button class="btn-back" onclick="history.back()">←</button>

    <h2>Rekapitulasi Suara Kandidat</h2>

    <div class="kandidat">
        <?php
        if(mysqli_num_rows($hasil) > 0){
            while($data = mysqli_fetch_assoc($hasil)){
                echo "
                <div class='card'>
                    <img src='upload/".htmlspecialchars($data['foto'])."' alt='".htmlspecialchars($data['nama'])."'>
                    <h3>".htmlspecialchars($data['nama'])."</h3>
                    <p><strong>Visi:</strong> ".htmlspecialchars($data['visi'])."</p>
                    <p><strong>Misi:</strong> ".htmlspecialchars($data['misi'])."</p>
                    <div class='jumlah-suara'>Total Suara: ".htmlspecialchars($data['total_suara'])."</div>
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
    &copy; <?php echo date("Y"); ?> E-Voting Sekolah | Semua Hak Dilindungi
</footer>

</body>
</html>
