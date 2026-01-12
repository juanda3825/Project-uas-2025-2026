<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$harga=$_POST['harga'];
$nama=$_POST['nama'];
$stock=$_POST['stock'];
$jenis=$_POST['jenis'];

include "../koneksi.php";

$simpan=$koneksi->query("insert into menu(nama,harga,stock,jenis) 
                        values ('$nama', '$harga', '$stock', '$jenis')");

if($simpan==true){

    header("location:tampil-menu.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>