<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

include "../koneksi.php";

$id=$_POST['id'];
$nama=$_POST['nama'];
$harga=$_POST['harga'];
$stock=$_POST['stock'];
$jenis=$_POST['jenis'];

$ubah=$koneksi->query("update menu set nama='$nama', harga='$harga', stock='$stock', jenis='$jenis' where id='$id'");

if($ubah==true){

    header("location:tampil-menu.php?pesan=editBerhasil");
} else{
    echo "Error";
}

?>