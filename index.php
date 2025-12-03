<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=5,user-scalable=yes,viewport-fit=cover" />
  <meta name="apple-mobile-web-app-capable" content="true" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  <meta name="theme-color" content="#fbf7f3" />
  <title>Aj's Todo List - Backend Edition</title>
  <style>
    :root{
      --bg:#fbf7f3;
      --panel:#fff;
      --muted:#9b8f87;
      --accent:#ff8a65;
      --accent-2:#ffd59e;
      --card:#fff7f5;
      --shadow:0 6px 18px rgba(18,18,18,0.06);
      --soft-shadow:0 8px 20px rgba(16,16,16,0.06);
      --success:#8bd3a8;
      --danger:#ffb3b3;
      --text:#2b2b2b;
      --radius:14px;
    }
    :root.dark{
      --bg:#0f1113;
      --panel:#0b0c0d;
      --muted:#9aa0a6;
      --accent:#ff8a65;
      --accent-2:#ffb86b;
      --card:#121314;
      --shadow:0 6px 18px rgba(0,0,0,0.6);
      --soft-shadow:0 8px 30px rgba(0,0,0,0.6);
      --success:#2a8f62;
      --danger:#8f2a2a;
      --text:#eee;
    }

    *{box-sizing:border-box}
    html,body{height:100%;margin:0;font-family:Inter,-apple-system,system-ui,sans-serif;color:var(--text);background:linear-gradient(180deg,var(--bg),#fff);font-size:16px;user-select:none;-webkit-user-select:none;-webkit-touch-callout:none;-webkit-font-smoothing:antialiased}

    .app{display:flex;height:100vh;gap:20px;padding:20px}
    .sidebar{width:72px;background:linear-gradient(180deg,var(--panel),rgba(255,255,255,0.8));border-radius:20px;padding:14px;box-shadow:var(--soft-shadow);display:flex;flex-direction:column;align-items:center}
    .logo{width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;box-shadow:var(--shadow)}
    .menu{margin-top:18px;display:flex;flex-direction:column;gap:10px}
    .menu button{width:44px;height:44px;border-radius:10px;border:0;background:transparent;color:var(--muted);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:20px}
    .menu button:hover{background:rgba(0,0,0,0.04)}

    .main{flex:1;display:flex;flex-direction:column;gap:18px}
    .header{display:flex;align-items:center;justify-content:space-between;gap:12px}
    .project{display:flex;align-items:center;gap:12px}
    .project .banner{width:64px;height:64px;border-radius:14px;background:linear-gradient(135deg,var(--accent-2),var(--accent));display:flex;align-items:center;justify-content:center;color:#42291b;font-weight:800;font-size:20px;box-shadow:var(--shadow)}
    .project h1{margin:0;font-size:20px}
    .project p{margin:0;color:var(--muted);font-size:13px}

    .controls{display:flex;gap:10px;align-items:center}
    .search{display:flex;align-items:center;background:var(--panel);padding:10px;border-radius:12px;box-shadow:var(--shadow);gap:8px}
    .search input{border:0;background:transparent;outline:none;min-width:200px;color:var(--text)}

    .btn{background:var(--panel);border-radius:10px;padding:8px 10px;border:0;box-shadow:var(--shadow);cursor:pointer;color:var(--text);display:inline-flex;gap:8px;align-items:center}
    .btn:hover{opacity:0.8}
    .add-btn{background:linear-gradient(90deg,var(--accent),var(--accent-2));color:white;padding:10px 14px;border-radius:12px;border:0;cursor:pointer;box-shadow:var(--soft-shadow)}

    .board{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;align-items:start}
    .column{background:var(--panel);padding:14px;border-radius:14px;min-height:200px;box-shadow:var(--soft-shadow);display:flex;flex-direction:column;gap:12px}
    .column h3{display:flex;justify-content:space-between;align-items:center;margin:0;font-size:15px}
    .column .drop{min-height:40px;display:flex;flex-direction:column;gap:12px}

    .card{background:linear-gradient(180deg,var(--card),#fff);padding:12px;border-radius:12px;box-shadow:var(--shadow);display:flex;flex-direction:column;gap:8px;cursor:grab;draggable:true}
    .card.dragging{opacity:0.5}
    .card .top{display:flex;justify-content:space-between;align-items:center}
    .card .title{font-weight:600}
    .meta{display:flex;gap:8px;align-items:center;font-size:13px;color:var(--muted)}
    .label{padding:4px 8px;border-radius:999px;font-size:12px;background:rgba(255,138,101,0.12);color:var(--accent)}
    .tags{display:flex;gap:6px}
    .tag{font-size:12px;padding:4px 8px;border-radius:10px;background:rgba(0,0,0,0.04);color:var(--text)}
    .avatar{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:12px}
    .card .actions{display:flex;gap:8px;justify-content:flex-end}
    .muted{color:var(--muted);font-size:13px}

    .status-badge{display:inline-block;padding:4px 8px;border-radius:6px;font-size:11px;font-weight:600}
    .status-todo{background:rgba(255,200,100,0.2);color:#cc8800}
    .status-inprogress{background:rgba(100,150,255,0.2);color:#0066cc}
    .status-completed{background:rgba(100,200,100,0.2);color:#00aa00}
    .status-overdue{background:rgba(255,100,100,0.2);color:#cc0000}

    .loading{display:inline-block;width:16px;height:16px;border:2px solid var(--accent);border-top-color:transparent;border-radius:50%;animation:spin 1s linear infinite}
    @keyframes spin{to{transform:rotate(360deg)}}

    .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,0.35);display:none;align-items:center;justify-content:center;z-index:9999}
    .modal{background:var(--panel);padding:18px;border-radius:12px;min-width:320px;max-width:720px;box-shadow:var(--soft-shadow);max-height:90vh;overflow-y:auto}
    .modal h2{margin:0 0 12px}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .form-row{display:flex;flex-direction:column;gap:6px}
    input,textarea,select{padding:8px;border-radius:8px;border:1px solid rgba(0,0,0,0.06);background:transparent;outline:none;color:var(--text);font-family:inherit}
    .modal-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:12px;flex-wrap:wrap}

    @media(max-width:768px){
      .app{flex-direction:column;padding:10px;gap:10px}
      .sidebar{flex-direction:row;width:100%;height:auto;min-height:60px;border-radius:12px;justify-content:space-around;padding:8px}
      .menu{flex-direction:row;width:100%;margin-top:0;gap:8px}
      .main{width:100%;gap:12px}
      .header{flex-direction:column;gap:12px;align-items:stretch}
      .controls{flex-direction:column;gap:10px}
      .search input{min-width:100%;width:100%}
      .board{grid-template-columns:repeat(2,1fr);gap:12px}
      .column{min-height:240px;padding:12px}
    }

    @media(max-width:520px){
      .app{padding:8px;gap:8px}
      .sidebar{min-height:56px;padding:6px}
      .board{grid-template-columns:1fr;gap:10px}
      .column{min-height:200px;padding:10px}
      .modal{min-width:90%;max-width:90vw;padding:14px}
      .form-grid{grid-template-columns:1fr}
    }

  </style>
</head>
<body>
  <div class="app" id="app">
    <aside class="sidebar">
      <div class="logo">AJ</div>
      <div class="menu">
        <button class="active" title="Home">🏠</button>
        <button title="Sync">🔄</button>
        <button title="Settings">⚙️</button>
        <button id="themeToggle" title="Toggle theme">🌙</button>
      </div>
    </aside>

    <main class="main">
      <div class="header">
        <div class="project">
          <div class="banner">Aj</div>
          <div>
            <h1>Aj's Todo List</h1>
            <p class="muted">With PHP + MySQL Backend</p>
          </div>
        </div>

        <div class="controls">
          <div class="search">
            <span>🔎</span>
            <input id="searchInput" placeholder="Search tasks..." />
          </div>
          <button class="btn" id="syncBtn" title="Sync with server">🔄</button>
          <button class="add-btn" id="addTaskBtn">+ Add Task</button>
        </div>
      </div>

      <div class="board" id="board">
        <section class="column" data-status="todo">
          <h3>Todo <span class="muted">(<span id="count-todo">0</span>)</span></h3>
          <div class="drop" data-status="todo"></div>
        </section>

        <section class="column" data-status="inprogress">
          <h3>In Progress <span class="muted">(<span id="count-inprogress">0</span>)</span></h3>
          <div class="drop" data-status="inprogress"></div>
        </section>

        <section class="column" data-status="completed">
          <h3>Completed <span class="muted">(<span id="count-completed">0</span>)</span></h3>
          <div class="drop" data-status="completed"></div>
        </section>

        <section class="column" data-status="overdue">
          <h3>Overdue <span class="muted">(<span id="count-overdue">0</span>)</span></h3>
          <div class="drop" data-status="overdue"></div>
        </section>
      </div>
    </main>
  </div>

  <!-- Modal -->
  <div class="modal-backdrop" id="modalRoot">
    <div class="modal">
      <h2 id="modalTitle">Add Task</h2>
      <div class="form-grid">
        <div class="form-row">
          <label>Title</label>
          <input id="taskTitle" required />
        </div>
        <div class="form-row">
          <label>Status</label>
          <select id="taskStatus">
            <option value="todo">Todo</option>
            <option value="inprogress">In Progress</option>
            <option value="completed">Completed</option>
            <option value="overdue">Overdue</option>
          </select>
        </div>
        <div class="form-row">
          <label>Due Date</label>
          <input id="taskDate" type="date" />
        </div>
        <div class="form-row">
          <label>Due Time</label>
          <input id="taskTime" type="time" />
        </div>
        <div class="form-row">
          <label>Tags (comma-separated)</label>
          <input id="taskTags" placeholder="design,urgent" />
        </div>
        <div class="form-row">
          <label>Assignee (initials)</label>
          <input id="taskAssignee" placeholder="AJ" />
        </div>
      </div>
      <div class="form-row" style="margin-top:8px">
        <label>Description</label>
        <textarea id="taskDesc" placeholder="Add task details..."></textarea>
      </div>

      <div class="modal-actions">
        <button class="btn" id="cancelModal">Cancel</button>
        <button class="add-btn" id="saveTaskBtn">Save</button>
      </div>
    </div>
  </div>

  <script>
    const API_URL = 'api.php';
    let tasks = [];
    let editingId = null;
    let isDark = false;

    // UI refs
    const board = document.getElementById('board');
    const modalRoot = document.getElementById('modalRoot');
    const addTaskBtn = document.getElementById('addTaskBtn');
    const saveTaskBtn = document.getElementById('saveTaskBtn');
    const cancelModal = document.getElementById('cancelModal');
    const modalTitle = document.getElementById('modalTitle');
    const searchInput = document.getElementById('searchInput');
    const themeToggle = document.getElementById('themeToggle');
    const syncBtn = document.getElementById('syncBtn');

    // form fields
    const taskTitle = document.getElementById('taskTitle');
    const taskStatus = document.getElementById('taskStatus');
    const taskDate = document.getElementById('taskDate');
    const taskTime = document.getElementById('taskTime');
    const taskTags = document.getElementById('taskTags');
    const taskAssignee = document.getElementById('taskAssignee');
    const taskDesc = document.getElementById('taskDesc');

    // Init
    document.addEventListener('DOMContentLoaded', () => {
      loadTasks();
      attachDropHandlers();
    });

    addTaskBtn.addEventListener('click', () => openModal());
    cancelModal.addEventListener('click', closeModal);
    saveTaskBtn.addEventListener('click', saveTaskFromModal);
    searchInput.addEventListener('input', renderBoard);
    themeToggle.addEventListener('click', toggleTheme);
    syncBtn.addEventListener('click', loadTasks);

    function toggleTheme() {
      isDark = !isDark;
      if (isDark) document.documentElement.classList.add('dark');
      else document.documentElement.classList.remove('dark');
    }

    async function loadTasks() {
      try {
        syncBtn.classList.add('loading');
        const response = await fetch(`${API_URL}?action=get_all`);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        tasks = await response.json();
        renderBoard();
      } catch (error) {
        console.error('Error loading tasks:', error);
        alert('Failed to load tasks. Check server connection.');
      } finally {
        syncBtn.classList.remove('loading');
      }
    }

    async function createTask(data) {
      try {
        const response = await fetch(API_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        await loadTasks();
      } catch (error) {
        console.error('Error creating task:', error);
        alert('Failed to create task');
      }
    }

    async function updateTask(id, data) {
      try {
        data.id = id;
        const response = await fetch(API_URL, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        await loadTasks();
      } catch (error) {
        console.error('Error updating task:', error);
        alert('Failed to update task');
      }
    }

    async function deleteTask(id) {
      try {
        const response = await fetch(API_URL, {
          method: 'DELETE',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id })
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        await loadTasks();
      } catch (error) {
        console.error('Error deleting task:', error);
        alert('Failed to delete task');
      }
    }

    function renderBoard() {
      const query = (searchInput.value || '').toLowerCase().trim();
      const columns = { todo: [], inprogress: [], completed: [], overdue: [] };

      tasks.forEach(t => {
        if (query) {
          const hay = (t.title + ' ' + (t.tags || []).join(' ') + ' ' + (t.description || '')).toLowerCase();
          if (!hay.includes(query)) return;
        }
        if (columns[t.status]) columns[t.status].push(t);
      });

      for (const status of ['todo', 'inprogress', 'completed', 'overdue']) {
        const drop = document.querySelector(`.drop[data-status="${status}"]`);
        drop.innerHTML = '';
        columns[status].forEach(t => {
          drop.appendChild(createCard(t));
        });
        document.getElementById('count-' + status).textContent = columns[status].length;
      }
    }

    function createCard(task) {
      const card = document.createElement('div');
      card.className = 'card';
      card.draggable = true;
      card.dataset.id = task.id;

      card.addEventListener('dragstart', e => {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', task.id);
        card.classList.add('dragging');
      });
      card.addEventListener('dragend', () => card.classList.remove('dragging'));

      const top = document.createElement('div');
      top.className = 'top';
      const left = document.createElement('div');
      const title = document.createElement('div');
      title.className = 'title';
      title.textContent = task.title;
      const label = document.createElement('div');
      label.className = 'label';
      label.textContent = task.tags && task.tags.length ? task.tags[0] : '';
      left.appendChild(title);
      if (label.textContent) left.appendChild(label);

      const right = document.createElement('div');
      right.style.display = 'flex';
      right.style.alignItems = 'center';
      right.style.gap = '8px';
      const date = document.createElement('div');
      date.className = 'muted';
      date.textContent = (task.date ? new Date(task.date).toLocaleDateString() : '') + (task.time ? ' • ' + task.time : '');
      right.appendChild(date);

      top.appendChild(left);
      top.appendChild(right);
      card.appendChild(top);

      const desc = document.createElement('div');
      desc.className = 'muted';
      desc.style.fontSize = '13px';
      desc.textContent = task.description || '';
      if (desc.textContent) card.appendChild(desc);

      const footer = document.createElement('div');
      footer.style.display = 'flex';
      footer.style.justifyContent = 'space-between';
      footer.style.alignItems = 'center';
      footer.style.gap = '8px';

      const tagsWrap = document.createElement('div');
      tagsWrap.className = 'tags';
      (task.tags || []).slice(0, 3).forEach(tg => {
        const tag = document.createElement('div');
        tag.className = 'tag';
        tag.textContent = tg;
        tagsWrap.appendChild(tag);
      });

      const actions = document.createElement('div');
      actions.style.display = 'flex';
      actions.style.gap = '6px';

      const editBtn = document.createElement('button');
      editBtn.className = 'btn';
      editBtn.textContent = '✏️';
      editBtn.style.padding = '4px 6px';
      editBtn.addEventListener('click', () => openModal(task.id));

      const delBtn = document.createElement('button');
      delBtn.className = 'btn';
      delBtn.textContent = '🗑️';
      delBtn.style.padding = '4px 6px';
      delBtn.addEventListener('click', () => {
        if (confirm('Delete this task?')) deleteTask(task.id);
      });

      actions.appendChild(editBtn);
      actions.appendChild(delBtn);

      const av = document.createElement('div');
      av.className = 'avatar';
      av.textContent = (task.assignee || 'A').substring(0, 2).toUpperCase();

      footer.appendChild(tagsWrap);
      footer.appendChild(av);
      footer.appendChild(actions);
      card.appendChild(footer);

      return card;
    }

    function attachDropHandlers() {
      const drops = document.querySelectorAll('.drop');
      drops.forEach(d => {
        d.addEventListener('dragover', e => {
          e.preventDefault();
          e.dataTransfer.dropEffect = 'move';
          d.style.opacity = '0.7';
        });
        d.addEventListener('dragleave', () => {
          d.style.opacity = '1';
        });
        d.addEventListener('drop', e => {
          e.preventDefault();
          d.style.opacity = '1';
          const id = parseInt(e.dataTransfer.getData('text/plain'));
          const status = d.dataset.status;
          const t = tasks.find(x => x.id === id);
          if (t) {
            updateTask(id, { status });
          }
        });
      });
    }

    function openModal(id = null) {
      editingId = id;
      if (id) {
        modalTitle.textContent = 'Edit Task';
        const t = tasks.find(x => x.id === id);
        if (t) {
          taskTitle.value = t.title || '';
          taskStatus.value = t.status || 'todo';
          taskDate.value = t.date || '';
          taskTime.value = t.time || '';
          taskTags.value = (t.tags || []).join(',');
          taskAssignee.value = t.assignee || '';
          taskDesc.value = t.description || '';
        }
      } else {
        modalTitle.textContent = 'Add Task';
        taskTitle.value = '';
        taskStatus.value = 'todo';
        taskDate.value = '';
        taskTime.value = '';
        taskTags.value = '';
        taskAssignee.value = '';
        taskDesc.value = '';
      }
      modalRoot.style.display = 'flex';
      taskTitle.focus();
    }

    function closeModal() {
      modalRoot.style.display = 'none';
      editingId = null;
    }

    function saveTaskFromModal() {
      if (!taskTitle.value.trim()) {
        alert('Title is required');
        return;
      }

      const data = {
        title: taskTitle.value,
        status: taskStatus.value,
        date: taskDate.value || null,
        time: taskTime.value || null,
        tags: taskTags.value ? taskTags.value.split(',').map(s => s.trim()).filter(Boolean) : [],
        assignee: taskAssignee.value || '',
        description: taskDesc.value || ''
      };

      if (editingId) {
        updateTask(editingId, data);
      } else {
        createTask(data);
      }

      closeModal();
    }

    // Close modal on backdrop click
    modalRoot.addEventListener('click', e => {
      if (e.target === modalRoot) closeModal();
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeModal();
      if (e.key === 'n' && !e.ctrlKey && !e.metaKey && !editingId) openModal();
    });

    // Reattach drop handlers after rerenders
    const observer = new MutationObserver(() => {
      attachDropHandlers();
    });
    observer.observe(document.getElementById('board'), { childList: true, subtree: true });

  </script>
</body>
</html>
