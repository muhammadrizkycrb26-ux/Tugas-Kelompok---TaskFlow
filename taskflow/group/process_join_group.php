<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$token = trim($_POST['token']);

if (empty($token)) {
    $_SESSION['error'] = "Token tidak boleh kosong!";
    header("Location: dashboard.php");
    exit;
}

$group_query = mysqli_query($conn, "SELECT * FROM groups WHERE join_token = '$token'");

if (mysqli_num_rows($group_query) == 0) {
    $_SESSION['error'] = "Token tidak valid!";
    header("Location: dashboard.php");
    exit;
}

$group = mysqli_fetch_assoc($group_query);
$group_id = $group['id'];

$check_member = mysqli_query($conn, "
    SELECT id FROM group_members 
    WHERE group_id = $group_id AND user_id = $user_id
");

if (mysqli_num_rows($check_member) > 0) {
    $_SESSION['error'] = "Anda sudah menjadi member di group ini!";
    header("Location: dashboard.php");
    exit;
}

if ($group['leader_id'] == $user_id) {
    $_SESSION['error'] = "Anda adalah leader dari group ini!";
    header("Location: dashboard.php");
    exit;
}

$join_query = mysqli_query($conn, "
    INSERT INTO group_members (group_id, user_id) 
    VALUES ($group_id, $user_id)
");

if ($join_query) {
    $_SESSION['success'] = "Berhasil join ke group '" . $group['name'] . "'!";
} else {
    $_SESSION['error'] = "Gagal join group: " . mysqli_error($conn);
}

header("Location: dashboard.php");
exit;
?>