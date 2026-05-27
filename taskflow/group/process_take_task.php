<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$task_id = (int) $_GET['task_id'];
$group_id = (int) $_GET['group_id'];

// Cek apakah user adalah member
$check_member = mysqli_query($conn, "
    SELECT id FROM group_members 
    WHERE group_id = $group_id AND user_id = $user_id
");

if (mysqli_num_rows($check_member) == 0) {
    $_SESSION['error'] = "Anda bukan member group ini!";
    header("Location: group_detail.php?id=$group_id");
    exit;
}

// Cek apakah task sudah diambil orang lain
$check_taken = mysqli_query($conn, "
    SELECT id FROM assigned_tasks 
    WHERE task_id = $task_id AND status != 'approved'
");

if (mysqli_num_rows($check_taken) > 0) {
    $_SESSION['error'] = "Tugas sudah diambil oleh member lain!";
    header("Location: group_detail.php?id=$group_id");
    exit;
}

// Ambil task
$query = mysqli_query($conn, "
    INSERT INTO assigned_tasks (task_id, member_id, status) 
    VALUES ($task_id, $user_id, 'pending')
");

if ($query) {
    $_SESSION['success'] = "Berhasil mengambil tugas!";
} else {
    $_SESSION['error'] = "Gagal mengambil tugas: " . mysqli_error($conn);
}

header("Location: group_detail.php?id=$group_id");
exit;
?>