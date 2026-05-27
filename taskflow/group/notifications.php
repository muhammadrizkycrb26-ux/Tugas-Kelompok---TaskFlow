<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil semua notifikasi untuk user
$notifications = mysqli_query($conn, "
    SELECT n.*, 
           u.username as from_user_name,
           gt.title as task_title,
           g.name as group_name,
           g.id as group_id
    FROM notifications n
    LEFT JOIN users u ON n.from_user_id = u.id
    LEFT JOIN group_tasks gt ON n.task_id = gt.id
    LEFT JOIN groups g ON n.group_id = g.id
    WHERE n.user_id = $user_id
    ORDER BY n.created_at DESC
");

// Hitung notifikasi belum dibaca
$unread_query = mysqli_query($conn, "
    SELECT COUNT(*) as unread FROM notifications 
    WHERE user_id = $user_id AND is_read = 0
");
$unread_count = mysqli_fetch_assoc($unread_query)['unread'];

// Tandai semua sebagai sudah dibaca jika user mengunjungi halaman
if (isset($_GET['mark_read'])) {
    mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE user_id = $user_id");
    header("Location: notifications.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - TaskFlow</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            padding: 30px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 30px;
        }

        .logo h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .logo p {
            font-size: 12px;
            opacity: 0.7;
        }

        .nav-menu {
            padding: 0 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: all 0.3s;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .nav-item.active {
            background: #3b82f6;
            color: white;
        }

        .notification-badge {
            background: #ef4444;
            color: white;
            border-radius: 20px;
            padding: 2px 8px;
            font-size: 11px;
            margin-left: auto;
        }

        .user-info {
            padding: 20px 24px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: auto;
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-details {
            flex: 1;
        }

        .user-details .name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-details .role {
            font-size: 11px;
            opacity: 0.6;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        .header {
            margin-bottom: 32px;
        }

        .header h1 {
            font-size: 28px;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
        }

        .notification-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .mark-read-btn {
            background: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .mark-read-btn:hover {
            background: #cbd5e1;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .filter-btn.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .notifications-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .notification-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            gap: 16px;
            transition: all 0.3s;
            border-left: 4px solid #3b82f6;
            cursor: pointer;
        }

        .notification-card.unread {
            background: #eff6ff;
            border-left-color: #3b82f6;
        }

        .notification-card.read {
            background: white;
            border-left-color: #cbd5e1;
            opacity: 0.8;
        }

        .notification-card:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .notification-icon {
            width: 48px;
            height: 48px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .notification-content {
            flex: 1;
        }

        .notification-message {
            font-size: 15px;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .notification-meta {
            display: flex;
            gap: 16px;
            font-size: 12px;
            color: #64748b;
        }

        .notification-actions {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }

        .btn-approve {
            background: #10b981;
            color: white;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 20px;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            color: #0f172a;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #64748b;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1000;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .notification-actions {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="logo">
                <h2>TaskFlow</h2>
                <p>Group Todo</p>
            </div>
            <nav class="nav-menu">
                <a href="dashboard.php" class="nav-item">📊 Dashboard</a>
                <a href="my_groups.php" class="nav-item">👥 Group Saya</a>
                <a href="my_tasks.php" class="nav-item">✅ Tugas Saya</a>
                <a href="notifications.php" class="nav-item active">
                    🔔 Notifikasi
                    <?php if($unread_count > 0): ?>
                        <span class="notification-badge"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </a>
            </nav>
            <div class="user-info">
                <div class="avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
                <div class="user-details">
                    <p class="name"><?php echo htmlspecialchars($username); ?></p>
                    <p class="role">Member</p>
                </div>
                <a href="logout.php" class="logout-btn">🚪</a>
            </div>
        </aside>

        <main class="main-content">
            <div class="header">
                <h1>🔔 Notifikasi</h1>
                <p>Semua aktivitas dan pembaruan dari group Anda</p>
            </div>

            <div class="notification-actions">
                <a href="?mark_read=1" class="mark-read-btn">✓ Tandai semua sudah dibaca</a>
                <div class="filter-buttons">
                    <button class="filter-btn active" onclick="filterNotifications('all')">Semua</button>
                    <button class="filter-btn" onclick="filterNotifications('unread')">Belum Dibaca</button>
                    <button class="filter-btn" onclick="filterNotifications('read')">Sudah Dibaca</button>
                </div>
            </div>

            <div class="notifications-list" id="notificationsList">
                <?php if(mysqli_num_rows($notifications) > 0): ?>
                    <?php while($notif = mysqli_fetch_assoc($notifications)): 
                        $is_unread = $notif['is_read'] == 0;
                        $icon = getNotificationIcon($notif['message']);
                        $bg_color = $is_unread ? '#eff6ff' : 'white';
                    ?>
                        <div class="notification-card <?php echo $is_unread ? 'unread' : 'read'; ?>" data-status="<?php echo $is_unread ? 'unread' : 'read'; ?>">
                            <div class="notification-icon"><?php echo $icon; ?></div>
                            <div class="notification-content">
                                <div class="notification-message">
                                    <?php echo htmlspecialchars($notif['message']); ?>
                                    <?php if($notif['task_title']): ?>
                                        <strong>"<?php echo htmlspecialchars($notif['task_title']); ?>"</strong>
                                    <?php endif; ?>
                                    <?php if($notif['group_name']): ?>
                                        <span style="color:#3b82f6;"> di <?php echo htmlspecialchars($notif['group_name']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="notification-meta">
                                    <span>🕐 <?php echo waktuLalu($notif['created_at']); ?></span>
                                    <?php if($notif['from_user_name']): ?>
                                        <span>👤 <?php echo htmlspecialchars($notif['from_user_name']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if(strpos($notif['message'], 'menyelesaikan') !== false && $is_unread): ?>
                                    <div class="notification-actions">
                                        <a href="process_approve_task.php?assigned_id=<?php echo $notif['assigned_task_id']; ?>&group_id=<?php echo $notif['group_id']; ?>" 
                                           class="btn-approve">✓ Approve</a>
                                        <a href="process_reject_task.php?assigned_id=<?php echo $notif['assigned_task_id']; ?>&group_id=<?php echo $notif['group_id']; ?>" 
                                           class="btn-reject">✗ Reject</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🔔</div>
                        <h3>Tidak Ada Notifikasi</h3>
                        <p>Belum ada aktivitas. Ajak teman atau buat group baru!</p>
                        <a href="dashboard.php" style="display: inline-block; margin-top: 16px; background:#3b82f6; color:white; padding:10px 24px; border-radius:10px; text-decoration:none;">+ Buat Group</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function filterNotifications(type) {
            const cards = document.querySelectorAll('.notification-card');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                if(type === 'all') {
                    card.style.display = 'flex';
                } else if(type === 'unread') {
                    card.style.display = card.classList.contains('unread') ? 'flex' : 'none';
                } else if(type === 'read') {
                    card.style.display = card.classList.contains('read') ? 'flex' : 'none';
                }
            });
        }

        function markAsRead(notifId) {
            fetch('process_mark_notification.php?id=' + notifId)
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        location.reload();
                    }
                });
        }
    </script>
</body>
</html>

<?php
function getNotificationIcon($message) {
    if(strpos($message, 'menyelesaikan') !== false) return '✅';
    if(strpos($message, 'disetujui') !== false) return '🎉';
    if(strpos($message, 'ditolak') !== false) return '❌';
    if(strpos($message, 'bergabung') !== false) return '👋';
    if(strpos($message, 'mengambil') !== false) return '📋';
    if(strpos($message, 'menambahkan') !== false) return '➕';
    return '🔔';
}

function waktuLalu($timestamp) {
    $time = strtotime($timestamp);
    $now = time();
    $diff = $now - $time;
    
    if($diff < 60) return 'baru saja';
    if($diff < 3600) return round($diff/60) . ' menit lalu';
    if($diff < 86400) return round($diff/3600) . ' jam lalu';
    if($diff < 604800) return round($diff/86400) . ' hari lalu';
    return date('d/m/Y', $time);
}
?>