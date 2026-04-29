<?php
session_start();

// kalau sudah login
if(!empty($_SESSION['id_user'])){
    header("location:profil.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f4f8fb;
}

.login-card {
    max-width: 350px;
    margin: 100px auto;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.login-title {
    text-align: center;
    margin-bottom: 20px;
    color: #0d6efd;
    font-weight: bold;
}
</style>

</head>
<body>

<div class="login-card">

    <h4 class="login-title">Login</h4>

    <!-- NOTIF -->
    <?php if(!empty($_GET['notif'])){ ?>
        <?php if($_GET['notif']=="gagal"){ ?>
            <div class="alert alert-danger text-center">
                Username atau Password salah
            </div>
        <?php } ?>

        <?php if($_GET['notif']=="kosong"){ ?>
            <div class="alert alert-warning text-center">
                Harap isi semua field
            </div>
        <?php } ?>
    <?php } ?>

    <form action="konfirmasilogin.php" method="POST">

        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username">
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password">
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>
