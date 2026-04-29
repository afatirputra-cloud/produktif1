<?php
session_start();
include('koneksi/koneksi.php');

// CEK apakah tombol submit ditekan
if(isset($_POST['kategori_blog'])){

    $kategori_blog = trim($_POST['kategori_blog']);

    // VALIDASI KOSONG
    if(empty($kategori_blog)){
        header("Location:tambahkategoriblog.php?notif=kosong");
        exit();
    }

    // SIMPAN DATA
    $sql = "INSERT INTO kategori_blog (kategori_blog) 
            VALUES ('$kategori_blog')";

    $query = mysqli_query($koneksi, $sql);

    if($query){
        header("Location:kategoriblog.php?notif=tambahberhasil");
    } else {
        header("Location:tambahkategoriblog.php?notif=gagal");
    }

} else {
    // kalau akses langsung tanpa submit
    header("Location:kategoriblog.php");
}
?>