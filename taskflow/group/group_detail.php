<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$group_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($group_id == 0) {
    header("Location: dashboard.php");
    exit;
}

// Cek apakah user adalah member dari group ini
$member_check = mysqli_query($conn, "
    SELECT * FROM group_members 
    WHERE group_id = $group_id AND user_id = $user_id
");

if (mysqli_num_rows($member_check) == 0) {
    $_SESSION['error'] = "Anda bukan member dari group ini!";
    header("Location: dashboard.php");
    exit;
}

// Ambil informasi group
$group_query = mysqli_query($conn, "
    SELECT g.*, u.username as leader_name 
    FROM groups g 
    JOIN users u ON g.leader_id = u.id 
    WHERE g.id = $group_id
");
$group = mysqli_fetch_assoc($group_query);

$is_leader = ($group['leader_id'] == $user_id);

// Ambil semua member group
$members = mysqli_query($conn, "
    SELECT u.id, u.username 
    FROM group_members gm 
    JOIN users u ON gm.user_id = u.id 
    WHERE gm.group_id = $group_id
");

// Ambil semua task dari group
$tasks = mysqli_query($conn, "
    SELECT gt.*, u.username as created_by_name 
    FROM group_tasks gt 
    JOIN users u ON gt.created_by = u.id 
    WHERE gt.group_id = $group_id 
    ORDER BY gt.created_at DESC
");

// Ambil task yang sedang dikerjakan oleh member (untuk leader view)
$assigned_tasks = mysqli_query($conn, "
    SELECT at.*, gt.title as task_title, u.username as member_name, 
           gt.created_by as task_creator_id
    FROM assigned_tasks at
    JOIN group_tasks gt ON at.task_id = gt.id
    JOIN users u ON at.member_id = u.id
    WHERE gt.group_id = $group_id AND at.status != 'approved'
    ORDER BY at.id DESC
");

// Ambil task yang tersedia (belum diambil member)
$available_tasks = mysqli_query($conn, "
    SELECT gt.*, u.username as created_by_name
    FROM group_tasks gt
    JOIN users u ON gt.created_by = u.id
    WHERE gt.group_id = $group_id 
    AND gt.id NOT IN (
        SELECT DISTINCT task_id FROM assigned_tasks 
        WHERE status != 'approved'
    )
    ORDER BY gt.created_at DESC
");

// Ambil task yang sedang dikerjakan oleh user ini (untuk member view)
$my_tasks = mysqli_query($conn, "
    SELECT at.*, gt.title as task_title, gt.created_by as task_creator_id,
           u.username as created_by_name
    FROM assigned_tasks at
    JOIN group_tasks gt ON at.task_id = gt.id
    JOIN users u ON gt.created_by = u.id
    WHERE at.member_id = $user_id AND gt.group_id = $group_id
    ORDER BY at.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($group['name']); ?> - Group Todo</title>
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

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }

        .header {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: 28px;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .leader-info {
            color: #64748b;
            margin-bottom: 16px;
        }

        .leader-badge {
            background: #fef3c7;
            padding: 4px 12px;
            border-radius: 20px;
            margin-left: 10px;
            color: #d97706;
        }

        .back-btn {
            display: inline-block;
            padding: 8px 16px;
            background: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-edit-group, .btn-delete-group {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-edit-group {
            background: #dbeafe;
            color: #2563eb;
        }
        
        .btn-edit-group:hover {
            background: #2563eb;
            color: white;
        }
        
        .btn-delete-group {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .btn-delete-group:hover {
            background: #dc2626;
            color: white;
        }

        .stats-bar {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .stat-badge {
            background: white;
            padding: 12px 24px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .card h2 {
            font-size: 20px;
            color: #0f172a;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
        }

        .task-form {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .task-form input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }

        .btn-success {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 500px;
            overflow-y: auto;
        }

        .task-item {
            background: #f8fafc;
            padding: 16px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .task-info {
            flex: 1;
        }

        .task-title {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .task-meta {
            font-size: 12px;
            color: #64748b;
        }

        .task-status {
            display: inline-block;
            padding: 4px 12px;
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

        .member-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .member-badge {
            background: #e2e8f0;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .member-badge.leader {
            background: #fef3c7;
            color: #d97706;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
        }
        
        .modal-content {
            background: white;
            margin: 15% auto;
            padding: 0;
            width: 90%;
            max-width: 450px;
            border-radius: 20px;
            overflow: hidden;
            animation: modalFadeIn 0.3s;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .modal-header h3 {
            color: #0f172a;
        }
        
        .close {
            font-size: 28px;
            cursor: pointer;
            color: #64748b;
        }
        
        .close:hover {
            color: #0f172a;
        }
        
        .modal-content p {
            padding: 0 24px;
            color: #475569;
        }
        
        .modal-content input {
            width: calc(100% - 48px);
            margin: 20px 24px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
        }
        
        .modal-content input:focus {
            outline: none;
            border-color: #3b82f6;
        }
        
        .modal-actions {
            padding: 20px 24px;
            display: flex;
            gap: 12px;
            border-top: 1px solid #e2e8f0;
        }
        
        .btn-save {
            flex: 1;
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .btn-save:hover {
            background: #2563eb;
        }
        
        .btn-cancel {
            flex: 1;
            background: #e2e8f0;
            color: #475569;
            border: none;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .btn-cancel:hover {
            background: #cbd5e1;
        }
        
        .btn-delete-confirm {
            flex: 1;
            background: #dc2626;
            color: white;
            text-decoration: none;
            text-align: center;
            padding: 12px;
            border-radius: 10px;
            font-weight: 500;
        }
        
        .btn-delete-confirm:hover {
            background: #b91c1c;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 16px;
            }
            .header-top {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        .alert {
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">❌ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="header">
            <div class="header-top">
                <h1>📋 <?php echo htmlspecialchars($group['name']); ?></h1>
                
                <?php if ($is_leader): ?>
                <div style="display: flex; gap: 10px;">
                    <button onclick="showEditModal()" class="btn-edit-group">✏️ Edit Nama</button>
                    <button onclick="confirmDelete()" class="btn-delete-group">🗑️ Hapus Group</button>
                </div>
                <?php endif; ?>
            </div>
            <div class="leader-info">
                Dipimpin oleh: <strong><?php echo htmlspecialchars($group['leader_name']); ?></strong>
                <?php if ($is_leader): ?>
                    <span class="leader-badge">👑 Leader</span>
                <?php endif; ?>
            </div>
            <a href="dashboard.php" class="back-btn">← Kembali ke Dashboard</a>
        </div>

        <div class="stats-bar">
            <div class="stat-badge">👥 Total Member: <?php echo mysqli_num_rows($members); ?></div>
            <div class="stat-badge">📋 Total Task: <?php echo mysqli_num_rows($tasks); ?></div>
        </div>

        <div class="dashboard-grid">
            
            <?php if ($is_leader): ?>
                <div class="card">
                    <h2>➕ Tambah Tugas Baru</h2>
                    <form action="process_add_task.php" method="POST" class="task-form">
                        <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                        <input type="text" name="task_title" placeholder="Masukkan tugas baru..." required>
                        <button type="submit" class="btn-primary">Tambah</button>
                    </form>
                </div>

                <div class="card">
                    <h2>⏳ Tugas Dalam Pengerjaan</h2>
                    <div class="task-list">
                        <?php if (mysqli_num_rows($assigned_tasks) > 0): ?>
                            <?php while ($task = mysqli_fetch_assoc($assigned_tasks)): ?>
                            <div class="task-item">
                                <div class="task-info">
                                    <div class="task-title"><?php echo htmlspecialchars($task['task_title']); ?></div>
                                    <div class="task-meta">
                                        Dikerjakan oleh: <?php echo htmlspecialchars($task['member_name']); ?> | 
                                        Status: <span class="task-status status-<?php echo $task['status']; ?>">
                                            <?php echo ucfirst($task['status']); ?>
                                        </span>
                                    </div>
                                </div>
                                <?php if ($task['status'] == 'completed'): ?>
                                <div class="actions">
                                    <a href="process_approve_task.php?assigned_id=<?php echo $task['id']; ?>&group_id=<?php echo $group_id; ?>" 
                                       class="btn-success">Approve</a>
                                    <a href="process_reject_task.php?assigned_id=<?php echo $task['id']; ?>&group_id=<?php echo $group_id; ?>" 
                                       class="btn-danger">Reject</a>
                                </div>
                                <?php else: ?>
                                <div class="task-status status-<?php echo $task['status']; ?>">
                                    <?php echo ucfirst($task['status']); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="empty-state">Belum ada tugas yang diambil member</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <h2>👥 Member Group</h2>
                    <div class="member-list">
                        <?php while ($member = mysqli_fetch_assoc($members)): ?>
                            <div class="member-badge <?php echo ($member['id'] == $group['leader_id']) ? 'leader' : ''; ?>">
                                <?php echo htmlspecialchars($member['username']); ?>
                                <?php if ($member['id'] == $group['leader_id']): ?> 👑<?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

            <?php else: ?>
                <div class="card">
                    <h2>📋 Tugas Tersedia</h2>
                    <div class="task-list">
                        <?php if (mysqli_num_rows($available_tasks) > 0): ?>
                            <?php while ($task = mysqli_fetch_assoc($available_tasks)): ?>
                            <div class="task-item">
                                <div class="task-info">
                                    <div class="task-title"><?php echo htmlspecialchars($task['title']); ?></div>
                                    <div class="task-meta">Dibuat oleh: <?php echo htmlspecialchars($task['created_by_name']); ?></div>
                                </div>
                                <a href="process_take_task.php?task_id=<?php echo $task['id']; ?>&group_id=<?php echo $group_id; ?>" 
                                   class="btn-primary">Ambil Tugas</a>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="empty-state">✨ Tidak ada tugas tersedia</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <h2>⏳ Tugas Saya</h2>
                    <div class="task-list">
                        <?php if (mysqli_num_rows($my_tasks) > 0): ?>
                            <?php while ($task = mysqli_fetch_assoc($my_tasks)): ?>
                            <div class="task-item">
                                <div class="task-info">
                                    <div class="task-title"><?php echo htmlspecialchars($task['task_title']); ?></div>
                                    <div class="task-meta">
                                        Status: <span class="task-status status-<?php echo $task['status']; ?>">
                                            <?php 
                                                $status_text = [
                                                    'pending' => 'Menunggu Dikerjakan',
                                                    'completed' => 'Selesai - Menunggu Approval',
                                                    'approved' => '✓ Disetujui',
                                                    'rejected' => '✗ Ditolak'
                                                ];
                                                echo $status_text[$task['status']] ?? $task['status'];
                                            ?>
                                        </span>
                                    </div>
                                </div>
                                <?php if ($task['status'] == 'pending'): ?>
                                    <a href="process_complete_task.php?assigned_id=<?php echo $task['id']; ?>&group_id=<?php echo $group_id; ?>" 
                                       class="btn-success" onclick="return confirm('Yakin sudah menyelesaikan tugas ini?')">
                                        ✓ Selesai
                                    </a>
                                <?php elseif ($task['status'] == 'rejected'): ?>
                                    <span class="task-status status-rejected">Perlu dikerjakan ulang</span>
                                <?php elseif ($task['status'] == 'approved'): ?>
                                    <span class="task-status status-approved">✓ Tugas Selesai</span>
                                <?php endif; ?>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="empty-state">Belum ada tugas yang diambil</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <h2>👥 Member Group</h2>
                    <div class="member-list">
                        <?php while ($member = mysqli_fetch_assoc($members)): ?>
                            <div class="member-badge <?php echo ($member['id'] == $group['leader_id']) ? 'leader' : ''; ?>">
                                <?php echo htmlspecialchars($member['username']); ?>
                                <?php if ($member['id'] == $group['leader_id']): ?> 👑<?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card">
                <h2>📜 Semua Tugas Group</h2>
                <div class="task-list">
                    <?php if (mysqli_num_rows($tasks) > 0): ?>
                        <?php while ($task = mysqli_fetch_assoc($tasks)): ?>
                        <div class="task-item">
                            <div class="task-info">
                                <div class="task-title"><?php echo htmlspecialchars($task['title']); ?></div>
                                <div class="task-meta">
                                    Dibuat oleh: <?php echo htmlspecialchars($task['created_by_name']); ?> | 
                                    <?php echo date('d/m/Y H:i', strtotime($task['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">Belum ada tugas</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Edit Nama Group -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>✏️ Edit Nama Group</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form action="process_edit_group.php" method="POST">
                <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                <input type="text" name="group_name" value="<?php echo htmlspecialchars($group['name']); ?>" required>
                <div class="modal-actions">
                    <button type="submit" class="btn-save">Simpan Perubahan</button>
                    <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>⚠️ Hapus Group</h3>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <p>Apakah Anda yakin ingin menghapus group <strong><?php echo htmlspecialchars($group['name']); ?></strong>?</p>
            <p style="color: #dc2626; font-size: 14px; margin-top: 10px;">⚠️ Peringatan: Semua tugas dan data group akan hilang permanen!</p>
            <div class="modal-actions">
                <a href="process_delete_group.php?id=<?php echo $group_id; ?>" class="btn-delete-confirm">Ya, Hapus Group</a>
                <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
            </div>
        </div>
    </div>

    <script>
        function showEditModal() {
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        function confirmDelete() {
            document.getElementById('deleteModal').style.display = 'block';
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const editModal = document.getElementById('editModal');
            const deleteModal = document.getElementById('deleteModal');
            if (event.target === editModal) {
                editModal.style.display = 'none';
            }
            if (event.target === deleteModal) {
                deleteModal.style.display = 'none';
            }
        }
    </script>
</body>
</html>