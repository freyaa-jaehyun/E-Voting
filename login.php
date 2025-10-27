<?php
session_start();
include('koneksi.php');

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Login demo
    if($email === "demo@evote.com" && $password === "12345"){
        $_SESSION['login'] = "Pengguna Demo";
        $_SESSION['email'] = $email;
        header('Location: index.php');
        exit;
    } else {
        $error = "❌ Email atau Password salah!<br>Gunakan: demo@evote.com / 12345";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Voting Sekolah</title>
    <style>
        :root {
            --biru: #0077b6;
            --biru-tua: #023e8a;
            --biru-muda: #caf0f8;
            --putih: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--biru), var(--biru-tua));
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: var(--putih);
            padding: 40px 35px;
            border-radius: 16px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            transition: all 0.3s ease;
        }

        .login-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }

        h2 {
            color: var(--biru);
            margin-bottom: 10px;
        }

        p.sub {
            color: #555;
            font-size: 14px;
            margin-bottom: 25px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: var(--biru);
            outline: none;
            box-shadow: 0 0 6px rgba(0,119,182,0.3);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: var(--biru);
            border: none;
            color: var(--putih);
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: background 0.3s;
        }

        .btn:hover {
            background: var(--biru-tua);
        }

        .btn-reset {
            background: #ccc;
            color: #333;
            font-weight: 500;
        }

        .btn-reset:hover {
            background: #bbb;
        }

        .error {
            background: #ffe6e6;
            color: #d32f2f;
            border-left: 5px solid #d32f2f;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
            font-size: 14px;
        }

        .demo-info {
            color: #555;
            font-size: 13px;
            margin-top: 20px;
            background: var(--biru-muda);
            padding: 10px;
            border-radius: 8px;
        }

        footer {
            position: fixed;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 30px 25px;
                width: 90%;
            }
            h2 {
                font-size: 22px;
            }
            .btn {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🔐 Login E-Voting Sekolah</h2>
    <p class="sub">Masuk untuk melanjutkan ke sistem e-voting</p>
    
    <form method="post">
        <input type="text" name="email" placeholder="Masukkan Email" required>
        <input type="password" name="password" placeholder="Masukkan Password" required>
        <button type="submit" name="submit" class="btn">Login</button>
        <button type="reset" class="btn btn-reset">Reset</button>
    </form>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <p class="demo-info">
        💡 Login Demo: <br>
        <b>Email:</b> demo@evote.com <br>
        <b>Password:</b> 12345
    </p>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> E-Voting Sekolah | Dikembangkan oleh Dieng Cyber
</footer>

</body>
</html>
