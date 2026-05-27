<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil group yang dipimpin (sebagai leader)
$led_groups = mysqli_query($conn, "
    SELECT g.*, COUNT(DISTINCT gm.user_id) as total_members,
           COUNT(DISTINCT gt.id) as total_tasks
    FROM groups g
    LEFT JOIN group_members gm ON g.id = gm.group_id
    LEFT JOIN group_tasks gt ON g.id = gt.group_id
    WHERE g.leader_id = $user_id
    GROUP BY g.id
    ORDER BY g.created_at DESC
");

// Ambil group yang diikuti (sebagai member)
$joined_groups = mysqli_query($conn, "
    SELECT g.*, u.username as leader_name,
           COUNT(DISTINCT gt.id) as total_tasks
    FROM group_members gm
    JOIN groups g ON gm.group_id = g.id
    JOIN users u ON g.leader_id = u.id
    LEFT JOIN group_tasks gt ON g.id = gt.group_id
    WHERE gm.user_id = $user_id AND g.leader_id != $user_id
    GROUP BY g.id
    ORDER BY gm.joined_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Saya - TaskFlow</title>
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

        /* Dashboard Layout */
        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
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

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        /* Header */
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

        /* Tabs */
        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            border-bottom: 2px solid #e2e8f0;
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

        /* Group Grid */
        .groups-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 24px;
        }

        .group-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .group-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .group-header {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            padding: 20px;
            color: white;
            position: relative;
        }

        .group-header h3 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .token-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-family: monospace;
            display: inline-block;
        }

        .leader-badge {
            background: #fef3c7;
            color: #d97706;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }

        .group-body {
            padding: 20px;
        }

        .group-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .stat {
            text-align: center;
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #0f172a;
        }

        .stat-label {
            font-size: 12px;
            color: #64748b;
        }

        .group-actions {
            display: flex;
            gap: 12px;
        }

        .btn-primary {
            flex: 1;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-outline {
            flex: 1;
            background: transparent;
            color: #3b82f6;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            border: 1px solid #3b82f6;
            transition: all 0.3s;
        }

        .btn-outline:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            text-align: center;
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

        .empty-state h3 {
            color: #0f172a;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #64748b;
            margin-bottom: 20px;
        }

        .btn-create {
            background: #3b82f6;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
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

            .groups-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h2>TaskFlow</h2>
                <p>Group Todo</p>
            </div>
            <nav class="nav-menu">
                <a href="dashboard.php" class="nav-item">📊 Dashboard</a>
                <a href="my_groups.php" class="nav-item active">👥 Group Saya</a>
                <a href="my_tasks.php" class="nav-item">✅ Tugas Saya</a>
                <a href="notifications.php" class="nav-item">🔔 Notifikasi</a>
            </nav>
            <div class="user-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                </div>
                <div class="user-details">
                    <p class="name">
                        <?php echo htmlspecialchars($username); ?>
                    </p>
                    <p class="role">Member</p>
                </div>
                <a href="logout.php" class="logout-btn">🚪</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>👥 Group Saya</h1>
                <p>Kelola semua group yang Anda pimpin atau ikuti</p>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" onclick="showTab('led')">👑 Group Dipimpin</button>
                <button class="tab-btn" onclick="showTab('joined')">🤝 Group Diikuti</button>
            </div>

            <!-- Tab: Group Dipimpin -->
            <div id="led-tab" class="tab-content active">
                <?php if (mysqli_num_rows($led_groups) > 0): ?>
                    <div class="groups-grid">
                        <?php while ($group = mysqli_fetch_assoc($led_groups)): ?>
                            <div class="group-card">
                                <div class="group-header">
                                    <h3>
                                        <?php echo htmlspecialchars($group['name']); ?>
                                    </h3>
                                    <span class="token-badge">🔑 Token:
                                        <?php echo $group['join_token']; ?>
                                    </span>
                                </div>
                                <div class="group-body">
                                    <div class="group-stats">
                                        <div class="stat">
                                            <div class="stat-value">
                                                <?php echo $group['total_members']; ?>
                                            </div>
                                            <div class="stat-label">Member</div>
                                        </div>
                                        <div class="stat">
                                            <div class="stat-value">
                                                <?php echo $group['total_tasks']; ?>
                                            </div>
                                            <div class="stat-label">Tugas</div>
                                        </div>
                                        <div class="stat">
                                            <div class="stat-value">
                                                <?php echo date('d/m/Y', strtotime($group['created_at'])); ?>
                                            </div>
                                            <div class="stat-label">Dibuat</div>
                                        </div>
                                    </div>
                                    <div class="group-actions">
                                        <a href="group_detail.php?id=<?php echo $group['id']; ?>" class="btn-primary">Kelola
                                            Group</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">👑</div>
                        <h3>Belum Memimpin Group</h3>
                        <p>Anda belum membuat atau menjadi leader di group manapun</p>
                        <a href="dashboard.php" class="btn-create">+ Buat Group Baru</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab: Group Diikuti -->
            <div id="joined-tab" class="tab-content">
                <?php if (mysqli_num_rows($joined_groups) > 0): ?>
                    <div class="groups-grid">
                        <?php while ($group = mysqli_fetch_assoc($joined_groups)): ?>
                            <div class="group-card">
                                <div class="group-header" style="background: linear-gradient(135deg, #10b981, #059669);">
                                    <h3>
                                        <?php echo htmlspecialchars($group['name']); ?>
                                    </h3>
                                    <span class="leader-badge">👑 Leader:
                                        <?php echo htmlspecialchars($group['leader_name']); ?>
                                    </span>
                                </div>
                                <div class="group-body">
                                    <div class="group-stats">
                                        <div class="stat">
                                            <div class="stat-value">
                                                <?php echo $group['total_tasks']; ?>
                                            </div>
                                            <div class="stat-label">Total Tugas</div>
                                        </div>
                                        <div class="stat">
                                            <div class="stat-value">-</div>
                                            <div class="stat-label">Progress</div>
                                        </div>
                                    </div>
                                    <div class="group-actions">
                                        <a href="group_detail.php?id=<?php echo $group['id']; ?>" class="btn-primary">Lihat
                                            Tugas</a>
                                        <a href="leave_group.php?id=<?php echo $group['id']; ?>" class="btn-outline"
                                            onclick="return confirm('Yakin ingin keluar dari group ini?')">Keluar</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🤝</div>
                        <h3>Belum Bergabung ke Group</h3>
                        <p>Anda belum bergabung dengan group manapun</p>
                        <a href="dashboard.php" class="btn-create">+ Join Group dengan Token</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function showTab(tab) {
            // Sembunyikan semua tab
            document.getElementById('led-tab').classList.remove('active');
            document.getElementById('joined-tab').classList.remove('active');

            // Nonaktifkan semua tombol
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Tampilkan tab yang dipilih
            if (tab === 'led') {
                document.getElementById('led-tab').classList.add('active');
                document.querySelector('.tab-btn:first-child').classList.add('active');
            } else {
                document.getElementById('joined-tab').classList.add('active');
                document.querySelector('.tab-btn:last-child').classList.add('active');
            }
        }
    </script>
</body>

</html>