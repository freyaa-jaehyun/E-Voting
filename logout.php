<?php
session_start();

// Hapus semua data sesi
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout | E-Voting Sekolah</title>
    <style>
        :root {
            --biru: #0077b6;
            --biru-tua: #023e8a;
            --putih: #ffffff;
            --abu: #f8f9fa;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, var(--biru), var(--biru-tua));
            margin: 0;
            padding: 0;
            color: var(--putih);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .logout-box {
            background: var(--putih);
            color: #333;
            padding: 40px 35px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 400px;
            animation: fadeIn 0.8s ease;
        }

        .logout-box h2 {
            color: var(--biru);
            margin-bottom: 10px;
        }

        .logout-box p {
            color: #555;
            font-size: 15px;
        }

        .spinner {
            margin: 20px auto;
            width: 50px;
            height: 50px;
            border: 5px solid #eee;
            border-top: 5px solid var(--biru);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        a.btn {
            display: inline-block;
            margin-top: 15px;
            background: var(--biru);
            color: var(--putih);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s;
        }

        a.btn:hover {
            background: var(--biru-tua);
        }

        footer {
            position: fixed;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: var(--putih);
            font-size: 13px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @media (max-width: 480px) {
            .logout-box {
                padding: 30px 25px;
            }
            .logout-box h2 {
                font-size: 20px;
            }
            a.btn {
                padding: 8px 16px;
            }
        }
    </style>
    <script>
        // Otomatis kembali ke halaman login setelah 4 detik
        setTimeout(() => {
            window.location.href = "login.php";
        }, 4000);
    </script>
</head>
<body>

<div class="logout-box">
    <h2>👋 Anda Telah Logout</h2>
    <p>Terima kasih telah menggunakan sistem E-Voting Sekolah.</p>
    <div class="spinner"></div>
    <p>Anda akan diarahkan ke halaman login dalam beberapa detik...</p>
    <a href="login.php" class="btn">Kembali ke Login</a>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> E-Voting Sekolah | Dieng Cyber
</footer>

</body>
</html>
