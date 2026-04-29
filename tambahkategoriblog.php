<?php
include('koneksi/koneksi.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kategori Blog</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background-color: #f4f8fb;
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    height: 100vh;
    position: fixed;
    background-color: #0d6efd;
    color: white;
    padding-top: 20px;
}

.sidebar h4 {
    text-align: center;
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
}

.sidebar a:hover {
    background-color: #0b5ed7;
}

/* CONTENT */
.content {
    margin-left: 220px;
    padding: 20px;
}

/* CARD */
.card {
    border-radius: 10px;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4><i class="fas fa-blog"></i> AdminBlog</h4>

    <a href="#"><i class="fas fa-user"></i> Profil</a>
    <a href="#"><i class="fas fa-database"></i> Data Master</a>
    <a href="#"><i class="fas fa-folder"></i> Konten</a>
    <a href="#"><i class="fas fa-newspaper"></i> Blog</a>
    <a href="kategoriblog.php"><i class="fas fa-tags"></i> Kategori Blog</a>
    <a href="#"><i class="fas fa-cog"></i> Pengaturan User</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- HEADER -->
    <div class="mb-4">
        <h4><i class="fas fa-plus"></i> Tambah Kategori Blog</h4>
    </div>

    <!-- NOTIF -->
    <?php if(!empty($_GET['notif'])){ ?>
        <?php if($_GET['notif']=="kosong"){ ?>
            <div class="alert alert-danger">
                Kategori blog wajib diisi!
            </div>
        <?php } ?>
    <?php } ?>

     <!-- NOTIF -->
    <?php if(!empty($_GET['notif'])){ ?>
        <?php if($_GET['notif']=="tambahkosong"){ ?>
            <div class="alert alert-danger" role="alert">
                Maaf data kategori blog wajib di isi
            </div>
        <?php } ?>
    <?php } ?>
    <!-- FORM -->
    <div class="card p-4">
        <form class="form-horizontal" method="post" action="konfirmasitambahkategoriblog.php">

            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Kategori Blog</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="kategori_blog" placeholder="Masukkan kategori blog">
                </div>
            </div>

            <div class="text-end">
                <a href="kategoriblog.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>

        </form>
    </div>

</div>

</body>
</html>