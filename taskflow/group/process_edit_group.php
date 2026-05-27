<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$group_id = (int)$_POST['group_id'];
$new_name = trim($_POST['group_name']);

if (empty($new_name)) {
    $_SESSION['error'] = "Nama group tidak boleh kosong!";
    header("Location: group_detail.php?id=$group_id");
    exit;
}

// Cek apakah user adalah leader
$check = mysqli_query($conn, "
    SELECT id FROM groups 
    WHERE id = $group_id AND leader_id = $user_id
");

if (mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Hanya leader yang bisa mengedit group!";
    header("Location: group_detail.php?id=$group_id");
    exit;
}

// Update nama group
$query = mysqli_query($conn, "
    UPDATE groups 
    SET name = '$new_name' 
    WHERE id = $group_id
");

if ($query) {
    $_SESSION['success'] = "Nama group berhasil diubah menjadi '$new_name'!";
} else {
    $_SESSION['error'] = "Gagal mengubah nama: " . mysqli_error($conn);
}

header("Location: group_detail.php?id=$group_id");
exit;
?>