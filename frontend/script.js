const API_BASE = 'http://localhost:8000/api/todos.php';

async function loadTodos() {
    const response = await fetch(API_BASE);
    const todos = await response.json();
    const todoList = document.getElementById('todoList');
    
    todoList.innerHTML = '';
    todos.forEach(todo => {
        const li = document.createElement('li');
        li.className = `todo-item ${todo.completed ? 'completed' : ''}`;
        li.innerHTML = `
            <input type="checkbox" ${todo.completed ? 'checked' : ''} 
                   onchange="toggleTodo(${todo.id}, this.checked)">
            <span>${todo.title}</span>
            <button class="delete-btn" onclick="deleteTodo(${todo.id})">Delete</button>
        `;
        todoList.appendChild(li);
    });
}

async function addTodo() {
    const input = document.getElementById('todoInput');
    const title = input.value.trim();
    
    if (!title) return;
    
    await fetch(API_BASE, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ title })
    });
    
    input.value = '';
    loadTodos();
}

async function toggleTodo(id, completed) {
    await fetch(`${API_BASE}?id=${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ completed: completed ? 1 : 0 })
    });
    loadTodos();
}

async function deleteTodo(id) {
    await fetch(`${API_BASE}?id=${id}`, { method: 'DELETE' });
    loadTodos();
}

document.getElementById('todoInput').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') addTodo();
});

loadTodos();