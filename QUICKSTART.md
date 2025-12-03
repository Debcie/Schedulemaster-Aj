# Aj's Todo List - Deployment & Quick Start Guide

## 📦 What's Included

Your PHP + MySQL backend Todo app includes:

```
ajtodolist/
├── index.php              ← Main app (HTML frontend + JS)
├── api.php                ← REST API endpoints
├── config.php             ← Database config (auto-creates DB)
├── database.sql           ← SQL schema + sample data
├── setup.sh               ← Auto-setup for Mac/Linux
├── setup.bat              ← Auto-setup for Windows
├── README-BACKEND.md      ← Full documentation
└── AjTodoList.html        ← Legacy standalone version
```

## 🚀 Quick Start (Choose Your OS)

### Windows

1. Download & install **XAMPP** from https://www.apachefriends.org/
2. Start XAMPP Control Panel
3. Click **Start** for Apache and MySQL
4. Copy all files to: `C:\xampp\htdocs\ajtodolist\`
5. Double-click `setup.bat` in the project folder
6. Follow on-screen instructions
7. Open browser: `http://localhost/ajtodolist/`

### Mac

1. Download & install **XAMPP** for Mac
2. Start XAMPP
3. Copy all files to: `/Applications/XAMPP/htdocs/ajtodolist/`
4. Run in terminal:
   ```bash
   bash setup.sh
   ```
5. Open browser: `http://localhost/ajtodolist/`

### Linux

1. Install XAMPP:
   ```bash
   # Ubuntu/Debian
   sudo apt install xampp
   ```
2. Start XAMPP:
   ```bash
   sudo /opt/lampp/lampp start
   ```
3. Copy files to: `/opt/lampp/htdocs/ajtodolist/`
4. Run setup:
   ```bash
   bash setup.sh
   ```
5. Open browser: `http://localhost/ajtodolist/`

## 🔧 Manual Setup (If Auto-Setup Fails)

### Step 1: Create Database
1. Open http://localhost/phpmyadmin
2. Click **Import** tab
3. Choose `database.sql` from this project
4. Click **Go**

### Step 2: Verify Files
Ensure these files are in `htdocs/ajtodolist/`:
- `index.php`
- `api.php`
- `config.php`
- `database.sql`

### Step 3: Access App
Open: http://localhost/ajtodolist/

## 🎯 Features Overview

### Frontend (index.php)
- 4-column Kanban board (Todo, In Progress, Completed, Overdue)
- Add/Edit/Delete tasks with modal form
- Drag & drop between columns
- Real-time search
- Light/Dark theme toggle
- Mobile responsive

### Backend API (api.php)
- GET: Fetch all tasks (with filtering & search)
- POST: Create new task
- PUT: Update task
- DELETE: Remove task

### Database (database.sql)
- Auto-creates `ajtodolist` database
- Creates `tasks` table with proper schema
- Includes 4 sample tasks for testing

## 📱 Using the App

1. **Add Task**: Click "+ Add Task" button
2. **Edit**: Click pencil ✏️ icon
3. **Delete**: Click trash 🗑️ icon
4. **Move**: Drag card to another column
5. **Search**: Type to filter tasks
6. **Refresh**: Click 🔄 to sync with server
7. **Dark Mode**: Click 🌙 to toggle theme

## 🔑 Keyboard Shortcuts

- **N** = New task
- **Escape** = Close modal
- **🌙** = Toggle dark mode

## 🌐 API Examples

### Get All Tasks
```
GET http://localhost/ajtodolist/api.php
```

### Get Only "Todo" Tasks
```
GET http://localhost/ajtodolist/api.php?status=todo
```

### Search Tasks
```
GET http://localhost/ajtodolist/api.php?search=design
```

### Create Task
```
POST http://localhost/ajtodolist/api.php
Content-Type: application/json

{
  "title": "Design homepage",
  "status": "todo",
  "date": "2025-12-15",
  "time": "14:00",
  "tags": ["design", "urgent"],
  "assignee": "AJ",
  "description": "Create mockups for homepage"
}
```

### Update Task
```
PUT http://localhost/ajtodolist/api.php
Content-Type: application/json

{
  "id": 1,
  "status": "inprogress"
}
```

### Delete Task
```
DELETE http://localhost/ajtodolist/api.php
Content-Type: application/json

{
  "id": 1
}
```

## ⚙️ Configuration

Edit `config.php` to change database settings:

```php
define('DB_HOST', 'localhost');  // Database host
define('DB_USER', 'root');       // Database user
define('DB_PASS', '');           // Database password (empty for XAMPP)
define('DB_NAME', 'ajtodolist'); // Database name
```

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| "Connection failed" | Start MySQL in XAMPP Control Panel |
| "404 Page not found" | Check file location in htdocs folder |
| "Tasks not loading" | Open F12 console to see errors |
| "CORS error" | Headers already set - try different browser |
| "Database doesn't exist" | Run `database.sql` in phpMyAdmin |

## 📖 Full Documentation

See **README-BACKEND.md** for complete API documentation, advanced setup, security notes, and future enhancements.

## 🆘 Support

- Check console errors: Press F12 in browser
- Verify Apache/MySQL running in XAMPP
- Ensure all files are in correct folder
- Try importing database manually via phpMyAdmin

## 📝 Next Steps

1. ✅ Set up XAMPP
2. ✅ Import database
3. ✅ Copy files to htdocs
4. ✅ Open app in browser
5. 🎉 Start using!

## 🎁 Bonus

- **Standalone version** available: `AjTodoList.html` (no backend needed, uses browser storage)
- Tasks auto-save to database after every change
- Mobile-friendly UI with touch support
- Fully self-contained (no external dependencies)

---

**Ready to go! Start XAMPP and open http://localhost/ajtodolist/ 🚀**
