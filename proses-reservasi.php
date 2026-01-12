
<?php

include "koneksi.php";
$nama = $koneksi->real_escape_string($_POST['nama']); 
$email = $koneksi->real_escape_string($_POST['email']); 
$jenis = $koneksi->real_escape_string($_POST['jenis']); 
$nomor = $koneksi->real_escape_string($_POST['nomor']); 
$tanggal = $koneksi->real_escape_string($_POST['tanggal']); 
$jam = $koneksi->real_escape_string($_POST['jam']); 
$pesan = $koneksi->real_escape_string($_POST['pesan']); 

$simpan=$koneksi->query("insert into pemesanan(nama,email,jenis,nomor,tanggal,jam,pesan) 
                        values ('$nama', '$email', '$jenis','$nomor', '$tanggal', '$jam','$pesan')");

if($simpan==true){

    header("location:pemesanan.php?pesan=inputBerhasil");
} else{
    echo "Error";
}

?>