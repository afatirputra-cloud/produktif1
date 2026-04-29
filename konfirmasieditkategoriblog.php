<?php
session_start();
include('koneksi/koneksi.php');

// cek apakah session id_kategori_blog ada
if(isset($_SESSION['id_kategori_blog'])){

    $id_kategori_blog = $_SESSION['id_kategori_blog'];
    $kategori_blog = $_POST['kategori_blog'];

    // validasi kosong
    if(empty($kategori_blog)){

        header("Location:editkategoriblog.php?data=".$id_kategori_blog."&notif=editkosong");
        exit();

    } else {

        // query update
        $sql = "UPDATE kategori_blog 
                SET kategori_blog='$kategori_blog' 
                WHERE id_kategori_blog='$id_kategori_blog'";

        $query = mysqli_query($koneksi,$sql);

        // hapus session
        unset($_SESSION['id_kategori_blog']);

        // cek berhasil atau tidak
        if($query){
            header("Location:kategoriblog.php?notif=editberhasil");
        } else {
            header("Location:editkategoriblog.php?data=".$id_kategori_blog."&notif=gagal");
        }

        exit();
    }

} else {
    // jika tidak ada session
    header("Location:kategoriblog.php");
    exit();
}
?>