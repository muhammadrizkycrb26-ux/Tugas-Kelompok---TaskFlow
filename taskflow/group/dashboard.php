<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];

// Ambil username dari database jika session kosong
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    $query = mysqli_query($conn, "SELECT username FROM users WHERE id = $user_id");
    if ($query && mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        $_SESSION['username'] = $user['username'];
    } else {
        $_SESSION['username'] = "User";
    }
}

$username = $_SESSION['username'];

// Ambil statistik group yang dipimpin
$leader_stats_query = mysqli_query($conn, "
    SELECT 
        COUNT(DISTINCT g.id) as total_groups,
        COUNT(DISTINCT gm.user_id) as total_members,
        COUNT(DISTINCT gt.id) as total_tasks,
        COUNT(DISTINCT CASE WHEN at.status = 'pending' THEN at.id END) as pending_tasks
    FROM groups g
    LEFT JOIN group_members gm ON g.id = gm.group_id
    LEFT JOIN group_tasks gt ON g.id = gt.group_id
    LEFT JOIN assigned_tasks at ON gt.id = at.task_id
    WHERE g.leader_id = $user_id
");

$leader_stats = mysqli_fetch_assoc($leader_stats_query);

// Ambil group yang dipimpin
$my_groups = mysqli_query($conn, "
    SELECT g.*, COUNT(DISTINCT gm.user_id) as member_count 
    FROM groups g 
    LEFT JOIN group_members gm ON g.id = gm.group_id 
    WHERE g.leader_id = $user_id 
    GROUP BY g.id
");

// Ambil group yang diikuti
$joined_groups = mysqli_query($conn, "
    SELECT g.*, u.username as leader_name 
    FROM group_members gm 
    JOIN groups g ON gm.group_id = g.id 
    JOIN users u ON g.leader_id = u.id 
    WHERE gm.user_id = $user_id
");

// Hitung jumlah group
$total_groups = ($leader_stats['total_groups'] ?? 0) + mysqli_num_rows($joined_groups);
$total_tasks = $leader_stats['total_tasks'] ?? 0;
$pending_tasks = $leader_stats['pending_tasks'] ?? 0;
$total_members = $leader_stats['total_members'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Todo - Dashboard</title>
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
            background: rgba(0,0,0,0.2);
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
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #dc2626;
            transform: scale(1.02);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 32px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .welcome h1 {
            font-size: 28px;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .welcome .username {
            color: #3b82f6;
        }

        .welcome p {
            color: #64748b;
        }

        .top-actions {
            display: flex;
            gap: 12px;
        }

        .btn-home {
            background: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-home:hover {
            background: #cbd5e1;
        }

        .btn-logout-top {
            background: #fee2e2;
            color: #dc2626;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-logout-top:hover {
            background: #fecaca;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: #f1f5f9;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-info h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #0f172a;
        }

        /* Dashboard Section */
        .dashboard-section {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f1f5f9;
        }

        .section-header h2 {
            font-size: 20px;
            color: #0f172a;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .join-form {
            display: flex;
            gap: 12px;
        }

        .join-form input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
        }

        .join-form input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .create-group-form {
            margin-top: 16px;
        }

        .create-group-form form {
            display: flex;
            gap: 12px;
        }

        .create-group-form input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
        }

        .groups-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
        }

        .group-card {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
        }

        .group-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-color: #cbd5e1;
        }

        .group-card h3 {
            font-size: 18px;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .token-badge {
            background: #e2e8f0;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-family: monospace;
            font-weight: 600;
            color: #475569;
            display: inline-block;
            margin-bottom: 12px;
        }

        .group-stats {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            gap: 16px;
        }

        .btn-manage {
            display: inline-block;
            padding: 10px 20px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-manage:hover {
            background: #2563eb;
        }

        .empty-state {
            text-align: center;
            padding: 60px 24px;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: #0f172a;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #64748b;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
            border-left: 4px solid #15803d;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1000;
                transition: transform 0.3s;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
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
                <a href="dashboard.php" class="nav-item active">📊 Dashboard</a>
                <a href="my_groups.php" class="nav-item">👥 Group Saya</a>
                <a href="my_tasks.php" class="nav-item">✅ Tugas Saya</a>
                <a href="notifications.php" class="nav-item">🔔 Notifikasi</a>
            </nav>
            <div class="user-info">
                <div class="avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
                <div class="user-details">
                    <p class="name"><?php echo htmlspecialchars($username); ?></p>
                    <p class="role">Administrator</p>
                </div>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">❌ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <!-- Top Bar dengan Tombol Home & Logout -->
            <div class="top-bar">
                <div class="welcome">
                    <h1>Selamat Datang, <span class="username"><?php echo htmlspecialchars($username); ?>!</span></h1>
                    <p>Kelola group dan tugas tim Anda dengan mudah di dashboard ini.</p>
                </div>
                <div class="top-actions">
                    <a href="../index.php" class="btn-home">🏠 Halaman Utama</a>
                    <a href="logout.php" class="btn-logout-top">🚪 Logout</a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3>Total Group</h3>
                        <div class="stat-number"><?php echo $total_groups; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-info">
                        <h3>Total Tugas</h3>
                        <div class="stat-number"><?php echo $total_tasks; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3>Pending</h3>
                        <div class="stat-number"><?php echo $pending_tasks; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3>Total Member</h3>
                        <div class="stat-number"><?php echo $total_members; ?></div>
                    </div>
                </div>
            </div>

            <!-- Buat Group Section -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>🚀 Buat Group Baru</h2>
                    <button class="btn-primary" onclick="toggleForm()">+ Buat Group</button>
                </div>
                <div id="createGroupForm" class="create-group-form" style="display: none;">
                    <form action="process_create_group.php" method="POST">
                        <input type="text" name="group_name" placeholder="Masukkan nama group..." required>
                        <button type="submit" class="btn-primary">Buat Group</button>
                        <button type="button" class="btn-primary" style="background:#64748b;" onclick="toggleForm()">Batal</button>
                    </form>
                </div>
            </div>

            <!-- Join Group Section -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>🔗 Join Group</h2>
                </div>
                <form action="process_join_group.php" method="POST" class="join-form">
                    <input type="text" name="token" placeholder="Masukkan token group (contoh: ABC123)" required>
                    <button type="submit" class="btn-primary">Join Group</button>
                </form>
            </div>

            <!-- Group yang Saya Pimpin -->
            <?php if(mysqli_num_rows($my_groups) > 0): ?>
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>👑 Group yang Saya Pimpin</h2>
                </div>
                <div class="groups-grid">
                    <?php while($group = mysqli_fetch_assoc($my_groups)): ?>
                    <div class="group-card">
                        <h3>📁 <?php echo htmlspecialchars($group['name']); ?></h3>
                        <div class="token-badge">🔑 Token: <?php echo $group['join_token']; ?></div>
                        <div class="group-stats">
                            <span>👥 <?php echo $group['member_count']; ?> member</span>
                        </div>
                        <a href="group_detail.php?id=<?php echo $group['id']; ?>" class="btn-manage">Kelola Group →</a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Group yang Saya Ikuti -->
            <?php if(mysqli_num_rows($joined_groups) > 0): ?>
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>🤝 Group yang Saya Ikuti</h2>
                </div>
                <div class="groups-grid">
                    <?php while($group = mysqli_fetch_assoc($joined_groups)): ?>
                    <div class="group-card">
                        <h3>📁 <?php echo htmlspecialchars($group['name']); ?></h3>
                        <div class="group-stats">
                            <span>👑 Leader: <?php echo htmlspecialchars($group['leader_name']); ?></span>
                        </div>
                        <a href="group_detail.php?id=<?php echo $group['id']; ?>" class="btn-manage">Lihat Tugas →</a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Jika belum punya group sama sekali -->
            <?php if(mysqli_num_rows($my_groups) == 0 && mysqli_num_rows($joined_groups) == 0): ?>
            <div class="dashboard-section empty-state">
                <div class="empty-icon">👥</div>
                <h3>Belum Ada Group</h3>
                <p>Buat group baru sebagai leader atau join group dengan token yang diberikan leader Anda.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        function toggleForm() {
            var form = document.getElementById('createGroupForm');
            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }
    </script>
</body>
</html>