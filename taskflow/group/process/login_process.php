<?php

session_start();

require "../../config/database.php";

$username = trim($_POST['username']);
$password = trim($_POST['password']);
$captcha = trim($_POST['captcha']);

if($captcha != $_SESSION['captcha']){
    $_SESSION['error'] = "CAPTCHA SALAH";
    header("Location: ../login.php");
    exit;
}

$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE username='$username'"
);

if(mysqli_num_rows($query) < 1){
    $_SESSION['error'] = "USERNAME TIDAK DITEMUKAN";
    header("Location: ../login.php");
    exit;
}

$user = mysqli_fetch_assoc($query);

if(!password_verify($password, $user['password'])){
    $_SESSION['error'] = "PASSWORD SALAH";
    header("Location: ../login.php");
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];

header("Location: ../dashboard.php");

?>