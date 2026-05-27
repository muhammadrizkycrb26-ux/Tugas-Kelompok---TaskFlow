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

$check_leader = mysqli_query($conn, "
    SELECT id FROM groups 
    WHERE id = $group_id AND leader_id = $user_id
");

if (mysqli_num_rows($check_leader) == 0) {
    $_SESSION['error'] = "Hanya leader yang bisa reject tugas!";
    header("Location: group_detail.php?id=$group_id");
    exit;
}

$query = mysqli_query($conn, "
    UPDATE assigned_tasks 
    SET status = 'rejected', rejected_at = NOW() 
    WHERE id = $assigned_id
");

if($query){
    // Ambil info untuk notifikasi ke member
    $task_info = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT at.member_id, gt.title, g.name as group_name, u.username as leader_name
        FROM assigned_tasks at
        JOIN group_tasks gt ON at.task_id = gt.id
        JOIN groups g ON gt.group_id = g.id
        JOIN users u ON g.leader_id = u.id
        WHERE at.id = $assigned_id
    "));
    
    // Notifikasi ke member bahwa tugas ditolak
    $message = "Tugas \"" . $task_info['title'] . "\" ditolak oleh " . $task_info['leader_name'] . ". Silakan kerjakan ulang!";
    mysqli_query($conn, "
        INSERT INTO notifications (group_id, user_id, from_user_id, task_id, assigned_task_id, message) 
        VALUES (
            $group_id, 
            {$task_info['member_id']}, 
            $user_id, 
            {$task_info['task_id']}, 
            $assigned_id,
            '$message'
        )
    ");
    
    // Mark notifikasi lama sebagai sudah dibaca
    mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE assigned_task_id = $assigned_id");
    
    $_SESSION['success'] = "Tugas ditolak. Member harus mengerjakan ulang!";
} else {
    $_SESSION['error'] = "Gagal reject tugas: " . mysqli_error($conn);
}

header("Location: group_detail.php?id=$group_id");
exit;
?>