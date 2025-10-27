<?php
session_start();
if(!isset($_SESSION['pemilih'])){
    $_SESSION['pemilih'] = [];
}

$error = '';
// Edit mode
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $data_edit = $_SESSION['pemilih'][$edit_id];
}

if(isset($_POST['submit'])){
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);

    if($nama==''||$email==''){
        $error = "Semua field harus diisi!";
    }else{
        if(isset($_POST['edit_id'])){
            $id = intval($_POST['edit_id']);
            $_SESSION['pemilih'][$id] = [
                'nama'=>$nama,
                'email'=>$email,
                'sudah_voting'=>isset($_POST['sudah_voting'])
            ];
        }else{
            $_SESSION['pemilih'][] = [
                'nama'=>$nama,
                'email'=>$email,
                'sudah_voting'=>false
            ];
        }
        header('Location: kelola_pemilih.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($edit_id)?"Edit Pemilih":"Tambah Pemilih"; ?></title>
<style>
body{font-family:'Poppins',sans-serif;background:#f0f4f8;margin:0;padding:0;}
header{background:linear-gradient(135deg,#0d47a1,#1976d2);color:white;padding:20px;text-align:center;}
.container{max-width:500px;margin:30px auto;padding:20px;background:white;border-radius:10px;box-shadow:0 3px 10px rgba(0,0,0,0.2);}
h2{text-align:center;color:#073b4c;margin-bottom:20px;}
input{width:100%;padding:10px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
button{padding:10px 15px;background:#06d6a0;color:white;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:#05c391;}
p.error{color:red;text-align:center;}
a{display:inline-block;margin-top:10px;color:#0077b6;}
label{font-weight:600;}
</style>
</head>
<body>

<header>
<h1><?php echo isset($edit_id)?"Edit Pemilih":"Tambah Pemilih"; ?></h1>
</header>

<div class="container">
<h2><?php echo isset($edit_id)?"Edit Pemilih":"Tambah Pemilih"; ?></h2>
<?php if($error != '') echo "<p class='error'>$error</p>"; ?>
<form method="post">
<input type="hidden" name="edit_id" value="<?php echo isset($edit_id)?$edit_id:''; ?>">
<label>Nama Pemilih:</label>
<input type="text" name="nama" value="<?php echo isset($data_edit)?htmlspecialchars($data_edit['nama']):''; ?>" required>
<label>Email Pemilih:</label>
<input type="email" name="email" value="<?php echo isset($data_edit)?htmlspecialchars($data_edit['email']):''; ?>" required>
<?php if(isset($edit_id)){ ?>
<label><input type="checkbox" name="sudah_voting" <?php echo $data_edit['sudah_voting']?'checked':''; ?>> Sudah Voting</label>
<?php } ?>
<button type="submit" name="submit"><?php echo isset($edit_id)?"Simpan Perubahan":"Tambah Pemilih"; ?></button>
</form>
<a href="kelola_pemilih.php">← Kembali ke Daftar Pemilih</a>
</div>

</body>
</html>
