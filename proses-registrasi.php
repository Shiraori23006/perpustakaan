<?php
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];
$password2 = $_POST['password2'];

if($password != $password2){
    $_SESSION['reg_error'] = "Password dan konfirmasi password tidak sesuai.";
    header("Location: registrasi.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if(mysqli_num_rows($result) > 0){
    $_SESSION['reg_error'] = "Username sudah terdaftar.";
    header("Location: registrasi.php");
    exit();
}

$hash_password = password_hash($password, PASSWORD_DEFAULT);
mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$hash_password')");
$_SESSION['reg_success'] = "Registrasi berhasil. Silakan login.";
header("Location: login.php");
exit();

?>