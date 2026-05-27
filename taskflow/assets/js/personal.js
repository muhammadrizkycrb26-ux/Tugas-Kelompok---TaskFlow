let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

function saveTasks(){
    localStorage.setItem("tasks", JSON.stringify(tasks));
}

function updateStats(){

    const total = tasks.length;

    const completed = tasks.filter(task => task.completed).length;

    const pending = total - completed;

    document.getElementById("totalTasks").innerText = total;
    document.getElementById("completedTasks").innerText = completed;
    document.getElementById("pendingTasks").innerText = pending;
}

function renderTasks(){

    const taskList = document.getElementById("taskList");

    const search = document
        .getElementById("searchInput")
        .value
        .toLowerCase();

    const filter = document
        .getElementById("filterInput")
        .value;

    taskList.innerHTML = "";

    let filteredTasks = tasks.filter(task => {

        const matchSearch = task.text
            .toLowerCase()
            .includes(search);

        let matchFilter = true;

        if(filter === "completed"){
            matchFilter = task.completed;
        }

        if(filter === "pending"){
            matchFilter = !task.completed;
        }

        return matchSearch && matchFilter;
    });

    filteredTasks.forEach((task, index) => {

        taskList.innerHTML += `
        
            <div class="task-item">

                <div class="task-content">

                    <div class="task-top">

                        <div class="task-text">
                            <span class="${task.completed ? "completed" : ""}">
                                ${task.text}
                            </span>
                        </div>

                        <input 
                            type="checkbox"
                            ${task.completed ? "checked" : ""}
                            onchange="toggleTask(${index})"
                        >

                    </div>

                    <div class="task-info">

                        <span class="priority ${task.priority}">
                            ${task.priority}
                        </span>

                        <span class="deadline">
                            ${task.deadline || "No Deadline"}
                        </span>

                    </div>

                </div>

                <div class="task-actions">

                    <button 
                        class="edit-btn"
                        onclick="editTask(${index})"
                    >
                        Edit
                    </button>

                    <button 
                        class="delete-btn"
                        onclick="deleteTask(${index})"
                    >
                        Hapus
                    </button>

                </div>

            </div>

        `;
    });

    updateStats();
}

function addTask(){

    const taskInput = document.getElementById("taskInput");
    const deadlineInput = document.getElementById("deadlineInput");
    const priorityInput = document.getElementById("priorityInput");

    const text = taskInput.value.trim();

    if(text === ""){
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

function toggleTask(index){

    tasks[index].completed = !tasks[index].completed;

    saveTasks();

    renderTasks();
}

function deleteTask(index){

    tasks.splice(index, 1);

    saveTasks();

    renderTasks();
}

function editTask(index){

    const newTask = prompt(
        "Edit tugas:",
        tasks[index].text
    );

    if(newTask === null || newTask.trim() === ""){
        return;
    }

    tasks[index].text = newTask;

    saveTasks();

    renderTasks();
}

renderTasks();