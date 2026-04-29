<?php
session_start();
include('koneksi/koneksi.php');

if(empty($_SESSION['id_user'])){
    header("location:login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// get profil
$sql = "SELECT nama,email,foto FROM user WHERE id_user='$id_user'";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

$nama  = $data['nama'];
$email = $data['email'];
$foto  = $data['foto'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f8fb;
        }

        .card-profil {
            max-width: 700px;
            margin: 50px auto;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header {
            background-color: #0d6efd;
            color: white;
            font-size: 18px;
            text-align: center;
        }

        .table td {
            vertical-align: middle;
        }

        .foto-profil {
            width: 150px;
            border-radius: 10px;
            border: 3px solid #0d6efd;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand">MyProfile</span>
        <a href="logout.php" class="btn btn-light btn-sm">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

<div class="container">

<?php if(!empty($_GET['notif']) && $_GET['notif']=="editberhasil"){ ?>
<div class="alert alert-success mt-3 text-center">
    Data berhasil diubah
</div>
<?php } ?>

<div class="card card-profil">
    <div class="card-header">
        <i class="fas fa-user-circle"></i> PROFIL
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <td width="30%"><strong>Foto</strong></td>
                <td width="70%" class="text-center">
                    <?php
$path_foto = "foto/".$foto;

// debug (hapus nanti)
echo "<small>$path_foto</small><br>";

if(empty($foto) || !file_exists($path_foto)){
    $path_foto = "foto/default.png";
}
?>

<img src="<?php echo $path_foto; ?>" class="foto-profil">
                </td>
            </tr>

            <tr>
                <td><strong>Nama</strong></td>
                <td><?php echo $nama; ?></td>
            </tr>

            <tr>
                <td><strong>Email</strong></td>
                <td><?php echo $email; ?></td>
            </tr>
        </table>

        <!-- BUTTON -->
        <div class="text-center">
            <a href="edit_profil.php" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Profil
            </a>
        </div>

    </div>
</div>

</div>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>