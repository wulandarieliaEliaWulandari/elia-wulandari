<?php
$host = "localhost";
$user = "ti2q9997_wulandari";
$pass = "eliawlndr212345";
$db   = "ti2q9997_elia";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>