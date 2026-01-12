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
$umur=$_POST['umur'];
$sebagai=$_POST['sebagai'];
$alamat=$_POST['alamat'];

$ubah=$koneksi->query("update karyawan set nama='$nama', umur='$umur', jabatan='$sebagai', alamat='$alamat' where id='$id'");

if($ubah==true){

    header("location:tampil-karyawan.php?pesan=editBerhasil");
} else{
    echo "Error";
}

?>