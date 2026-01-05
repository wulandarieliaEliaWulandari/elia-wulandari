<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$kode_sayur=$_POST['kode'];
$nama_sayur=$_POST['nama_sayur'];
$banyak_sayur=$_POST['banyak_sayur'];
$harga_sayur=$_POST['harga_sayur'];

include "../koneksi.php";

$simpan=$koneksi->query("insert into sayur(kode_sayur,nama_sayur,banyak_sayur,harga_sayur) 
                        values ('$kode_sayur', '$nama_sayur', '$banyak_sayur', '$harga_sayur')");

if($simpan==true){

    header("location:tampil-mahasiswa.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>