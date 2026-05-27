<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$group_id = (int) $_POST['group_id'];
$task_title = trim($_POST['task_title']);

if (empty($task_title)) {
    $_SESSION['error'] = "Task title tidak boleh kosong!";
    header("Location: group_detail.php?id=$group_id");
    exit;
}

// Cek apakah user adalah leader
$check = mysqli_query($conn, "
    SELECT id FROM groups 
    WHERE id = $group_id AND leader_id = $user_id
");

if (mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Hanya leader yang bisa menambah tugas!";
    header("Location: group_detail.php?id=$group_id");
    exit;
}

// Insert task
$query = mysqli_query($conn, "
    INSERT INTO group_tasks (group_id, title, created_by) 
    VALUES ($group_id, '$task_title', $user_id)
");

if ($query) {
    $_SESSION['success'] = "Tugas berhasil ditambahkan!";
} else {
    $_SESSION['error'] = "Gagal menambah tugas: " . mysqli_error($conn);
}

header("Location: group_detail.php?id=$group_id");
exit;
?>