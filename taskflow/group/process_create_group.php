<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$group_name = trim($_POST['group_name']);

if (empty($group_name)) {
    $_SESSION['error'] = "Nama group tidak boleh kosong!";
    header("Location: dashboard.php");
    exit;
}

// Generate random token 6 karakter
function generateToken($conn)
{
    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ0123456789';
    $token = '';

    do {
        $token = '';
        for ($i = 0; $i < 6; $i++) {
            $token .= $characters[rand(0, strlen($characters) - 1)];
        }
        $check = mysqli_query($conn, "SELECT id FROM groups WHERE join_token = '$token'");
    } while (mysqli_num_rows($check) > 0);

    return $token;
}

$token = generateToken($conn);

$query = mysqli_query($conn, "
    INSERT INTO groups (name, leader_id, join_token) 
    VALUES ('$group_name', $user_id, '$token')
");

if ($query) {
    $group_id = mysqli_insert_id($conn);

    mysqli_query($conn, "
        INSERT INTO group_members (group_id, user_id) 
        VALUES ($group_id, $user_id)
    ");

    $_SESSION['success'] = "Group '$group_name' berhasil dibuat! Token: $token";
} else {
    $_SESSION['error'] = "Gagal membuat group: " . mysqli_error($conn);
}

header("Location: dashboard.php");
exit;
?>