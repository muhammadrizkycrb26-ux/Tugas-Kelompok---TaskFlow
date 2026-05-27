<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil tugas yang sedang dikerjakan (pending & completed) - DIPERBAIKI
$my_pending_tasks = mysqli_query($conn, "
    SELECT at.*, gt.title as task_title, g.name as group_name, g.id as group_id,
           u.username as leader_name
    FROM assigned_tasks at
    JOIN group_tasks gt ON at.task_id = gt.id
    JOIN groups g ON gt.group_id = g.id
    JOIN users u ON g.leader_id = u.id
    WHERE at.member_id = $user_id AND at.status IN ('pending', 'completed')
    ORDER BY at.id DESC
");

// Ambil tugas yang sudah approved - DIPERBAIKI
$my_approved_tasks = mysqli_query($conn, "
    SELECT at.*, gt.title as task_title, g.name as group_name, g.id as group_id
    FROM assigned_tasks at
    JOIN group_tasks gt ON at.task_id = gt.id
    JOIN groups g ON gt.group_id = g.id
    WHERE at.member_id = $user_id AND at.status = 'approved'
    ORDER BY at.approved_at DESC
");

// Ambil tugas yang ditolak - DIPERBAIKI
$my_rejected_tasks = mysqli_query($conn, "
    SELECT at.*, gt.title as task_title, g.name as group_name, g.id as group_id
    FROM assigned_tasks at
    JOIN group_tasks gt ON at.task_id = gt.id
    JOIN groups g ON gt.group_id = g.id
    WHERE at.member_id = $user_id AND at.status = 'rejected'
    ORDER BY at.rejected_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Saya - TaskFlow</title>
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
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: all 0.3s;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-item.active {
            background: #3b82f6;
            color: white;
        }

        .user-info {
            padding: 20px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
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
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 20px;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
        }

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-card.pending .stat-icon {
            background: #fef3c7;
        }

        .stat-card.completed .stat-icon {
            background: #dbeafe;
        }

        .stat-card.approved .stat-icon {
            background: #dcfce7;
        }

        .stat-card.rejected .stat-icon {
            background: #fee2e2;
        }

        .stat-info h4 {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #0f172a;
        }

        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            border-bottom: 2px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 12px 24px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 500;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .tab-btn.active {
            color: #3b82f6;
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: #3b82f6;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .task-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .task-card:hover {
            transform: translateX(4px);
        }

        .task-info {
            flex: 1;
        }

        .task-title {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .task-meta {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .group-badge {
            background: #e2e8f0;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            color: #475569;
        }

        .leader-badge {
            background: #fef3c7;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            color: #d97706;
        }

        .date-badge {
            background: #f1f5f9;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            color: #64748b;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-completed {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-approved {
            background: #dcfce7;
            color: #15803d;
        }

        .status-rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        .task-actions {
            display: flex;
            gap: 10px;
        }

        .btn-complete {
            background: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-view {
            background: #3b82f6;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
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

            .stats-summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .task-card {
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
                <a href="my_tasks.php" class="nav-item active">✅ Tugas Saya</a>
                <a href="notifications.php" class="nav-item">🔔 Notifikasi</a>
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
            <div class="page-header">
                <h1>✅ Tugas Saya</h1>
                <p>Lihat dan kelola semua tugas yang Anda kerjakan</p>
            </div>

            <!-- Stats Summary -->
            <?php
            $pending_count = mysqli_num_rows($my_pending_tasks);
            $completed_count = 0;
            $approved_count = mysqli_num_rows($my_approved_tasks);
            $rejected_count = mysqli_num_rows($my_rejected_tasks);

            $temp = mysqli_query($conn, "SELECT COUNT(*) as total FROM assigned_tasks WHERE member_id = $user_id AND status = 'completed'");
            if ($temp)
                $completed_count = mysqli_fetch_assoc($temp)['total'];
            ?>

            <div class="stats-summary">
                <div class="stat-card pending">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h4>Dalam Pengerjaan</h4>
                        <div class="stat-number"><?php echo $pending_count; ?></div>
                    </div>
                </div>
                <div class="stat-card completed">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h4>Menunggu Approval</h4>
                        <div class="stat-number"><?php echo $completed_count; ?></div>
                    </div>
                </div>
                <div class="stat-card approved">
                    <div class="stat-icon">🎉</div>
                    <div class="stat-info">
                        <h4>Telah Disetujui</h4>
                        <div class="stat-number"><?php echo $approved_count; ?></div>
                    </div>
                </div>
                <div class="stat-card rejected">
                    <div class="stat-icon">❌</div>
                    <div class="stat-info">
                        <h4>Ditolak</h4>
                        <div class="stat-number"><?php echo $rejected_count; ?></div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" onclick="showTab('pending')">⏳ Dalam Pengerjaan</button>
                <button class="tab-btn" onclick="showTab('completed')">✅ Menunggu Approval</button>
                <button class="tab-btn" onclick="showTab('approved')">🎉 Disetujui</button>
                <button class="tab-btn" onclick="showTab('rejected')">❌ Ditolak</button>
            </div>

            <!-- Tab: Pending Tasks -->
            <div id="pending-tab" class="tab-content active">
                <div class="task-list">
                    <?php if (mysqli_num_rows($my_pending_tasks) > 0): ?>
                        <?php while ($task = mysqli_fetch_assoc($my_pending_tasks)): ?>
                            <div class="task-card">
                                <div class="task-info">
                                    <div class="task-title"><?php echo htmlspecialchars($task['task_title']); ?></div>
                                    <div class="task-meta">
                                        <span class="group-badge">📁 <?php echo htmlspecialchars($task['group_name']); ?></span>
                                        <span class="leader-badge">👑
                                            <?php echo htmlspecialchars($task['leader_name']); ?></span>
                                        <span class="status-badge status-<?php echo $task['status']; ?>">
                                            <?php echo $task['status'] == 'pending' ? '⏳ Belum Selesai' : '✅ Selesai, menunggu approval'; ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="task-actions">
                                    <?php if ($task['status'] == 'pending'): ?>
                                        <a href="process_complete_task.php?assigned_id=<?php echo $task['id']; ?>&group_id=<?php echo $task['group_id']; ?>"
                                            class="btn-complete" onclick="return confirm('Yakin sudah menyelesaikan tugas ini?')">
                                            ✓ Tandai Selesai
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #f59e0b; padding: 10px;">⏳ Menunggu review leader...</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">⏳</div>
                            <h3>Tidak Ada Tugas Dalam Pengerjaan</h3>
                            <p>Ambil tugas dari group yang Anda ikuti untuk mulai bekerja</p>
                            <a href="my_groups.php" class="btn-view">Lihat Group Saya</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab: Completed Tasks -->
            <div id="completed-tab" class="tab-content">
                <div class="task-list">
                    <?php
                    $completed_query = mysqli_query($conn, "
                        SELECT at.*, gt.title as task_title, g.name as group_name, g.id as group_id
                        FROM assigned_tasks at
                        JOIN group_tasks gt ON at.task_id = gt.id
                        JOIN groups g ON gt.group_id = g.id
                        WHERE at.member_id = $user_id AND at.status = 'completed'
                        ORDER BY at.completed_at DESC
                    ");
                    if ($completed_query && mysqli_num_rows($completed_query) > 0):
                        while ($task = mysqli_fetch_assoc($completed_query)):
                            ?>
                            <div class="task-card">
                                <div class="task-info">
                                    <div class="task-title"><?php echo htmlspecialchars($task['task_title']); ?></div>
                                    <div class="task-meta">
                                        <span class="group-badge">📁 <?php echo htmlspecialchars($task['group_name']); ?></span>
                                        <span class="date-badge">✅ Selesai:
                                            <?php echo date('d/m/Y H:i', strtotime($task['completed_at'])); ?></span>
                                    </div>
                                </div>
                                <div class="task-actions">
                                    <span style="color: #f59e0b;">Menunggu approval leader...</span>
                                </div>
                            </div>
                        <?php
                        endwhile;
                    else:
                        ?>
                        <div class="empty-state">
                            <div class="empty-icon">✅</div>
                            <h3>Tidak Ada Tugas Menunggu Approval</h3>
                            <p>Selesaikan tugas yang sedang dikerjakan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab: Approved Tasks -->
            <div id="approved-tab" class="tab-content">
                <div class="task-list">
                    <?php if (mysqli_num_rows($my_approved_tasks) > 0): ?>
                        <?php while ($task = mysqli_fetch_assoc($my_approved_tasks)): ?>
                            <div class="task-card">
                                <div class="task-info">
                                    <div class="task-title"><?php echo htmlspecialchars($task['task_title']); ?></div>
                                    <div class="task-meta">
                                        <span class="group-badge">📁 <?php echo htmlspecialchars($task['group_name']); ?></span>
                                        <span class="date-badge">🎉 Disetujui:
                                            <?php echo date('d/m/Y H:i', strtotime($task['approved_at'])); ?></span>
                                    </div>
                                </div>
                                <div class="task-actions">
                                    <span class="status-badge status-approved">✓ Tugas Selesai</span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">🎉</div>
                            <h3>Belum Ada Tugas yang Disetujui</h3>
                            <p>Tugas akan muncul di sini setelah leader menyetujui</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab: Rejected Tasks -->
            <div id="rejected-tab" class="tab-content">
                <div class="task-list">
                    <?php if (mysqli_num_rows($my_rejected_tasks) > 0): ?>
                        <?php while ($task = mysqli_fetch_assoc($my_rejected_tasks)): ?>
                            <div class="task-card">
                                <div class="task-info">
                                    <div class="task-title"><?php echo htmlspecialchars($task['task_title']); ?></div>
                                    <div class="task-meta">
                                        <span class="group-badge">📁 <?php echo htmlspecialchars($task['group_name']); ?></span>
                                        <span class="date-badge">❌ Ditolak:
                                            <?php echo date('d/m/Y H:i', strtotime($task['rejected_at'])); ?></span>
                                    </div>
                                </div>
                                <div class="task-actions">
                                    <a href="group_detail.php?id=<?php echo $task['group_id']; ?>" class="btn-view">Kerjakan
                                        Ulang</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">❌</div>
                            <h3>Tidak Ada Tugas yang Ditolak</h3>
                            <p>Semua tugas Anda berhasil diselesaikan dengan baik!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        function showTab(tab) {
            const tabs = ['pending', 'completed', 'approved', 'rejected'];
            tabs.forEach(t => {
                const el = document.getElementById(`${t}-tab`);
                if (el) el.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            const activeTab = document.getElementById(`${tab}-tab`);
            if (activeTab) activeTab.classList.add('active');

            const btns = document.querySelectorAll('.tab-btn');
            const index = tabs.indexOf(tab);
            if (btns[index]) btns[index].classList.add('active');
        }
    </script>
</body>

</html>