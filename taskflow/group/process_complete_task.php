<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$assigned_id = (int)$_GET['assigned_id'];
$group_id = (int)$_GET['group_id'];

// Update status jadi completed
$query = mysqli_query($conn, "
    UPDATE assigned_tasks 
    SET status = 'completed', completed_at = NOW() 
    WHERE id = $assigned_id AND member_id = $user_id
");

if($query){
    // Ambil informasi untuk notifikasi
    $task_info = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT at.*, gt.title, gt.group_id, g.leader_id, u.username as member_name
        FROM assigned_tasks at
        JOIN group_tasks gt ON at.task_id = gt.id
        JOIN groups g ON gt.group_id = g.id
        JOIN users u ON at.member_id = u.id
        WHERE at.id = $assigned_id
    "));
    
    // Buat notifikasi untuk leader
    $message = $task_info['member_name'] . " telah menyelesaikan tugas";
    mysqli_query($conn, "
        INSERT INTO notifications (group_id, user_id, from_user_id, task_id, assigned_task_id, message) 
        VALUES (
            {$task_info['group_id']}, 
            {$task_info['leader_id']}, 
            $user_id, 
            {$task_info['task_id']}, 
            $assigned_id,
            '$message'
        )
    ");
    
    $_SESSION['success'] = "Tugas selesai! Menunggu approval dari leader.";
} else {
    $_SESSION['error'] = "Gagal menyelesaikan tugas: " . mysqli_error($conn);
}

header("Location: group_detail.php?id=$group_id");
exit;
?>