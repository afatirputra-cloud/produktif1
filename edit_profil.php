<?php
session_start();
include('koneksi/koneksi.php');

if(empty($_SESSION['id_user'])){
    header("location:login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// ambil data user
$sql = "SELECT nama,email,foto FROM user WHERE id_user='$id_user'";
$query = mysqli_query($koneksi,$sql);
$data = mysqli_fetch_assoc($query);

$nama  = $data['nama'];
$email = $data['email'];
$foto  = $data['foto'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profil</title>

<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background-color: #f4f8fb;
}

/* Card */
.card-edit {
    max-width: 700px;
    margin: 50px auto;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Header */
.card-header {
    background-color: #0d6efd;
    color: white;
    text-align: center;
    font-size: 18px;
}

/* Foto preview */
.preview-img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #0d6efd;
    margin-bottom: 10px;
}

/* Button */
.btn-info {
    background-color: #0d6efd;
    border: none;
}

.btn-info:hover {
    background-color: #0b5ed7;
}
</style>

</head>
<body>

<div class="container">

<!-- ALERT -->
<?php if((!empty($_GET['notif']))&&(!empty($_GET['jenis']))){ ?>
    <?php if($_GET['notif']=="editkosong"){ ?>
        <div class="alert alert-danger mt-3 text-center">
            Maaf data <?php echo $_GET['jenis'];?> wajib di isi
        </div>
    <?php } ?>
<?php } ?>

<div class="card card-edit">
    
    <div class="card-header">
        <i class="fas fa-user-edit"></i> EDIT PROFIL
    </div>

    <div class="card-body">

        <form method="post" action="konfirmasieditprofil.php" enctype="multipart/form-data">

            <!-- FOTO -->
            <div class="text-center mb-3">
                <img src="foto/<?php echo $foto; ?>" class="preview-img">
            </div>

            <div class="mb-3">
                <label class="form-label">Foto</label>
                <input type="file" class="form-control" name="foto">
            </div>

            <!-- NAMA -->
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" value="<?php echo $nama;?>">
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" name="email" value="<?php echo $email;?>">
            </div>

            <!-- BUTTON -->
            <div class="d-flex justify-content-between">
                <a href="profil.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn btn-info">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>

        </form>

    </div>
</div>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>