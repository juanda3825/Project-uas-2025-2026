<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$umur=$_POST['umur'];
$nama=$_POST['nama'];
$sebagai=$_POST['sebagai'];
$alamat=$_POST['alamat'];

include "../koneksi.php";

$simpan=$koneksi->query("insert into karyawan(nama,umur,jabatan,alamat) 
                        values ('$nama', '$umur', '$sebagai', '$alamat')");

if($simpan==true){

    header("location:tampil-karyawan.php?pesan=inputBerhasil");
} else{
    echo "Error";
}
?>