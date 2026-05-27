<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$group_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($group_id == 0) {
    header("Location: dashboard.php");
    exit;
}

// Cek apakah user adalah leader
$check = mysqli_query($conn, "
    SELECT id FROM groups 
    WHERE id = $group_id AND leader_id = $user_id
");

if (mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Hanya leader yang bisa menghapus group!";
    header("Location: dashboard.php");
    exit;
}

// Hapus group (foreign key akan otomatis menghapus data terkait)
$query = mysqli_query($conn, "DELETE FROM groups WHERE id = $group_id");

if ($query) {
    $_SESSION['success'] = "Group berhasil dihapus!";
} else {
    $_SESSION['error'] = "Gagal menghapus group: " . mysqli_error($conn);
}

header("Location: dashboard.php");
exit;
?>