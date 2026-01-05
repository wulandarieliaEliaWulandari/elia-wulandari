<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

include "../koneksi.php";

$kode_sayur=$_POST['kode_sayur'];
$nama_sayur=$_POST['nama_sayur'];
$banyak_sayur=$_POST['banyak_sayur'];
$harga_sayur=$_POST['harga_sayur'];


$ubah=$koneksi->query("update mahasiswa set kode_sayur='$kode_sayur', nama_sayur='$nama_sayur', banyak_sayur='$banyak_sayur',  where kode_sayur='$kode_sayur'");

if($ubah==true){

    header("location:tampil-mahasiswa.php?pesan=editBerhasil");
} else{
    echo "Error";
}

?>