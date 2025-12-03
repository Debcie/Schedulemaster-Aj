# Aj's Todo List - PHP + MySQL Backend Edition

A responsive, full-stack Todo/Kanban application with PHP REST API backend and MySQL database.

## 🚀 Features

- **4-Column Kanban Board**: Todo, In Progress, Completed, Overdue
- **Drag & Drop**: Move tasks between columns (desktop & mobile-friendly)
- **Full CRUD Operations**: Add, Edit, Delete tasks
- **Search & Filter**: Real-time search across tasks
- **Mobile Responsive**: Tablet and mobile optimized
- **Light/Dark Theme**: Toggle theme preference
- **REST API**: Complete backend with JSON endpoints
- **MySQL Database**: Persistent data storage

## 📋 Project Structure

```
/workspaces/Schedulemaster-Aj/
├── index.php          # Frontend (HTML + CSS + JS) - serves the app
├── api.php            # REST API (GET, POST, PUT, DELETE endpoints)
├── config.php         # Database configuration & connection
├── database.sql       # SQL schema and sample data
├── AjTodoList.html    # Original standalone HTML version (legacy)
└── README.md          # This file
```

## 🔧 Setup Instructions

### Prerequisites
- **XAMPP** (or PHP + MySQL locally)
- PHP 7.4+
- MySQL 5.7+
- Modern web browser

### Step 1: Install XAMPP

1. Download from [apachefriends.org](https://www.apachefriends.org/)
2. Install XAMPP
3. Start Apache and MySQL services from the XAMPP Control Panel

### Step 2: Create Database

**Option A: Using phpMyAdmin (GUI)**
1. Open http://localhost/phpmyadmin
2. Click "Import"
3. Select `database.sql` from this project
4. Click "Go"

**Option B: Using MySQL CLI**
```bash
mysql -u root -p < database.sql
```

**Option C: XAMPP Default (Auto-create)**
- Just access the app - `config.php` will auto-create the database if it doesn't exist

### Step 3: Deploy to XAMPP

1. Copy all project files to: `C:\xampp\htdocs\ajtodolist\` (Windows) or `/Applications/XAMPP/htdocs/ajtodolist/` (Mac)

   Example structure:
   ```
   C:\xampp\htdocs\ajtodolist\
   ├── index.php
   ├── api.php
   ├── config.php
   └── database.sql
   ```

2. Open browser and visit: `http://localhost/ajtodolist/`

### Step 4: Configure (Optional)

Edit `config.php` if your database credentials differ:

```php
define('DB_HOST', 'localhost');  // Usually localhost
define('DB_USER', 'root');       // XAMPP default user
define('DB_PASS', '');           // XAMPP default (empty)
define('DB_NAME', 'ajtodolist'); // Database name
```

## 🎯 API Endpoints

### GET All Tasks
```bash
GET http://localhost/ajtodolist/api.php
```

Query parameters:
- `status` (optional): Filter by status (todo, inprogress, completed, overdue)
- `search` (optional): Search in title, description, tags

Example:
```bash
GET http://localhost/ajtodolist/api.php?status=todo&search=design
```

### POST - Create Task
```bash
POST http://localhost/ajtodolist/api.php
Content-Type: application/json

{
  "title": "New Task",
  "status": "todo",
  "date": "2025-12-10",
  "time": "14:30",
  "tags": ["urgent", "design"],
  "assignee": "AJ",
  "description": "Task description"
}
```

### PUT - Update Task
```bash
PUT http://localhost/ajtodolist/api.php
Content-Type: application/json

{
  "id": 1,
  "status": "inprogress",
  "title": "Updated title"
}
```

### DELETE - Delete Task
```bash
DELETE http://localhost/ajtodolist/api.php
Content-Type: application/json

{
  "id": 1
}
```

## 📱 Usage

1. **Add Task**: Click "+ Add Task" button
2. **Edit Task**: Click pencil icon on any card
3. **Delete Task**: Click trash icon
4. **Move Task**: Drag card to another column (desktop) or tap and hold (mobile)
5. **Search**: Type in search box to filter tasks
6. **Sync**: Click refresh icon to pull latest from server
7. **Theme**: Click moon icon to toggle dark mode

## 🔐 Security Notes

⚠️ **This is a demo version** - for production use:
- Add input validation and prepared statements
- Implement user authentication
- Use HTTPS
- Add CSRF protection
- Sanitize all user inputs
- Implement rate limiting on API

## 🐛 Troubleshooting

### "Database connection failed"
- Ensure MySQL is running in XAMPP
- Check `config.php` credentials
- Verify database exists or allow auto-creation

### "404 Not Found"
- Ensure files are in correct XAMPP htdocs folder
- Check file names (case-sensitive on Linux/Mac)
- Verify Apache is running

### "Tasks not loading"
- Open browser console (F12) for errors
- Check network tab to see API responses
- Verify `api.php` is accessible

### CORS Issues
- Headers are already set in `config.php` and `api.php`
- If still having issues, ensure Origin header matches

## 📈 Future Enhancements

- [ ] User authentication & login
- [ ] Multi-user support with permissions
- [ ] Task comments & collaboration
- [ ] Recurring tasks
- [ ] Task attachments
- [ ] Email notifications
- [ ] Export to CSV/PDF
- [ ] Dark theme database preference

## 📝 API Response Examples

**Success (200):**
```json
[
  {
    "id": 1,
    "title": "Plan onboarding flow",
    "status": "todo",
    "date": "2025-12-05",
    "time": "10:00",
    "tags": ["design", "ux"],
    "assignee": "AJ",
    "description": "Sketch screens for new users.",
    "created_at": "2025-12-03 12:30:45"
  }
]
```

**Error (500):**
```json
{
  "error": "Database connection failed"
}
```

## 🛠️ Development

To modify the app:
1. Edit `index.php` for frontend UI/UX
2. Edit `api.php` for backend logic
3. Modify `config.php` for database settings
4. Update `database.sql` for schema changes

## 📄 License

Free to use for personal and commercial projects.

## 💡 Tips

- Use keyboard shortcut `N` to quickly open "Add Task"
- Press `Escape` to close modal
- Tasks auto-sync with database on every action
- Responsive design works on iPhone, iPad, Android

---

**Made with ❤️ by Aj's Todo**
