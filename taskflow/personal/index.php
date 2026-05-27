<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Todo - TaskFlow</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            color: white;
            font-size: 32px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header h1 span {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 14px;
            font-weight: normal;
        }

        .back-home {
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .back-home:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-5px);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-info h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-number {
            font-size: 42px;
            font-weight: bold;
            color: #0f172a;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: #f1f5f9;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-card.total .stat-icon { background: #dbeafe; }
        .stat-card.completed .stat-icon { background: #dcfce7; }
        .stat-card.pending .stat-icon { background: #fef3c7; }

        /* Toolbar */
        .toolbar {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 24px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .search-box {
            flex: 2;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 14px 20px 14px 45px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .search-box::before {
            content: "🔍";
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        .filter-box select {
            padding: 14px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            background: white;
            cursor: pointer;
        }

        /* Form Tambah Task */
        .todo-form {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-title {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 15px;
            flex-wrap: wrap;
        }

        .form-grid input, .form-grid select {
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-grid input:focus, .form-grid select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }

        /* Task List */
        .task-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .task-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }

        .task-card:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .task-card.completed-task {
            opacity: 0.7;
            background: #f8fafc;
        }

        .task-card.completed-task .task-text {
            text-decoration: line-through;
        }

        .priority-indicator {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
        }

        .priority-indicator.low { background: #10b981; }
        .priority-indicator.medium { background: #f59e0b; }
        .priority-indicator.high { background: #ef4444; }

        .task-content {
            flex: 1;
            padding-left: 15px;
        }

        .task-text {
            font-size: 18px;
            font-weight: 500;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .task-meta {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .priority-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .priority-badge.low { background: #dcfce7; color: #15803d; }
        .priority-badge.medium { background: #fef3c7; color: #d97706; }
        .priority-badge.high { background: #fee2e2; color: #dc2626; }

        .deadline-badge {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            background: #f1f5f9;
            border-radius: 20px;
            font-size: 12px;
            color: #475569;
        }

        .deadline-badge.overdue {
            background: #fee2e2;
            color: #dc2626;
        }

        .deadline-badge.today {
            background: #fef3c7;
            color: #d97706;
        }

        .task-actions {
            display: flex;
            gap: 10px;
        }

        .checkbox-custom {
            width: 24px;
            height: 24px;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            background: white;
        }

        .checkbox-custom.checked {
            background: #667eea;
            border-color: #667eea;
        }

        .checkbox-custom.checked::after {
            content: "✓";
            color: white;
            font-size: 14px;
        }

        .edit-btn, .delete-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }

        .edit-btn {
            background: #dbeafe;
            color: #2563eb;
        }

        .edit-btn:hover {
            background: #2563eb;
            color: white;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
        }

        .delete-btn:hover {
            background: #dc2626;
            color: white;
        }

        /* Empty State */
        .empty-state {
            background: white;
            border-radius: 20px;
            padding: 60px;
            text-align: center;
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

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .task-card {
            animation: fadeIn 0.3s ease;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .toolbar {
                flex-direction: column;
            }
            .task-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .task-actions {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header dengan Tombol Kembali -->
        <div class="header">
            <h1>
                📝 Personal Todo
                <span>Private Tasks</span>
            </h1>
            <a href="../index.php" class="back-home">
                ← Kembali ke Beranda
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-info">
                    <h3>Total Tugas</h3>
                    <div class="stat-number" id="totalTasks">0</div>
                </div>
                <div class="stat-icon">📋</div>
            </div>
            <div class="stat-card completed">
                <div class="stat-info">
                    <h3>Selesai</h3>
                    <div class="stat-number" id="completedTasks">0</div>
                </div>
                <div class="stat-icon">✅</div>
            </div>
            <div class="stat-card pending">
                <div class="stat-info">
                    <h3>Pending</h3>
                    <div class="stat-number" id="pendingTasks">0</div>
                </div>
                <div class="stat-icon">⏳</div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Cari tugas..." onkeyup="renderTasks()">
            </div>
            <div class="filter-box">
                <select id="filterInput" onchange="renderTasks()">
                    <option value="all">📋 Semua Tugas</option>
                    <option value="completed">✅ Selesai</option>
                    <option value="pending">⏳ Belum Selesai</option>
                </select>
            </div>
        </div>

        <!-- Form Tambah Tugas -->
        <div class="todo-form">
            <div class="form-title">
                <span>✨</span> Tambah Tugas Baru
            </div>
            <div class="form-grid">
                <input type="text" id="taskInput" placeholder="Apa yang ingin kamu kerjakan?">
                <input type="date" id="deadlineInput">
                <select id="priorityInput">
                    <option value="low">🟢 Low Priority</option>
                    <option value="medium" selected="selected">🟡 Medium Priority</option>
                    <option value="high">🔴 High Priority</option>
                </select>
                <button class="btn-add" onclick="addTask()">+ Tambah Tugas</button>
            </div>
        </div>

        <!-- Task List -->
        <div id="taskList" class="task-list"></div>
    </div>

    <script>
        let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

        function saveTasks() {
            localStorage.setItem("tasks", JSON.stringify(tasks));
        }

        function updateStats() {
            const total = tasks.length;
            const completed = tasks.filter(task => task.completed).length;
            const pending = total - completed;

            document.getElementById("totalTasks").innerText = total;
            document.getElementById("completedTasks").innerText = completed;
            document.getElementById("pendingTasks").innerText = pending;
        }

        function formatDate(dateString) {
            if (!dateString) return null;
            const date = new Date(dateString);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            
            if (date.toDateString() === today.toDateString()) {
                return { text: "Hari ini", class: "today" };
            } else if (date < today) {
                return { text: "Terlewat", class: "overdue" };
            } else {
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
                return { 
                    text: `${days[date.getDay()]}, ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`,
                    class: ""
                };
            }
        }

        function renderTasks() {
            const taskList = document.getElementById("taskList");
            const search = document.getElementById("searchInput").value.toLowerCase();
            const filter = document.getElementById("filterInput").value;

            let filteredTasks = tasks.filter(task => {
                const matchSearch = task.text.toLowerCase().includes(search);
                let matchFilter = true;
                if (filter === "completed") matchFilter = task.completed;
                if (filter === "pending") matchFilter = !task.completed;
                return matchSearch && matchFilter;
            });

            if (filteredTasks.length === 0) {
                taskList.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>Tidak ada tugas</h3>
                        <p>Tambahkan tugas baru menggunakan form di atas</p>
                    </div>
                `;
                updateStats();
                return;
            }

            taskList.innerHTML = filteredTasks.map((task, idx) => {
                const originalIndex = tasks.findIndex(t => t === task);
                const deadlineInfo = task.deadline ? formatDate(task.deadline) : null;
                const isOverdue = task.deadline && !task.completed && new Date(task.deadline) < new Date();
                
                return `
                    <div class="task-card ${task.completed ? 'completed-task' : ''}">
                        <div class="priority-indicator ${task.priority}"></div>
                        <div class="task-content">
                            <div class="task-text">${escapeHtml(task.text)}</div>
                            <div class="task-meta">
                                <span class="priority-badge ${task.priority}">
                                    ${task.priority === 'low' ? '🟢 Low' : task.priority === 'medium' ? '🟡 Medium' : '🔴 High'}
                                </span>
                                ${deadlineInfo ? `
                                    <span class="deadline-badge ${deadlineInfo.class} ${isOverdue ? 'overdue' : ''}">
                                        📅 ${deadlineInfo.text}
                                    </span>
                                ` : '<span class="deadline-badge">📅 Tanpa deadline</span>'}
                            </div>
                        </div>
                        <div class="task-actions">
                            <div class="checkbox-custom ${task.completed ? 'checked' : ''}" onclick="toggleTask(${originalIndex})"></div>
                            <button class="edit-btn" onclick="editTask(${originalIndex})">✏️ Edit</button>
                            <button class="delete-btn" onclick="deleteTask(${originalIndex})">🗑️ Hapus</button>
                        </div>
                    </div>
                `;
            }).join('');

            updateStats();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function addTask() {
            const taskInput = document.getElementById("taskInput");
            const deadlineInput = document.getElementById("deadlineInput");
            const priorityInput = document.getElementById("priorityInput");

            const text = taskInput.value.trim();
            if (text === "") {
                alert("Silakan masukkan tugas terlebih dahulu!");
                return;
            }

            tasks.push({
                text: text,
                deadline: deadlineInput.value,
                priority: priorityInput.value,
                completed: false
            });

            saveTasks();
            renderTasks();

            taskInput.value = "";
            deadlineInput.value = "";
            priorityInput.value = "medium";
        }

        function toggleTask(index) {
            tasks[index].completed = !tasks[index].completed;
            saveTasks();
            renderTasks();
        }

        function deleteTask(index) {
            if (confirm("Apakah Anda yakin ingin menghapus tugas ini?")) {
                tasks.splice(index, 1);
                saveTasks();
                renderTasks();
            }
        }

        function editTask(index) {
            const newTask = prompt("Edit tugas:", tasks[index].text);
            if (newTask !== null && newTask.trim() !== "") {
                tasks[index].text = newTask.trim();
                saveTasks();
                renderTasks();
            }
        }

        renderTasks();
    </script>
</body>
</html>