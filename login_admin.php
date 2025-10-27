<?php
session_start();

// Login admin demo tanpa database
if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Login demo untuk admin
    if($email === "admin@evote.com" && $password === "admin123"){
        $_SESSION['admin_login'] = "Admin Demo";
        $_SESSION['email_admin'] = $email;
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $error = "Email atau Password salah! Gunakan: admin@evote.com / admin123";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Demo | E-Voting Sekolah</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #0d47a1, #1976d2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }
        h2 {
            color: #0d47a1;
            margin-bottom: 10px;
        }
        p {
            color: #555;
            font-size: 14px;
            margin-bottom: 25px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        input[type="submit"], input[type="reset"] {
            width: 48%;
            background: #0d47a1;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="reset"] {
            background: #888;
        }
        input[type="submit"]:hover {
            background: #002171;
        }
        input[type="reset"]:hover {
            background: #555;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }
        .demo-info {
            color: #777;
            font-size: 13px;
            margin-top: 10px;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            color: #0d47a1;
            font-size: 14px;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-10px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Admin Demo</h2>
    <p>Masuk sebagai admin untuk mengelola e-voting</p>

    <form method="post">
        <input type="text" name="email" placeholder="Masukkan Email Admin" required>
        <input type="password" name="password" placeholder="Masukkan Password" required>
        <div style="display: flex; justify-content: space-between;">
            <input type="submit" name="submit" value="Login">
            <input type="reset" value="Reset">
        </div>
    </form>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <p class="demo-info">Gunakan Email: <b>admin@evote.com</b><br>Password: <b>admin123</b></p>

    <a href="login.php">← Kembali ke Login Pengguna</a>
</div>

</body>
</html>
