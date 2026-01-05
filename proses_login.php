<?php
// Contoh username & password
$valid_username = "admin";
$valid_password = "admin";

$username = $_POST['username'];
$password = $_POST['password'];

if ($username == $valid_username && $password == $valid_password) {
    // Simpan session
    session_start();
    $_SESSION['username'] = $username;

    // Redirect ke index.php
    header("Location: dashboard.php");
    exit;
} else {
    echo "Login gagal! <a href='admin.php'>Coba lagi</a>";
}
?>