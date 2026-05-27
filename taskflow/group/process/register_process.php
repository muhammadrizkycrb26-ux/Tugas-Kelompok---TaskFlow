<?php
session_start();

require "../../config/database.php";

$username = trim($_POST['username']);
$password = trim($_POST['password']);
$captcha = trim($_POST['captcha']);

if($captcha != $_SESSION['captcha']){
    $_SESSION['error'] = "CAPTCHA SALAH";
    header("Location: ../register.php");
    exit;
}

if($username == "" || $password == ""){
    $_SESSION['error'] = "SEMUA FIELD WAJIB DIISI";
    header("Location: ../register.php");
    exit;
}

// Validasi username (minimal 3 karakter)
if(strlen($username) < 3){
    $_SESSION['error'] = "USERNAME MINIMAL 3 KARAKTER";
    header("Location: ../register.php");
    exit;
}

// Validasi password (minimal 6 karakter)
if(strlen($password) < 6){
    $_SESSION['error'] = "PASSWORD MINIMAL 6 KARAKTER";
    header("Location: ../register.php");
    exit;
}

$check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($check) > 0){
    $_SESSION['error'] = "USERNAME SUDAH DIGUNAKAN";
    header("Location: ../register.php");
    exit;
}

$hashPassword = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO users(username, password) VALUES('$username', '$hashPassword')");

$_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
header("Location: ../login.php");
exit;
?>