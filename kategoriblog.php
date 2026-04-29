<?php
include('koneksi/koneksi.php');
// aksi hapus
if((isset($_GET['aksi'])) && (isset($_GET['data']))){
    
    if($_GET['aksi'] == 'hapus'){
        
        $id_kategori_blog = $_GET['data'];

        // query hapus
        $sql_dh = "DELETE FROM kategori_blog 
                   WHERE id_kategori_blog = '$id_kategori_blog'";
        
        mysqli_query($koneksi, $sql_dh);

        // redirect + notif
        header("Location:kategoriblog.php?notif=hapusberhasil");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kategori Blog</title>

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

/* HEADER */
.header {
    background: white;
    padding: 10px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

/* CARD */
.card {
    border-radius: 10px;
}

/* BUTTON */
.btn-primary {
    background-color: #0d6efd;
    border: none;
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
    <a href="#"><i class="fas fa-tags"></i> Kategori Blog</a>
    <a href="#"><i class="fas fa-cog"></i> Pengaturan User</a>
    <a href="#"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- HEADER -->
    <div class="header d-flex justify-content-between">
        <h5><i class="fas fa-tags"></i> Kategori Blog</h5>
        <a href="tambahkategoriblog.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Kategori Blog
        </a>
    </div>

    <!-- SEARCH -->
    <div class="mb-3 d-flex">
        <input type="text" class="form-control me-2" placeholder="Search">
        <button class="btn btn-primary">Search</button>
    </div>

   <div class="col-sm-12">
 <?php if(!empty($_GET['notif'])){?>
 
    <?php if($_GET['notif']=="tambahberhasil"){?>
    <div class="alert alert-success">Data Berhasil Ditambahkan</div>
    
    <?php } else if($_GET['notif']=="editberhasil"){?>
    <div class="alert alert-success">Data Berhasil Diubah</div>

    <?php } else if($_GET['notif']=="hapusberhasil"){?>
    <div class="alert alert-success">Data Berhasil Dihapus</div>

    <?php }?>
    
 <?php }?>
</div>


    <!-- TABLE -->
    <div class="card p-3">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th width="80%">Kategori Blog</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
<a href="javascript:if(confirm('Yakin hapus <?php echo $kategori_blog;?>?'))
window.location.href='kategoriblog.php?aksi=hapus&data=<?php echo $id_kategori_blog;?>'"
class="btn btn-sm btn-warning">
<i class="fas fa-trash"></i> Hapus
</a>
            <?php
            $sql_k = "SELECT id_kategori_blog, kategori_blog FROM kategori_blog ORDER BY kategori_blog";
            $query_k = mysqli_query($koneksi, $sql_k);
            $no = 1;

            while($data_k = mysqli_fetch_assoc($query_k)){
            ?>

                <tr>
                    <td><?php echo $no;?></td>
                    <td><?php echo $data_k['kategori_blog'];?></td>
                    <td class="text-center">

                        <a href="editkategoriblog.php?data=<?php echo $data_k['id_kategori_blog'];?>"
                        class="btn btn-sm btn-info text-white">
                        <i class="fas fa-edit"></i> Edit</a>

                        <a href="javascript:if(confirm('Yakin hapus <?php echo $data_k['kategori_blog'];?>?')) 
                        window.location.href='kategoriblog.php?aksi=hapus&data=<?php echo $data_k['id_kategori_blog'];?>&notif=hapusberhasil'"
                        class="btn btn-sm btn-warning">
                        <i class="fas fa-trash"></i> Hapus</a>

                    </td>
                </tr>

            <?php $no++; } ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>

